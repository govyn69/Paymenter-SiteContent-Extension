<?php

namespace Paymenter\Extensions\Others\SiteContent\Models;

use Illuminate\Database\Eloquent\Model;

class SupportSettings extends Model
{
    protected $table = 'site_content_support_settings';

    protected $fillable = [
        'title', 'description', 'discord_label', 'discord_url', 'youtube_label',
        'youtube_url', 'email_label', 'support_email',
    ];
}
