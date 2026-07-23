<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChargerType extends Model
{
    use HasFactory;

    protected $fillable = [
        'connector_name',
        'wattage',
        'notes',
    ];

    public function laptopUnits(): HasMany
    {
        return $this->hasMany(LaptopUnit::class);
    }
}
