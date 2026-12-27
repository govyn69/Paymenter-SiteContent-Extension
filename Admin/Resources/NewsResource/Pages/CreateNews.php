<?php

namespace Paymenter\Extensions\Others\SiteContent\Admin\Resources\NewsResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\NewsResource;

class CreateNews extends CreateRecord
{
    protected static string $resource = NewsResource::class;
}
