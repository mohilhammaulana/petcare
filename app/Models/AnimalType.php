<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnimalType extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    public function carePackages(): HasMany
    {
        return $this->hasMany(CarePackage::class);
    }

    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class);
    }
}
