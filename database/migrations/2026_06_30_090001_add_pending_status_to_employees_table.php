<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah 'Pending' ke enum status, tanpa mengubah data yang sudah ada
        DB::statement("ALTER TABLE employees MODIFY status ENUM('Aktif', 'Non-Aktif', 'Pending') NOT NULL DEFAULT 'Aktif'");
    }

    public function down(): void
    {
        // Catatan: kalau ada baris dengan status 'Pending' saat rollback,
        // baris itu wajib diubah dulu ke 'Aktif'/'Non-Aktif' sebelum down() ini dijalankan,
        // kalau tidak MySQL akan mengosongkan nilainya.
        DB::statement("ALTER TABLE employees MODIFY status ENUM('Aktif', 'Non-Aktif') NOT NULL DEFAULT 'Aktif'");
    }
};
