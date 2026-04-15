<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'kunde@test.com'],
            [
                'name' => 'Max Mustermann',
                'password' => Hash::make('test1234'),
                'role' => 'customer',
                'is_confirmed' => true,
                'company' => 'Muster GmbH',
                'phone' => '+49 123 456789',
                'street' => 'Musterstraße 1',
                'zip_city' => '12345 Musterstadt',
                'email_verified_at' => now(),
            ]
        );
        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('test1234'),
                'role' => 'admin',
                'is_confirmed' => true,
                'company' => 'Admin GmbH',
                'phone' => '+49 123 456789',
                'street' => 'Adminstraße 1',
                'zip_city' => '12345 Adminstadt',
                'email_verified_at' => now(),
            ]
        );
    }
}
