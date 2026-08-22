<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('komentars', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('batik_id')->constrained('users')->nullOnDelete();
            $table->boolean('is_positif')->default(true)->after('rating');
        });
    }

    public function down(): void
    {
        Schema::table('komentars', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'is_positif']);
        });
    }
};