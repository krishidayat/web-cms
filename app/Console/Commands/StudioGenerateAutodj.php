<?php

namespace App\Console\Commands;

use App\Models\Schedule;
use App\Models\Station;
use Illuminate\Console\Command;

class StudioGenerateAutodj extends Command
{
    protected $signature = 'studio:generate-autodj {station? : Station slug}';
    protected $description = 'Generate Liquidsoap .liq config with time-based switching from Studio schedules';

    public function handle(): int
    {
        $stations = $this->argument('station')
            ? Station::where('slug', $this->argument('station'))->where('is_active', true)->get()
            : Station::where('is_active', true)->get();

        $outputDir = '/etc/liquidsoap';
        $playlistDir = '/var/lib/liquidsoap/playlists';
        $logDir = '/var/log/liquidsoap';
        $stationSlug = null;

        foreach ($stations as $station) {
            $stationSlug = $station->slug;

            // Get all schedules for this station (all days)
            $schedules = Schedule::where('station_id', $station->id)
                ->where('is_active', true)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();

            if ($schedules->isEmpty()) {
                $this->warn("Station [{$station->slug}] - No schedules found, generating default config");
                $this->generateDefaultConfig($station, $outputDir, $playlistDir);
                continue;
            }

            $this->generateStationConfig($station, $schedules, $outputDir, $playlistDir, $logDir);
            $this->info("Generated autodj for [{$station->slug}] - {$schedules->count()} schedules");
        }

        // Regenerate all.liq to include ALL stations with autodj
        $this->generateAllConfig($stations, $outputDir, $playlistDir, $logDir);

        return Command::SUCCESS;
    }

    private function generateStationConfig($station, $schedules, $outputDir, $playlistDir, $logDir): void
    {
        $slug = $station->slug;
        $mount = $station->stream_mount ?: '/' . ($slug === 'kbrbaik' ? 'stream' : $slug);
        $name = $station->name;
        $lines = [];
        $lines[] = 'set("log.file.path", "' . $logDir . '/autodj-' . $slug . '.log")';
        $lines[] = 'set("log.level", 3)';
        $lines[] = '';

        // Group schedules by day
        $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        $switchBlocks = [];

        foreach ($days as $day) {
            $daySchedules = $schedules->where('day_of_week', $day);

            if ($daySchedules->isEmpty()) {
                continue;
            }

            $switchForDay = [];

            foreach ($daySchedules as $schedule) {
                $startTime = $schedule->start_time;
                $endTime = $schedule->end_time;
                if (is_string($startTime)) {
                    $startTime = substr($startTime, 11, 5);
                    $endTime = substr($endTime, 11, 5);
                } else {
                    $startTime = $startTime->format('H:i');
                    $endTime = $endTime->format('H:i');
                }
                $startH = (int) substr($startTime, 0, 2);
                $startM = (int) substr($startTime, 3, 2);
                $endH = (int) substr($endTime, 0, 2);
                $endM = (int) substr($endTime, 3, 2);

                $sourceName = 'src_' . $schedule->id;

                if ($schedule->show_type === 'relay' && $schedule->relaySourceStation) {
                    $relayStream = 'https://radio.kbrbaik.live/' . ltrim($schedule->relaySourceStation->stream_mount ?: $schedule->relaySourceStation->slug, '/');
                    $lines[] = '# Relay: ' . $schedule->name;
                    $lines[] = $sourceName . ' = mksafe(input.http("' . $relayStream . '"))';
                    $lines[] = '';
                } elseif ($schedule->show_type === 'webstream' || $schedule->show_type === 'podcast') {
                    $webstreamUrl = $this->getWebstreamUrl($schedule);
                    $lines[] = '# Webstream: ' . $schedule->name;
                    if ($webstreamUrl) {
                        $lines[] = $sourceName . ' = mksafe(input.http("' . $webstreamUrl . '"))';
                    } else {
                        $lines[] = $sourceName . ' = mksafe(playlist(reload=60, "' . $playlistDir . '/' . $slug . '-' . $schedule->id . '.m3u"))';
                    }
                    $lines[] = '';
                } else {
                    // Playlist-based show
                    $m3uFile = $playlistDir . '/' . $slug . '-' . $schedule->id . '.m3u';
                    $lines[] = '# Playlist: ' . $schedule->name;
                    $lines[] = $sourceName . ' = mksafe(playlist(reload=60, "' . $m3uFile . '"))';
                    $lines[] = '';
                }

                // Build time range condition
                $startCondition = $startH . 'h' . str_pad($startM, 2, '0', STR_PAD_LEFT) . 'm';
                $endCondition = $endH . 'h' . str_pad($endM, 2, '0', STR_PAD_LEFT) . 'm';

                if ($startH > $endH || ($startH === $endH && $startM >= $endM)) {
                    // Crosses midnight: e.g. 18:00 - 06:00
                    $switchForDay[] = [
                        'condition' => '{' . $startCondition . '-24h00m || 0h00m-' . $endCondition . '}',
                        'source' => $sourceName,
                    ];
                } else {
                    $switchForDay[] = [
                        'condition' => '{' . $startCondition . '-' . $endCondition . '}',
                        'source' => $sourceName,
                    ];
                }
            }

            $dayIndex = array_search($day, $days);
            $dayName = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'][$dayIndex];

            $lines[] = '# ── ' . $dayName . ' ──';
            $lines[] = $slug . '_' . $day . ' = switch(track_sensitive=false,';
            foreach ($switchForDay as $s) {
                $lines[] = '    [' . $s['condition'] . ', ' . $s['source'] . '],';
            }
            $lines[] = ')';
            $lines[] = '';

            $switchBlocks[$day] = $slug . '_' . $day;
        }

        // Fallback: default playlist
        $defaultM3u = $playlistDir . '/' . $slug . '.m3u';
        $lines[] = '# Default fallback';
        $lines[] = 'default_src = mksafe(playlist(reload=60, "' . $defaultM3u . '"))';
        $lines[] = '';

        // Day-based switch
        $lines[] = '# Day-of-week switch';
        if (!empty($switchBlocks)) {
            $lines[] = $slug . '_daily = switch(track_sensitive=false, [';
            foreach ($switchBlocks as $day => $src) {
                $lines[] = '    ({ 0h00m-24h00m }, ' . $src . '),';
            }
            $lines[] = '])';
        }
        $lines[] = '';

        // Output to Icecast
        $lines[] = 'radio = fallback(track_sensitive=false, [' . $slug . '_daily, default_src])';
        $lines[] = 'safe = mksafe(radio)';
        $lines[] = '';
        $lines[] = 'output.icecast(';
        $lines[] = '    %mp3(bitrate=128, stereo=false),';
        $lines[] = '    host = "localhost", port = 8000,';
        $lines[] = '    password = "hackme",';
        $lines[] = '    mount = "' . $mount . '",';
        $lines[] = '    name = "' . $name . '",';
        $lines[] = '    description = "' . $name . ' - AutoDJ by Studio",';
        $lines[] = '    genre = "Radio",';
        $lines[] = '    safe';
        $lines[] = ');';

        $filePath = $outputDir . '/autodj-' . $slug . '.liq';
        file_put_contents($filePath, implode("\n", $lines) . "\n");
    }

