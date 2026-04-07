<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trademark_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('区分名');
            $table->text('description')->nullable()->comment('説明');
            $table->string('keyword')->nullable()->comment('キーワード');
            $table->unsignedInteger('order')->default(0)->comment('順番');
            $table->unsignedTinyInteger('type')->default(1)->comment('区分: 1=商品, 2=サービス');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trademark_classes');
    }
};
