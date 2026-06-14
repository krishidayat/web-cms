<?php

namespace App\Filament\Resources\Stations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('domain')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('logo'),
                TextInput::make('stream_mount')
                    ->required(),
                TextInput::make('stream_port')
                    ->required()
                    ->numeric()
                    ->default(8000),
                Select::make('stream_mode')
                    ->options([
                        'relay' => 'Relay (sumber eksternal)',
                        'playlist' => 'Playlist (file database)',
                    ])
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
