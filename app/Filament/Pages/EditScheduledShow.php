<?php

namespace App\Filament\Pages;

use App\Models\AudioTrack;
use App\Models\Playlist;
use App\Models\Schedule;
use App\Models\ShowEntry;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class EditScheduledShow extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static bool $shouldRegisterNavigation = false;

    protected static string $view = 'filament.pages.edit-scheduled-show';

    protected static ?string $slug = 'schedule-content/{record}';

    public ?Schedule $schedule = null;

    public string $search = '';

    public string $libraryTab = 'tracks';

    public string $relayUrl = '';

    public function mount(int $record): void
    {
        $this->schedule = Schedule::with('show.station', 'station')
            ->findOrFail($record);
    }

    public static function canAccess(): bool
    {
        return auth()->user()?->role !== 'user';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Radio';
    }

    public function getTitle(): string
    {
        return $this->schedule?->name ?? 'Edit Jadwal';
    }

    public function getEntries()
    {
        if (!$this->schedule) return collect();
        return $this->schedule->entries()->orderBy('position')->get();
    }

    public function getTracks()
    {
        $query = AudioTrack::where('station_id', $this->schedule->station_id)
            ->where('is_active', true);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', "%{$this->search}%")
                  ->orWhere('artist', 'like', "%{$this->search}%")
                  ->orWhere('album', 'like', "%{$this->search}%");
            });
        }

        return $query->orderBy('title')->take(50)->get();
    }

    public function getPlaylists()
    {
        return Playlist::where('station_id', $this->schedule->station_id)
            ->withCount('activeItems')
            ->get()
            ->map(function ($p) {
                $p->total_duration = $p->activeItems->sum('duration') ?? 0;
                return $p;
            });
    }

    public function addTrack(int $trackId): void
    {
        $track = AudioTrack::find($trackId);
        if (!$track) return;

        $maxPos = ShowEntry::where('schedule_id', $this->schedule->id)->max('position') ?? 0;

        ShowEntry::create([
            'schedule_id' => $this->schedule->id,
            'audio_track_id' => $track->id,
            'type' => 'track',
            'position' => $maxPos + 1,
            'title' => $track->title,
            'artist' => $track->artist,
            'duration_seconds' => $track->duration ?? 0,
            'duration_human' => $track->duration ? $this->formatDuration($track->duration) : null,
            'cover_url' => $track->cover_art_path,
            'icon' => '🎵',
        ]);

        Notification::make()->title('Trek ditambahkan')->success()->send();
    }

    public function addPlaylist(int $playlistId): void
    {
        $playlist = Playlist::with('activeItems')->find($playlistId);
        if (!$playlist) return;

        $maxPos = ShowEntry::where('schedule_id', $this->schedule->id)->max('position') ?? 0;
        $pos = $maxPos + 1;

        foreach ($playlist->activeItems as $item) {
            ShowEntry::create([
                'schedule_id' => $this->schedule->id,
                'audio_track_id' => $item->audio_track_id,
                'type' => $item->item_type ?? 'track',
                'position' => $pos++,
                'title' => $item->title,
                'artist' => $item->artist,
                'duration_seconds' => $item->duration ?? 0,
                'duration_human' => $item->duration_display ?? ($item->duration ? $this->formatDuration($item->duration) : null),
                'webstream_url' => $item->webstream_url,
                'cover_url' => $item->cover_url,
                'icon' => $item->item_type === 'webstream' ? '🔗' : '🎵',
            ]);
        }

        $count = $playlist->activeItems->count();
        Notification::make()
            ->title("{$count} trek dari playlist {$playlist->name} ditambahkan")
            ->success()
            ->send();
    }

    public function removeEntry(int $entryId): void
    {
        $entry = ShowEntry::where('schedule_id', $this->schedule->id)
            ->findOrFail($entryId);
        $entry->delete();

        $this->reindexPositions();

        Notification::make()->title('Item dihapus')->success()->send();
    }

    public function addWebstream(): void
    {
        $url = trim($this->relayUrl);
        if (!$url) {
            Notification::make()->title('URL relay diperlukan')->danger()->send();
            return;
        }

        $maxPos = ShowEntry::where('schedule_id', $this->schedule->id)->max('position') ?? 0;

        ShowEntry::create([
            'schedule_id' => $this->schedule->id,
            'type' => 'webstream',
            'position' => $maxPos + 1,
            'title' => 'Relay: ' . parse_url($url, PHP_URL_HOST) ?: $url,
            'duration_seconds' => 0,
            'duration_human' => '∞',
            'webstream_url' => $url,
            'icon' => '🔗',
        ]);

        Notification::make()->title('Relay webstream ditambahkan')->success()->send();
    }

    public function moveEntry(int $entryId, string $direction): void
    {
        $entry = ShowEntry::where('schedule_id', $this->schedule->id)
            ->findOrFail($entryId);

        $swap = $direction === 'up'
            ? ShowEntry::where('schedule_id', $this->schedule->id)
                ->where('position', '<', $entry->position)
                ->orderBy('position', 'desc')
                ->first()
            : ShowEntry::where('schedule_id', $this->schedule->id)
                ->where('position', '>', $entry->position)
                ->orderBy('position')
                ->first();

        if ($swap) {
            $tmp = $entry->position;
            $entry->position = $swap->position;
            $swap->position = $tmp;
            $entry->save();
            $swap->save();
        }
    }

    public function getTotalDurationSeconds(): int
    {
        return (int) ShowEntry::where('schedule_id', $this->schedule->id)
            ->where('type', '!=', 'webstream')
            ->sum('duration_seconds');
    }

    public function getScheduleDurationSeconds(): int
    {
        $start = Carbon::parse($this->schedule->start_time);
        $end = Carbon::parse($this->schedule->end_time);
        if ($end->lessThan($start)) $end->addDay();
        return $start->diffInSeconds($end);
    }

    public function getDurationPercent(): float
    {
        $total = $this->getScheduleDurationSeconds();
        if ($total <= 0) return 0;
        return min(100, round($this->getTotalDurationSeconds() / $total * 100, 1));
    }

    public function getRemainingSeconds(): int
    {
        return $this->getScheduleDurationSeconds() - $this->getTotalDurationSeconds();
    }

    private function reindexPositions(): void
    {
        $entries = ShowEntry::where('schedule_id', $this->schedule->id)
            ->orderBy('position')
            ->get();

        $pos = 1;
        foreach ($entries as $entry) {
            $entry->position = $pos++;
            $entry->save();
        }
    }

    private function formatDuration(int $seconds): string
    {
        if ($seconds >= 3600) {
            return sprintf('%d:%02d:%02d', floor($seconds / 3600), floor(($seconds % 3600) / 60), $seconds % 60);
        }
        return sprintf('%d:%02d', floor($seconds / 60), $seconds % 60);
    }
}
