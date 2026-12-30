<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['A-01', 'Meja Baca', 1], ['B-01', 'Bilik Baca', 2], ['B-02', 'Bilik Baca', 2]] as [$kode, $jenis, $lantai]) {
            Area::updateOrCreate(['kode_area' => $kode], [
                'jenis' => $jenis, 'nomor_lantai' => $lantai,
                'stopkontak' => true, 'wifi' => true, 'status' => 'Tersedia',
            ]);
        }
    }
}
