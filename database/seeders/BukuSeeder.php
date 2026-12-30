<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        Buku::create([
            'judul' => 'Laskar Pelangi',
            'isbn' => '9789793062792',
            'pengarang' => 'Andrea Hirata',
            'tahun_terbit' => 2005,
            'kategori' => 'Novel',
        ]);

        Buku::create([
            'judul' => 'Bumi',
            'isbn' => '9786020332956',
            'pengarang' => 'Tere Liye',
            'tahun_terbit' => 2014,
            'kategori' => 'Fiksi',
        ]);
    }
}