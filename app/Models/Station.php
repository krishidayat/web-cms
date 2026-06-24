<?php

namespace App\Models;

use App\Modules\Radio\Models\AudioTrack;
use App\Modules\Radio\Models\DJ;
use App\Modules\Radio\Models\Episode;
use App\Modules\Radio\Models\LiveStream;
use App\Modules\Radio\Models\Playlist;
use App\Modules\Radio\Models\PlaylistItem;
use App\Modules\Radio\Models\PlayoutLog;
use App\Modules\Radio\Models\RelayLog;
use App\Modules\Radio\Models\RelaySource;
use App\Modules\Radio\Models\Schedule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    protected $fillable = [
        "name", "slug", "domain", "description", "logo",
        "stream_mount", "stream_port", "stream_mode", "is_active",
        "is_relay_source", "relay_day", "relay_time", "relay_duration", "timezone",
    ];

    public function djs(): HasMany
    {
        return $this->hasMany(DJ::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function episodes(): HasMany
    {
        return $this->hasMany(Episode::class);
    }

    public function playlistItems(): HasMany
    {
        return $this->hasMany(PlaylistItem::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function trainings(): HasMany
    {
        return $this->hasMany(Training::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    public function statistics(): HasMany
    {
        return $this->hasMany(Statistic::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class);
    }

    public function mediaItems(): HasMany
    {
        return $this->hasMany(MediaItem::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function relaySources(): HasMany
    {
        return $this->hasMany(RelaySource::class);
    }

    public function audioTracks(): HasMany
    {
        return $this->hasMany(AudioTrack::class);
    }

    public function playlists(): HasMany
    {
        return $this->hasMany(Playlist::class);
    }

    public function relayLogsAsSource(): HasMany
    {
        return $this->hasMany(RelayLog::class, "source_station_id");
    }

    public function relayLogsAsTarget(): HasMany
    {
        return $this->hasMany(RelayLog::class, "target_station_id");
    }

    public function liveStreams(): HasMany
    {
        return $this->hasMany(LiveStream::class);
    }

    public function playoutLogs(): HasMany
    {
        return $this->hasMany(PlayoutLog::class);
    }
}
