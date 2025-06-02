<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => 'admin',
            'membership_level' => 'gold',
            'points' => 1000
        ]);

        // Cashier
        User::create([
            'name' => 'Cashier',
            'email' => 'cashier@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => 'cashier'
        ]);

        // Waiter
        User::create([
            'name' => 'Waiter',
            'email' => 'waiter@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => 'waiter'
        ]);

        // Customer
        User::create([
            'name' => 'Customer',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => 'customer',
            'membership_level' => 'bronze',
            'points' => 0
        ]);

        // Create account for current user
        User::create([
            'name' => 'Feyr9z',
            'email' => 'feyr9z@example.com',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => 'admin',
            'membership_level' => 'gold',
            'points' => 1000
        ]);
    }
}
