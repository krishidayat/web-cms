<?php

namespace App\Filament\Resources\RelaySources;

use App\Filament\Resources\RelaySources\Pages\CreateRelaySource;
use App\Filament\Resources\RelaySources\Pages\EditRelaySource;
use App\Filament\Resources\RelaySources\Pages\ListRelaySources;
use App\Filament\Resources\RelaySources\Schemas\RelaySourceForm;
use App\Filament\Resources\RelaySources\Tables\RelaySourcesTable;
use App\Models\RelaySource;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RelaySourceResource extends Resource
{
    protected static ?string $model = RelaySource::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    public static function getNavigationGroup(): ?string
    {
        return 'Radio';
    }

    public static function form(Schema $schema): Schema
    {
        return RelaySourceForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RelaySourcesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRelaySources::route('/'),
            'create' => CreateRelaySource::route('/create'),
            'edit' => EditRelaySource::route('/{record}/edit'),
        ];
    }
}
