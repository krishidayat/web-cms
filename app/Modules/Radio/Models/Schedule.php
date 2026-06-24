<?php

namespace App\Modules\Radio\Models;

use App\Models\Station;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = [
        "show_id", "station_id", "d_j_id", "playlist_id", "name", "description",
        "day_of_week", "specific_date", "start_time", "end_time",
        "stream_type", "show_type", "relay_source_station_id",
        "color", "url", "is_active", "is_recurring", "priority",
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

    public function show(): BelongsTo
    {
        return $this->belongsTo(Show::class);
    }

    public function dj(): BelongsTo
    {
        return $this->belongsTo(DJ::class, "d_j_id");
    }

    public function playlist(): BelongsTo
    {
        return $this->belongsTo(Playlist::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(ShowEntry::class)->orderBy('position');
    }

    public function relaySourceStation(): BelongsTo
    {
        return $this->belongsTo(Station::class, "relay_source_station_id");
    }

    public function isActiveOnDate(Carbon $date): bool
    {
        if (!$this->is_active) return false;

        if ($this->specific_date) {
            return $this->specific_date === $date->format('Y-m-d');
        }

        if ($this->is_recurring) {
            return $this->day_of_week === strtolower($date->format('l'));
        }

        return false;
    }
}
