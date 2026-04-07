<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Models\Application;
use App\Models\ExpertUser;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $experts = ExpertUser::all();
        $products = Product::all();

        if ($users->isEmpty() || $products->isEmpty()) {
            return;
        }

        $statuses = [ApplicationStatus::New, ApplicationStatus::InProgress, ApplicationStatus::Completed];

        foreach (range(1, 15) as $i) {
            $app = Application::create([
                'user_id' => $users->random()->id,
                'word_text' => "サンプル商標{$i}",
                'word_text_kana' => "サンプルショウヒョウ{$i}",
                'expert_user_id' => $experts->isNotEmpty() && $i % 2 === 0 ? $experts->random()->id : null,
                'status' => $statuses[array_rand($statuses)],
                'trademark_content' => "ダミーの事業内容・商品説明 {$i}",
            ]);
            $app->products()->sync($products->random(random_int(1, min(3, $products->count())))->pluck('id'));
        }
    }
}
