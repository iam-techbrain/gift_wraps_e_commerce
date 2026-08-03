<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $oldSessionId = $request->session()->getId();
        $request->authenticate();

        $userId = auth()->id();

        // Migrate guest cart items to user
        if ($oldSessionId && $userId) {
            $guestCartItems = \App\Models\CartItem::where('session_id', $oldSessionId)->get();
            foreach ($guestCartItems as $gItem) {
                $userCartItem = \App\Models\CartItem::where('user_id', $userId)
                    ->where('product_id', $gItem->product_id)
                    ->first();
                if ($userCartItem) {
                    $userCartItem->increment('quantity', $gItem->quantity);
                    $gItem->delete();
                } else {
                    $gItem->update([
                        'user_id' => $userId,
                        'session_id' => null,
                    ]);
                }
            }

            // Migrate guest wishlist items to user
            $guestWishlistItems = \App\Models\Wishlist::where('session_id', $oldSessionId)->get();
            foreach ($guestWishlistItems as $gWish) {
                $userWish = \App\Models\Wishlist::where('user_id', $userId)
                    ->where('product_id', $gWish->product_id)
                    ->first();
                if ($userWish) {
                    $gWish->delete();
                } else {
                    $gWish->update([
                        'user_id' => $userId,
                        'session_id' => null,
                    ]);
                }
            }
        }

        $request->session()->regenerate();

        // if (auth()->check() && auth()->user()->hasRole('admin')) {
        //     return redirect()->intended(route('admin.dashboard', absolute: false));
        // }
        return redirect()->intended(route('home', absolute: false));


    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
