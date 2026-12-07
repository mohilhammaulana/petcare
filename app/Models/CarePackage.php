<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CarePackage extends Model
{
    protected $fillable = [
        'animal_type_id',
        'code',
        'name',
        'daily_price',
        'facilities',
        'description',
        'image',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'daily_price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function animalType(): BelongsTo
    {
        return $this->belongsTo(AnimalType::class);
    }
}
