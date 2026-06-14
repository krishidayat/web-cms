<?php

namespace App\Filament\Resources\MediaItems;

use App\Filament\Resources\MediaItems\Pages\CreateMediaItem;
use App\Filament\Resources\MediaItems\Pages\EditMediaItem;
use App\Filament\Resources\MediaItems\Pages\ListMediaItems;
use App\Models\MediaItem;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MediaItemResource extends Resource
{
    public static function canAccess(): bool
    {
        return auth()->user()?->role !== 'user';
    }

    protected static ?string $model = MediaItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    public static function getNavigationGroup(): ?string
    {
        return 'Content';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('platform')
                    ->options([
                        'youtube' => 'YouTube',
                        'youtube_short' => 'YouTube Shorts',
                        'instagram' => 'Instagram',
                        'podcast' => 'Podcast',
                    ])
                    ->required(),
                TextInput::make('title'),
                TextInput::make('url')
                    ->label('URL / Video ID')
                    ->helperText('YouTube: https://youtube.com/watch?v=VIDEO_ID | Instagram: https://instagram.com/p/xxx')
                    ->required(),
                TextInput::make('thumbnail')
                    ->label('Thumbnail URL (opsional)'),
                Select::make('station_id')
                    ->relationship('station', 'name')
                    ->required(),
                Toggle::make('is_active')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->when(
                station(),
                fn ($q) => $q->where('station_id', station()->id)
            ))
            ->columns([
                TextColumn::make('platform')->badge()->sortable(),
                TextColumn::make('title')->searchable()->limit(30),
                TextColumn::make('url')->limit(30),
                IconColumn::make('is_active')->boolean(),
            ])
            ->defaultSort('sort_order')
            ->filters([])
            ->recordActions([
                \Filament\Actions\EditAction::make(),
            ])
            ->toolbarActions([
                \Filament\Actions\BulkActionGroup::make([
                    \Filament\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMediaItems::route('/'),
            'create' => CreateMediaItem::route('/create'),
            'edit' => EditMediaItem::route('/{record}/edit'),
        ];
    }
}
