<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Inertia\Inertia;

class ProfileController extends Controller
{
    /**
     * Display the user's main profile dashboard page.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $ordersCount = \App\Models\Order::where('user_id', $user->id)->count();
        $recentOrders = \App\Models\Order::where('user_id', $user->id)->with('items.product')->latest()->take(5)->get();
        $wishCount = \App\Models\Wishlist::where('user_id', $user->id)->count();
        $cartCount = \App\Models\CartItem::where('user_id', $user->id)->sum('quantity');
        $serviceInquiries = \App\Models\ServiceInquiry::where('user_id', $user->id)->latest()->take(5)->get();

        return Inertia::render('Dashboard', compact('ordersCount', 'recentOrders', 'wishCount', 'cartCount', 'serviceInquiries'));
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request)
    {
        return Inertia::render('Profile/Edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());

        if ($request->hasFile('profile_photo')) {
            $uploadDir = public_path('uploads/users');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            if (!empty($user->profile_photo) && !\Illuminate\Support\Str::startsWith($user->profile_photo, ['http://', 'https://'])) {
                $oldPath = public_path($user->profile_photo);
                if (file_exists($oldPath)) {
                    @unlink($oldPath);
                }
            }

            $file = $request->file('profile_photo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $user->profile_photo = 'uploads/users/' . $filename;
        }

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
