<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('bus_id')
                ->constrained('buses')
                ->cascadeOnDelete();

            $table->string('seat_number', 10);

            $table->enum('seat_type', [
                'regular',
                'priority'
            ])->default('regular');

            $table->enum('status', [
                'active',
                'inactive'
            ])->default('active');

            $table->timestamps();

            // Nomor kursi tidak boleh duplikat
            // dalam satu armada.
            $table->unique(
                ['bus_id', 'seat_number']
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
