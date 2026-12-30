<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        Area::create([
            'kode_area' => 'A001',
            'jenis' => 'Meja Baca',
            'nomor_lantai' => 1,
            'stopkontak' => true,
            'wifi' => true,
            'status' => 'Tersedia',
        ]);

        Area::create([
            'kode_area' => 'A002',
            'jenis' => 'Bilik Baca',
            'nomor_lantai' => 2,
            'stopkontak' => false,
            'wifi' => true,
            'status' => 'Terpakai',
        ]);
    }
}