    private function generateDefaultConfig($station, $outputDir, $playlistDir): void
    {
        $slug = $station->slug;
        $mount = $station->stream_mount ?: '/' . ($slug === 'kbrbaik' ? 'stream' : $slug);
        $name = $station->name;

        $lines = [
            'set("log.file.path", "/var/log/liquidsoap/autodj-' . $slug . '.log")',
            'set("log.level", 3)',
            '',
            '# Default playlist',
            'default_src = mksafe(playlist(reload=60, "' . $playlistDir . '/' . $slug . '.m3u"))',
            '',
            'output.icecast(',
            '    %mp3(bitrate=128, stereo=false),',
            '    host = "localhost", port = 8000,',
            '    password = "hackme",',
            '    mount = "' . $mount . '",',
            '    name = "' . $name . '",',
            '    description = "' . $name . ' - AutoDJ by Studio",',
            '    genre = "Radio",',
            '    default_src',
            ');',
            '',
        ];

        file_put_contents($outputDir . '/autodj-' . $slug . '.liq', implode("\n", $lines) . "\n");
    }

    private function generateAllConfig($stations, $outputDir, $playlistDir, $logDir): void
    {
        $lines = [];
        $lines[] = 'set("log.file.path", "' . $logDir . '/autodj-all.log")';
        $lines[] = 'set("log.level", 3)';
        $lines[] = '';

        foreach ($stations as $station) {
            $slug = $station->slug;
            $mount = $station->stream_mount ?: '/' . ($slug === 'kbrbaik' ? 'stream' : $slug);
            $name = $station->name;
            $varName = str_replace('-', '_', $slug);

            $lines[] = '# ' . $name;
            $lines[] = $varName . ' = mksafe(playlist(reload=60, "' . $playlistDir . '/' . $slug . '.m3u"))';
            $lines[] = 'output.icecast(';
            $lines[] = '    %mp3(bitrate=128, stereo=false),';
            $lines[] = '    host = "localhost", port = 8000,';
            $lines[] = '    password = "hackme",';
            $lines[] = '    mount = "' . $mount . '",';
            $lines[] = '    name = "' . $name . '",';
            $lines[] = '    ' . $varName;
            $lines[] = ');';
            $lines[] = '';
        }

        file_put_contents($outputDir . '/autodj-all.liq', implode("\n", $lines) . "\n");
    }

    private function getWebstreamUrl($schedule): ?string
    {
        $items = \App\Models\PlaylistItem::where('playlist_id', $schedule->playlist_id)
            ->where('item_type', 'webstream')
            ->where('is_active', true)
            ->first();

        return $items?->webstream_url;
    }
}
