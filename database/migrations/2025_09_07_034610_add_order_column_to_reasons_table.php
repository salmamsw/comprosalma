<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom 'order' ke tabel 'reasons'
     */
    public function up(): void
    {
        Schema::table('reasons', function (Blueprint $table) {
            $table->integer('order')->default(0)->after('icon');
        });
    }

    /**
     * Hapus kolom 'order' dari tabel 'reasons'
     */
    public function down(): void
    {
        Schema::table('reasons', function (Blueprint $table) {
            $table->dropColumn('order');
        });
    }
};
