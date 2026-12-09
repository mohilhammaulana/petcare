<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checkouts', function (Blueprint $table) {
            $table->id();

            // Satu pemesanan hanya boleh di-check-out satu kali.
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->restrictOnDelete();

            // Keeper yang bertugas (pelaku transaksi).
            $table->foreignId('keeper_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('checked_out_at');
            $table->text('final_condition');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique('booking_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checkouts');
    }
};
