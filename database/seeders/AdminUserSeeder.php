<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@nexttech.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '0123456789',
            'address' => '123 Admin Street',
            'city' => 'Hanoi',
            'postal_code' => '100000',
        ]);

        // Create Test User
        User::create([
            'name' => 'Test User',
            'email' => 'user@nexttech.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'phone' => '0987654321',
            'address' => '456 User Street',
            'city' => 'Ho Chi Minh',
            'postal_code' => '700000',
        ]);

        echo "✓ Admin and Test users created successfully!\n";
        echo "  Admin: admin@nexttech.com / admin123\n";
        echo "  User: user@nexttech.com / user123\n";
    }
}
