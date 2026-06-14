<?php

namespace App\Filament\Resources\RencanaKerjas\Pages;

use App\Filament\Resources\RencanaKerjas\RencanaKerjaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageRencanaKerjas extends ManageRecords
{
    protected static string $resource = RencanaKerjaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
