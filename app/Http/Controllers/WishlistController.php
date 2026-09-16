<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class WishlistController extends Controller
{
    /**
     * Helper query to get wishlist items for current user or session.
     */
    private function getWishlistQuery()
    {
        $userId = auth()->id();
        $sessionId = session()->getId();

        return Wishlist::where(function ($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId)->orWhere('session_id', $sessionId);
            } else {
                $query->where('session_id', $sessionId);
            }
        });
    }

    /**
     * Display customer wishlist.
     */
    public function index(Request $request)
    {
        $wishlists = $this->getWishlistQuery()
            ->with('product.category')
            ->latest()
            ->get();

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'data' => $wishlists,
            ]);
        }

        return Inertia::render('Wishlist/Index', compact('wishlists'));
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

        $existing = $this->getWishlistQuery()->where('product_id', $productId)->first();

        if ($existing) {
            $existing->delete();
            $status = 'removed';
            $message = 'Item removed from your wishlist.';
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'product_id' => $productId,
            ]);
            $status = 'added';
            $message = 'Item added to your wishlist!';
        }

        $count = $this->getWishlistQuery()->count();

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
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
    public function destroy(Request $request, Wishlist $wishlist)
    {
        $wishlist->delete();
        $count = $this->getWishlistQuery()->count();

        if (!$request->header('X-Inertia') && ($request->is('api/*') || ($request->wantsJson() && !$request->acceptsHtml()))) {
            return response()->json([
                'success' => true,
                'message' => 'Product removed from wishlist.',
                'count' => $count,
            ]);
        }

        return redirect()->back()->with('success', 'Product removed from wishlist.');
    }
}
