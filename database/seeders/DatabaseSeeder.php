<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Call Service Seeder
        $this->call([
            LaundryServiceSeeder::class,
        ]);

        // Create Admin
        User::create([
            'name' => 'Admin Laundry',
            'email' => 'admin@laundry.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Admin Pusat No. 1',
            'remember_token' => Str::random(10),
        ]);

        // Create Dummy Customer
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'customer@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '089876543210',
            'address' => 'Jl. Pelanggan Setia No. 45',
            'remember_token' => Str::random(10),
        ]);

    }
}
