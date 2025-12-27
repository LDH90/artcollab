<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    protected $fillable = [
        'company_name',
        'phone',
        'email',
        'instagram',
        'facebook',
        'twitter',
        'linkedin',
        'address',
    ];

    public static function getData($key = null)
    {
        $settings = self::first();
        
        if ($key && $settings) {
            return $settings->{$key} ?? null;
        }
        
        return $settings;
    }
}
