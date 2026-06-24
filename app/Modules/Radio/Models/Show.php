<?php

namespace App\Modules\Radio\Models;

use App\Models\Station;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Show extends Model
{
    protected $fillable = [
        "station_id", "name", "host", "color", "type",
        "genre", "auto_playlist", "url", "description",
        "logo", "is_active",
    ];

    protected function casts(): array
    {
        return [
            "auto_playlist" => "boolean",
            "is_active" => "boolean",
        ];
    }

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
