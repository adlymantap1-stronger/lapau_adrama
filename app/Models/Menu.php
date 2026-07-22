<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'price',
        'image', 'is_best_seller', 'is_new', 'is_spicy', 'is_available', 'order'
    ];

    protected $casts = [
        'is_best_seller' => 'boolean',
        'is_new' => 'boolean',
        'is_spicy' => 'boolean',
        'is_available' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
