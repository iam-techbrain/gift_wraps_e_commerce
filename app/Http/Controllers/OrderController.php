<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\OrderMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $query = Order::with('items.product');

        if ($request->user()) {
            $query->where('user_id', $request->user()->id);
        }

        $orders = $query->latest()->paginate($request->get('per_page', 10));

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'data' => $orders,
            ]);
        }

        return Inertia::render('Orders/Index', compact('orders'));
    }

    /**
     * Store a newly created order from checkout / cart.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string|in:cod,stripe,paypal,razorpay',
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
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart is empty. Cannot place order.',
                ], 400);
            }
            return redirect()->back()->with('error', 'Cart is empty');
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
            'payment_method' => $validated['payment_method'],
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
            ]);

            // Deduct stock quantity
            $item->product->decrement('stock_quantity', $item->quantity);
        }

        // Clear Cart
        if ($request->user()) {
            CartItem::where('user_id', $request->user()->id)->delete();
        } elseif ($request->hasSession()) {
            CartItem::where('session_id', $request->session()->getId())->delete();
        } else {
            $sessionId = $request->header('X-Session-ID') ?? $request->input('session_id');
            if ($sessionId) {
                CartItem::where('session_id', $sessionId)->delete();
            }
        }

        // Send order notification email to admin and customer
        OrderMailService::sendOrderNotification($order);

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'data' => $order->load('items'),
            ], 201);
        }

        return redirect()->route('orders.show', ['order' => $order->id, 'purchased' => 1])->with('success', 'Order placed successfully!');
    }

    /**
     * Display single order.
     */
    public function show(Request $request, Order $order)
    {
        $order->load('items.product');

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'data' => $order,
            ]);
        }

        return Inertia::render('Orders/Show', compact('order'));
    }

    /**
     * Update order status (Admin / System).
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => 'sometimes|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'sometimes|in:pending,paid,failed',
        ]);

        $order->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order status updated',
                'data' => $order,
            ]);
        }

        return redirect()->back()->with('success', 'Order status updated');
    }

    /**
     * Cancel / Destroy order.
     */
    public function destroy(Request $request, Order $order)
    {
        $order->update(['order_status' => 'cancelled']);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Order cancelled',
            ]);
        }

        return redirect()->back()->with('success', 'Order cancelled');
    }
}
