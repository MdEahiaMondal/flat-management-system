<?php


namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567890',
            'address' => '123 Admin Street, Admin City',
        ]);
        $admin->assignRole('admin');

        // Create House Owners
        $houseOwner1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567891',
            'address' => '456 Owner Street, Owner City',
        ]);
        $houseOwner1->assignRole('house_owner');

        $houseOwner2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567892',
            'address' => '789 Owner Avenue, Owner Town',
        ]);
        $houseOwner2->assignRole('house_owner');

        // Create Tenants
        $tenant1 = User::create([
            'name' => 'Alice Johnson',
            'email' => 'alice@example.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567893',
            'address' => '321 Tenant Lane, Tenant City',
            'assigned_to' => $houseOwner1->id,
        ]);
        $tenant1->assignRole('tenant');

        $tenant2 = User::create([
            'name' => 'Bob Wilson',
            'email' => 'bob@example.com',
            'password' => Hash::make('password'),
            'phone' => '+1234567894',
            'address' => '654 Tenant Road, Tenant Town',
            'assigned_to' => $houseOwner2->id,
        ]);
        $tenant2->assignRole('tenant');
    }
}
