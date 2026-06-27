<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number');
            $table->enum('type', ['STANDARD', 'DELUXE', 'SUITE']);
            $table->decimal('price_per_month', 15, 2);
            $table->enum('status', ['AVAILABLE', 'BOOKED', 'OCCUPIED'])->default('AVAILABLE');
            $table->text('facilities')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
