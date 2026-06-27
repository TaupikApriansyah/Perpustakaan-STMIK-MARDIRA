<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL enum default lama menggunakan 'Dipinjam' huruf besar, padahal enum berisi 'dipinjam'.
        DB::statement("ALTER TABLE loans MODIFY status ENUM('dipinjam','dikembalikan') NOT NULL DEFAULT 'dipinjam'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE loans MODIFY status ENUM('dipinjam','dikembalikan') NOT NULL DEFAULT 'dipinjam'");
    }
};
