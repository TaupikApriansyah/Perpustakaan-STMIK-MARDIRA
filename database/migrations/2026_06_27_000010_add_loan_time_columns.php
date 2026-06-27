<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (!Schema::hasColumn('loans', 'jam_pinjam')) {
                $table->time('jam_pinjam')->nullable()->after('tanggal_pinjam');
            }
            if (!Schema::hasColumn('loans', 'jam_pengembalian')) {
                $table->time('jam_pengembalian')->nullable()->after('tanggal_pengembalian');
            }
        });
    }

    public function down(): void
    {
        Schema::table('loans', function (Blueprint $table) {
            if (Schema::hasColumn('loans', 'jam_pengembalian')) {
                $table->dropColumn('jam_pengembalian');
            }
            if (Schema::hasColumn('loans', 'jam_pinjam')) {
                $table->dropColumn('jam_pinjam');
            }
        });
    }
};
