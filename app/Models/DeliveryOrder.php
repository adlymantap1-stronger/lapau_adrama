<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryOrder extends Model
{
    protected $fillable = ['name', 'phone', 'address', 'maps_link', 'delivery_time', 'notes', 'items', 'total', 'status'];

    protected $casts = [
        'items' => 'array',
        'delivery_time' => 'datetime:H:i',
    ];
}
