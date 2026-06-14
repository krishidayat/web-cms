<?php

namespace App\Filament\Resources\PlaylistItems\Pages;

use App\Filament\Resources\PlaylistItems\PlaylistItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePlaylistItem extends CreateRecord
{
    protected static string $resource = PlaylistItemResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['station_id'] = station()?->id;
        return $data;
    }
}
