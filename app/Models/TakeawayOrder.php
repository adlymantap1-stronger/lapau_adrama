<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TakeawayOrder extends Model
{
    protected $fillable = ['name', 'phone', 'pickup_time', 'notes', 'items', 'total', 'status'];

    protected $casts = [
        'items' => 'array',
        'pickup_time' => 'datetime:H:i',
    ];
}
