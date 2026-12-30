<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Laskar Pelangi', '9789793062792', 'Andrea Hirata', 2005, 'Sastra'],
            ['Bumi Manusia', '9789799731234', 'Pramoedya Ananta Toer', 1980, 'Sastra'],
            ['Negeri 5 Menara', '9789792248616', 'Ahmad Fuadi', 2009, 'Buku Fiksi'],
        ] as [$judul, $isbn, $pengarang, $tahun, $kategori]) {
            Buku::updateOrCreate(['isbn' => $isbn], [
                'judul' => $judul, 'pengarang' => $pengarang,
                'tahun_terbit' => $tahun, 'kategori' => $kategori,
            ]);
        }
    }
}
