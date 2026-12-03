<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\Equipment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $company = Company::firstOrCreate([
            'nama_company' => 'Media Gear Studio',
        ]);

        User::firstOrCreate(
            ['username' => 'admin_demo'],
            [
                'company_id' => $company->id,
                'name' => 'Admin Media Gear',
                'password' => 'password123',
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['username' => 'peminjam_demo'],
            [
                'company_id' => $company->id,
                'name' => 'Budi Peminjam',
                'password' => 'password123',
                'role' => 'peminjam',
            ]
        );

        $kategori = Category::firstOrCreate([
            'company_id' => $company->id,
            'nama_kategori' => 'Kamera & Lensa',
        ]);

        Equipment::firstOrCreate(
            [
                'company_id' => $company->id,
                'nama_alat' => 'Sony A7 III Body Only',
            ],
            [
                'category_id' => $kategori->id,
                'deskripsi' => 'Kamera mirrorless full-frame lengkap dengan 2 baterai',
                'jumlah' => 5,
                'kondisi' => 'Baik',
            ]
        );
    }
}