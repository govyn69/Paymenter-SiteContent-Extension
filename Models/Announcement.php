<?php

namespace Paymenter\Extensions\Others\SiteContent\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $table = 'site_content_announcements';

    protected $fillable = [
        'title', 'message', 'button_label', 'button_url', 'style', 'is_active',
        'is_dismissible', 'starts_at', 'ends_at', 'priority',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_dismissible' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'priority' => 'integer',
        ];
    }
}
