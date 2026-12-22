<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sirental.test'],
            [
                'name' => 'Admin SiRental',
                'phone' => '081234567890',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'verification_status' => 'verified',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@sirental.test'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081298765432',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'verification_status' => 'pending',
                'email_verified_at' => now(),
            ]
        );
    }
}
