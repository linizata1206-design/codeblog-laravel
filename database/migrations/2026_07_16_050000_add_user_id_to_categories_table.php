<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Tambahkan kolom user_id, nullable dulu supaya data kategori lama
            // (kalau ada) tidak error saat migration dijalankan.
            $table->foreignId('user_id')
                  ->nullable()
                  ->after('id')
                  ->constrained()
                  ->cascadeOnDelete();
        });

        // Kalau ada kategori lama yang belum punya user_id, otomatis
        // di-assign ke user pertama (id = 1) supaya tidak jadi data yatim.
        // Sesuaikan / hapus baris ini kalau tidak diperlukan.
        if (DB::table('categories')->whereNull('user_id')->exists()) {
            $firstUserId = DB::table('users')->orderBy('id')->value('id');
            if ($firstUserId) {
                DB::table('categories')->whereNull('user_id')->update(['user_id' => $firstUserId]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};