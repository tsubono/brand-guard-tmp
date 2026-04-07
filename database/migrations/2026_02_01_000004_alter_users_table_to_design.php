<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->after('id')->comment('担当者姓')->nullable();
            $table->string('last_name')->comment('担当者名')->nullable();
            $table->string('first_name_kana')->comment('担当者姓(ふりがな)')->nullable();
            $table->string('last_name_kana')->comment('担当者名(ふりがな)')->nullable();
            $table->string('company_name')->nullable()->comment('会社名');
            $table->unsignedTinyInteger('industry')->nullable()->comment('業種');
            $table->string('department')->nullable()->comment('部署');
            $table->string('tel')->nullable()->comment('電話番号');
            $table->string('notify_email')->nullable()->comment('通知用メール');
            $table->unsignedTinyInteger('language')->nullable()->comment('言語');
            $table->string('country')->nullable()->comment('国');
            $table->string('postal_code')->nullable()->comment('郵便番号');
            $table->foreignId('prefecture_id')->nullable()->constrained('prefectures')->nullOnDelete()->comment('都道府県ID');
            $table->string('address1')->nullable()->comment('市区町村');
            $table->string('address2')->nullable()->comment('丁目・番地、建物名、部屋番号');
            $table->string('invoice_name')->nullable()->comment('請求書宛名');
            $table->string('invoice_address')->nullable()->comment('請求住所');
            $table->string('invoice_email')->nullable()->comment('請求メール');
            $table->unsignedTinyInteger('payment_method')->nullable()->comment('支払方法');
            $table->string('stripe_customer_id')->nullable()->comment('stripe顧客ID');
            $table->unsignedTinyInteger('role')->nullable()->comment('権限');
            $table->string('homepage')->nullable()->comment('ウェブサイトURL');
            $table->string('api_token')->nullable()->comment('API token');
            $table->softDeletes();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropForeign(['prefecture_id']);
            $table->dropColumn([
                'first_name', 'last_name', 'first_name_kana', 'last_name_kana',
                'company_name', 'industry', 'department', 'tel', 'notify_email',
                'language', 'country', 'postal_code', 'address1', 'address2',
                'invoice_name', 'invoice_address', 'invoice_email', 'payment_method',
                'stripe_customer_id', 'role', 'homepage', 'api_token',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->after('id');
        });
    }
};
