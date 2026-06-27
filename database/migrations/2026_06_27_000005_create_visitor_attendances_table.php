<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitor_attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->nullable()->constrained('anggotas')->nullOnDelete();
            $table->string('nim', 30);
            $table->string('nama');
            $table->string('program_studi')->nullable();
            $table->string('foto_verifikasi')->nullable();
            $table->enum('metode_verifikasi', ['data_mahasiswa', 'foto', 'data_dan_foto'])->default('data_mahasiswa');
            $table->enum('status_verifikasi', ['valid', 'tidak_valid'])->default('valid');
            $table->timestamp('waktu_absen')->useCurrent();
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['nim', 'waktu_absen']);
            $table->index('program_studi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_attendances');
    }
};
