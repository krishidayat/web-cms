<?php

namespace App\Filament\Resources\Schedules\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('station_id')
                    ->relationship('station', 'name')
                    ->required(),
                Select::make('d_j_id')
                    ->relationship('dJ', 'name'),
                TextInput::make('name')
                    ->required(),
                Select::make('day_of_week')
                    ->options([
                        'monday' => 'Monday',
                        'tuesday' => 'Tuesday',
                        'wednesday' => 'Wednesday',
                        'thursday' => 'Thursday',
                        'friday' => 'Friday',
                        'saturday' => 'Saturday',
                        'sunday' => 'Sunday',
                    ])
                    ->required(),
                TimePicker::make('start_time')
                    ->required(),
                TimePicker::make('end_time')
                    ->required(),
                Select::make('stream_type')
                    ->options([
                        'live' => 'Live',
                        'playlist' => 'Playlist',
                        'podcast' => 'Podcast',
                    ])
                    ->required()
                    ->default('playlist'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
