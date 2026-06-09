<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscountFormula extends Model
{
    protected $fillable = [
        'segment_id',
        'base_percentage',
        'yearly_increment',
        'max_years',
        'max_discount',
        'is_active',
    ];

    protected $casts = [
        'base_percentage' => 'decimal:2',
        'yearly_increment' => 'decimal:2',
        'max_discount' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function segment(): BelongsTo
    {
        return $this->belongsTo(UserSegment::class, 'segment_id');
    }

    public function calculate(int $loyaltyMonths): float
    {
        $years = $loyaltyMonths / 12;
        $discount = $this->base_percentage + ($years * $this->yearly_increment);
        return min($discount, (float) $this->max_discount);
    }
}
