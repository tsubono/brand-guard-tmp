<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trademark_class_id')->constrained('trademark_classes')->cascadeOnDelete()->comment('商標区分ID');
            $table->string('name')->nullable()->comment('名前');
            $table->string('name_en')->nullable()->comment('名前 (英語)');
            $table->unsignedInteger('order')->default(0)->comment('順番');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
