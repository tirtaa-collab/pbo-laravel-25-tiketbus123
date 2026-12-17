<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();

            $table->string('schedule_code', 30)->unique();

            $table->foreignId('bus_id')
                ->constrained('buses')
                ->restrictOnDelete();

            $table->foreignId('route_id')
                ->constrained('routes')
                ->restrictOnDelete();

            $table->dateTime('departure_time');
            $table->dateTime('arrival_time');

            $table->decimal('ticket_price', 12, 2);

            $table->enum('status', [
                'scheduled',
                'boarding',
                'departed',
                'arrived',
                'cancelled'
            ])->default('scheduled');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index([
                'route_id',
                'departure_time'
            ]);

            $table->index([
                'bus_id',
                'departure_time'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
