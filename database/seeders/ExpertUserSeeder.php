<?php

namespace Database\Seeders;

use App\Models\ExpertUser;
use Illuminate\Database\Seeder;

class ExpertUserSeeder extends Seeder
{
    public function run(): void
    {
        $experts = [
            ['name' => '弁理士 太郎', 'email' => 'expert1@example.com', 'password' => 'password', 'register_number' => '12345', 'office_name' => '特許事務所サンプル'],
            ['name' => '弁理士 花子', 'email' => 'expert2@example.com', 'password' => 'password', 'register_number' => '67890', 'office_name' => '商標サポートオフィス'],
        ];

        foreach ($experts as $attr) {
            ExpertUser::firstOrCreate(
                ['email' => $attr['email']],
                $attr
            );
        }
    }
}
