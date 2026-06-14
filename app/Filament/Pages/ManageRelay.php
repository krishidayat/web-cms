<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class ManageRelay extends Page
{
    protected string $view = 'filament.pages.manage-relay';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedSignal;

    public static function canAccess(): bool
    {
        return auth()->user()?->role !== 'user';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Radio';
    }

    public function getRelayStatus(): array
    {
        $output = [];
        $stations = ['kbrbaik' => 'Radio Kabar Baik', 'suara' => 'Suara PGIW Jabar', 'pojok' => 'Pojok Podcast'];
        foreach ($stations as $slug => $name) {
            $running = $this->isProcessRunning($slug);
            $output[] = [
                'slug' => $slug,
                'name' => $name,
                'running' => $running,
                'pid' => $running ? $this->getPid($slug) : null,
            ];
        }
        return $output;
    }

    private function isProcessRunning(string $slug): bool
    {
        exec("pgrep -f 'ffmpeg.*/$slug' 2>/dev/null", $out, $code);
        return $code === 0 && count($out) > 0;
    }

    private function getPid(string $slug): ?string
    {
        exec("pgrep -f 'ffmpeg.*/$slug' 2>/dev/null", $out);
        return $out[0] ?? null;
    }

    public function startRelay(): void
    {
        $script = '/home/ubuntu/scripts/radio-relay.sh';
        if (!file_exists($script)) {
            Notification::make()->danger()->title('Script relay tidak ditemukan')->send();
            return;
        }
        exec("bash $script > /dev/null 2>&1 &");
        sleep(1);
        Notification::make()->success()->title('Relay dijalankan')->send();
    }

    public function stopRelay(): void
    {
        exec('pkill -f "ffmpeg.*icecast" 2>/dev/null');
        sleep(1);
        Notification::make()->success()->title('Relay dimatikan')->send();
    }

    public function restartRelay(): void
    {
        $this->stopRelay();
        sleep(1);
        $this->startRelay();
    }

    public function getTitle(): string
    {
        return 'Relay Radio';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('start')
                ->label('Start Relay')
                ->icon('heroicon-o-play')
                ->color('success')
                ->action('startRelay'),
            Action::make('restart')
                ->label('Restart')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->action('restartRelay'),
            Action::make('stop')
                ->label('Stop Relay')
                ->icon('heroicon-o-stop')
                ->color('danger')
                ->action('stopRelay'),
        ];
    }
}
