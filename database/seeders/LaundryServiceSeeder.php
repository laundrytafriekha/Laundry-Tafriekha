<?php

namespace Database\Seeders;

use App\Models\LaundryService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaundryServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing services to avoid duplicates/confusion
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        LaundryService::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $services = [
            // A. Cuci Kering Setrika (CKS)
            ['name' => 'CKS Reguler 4 Hari', 'unit_type' => 'kg', 'price' => 6000, 'description' => 'Cuci Kering Setrika, Selesai 4 Hari'],
            ['name' => 'CKS Reguler 3 Hari', 'unit_type' => 'kg', 'price' => 7000, 'description' => 'Cuci Kering Setrika, Selesai 3 Hari'],
            ['name' => 'CKS Reguler 2 Hari', 'unit_type' => 'kg', 'price' => 9000, 'description' => 'Cuci Kering Setrika, Selesai 2 Hari'],
            ['name' => 'CKS Express >1 Hari', 'unit_type' => 'kg', 'price' => 13000, 'description' => 'Cuci Kering Setrika, Kilat > 24 Jam'],
            ['name' => 'CKS Express <24 Jam', 'unit_type' => 'kg', 'price' => 18000, 'description' => 'Cuci Kering Setrika, Selesai dalam 24 Jam'],
            ['name' => 'CKS Express <12 Jam', 'unit_type' => 'kg', 'price' => 25000, 'description' => 'Cuci Kering Setrika, Selesai dalam 12 Jam'],
            ['name' => 'CKS Express <6 Jam', 'unit_type' => 'kg', 'price' => 35000, 'description' => 'Cuci Kering Setrika, Super Kilat 6 Jam'],

            // B. Cuci Kering (CK)
            ['name' => 'CK Reguler 4 Hari', 'unit_type' => 'kg', 'price' => 5000, 'description' => 'Cuci Kering (Tanpa Setrika), Selesai 4 Hari'],
            ['name' => 'CK Reguler 3 Hari', 'unit_type' => 'kg', 'price' => 6000, 'description' => 'Cuci Kering (Tanpa Setrika), Selesai 3 Hari'],
            ['name' => 'CK Reguler 2 Hari', 'unit_type' => 'kg', 'price' => 7500, 'description' => 'Cuci Kering (Tanpa Setrika), Selesai 2 Hari'],
            ['name' => 'CK Express >1 Hari', 'unit_type' => 'kg', 'price' => 10000, 'description' => 'Cuci Kering (Tanpa Setrika), Kilat > 24 Jam'],
            ['name' => 'CK Express <24 Jam', 'unit_type' => 'kg', 'price' => 14000, 'description' => 'Cuci Kering (Tanpa Setrika), Selesai 24 Jam'],
            ['name' => 'CK Express <12 Jam', 'unit_type' => 'kg', 'price' => 20000, 'description' => 'Cuci Kering (Tanpa Setrika), Selesai 12 Jam'],
            ['name' => 'CK Express <6 Jam', 'unit_type' => 'kg', 'price' => 30000, 'description' => 'Cuci Kering (Tanpa Setrika), Selesai 6 Jam'],

            // C. Setrika Saja (SS)
            ['name' => 'SS Reguler 4 Hari', 'unit_type' => 'kg', 'price' => 4600, 'description' => 'Setrika Saja, Selesai 4 Hari'],
            ['name' => 'SS Reguler 3 Hari', 'unit_type' => 'kg', 'price' => 5600, 'description' => 'Setrika Saja, Selesai 3 Hari'],
            ['name' => 'SS Reguler 2 Hari', 'unit_type' => 'kg', 'price' => 6600, 'description' => 'Setrika Saja, Selesai 2 Hari'],
            ['name' => 'SS Express 1 Hari', 'unit_type' => 'kg', 'price' => 8800, 'description' => 'Setrika Saja, Kilat 1 Hari'],
            ['name' => 'SS Express <24 Jam', 'unit_type' => 'kg', 'price' => 12000, 'description' => 'Setrika Saja, Selesai dalam 24 Jam'],
        ];

        foreach ($services as $service) {
            LaundryService::create(array_merge($service, [
                'is_express_available' => false, // Feature deprecated in favor of specific Express items
                'express_surcharge_percent' => 0
            ]));
        }
    }
}
