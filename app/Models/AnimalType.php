<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnimalType extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'name', 'description'];

    public function pets(): HasMany
    {
        return $this->hasMany(Pet::class);
    }
}
