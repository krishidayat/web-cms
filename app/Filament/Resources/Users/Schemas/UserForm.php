<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Station;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn (?string $state): ?string => $state ? Hash::make($state) : null)
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->required(fn (string $operation): bool => $operation === 'create'),
                Select::make('role')
                    ->options([
                        'user' => 'User',
                        'dj' => 'DJ',
                        'admin' => 'Admin',
                    ])
                    ->default('user')
                    ->required(),
                Checkbox::make('is_radio_manager')
                    ->label('Radio Manager')
                    ->helperText('Izinkan user ini mengelola stasiun radio')
                    ->live(),
                Select::make('manageableStations')
                    ->label('Stasiun yang Dikelola')
                    ->multiple()
                    ->relationship('manageableStations', 'name')
                    ->options(fn () => Station::where('is_active', true)->pluck('name', 'id'))
                    ->visible(fn ($get) => $get('is_radio_manager'))
                    ->required(fn ($get) => $get('is_radio_manager')),
            ]);
    }
}
