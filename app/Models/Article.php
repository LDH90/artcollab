<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    /**
     * Mass assignable attributes.
     *
     * @var array<int,string>
     */
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image_path',
        'is_published',
        'published_at',
    ];

    /**
     * Attribute casting.
     *
     * @var array<string,string>
     */
    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Automatically generate a slug from the title when saving if missing.
     */
    protected static function booted(): void
    {
        static::saving(function (Article $article) {
            if (empty($article->slug) && $article->title) {
                $article->slug = \Illuminate\Support\Str::slug($article->title);
            }
        });
    }
}
