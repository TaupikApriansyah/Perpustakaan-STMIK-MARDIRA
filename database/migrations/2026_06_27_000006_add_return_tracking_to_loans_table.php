<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (!Schema::hasColumn('loans', 'tanggal_pengembalian')) {
                $table->date('tanggal_pengembalian')->nullable()->after('tanggal_kembali');
            }
            if (!Schema::hasColumn('loans', 'returned_by')) {
                $table->enum('returned_by', ['admin', 'mahasiswa'])->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (Schema::hasColumn('loans', 'returned_by')) {
                $table->dropColumn('returned_by');
            }
            if (Schema::hasColumn('loans', 'tanggal_pengembalian')) {
                $table->dropColumn('tanggal_pengembalian');
            }
        });
    }
};
