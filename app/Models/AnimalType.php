<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Fondasi M2 bersama. CRUD dan pengembangan M2 tetap milik anggota 2.
class AnimalType extends Model
{
    protected $fillable = ['code', 'name', 'description'];

    public function carePackages(): HasMany
    {
        return $this->hasMany(CarePackage::class);
    }
}
