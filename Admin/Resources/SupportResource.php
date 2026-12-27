<?php

namespace Paymenter\Extensions\Others\SiteContent\Admin\Resources;

use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\SupportResource\Pages\EditSupportSettings;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\SupportResource\Pages\ListSupportSettings;
use Paymenter\Extensions\Others\SiteContent\Models\SupportSettings;

class SupportResource extends Resource
{
    protected static ?string $model = SupportSettings::class;
    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';
    protected static string|\BackedEnum|null $navigationIcon = 'ri-customer-service-2-line';
    protected static ?string $navigationLabel = 'Support';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Support page heading')->required()->maxLength(180),
            Textarea::make('description')->label('Support page description')->rows(3)->columnSpanFull(),
            TextInput::make('discord_label')->label('Discord button text')->maxLength(80),
            TextInput::make('discord_url')->label('Discord invite URL')->url()->maxLength(2048),
            TextInput::make('youtube_label')->label('YouTube button text')->maxLength(80),
            TextInput::make('youtube_url')->label('YouTube channel URL')->url()->maxLength(2048),
            TextInput::make('email_label')->label('Email button text')->maxLength(80),
            TextInput::make('support_email')->label('Support email address')->email()->maxLength(255),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Support page heading'),
            TextColumn::make('discord_url')->label('Discord')->placeholder('Not set'),
            TextColumn::make('youtube_url')->label('YouTube')->placeholder('Not set'),
            TextColumn::make('support_email')->label('Email')->placeholder('Not set'),
        ])->recordActions([EditAction::make()]);
    }

    public static function canCreate(): bool { return false; }
    public static function canDelete(Model $record): bool { return false; }

    public static function getPages(): array
    {
        return [
            'index' => ListSupportSettings::route('/'),
            'edit' => EditSupportSettings::route('/{record}/edit'),
        ];
    }
}
