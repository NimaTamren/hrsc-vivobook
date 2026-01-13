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

            // Relasi ke Pegawai
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();

            // Jenis Klaim
            $table->enum('type', ['CLAIM_IN', 'CLAIM_OUT']);

            $table->date('date_claim');

            // Snapshot Department saat klaim dibuat (Audit Trail)
            $table->string('department_snapshot');

            $table->string('origin');
            $table->string('destination'); // Biasanya "Site" atau nama lokasi proyek

            // Nominal (Auto-fill tapi editable)
            $table->decimal('amount', 15, 2);

            // Status Flow
            $table->enum('status', ['Pending', 'Approved', 'Rejected', 'Paid'])->default('Pending');

            // Bukti Bayar & Catatan
            $table->string('payment_proof')->nullable(); // Path file upload
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};
