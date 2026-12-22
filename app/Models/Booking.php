<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'car_id',
        'promo_id',
        'start_date',
        'end_date',
        'returned_at',
        'with_driver',
        'pickup_location',
        'total_days',
        'price_per_day_snapshot',
        'driver_fee_per_day_snapshot',
        'late_fee',
        'discount_amount',
        'total_price',
        'deposit_amount',
        'status',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'datetime',
            'end_date' => 'datetime',
            'returned_at' => 'datetime',
            'expires_at' => 'datetime',
            'with_driver' => 'boolean',
            'total_days' => 'integer',
            'price_per_day_snapshot' => 'decimal:2',
            'driver_fee_per_day_snapshot' => 'decimal:2',
            'late_fee' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_price' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function promo(): BelongsTo
    {
        return $this->belongsTo(Promo::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
