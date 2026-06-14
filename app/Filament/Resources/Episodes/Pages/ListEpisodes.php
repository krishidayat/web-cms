<?php

namespace App\Filament\Resources\Episodes\Pages;

use App\Filament\Resources\Episodes\EpisodeResource;
use App\Models\Station;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Artisan;

class ListEpisodes extends ListRecords
{
    protected static string $resource = EpisodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('importRss')
                ->label('Import dari RSS')
                ->icon('heroicon-o-arrow-down-tray')
                ->form([
                    TextInput::make('url')
                        ->label('RSS Feed URL')
                        ->url()
                        ->required(),
                    Select::make('station_id')
                        ->label('Station')
                        ->options(Station::pluck('name', 'slug'))
                        ->default(station()?->slug)
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $exitCode = Artisan::call('podcast:import', [
                        'url' => $data['url'],
                        'station' => $data['station_id'],
                    ]);

                    $output = Artisan::output();

                    if ($exitCode === 0) {
                        Notification::make()
                            ->success()
                            ->title('Import berhasil')
                            ->body($output)
                            ->send();
                    } else {
                        Notification::make()
                            ->danger()
                            ->title('Import gagal')
                            ->body($output)
                            ->send();
                    }

                    $this->refreshTable();
                }),
        ];
    }
}
