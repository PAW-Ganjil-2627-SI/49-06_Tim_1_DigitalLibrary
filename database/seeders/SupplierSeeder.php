<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::create([
            'nama_supplier' => 'PT Pustaka Jaya',
            'no_telp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 10',
            'wilayah_asal' => 'Bandung',
        ]);

        Supplier::create([
            'nama_supplier' => 'CV Buku Nusantara',
            'no_telp' => '081234567891',
            'alamat' => 'Jl. Sudirman No. 20',
            'wilayah_asal' => 'Jakarta',
        ]);
    }
}