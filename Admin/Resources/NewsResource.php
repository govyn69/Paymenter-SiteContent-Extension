<?php

namespace Paymenter\Extensions\Others\SiteContent\Admin\Resources;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\NewsResource\Pages\CreateNews;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\NewsResource\Pages\EditNews;
use Paymenter\Extensions\Others\SiteContent\Admin\Resources\NewsResource\Pages\ListNews;
use Paymenter\Extensions\Others\SiteContent\Models\News;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;
    protected static string|\UnitEnum|null $navigationGroup = 'Configuration';
    protected static string|\BackedEnum|null $navigationIcon = 'ri-newspaper-line';
    protected static ?string $navigationLabel = 'News';
    protected static ?string $modelLabel = 'News post';
    protected static ?string $pluralModelLabel = 'News';
    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->required()
                ->maxLength(180)
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state))),
            TextInput::make('slug')
                ->required()
                ->maxLength(180)
                ->unique(ignoreRecord: true),
            Textarea::make('description')
                ->label('Description')
                ->required()
                ->rows(9)
                ->columnSpanFull(),
            FileUpload::make('image_path')
                ->label('News image')
                ->image()
                ->disk('public')
                ->directory('site-content/news')
                ->visibility('public')
                ->maxSize(5120)
                ->nullable()
                ->columnSpanFull(),
            Toggle::make('is_published')->label('Published')->default(false),
            DateTimePicker::make('published_at')->label('Publish date')->default(now())->seconds(false),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('slug')->searchable(),
                IconColumn::make('is_published')->label('Published')->boolean(),
                TextColumn::make('published_at')->dateTime()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNews::route('/'),
            'create' => CreateNews::route('/create'),
            'edit' => EditNews::route('/{record}/edit'),
        ];
    }
}
