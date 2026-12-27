<?php

namespace Paymenter\Extensions\Others\SiteContent\Admin\Resources\NewsResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\NewsResource;

class ListNews extends ListRecords
{
    protected static string $resource = NewsResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
