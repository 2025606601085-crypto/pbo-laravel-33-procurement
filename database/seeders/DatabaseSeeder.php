<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin Procurement',
            'email' => 'admin@procurement.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Akun Buyer / Staff Pengadaan
        User::create([
            'name' => 'Staff Pengadaan',
            'email' => 'buyer@procurement.test',
            'password' => Hash::make('password'),
            'role' => 'buyer',
        ]);

        // 3. Akun Vendor beserta Profil Perusahaannya
        $vendorUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'vendor@procurement.test',
            'password' => Hash::make('password'),
            'role' => 'vendor',
        ]);

        Vendor::create([
            'user_id' => $vendorUser->id,
            'company_name' => 'PT Mitra Teknologi Nusantara',
            'npwp' => '01.234.567.8-901.000',
            'address' => 'Jl. Sudirman No. 45, Bandar Lampung',
            'phone' => '081234567890',
            'status' => 'verified',
        ]);
    }
}