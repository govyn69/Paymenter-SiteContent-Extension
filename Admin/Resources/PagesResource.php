<?php

namespace Paymenter\Extensions\Others\SiteContent\Admin\Resources;

use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\PagesResource\Pages\EditPageSettings;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\PagesResource\Pages\ListPageSettings;
use Paymenter\Extensions\Others\SiteContent\Models\PageSettings;

class PagesResource extends Resource
{
    protected static ?string $model = PageSettings::class;
    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';
    protected static string|\BackedEnum|null $navigationIcon = 'ri-pages-line';
    protected static ?string $navigationLabel = 'Pages';
    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Toggle::make('background_enabled')->label('Enable homepage background image')->default(false),
            FileUpload::make('background_image')
                ->label('Homepage background image')
                ->image()
                ->disk('public')
                ->directory('site-content/backgrounds')
                ->visibility('public')
                ->maxSize(10240)
                ->nullable()
                ->columnSpanFull(),
            TextInput::make('overlay_opacity')
                ->label('Dark overlay opacity')
                ->numeric()
                ->minValue(0)
                ->maxValue(0.85)
                ->step(0.05)
                ->default(0.30)
                ->suffix(' / 0.85')
                ->helperText('0 = no dark overlay. 0.30 = subtle dark overlay. 0.85 = very dark.'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            IconColumn::make('background_enabled')->label('Background enabled')->boolean(),
            TextColumn::make('background_image')->label('Background image')->placeholder('No image selected'),
            TextColumn::make('overlay_opacity')->label('Dark overlay'),
        ])->recordActions([EditAction::make()]);
    }

    public static function canCreate(): bool { return false; }
    public static function canDelete(Model $record): bool { return false; }

    public static function getPages(): array
    {
        return [
            'index' => ListPageSettings::route('/'),
            'edit' => EditPageSettings::route('/{record}/edit'),
        ];
    }
}
