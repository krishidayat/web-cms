<?php

namespace App\Modules\Radio\Models;

use App\Models\Station;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RelayLog extends Model
{
    protected $fillable = [
        "source_station_id", "target_station_id",
        "scheduled_at", "started_at", "ended_at",
        "status", "error_message", "listener_peak",
    ];

    protected function casts(): array
    {
        return [
            "scheduled_at" => "datetime",
            "started_at" => "datetime",
            "ended_at" => "datetime",
            "listener_peak" => "integer",
        ];
    }

    public function sourceStation(): BelongsTo
    {
        return $this->belongsTo(Station::class, "source_station_id");
    }

    public function targetStation(): BelongsTo
    {
        return $this->belongsTo(Station::class, "target_station_id");
    }
}
