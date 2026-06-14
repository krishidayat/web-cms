<?php

namespace App\Console\Commands;

use App\Models\Station;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use SimpleXMLElement;

class ImportPodcastRss extends Command
{
    protected $signature = 'podcast:import {url : RSS feed URL} {station? : Station slug}';
    protected $description = 'Import episodes from an RSS feed URL';

    public function handle(): int
    {
        $url = $this->argument('url');

        $query = Station::where('is_active', true);
        if ($slug = $this->argument('station')) {
            $query->where('slug', $slug);
        }
        $station = $query->first();

        if (!$station) {
            $this->error('Station not found');
            return self::FAILURE;
        }

        $this->info("Fetching RSS: {$url}");

        $response = Http::get($url);
        if (!$response->ok()) {
            $this->error("Failed to fetch RSS: {$response->status()}");
            return self::FAILURE;
        }

        $xml = simplexml_load_string($response->body());
        if (!$xml) {
            $this->error('Invalid XML');
            return self::FAILURE;
        }

        $imported = 0;
        $skipped = 0;

        foreach ($xml->channel->item as $item) {
            $title = (string) $item->title;
            if (!$title) continue;

            $existing = $station->episodes()->where('title', $title)->first();
            if ($existing) {
                $skipped++;
                continue;
            }

            $description = (string) $item->description;
            $audioUrl = '';
            $duration = null;

            foreach ($item->enclosure as $enc) {
                $attrs = $enc->attributes();
                if ((string) $attrs['type'] === 'audio/mpeg') {
                    $audioUrl = (string) $attrs['url'];
                }
            }

            if (!$audioUrl) continue;

            $audioFile = $this->downloadAudio($audioUrl, $station);
            if (!$audioFile) {
                $this->warn("Failed to download: {$audioUrl}");
                continue;
            }

            $publishedAt = null;
            if ($item->pubDate) {
                $publishedAt = date('Y-m-d H:i:s', strtotime((string) $item->pubDate));
            }

            if ($item->children('itunes', true)->duration) {
                $duration = (string) $item->children('itunes', true)->duration;
            }

            $station->episodes()->create([
                'title' => $title,
                'description' => strip_tags($description),
                'audio_file' => $audioFile,
                'duration' => $duration,
                'is_published' => true,
                'published_at' => $publishedAt,
            ]);

            $imported++;
        }

        $this->info("Done. Imported: {$imported}, Skipped (duplicate): {$skipped}");
        return self::SUCCESS;
    }

    private function downloadAudio(string $url, Station $station): ?string
    {
        $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'mp3';
        $filename = 'audio/' . Str::random(40) . '.' . $ext;
        $path = storage_path("app/public/{$filename}");

        $response = Http::sink($path)->get($url);
        if (!$response->ok() || !file_exists($path)) {
            return null;
        }

        return $filename;
    }
}
