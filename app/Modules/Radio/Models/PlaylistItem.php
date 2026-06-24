<?php

namespace App\Modules\Radio\Models;

use App\Models\Station;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlaylistItem extends Model
{
    protected $fillable = [
        "playlist_id", "station_id", "audio_track_id",
        "title", "artist", "item_type",
        "audio_file", "webstream_url", "podcast_url", "podcast_rss",
        "duration", "duration_display", "cover_url",
        "fade_in", "fade_out", "cue_in", "cue_out",
        "is_active", "sort_order",
    ];

    protected function casts(): array
    {
        return [
            "is_active" => "boolean",
            "duration" => "integer",
            "fade_in" => "decimal:1",
            "fade_out" => "decimal:1",
            "cue_in" => "decimal:1",
            "cue_out" => "decimal:1",
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function playlist(): BelongsTo
    {
        return $this->belongsTo(Playlist::class);
    }

    public function audioTrack(): BelongsTo
    {
        return $this->belongsTo(AudioTrack::class);
    }
}
