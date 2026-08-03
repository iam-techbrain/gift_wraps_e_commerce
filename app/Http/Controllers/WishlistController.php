<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Display customer wishlist.
     */
    public function index(Request $request)
    {
        $userId = auth()->id();
        $sessionId = session()->getId();

        if ($userId) {
            $wishlists = Wishlist::with('product.category')->where('user_id', $userId)->latest()->get();
        } else {
            $wishlists = Wishlist::with('product.category')->where('session_id', $sessionId)->latest()->get();
        }

        return view('wishlist.index', compact('wishlists'));
    }

    /**
     * Toggle product in wishlist (Add/Remove via AJAX or Form).
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $productId = $request->product_id;
        $userId = auth()->id();
        $sessionId = session()->getId();

        $query = Wishlist::where('product_id', $productId);
        if ($userId) {
            $query->where('user_id', $userId);
        } else {
            $query->where('session_id', $sessionId);
        }

        $existing = $query->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
            $message = 'Item removed from your wishlist.';
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'session_id' => $userId ? null : $sessionId,
                'product_id' => $productId,
            ]);
            $status = 'added';
            $message = 'Item added to your wishlist!';
        }

        // Calculate updated wishlist count
        $countQuery = Wishlist::query();
        if ($userId) {
            $countQuery->where('user_id', $userId);
        } else {
            $countQuery->where('session_id', $sessionId);
        }
        $count = $countQuery->count();

        if ($request->wantsJson()) {
            return response()->json([
                'status' => $status,
                'message' => $message,
                'count' => $count,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Remove item from wishlist.
     */
    public function destroy(Wishlist $wishlist)
    {
        $userId = auth()->id();
        $sessionId = session()->getId();

        // Check ownership
        if (($userId && $wishlist->user_id == $userId) || (!$userId && $wishlist->session_id == $sessionId)) {
            $wishlist->delete();
            return redirect()->back()->with('success', 'Product removed from wishlist.');
        }

        return redirect()->back()->with('error', 'Unauthorized action.');
    }
}
