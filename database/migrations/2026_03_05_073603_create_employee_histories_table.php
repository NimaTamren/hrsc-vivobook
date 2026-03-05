<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_histories', function (Blueprint $table) {
            $table->id();
            // Menyambungkan ke tabel employees
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');

            $table->string('changed_field'); // Kolom apa yang berubah (Dept/Lokasi/Jabatan)
            $table->string('old_value')->nullable(); // Nilai lama
            $table->string('new_value')->nullable(); // Nilai baru

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_histories');
    }
};
