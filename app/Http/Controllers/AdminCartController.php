<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCartController extends Controller
{
    /**
     * Display live customer shopping carts and abandoned bags.
     */
    public function index(Request $request)
    {
        $filterType = $request->get('type', 'all'); // 'all', 'registered', 'guest'
        $search = $request->get('search');

        $query = CartItem::with(['product.category', 'user'])->latest();

        // 1. Filter by Customer Status (Registered vs Guest)
        if ($filterType === 'registered') {
            $query->whereNotNull('user_id');
        } elseif ($filterType === 'guest') {
            $query->whereNull('user_id');
        }

        // 2. Search by Product name, User Name, Email, Phone, or Session ID
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('product', function ($p) use ($search) {
                    $p->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function ($u) use ($search) {
                    $u->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                })
                ->orWhere('session_id', 'like', "%{$search}%")
                ->orWhere('custom_note', 'like', "%{$search}%");
            });
        }

        $cartItems = $query->paginate(20)->withQueryString();

        // 3. Calculate Comprehensive Summary Stats
        $allItems = CartItem::with('product')->get();
        $totalPotentialValue = $allItems->sum(function ($item) {
            return $item->product ? ($item->product->effective_price * $item->quantity) : 0;
        });

        $stats = [
            'total_items' => $allItems->sum('quantity'),
            'total_records' => $allItems->count(),
            'registered_count' => CartItem::whereNotNull('user_id')->count(),
            'guest_count' => CartItem::whereNull('user_id')->count(),
            'total_value' => $totalPotentialValue,
            'unique_registered_users' => CartItem::whereNotNull('user_id')->distinct('user_id')->count('user_id'),
            'unique_guest_sessions' => CartItem::whereNull('user_id')->distinct('session_id')->count('session_id'),
        ];

        return view('admin.cart.index', compact('cartItems', 'stats', 'filterType', 'search'));
    }

    /**
     * Delete a single cart item from admin panel.
     */
    public function destroy(CartItem $cartItem)
    {
        $productName = $cartItem->product?->name ?? 'Cart Item';
        $cartItem->delete();

        return redirect()->back()->with('success', "Item '{$productName}' removed from customer cart.");
    }

    /**
     * Clear all guest carts older than 15 days (Cleanup).
     */
    public function clearOldGuests()
    {
        $deleted = CartItem::whereNull('user_id')
            ->where('updated_at', '<', now()->subDays(15))
            ->delete();

        return redirect()->back()->with('success', "Cleared {$deleted} inactive guest cart items older than 15 days.");
    }
}
