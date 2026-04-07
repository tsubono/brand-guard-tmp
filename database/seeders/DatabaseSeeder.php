<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PrefectureSeeder::class,
            TrademarkClassSeeder::class,
            ProductSeeder::class,
            AdminUserSeeder::class,
            // UserSeeder::class,
            // ExpertUserSeeder::class,
            // ApplicationSeeder::class,
        ]);
    }
}
