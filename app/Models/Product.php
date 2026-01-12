<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'slug', 'description', 'active'];
    
    protected $casts = [
        'price' => 'decimal:2',
        'active' => 'boolean',
    ];
}
