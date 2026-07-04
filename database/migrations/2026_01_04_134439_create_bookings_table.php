<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 20)->nullable();
            $table->string('guest_name', 255);
            $table->string('phone', 30);
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedInteger('guests');
            $table->string('villa_type', 255);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};