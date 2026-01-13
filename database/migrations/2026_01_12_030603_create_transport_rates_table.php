<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transport_rates', function (Blueprint $table) {
            $table->id();
            $table->enum('department', ['Harvesting', 'Plantation']); 
            $table->string('origin'); 
            $table->decimal('amount_in', 15, 2)->default(0);
            $table->decimal('amount_out', 15, 2)->default(0);
            $table->timestamps();
            $table->index(['department', 'origin']); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transport_rates');
    }
};