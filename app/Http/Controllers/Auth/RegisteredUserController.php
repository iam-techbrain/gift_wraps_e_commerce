<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        $photoPath = null;
        if ($request->hasFile('profile_photo')) {
            $uploadDir = public_path('uploads/users');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $file = $request->file('profile_photo');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            $photoPath = 'uploads/users/' . $filename;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'profile_photo' => $photoPath,
        ]);

        event(new Registered($user));

        $oldSessionId = $request->session()->getId();

        Auth::login($user);

        // Migrate guest cart items to newly registered user
        if ($oldSessionId && $user->id) {
            $guestCartItems = \App\Models\CartItem::where('session_id', $oldSessionId)->get();
            foreach ($guestCartItems as $gItem) {
                $userCartItem = \App\Models\CartItem::where('user_id', $user->id)
                    ->where('product_id', $gItem->product_id)
                    ->first();
                if ($userCartItem) {
                    $userCartItem->increment('quantity', $gItem->quantity);
                    $gItem->delete();
                } else {
                    $gItem->update([
                        'user_id' => $user->id,
                        'session_id' => null,
                    ]);
                }
            }

            // Migrate guest wishlist items to newly registered user
            $guestWishlistItems = \App\Models\Wishlist::where('session_id', $oldSessionId)->get();
            foreach ($guestWishlistItems as $gWish) {
                $userWish = \App\Models\Wishlist::where('user_id', $user->id)
                    ->where('product_id', $gWish->product_id)
                    ->first();
                if ($userWish) {
                    $gWish->delete();
                } else {
                    $gWish->update([
                        'user_id' => $user->id,
                        'session_id' => null,
                    ]);
                }
            }
        }

        return redirect(route('dashboard', absolute: false));
    }
}
