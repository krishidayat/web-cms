<?php

namespace App\Filament\Resources\DJS\Pages;

use App\Filament\Resources\DJS\DJResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDJ extends CreateRecord
{
    protected static string $resource = DJResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['station_id'] = station()?->id;
        return $data;
    }
}
