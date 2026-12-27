<?php

namespace Paymenter\Extensions\Others\SiteContent\Models;

use Illuminate\Database\Eloquent\Model;

class PageSettings extends Model
{
    protected $table = 'site_content_page_settings';

    protected $fillable = ['background_enabled', 'background_image', 'overlay_opacity'];

    protected function casts(): array
    {
        return [
            'background_enabled' => 'boolean',
            'overlay_opacity' => 'float',
        ];
    }
}
