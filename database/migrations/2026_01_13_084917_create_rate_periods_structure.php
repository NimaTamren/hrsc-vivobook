<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat Tabel Master Period
        Schema::create('rate_periods', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: "Tarif Awal 2025"
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(false); // Hanya 1 period yang boleh true
            $table->timestamps();
        });

        // 2. Modifikasi Tabel Rates (Anak)
        Schema::table('transport_rates', function (Blueprint $table) {
            // Tambah Foreign Key ke Period
            $table->foreignId('period_id')->nullable()->after('id')->constrained('rate_periods')->onDelete('cascade');
        });

        // --- MIGRASI DATA LAMA (PENTING) ---
        // Kita buatkan 1 Period Default untuk menampung data yang sudah ada sekarang
        $periodId = DB::table('rate_periods')->insertGetId([
            'name' => 'Tarif Awal (Legacy)',
            'start_date' => now(),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Masukkan semua rate yang ada sekarang ke Period Default ini
        DB::table('transport_rates')->update(['period_id' => $periodId]);

        // 3. Bersihkan Kolom Lama (Clean Up)
        Schema::table('transport_rates', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'archived_at']);
        });
    }

    public function down(): void
    {
        // Rollback logic (jika perlu undo)
        Schema::table('transport_rates', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
            $table->timestamp('archived_at')->nullable();
            $table->dropForeign(['period_id']);
            $table->dropColumn('period_id');
        });
        Schema::dropIfExists('rate_periods');
    }
};
