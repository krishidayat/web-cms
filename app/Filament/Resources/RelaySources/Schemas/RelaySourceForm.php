<?php

namespace App\Filament\Resources\RelaySources\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RelaySourceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('station_id')
                    ->relationship('station', 'name')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('url')
                    ->required()
                    ->url(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
