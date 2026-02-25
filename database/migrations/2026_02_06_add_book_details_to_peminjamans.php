<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->integer('tahun')->nullable()->after('kategori');
            $table->integer('halaman')->nullable()->after('tahun');
            $table->string('lokasi_rak')->default('Rak A1')->after('halaman');
        });
    }

    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            $table->dropColumn(['tahun', 'halaman', 'lokasi_rak']);
        });
    }
};
