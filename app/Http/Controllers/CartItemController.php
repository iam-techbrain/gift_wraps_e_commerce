<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CartItemController extends Controller
{
    /**
     * Helper to get cart query condition based on Auth or Session ID.
     */
    private function getCartQuery(Request $request)
    {
        if ($request->user()) {
            return CartItem::where('user_id', $request->user()->id);
        }

        if ($request->hasSession()) {
            $sessionId = $request->session()->getId();
            return CartItem::where('session_id', $sessionId);
        }

        $sessionId = $request->header('X-Session-ID') ?? $request->input('session_id') ?? 'guest';
        return CartItem::where('session_id', $sessionId);
    }

    /**
     * Display a listing of items in the cart.
     */
    /**
     * Helper to compute full cart summary.
     */
    private function getCartSummary(Request $request)
    {
        $cartItems = $this->getCartQuery($request)->with('product')->get();
        $cartCount = $cartItems->sum('quantity');
        $subtotal = $cartItems->sum(function ($item) {
            return $item->product ? ($item->product->effective_price * $item->quantity) : 0;
        });

        $taxRate = (float) \App\Models\SiteSetting::get('tax_rate', 5);
        $standardShippingFee = (float) \App\Models\SiteSetting::get('shipping_fee', 50);
        $freeShippingThreshold = (float) \App\Models\SiteSetting::get('free_shipping_threshold', 500);

        $appliedCoupon = session('coupon');
        $discountAmount = $appliedCoupon ? $appliedCoupon['calculated_discount'] : 0;
        $subtotalAfterDiscount = max(0, $subtotal - $discountAmount);
        $taxAmount = round(($subtotalAfterDiscount * $taxRate) / 100, 2);
        $shippingCost = ($freeShippingThreshold > 0 && $subtotalAfterDiscount >= $freeShippingThreshold) ? 0 : $standardShippingFee;
        $grandTotal = $subtotalAfterDiscount + $taxAmount + $shippingCost;

        return [
            'cart_count' => $cartCount,
            'items_count' => $cartItems->count(),
            'subtotal' => $subtotal,
            'formatted_subtotal' => '₹' . number_format($subtotal, 2),
            'discount_amount' => $discountAmount,
            'formatted_discount' => '₹' . number_format($discountAmount, 2),
            'tax_amount' => $taxAmount,
            'formatted_tax' => '₹' . number_format($taxAmount, 2),
            'shipping_cost' => $shippingCost,
            'formatted_shipping' => $shippingCost == 0 ? 'FREE' : ('₹' . number_format($shippingCost, 2)),
            'grand_total' => $grandTotal,
            'formatted_grand_total' => '₹' . number_format($grandTotal, 2),
        ];
    }

    /**
     * Display a listing of items in the cart.
     */
    public function index(Request $request)
    {
        $cartItems = $this->getCartQuery($request)->with('product')->get();
        $summary = $this->getCartSummary($request);
        
        $total = $cartItems->sum(function ($item) {
            return $item->product ? ($item->product->effective_price * $item->quantity) : 0;
        });

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'summary' => $summary,
                'data' => [
                    'items' => $cartItems,
                    'total' => $total,
                ],
            ]);
        }

        $appliedCoupon = session('coupon');

        return Inertia::render('Cart/Index', compact('cartItems', 'summary', 'appliedCoupon'));
    }

    /**
     * Add item to cart or update existing quantity.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'custom_note' => 'nullable|string',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        $query = $this->getCartQuery($request);
        $cartItem = (clone $query)->where('product_id', $product->id)->first();

        if ($cartItem) {
            $cartItem->quantity += $validated['quantity'];
            if (isset($validated['custom_note'])) {
                $cartItem->custom_note = $validated['custom_note'];
            }
            $cartItem->save();
        } else {
            $cartItem = CartItem::create([
                'user_id' => $request->user()?->id,
                'session_id' => $request->user() ? null : $request->session()->getId(),
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'custom_note' => $validated['custom_note'] ?? null,
            ]);
        }

        $summary = $this->getCartSummary($request);

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'message' => 'Gift added to your shopping bag! 🎁',
                'product_name' => $product->name,
                'cart_count' => $summary['cart_count'],
                'summary' => $summary,
                'data' => $cartItem->load('product'),
            ]);
        }

        return redirect()->back()->with('success', 'Gift added to your shopping bag! 🎁');
    }

    /**
     * Update quantity of specific cart item.
     */
    public function update(Request $request, CartItem $cartItem)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
            'custom_note' => 'nullable|string',
        ]);

        $cartItem->update($validated);
        $cartItem->load('product');

        $itemSubtotal = $cartItem->product ? ($cartItem->product->effective_price * $cartItem->quantity) : 0;
        $summary = $this->getCartSummary($request);

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'message' => 'Cart updated successfully',
                'item_subtotal' => $itemSubtotal,
                'formatted_item_subtotal' => '₹' . number_format($itemSubtotal, 2),
                'cart_count' => $summary['cart_count'],
                'summary' => $summary,
                'data' => $cartItem,
            ]);
        }

        return redirect()->back()->with('success', 'Cart updated successfully');
    }

    /**
     * Remove item from cart.
     */
    public function destroy(Request $request, CartItem $cartItem)
    {
        $cartItem->delete();
        $summary = $this->getCartSummary($request);

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart',
                'cart_count' => $summary['cart_count'],
                'summary' => $summary,
            ]);
        }

        return redirect()->back()->with('success', 'Item removed from cart');
    }

    /**
     * Clear all items from current cart.
     */
    public function clear(Request $request)
    {
        $this->getCartQuery($request)->delete();
        $summary = $this->getCartSummary($request);

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'message' => 'Cart cleared',
                'cart_count' => 0,
                'summary' => $summary,
            ]);
        }

        return redirect()->back()->with('success', 'Cart cleared successfully');
    }
}
