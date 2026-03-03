<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CulturalInstitution extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'website',
        'email',
        'phone',
        'address',
        'type',
        'established_date',
        'logo_path',
        'is_active',
        'is_verified',
    ];

    protected $casts = [
        'established_date' => 'date',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (CulturalInstitution $ci) {
            if (empty($ci->slug) && $ci->name) {
                $ci->slug = \Illuminate\Support\Str::slug($ci->name);
            }
        });
    }

    public function markVerified(): void
    {
        $this->update(['is_verified' => true]);
    }
}
