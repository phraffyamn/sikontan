<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ConsultationPackage;

class ConsultationPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name'             => 'Paket Singkat',
                'description'      => 'Konsultasi cepat untuk pertanyaan spesifik seputar pertanahan.',
                'duration_minutes' => 15,
                'price'            => 25000,
                'is_active'        => true,
                'sort_order'       => 1,
            ],
            [
                'name'             => 'Paket Standar',
                'description'      => 'Konsultasi mendalam untuk permasalahan pertanahan umum.',
                'duration_minutes' => 30,
                'price'            => 45000,
                'is_active'        => true,
                'sort_order'       => 2,
            ],
            [
                'name'             => 'Paket Premium',
                'description'      => 'Konsultasi komprehensif untuk kasus pertanahan yang kompleks.',
                'duration_minutes' => 60,
                'price'            => 80000,
                'is_active'        => true,
                'sort_order'       => 3,
            ],
        ];

        foreach ($packages as $pkg) {
            ConsultationPackage::firstOrCreate(['name' => $pkg['name']], $pkg);
        }
    }
}
