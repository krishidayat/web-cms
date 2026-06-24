<?php

namespace App\Modules\Radio\Models;

use App\Models\Station;
use App\Models\CommunityProject;
use App\Models\Studio;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Episode extends Model
{
    protected $fillable = [
        "station_id", "project_id", "d_j_id", "title", "description", "thumbnail",
        "audio_file", "duration", "is_published", "published_at", "studio_id",
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(CommunityProject::class, "project_id");
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    protected function casts(): array
    {
        return [
            "is_published" => "boolean",
            "published_at" => "datetime",
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function dj(): BelongsTo
    {
        return $this->belongsTo(DJ::class);
    }
}
