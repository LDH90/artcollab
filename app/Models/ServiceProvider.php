<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceProvider extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'website',
        'email',
        'phone',
        'categories',
        'price_range',
        'logo_path',
        'is_active',
        'is_verified',
        'rejection_reason',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
        'rejection_reason' => 'string',
    ];

    protected static function booted(): void
    {
        static::saving(function (ServiceProvider $provider) {
            if (empty($provider->slug) && $provider->name) {
                $provider->slug = \Illuminate\Support\Str::slug($provider->name);
            }
        });
    }

    public function markVerified(): void
    {
        $this->update(['is_verified' => true]);
    }
}
