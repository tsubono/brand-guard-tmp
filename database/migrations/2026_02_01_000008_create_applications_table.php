<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()->comment('ユーザーID');
            $table->foreignId('expert_user_id')->nullable()->constrained('expert_users')->nullOnDelete()->comment('専門家ユーザーID');
            $table->string('types')->nullable()->comment('商標の種別');
            $table->string('word_text')->nullable()->comment('文字商標');
            $table->string('word_text_kana')->nullable()->comment('文字商標よみがな');
            $table->string('image_path')->nullable()->comment('図形商標画像パス');
            $table->boolean('is_color_specific')->nullable()->comment('色彩指定の有無');
            $table->boolean('is_word_exists')->nullable()->comment('ロゴ内の文字の有無');
            $table->string('image_text')->nullable()->comment('図形商標文字');
            $table->string('image_text_kana')->nullable()->comment('図形商標文字よみがな');
            $table->text('trademark_content')->nullable()->comment('商標の事業内容および商品（サービス）');
            $table->string('homepage')->nullable()->comment('商標が表示されているサイト');
            $table->string('trademark_checks')->nullable()->comment('出願依頼該当項目');
            $table->text('note')->nullable()->comment('ご不明な点や現在の状況');
            $table->unsignedTinyInteger('earlier_application_country')->nullable()->comment('基礎出願・基礎登録の国');
            $table->string('earlier_application_number')->nullable()->comment('基礎出願番号');
            $table->date('earlier_application_date')->nullable()->comment('基礎出願日付');
            $table->string('earlier_application_file_path')->nullable()->comment('証明書ファイルパス');
            $table->string('j_platpat_id')->nullable()->comment('J-PlatPat検索結果の保存ID');
            $table->string('j_platpat_file_path')->nullable()->comment('J-PlatPat検索結果のスクショパス');
            $table->string('stripe_charge_id')->nullable()->comment('stripe決済ID');
            $table->unsignedTinyInteger('status')->default(1)->comment('ステータス');
            $table->text('memo')->nullable()->comment('管理メモ');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
