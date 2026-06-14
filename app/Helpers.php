<?php

use App\Models\Station;
use Illuminate\Support\Facades\Request;

if (!function_exists('station')) {
    function station(): ?Station
    {
        try {
            $station = app('currentStation');
            if ($station instanceof Station) {
                return $station;
            }
        } catch (\Throwable $e) {
            // binding not set, fall through to query
        }

        $host = Request::getHost();
        $station = Station::where('domain', $host)->where('is_active', true)->first();

        if (!$station) {
            $station = Station::where('is_active', true)->first();
        }

        if ($station) {
            try {
                app()->instance('currentStation', $station);
            } catch (\Throwable $e) {
                // container not available
            }
        }

        return $station;
    }
}
