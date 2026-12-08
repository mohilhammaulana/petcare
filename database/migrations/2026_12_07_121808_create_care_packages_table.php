<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('care_packages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('animal_type_id')
                ->constrained('animal_types')
                ->restrictOnDelete();

            $table->string('code', 30)->unique();
            $table->string('name', 150);
            $table->decimal('daily_price', 14, 2);
            $table->text('facilities');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('care_packages');
    }
};
