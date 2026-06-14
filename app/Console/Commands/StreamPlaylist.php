<?php

namespace App\Console\Commands;

use App\Models\Station;
use Illuminate\Console\Command;

class StreamPlaylist extends Command
{
    protected $signature = 'stream:playlist {station? : Station slug}';
    protected $description = 'Stream playlist items to Icecast via FFmpeg';

    public function handle(): int
    {
        $query = Station::where('is_active', true);
        if ($slug = $this->argument('station')) {
            $query->where('slug', $slug);
        }
        $station = $query->first();

        if (!$station) {
            $this->error('Station not found');
            return self::FAILURE;
        }

        $items = $station->playlistItems()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($items->isEmpty()) {
            $this->error("No playlist items for {$station->name}");
            return self::FAILURE;
        }

        $this->info("Streaming {$station->name} to Icecast {$station->stream_mount}");

        $password = config('services.icecast.source_password', 'hackme');
        echo $password;
        $host = 'localhost';
        $port = $station->stream_port;

        $playlistPath = storage_path("app/playlist_{$station->slug}.txt");
        $lines = $items->map(fn($i) => "file '" . storage_path("app/public/{$i->audio_file}") . "'")->toArray();
        file_put_contents($playlistPath, implode("\n", $lines));

        $cmd = sprintf(
            'ffmpeg -re -f concat -safe 0 -stream_loop -1 -i %s -c:a libmp3lame -b:a 128k -f mp3 icecast://source:%s@%s:%d%s 2>&1',
            escapeshellarg($playlistPath),
            escapeshellarg($password),
            $host,
            $port,
            $station->stream_mount
        );

        $this->info("Running: ffmpeg ...");
        passthru($cmd, $exitCode);

        return $exitCode === 0 ? self::SUCCESS : self::FAILURE;
    }
}
