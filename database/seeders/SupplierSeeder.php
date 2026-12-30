<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Nusantara Media', '0812-0000-0001', 'Jl. Merdeka No. 10, Bandung', 'Jawa Barat'],
            ['Cakrawala Pustaka', '0812-0000-0002', 'Jl. Pemuda No. 25, Semarang', 'Jawa Tengah'],
            ['Lentera Ilmu', '0812-0000-0003', 'Jl. Diponegoro No. 7, Surabaya', 'Jawa Timur'],
        ] as [$nama, $telp, $alamat, $wilayah]) {
            Supplier::updateOrCreate(['nama_supplier' => $nama], [
                'no_telp' => $telp, 'alamat' => $alamat, 'wilayah_asal' => $wilayah,
            ]);
        }
    }
}