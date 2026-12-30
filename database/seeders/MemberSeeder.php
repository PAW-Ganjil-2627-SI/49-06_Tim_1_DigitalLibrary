<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        Member::create([
            'member_number' => '2026001',
            'card_number' => 'CARD2026001',
            'name' => 'Neysa',
            'email' => 'neysa@example.com',
            'phone' => '081234567890',
            'address' => 'Bandung',
            'membership_type' => 'Mahasiswa',
            'joined_at' => '2026-12-30',
            'expires_at' => '2027-12-30',
            'status' => 'Aktif',
        ]);

        Member::create([
            'member_number' => '2026002',
            'card_number' => 'CARD2026002',
            'name' => 'Andi',
            'email' => 'andi@example.com',
            'phone' => '081234567891',
            'address' => 'Jakarta',
            'membership_type' => 'Umum',
            'joined_at' => '2026-12-30',
            'expires_at' => '2027-12-30',
            'status' => 'Aktif',
        ]);
    }
}