<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Define All Granular Permissions
        $permissions = [
            // Category Permissions
            'manage categories',
            'create category',
            'edit category',
            'toggle category',

            // Product Permissions
            'manage products',
            'create product',
            'edit product',
            'toggle product',

            // Banner Permissions
            'manage banners',
            'create banner',
            'edit banner',
            'toggle banner',

            // Service Permissions
            'manage services',
            'create service',
            'edit service',
            'delete service',

            // Header Notice & Site Settings
            'manage site settings',

            // Orders & Reports
            'manage orders',
            'update order status',
            'view sales reports',

            // Users & Permissions Administration
            'manage users',
            'manage roles',
            'manage permissions',
        ];

        foreach ($permissions as $permissionName) {
            Permission::findOrCreate($permissionName, 'web');
        }

        // 2. Create Roles and Assign Permissions

        // Super Admin Role (All Permissions)
        $superAdminRole = Role::findOrCreate('super-admin', 'web');
        $superAdminRole->syncPermissions(Permission::all());

        // Admin Role (All Permissions)
        $adminRole = Role::findOrCreate('admin', 'web');
        $adminRole->syncPermissions(Permission::all());

        // Manager Role (Full Store Operations, excluding User Administration)
        $managerRole = Role::findOrCreate('manager', 'web');
        $managerRole->syncPermissions([
            'manage categories', 'create category', 'edit category', 'toggle category',
            'manage products', 'create product', 'edit product', 'toggle product',
            'manage banners', 'create banner', 'edit banner', 'toggle banner',
            'manage services', 'create service', 'edit service', 'delete service',
            'manage site settings',
            'manage orders', 'update order status',
            'view sales reports',
        ]);

        // Staff / Editor Role (Catalog & Content Management)
        $staffRole = Role::findOrCreate('staff', 'web');
        $staffRole->syncPermissions([
            'manage categories', 'create category', 'edit category',
            'manage products', 'create product', 'edit product',
            'manage banners', 'create banner', 'edit banner',
            'manage services', 'create service', 'edit service',
        ]);

        // Customer Role
        Role::findOrCreate('customer', 'web');

        // 3. Assign super-admin/admin role to existing admin users
        $adminUsers = User::where('email', 'like', '%admin%')
            ->orWhere('id', 1)
            ->get();

        foreach ($adminUsers as $user) {
            $user->assignRole('admin');
            $user->assignRole('super-admin');
        }
    }
}
