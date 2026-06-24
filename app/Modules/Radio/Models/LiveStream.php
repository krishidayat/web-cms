<?php

namespace App\Modules\Radio\Models;

use App\Models\Station;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LiveStream extends Model
{
    protected $fillable = [
        "station_id", "user_id", "stream_url",
        "started_at", "ended_at", "status",
        "listener_peak", "recording_path", "notes",
    ];

    protected function casts(): array
    {
        return [
            "started_at" => "datetime",
            "ended_at" => "datetime",
            "listener_peak" => "integer",
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
