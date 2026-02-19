<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Create Contractors Table (Master Data)
        Schema::create('contractors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('owner')->nullable();
            $table->timestamps();
        });

        // 3. Create Employees Table (Data Tenaga Kerja)
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('no_id')->unique();
            $table->string('nik')->unique();
            $table->string('name');
            $table->enum('gender', ['L', 'P']);
            $table->string('position');
            $table->date('birth_date')->nullable();
            $table->date('join_date')->nullable();
            $table->text('address')->nullable();
            $table->string('district')->nullable();
            $table->string('regency')->nullable();
            $table->string('province')->nullable();
            $table->string('department');
            $table->string('pic')->nullable();
            $table->date('max_exit_date')->nullable();
            $table->enum('status', ['Aktif', 'Non-Aktif'])->default('Aktif');
            $table->string('office_location')->nullable();
            $table->integer('age')->nullable();

            // Foreign Key ke Contractors
            $table->foreignId('contractor_id')->constrained('contractors')->onDelete('cascade');

            $table->string('group_leader')->nullable();
            $table->date('registration_date')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();
        });

        // BAGIAN CLAIMS SUDAH DIHAPUS DARI SINI
    }

    public function down(): void
    {
        // Hapus urutan dari anak ke induk
        Schema::dropIfExists('employees');
        Schema::dropIfExists('contractors');
    }
};
