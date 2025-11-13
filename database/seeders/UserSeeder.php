<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin User
        $admin = User::create([
            'role' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'full_name' => 'Admin KosKuy',
            'phone' => '081234567890',
            'avatar_url' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&h=150&fit=crop&crop=face',
            'is_verified' => true,
            'email_verified_at' => now(),
        ]);

        UserProfile::create([
            'user_id' => $admin->id,
            'date_of_birth' => '1985-01-01',
            'gender' => 'male',
            'address' => 'Jl. Admin No. 1, Yogyakarta',
        ]);

        // Kos Owners
        $owners = [
            [
                'email' => 'owner@gmail.com',
                'full_name' => 'Ibu Ratna',
                'phone' => '081234567891',
                'bank_account' => '1234567890',
                'bank_name' => 'BCA',
            ],
            [
                'email' => 'budi@KosKuy.com',
                'full_name' => 'Budi Santoso',
                'phone' => '081234567892',
                'bank_account' => '2345678901',
                'bank_name' => 'Mandiri',
            ],
            [
                'email' => 'sari@KosKuy.com',
                'full_name' => 'Sari Dewi',
                'phone' => '081234567893',
                'bank_account' => '3456789012',
                'bank_name' => 'BNI',
            ],
        ];

        foreach ($owners as $ownerData) {
            $owner = User::create([
                'role' => 'owner',
                'email' => $ownerData['email'],
                'password' => Hash::make('owner123'),
                'full_name' => $ownerData['full_name'],
                'phone' => $ownerData['phone'],
                'avatar_url' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150&h=150&fit=crop&crop=face',
                'is_verified' => true,
                'email_verified_at' => now(),
            ]);

            UserProfile::create([
                'user_id' => $owner->id,
                'date_of_birth' => '1975-01-01',
                'gender' => 'female',
                'address' => 'Jl. Pemilik Kos No. 1, Yogyakarta',
                'bank_account' => $ownerData['bank_account'],
                'bank_name' => $ownerData['bank_name'],
            ]);
        }

        // Tenants
        $tenants = [
            [
                'email' => 'penyewa@gmail.com',
                'full_name' => 'Andini Sari',
                'phone' => '081234567894',
            ],
            [
                'email' => 'diah@KosKuy.com',
                'full_name' => 'Diah Permata',
                'phone' => '081234567895',
            ],
            [
                'email' => 'rina@KosKuy.com',
                'full_name' => 'Rina Nur',
                'phone' => '081234567896',
            ],
            [
                'email' => 'citra@KosKuy.com',
                'full_name' => 'Citra Wijaya',
                'phone' => '081234567897',
            ],
            [
                'email' => 'budi_tenant@KosKuy.com',
                'full_name' => 'Budi Pratama',
                'phone' => '081234567898',
            ],
        ];

        foreach ($tenants as $tenantData) {
            $tenant = User::create([
                'role' => 'tenant',
                'email' => $tenantData['email'],
                'password' => Hash::make('penyewa123'),
                'full_name' => $tenantData['full_name'],
                'phone' => $tenantData['phone'],
                'avatar_url' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=150&h=150&fit=crop&crop=face',
                'is_verified' => true,
                'email_verified_at' => now(),
            ]);

            UserProfile::create([
                'user_id' => $tenant->id,
                'date_of_birth' => '2000-01-01',
                'gender' => 'female',
                'address' => 'Jl. Mahasiswa No. 1, Yogyakarta',
            ]);
        }
    }
}