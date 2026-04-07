<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email_verification_code', 10)->nullable()->after('email_verified_at');
            $table->timestamp('email_verification_code_expires_at')->nullable()->after('email_verification_code');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('industry');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->string('industry', 255)->nullable()->after('company_name');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['email_verification_code', 'email_verification_code_expires_at']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('industry');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('industry')->nullable()->after('company_name');
        });
    }
};
