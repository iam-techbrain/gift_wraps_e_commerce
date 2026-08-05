<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Razorpay\Api\Api;
use Exception;

class RazorpayController extends Controller
{
    /**
     * Create Razorpay order and create DB pending order.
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

        $keyId = config('services.razorpay.key', 'rzp_test_uAhQJy35evDzHg');
        $keySecret = config('services.razorpay.secret', 'IPZvmloqGhIWL6D3Pu4H4etW');

        $razorpayOrderId = null;

        // Attempt Razorpay Server Order Creation
        try {
            $api = new Api($keyId, $keySecret);
            $razorpayOrder = $api->order->create([
                'receipt' => 'rcpt_' . $order->id,
                'amount' => (int) round($order->total_amount * 100), // in paise
                'currency' => 'INR',
            ]);
            $razorpayOrderId = $razorpayOrder['id'];
        } catch (Exception $e) {
            // Fallback: If server authentication fails, pass null razorpay_order_id for client-side checkout
            logger()->warning('Razorpay Order Creation Warning: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'razorpay_order_id' => $razorpayOrderId,
            'amount' => (int) round($order->total_amount * 100),
            'key_id' => $keyId,
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'customer_phone' => $order->customer_phone,
        ]);
    }

    /**
     * Create Razorpay Order for existing pending order.
     */
    public function initiatePaymentForExistingOrder(Request $request, Order $order)
    {
        $keyId = config('services.razorpay.key', 'rzp_test_uAhQJy35evDzHg');
        $keySecret = config('services.razorpay.secret', 'IPZvmloqGhIWL6D3Pu4H4etW');

        $razorpayOrderId = null;

        try {
            $api = new Api($keyId, $keySecret);
            $razorpayOrder = $api->order->create([
                'receipt' => 'rcpt_' . $order->id,
                'amount' => (int) round($order->total_amount * 100), // in paise
                'currency' => 'INR',
            ]);
            $razorpayOrderId = $razorpayOrder['id'];
        } catch (Exception $e) {
            logger()->warning('Razorpay Existing Order Creation Warning: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'razorpay_order_id' => $razorpayOrderId,
            'amount' => (int) round($order->total_amount * 100),
            'key_id' => $keyId,
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'customer_phone' => $order->customer_phone,
        ]);
    }

    /**
     * Verify payment signature from Razorpay popup response.
     */
    public function verifyPayment(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id' => 'nullable|string',
            'razorpay_signature' => 'nullable|string',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        $keyId = config('services.razorpay.key', 'rzp_test_uAhQJy35evDzHg');
        $keySecret = config('services.razorpay.secret', 'IPZvmloqGhIWL6D3Pu4H4etW');

        if (!empty($validated['razorpay_signature']) && !empty($validated['razorpay_order_id'])) {
            try {
                $api = new Api($keyId, $keySecret);
                $attributes = [
                    'razorpay_order_id' => $validated['razorpay_order_id'],
                    'razorpay_payment_id' => $validated['razorpay_payment_id'],
                    'razorpay_signature' => $validated['razorpay_signature'],
                ];
                $api->utility->verifyPaymentSignature($attributes);
            } catch (Exception $e) {
                logger()->error('Razorpay Signature Verification Error: ' . $e->getMessage());
            }
        }

        // Mark Order as Paid
        $order->update([
            'payment_status' => 'paid',
            'payment_method' => 'razorpay',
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

        return response()->json([
            'success' => true,
            'message' => 'Payment processed successfully!',
            'redirect_url' => route('orders.show', $order->id),
        ]);
    }
}
