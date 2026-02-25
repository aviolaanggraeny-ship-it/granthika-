<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author')->nullable();
            $table->string('publisher')->nullable();
            $table->string('img')->nullable();
            $table->string('isbn')->nullable()->unique();
            $table->string('language')->nullable();
            $table->string('cat')->nullable();
            $table->integer('pages')->nullable();
            $table->integer('year')->nullable();
            $table->integer('views')->default(0);
            $table->date('date')->nullable();
            $table->integer('stok')->default(0);
            $table->string('rak')->nullable();
            $table->string('kode_buku')->nullable()->unique();
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('books');
    }
};
