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
        'laptop_type_id',
        'label_name',
        'asset_tag',
        'serial_number',
        'has_charger',
        'status',
        'condition_notes',
    ];

    protected $casts = [
        'has_charger' => 'boolean',
    ];

    public function laptopType(): BelongsTo
    {
        return $this->belongsTo(LaptopType::class);
    }

    public function loanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }
}
