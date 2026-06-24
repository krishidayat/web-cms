<?php

namespace App\Modules\Radio\Services;

use Illuminate\Support\Facades\Http;

class AzuraCastService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.azuracast.base_url', 'http://localhost:8100');
        $this->apiKey = config('services.azuracast.api_key', '');
    }

    protected function get(string $endpoint): array
    {
        $response = Http::withHeaders([
            'X-API-Key' => $this->apiKey,
        ])->get($this->baseUrl . $endpoint);

        return $response->successful() ? $response->json() : [];
    }

    public function getStations(): array
    {
        return $this->get('/api/stations');
    }

    public function getStation(int $id): array
    {
        return $this->get("/api/station/{$id}");
    }

    public function getNowPlaying(): array
    {
        return $this->get('/api/nowplaying');
    }

    public function getStationNowPlaying(int $stationId): array
    {
        $all = $this->getNowPlaying();
        foreach ($all as $item) {
            if (($item['station']['id'] ?? 0) === $stationId) {
                return $item;
            }
        }
        return [];
    }

    public function getPlaylists(int $stationId): array
    {
        return $this->get("/api/station/{$stationId}/playlists");
    }

    public function getStreamers(int $stationId): array
    {
        return $this->get("/api/station/{$stationId}/streamers");
    }

    public function getMedia(int $stationId): array
    {
        return $this->get("/api/station/{$stationId}/files");
    }

    public function getMounts(int $stationId): array
    {
        return $this->get("/api/station/{$stationId}/mounts");
    }

    public function getQueue(int $stationId): array
    {
        return $this->get("/api/station/{$stationId}/queue");
    }

    public function getListeners(int $stationId): array
    {
        return $this->get("/api/station/{$stationId}/listeners");
    }
}
