<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')->nullable()->constrained('employees')->onDelete('cascade');

            $table->string('guest_name')->nullable();

            $table->enum('type', ['Keluar Kembali', 'Keluar Selamanya']);

            // Kategori izin (Sakit, Izin, Dinas, Resign, dll)
            $table->string('permission_category');

            $table->string('destination');

            // Snapshot Data
            $table->string('contractor_name')->nullable();
            $table->string('department')->nullable();
            $table->string('office_location')->nullable();

            $table->dateTime('date_out');
            $table->text('notes')->nullable();
            $table->enum('status', ['Open', 'Closed'])->default('Open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permits');
    }
};
