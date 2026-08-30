<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaptopType extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'model_name',
        'year',
        'default_specs',
        'charger_connector',
        'charger_wattage',
    ];

    public function laptopUnits(): HasMany
    {
        return $this->hasMany(LaptopUnit::class);
    }
}
