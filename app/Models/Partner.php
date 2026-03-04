<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'website',
        'email',
        'phone',
        'logo_path',
        'partnership_type',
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
        static::saving(function (Partner $partner) {
            if (empty($partner->slug) && $partner->name) {
                $partner->slug = \Illuminate\Support\Str::slug($partner->name);
            }
        });
    }

    public function markVerified(): void
    {
        $this->update(['is_verified' => true]);
    }
}
