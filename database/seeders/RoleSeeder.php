<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        // Create Permissions
        $manageOrders = Permission::firstOrCreate(['name' => 'manage orders']);
        $viewReports = Permission::firstOrCreate(['name' => 'view reports']);

        // Assign permissions to admin
        $adminRole->givePermissionTo([$manageOrders, $viewReports]);

        // Assign admin role to first user or existing users if needed
        $firstUser = User::first();
        if ($firstUser) {
            $firstUser->assignRole('admin');
        }
    }
}
