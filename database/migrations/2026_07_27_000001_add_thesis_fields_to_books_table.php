<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'nim')) {
                $table->string('nim', 30)->nullable()->after('penulis');
            }

            if (!Schema::hasColumn('books', 'program_studi')) {
                $table->string('program_studi', 150)->nullable()->after('nim');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $columns = [];

            if (Schema::hasColumn('books', 'nim')) {
                $columns[] = 'nim';
            }

            if (Schema::hasColumn('books', 'program_studi')) {
                $columns[] = 'program_studi';
            }

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
