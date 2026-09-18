<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $sessionId = $request->hasSession() ? $request->session()->getId() : null;

        $cartCount = 0;
        $wishlistCount = 0;

        try {
            if ($user) {
                $cartCount = (int) \App\Models\CartItem::where('user_id', $user->id)->sum('quantity');
                $wishlistCount = (int) \App\Models\Wishlist::where('user_id', $user->id)->count();
            } elseif ($sessionId) {
                $cartCount = (int) \App\Models\CartItem::where('session_id', $sessionId)->sum('quantity');
                $wishlistCount = (int) \App\Models\Wishlist::where('session_id', $sessionId)->count();
            }
        } catch (\Throwable $e) {
            // fallback if table is empty or migrating
        }

        $categories = [];
        try {
            $categories = \App\Models\Category::where('is_active', true)
                ->select('id', 'name', 'slug')
                ->take(12)
                ->get();
        } catch (\Throwable $e) {}

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? null,
                    'address' => $user->address ?? null,
                    'city' => $user->city ?? null,
                    'postal_code' => $user->postal_code ?? null,
                    'profile_photo_url' => $user->profile_photo ? (
                        \Illuminate\Support\Str::startsWith($user->profile_photo, ['http://', 'https://']) ? $user->profile_photo : (
                            \Illuminate\Support\Str::startsWith($user->profile_photo, 'uploads/') ? asset($user->profile_photo) : asset('storage/' . $user->profile_photo)
                        )
                    ) : null,
                    'is_admin' => method_exists($user, 'hasRole') ? $user->hasRole('admin') : false,
                ] : null,
            ],
            'cart_count' => $cartCount,
            'wishlist_count' => $wishlistCount,
            'categories' => $categories,
            'top_announcement' => \App\Models\SiteSetting::get('top_announcement', '✨ Complimentary gift wrap on orders above ₹999 | Free Delivery across India'),
            'site_logo' => \App\Models\SiteSetting::get('site_logo') 
                ? asset(\App\Models\SiteSetting::get('site_logo')) 
                : asset('assets/users/images/gifts-and-wraps-logo.png'),
            'site_favicon' => \App\Models\SiteSetting::get('site_favicon') 
                ? asset(\App\Models\SiteSetting::get('site_favicon')) 
                : asset('assets/users/images/user_favicon.png'),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'info' => fn () => $request->session()->get('info'),
            ],
            'csrf_token' => csrf_token(),
        ];
    }
}
