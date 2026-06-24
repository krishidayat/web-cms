<?php

namespace App\Modules\Radio\Models;

use App\Models\Station;
use App\Models\Community;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AudioTrack extends Model
{
    use SoftDeletes;

    protected $fillable = [
        "station_id", "community_id", "title", "artist", "album", "genre",
        "track_number", "year", "file_path", "file_size", "mime_type",
        "duration", "bitrate", "sample_rate", "channels",
        "cover_art_path", "composer", "bpm", "lyrics", "tags",
        "license", "play_count", "last_played_at", "playlist",
        "sort_order", "is_active",
    ];

    protected function casts(): array
    {
        return [
            "tags" => "json",
            "year" => "integer",
            "bpm" => "decimal:1",
            "play_count" => "integer",
            "last_played_at" => "datetime",
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }
}
