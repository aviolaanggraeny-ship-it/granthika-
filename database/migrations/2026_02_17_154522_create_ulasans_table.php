<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('ulasans', function (Blueprint $table) {
        // Tambahkan kolom peminjaman_id setelah kolom user_id atau book_id
        $table->unsignedBigInteger('peminjaman_id')->nullable()->after('book_id');
        
        // Opsional: Tambahkan foreign key agar data konsisten
        // $table->foreign('peminjaman_id')->references('id')->on('peminjamans')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('ulasans', function (Blueprint $table) {
        $table->dropColumn('peminjaman_id');
    });
}

};
