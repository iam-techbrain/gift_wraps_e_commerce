<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $testUsers = [
            [
                'name' => 'Shubham Kumar',
                'email' => 'shubham@gmail.com',
                'password' => Hash::make('password123'),
                'phone' => '+91 98350 12458',
                'address' => 'Flat No. 402, Royal Residency, Near Pillar No. 58, Gola Road, Danapur',
                'city' => 'Patna',
                'state' => 'Bihar',
                'pincode' => '801503',
            ],
            [
                'name' => 'Gifts & Wraps Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password123'),
                'phone' => '+91 88477 64659',
                'address' => 'Shop No. 12, Ground Floor, City Center Mall, Fraser Road',
                'city' => 'Patna',
                'state' => 'Bihar',
                'pincode' => '800001',
            ],
            [
                'name' => 'Rohan Sharma (Tester)',
                'email' => 'tester@tmail.com',
                'password' => Hash::make('password123'),
                'phone' => '+91 98112 34567',
                'address' => 'Tower B, Flat 804, DLF Cyber City, Sector 25, Golf Course Road',
                'city' => 'Gurugram',
                'state' => 'Haryana',
                'pincode' => '122002',
            ],
            [
                'name' => 'Priya Verma',
                'email' => 'priya.verma@example.com',
                'password' => Hash::make('password123'),
                'phone' => '+91 98201 54321',
                'address' => 'B-304, Palm Grove Apartments, Central Avenue, Hiranandani Gardens, Powai',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pincode' => '400076',
            ],
            [
                'name' => 'Aarav Patel',
                'email' => 'aarav.patel@example.com',
                'password' => Hash::make('password123'),
                'phone' => '+91 99008 76543',
                'address' => 'Villa 14, Green Meadows, Near Wipro Circle, Whitefield',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'pincode' => '560066',
            ],
            [
                'name' => 'Ananya Sen',
                'email' => 'ananya.sen@example.com',
                'password' => Hash::make('password123'),
                'phone' => '+91 98300 98765',
                'address' => 'Flat 5A, Mani Vista, Block EP & GP, Sector V, Salt Lake',
                'city' => 'Kolkata',
                'state' => 'West Bengal',
                'pincode' => '700091',
            ],
        ];

        foreach ($testUsers as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
