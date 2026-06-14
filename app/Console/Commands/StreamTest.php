<?php

namespace App\Console\Commands;

use App\Models\Station;
use Illuminate\Console\Command;

class StreamTest extends Command
{
    protected $signature = 'stream:test {station? : Station slug}';
    protected $description = 'Test streaming a single audio file to Icecast';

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

        $item = $station->playlistItems()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->first();

        if (!$item) {
            $this->error("No playlist items for {$station->name}");
            return self::FAILURE;
        }

        $file = storage_path("app/public/{$item->audio_file}");
        if (!file_exists($file)) {
            $this->error("File not found: {$file}");
            return self::FAILURE;
        }

        $password = config('services.icecast.source_password', 'hackme');
        $cmd = sprintf(
            'ffmpeg -re -i %s -c:a libmp3lame -b:a 128k -f mp3 icecast://source:%s@localhost:%d%s 2>/dev/null &',
            escapeshellarg($file),
            escapeshellarg($password),
            $station->stream_port,
            $station->stream_mount
        );

        $this->info("Streaming {$item->title} to {$station->stream_mount}");
        $this->warn("Run: kill \$(lsof -ti:{$station->stream_port}) to stop");
        passthru($cmd);

        return self::SUCCESS;
    }
}
