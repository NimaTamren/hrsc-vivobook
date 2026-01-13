<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transport_rates', function (Blueprint $table) {
            // Kita tambahkan kolom is_active & archived_at
            // Menggunakan if not exists untuk jaga-jaga
            if (!Schema::hasColumn('transport_rates', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('amount_out');
            }
            if (!Schema::hasColumn('transport_rates', 'archived_at')) {
                $table->timestamp('archived_at')->nullable()->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transport_rates', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'archived_at']);
        });
    }
};
