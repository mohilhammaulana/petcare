<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Tidak unik: pembayaran yang ditolak Admin boleh diulang.
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->restrictOnDelete();

            // Pengguna yang membayar.
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('method', 30);

            // Diambil dari bookings.total_price, bukan dari input pengguna.
            $table->decimal('amount', 14, 2);

            $table->string('status', 30)->default('pending');
            $table->timestamp('paid_at');

            // Diisi saat Admin mengonfirmasi atau menolak.
            $table->foreignId('confirmed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('confirmed_at')->nullable();

            $table->timestamps();

            $table->index(['booking_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
