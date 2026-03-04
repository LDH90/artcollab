<?php

namespace App\Models;

use App\Enums\CulturalInstitutionType;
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
        'rejection_reason',
    ];

    protected $casts = [
        'established_date' => 'date',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
        'rejection_reason' => 'string',
        'type' => CulturalInstitutionType::class,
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
