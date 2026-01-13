<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transport_rates', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('amount_out'); // Status Aktif
            $table->timestamp('archived_at')->nullable()->after('is_active'); // Tanggal Arsip
        });
    }

    public function down(): void
    {
        Schema::table('transport_rates', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'archived_at']);
        });
    }
};
