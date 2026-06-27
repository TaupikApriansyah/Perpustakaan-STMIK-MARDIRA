<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('penulis');
            $table->string('induk', 20)->unique();
            $table->string('penerbit');
            $table->date('tgl_masuk');
            $table->integer('tahun');
            $table->string('kategori')->nullable()->default('lainnya');
            $table->integer('jumlah_eksemplar')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
