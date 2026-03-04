<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    /**
     * Mass assignable attributes.
     *
     * @var array<int,string>
     */
    protected $fillable = [
        'name',
        'slug',
        'bio',
        'profile_image',
        'website',
        'email',
        'phone',
        'birth_date',
        'nationality',
        'genres',
        'social_links',
        'is_active',
        'is_verified',
        'rejection_reason',
    ];

    /**
     * Attribute casts.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'birth_date' => 'date',
        'social_links' => 'array',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
        'rejection_reason' => 'string',
    ];

    protected static function booted(): void
    {
        static::saving(function (Artist $artist) {
            if (empty($artist->slug) && $artist->name) {
                $artist->slug = \Illuminate\Support\Str::slug($artist->name);
            }
        });
    }

    public function markVerified(): void
    {
        $this->update(['is_verified' => true]);
    }
}
