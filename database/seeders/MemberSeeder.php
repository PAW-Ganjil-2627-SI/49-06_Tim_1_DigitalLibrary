<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['AGT-2026-00001', 'Budi Santoso', 'Mahasiswa'], ['AGT-2026-00002', 'Siti Aminah', 'Umum'], ['AGT-2026-00003', 'Rina Lestari', 'Dosen']] as [$no, $nama, $tipe]) {
            Member::updateOrCreate(['member_number' => $no], [
                'card_number' => "CARD-$no", 'name' => $nama, 'membership_type' => $tipe,
                'joined_at' => '2026-01-10', 'expires_at' => '2027-01-10', 'status' => 'Aktif',
            ]);
        }
    }
}
