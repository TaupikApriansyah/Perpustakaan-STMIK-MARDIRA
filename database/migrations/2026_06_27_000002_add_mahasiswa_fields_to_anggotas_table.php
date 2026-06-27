<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anggotas', function (Blueprint $table) {
            if (!Schema::hasColumn('anggotas', 'nim')) {
                $table->string('nim')->nullable()->unique()->after('nama');
            }
            if (!Schema::hasColumn('anggotas', 'kelas')) {
                $table->string('kelas')->nullable()->after('nim');
            }
            if (!Schema::hasColumn('anggotas', 'nomor_ktm')) {
                $table->string('nomor_ktm')->nullable()->unique()->after('kelas');
            }
            if (!Schema::hasColumn('anggotas', 'kode_ktm')) {
                $table->string('kode_ktm')->nullable()->unique()->after('nomor_ktm');
            }
            if (!Schema::hasColumn('anggotas', 'program_studi')) {
                $table->string('program_studi')->nullable()->after('kode_ktm');
            }
            if (!Schema::hasColumn('anggotas', 'fakultas')) {
                $table->string('fakultas')->nullable()->after('program_studi');
            }
            if (!Schema::hasColumn('anggotas', 'status_mahasiswa')) {
                $table->enum('status_mahasiswa', ['aktif', 'nonaktif'])->default('aktif')->after('no_telp');
            }
        });
    }

    public function down(): void
    {
        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropColumn(['nim', 'kelas', 'nomor_ktm', 'kode_ktm', 'program_studi', 'fakultas', 'status_mahasiswa']);
        });
    }
};
