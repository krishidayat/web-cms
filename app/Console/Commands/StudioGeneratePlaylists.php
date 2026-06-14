<?php

namespace App\Console\Commands;

use App\Models\AudioTrack;
use App\Models\Station;
use Illuminate\Console\Command;

class StudioGeneratePlaylists extends Command
{
    protected $signature = 'studio:generate-playlists {station? : Station slug}';
    protected $description = 'Generate M3U playlists from Studio database for Liquidsoap';

    public function handle(): int
    {
        $stations = $this->argument('station')
            ? Station::where('slug', $this->argument('station'))->where('is_active', true)->get()
            : Station::where('is_active', true)->get();

        $playlistDir = '/var/lib/liquidsoap/playlists';

        if (!is_dir($playlistDir)) {
            mkdir($playlistDir, 0755, true);
        }

        $count = 0;
        foreach ($stations as $station) {
            $tracks = AudioTrack::where('station_id', $station->id)
                ->where('is_active', true)
                ->whereNotNull('file_path')
                ->orderBy('title')
                ->get();

            if ($tracks->isEmpty()) {
                $this->warn("Station [{$station->slug}] - No tracks found");
                file_put_contents($playlistDir . '/' . $station->slug . '.m3u', "#EXTM3U\n");
                continue;
            }

            $lines = ['#EXTM3U'];
            $basePath = '/var/www/radio/storage/app/public/';

            foreach ($tracks as $track) {
                $duration = $track->duration ?? -1;
                $title = $track->title;
                $artist = $track->artist ?? '';
                $lines[] = "#EXTINF:{$duration},{$artist} - {$title}";
                $lines[] = $basePath . $track->file_path;
            }

            $file = $playlistDir . '/' . $station->slug . '.m3u';
            file_put_contents($file, implode("\n", $lines) . "\n");
            $this->info("Generated [{$file}] - " . $tracks->count() . ' tracks');
            $count++;
        }

        $this->info("Done. Updated {$count} station playlists.");
        return Command::SUCCESS;
    }
}
