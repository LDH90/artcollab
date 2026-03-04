<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'logo_path',
        'website',
        'email',
        'phone',
        'address',
        'established_year',
        'social_links',
        'is_active',
        'is_verified',
        'rejection_reason',
    ];

    protected $casts = [
        'established_year' => 'integer',
        'social_links' => 'array',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
        'rejection_reason' => 'string',
    ];

    protected static function booted(): void
    {
        static::saving(function (Brand $brand) {
            if (empty($brand->slug) && $brand->name) {
                $brand->slug = \Illuminate\Support\Str::slug($brand->name);
            }
        });
    }

    public function markVerified(): void
    {
        $this->update(['is_verified' => true]);
    }
}
