<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_seats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            $table->foreignId('schedule_id')
                ->constrained('schedules')
                ->restrictOnDelete();

            $table->foreignId('seat_id')
                ->constrained('seats')
                ->restrictOnDelete();

            $table->string('passenger_name');

            $table->decimal('price', 12, 2);

            $table->timestamps();

            // Satu kursi hanya boleh dipesan sekali
            // pada jadwal yang sama.
            $table->unique(
                ['schedule_id', 'seat_id'],
                'unique_schedule_seat'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_seats');
    }
};
