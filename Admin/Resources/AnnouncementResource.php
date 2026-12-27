<?php

namespace Paymenter\Extensions\Others\SiteContent\Admin\Resources;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\AnnouncementResource\Pages\CreateAnnouncement;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\AnnouncementResource\Pages\EditAnnouncement;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\AnnouncementResource\Pages\ListAnnouncements;
use Paymenter\Extensions\Others\SiteContent\Models\Announcement;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;
    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';
    protected static string|\BackedEnum|null $navigationIcon = 'ri-notification-3-line';
    protected static ?string $navigationLabel = 'Announcements';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(180),
            TextInput::make('priority')->numeric()->integer()->minValue(0)->default(0)
                ->helperText('Higher priority announcements appear first.'),
            Textarea::make('message')->required()->rows(3)->columnSpanFull(),
            TextInput::make('button_label')->label('Optional button text')->maxLength(80),
            TextInput::make('button_url')->label('Optional button URL')->url()->maxLength(2048),
            Select::make('style')->options([
                'blue' => 'Blue', 'green' => 'Green', 'purple' => 'Purple',
                'orange' => 'Orange', 'red' => 'Red', 'dark' => 'Dark', 'light' => 'Light',
            ])->required()->default('blue'),
            Toggle::make('is_active')->label('Show on website')->default(false),
            Toggle::make('is_dismissible')->label('Visitors can dismiss it')->default(true),
            DateTimePicker::make('starts_at')->label('Start showing at')->seconds(false),
            DateTimePicker::make('ends_at')->label('Stop showing at')->seconds(false),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('style')->badge(),
                IconColumn::make('is_active')->label('Visible')->boolean(),
                TextColumn::make('starts_at')->dateTime()->sortable(),
                TextColumn::make('ends_at')->dateTime()->sortable(),
                TextColumn::make('priority')->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])])
            ->defaultSort('priority', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAnnouncements::route('/'),
            'create' => CreateAnnouncement::route('/create'),
            'edit' => EditAnnouncement::route('/{record}/edit'),
        ];
    }
}
