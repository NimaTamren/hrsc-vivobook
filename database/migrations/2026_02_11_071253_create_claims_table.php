<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            // Karena file ini jalan paling akhir, tabel employees & transport_rates SUDAH ADA. Aman.
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('transport_rate_id')->constrained('transport_rates')->onDelete('cascade');
            $table->enum('status_payment', ['Pending', 'Paid'])->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};
