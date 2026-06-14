<?php

namespace App\Filament\Resources\RelaySources\Pages;

use App\Filament\Resources\RelaySources\RelaySourceResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRelaySource extends EditRecord
{
    protected static string $resource = RelaySourceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
