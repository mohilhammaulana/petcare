<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingDetail extends Model
{
    protected $fillable = [
        'booking_id',
        'care_package_id',
        'pet_name',
        'pet_age',
        'daily_price',
        'duration',
        'subtotal',
        'special_notes',
        'initial_condition',
    ];

    protected function casts(): array
    {
        return [
            'pet_age' => 'integer',
            'daily_price' => 'decimal:2',
            'duration' => 'integer',
            'subtotal' => 'decimal:2',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function carePackage(): BelongsTo
    {
        return $this->belongsTo(CarePackage::class);
    }
}
