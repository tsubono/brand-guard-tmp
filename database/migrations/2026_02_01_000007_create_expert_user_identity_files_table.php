<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expert_user_identity_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_user_id')->constrained('expert_users')->cascadeOnDelete()->comment('専門家ユーザーID');
            $table->unsignedTinyInteger('type')->comment('種別');
            $table->string('path')->comment('ファイルパス');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expert_user_identity_files');
    }
};
