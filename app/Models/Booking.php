<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CHECKED_IN = 'checked_in';
    public const STATUS_CHECKED_OUT = 'checked_out';
    public const STATUS_AWAITING_VERIFICATION = 'awaiting_verification';
    public const STATUS_COMPLETED = 'completed';

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Menunggu Konfirmasi',
        self::STATUS_CONFIRMED => 'Dikonfirmasi',
        self::STATUS_REJECTED => 'Ditolak',
        self::STATUS_CHECKED_IN => 'Dalam Penitipan',
        self::STATUS_CHECKED_OUT => 'Sudah Diambil',
        self::STATUS_AWAITING_VERIFICATION => 'Verifikasi Pembayaran',
        self::STATUS_COMPLETED => 'Selesai',
    ];

    protected $fillable = [
        'booking_code',
        'user_id',
        'room_id',
        'start_date',
        'end_date',
        'total_price',
        'status',
        'reviewed_by',
        'reviewed_at',
        'checked_in_at',
        'checked_in_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'total_price' => 'decimal:2',
            'reviewed_at' => 'datetime',
            'checked_in_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function keeper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function details(): HasMany
    {
        return $this->hasMany(BookingDetail::class);
    }
}
