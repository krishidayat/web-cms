<?php

use App\Modules\Radio\Controllers\StudioController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('manage')->name('studio.')->group(function () {
    $ctrl = StudioController::class;

    Route::get('/', [$ctrl, 'dashboard'])->name('dashboard');

    Route::get('/tracks', [$ctrl, 'tracks'])->name('tracks');
    Route::get('/tracks/json', [$ctrl, 'tracksJson'])->name('tracks.json');
    Route::post('/tracks/upload', [$ctrl, 'tracksUpload'])->name('tracks.upload');
    Route::post('/tracks/bulk-upload', [$ctrl, 'tracksBulkUpload'])->name('tracks.bulk-upload');
    Route::put('/tracks/{track}', [$ctrl, 'tracksUpdate'])->name('tracks.update');
    Route::delete('/tracks/{track}', [$ctrl, 'tracksDelete'])->name('tracks.delete');

    Route::get('/playlists', [$ctrl, 'playlists'])->name('playlists');
    Route::get('/playlists/{playlist}', [$ctrl, 'playlistShow'])->name('playlist.show');
    Route::get('/playlists/{playlist}/items', [$ctrl, 'playlistItems'])->name('playlist.items');
    Route::post('/playlists/{playlist}/items', [$ctrl, 'playlistAddItem'])->name('playlist.items.add');
    Route::delete('/playlist-items/{item}', [$ctrl, 'playlistRemoveItem'])->name('playlist.items.remove');
    Route::post('/playlists/{playlist}/reorder', [$ctrl, 'playlistReorder'])->name('playlist.reorder');

    Route::get('/schedules', [$ctrl, 'schedules'])->name('schedules');
    Route::get('/schedules/json', [$ctrl, 'schedulesJson'])->name('schedules.json');
    Route::get('/schedules/today-with-tracks', [$ctrl, 'schedulesTodayWithTracks'])->name('schedules.today-with-tracks');
    Route::post('/schedules', [$ctrl, 'schedulesStore'])->name('schedules.store');
    Route::put('/schedules/{schedule}', [$ctrl, 'schedulesUpdate'])->name('schedules.update');
    Route::delete('/schedules/{schedule}', [$ctrl, 'schedulesDelete'])->name('schedules.delete');

    Route::get('/relay', [$ctrl, 'relayConfig'])->name('relay');
    Route::post('/relay/toggle', [$ctrl, 'relayToggle'])->name('relay.toggle');
    Route::get('/relay/logs', [$ctrl, 'relayLogs'])->name('relay.logs');

    Route::get('/live/status', [$ctrl, 'liveStatus'])->name('live.status');
    Route::post('/live/start', [$ctrl, 'liveStart'])->name('live.start');
    Route::post('/live/end', [$ctrl, 'liveEnd'])->name('live.end');

    Route::get('/now-playing', [$ctrl, 'nowPlaying'])->name('nowplaying');
    Route::get('/rundown', [$ctrl, 'rundown'])->name('rundown');

    Route::post('/shows/{show}/tracks', [$ctrl, 'showAddTrack'])->name('shows.tracks.add');
    Route::delete('/shows/{show}/tracks/{track}', [$ctrl, 'showRemoveTrack'])->name('shows.tracks.remove');

    Route::get('/stations', [$ctrl, 'stations'])->name('stations');
    Route::get('/genres', [$ctrl, 'genres'])->name('genres');
    Route::post('/switch-station', [$ctrl, 'switchStation'])->name('switch-station');
});

Route::get('/manage/login', function () {
    return view('radio::studio.login');
})->name('studio.login');

Route::post('/manage/login', function (Illuminate\Http\Request $req) {
    if (!auth()->attempt($req->only('email', 'password'), $req->boolean('remember'))) {
        return back()->withErrors(['email' => 'Email atau password salah.']);
    }
    $req->session()->regenerate();
    return redirect()->intended('/manage');
})->name('studio.login.post');

Route::post('/logout', function (Illuminate\Http\Request $req) {
    auth()->logout();
    $req->session()->regenerate();
    return redirect()->route('home');
})->name('logout');
