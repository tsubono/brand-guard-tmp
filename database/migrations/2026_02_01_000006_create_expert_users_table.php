<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expert_users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('氏名');
            $table->string('email')->comment('メールアドレス');
            $table->string('password')->comment('パスワード');
            $table->string('register_number')->nullable()->comment('登録番号');
            $table->string('office_name')->nullable()->comment('所属事務所名');
            $table->string('tel')->nullable()->comment('電話');
            $table->string('country')->nullable()->comment('国');
            $table->string('address')->nullable()->comment('住所');
            $table->string('homepage')->nullable()->comment('Webサイト');
            $table->unsignedTinyInteger('specialty_type')->nullable()->comment('専門区分');
            $table->unsignedTinyInteger('language')->nullable()->comment('対応言語');
            $table->text('business_type')->nullable()->comment('取扱い業種');
            $table->text('price')->nullable()->comment('料金情報');
            $table->string('bank_name')->nullable()->comment('銀行名');
            $table->string('branch_name')->nullable()->comment('支店名');
            $table->string('account_type')->nullable()->comment('口座種別');
            $table->string('account_number')->nullable()->comment('口座番号');
            $table->string('account_name')->nullable()->comment('口座名義');
            $table->string('invoice_number')->nullable()->comment('インボイス番号');
            $table->unsignedInteger('achievement_count')->nullable()->comment('取扱件数');
            $table->text('achievement_example')->nullable()->comment('代表事例');
            $table->text('awards')->nullable()->comment('受賞・認定');
            $table->unsignedTinyInteger('tax_classification')->nullable()->comment('税区分');
            $table->text('overseas_remittance_info')->nullable()->comment('海外送金情報');
            $table->text('service_hours')->nullable()->comment('対応時間帯');
            $table->unsignedTinyInteger('interview_method')->nullable()->comment('面談方法');
            $table->string('letter_of_attorney_template_path')->nullable()->comment('委任状テンプレートパス');
            $table->string('estimate_template_path')->nullable()->comment('見積書テンプレートパス');
            $table->string('invoice_template_path')->nullable()->comment('請求書の雛形パス');
            $table->text('check_flow')->nullable()->comment('利益相反チェックのフロー');
            $table->text('post_involvement')->nullable()->comment('過去関与先');
            $table->rememberToken();
            $table->string('api_token')->nullable()->comment('API token');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expert_users');
    }
};
