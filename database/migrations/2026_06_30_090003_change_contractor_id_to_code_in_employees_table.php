<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Lepas dulu foreign key lama (contractor_id -> contractors.id)
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['contractor_id']);
        });

        // 2. Ubah tipe kolom dari integer ke string, supaya bisa menyimpan kode_vendor (mis. "W-0043")
        Schema::table('employees', function (Blueprint $table) {
            $table->string('contractor_id', 30)->nullable()->change();
        });

        // 3. Pasang foreign key baru, mengarah ke contractors.code (bukan contractors.id lagi)
        Schema::table('employees', function (Blueprint $table) {
            $table->foreign('contractor_id')
                ->references('code')->on('contractors')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['contractor_id']);
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->unsignedBigInteger('contractor_id')->nullable(false)->change();
        });

        Schema::table('employees', function (Blueprint $table) {
            $table->foreign('contractor_id')
                ->references('id')->on('contractors')
                ->onDelete('cascade');
        });
    }
};
