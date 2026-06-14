<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    protected $fillable = [
        "station_id", "d_j_id", "playlist_id", "name", "description",
        "day_of_week", "specific_date", "start_time", "end_time",
        "stream_type", "show_type", "relay_source_station_id",
        "color", "is_active", "is_recurring", "priority",
    ];

    protected function casts(): array
    {
        return [
            "start_time" => "datetime:H:i",
            "end_time" => "datetime:H:i",
            "specific_date" => "date",
            "is_recurring" => "boolean",
            "priority" => "integer",
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function dj(): BelongsTo
    {
        return $this->belongsTo(DJ::class, "d_j_id");
    }

    public function playlist(): BelongsTo
    {
        return $this->belongsTo(Playlist::class);
    }

    public function relaySourceStation(): BelongsTo
    {
        return $this->belongsTo(Station::class, "relay_source_station_id");
    }
}
