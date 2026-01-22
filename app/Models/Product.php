<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'price',
        'active',
        'image',
        'description',
        'short_description',
        'full_description',
        'customizable',
        'sizes',
        'colors',
    ];
    
    protected $casts = [
        'price' => 'decimal:2',
        'active' => 'boolean',
        'customizable' => 'boolean',
        'sizes' => 'array',
        'colors' => 'array',
    ];

    /**
     * Get the route key for implicit route binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
