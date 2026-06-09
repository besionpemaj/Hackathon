<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscountRule extends Model
{
    protected $fillable = [
        'segment_id',
        'discount_percentage',
        'min_loyalty_months',
        'loyalty_bonus_percentage',
        'is_active',
    ];

    protected $casts = [
        'discount_percentage' => 'decimal:2',
        'loyalty_bonus_percentage' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function segment(): BelongsTo
    {
        return $this->belongsTo(UserSegment::class, 'segment_id');
    }
}
