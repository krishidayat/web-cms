<?php

namespace App\Modules\Radio\Models;

use App\Models\Station;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RelaySource extends Model
{
    protected $fillable = [
        'station_id', 'name', 'url', 'is_active',
    ];

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }
}
