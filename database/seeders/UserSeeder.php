<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Demo Landlord
        User::create([
            'name' => 'John Landlord',
            'email' => 'landlord@boardinghub.com',
            'phone' => '+1234567890',
            'role' => 'landlord',
            'password' => Hash::make('password123'),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Create Demo Tenant
        User::create([
            'name' => 'Jane Tenant',
            'email' => 'tenant@boardinghub.com',
            'phone' => '+1234567891',
            'role' => 'tenant',
            'password' => Hash::make('password123'),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        // Create Additional Test Users
        User::create([
            'name' => 'Sarah Landlord',
            'email' => 'sarah@boardinghub.com',
            'phone' => '+1234567892',
            'role' => 'landlord',
            'password' => Hash::make('password123'),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Mike Tenant',
            'email' => 'mike@boardinghub.com',
            'phone' => '+1234567893',
            'role' => 'tenant',
            'password' => Hash::make('password123'),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
    }
}
