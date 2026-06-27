<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'status_ebook')) {
                $table->enum('status_ebook', ['ada', 'tidak_ada'])->default('tidak_ada')->after('jumlah_eksemplar');
            }
            if (!Schema::hasColumn('books', 'file_ebook')) {
                $table->string('file_ebook')->nullable()->after('status_ebook');
            }
            if (!Schema::hasColumn('books', 'nama_file_ebook')) {
                $table->string('nama_file_ebook')->nullable()->after('file_ebook');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['status_ebook', 'file_ebook', 'nama_file_ebook']);
        });
    }
};
