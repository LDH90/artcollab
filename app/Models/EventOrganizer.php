<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventOrganizer extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'website',
        'email',
        'phone',
        'logo_path',
        'is_verified',
        'is_active',
        'rejection_reason',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'rejection_reason' => 'string',
    ];

    protected static function booted(): void
    {
        static::saving(function (EventOrganizer $organizer) {
            if (empty($organizer->slug) && $organizer->name) {
                $organizer->slug = \Illuminate\Support\Str::slug($organizer->name);
            }
        });
    }

    public function markVerified(): void
    {
        $this->update(['is_verified' => true]);
    }
}
