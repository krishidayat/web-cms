<?php

namespace App\Filament\Resources\PlaylistItems;

use App\Filament\Resources\PlaylistItems\Pages\CreatePlaylistItem;
use App\Filament\Resources\PlaylistItems\Pages\EditPlaylistItem;
use App\Filament\Resources\PlaylistItems\Pages\ListPlaylistItems;
use App\Filament\Resources\PlaylistItems\Schemas\PlaylistItemForm;
use App\Filament\Resources\PlaylistItems\Tables\PlaylistItemsTable;
use App\Models\PlaylistItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PlaylistItemResource extends Resource
{
    protected static ?string $model = PlaylistItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQueueList;

    public static function canAccess(): bool
    {
        return auth()->user()?->role !== 'user';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Radio';
    }

    public static function form(Schema $schema): Schema
    {
        return PlaylistItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PlaylistItemsTable::configure($table)
            ->modifyQueryUsing(fn (Builder $query) => $query->when(
                station(),
                fn ($q) => $q->where('station_id', station()->id)
            ));
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPlaylistItems::route('/'),
            'create' => CreatePlaylistItem::route('/create'),
            'edit' => EditPlaylistItem::route('/{record}/edit'),
        ];
    }
}
