<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'laptop_unit_id',
        'has_charger_checkout',
        'has_charger_checkin',
        'has_bag_checkout',
        'has_bag_checkin',
        'checkout_notes',
        'checkin_notes',
    ];

    protected $casts = [
        'has_charger_checkout' => 'boolean',
        'has_charger_checkin' => 'boolean',
        'has_bag_checkout' => 'boolean',
        'has_bag_checkin' => 'boolean',
    ];

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function laptopUnit(): BelongsTo
    {
        return $this->belongsTo(LaptopUnit::class);
    }
}
