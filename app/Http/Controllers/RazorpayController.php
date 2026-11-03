<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Razorpay\Api\Api;
use Exception;

class RazorpayController extends Controller
{
    /**
     * Standard Razorpay Order Creation API (POST /api/create-order)
     * 
     * Request payload: { amount: int (paise), currency: string (optional), receipt: string (optional) }
     * Minimum amount: 100 paise
     */
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|integer|min:100',
            'currency' => 'nullable|string|max:10',
            'receipt' => 'nullable|string|max:50',
        ]);

        $keyId = config('services.razorpay.key');
        $keySecret = config('services.razorpay.secret');

        if (empty($keyId) || empty($keySecret)) {
            return response()->json([
                'success' => false,
                'message' => 'Razorpay API credentials are not configured.',
            ], 401);
        }

        try {
            $api = new Api($keyId, $keySecret);

            $orderData = [
                'receipt' => $validated['receipt'] ?? 'rcpt_' . Str::random(8),
                'amount' => (int) $validated['amount'],
                'currency' => strtoupper($validated['currency'] ?? 'INR'),
            ];

            $razorpayOrder = $api->order->create($orderData);

            return response()->json([
                'success' => true,
                'order_id' => $razorpayOrder['id'],
                'amount' => $razorpayOrder['amount'],
                'currency' => $razorpayOrder['currency'],
            ], 200);
        } catch (Exception $e) {
            $message = $e->getMessage();
            $statusCode = (str_contains(strtolower($message), 'unauthorized') || str_contains(strtolower($message), 'auth')) ? 401 : 500;

            logger()->error('Razorpay Standard Order Creation Error: ' . $message);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create Razorpay order: ' . $message,
            ], $statusCode);
        }
    }

    /**
     * Standard Razorpay Signature Verification API (POST /api/verify-payment)
     * 
     * Verifies HMAC-SHA256 signature against Razorpay secret key.
     * Expected fields: order_id / razorpay_order_id, payment_id / razorpay_payment_id, signature / razorpay_signature
     */
    public function verifyPaymentSignature(Request $request)
    {
        $orderId = $request->input('order_id') ?? $request->input('razorpay_order_id');
        $paymentId = $request->input('payment_id') ?? $request->input('razorpay_payment_id');
        $signature = $request->input('signature') ?? $request->input('razorpay_signature');

        if (empty($orderId) || empty($paymentId) || empty($signature)) {
            return response()->json([
                'success' => false,
                'message' => 'Missing required payment verification fields.',
            ], 400);
        }

        $keySecret = config('services.razorpay.secret');
        if (empty($keySecret)) {
            return response()->json([
                'success' => false,
                'message' => 'Razorpay secret key is not configured.',
            ], 500);
        }

        // Verify using standard HMAC-SHA256
        $expectedSignature = hash_hmac('sha256', $orderId . '|' . $paymentId, $keySecret);

        if (!hash_equals($expectedSignature, $signature)) {
            return response()->json([
                'success' => false,
                'message' => 'Signature mismatch. Payment verification failed.',
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment signature verified successfully.',
            'order_id' => $orderId,
            'payment_id' => $paymentId,
        ], 200);
    }

    /**
     * Create Razorpay order and create DB pending order for storefront cart.
     */
    public function initiatePayment(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        // Get current cart items
        if ($request->user()) {
            $cartItems = CartItem::where('user_id', $request->user()->id)->with('product')->get();
        } elseif ($request->hasSession()) {
            $sessionId = $request->session()->getId();
            $cartItems = CartItem::where('session_id', $sessionId)->with('product')->get();
        } else {
            $sessionId = $request->header('X-Session-ID') ?? $request->input('session_id');
            $cartItems = CartItem::where('session_id', $sessionId)->with('product')->get();
        }

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.',
            ], 400);
        }

        $subtotal = $cartItems->sum(fn ($item) => $item->subtotal);

        // Fetch dynamic store settings
        $taxRate = (float) \App\Models\SiteSetting::get('tax_rate', 5);
        $standardShippingFee = (float) \App\Models\SiteSetting::get('shipping_fee', 50);
        $freeShippingThreshold = (float) \App\Models\SiteSetting::get('free_shipping_threshold', 500);
        $giftWrapFeeSetting = (float) \App\Models\SiteSetting::get('gift_wrap_fee', 40);
        $serviceFeeSetting = (float) \App\Models\SiteSetting::get('service_fee', 60);

        // Optional User Add-ons
        $giftWrapCost = $request->boolean('add_gift_wrap') ? $giftWrapFeeSetting : 0.00;
        $serviceCharge = $request->boolean('add_express_service') ? $serviceFeeSetting : 0.00;

        // Coupon Discount
        $couponCode = null;
        $discountAmount = 0.00;

        if (\Illuminate\Support\Facades\Session::has('coupon')) {
            $couponSession = \Illuminate\Support\Facades\Session::get('coupon');
            $couponModel = \App\Models\Coupon::where('code', $couponSession['code'])->where('status', 1)->first();
            if ($couponModel && $couponModel->isValidFor($subtotal)) {
                $couponCode = $couponModel->code;
                $discountAmount = $couponModel->calculateDiscount($subtotal);
            }
        }

        $subtotalAfterDiscount = max(0, $subtotal - $discountAmount);
        $tax = round(($subtotalAfterDiscount * $taxRate) / 100, 2);
        $shippingCost = ($freeShippingThreshold > 0 && $subtotalAfterDiscount >= $freeShippingThreshold) ? 0.00 : $standardShippingFee;
        $totalAmount = $subtotalAfterDiscount + $tax + $shippingCost + $giftWrapCost + $serviceCharge;

        $amountInPaise = (int) round($totalAmount * 100);
        if ($amountInPaise < 100) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum order amount must be at least ₹1.00 (100 paise).',
            ], 400);
        }

        // Create Pending Order in Database
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'user_id' => $request->user()?->id,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'subtotal' => $subtotal,
            'coupon_code' => $couponCode,
            'discount_amount' => $discountAmount,
            'tax' => $tax,
            'shipping_cost' => $shippingCost,
            'gift_wrap_cost' => $giftWrapCost,
            'service_charge' => $serviceCharge,
            'total_amount' => $totalAmount,
            'payment_status' => 'pending',
            'payment_method' => 'razorpay',
            'order_status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        \Illuminate\Support\Facades\Session::forget('coupon');

        foreach ($cartItems as $item) {
            if (!$item->product) {
                continue;
            }

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'unit_price' => $item->product->effective_price,
                'quantity' => $item->quantity,
                'subtotal' => $item->subtotal,
                'custom_note' => $item->custom_note ?? null,
            ]);
        }

        $keyId = config('services.razorpay.key');
        $keySecret = config('services.razorpay.secret');

        if (empty($keyId) || empty($keySecret)) {
            return response()->json([
                'success' => false,
                'message' => 'Razorpay credentials not configured on the server.',
            ], 401);
        }

        try {
            $api = new Api($keyId, $keySecret);
            $razorpayOrder = $api->order->create([
                'receipt' => 'rcpt_' . $order->id,
                'amount' => $amountInPaise,
                'currency' => 'INR',
            ]);

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount' => $amountInPaise,
                'currency' => 'INR',
                'key_id' => $keyId,
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'customer_phone' => $order->customer_phone,
            ]);
        } catch (Exception $e) {
            logger()->error('Razorpay Order Creation Failed: ' . $e->getMessage());
            $statusCode = (str_contains(strtolower($e->getMessage()), 'unauthorized') || str_contains(strtolower($e->getMessage()), 'auth')) ? 401 : 500;
            return response()->json([
                'success' => false,
                'message' => 'Could not initiate Razorpay payment: ' . $e->getMessage(),
            ], $statusCode);
        }
    }

    /**
     * Create Razorpay Order for existing pending order.
     */
    public function initiatePaymentForExistingOrder(Request $request, Order $order)
    {
        $keyId = config('services.razorpay.key');
        $keySecret = config('services.razorpay.secret');

        if (empty($keyId) || empty($keySecret)) {
            return response()->json([
                'success' => false,
                'message' => 'Razorpay credentials not configured on the server.',
            ], 401);
        }

        $amountInPaise = (int) round($order->total_amount * 100);
        if ($amountInPaise < 100) {
            return response()->json([
                'success' => false,
                'message' => 'Order amount must be at least ₹1.00 (100 paise).',
            ], 400);
        }

        try {
            $api = new Api($keyId, $keySecret);
            $razorpayOrder = $api->order->create([
                'receipt' => 'rcpt_' . $order->id,
                'amount' => $amountInPaise,
                'currency' => 'INR',
            ]);

            return response()->json([
                'success' => true,
                'order_id' => $order->id,
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount' => $amountInPaise,
                'currency' => 'INR',
                'key_id' => $keyId,
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'customer_phone' => $order->customer_phone,
            ]);
        } catch (Exception $e) {
            logger()->error('Razorpay Existing Order Creation Failed: ' . $e->getMessage());
            $statusCode = (str_contains(strtolower($e->getMessage()), 'unauthorized') || str_contains(strtolower($e->getMessage()), 'auth')) ? 401 : 500;
            return response()->json([
                'success' => false,
                'message' => 'Could not initiate Razorpay payment: ' . $e->getMessage(),
            ], $statusCode);
        }
    }

    /**
     * Verify payment signature for storefront order.
     * Marks order as paid ONLY IF HMAC-SHA256 signature matches.
     */
    public function verifyPayment(Request $request)
    {
        $orderId = $request->input('order_id');
        $razorpayPaymentId = $request->input('razorpay_payment_id');
        $razorpayOrderId = $request->input('razorpay_order_id');
        $razorpaySignature = $request->input('razorpay_signature');

        // Missing fields validation
        if (empty($orderId) || empty($razorpayPaymentId) || empty($razorpayOrderId) || empty($razorpaySignature)) {
            return response()->json([
                'success' => false,
                'message' => 'Missing required payment verification details.',
            ], 400);
        }

        $order = Order::find($orderId);
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        $keySecret = config('services.razorpay.secret');
        if (empty($keySecret)) {
            return response()->json([
                'success' => false,
                'message' => 'Razorpay secret key not configured on server.',
            ], 500);
        }

        // Verify HMAC-SHA256 signature
        $expectedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $keySecret);

        if (!hash_equals($expectedSignature, $razorpaySignature)) {
            logger()->warning("Razorpay signature mismatch for Order #{$order->id}: expected {$expectedSignature}, received {$razorpaySignature}");
            return response()->json([
                'success' => false,
                'message' => 'Signature mismatch. Payment verification failed.',
            ], 400);
        }

        // Signature matches: Mark Order as Paid
        $order->update([
            'payment_status' => 'paid',
            'payment_method' => 'razorpay',
            'order_status' => ($order->order_status === 'pending' || !$order->order_status) ? 'processing' : $order->order_status,
        ]);

        // Deduct stock
        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->decrement('stock_quantity', $item->quantity);
            }
        }

        // Clear Cart
        if ($request->user()) {
            CartItem::where('user_id', $request->user()->id)->delete();
        } elseif ($request->hasSession()) {
            CartItem::where('session_id', $request->session()->getId())->delete();
        }

        // Send order notification email to admin and customer
        OrderMailService::sendOrderNotification($order);

        if ($request->header('X-Inertia') || !$request->expectsJson()) {
            return redirect()->route('orders.show', ['order' => $order->id, 'purchased' => 1])->with('success', 'Payment processed successfully!');
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment processed successfully!',
            'redirect_url' => route('orders.show', ['order' => $order->id, 'purchased' => 1]),
        ]);
    }

    /**
     * Handle payment failed notification from frontend or Razorpay.
     * Updates order status to cancelled and payment status to failed.
     */
    public function handlePaymentFailed(Request $request)
    {
        $orderId = $request->input('order_id');
        $errorReason = $request->input('error_description') ?? $request->input('error_reason') ?? 'Payment transaction was declined or failed.';

        $order = Order::find($orderId);
        if ($order) {
            $order->update([
                'payment_status' => 'failed',
                'order_status' => 'cancelled',
                'notes' => trim(($order->notes ? $order->notes . "\n" : '') . "Payment Attempt Failed: " . $errorReason),
            ]);

            logger()->warning("Order #{$order->id} payment failed: {$errorReason}");
        }

        if ($request->header('X-Inertia') || !$request->expectsJson()) {
            return redirect()->route('orders.show', $order ? $order->id : 1)->with('error', 'Payment failed: ' . $errorReason);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order marked as failed/cancelled.',
            'redirect_url' => $order ? route('orders.show', $order->id) : route('cart.index'),
        ]);
    }

    /**
     * Razorpay Server-to-Server Webhook.
     * Handles background payment confirmation if customer closes page, computer turns off, or browser crashes.
     */
    public function handleWebhook(Request $request)
    {
        $rawPayload = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');
        $webhookSecret = env('RAZORPAY_WEBHOOK_SECRET', config('services.razorpay.secret'));

        // Verify webhook signature if secret is provided
        if (!empty($webhookSecret) && !empty($signature)) {
            $expectedSignature = hash_hmac('sha256', $rawPayload, $webhookSecret);
            if (!hash_equals($expectedSignature, $signature)) {
                logger()->error('Razorpay Webhook signature verification failed.');
                return response()->json(['error' => 'Invalid signature'], 400);
            }
        }

        $data = json_decode($rawPayload, true);
        if (!$data || !isset($data['event'])) {
            return response()->json(['error' => 'Invalid payload'], 400);
        }

        $event = $data['event'];
        logger()->info("Razorpay Webhook received event: {$event}");

        // Handle successful payment capture / order paid
        if (in_array($event, ['payment.captured', 'order.paid'])) {
            $paymentEntity = $data['payload']['payment']['entity'] ?? null;
            $orderEntity = $data['payload']['order']['entity'] ?? null;

            $receipt = $orderEntity['receipt'] ?? $paymentEntity['notes']['receipt'] ?? null;
            $orderId = null;

            if ($receipt && str_starts_with($receipt, 'rcpt_')) {
                $orderId = (int) str_replace('rcpt_', '', $receipt);
            } elseif (isset($paymentEntity['notes']['order_id'])) {
                $orderId = (int) $paymentEntity['notes']['order_id'];
            }

            if ($orderId) {
                $order = Order::find($orderId);
                if ($order && $order->payment_status !== 'paid') {
                    $order->update([
                        'payment_status' => 'paid',
                        'payment_method' => 'razorpay',
                        'order_status' => ($order->order_status === 'pending' || $order->order_status === 'cancelled') ? 'processing' : $order->order_status,
                    ]);

                    // Deduct stock for items
                    foreach ($order->items as $item) {
                        if ($item->product) {
                            $item->product->decrement('stock_quantity', $item->quantity);
                        }
                    }

                    // Clear user cart if user exists
                    if ($order->user_id) {
                        CartItem::where('user_id', $order->user_id)->delete();
                    }

                    // Send order notification email to admin and customer
                    OrderMailService::sendOrderNotification($order);

                    logger()->info("Order #{$order->id} successfully verified & paid via Razorpay Webhook background sync.");
                }
            }
        } elseif ($event === 'payment.failed') {
            $paymentEntity = $data['payload']['payment']['entity'] ?? null;
            $orderEntity = $data['payload']['order']['entity'] ?? null;
            $receipt = $orderEntity['receipt'] ?? $paymentEntity['notes']['receipt'] ?? null;
            $orderId = null;

            if ($receipt && str_starts_with($receipt, 'rcpt_')) {
                $orderId = (int) str_replace('rcpt_', '', $receipt);
            }

            if ($orderId) {
                $order = Order::find($orderId);
                if ($order && $order->payment_status === 'pending') {
                    $order->update([
                        'payment_status' => 'failed',
                        'order_status' => 'cancelled',
                        'notes' => trim(($order->notes ? $order->notes . "\n" : '') . "Payment failed via Razorpay Webhook: " . ($paymentEntity['error_description'] ?? 'Transaction failed')),
                    ]);
                }
            }
        }

        return response()->json(['status' => 'success'], 200);
    }

    /**
     * Standalone Checkout Demo View for testing Razorpay Standard Web Checkout.
     */
    public function checkoutDemo()
    {
        $keyId = config('services.razorpay.key');
        return view('razorpay.checkout', compact('keyId'));
    }
}
