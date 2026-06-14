<?php

use App\Models\Station;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('station.{id}', function ($user, $id) {
    return Station::find($id) !== null;
});
