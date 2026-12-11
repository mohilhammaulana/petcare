<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = [
        'animal_type_id',
        'code',
        'name',
        'capacity',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
        ];
    }

    // Memeriksa benturan jadwal pemesanan.
    public function hasScheduleConflict(
        string $start,
        string $end,
        ?int $except = null
    ): bool {

        return $this->bookings()

            ->when(
                $except !== null,
                fn ($query) => $query->where(
                    'id',
                    '!=',
                    $except
                )
            )

            ->whereIn('status', [
                Booking::STATUS_PENDING,
                Booking::STATUS_CONFIRMED,
                Booking::STATUS_CHECKED_IN,
            ])

            ->whereDate('start_date', '<', $end)

            ->whereDate('end_date', '>', $start)

            ->exists();
    }

    // Memeriksa hewan yang belum diambil.
    public function hasOverdueBooking(
        ?int $except = null
    ): bool {

        return $this->bookings()

            ->when(
                $except !== null,
                fn ($query) => $query->where(
                    'id',
                    '!=',
                    $except
                )
            )

            ->where(
                'status',
                Booking::STATUS_CHECKED_IN
            )

            ->whereDate(
                'end_date',
                '<=',
                now('Asia/Jakarta')->toDateString()
            )

            ->exists();
    }

    // Relasi kamar dengan jenis hewan.
    public function animalType(): BelongsTo
    {
        return $this->belongsTo(AnimalType::class);
    }

    // Relasi kamar dengan pemesanan.
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
