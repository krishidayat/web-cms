---
name: radio-broadcasting
description: Manage radio streaming, AzuraCast integration, Icecast relay, AutoDJ, playlists, schedules, live streaming, and playout logging for KbrBaik multi-station.
---

# Radio Broadcasting (KbrBaik)

## When to use this skill
Use this skill when working with radio streaming features: AzuraCast API, Icecast relay, AutoDJ, scheduled playlists, live DJ streaming, playout logs, or audio track management.

## Architecture

### Streaming Stack
- **AzuraCast** — main radio management (Docker on radio.kbrbaik.live)
- **Icecast** — streaming server with mount points per station
- **Laravel Schedule/Commands** — auto-DJ generation and relay management
- **Studio Manager** (`/manage`) — web UI for DJs and operators

### Stations
Each station has:
- An AzuraCast station instance (API-managed)
- Icecast mount points proxied via nginx
- Scheduled playlist periods: subuh, pagi, siang, sore, malam
- Relay system for simulcasting

### AzuraCast Integration
Service: `app/Services/AzuraCastService.php`

Key API operations:
```php
AzuraCastService::nowPlaying($stationId)  // get current track
AzuraCastService::queue($stationId)       // get play queue
```

### Audio Tracks
Model: `App\Models\AudioTrack` (soft deletes)
- Stored in `storage/app/public/audio/{station_slug}/`
- Belongs to Station, optionally to Community
- Key fields: title, artist, album, duration, file_path, track_number

### Playlists
Model: `App\Models\Playlist`
- Has many `PlaylistItem` (ordered, with `activeItems` scope)
- Used by Schedules for AutoDJ

### Scheduled Playlists
Model: `App\Models\Schedule`
- DJ assignment via `d_j_id`
- Relay source via `relay_source_station_id`
- Time periods: subuh (dawn), pagi (morning), siang (afternoon), sore (evening), malam (night)

### Relay System
- RelaySources define Icecast relay targets
- RelayLog tracks relay status source → target
- Manage via Studio Manager or Filament panel (`ManageRelay` page)

### Live Streaming
Model: `App\Models\LiveStream`
- Links Station + User as broadcaster
- Manages live streaming sessions

### Playout Logging
Model: `App\Models\PlayoutLog`
- Logs every track played per station
- Links to AudioTrack and Schedule
- Used for reporting and analytics

### Studio Manager (`/manage`)
Controller: `App\Http\Controllers\StudioController`
- Dashboard with now-playing overview
- CRUD for audio tracks, playlists, schedules
- Relay management (start/stop/status)
- Live stream controls
- Playlist generation commands

### Console Commands
- `php artisan studio:generate-playlists` — generate AutoDJ playlists
- `php artisan studio:generate-autodj` — AutoDJ queue generation
- `php artisan studio:stream-test` — stream testing
- `php artisan stream:playlist` — stream playlist management
- `php artisan stream:manage` — general stream management
- `php artisan studio:seed-playlists` — seed playlist data
- `php artisan rss:import-media` — import media from RSS
- `php artisan import:podcast-rss` — import podcast RSS feeds

### Public Playlist (Pojok)
Route: `GET /pojok/public/{period}` — returns playlist by time period
Domain: pojok.kbrbaik.live

### Notes
- Icecast polling via `radio.kbrbaik.live/status-json.xsl`
- DJs authenticate via `/manage/login` (role: admin or dj)
- AzuraCast runs in Docker on the same VPS
