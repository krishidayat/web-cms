<?php

use App\Modules\Radio\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

Route::get('/radio/nowplaying', [StudioController::class, 'nowPlaying'])->name('api.radio.nowplaying');
Route::get('/radio/schedules', [StudioController::class, 'schedulesJson'])->name('api.radio.schedules');
Route::get('/radio/tracks', [StudioController::class, 'tracksJson'])->name('api.radio.tracks');
Route::get('/radio/stations', [StudioController::class, 'stations'])->name('api.radio.stations');
Route::get('/radio/genres', [StudioController::class, 'genres'])->name('api.radio.genres');
Route::get('/radio/live/status', [StudioController::class, 'liveStatus'])->name('api.radio.live.status');
