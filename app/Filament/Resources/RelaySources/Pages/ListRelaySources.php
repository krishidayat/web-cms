<?php

namespace App\Filament\Resources\RelaySources\Pages;

use App\Filament\Resources\RelaySources\RelaySourceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRelaySources extends ListRecords
{
    protected static string $resource = RelaySourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
