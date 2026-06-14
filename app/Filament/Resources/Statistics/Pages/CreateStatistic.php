<?php

namespace App\Filament\Resources\Statistics\Pages;

use App\Filament\Resources\Statistics\StatisticResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStatistic extends CreateRecord
{
    protected static string $resource = StatisticResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['station_id'] = station()?->id;
        return $data;
    }
}
