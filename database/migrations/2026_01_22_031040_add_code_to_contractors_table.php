<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('contractors', function (Blueprint $table) {
            // Kolom Code harus NULLABLE (untuk data lama) dan UNIQUE (biar pencarian cepat)
            $table->string('code')->nullable()->unique()->after('id');
            $table->text('address')->nullable()->after('name');
        });
    }

    public function down()
    {
        Schema::table('contractors', function (Blueprint $table) {
            $table->dropColumn(['code', 'address']);
        });
    }
};
