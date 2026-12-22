<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CarCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
        'deposit_amount',
    ];

    protected function casts(): array
    {
        return [
            'deposit_amount' => 'decimal:2',
        ];
    }

    public function cars(): HasMany
    {
        return $this->hasMany(Car::class, 'category_id');
    }
}
