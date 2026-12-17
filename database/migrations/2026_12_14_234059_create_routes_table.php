<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routes', function (Blueprint $table) {
            $table->id();

            $table->string('route_code', 20)->unique();

            $table->foreignId('origin_terminal_id')
                ->constrained('terminals')
                ->restrictOnDelete();

            $table->foreignId('destination_terminal_id')
                ->constrained('terminals')
                ->restrictOnDelete();

            $table->unsignedInteger('distance_km');

            $table->unsignedSmallInteger(
                'estimated_duration'
            )->comment('Durasi dalam menit');

            $table->decimal('base_price', 12, 2);

            $table->enum('status', [
                'active',
                'inactive'
            ])->default('active');

            $table->timestamps();

            $table->index([
                'origin_terminal_id',
                'destination_terminal_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
