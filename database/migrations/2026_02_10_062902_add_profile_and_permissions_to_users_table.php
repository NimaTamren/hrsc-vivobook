<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // 1. Username (Opsional/Wajib tergantung kebutuhan, kita buat nullable dulu biar aman)
            $table->string('username')->unique()->nullable()->after('name');

            // 2. Status Akun (Aktif / Pending / Non-Aktif)
            // Default 'pending' agar admin harus approve dulu (sesuai diskusi)
            $table->string('status')->default('pending')->after('password');

            // 3. Kolom Administrator (Untuk akses menu User Management)
            $table->boolean('is_admin')->default(false)->after('status');

            // 4. Hak Akses Detail (JSON)
            // Tetap kita butuhkan untuk fitur "Customize Akses"
            $table->json('permissions')->nullable()->after('is_admin');

            // 5. Informasi Login Terakhir
            $table->timestamp('last_login_at')->nullable()->after('updated_at');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'status',
                'is_admin',
                'permissions',
                'last_login_at'
            ]);
        });
    }
};
