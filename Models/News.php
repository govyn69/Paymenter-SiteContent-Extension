<?php

namespace Paymenter\Extensions\Others\SiteContent\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = 'site_content_news';

    protected $fillable = [
        'title', 'slug', 'description', 'image_path', 'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }
}
