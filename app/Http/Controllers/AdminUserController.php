<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminUserController extends Controller
{
    /**
     * Display a listing of users, roles, and permissions.
     */
    public function index(Request $request)
    {
        $users = User::with('roles', 'permissions')->latest()->paginate(15);
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();

        return view('admin.users.index', compact('users', 'roles', 'permissions'));
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
            'role' => ['nullable', 'string', 'exists:roles,name'],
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
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'profile_photo' => $photoPath,
        ]);

        if (!empty($validated['role'])) {
            $user->assignRole($validated['role']);
        } else {
            $user->assignRole('customer');
        }

        return redirect()->back()->with('success', 'User created successfully with role ' . ($validated['role'] ?? 'customer'));
    }

    /**
     * Update user roles and direct permissions.
     */
    public function updateRoles(Request $request, User $user)
    {
        $validated = $request->validate([
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        // Sync roles
        $user->syncRoles($validated['roles'] ?? []);

        // Sync direct permissions
        $user->syncPermissions($validated['permissions'] ?? []);

        return redirect()->back()->with('success', 'User roles and permissions updated successfully!');
    }

    /**
     * Create a new Role.
     */
    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
        ]);

        $role = Role::create(['name' => strtolower($validated['name'])]);

        if (!empty($validated['permissions'])) {
            $role->syncPermissions($validated['permissions']);
        }

        return redirect()->back()->with('success', 'Role "' . $role->name . '" created successfully!');
    }

    /**
     * Create a new Permission.
     */
    public function storePermission(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'unique:permissions,name'],
        ]);

        $permission = Permission::create(['name' => strtolower($validated['name'])]);

        return redirect()->back()->with('success', 'Permission "' . $permission->name . '" created successfully!');
    }

    /**
     * Delete user.
     */
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'You cannot delete your own logged in account!');
        }

        if ($user->profile_photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_photo)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_photo);
        }

        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}
