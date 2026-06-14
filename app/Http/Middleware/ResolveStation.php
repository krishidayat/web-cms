<?php

namespace App\Http\Middleware;

use App\Models\Station;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveStation
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $station = Station::where('domain', $host)->where('is_active', true)->first();

        if (!$station) {
            $station = Station::where('is_active', true)->first();
        }

        $request->merge(['station' => $station]);
        view()->share('station', $station);
        app()->instance('currentStation', $station);

        return $next($request);
    }
}
