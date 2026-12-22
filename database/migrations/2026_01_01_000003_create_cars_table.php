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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('car_categories')->restrictOnDelete();
            $table->string('brand');
            $table->string('model');
            $table->string('plate_number')->unique();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('seats');
            $table->enum('transmission', ['manual', 'matic']);
            $table->enum('fuel_type', ['gasoline', 'diesel', 'hybrid', 'electric']);
            $table->decimal('price_per_day', 12, 2);
            $table->decimal('driver_fee_per_day', 12, 2)->default(0);
            $table->enum('status', ['available', 'maintenance', 'inactive'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
