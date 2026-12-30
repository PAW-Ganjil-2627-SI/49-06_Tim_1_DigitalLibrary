<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'staff@example.com'],
            [
                'name' => 'Staff',
                'password' => bcrypt('password'),
                'role' => 'staff',
            ]
        );

        $this->call([
            MemberSeeder::class,
            SupplierSeeder::class,
            AreaSeeder::class,
            BukuSeeder::class,
        ]);
    }
}