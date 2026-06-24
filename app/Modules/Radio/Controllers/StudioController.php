<?php

namespace App\Modules\Radio\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Station;
use App\Modules\Radio\Models\AudioTrack;
use App\Modules\Radio\Models\LiveStream;
use App\Modules\Radio\Models\Playlist;
use App\Modules\Radio\Models\PlaylistItem;
use App\Modules\Radio\Models\PlayoutLog;
use App\Modules\Radio\Models\RelayLog;
use App\Modules\Radio\Models\Schedule;
use App\Modules\Radio\Models\Show;
use App\Modules\Radio\Models\ShowEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class StudioController extends Controller
{
    private function getStation()
    {
        if (session()->has('studio_station_id')) {
            $station = Station::find(session('studio_station_id'));
            if ($station && $station->is_active) {
                request()->merge(['station' => $station]);
                view()->share('station', $station);
                app()->instance('currentStation', $station);
                return $station;
            }
        }

        $station = request('station');
        if (!$station) {
            $station = Station::where('is_active', true)->first();
            if ($station) {
                request()->merge(['station' => $station]);
                view()->share('station', $station);
                app()->instance('currentStation', $station);
            }
        }
        return $station;
    }

    private function stationCheck(): Station
    {
        $station = $this->getStation();
        abort_unless($station, 404, 'Station not found');
        return $station;
    }

    public function switchStation(Request $req)
    {
        $data = $req->validate(['station_id' => 'required|integer|exists:stations,id']);
        $station = Station::findOrFail($data['station_id']);
        abort_unless($station->is_active, 403);

        session(['studio_station_id' => $station->id]);

        return response()->json([
            'success' => true,
            'station_id' => $station->id,
            'station_name' => $station->name,
            'station_slug' => $station->slug,
        ]);
    }

    public function dashboard()
    {
        $station = $this->stationCheck();
        $now = now();

        $totalTracks = AudioTrack::where('station_id', $station->id)->count();
        $totalPlaylists = Playlist::where('station_id', $station->id)->count();
        $todaySchedules = Schedule::where('station_id', $station->id)
            ->where(function ($q) use ($now) {
                $q->where('day_of_week', strtolower($now->format('l')))
                  ->orWhere('specific_date', $now->toDateString());
            })
            ->where('is_active', true)
            ->orderBy('start_time')
            ->get();
        $activeLive = LiveStream::where('station_id', $station->id)
            ->where('status', 'live')->first();
        $nowPlaying = $this->fetchNowPlaying($station);
        $recentLogs = PlayoutLog::where('station_id', $station->id)
            ->latest()->take(10)->get();

        $allStations = Station::where('is_active', true)->orderBy('name')->get();

        return view('radio::studio.dashboard_v2', compact(
            'station', 'totalTracks', 'totalPlaylists',
            'todaySchedules', 'activeLive', 'nowPlaying',
            'recentLogs', 'allStations',
        ));
    }

    public function tracks()
    {
        $station = $this->stationCheck();
        $nowPlaying = $this->fetchNowPlaying($station);
        $tracks = AudioTrack::where('station_id', $station->id)
            ->orderBy('updated_at', 'desc')
            ->paginate(50);
        return view('radio::studio.tracks', compact('station', 'nowPlaying', 'tracks'));
    }

    public function tracksJson()
    {
        $station = $this->stationCheck();
        $search = request('search');
        $genre = request('genre');
        $sort = request('sort', 'title');

        $query = AudioTrack::where('station_id', $station->id);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('artist', 'like', "%{$search}%")
                  ->orWhere('album', 'like', "%{$search}%");
            });
        }
        if ($genre) {
            $query->where('genre', $genre);
        }

        $tracks = $query->orderBy($sort)->get();

        return response()->json($tracks);
    }

    public function tracksUpload(Request $req)
    {
        $station = $this->stationCheck();

        $data = $req->validate([
            'title' => 'required|string|max:255',
            'artist' => 'nullable|string|max:255',
            'album' => 'nullable|string|max:255',
            'genre' => 'nullable|string|max:100',
            'audio_file' => 'required|file|mimes:mp3,wav,ogg,aac,flac|max:307200',
        ]);

        $path = $req->file('audio_file')->store('audio/' . $station->slug, 'public');

        $track = AudioTrack::create([
            'station_id' => $station->id,
            'title' => $data['title'],
            'artist' => $data['artist'] ?? '',
            'album' => $data['album'] ?? null,
            'genre' => $data['genre'] ?? null,
            'file_path' => $path,
            'file_size' => $req->file('audio_file')->getSize(),
            'mime_type' => $req->file('audio_file')->getMimeType(),
            'is_active' => true,
        ]);

        if (class_exists('\getID3')) {
            try {
                $getID3 = new \getID3();
                $info = $getID3->analyze($req->file('audio_file')->getPathname());
                if (isset($info['playtime_seconds'])) {
                    $track->duration = (int) $info['playtime_seconds'];
                    $track->bitrate = $info['audio']['bitrate'] ?? null;
                    $track->sample_rate = $info['audio']['sample_rate'] ?? null;
                    $track->channels = $info['audio']['channels'] ?? null;
                    $track->save();
                }
            } catch (\Exception $e) {}
        }

        if ($req->wantsJson()) {
            return response()->json(['success' => true, 'track' => $track]);
        }

        return redirect()->back()->with('success', 'Lagu berhasil diupload!');
    }

    public function tracksBulkUpload(Request $req)
    {
        $station = $this->stationCheck();

        $req->validate([
            'audio_files' => 'required|array',
            'audio_files.*' => 'file|mimes:mp3,wav,ogg,aac,flac|max:307200',
        ]);

        $results = [];
        $errors = [];
        $hasGetID3 = class_exists('\getID3');

        foreach ($req->file('audio_files') as $file) {
            try {
                $title = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $artist = '';
                $album = '';
                $genre = '';
                $duration = null;
                $bitrate = null;
                $sampleRate = null;
                $channels = null;
                $year = null;
                $trackNumber = null;

                if ($hasGetID3) {
                    try {
                        $getID3 = new \getID3();
                        $info = $getID3->analyze($file->getPathname());
                        if (isset($info['tags']['id3v2'])) {
                            $t = $info['tags']['id3v2'];
                            $title = $t['title'][0] ?? $title;
                            $artist = $t['artist'][0] ?? $t['band'][0] ?? '';
                            $album = $t['album'][0] ?? '';
                            $genre = $t['genre'][0] ?? $t['genreid'][0] ?? '';
                            $year = isset($t['year'][0]) ? (int)$t['year'][0] : null;
                            $trackNumber = isset($t['track_number'][0]) ? (int)$t['track_number'][0] : null;
                        } elseif (isset($info['tags']['id3v1'])) {
                            $t = $info['tags']['id3v1'];
                            $title = $t['title'][0] ?? $title;
                            $artist = $t['artist'][0] ?? '';
                            $album = $t['album'][0] ?? '';
                            $genre = $t['genre'][0] ?? '';
                        }
                        $duration = isset($info['playtime_seconds']) ? (int)$info['playtime_seconds'] : null;
                        $bitrate = $info['audio']['bitrate'] ?? null;
                        $sampleRate = $info['audio']['sample_rate'] ?? null;
                        $channels = $info['audio']['channels'] ?? null;
                    } catch (\Exception $e) {}
                }

                $path = $file->store('audio/' . $station->slug, 'public');

                $track = AudioTrack::create([
                    'station_id' => $station->id,
                    'title' => $title,
                    'artist' => $artist,
                    'album' => $album ?: null,
                    'genre' => $genre ?: null,
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'duration' => $duration,
                    'bitrate' => $bitrate,
                    'sample_rate' => $sampleRate,
                    'channels' => $channels,
                    'year' => $year,
                    'track_number' => $trackNumber,
                    'is_active' => true,
                ]);

                $results[] = $track;
            } catch (\Exception $e) {
                $errors[] = $file->getClientOriginalName() . ': ' . $e->getMessage();
            }
        }

        if ($req->wantsJson()) {
            return response()->json([
                'success' => true,
                'imported' => count($results),
                'errors' => $errors,
                'tracks' => $results,
            ]);
        }

        $msg = count($results) . ' lagu berhasil diimport!';
        if ($errors) {
            $msg .= ' ' . count($errors) . ' gagal: ' . implode(', ', $errors);
        }
        return redirect()->back()->with('success', $msg);
    }

    public function tracksUpdate(Request $req, AudioTrack $track)
    {
        $station = $this->stationCheck();
        abort_if($track->station_id !== $station->id, 403);

        $data = $req->validate([
            'title' => 'required|string|max:255',
            'artist' => 'nullable|string|max:255',
            'album' => 'nullable|string|max:255',
            'genre' => 'nullable|string|max:100',
            'year' => 'nullable|integer|min:1900|max:2099',
            'track_number' => 'nullable|integer|min:1|max:999',
            'composer' => 'nullable|string|max:255',
            'bpm' => 'nullable|numeric|min:20|max:300',
            'license' => 'nullable|string|max:50',
        ]);

        $track->update($data);

        return response()->json(['success' => true, 'track' => $track]);
    }

    public function tracksDelete(AudioTrack $track)
    {
        $station = $this->stationCheck();
        abort_if($track->station_id !== $station->id, 403);

        if ($track->file_path && Storage::disk('public')->exists($track->file_path)) {
            Storage::disk('public')->delete($track->file_path);
        }
        $track->delete();

        return response()->json(['success' => true]);
    }

    public function playlists()
    {
        $station = $this->stationCheck();
        $nowPlaying = $this->fetchNowPlaying($station);
        $playlists = Playlist::where('station_id', $station->id)
            ->withCount('activeItems')
            ->orderBy('sort_order')
            ->get();
        $periods = Playlist::getPeriods();
        $periodIcons = Playlist::getPeriodIcons();
        return view('radio::studio.playlists', compact('station', 'nowPlaying', 'playlists', 'periods', 'periodIcons'));
    }

    public function playlistShow(Playlist $playlist)
    {
        $station = $this->stationCheck();
        abort_if($playlist->station_id !== $station->id, 403);

        $nowPlaying = $this->fetchNowPlaying($station);
        $items = $playlist->activeItems()->get();
        $library = AudioTrack::where('station_id', $station->id)
            ->where('is_active', true)
            ->whereNotIn('id', $items->pluck('audio_track_id'))
            ->orderBy('title')
            ->get();

        return view('radio::studio.playlist-editor', compact('station', 'nowPlaying', 'playlist', 'items', 'library'));
    }

    public function playlistItems(Playlist $playlist)
    {
        $station = $this->stationCheck();
        abort_if($playlist->station_id !== $station->id, 403);

        $items = $playlist->activeItems()->with('audioTrack')->get();
        return response()->json($items);
    }

    public function playlistAddItem(Request $req, Playlist $playlist)
    {
        $station = $this->stationCheck();
        abort_if($playlist->station_id !== $station->id, 403);

        $data = $req->validate([
            'audio_track_id' => 'required|integer|exists:audio_tracks,id',
        ]);

        $track = AudioTrack::findOrFail($data['audio_track_id']);
        $maxOrder = PlaylistItem::where('playlist_id', $playlist->id)->max('sort_order') ?? 0;

        $item = PlaylistItem::create([
            'playlist_id' => $playlist->id,
            'station_id' => $station->id,
            'audio_track_id' => $track->id,
            'title' => $track->title,
            'artist' => $track->artist,
            'item_type' => 'audio',
            'audio_file' => $track->file_path,
            'duration' => $track->duration,
            'sort_order' => $maxOrder + 1,
            'is_active' => true,
        ]);

        return response()->json(['success' => true, 'item' => $item]);
    }

    public function playlistRemoveItem(PlaylistItem $item)
    {
        $station = $this->stationCheck();
        abort_if($item->station_id !== $station->id, 403);

        $item->delete();

        PlaylistItem::where('playlist_id', $item->playlist_id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->each(function ($i, $index) {
                $i->update(['sort_order' => $index + 1]);
            });

        return response()->json(['success' => true]);
    }

    public function playlistReorder(Request $req, Playlist $playlist)
    {
        $station = $this->stationCheck();
        abort_if($playlist->station_id !== $station->id, 403);

        $data = $req->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|integer|exists:playlist_items,id',
            'items.*.sort_order' => 'required|integer|min:0',
        ]);

        foreach ($data['items'] as $itemData) {
            PlaylistItem::where('id', $itemData['id'])
                ->where('playlist_id', $playlist->id)
                ->update(['sort_order' => $itemData['sort_order']]);
        }

        return response()->json(['success' => true]);
    }

    public function schedules()
    {
        $station = $this->stationCheck();
        $nowPlaying = $this->fetchNowPlaying($station);
        $schedules = Schedule::where('station_id', $station->id)
            ->with(['dj', 'playlist', 'relaySourceStation'])
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();
        $playlists = Playlist::where('station_id', $station->id)
            ->where('is_active', true)->get();
        $stations = Station::where('is_active', true)->where('id', '!=', $station->id)->get();

        return view('radio::studio.schedules', compact('station', 'nowPlaying', 'schedules', 'playlists', 'stations'));
    }

    public function schedulesJson()
    {
        $station = $this->stationCheck();
        $schedules = Schedule::where('station_id', $station->id)
            ->where('is_active', true)
            ->with(['dj', 'playlist', 'relaySourceStation'])
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'title' => $s->name,
                    'description' => $s->description,
                    'day' => $s->day_of_week,
                    'start' => $s->start_time->format('H:i'),
                    'end' => $s->end_time->format('H:i'),
                    'color' => $s->color,
                    'show_type' => $s->show_type,
                    'dj' => $s->dj?->name,
                    'playlist' => $s->playlist?->name,
                    'relay_source' => $s->relaySourceStation?->name,
                ];
            });

        return response()->json($schedules);
    }

    public function schedulesStore(Request $req)
    {
        $station = $this->stationCheck();

        $data = $req->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'show_type' => 'required|in:playlist,live_dj,relay,podcast,automation',
            'playlist_id' => 'nullable|integer|exists:playlists,id',
            'relay_source_station_id' => 'nullable|integer|exists:stations,id',
            'color' => 'nullable|string|max:7',
            'is_recurring' => 'boolean',
            'specific_date' => 'nullable|date',
        ]);

        $data['station_id'] = $station->id;
        $data['stream_type'] = $data['show_type'] === 'live_dj' ? 'live' : $data['show_type'];
        $data['is_recurring'] = $data['is_recurring'] ?? true;
        $data['color'] = $data['color'] ?? '#3B82F6';

        $schedule = Schedule::create($data);

        return response()->json(['success' => true, 'schedule' => $schedule]);
    }

    public function schedulesUpdate(Request $req, Schedule $schedule)
    {
        $station = $this->stationCheck();
        abort_if($schedule->station_id !== $station->id, 403);

        $data = $req->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'day_of_week' => 'required|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'show_type' => 'required|in:playlist,live_dj,relay,podcast,automation',
            'playlist_id' => 'nullable|integer|exists:playlists,id',
            'relay_source_station_id' => 'nullable|integer|exists:stations,id',
            'color' => 'nullable|string|max:7',
            'is_recurring' => 'boolean',
            'specific_date' => 'nullable|date',
        ]);

        $schedule->update($data);

        return response()->json(['success' => true, 'schedule' => $schedule]);
    }

    public function schedulesDelete(Schedule $schedule)
    {
        $station = $this->stationCheck();
        abort_if($schedule->station_id !== $station->id, 403);

        $schedule->delete();
        return response()->json(['success' => true]);
    }

    public function relayConfig()
    {
        $station = $this->stationCheck();
        $nowPlaying = $this->fetchNowPlaying($station);
        $relayTargets = Station::where('is_active', true)
            ->where('id', '!=', $station->id)
            ->get();
        $relayLogs = RelayLog::where('source_station_id', $station->id)
            ->orWhere('target_station_id', $station->id)
            ->latest()
            ->take(20)
            ->get();

        return view('radio::studio.relay', compact('station', 'nowPlaying', 'relayTargets', 'relayLogs'));
    }

    public function relayToggle(Request $req)
    {
        $station = $this->stationCheck();

        $data = $req->validate([
            'is_relay_source' => 'boolean',
            'relay_day' => 'nullable|in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'relay_time' => 'nullable|date_format:H:i',
            'relay_duration' => 'nullable|integer|min:15|max:480',
        ]);

        $station->update($data);

        return response()->json(['success' => true, 'station' => $station]);
    }

    public function relayLogs()
    {
        $station = $this->stationCheck();
        $logs = RelayLog::where('source_station_id', $station->id)
            ->orWhere('target_station_id', $station->id)
            ->with(['sourceStation', 'targetStation'])
            ->latest()
            ->paginate(20);

        return response()->json($logs);
    }

    public function liveStatus()
    {
        $station = $this->stationCheck();
        $live = LiveStream::where('station_id', $station->id)
            ->whereIn('status', ['preparing', 'live'])
            ->with('user')
            ->first();

        return response()->json([
            'live' => $live ? true : false,
            'stream' => $live,
        ]);
    }

    public function liveStart(Request $req)
    {
        $station = $this->stationCheck();

        $data = $req->validate([
            'stream_url' => 'required|url|max:500',
        ]);

        LiveStream::where('station_id', $station->id)
            ->whereIn('status', ['preparing', 'live'])
            ->update(['status' => 'ended', 'ended_at' => now()]);

        $live = LiveStream::create([
            'station_id' => $station->id,
            'user_id' => auth()->id(),
            'stream_url' => $data['stream_url'],
            'status' => 'live',
            'started_at' => now(),
        ]);

        return response()->json(['success' => true, 'live' => $live]);
    }

    public function liveEnd()
    {
        $station = $this->stationCheck();

        LiveStream::where('station_id', $station->id)
            ->whereIn('status', ['preparing', 'live'])
            ->update(['status' => 'ended', 'ended_at' => now()]);

        return response()->json(['success' => true]);
    }

    public function rundown()
    {
        $station = $this->stationCheck();
        $now = now();
        $today = strtolower($now->format('l'));
        $currentTime = $now->format('H:i:s');

        $nowPlaying = $this->fetchNowPlaying($station);

        $todaySchedules = Schedule::where('station_id', $station->id)
            ->where('is_active', true)
            ->where(function ($q) use ($today, $now) {
                $q->where('day_of_week', $today)
                  ->orWhere('specific_date', $now->toDateString());
            })
            ->orderBy('start_time')
            ->get();

        $activeSchedule = $todaySchedules->first(function ($s) use ($currentTime) {
            $start = $s->start_time;
            $end = $s->end_time;
            return $currentTime >= $start && $currentTime <= $end;
        });

        $nextSchedules = $todaySchedules->filter(function ($s) use ($currentTime) {
            return $s->start_time > $currentTime;
        })->take(3);

        $queue = collect();
        if ($activeSchedule && $activeSchedule->playlist_id) {
            $queue = PlaylistItem::where('playlist_id', $activeSchedule->playlist_id)
                ->where('is_active', true)
                ->with('audioTrack')
                ->orderBy('sort_order')
                ->take(10)
                ->get();
        }

        $upcomingTracks = collect();
        if ($nextSchedules->isNotEmpty()) {
            $nextPlaylistIds = $nextSchedules->pluck('playlist_id')->filter();
            $upcomingTracks = PlaylistItem::whereIn('playlist_id', $nextPlaylistIds)
                ->where('is_active', true)
                ->with('audioTrack')
                ->orderBy('sort_order')
                ->take(5)
                ->get();
        }

        $allStations = Station::where('is_active', true)->orderBy('name')->get();

        return view('radio::studio.rundown', compact(
            'station', 'nowPlaying', 'todaySchedules',
            'activeSchedule', 'nextSchedules', 'queue',
            'upcomingTracks', 'allStations'
        ));
    }

    public function nowPlaying()
    {
        $station = $this->stationCheck();
        return response()->json($this->fetchNowPlaying($station));
    }

    private function fetchNowPlaying($station)
    {
        try {
            $response = Http::timeout(10)->get('https://radio.kbrbaik.live/status-json.xsl');
            if ($response->successful()) {
                $data = $response->json();
                $sources = $data['icestats']['source'] ?? [];

                $mount = $station->stream_mount ?? '/stream';
                foreach ($sources as $src) {
                    $listenUrl = $src['listenurl'] ?? '';
                    if (str_contains($listenUrl, $mount)) {
                        return [
                            'title' => $src['title'] ?? 'LibreTime',
                            'artist' => $src['artist_name'] ?? '',
                            'listeners' => $src['listeners'] ?? 0,
                            'listener_peak' => $src['listener_peak'] ?? 0,
                            'server_name' => $src['server_name'] ?? $station->name,
                            'stream_start' => $src['stream_start_iso8601'] ?? null,
                            'audio_info' => $src['audio_info'] ?? '',
                            'online' => true,
                        ];
                    }
                }
            }
        } catch (\Exception $e) {}

        return ['title' => 'Offline', 'artist' => '', 'listeners' => 0, 'online' => false];
    }

    public function stations()
    {
        $stations = Station::where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->id,
                    'name' => $s->name,
                    'slug' => $s->slug,
                    'mount' => $s->stream_mount,
                    'is_relay_source' => $s->is_relay_source,
                ];
            });

        return response()->json($stations);
    }

    public function genres()
    {
        $station = $this->stationCheck();
        $genres = AudioTrack::where('station_id', $station->id)
            ->whereNotNull('genre')
            ->select('genre')
            ->distinct()
            ->pluck('genre')
            ->sort()
            ->values();

        return response()->json($genres);
    }

    public function searchLibrary()
    {
        $station = $this->stationCheck();
        $q = request('q');

        $tracks = AudioTrack::where('station_id', $station->id)
            ->where('is_active', true)
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('artist', 'like', "%{$q}%")
                      ->orWhere('album', 'like', "%{$q}%");
            })
            ->orderBy('title')
            ->take(20)
            ->get();

        return response()->json($tracks);
    }

    public function schedulesTodayWithTracks()
    {
        $station = $this->stationCheck();
        $now = now();
        $today = strtolower($now->format('l'));

        $schedules = Schedule::where('station_id', $station->id)
            ->where('is_active', true)
            ->where(function ($q) use ($today, $now) {
                $q->where('day_of_week', $today)
                  ->orWhere('specific_date', $now->toDateString());
            })
            ->orderBy('start_time')
            ->get();

        $result = $schedules->map(function ($s) {
            $entries = $s->entries()->with('audioTrack')->get();
            $tracks = $entries->map(function ($e) {
                $track = $e->audioTrack;
                if (!$track) return null;
                return [
                    'id' => $track->id,
                    'title' => $track->title,
                    'artist' => $track->artist,
                    'album' => $track->album,
                    'duration' => $track->duration,
                ];
            })->filter()->values();

            return [
                'id' => $s->id,
                'name' => $s->name,
                'start_time' => $s->start_time instanceof \Carbon\Carbon ? $s->start_time->format('H:i') : substr((string)$s->start_time, 0, 5),
                'end_time' => $s->end_time instanceof \Carbon\Carbon ? $s->end_time->format('H:i') : substr((string)$s->end_time, 0, 5),
                'is_active' => $s->is_active,
                'is_upcoming' => false,
                'show_id' => $s->show_id,
                'color' => $s->color ?? '#00aacc',
                'tracks' => $tracks,
                'track_count' => $tracks->count(),
            ];
        });

        return response()->json($result);
    }

    public function showAddTrack(Request $req, Show $show)
    {
        $station = $this->stationCheck();
        abort_if($show->station_id !== $station->id, 403);

        $data = $req->validate([
            'audio_track_id' => 'required|integer|exists:audio_tracks,id',
        ]);

        $track = AudioTrack::findOrFail($data['audio_track_id']);

        $now = now();
        $today = strtolower($now->format('l'));
        $schedule = Schedule::where('show_id', $show->id)
            ->where('station_id', $station->id)
            ->where('is_active', true)
            ->where(function ($q) use ($today, $now) {
                $q->where('day_of_week', $today)
                  ->orWhere('specific_date', $now->toDateString());
            })
            ->orderBy('start_time')
            ->first();

        if (!$schedule) {
            return response()->json(['success' => false, 'message' => 'Tidak ada jadwal aktif untuk show ini hari ini'], 404);
        }

        $maxPos = ShowEntry::where('schedule_id', $schedule->id)->max('position') ?? 0;

        $entry = ShowEntry::create([
            'schedule_id' => $schedule->id,
            'audio_track_id' => $track->id,
            'type' => 'audio',
            'position' => $maxPos + 1,
            'title' => $track->title,
            'artist' => $track->artist,
            'duration_seconds' => $track->duration,
        ]);

        return response()->json(['success' => true, 'entry' => $entry]);
    }

    public function showRemoveTrack(Request $req, Show $show, AudioTrack $track)
    {
        $station = $this->stationCheck();
        abort_if($show->station_id !== $station->id, 403);

        $deleted = ShowEntry::whereHas('schedule', function ($q) use ($show) {
            $q->where('show_id', $show->id);
        })->where('audio_track_id', $track->id)->delete();

        return response()->json(['success' => $deleted > 0]);
    }
}
