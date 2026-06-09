<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoUser extends Model
{
    protected $fillable = [
        'name',
        'phone_number',
        'plan_type',
        'account_type',
        'account_created_at',
        'loyalty_months',
    ];

    protected $casts = [
        'account_created_at' => 'date',
    ];
}
