<?php

namespace App\Modules\Radio\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShowEntry extends Model
{
    protected $fillable = [
        "schedule_id", "audio_track_id", "type", "position",
        "title", "artist", "duration_seconds", "duration_human",
        "webstream_url", "fade_in", "fade_out",
        "cue_in", "cue_out", "cover_url", "icon",
    ];

    protected function casts(): array
    {
        return [
            "duration_seconds" => "integer",
            "position" => "integer",
            "fade_in" => "decimal:1",
            "fade_out" => "decimal:1",
            "cue_in" => "decimal:1",
            "cue_out" => "decimal:1",
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function audioTrack(): BelongsTo
    {
        return $this->belongsTo(AudioTrack::class);
    }
}
