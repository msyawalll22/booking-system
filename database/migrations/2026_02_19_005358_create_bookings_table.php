<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            // This creates a column for the User ID and links it to the 'users' table
        $table->foreignId('user_id')->constrained()->onDelete('cascade');

        $table->string('service_type',25); // e.g., "Consultation" or "Repair"
        $table->dateTime('booking_time'); // Date and Time of the appointment
        $table->string('status')->default('pending'); // pending, confirmed, cancelled

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
