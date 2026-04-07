<?php

namespace Database\Seeders;

use App\Models\Prefecture;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $prefecture = Prefecture::first();
        $users = [
            [
                'first_name' => '一郎',
                'last_name' => '出願',
                'first_name_kana' => 'イチロウ',
                'last_name_kana' => 'シュツガン',
                'email' => 'user1@example.com',
                'password' => 'password',
                'company_name' => '株式会社サンプル',
                'tel' => '03-1234-5678',
                'postal_code' => '100-0001',
                'prefecture_id' => $prefecture?->id,
                'address1' => '千代田区',
                'address2' => '1-1-1',
            ],
            [
                'first_name' => '花子',
                'last_name' => '商標',
                'first_name_kana' => 'ハナコ',
                'last_name_kana' => 'ショウヒョウ',
                'email' => 'user2@example.com',
                'password' => 'password',
                'company_name' => 'テスト商事',
                'tel' => '06-9876-5432',
                'postal_code' => '530-0001',
                'prefecture_id' => $prefecture?->id,
                'address1' => '大阪市北区',
                'address2' => '2-2-2',
            ],
        ];

        foreach ($users as $attr) {
            User::firstOrCreate(
                ['email' => $attr['email']],
                $attr
            );
        }
    }
}
