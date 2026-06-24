<?php

namespace App\Modules\Radio\Models;

use App\Models\Station;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlayoutLog extends Model
{
    protected $fillable = [
        "station_id", "audio_track_id", "schedule_id",
        "played_at", "duration_played", "source", "listener_count",
    ];

    protected function casts(): array
    {
        return [
            "played_at" => "datetime",
            "duration_played" => "integer",
            "listener_count" => "integer",
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function audioTrack(): BelongsTo
    {
        return $this->belongsTo(AudioTrack::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }
}
