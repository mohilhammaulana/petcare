<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->restrictOnDelete();

            $table->foreignId('care_package_id')
                ->constrained('care_packages')
                ->restrictOnDelete();

            $table->string('pet_name', 150);

            $table->unsignedInteger('pet_age')
                ->nullable();

            $table->decimal('daily_price', 14, 2);

            $table->unsignedInteger('duration');

            $table->decimal('subtotal', 14, 2);

            $table->text('special_notes')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};
