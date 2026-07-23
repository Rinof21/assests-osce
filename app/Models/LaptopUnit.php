<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaptopUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'laptop_model_id',
        'charger_type_id',
        'asset_tag',
        'serial_number',
        'status',
        'condition_notes',
    ];

    public function laptopModel(): BelongsTo
    {
        return $this->belongsTo(LaptopModel::class);
    }

    public function chargerType(): BelongsTo
    {
        return $this->belongsTo(ChargerType::class);
    }

    public function loanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }
}
