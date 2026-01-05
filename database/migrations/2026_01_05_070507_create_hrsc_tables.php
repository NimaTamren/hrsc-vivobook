<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Create Contractors Table (Master Data)
        Schema::create('contractors', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama PT/CV
            $table->string('owner')->nullable(); // Pemilik
            $table->timestamps();
        });

        // 2. Create Transport Rates Table (Master Data)
        Schema::create('transport_rates', function (Blueprint $table) {
            $table->id();
            $table->string('department'); // Harvesting/Plantation
            $table->string('origin'); // Asal
            $table->string('destination'); // Tujuan/Area Klaim
            $table->decimal('amount', 10, 2); // Harga dalam Rupiah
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

        // 4. Create Permits Table (Izin Keluar)
        Schema::create('permits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->string('type'); // Alasan Keluar
            $table->date('date_out');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 5. Create Claims Table (Transaksi Klaim)
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('transport_rate_id')->constrained('transport_rates')->onDelete('cascade');
            $table->enum('status_payment', ['Pending', 'Paid'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus tabel secara terbalik agar tidak error Foreign Key
        Schema::dropIfExists('claims');
        Schema::dropIfExists('permits');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('transport_rates');
        Schema::dropIfExists('contractors');
    }
};