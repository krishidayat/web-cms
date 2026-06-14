<?php

namespace App\Filament\Resources\CommunityProjects\Pages;

use App\Filament\Resources\CommunityProjects\CommunityProjectResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCommunityProjects extends ManageRecords
{
    protected static string $resource = CommunityProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
