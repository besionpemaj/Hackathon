<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class UserSegment extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'account_discount_percent',
    ];

    protected $casts = [
        'account_discount_percent' => 'float',
    ];

    public function discountRules(): HasMany
    {
        return $this->hasMany(DiscountRule::class, 'segment_id');
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class, 'segment_id');
    }

    public function discountFormula(): HasOne
    {
        return $this->hasOne(DiscountFormula::class, 'segment_id');
    }
}
