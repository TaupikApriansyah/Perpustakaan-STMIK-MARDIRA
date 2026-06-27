<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ebook_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('max_file_size_mb')->default(10);
            $table->json('allowed_extensions')->nullable();
            $table->enum('download_permission', ['admin_only', 'admin_and_active_mahasiswa'])->default('admin_only');
            $table->timestamps();
        });

        Schema::create('scan_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->nullable()->constrained('anggotas')->nullOnDelete();
            $table->string('kode_ktm')->nullable();
            $table->enum('jenis_aktivitas', ['scan_peminjaman', 'scan_pengembalian', 'scan_gagal', 'login_mahasiswa', 'login_gagal'])->default('scan_peminjaman');
            $table->text('keterangan')->nullable();
            $table->timestamp('waktu_scan')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scan_logs');
        Schema::dropIfExists('ebook_settings');
    }
};
