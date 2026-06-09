<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpecField extends Model
{
    protected $fillable = ['spec_group_id', 'name', 'sort_order'];

    public function group(): BelongsTo
    {
        return $this->belongsTo(SpecGroup::class, 'spec_group_id');
    }
}
