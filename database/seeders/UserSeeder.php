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
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'points' => 1000,
                'membership_level' => 'gold',
                'email_verified_at' => now()
            ]
        );

        // Cashier
        User::firstOrCreate(
            ['email' => 'cashier@example.com'],
            [
                'name' => 'Cashier',
                'password' => Hash::make('password'),
                'role' => 'cashier',
                'points' => 500,
                'membership_level' => 'silver',
                'email_verified_at' => now()
            ]
        );

        // Waiter
        User::firstOrCreate(
            ['email' => 'waiter@example.com'],
            [
                'name' => 'Waiter',
                'password' => Hash::make('password'),
                'role' => 'waiter',
                'points' => 500,
                'membership_level' => 'silver',
                'email_verified_at' => now()
            ]
        );

        // Customer
        User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Customer',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'points' => 0,
                'membership_level' => 'bronze',
                'email_verified_at' => now()
            ]
        );

        // Create account for current user
        User::firstOrCreate(
            ['email' => 'feyr9z@example.com'],
            [
                'name' => 'Feyr9z',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'admin',
                'membership_level' => 'gold',
                'points' => 1000
            ]
        );
    }
}
