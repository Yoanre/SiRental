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
            $table->string('booking_code')->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('car_id')->constrained('cars')->restrictOnDelete();
            $table->foreignId('promo_id')->nullable()->constrained('promos')->nullOnDelete();
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->dateTime('returned_at')->nullable();
            $table->boolean('with_driver')->default(false);
            $table->string('pickup_location');
            $table->unsignedInteger('total_days');
            $table->decimal('price_per_day_snapshot', 12, 2);
            $table->decimal('driver_fee_per_day_snapshot', 12, 2)->default(0);
            $table->decimal('late_fee', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(0);
            $table->enum('status', [
                'pending_payment',
                'paid',
                'confirmed',
                'ongoing',
                'completed',
                'cancelled',
                'expired',
            ])->default('pending_payment');
            $table->dateTime('expires_at');
            $table->timestamps();

            $table->index(['car_id', 'status', 'start_date', 'end_date']);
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
