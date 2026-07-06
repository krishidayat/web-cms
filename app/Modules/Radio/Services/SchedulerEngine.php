<?php

namespace App\Modules\Radio\Services;

use App\Models\Station;
use App\Modules\Radio\Events\NowPlaying;
use App\Modules\Radio\Models\PlayoutLog;
use App\Modules\Radio\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SchedulerEngine
{
    protected LiquidsoapClient $liquidsoap;
    protected string $playlistDir;

    public function __construct()
    {
        $this->liquidsoap = new LiquidsoapClient();
        $this->playlistDir = config('radio.liquidsoap.playlist_dir', '/var/lib/liquidsoap/playlists');
    }

    public function getWIB(): Carbon
    {
        return Carbon::now('Asia/Jakarta');
    }

    public function getActiveSchedule(Station $station): ?Schedule
    {
        $now = $this->getWIB();
        $nowMinutes = ($now->hour * 60) + $now->minute;
        $dayOfWeek = strtolower($now->englishDayOfWeek);

        $schedules = Schedule::where('station_id', $station->id)
            ->where('is_active', true)
            ->orderBy('priority', 'desc')
            ->get();

        $bestMatch = null;
        $bestPriority = -999;

        foreach ($schedules as $schedule) {
            // Specific date schedules take precedence
            if ($schedule->specific_date) {
                $specificDate = Carbon::parse($schedule->specific_date);
                if ($specificDate->format('Y-m-d') !== $now->format('Y-m-d')) {
                    continue;
                }
            } elseif ($schedule->is_recurring) {
                if ($schedule->day_of_week !== $dayOfWeek) {
                    continue;
                }
            } else {
                continue;
            }

            $startParts = explode(':', $schedule->start_time instanceof Carbon
                ? $schedule->start_time->format('H:i')
                : (is_string($schedule->start_time) ? $schedule->start_time : $schedule->start_time->format('H:i'));

            $endParts = explode(':', $schedule->end_time instanceof Carbon
                ? $schedule->end_time->format('H:i')
                : (is_string($schedule->end_time) ? $schedule->end_time : $schedule->end_time->format('H:i'));

            $startMin = ((int) $startParts[0] * 60) + (int) $startParts[1];
            $endMin = ((int) $endParts[0] * 60) + (int) $endParts[1];

            // Handle midnight-crossing schedules (end < start)
            if ($endMin <= $startMin) {
                $endMin += 1440;
            }

            // Check if current time falls within the schedule window
            $checkNow = $nowMinutes;

            // Handle midnight case for the current time check
            if ($checkNow < $startMin) {
                $checkNow += 1440;
            }

            if ($checkNow >= $startMin && $checkNow < $endMin) {
                $priority = $schedule->priority ?? 0;
                if ($priority > $bestPriority) {
                    $bestPriority = $priority;
                    $bestMatch = $schedule;
                }
            }
        }

        return $bestMatch;
    }

    public function buildLiquidsoapConfig(Station $station, ?Schedule $schedule): string
    {
        $slug = $station->slug;
        $mount = $station->stream_mount ?? "/{$slug}";
        $port = $station->stream_port ?? 8000;
        $sourcePassword = config('services.icecast.source_password', 'radio_source_2026');

        $config = '';

        // Live DJ input
        $config .= "# Live DJ input for {$slug}\n";
        $config .= "{$slug}_live = input.harbor(\"{$slug}\", port={$port}, password=\"{$sourcePassword}\")\n\n";

        // Scheduled playlist
        if ($schedule) {
            $showName = $schedule->name;
            $config .= "# Schedule: {$showName}\n";

            switch ($schedule->show_type) {
                case 'live_dj':
                    $config .= "{$slug}_show = {$slug}_live\n";
                    break;

                case 'relay':
                    $relayUrl = $schedule->url
                        ?? ($schedule->relaySourceStation
                            ? "http://127.0.0.1:8000{$schedule->relaySourceStation->stream_mount}"
                            : '');
                    if ($relayUrl) {
                        $config .= "{$slug}_show = mksafe(input.http(\"{$relayUrl}\"))\n";
                    } else {
                        $config .= "{$slug}_show = {$slug}_live\n";
                    }
                    break;

                case 'podcast':
                case 'webstream':
                    $streamUrl = $schedule->url ?? '';
                    if ($streamUrl) {
                        $config .= "{$slug}_show = mksafe(input.http(\"{$streamUrl}\"))\n";
                    } else {
                        $config .= $this->buildPlaylistFallback($slug, $schedule);
                    }
                    break;

                case 'playlist':
                case 'automation':
                default:
                    $config .= $this->buildPlaylistFallback($slug, $schedule);
                    break;
            }
        } else {
            // No schedule — use live DJ or blank
            $config .= "{$slug}_show = {$slug}_live\n";
        }

        // Safety fallback to live
        $config .= "{$slug}_show = fallback(track_sensitive=false, [{$slug}_show, {$slug}_live])\n\n";

        // Output
        $config .= "# Output for {$slug}\n";
        $config .= "output.icecast(\n";
        $config .= "  %mp3(bitrate=192, samplerate=44100, stereo=true),\n";
        $config .= "  host=\"127.0.0.1\",\n";
        $config .= "  port={$port},\n";
        $config .= "  password=\"{$sourcePassword}\",\n";
        $config .= "  mount=\"{$mount}\",\n";
        $config .= "  name=\"{$station->name}\",\n";
        $config .= "  genre=\"Religious\",\n";
        $config .= "  {$slug}_show\n";
        $config .= ")\n";

        return $config;
    }

    protected function buildPlaylistFallback(string $slug, ?Schedule $schedule): string
    {
        $playlistPath = rtrim($this->playlistDir, '/') . "/{$slug}.m3u";

        if ($schedule) {
            $showName = preg_replace('/[^a-zA-Z0-9_]+/', '_', strtolower($schedule->name));
            $schedulePlaylistPath = rtrim($this->playlistDir, '/') . "/{$slug}_{$showName}.m3u";
            $playlistPath = $schedulePlaylistPath;
        }

        return "{$slug}_playlist = playlist(mode=\"normal\", reload=60, \"{$playlistPath}\")\n" .
               "{$slug}_show = fallback(track_sensitive=false, [{$slug}_playlist, blank(duration=0.)])\n";
    }

    public function generatePlaylistFile(Station $station, ?Schedule $schedule): string
    {
        $slug = $station->slug;
        $filename = "{$slug}.m3u";

        if ($schedule) {
            $showName = preg_replace('/[^a-zA-Z0-9_]+/', '_', strtolower($schedule->name));
            $filename = "{$slug}_{$showName}.m3u";
        }

        $filePath = rtrim($this->playlistDir, '/') . "/{$filename}";
        $lines = [];

        if ($schedule && $schedule->show_type !== 'live_dj' && $schedule->show_type !== 'relay') {
            $entries = $schedule->entries;

            if ($entries->isNotEmpty()) {
                foreach ($entries as $entry) {
                    if ($entry->webstream_url) {
                        $lines[] = $entry->webstream_url;
                    } elseif ($entry->audioTrack && $entry->audioTrack->file_path) {
                        $trackPath = $entry->audioTrack->file_path;

                        if (!str_starts_with($trackPath, 'http') && !str_starts_with($trackPath, '/')) {
                            $trackPath = Storage::disk('public')->url($trackPath);
                        }

                        $lines[] = $trackPath;
                    }
                }
            }

            // Fallback: use schedule's linked playlist items
            if (empty($lines) && $schedule->playlist_id) {
                $playlist = $schedule->playlist;
                if ($playlist) {
                    foreach ($playlist->activeItems as $item) {
                        if ($item->webstream_url) {
                            $lines[] = $item->webstream_url;
                        } elseif ($item->audioTrack && $item->audioTrack->file_path) {
                            $trackPath = $item->audioTrack->file_path;
                            if (!str_starts_with($trackPath, 'http') && !str_starts_with($trackPath, '/')) {
                                $trackPath = Storage::disk('public')->url($trackPath);
                            }
                            $lines[] = $trackPath;
                        }
                    }
                }
            }
        }

        // Absolute fallback — silent stream
        if (empty($lines)) {
            $lines[] = '/var/lib/liquidsoap/silence.ogg';
        }

        $dir = dirname($filePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($filePath, implode("\n", $lines) . "\n");

        return $filePath;
    }

    public function syncStation(Station $station): array
    {
        $now = $this->getWIB();
        $schedule = $this->getActiveSchedule($station);

        $result = [
            'station_id' => $station->id,
            'station_slug' => $station->slug,
            'schedule_id' => $schedule?->id,
            'schedule_name' => $schedule?->name ?? '-',
            'show_type' => $schedule?->show_type ?? 'idle',
            'wib' => $now->format('H:i'),
            'status' => 'ok',
        ];

        try {
            // Generate playlist file
            $playlistFile = $this->generatePlaylistFile($station, $schedule);

            // Connect to Liquidsoap and reload
            if ($this->liquidsoap->connect()) {
                $sources = $this->liquidsoap->listSources();
                $playlistId = $station->slug . '_playlist';

                if (in_array($playlistId, $sources)) {
                    $this->liquidsoap->reload($playlistId);
                    $result['reload'] = true;
                } else {
                    $result['reload'] = false;
                    $result['note'] = "Source '{$playlistId}' not found — config may need generation";
                }

                // Get current metadata
                $showId = $station->slug . '_show';
                if (in_array($showId, $sources)) {
                    $meta = $this->liquidsoap->nowPlaying($showId);
                    $result['now_playing'] = $meta;

                    // Broadcast NowPlaying event
                    NowPlaying::dispatch(
                        $station,
                        $meta['title'] ?? ($schedule?->name ?? 'Silence'),
                        $meta['artist'] ?? null,
                        $meta['album'] ?? null,
                        $meta['artwork_url'] ?? null,
                    );
                }

                $this->liquidsoap->disconnect();
            } else {
                $result['status'] = 'liquidsoap_unreachable';
                $result['note'] = 'Liquidsoap Telnet not available';
            }

            // Log playout history
            if ($schedule) {
                PlayoutLog::create([
                    'station_id' => $station->id,
                    'schedule_id' => $schedule->id,
                    'played_at' => $now,
                    'source' => match ($schedule->show_type) {
                        'live_dj' => 'live',
                        'relay' => 'relay',
                        default => 'autodj',
                    },
                ]);
            }
        } catch (\Throwable $e) {
            Log::error("[Scheduler] Error syncing station {$station->slug}: " . $e->getMessage());
            $result['status'] = 'error';
            $result['error'] = $e->getMessage();
        }

        return $result;
    }

    public function syncAll(): array
    {
        $stations = Station::where('is_active', true)->get();
        $results = [];

        foreach ($stations as $station) {
            $results[] = $this->syncStation($station);
        }

        return $results;
    }

    public function getScheduleTimeline(Station $station, ?string $date = null): array
    {
        $target = $date ? Carbon::parse($date, 'Asia/Jakarta') : $this->getWIB();
        $dayOfWeek = strtolower($target->englishDayOfWeek);
        $dateStr = $target->format('Y-m-d');

        $schedules = Schedule::where('station_id', $station->id)
            ->where('is_active', true)
            ->where(function ($q) use ($dayOfWeek, $dateStr) {
                $q->where(function ($sub) use ($dayOfWeek) {
                    $sub->where('is_recurring', true)
                        ->where('day_of_week', $dayOfWeek);
                })->orWhere('specific_date', $dateStr);
            })
            ->with(['show', 'dj', 'playlist', 'relaySourceStation'])
            ->orderBy('start_time')
            ->get();

        return $schedules->map(fn (Schedule $s) => [
            'id' => $s->id,
            'name' => $s->name,
            'start_time' => $s->start_time instanceof Carbon
                ? $s->start_time->format('H:i')
                : $s->start_time,
            'end_time' => $s->end_time instanceof Carbon
                ? $s->end_time->format('H:i')
                : $s->end_time,
            'show_type' => $s->show_type,
            'color' => $s->color,
            'show_name' => $s->show?->name,
            'dj_name' => $s->dj?->name,
            'playlist_name' => $s->playlist?->name,
            'description' => $s->description,
            'priority' => $s->priority,
        ])->values()->toArray();
    }
}
