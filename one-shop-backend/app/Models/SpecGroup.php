<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpecGroup extends Model
{
    protected $fillable = ['name'];

    public function fields(): HasMany
    {
        return $this->hasMany(SpecField::class)->orderBy('sort_order');
    }
}
