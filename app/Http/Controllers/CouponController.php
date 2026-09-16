<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CouponController extends Controller
{
    /**
     * Admin: Display list of coupons.
     */
    public function adminIndex()
    {
        $coupons = Coupon::latest()->get();
        return view('admin.coupons.index', compact('coupons'));
    }

    /**
     * Admin: Store new coupon.
     */
    public function adminStore(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:coupons,code',
            'discount_type' => 'required|in:fixed,percent',
            'discount_amount' => 'required|numeric|min:0.01',
            'min_order_amount' => 'nullable|numeric|min:0',
            'valid_until' => 'nullable|date',
        ]);

        Coupon::create([
            'code' => strtoupper(trim($request->code)),
            'discount_type' => $request->discount_type,
            'discount_amount' => $request->discount_amount,
            'min_order_amount' => $request->min_order_amount ?? 0,
            'valid_until' => $request->valid_until,
            'status' => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Coupon code created successfully!');
    }

    /**
     * Admin: Toggle coupon status.
     */
    public function adminToggle($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->status = !$coupon->status;
        $coupon->save();

        return redirect()->back()->with('success', 'Coupon status updated!');
    }

    /**
     * Admin: Delete coupon.
     */
    public function adminDestroy($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return redirect()->back()->with('success', 'Coupon deleted successfully!');
    }

    /**
     * Frontend: Apply coupon to current user/session cart.
     */
    public function apply(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $code = strtoupper(trim($request->code));
        $coupon = Coupon::where('code', $code)->where('status', 1)->first();

        if (!$coupon) {
            if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
                return response()->json(['success' => false, 'message' => 'Invalid or expired coupon code.'], 422);
            }
            return redirect()->back()->with('error', 'Invalid or expired coupon code.');
        }

        if ($coupon->valid_until && $coupon->valid_until->isPast()) {
            if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
                return response()->json(['success' => false, 'message' => 'This coupon has expired.'], 422);
            }
            return redirect()->back()->with('error', 'This coupon has expired.');
        }

        // Calculate Cart Subtotal
        if ($request->user()) {
            $cartItems = CartItem::where('user_id', $request->user()->id)->with('product')->get();
        } else {
            $sessionId = $request->session()->getId();
            $cartItems = CartItem::where('session_id', $sessionId)->with('product')->get();
        }

        $subtotal = $cartItems->sum(fn ($item) => $item->subtotal);

        if ($subtotal < $coupon->min_order_amount) {
            $msg = "Minimum order amount of ₹{$coupon->min_order_amount} required to use this coupon.";
            if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->back()->with('error', $msg);
        }

        $discount = $coupon->calculateDiscount($subtotal);

        Session::put('coupon', [
            'code' => $coupon->code,
            'discount_type' => $coupon->discount_type,
            'discount_amount' => $coupon->discount_amount,
            'calculated_discount' => $discount,
        ]);

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'message' => "Coupon '{$coupon->code}' applied successfully!",
                'coupon' => Session::get('coupon')
            ]);
        }

        return redirect()->back()->with('success', "Coupon '{$coupon->code}' applied successfully!");
    }

    /**
     * Frontend: Remove applied coupon.
     */
    public function remove(Request $request)
    {
        Session::forget('coupon');

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json(['success' => true, 'message' => 'Coupon removed successfully.']);
        }

        return redirect()->back()->with('success', 'Coupon removed successfully.');
    }
}
