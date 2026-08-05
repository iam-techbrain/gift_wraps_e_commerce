<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminProfileController extends Controller
{
    /**
     * Display the Admin Profile page styled with Kaiadmin theme.
     */
    public function index()
    {
        $user = Auth::user();
        $totalOrders = Order::count();
        $totalProducts = Product::count();
        $totalCategories = Category::count();

        return view('admin.profile.index', compact('user', 'totalOrders', 'totalProducts', 'totalCategories'));
    }

    /**
     * Update Admin Profile details (Name, Email, Phone, Profile Photo).
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'profile_photo' => 'nullable|image|mimes:jpeg,jpg,png,webp,gif|max:3072',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->has('phone')) {
            $user->phone = $request->phone;
        }

        if ($request->hasFile('profile_photo')) {
            $uploadDir = public_path('uploads/users');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Remove previous custom upload if exists
            if (!empty($user->profile_photo) && !Str::startsWith($user->profile_photo, ['http://', 'https://'])) {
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

        $user->save();

        $notification = [
            'message' => 'Admin Profile Updated Successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->back()->with($notification)->with('success', 'Admin profile details updated successfully!');
    }

    /**
     * Change Admin Account Security Password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Current password does not match.'])->with('error', 'Current password entered is incorrect.');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        $notification = [
            'message' => 'Password Changed Successfully!',
            'alert-type' => 'success'
        ];

        return redirect()->back()->with($notification)->with('success', 'Admin security password changed successfully!');
    }
}
