<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpouseDebt extends Model
{
    protected $fillable = [
        'title',
        'amount',
        'debt_date',
        'status',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'debt_date' => 'date',
        'paid_at'   => 'datetime',
    ];
}
