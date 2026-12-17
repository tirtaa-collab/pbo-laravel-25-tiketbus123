<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buses', function (Blueprint $table) {
            $table->id();

            $table->string('bus_code', 20)->unique();
            $table->string('bus_name');
            $table->string('plate_number', 20)->unique();

            $table->enum('bus_type', [
                'executive',
                'economy'
            ]);

            $table->unsignedSmallInteger('capacity');

            $table->json('facilities')->nullable();

            $table->enum('status', [
                'active',
                'maintenance',
                'inactive'
            ])->default('active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};

