<?php

namespace Paymenter\Extensions\Others\SiteContent\Admin\Resources\NewsResource\Pages;

use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\NewsResource;

class EditNews extends EditRecord
{
    protected static string $resource = NewsResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
