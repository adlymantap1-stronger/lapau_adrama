<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CateringRequest extends Model
{
    protected $fillable = [
        'name', 'phone', 'event_date', 'event_location',
        'estimated_guests', 'budget', 'menu_preference', 'special_requests', 'status', 'admin_notes'
    ];

    protected $casts = [
        'event_date' => 'date',
    ];
}
