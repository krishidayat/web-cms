<?php

namespace App\Console\Commands;

use App\Models\Station;
use Illuminate\Console\Command;

class StreamManage extends Command
{
    protected $signature = 'stream:manage {station? : Station slug}';
    protected $description = 'Manage streaming mode (relay/playlist) for stations';

    public function handle(): int
    {
        $query = Station::where('is_active', true);
        if ($slug = $this->argument('station')) {
            $query->where('slug', $slug);
        }
        $stations = $query->get();

        if ($stations->isEmpty()) {
            $this->error('No active stations found');
            return self::FAILURE;
        }

        foreach ($stations as $station) {
            $this->info("=== {$station->name} ===");
            $this->line("Mode: {$station->stream_mode}");
            $this->line("Mount: {$station->stream_mount}");

            $this->killProcess($station);

            if ($station->stream_mode === 'playlist') {
                $this->startPlaylist($station);
            } else {
                $this->startRelay($station);
            }
        }

        return self::SUCCESS;
    }

    protected function killProcess(Station $station): void
    {
        $pattern = $station->stream_mount;
        exec("pkill -f \"ffmpeg.*{$pattern}\" 2>/dev/null");
        $this->line("Killed existing process for {$station->stream_mount}");
        sleep(1);
    }

    protected function startPlaylist(Station $station): void
    {
        $items = $station->playlistItems()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($items->isEmpty()) {
            $this->warn("No playlist items for {$station->name}");
            return;
        }

        $password = config('services.icecast.source_password', 'hackme');
        $playlistPath = storage_path("app/playlist_{$station->slug}.txt");
        $lines = $items->map(fn($i) => "file '" . storage_path("app/public/{$i->audio_file}") . "'")->toArray();
        file_put_contents($playlistPath, implode("\n", $lines));

        $cmd = sprintf(
            'nohup ffmpeg -re -f concat -safe 0 -stream_loop -1 -i %s -c:a libmp3lame -b:a 128k -f mp3 icecast://source:%s@localhost:%d%s > /tmp/relay-%s.log 2>&1 &',
            escapeshellarg($playlistPath),
            escapeshellarg($password),
            $station->stream_port,
            $station->stream_mount,
            $station->slug
        );

        exec($cmd);
        $this->info("Started playlist streaming for {$station->name}");
    }

    protected function startRelay(Station $station): void
    {
        $source = $station->relaySources()->where('is_active', true)->first();

        if (!$source) {
            $this->warn("No relay source for {$station->name}, using default Zeno FM");
            $url = 'https://stream.zeno.fm/feyne8icgratv';
        } else {
            $url = $source->url;
            $this->line("Using relay source: {$source->name} ({$url})");
        }

        $password = config('services.icecast.source_password', 'hackme');

        $cmd = sprintf(
            'nohup ffmpeg -re -i %s -c:a libmp3lame -b:a 128k -ar 44100 -ac 2 -content_type audio/mpeg -f mp3 icecast://source:%s@localhost:%d%s > /tmp/relay-%s.log 2>&1 &',
            escapeshellarg($url),
            escapeshellarg($password),
            $station->stream_port,
            $station->stream_mount,
            $station->slug
        );

        exec($cmd);
        $this->info("Started relay streaming for {$station->name}");
    }
}
