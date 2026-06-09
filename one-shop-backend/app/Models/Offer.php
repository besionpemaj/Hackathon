<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Offer extends Model
{
    protected $fillable = [
        'product_id',
        'target_plan_type',
        'min_loyalty_months',
        'custom_discount',
        'start_date',
        'end_date',
        'is_hot',
        'label',
        'is_active',
    ];

    protected $casts = [
        'custom_discount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_hot' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function isCurrentlyActive(): bool
    {
        $now = now()->toDateString();
        return $this->is_active && $this->start_date <= $now && $this->end_date >= $now;
    }

    public function appliesToUser(?DemoUser $user): bool
    {
        if (!$user) {
            return !$this->target_plan_type && $this->min_loyalty_months <= 0 && !$this->segment_id;
        }

        if ($this->target_plan_type && $this->target_plan_type !== $user->plan_type) {
            return false;
        }

        if ($this->min_loyalty_months > 0 && $user->loyalty_months < $this->min_loyalty_months) {
            return false;
        }

        return true;
    }
}
