<?php

namespace App\Filament\Resources\DJS;

use App\Filament\Resources\DJS\Pages\CreateDJ;
use App\Filament\Resources\DJS\Pages\EditDJ;
use App\Filament\Resources\DJS\Pages\ListDJS;
use App\Filament\Resources\DJS\Schemas\DJForm;
use App\Filament\Resources\DJS\Tables\DJSTable;
use App\Models\DJ;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DJResource extends Resource
{
    protected static ?string $model = DJ::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMicrophone;

    public static function getNavigationGroup(): ?string
    {
        return 'Radio';
    }

    public static function form(Schema $schema): Schema
    {
        return DJForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DJSTable::configure($table)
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
            'index' => ListDJS::route('/'),
            'create' => CreateDJ::route('/create'),
            'edit' => EditDJ::route('/{record}/edit'),
        ];
    }
}
