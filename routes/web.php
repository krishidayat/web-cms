<?php

use App\Helpers\CalendarHelper;
use App\Models\Category;
use App\Models\Event;
use App\Models\Post;
use App\Models\Station;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;


Route::get('/posts', function () {
    $station = request('station');

    $posts = $station?->posts()->where('is_published', true)->whereHas('category', fn($q) => $q->where('group', 'suara'))->latest()->paginate(12);
    $categories = $station?->categories()->where("group", "suara")->orderBy("order_column")->get();
    return view('suara.posts', compact('station', 'categories', 'posts'));
})->name('posts');

Route::get('/blog', function () {
    $station = request('station');
    $posts = $station?->posts()->where('is_published', true)->whereHas('category', fn($q) => $q->where('group', 'kbrbaik'))->latest()->paginate(12);
    $categories = $station?->categories()->where("group", "kbrbaik")->get();
    return view('kbrbaik-blog', compact('station', 'categories', 'posts'));
})->name('kbrbaik.blog');

Route::get('/posts/{slug}', function ($slug) {
    $station = request('station');
    $post = \App\Models\Post::where('slug', $slug)
        ->where('station_id', $station?->id)
        ->where('is_published', true)
        ->firstOrFail();
    $view = $station && $station->slug === 'kbrbaik' ? 'kbrbaik-post' : 'suara.post';
    return view($view, compact('station', 'post'));
})->name('post');

Route::get('/category/{slug}', function ($slug) {
    $station = request('station');
    $category = \App\Models\Category::where('slug', $slug)
        ->where('station_id', $station?->id)
        ->firstOrFail();
    $posts = $category->posts()
        ->where('station_id', $station?->id)
        ->where('is_published', true)
        ->latest()
        ->paginate(12);
    return view('suara.category', compact('station', 'posts', 'category'));
})->name('category');


Route::get('/podcasts.rss', function () {
    $station = request('station');
    $episodes = $station?->episodes()->where('is_published', true)->latest()->get();

    return response()->view('rss', [
        'station' => $station,
        'episodes' => $episodes,
    ], 200, [
        'Content-Type' => 'application/rss+xml; charset=utf-8',
    ]);
})->name('rss');

Route::get('/musik', function () {
    $station = request('station');
    $items = $station->playlistItems()->where('is_active', true)->orderBy('sort_order')->get();
    $categories = $station->categories()->get();
    return view('musik', compact('station', 'items'));
})->name('musik');

Route::post('/musik/upload', function (\Illuminate\Http\Request $req) {
    $station = request('station');
    if (!auth()->check()) {
        return redirect('/login')->with('error', 'Silakan login dulu untuk upload');
    }

    $data = $req->validate([
        'title' => 'required|string|max:255',
        'artist' => 'nullable|string|max:255',
        'audio_file' => 'required|file|mimes:mp3,wav,ogg|max:102400',
    ], [
        'audio_file.required' => 'Pilih file audio terlebih dahulu',
        'audio_file.file' => 'File gagal diupload. Cek ukuran file (max 100MB)',
        'audio_file.mimes' => 'Format file harus MP3, WAV, atau OGG',
        'audio_file.max' => 'Ukuran file maksimal 100MB',
    ]);

    $path = $req->file('audio_file')->store('audio', 'public');

    \App\Models\PlaylistItem::create([
        'station_id' => $station?->id,
        'title' => $data['title'],
        'artist' => $data['artist'] ?? '',
        'audio_file' => $path,
        'is_active' => true,
        'sort_order' => 0,
    ]);

    return redirect('/musik')->with('success', 'Lagu berhasil diupload!');
})->name('musik.upload');


Route::get('/agenda', function () {
    $station = request('station');
    $events = $station?->events()->where("is_published", true)->orderBy("event_date", "desc")->paginate(12);
    $types = collect();
    if ($station && $station->slug === 'kbrbaik') {
        return view('kbrbaik-agenda', compact('station', 'events', 'types'));
    }
    return view('kbrbaik-agenda', compact('station', 'events', 'types'));
})->name('agenda');

Route::get('/komunitas', function () {
    $station = request('station');
    $communities = \App\Models\Community::where('station_id', $station?->id)->where('is_active', true)->get();
    if ($station && $station->slug === 'kbrbaik') {
        return view('kbrbaik-komunitas', compact('station', 'communities'));
    }
    return view('kbrbaik-komunitas', compact('station', 'communities'));
})->name('komunitas');

Route::get('/komunitas/{slug}', function ($slug) {
    $station = request('station');
    $community = \App\Models\Community::where('slug', $slug)->where('station_id', $station?->id)->firstOrFail();
    $studios = $community->studios()->where('is_active', true)->get();
    $communities = \App\Models\Community::where("station_id", $station?->id ?? 1)->where("is_active", true)->get();
    $invitations = \App\Models\Invitation::where("invited_by", auth()->id())->latest()->take(20)->get();
    if ($station && $station->slug === 'kbrbaik') {
        return view('kbrbaik-komunitas-show', compact('station', 'studios', 'communities', 'invitations', 'community'));
    }
    return view('kbrbaik-komunitas-show', compact('station', 'studios', 'communities', 'invitations', 'community'));
})->name('komunitas.show');



Route::get('/studio', function () {
    $station = request('station');
    if ($station && $station->slug === 'kbrbaik') {
        return view('kbrbaik-studio', compact('station'));
    }
    return view('kbrbaik-studio', compact('station'));
})->name('studio');
Route::get('/layanan', function () {
    $station = request('station');
    if ($station && $station->slug === 'kbrbaik') {
        return view('kbrbaik-services', compact('station'));
    }
    return view('services', compact('station'));
})->name('services');

Route::get('/pelatihan', function () {
    $station = request('station');
    if ($station && $station->slug === 'kbrbaik') {
        return view('kbrbaik-pelatihan', compact('station'));
    }
    return view('pelatihan', compact('station'));
})->name('pelatihan');

Route::get('/media', function () {
    $station = request('station');
    $items = $station?->playlistItems()->where('is_active', true)->orderBy('sort_order')->get();
    if ($station && $station->slug === 'kbrbaik') {
        return view('kbrbaik-radio', compact('station', 'items'));
    }
    return view('radio', compact('station', 'items'));
})->name('media');


Route::get('/studio/{slug}', function ($slug) {
    $station = request('station');
    $studio = \App\Models\Studio::where('slug', $slug)->where('station_id', $station?->id ?? 1)->where('is_active', true)->with('community')->firstOrFail();
    $studioPosts = \App\Models\Post::where('studio_id', $studio->id)->where('is_published', true)->latest()->get();
    $episodes = $studio->episodes()->where('is_published', true)->latest()->take(10)->get();
    $galleries = \App\Models\GalleryItem::where('studio_id', $studio->id)->where('is_active', true)->latest()->get();
    return view('kbrbaik-studio-show', compact('station', 'studio', 'studioPosts', 'episodes', 'galleries'));
})->name('studio.show');
Route::get('/galeri', function () {
    $station = request('station');
    $items = \App\Models\GalleryItem::where('station_id', $station?->id)->where('is_active', true)->latest()->get();
    $episodes = \App\Models\Episode::where('station_id', $station?->id)->where('is_published', true)->latest()->take(20)->get();
    $studios = \App\Models\Studio::where('station_id', $station?->id)->get();
    $communities = \App\Models\Community::where("station_id", $station?->id ?? 1)->where("is_active", true)->get();
    $invitations = \App\Models\Invitation::where("invited_by", auth()->id())->latest()->take(20)->get();
    if ($station && $station->slug === 'kbrbaik') {
        return view('kbrbaik-galeri', compact('station', 'items', 'episodes'));
    }
    return view('galeri', compact('station', 'items', 'episodes'));
})->name('galeri');

Route::post('/galeri/upload', [App\Http\Controllers\GalleryItemController::class, 'upload'])->middleware('auth')->name('galeri.upload');
Route::post('/galeri/unsplash', [App\Http\Controllers\GalleryItemController::class, 'importUnsplash'])->middleware('auth')->name('galeri.unsplash');
Route::put('/galeri/{item}', [App\Http\Controllers\GalleryItemController::class, 'update'])->middleware('auth')->name('galeri.update');
Route::delete('/galeri/{item}', [App\Http\Controllers\GalleryItemController::class, 'destroy'])->middleware('auth')->name('galeri.destroy');

Route::get('/musik/{item}/play', function (\App\Models\PlaylistItem $item) {
    $station = request('station');
    if ($item->station_id !== $station?->id) abort(404);
    return response()->json($item);
})->name('musik.play');
Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');

Route::get('/', function () {
    $station = request('station');
    $schedules = $station?->schedules()->where('is_active', true)->get();
    $episodes = $station?->episodes()->where('is_published', true)->latest()->take(5)->get();
    $latestPosts = $station?->posts()->where('is_published', true)->latest()->take(4)->get();
    return view('home', compact('station', 'schedules', 'episodes', 'latestPosts'));
})->name('home');

Route::get('/tutorial', function () {
    $station = request('station');
    return view('kbrbaik-tutorial', compact('station'));
})->name('tutorial');


// Kredensi — login anggota studio
Route::get('/kredensi', function () {
    if (auth()->check()) {
        return redirect()->route('kredensi.tulis');
    }
    return view('kredensi-login', ['station' => request('station')]);
})->name('kredensi');

Route::post('/kredensi/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);
    if (auth()->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('kredensi.tulis');
    }
    return back()->with('error', 'Email atau password salah.');
})->name('kredensi.login');

Route::post('/kredensi/logout', function (Illuminate\Http\Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('kredensi');
})->name('kredensi.logout');

Route::get('/kredensi/tulis', function () {
    if (!auth()->check()) {
        return redirect()->route('kredensi');
    }
    $station = null;
    if ($user = auth()->user()) {
        if ($user->studio && $user->studio->community) {
            $station = \App\Models\Station::where("slug", $user->studio->community->slug)->first();
        }
    }
    if (!$station) {
        $station = request("station");
    }
    $categories = \App\Models\Category::where('station_id', $station?->id ?? 1)->where('group', 'kbrbaik')->get();
    $studios = \App\Models\Studio::where('station_id', $station?->id ?? 1)->where('is_active', true)->get();
    $communities = \App\Models\Community::where("station_id", $station?->id ?? 1)->where("is_active", true)->get();
    $invitations = \App\Models\Invitation::where("invited_by", auth()->id())->latest()->take(20)->get();
    $posts = \App\Models\Post::where('author', auth()->user()->name)->orWhere('created_by', auth()->id())->latest()->take(10)->get();
    return view('kredensi-dashboard', compact('station', 'categories', 'studios', 'communities', 'invitations', 'posts'));
})->name('kredensi.tulis');

Route::post('/kredensi/post/store', function (Illuminate\Http\Request $request) {
    if (!auth()->check()) {
        return redirect()->route('kredensi');
    }
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required|string',
        'lead' => 'nullable|string|max:500',
        'category_id' => 'nullable|exists:categories,id',
        'studio_id' => 'nullable|exists:studios,id',
        'image' => 'nullable|image|max:5120',
    ]);
    $station = request('station');
    $post = new \App\Models\Post();
    $post->station_id = $station?->id ?? 1;
    $post->title = $validated['title'];
    $post->slug = \Illuminate\Support\Str::slug($validated['title']) . '-' . substr(md5(microtime()), 0, 6);
    $post->body = $validated['body'];
    $post->lead = $validated['lead'] ?? null;
    $post->category_id = $validated['category_id'] ?? null;
    $post->studio_id = $validated['studio_id'] ?? null;
    $post->author = auth()->user()->name;
    $post->type = 'article';
    $post->body_format = 'markdown';
    if ($request->hasFile('image')) {
        $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
        $filename = md5(microtime()) . '.jpg';
        $img = $manager->decodePath($request->file('image')->getRealPath());
        $img->resizeDown(1920, 1920);
        \Illuminate\Support\Facades\Storage::disk('public')->put(
            'featured/' . $filename,
            $img->encode(new \Intervention\Image\Encoders\JpegEncoder(85))->toString()
        );
        $post->featured_image = 'featured/' . $filename;
    }
    $post->is_published = true;
    $post->published_at = now();
    $post->save();
    return redirect()->route('kredensi.tulis')->with('success', 'Narasi berhasil dipublikasikan!');
})->name('kredensi.post.store');

Route::post('/kredensi/undangan/buat', function (Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'email' => 'required|email|max:255',
        'community_id' => 'required|exists:communities,id',
        'studio_id' => 'nullable|exists:studios,id',
        'role' => 'required|in:anggota,pengelola',
        'message' => 'nullable|string|max:1000',
    ]);

    $existing = App\Models\Invitation::where('email', $validated['email'])
        ->where('community_id', $validated['community_id'])
        ->where('status', 'pending')
        ->first();
    if ($existing) {
        $link = route('kredensi.undangan.terima', $existing->token);
        return back()->with('invitation_link', $link)->with('warning', 'Undangan sudah ada.');
    }

    $token = Illuminate\Support\Str::random(40);
    $invitation = App\Models\Invitation::create([
        'token' => $token,
        'email' => $validated['email'],
        'community_id' => $validated['community_id'],
        'studio_id' => $validated['studio_id'],
        'role' => $validated['role'],
        'invited_by' => auth()->id(),
        'message' => $validated['message'],
        'status' => 'pending',
        'expires_at' => now()->addDays(7),
    ]);

    $link = route('kredensi.undangan.terima', $token);
    return back()->with('invitation_link', $link)->with('success', 'Undangan berhasil dibuat!');
})->name('kredensi.undangan.buat');

Route::get('/kredensi/undangan/{token}', function ($token) {
    $invitation = App\Models\Invitation::where('token', $token)
        ->where('status', 'pending')
        ->where(function ($q) {
            $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
        })->first();

    if (!$invitation) {
        return redirect()->route('kredensi')->with('error', 'Undangan tidak valid.');
    }

    return view('kredensi-undangan', compact('invitation'));
})->name('kredensi.undangan.terima');

Route::post('/kredensi/undangan/{token}/proses', function ($token) {
    $invitation = App\Models\Invitation::where('token', $token)
        ->where('status', 'pending')
        ->where(function ($q) {
            $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
        })->first();

    if (!$invitation) {
        return redirect()->route('kredensi')->with('error', 'Undangan tidak valid.');
    }

    $invitation->update(['status' => 'accepted']);

    App\Models\CommunityMember::create([
        'community_id' => $invitation->community_id,
        'user_id' => auth()->id(),
        'role' => $invitation->role,
    ]);

    if ($invitation->studio_id) {
        App\Models\StudioMember::where('studio_id', $invitation->studio_id)
            ->where('user_id', auth()->id())
            ->delete();
        App\Models\StudioMember::create([
            'studio_id' => $invitation->studio_id,
            'user_id' => auth()->id(),
            'role' => $invitation->role,
        ]);
    }

    return redirect()->route('kredensi')->with('success', 'Selamat! Anda telah bergabung.');
})->name('kredensi.undangan.proses');











// ═══════════════════════════════════════════════════

// ═══════════════════════════════════════════════════
// STUDIO MANAGER — studio.kbrbaik.live
// Manajemen: audio, playlist, jadwal, relay, live
// ═══════════════════════════════════════════════════
Route::middleware(['auth'])->prefix('manage')->name('studio.')->group(function () {
     $ctrl = \App\Http\Controllers\StudioController::class;

    // Dashboard
    Route::get('/', [$ctrl, 'dashboard'])->name('dashboard');

    // Audio Library
    Route::get('/tracks', [$ctrl, 'tracks'])->name('tracks');
    Route::get('/tracks/json', [$ctrl, 'tracksJson'])->name('tracks.json');
    Route::post('/tracks/upload', [$ctrl, 'tracksUpload'])->name('tracks.upload');
    Route::post('/tracks/bulk-upload', [$ctrl, 'tracksBulkUpload'])->name('tracks.bulk-upload');
    Route::put('/tracks/{track}', [$ctrl, 'tracksUpdate'])->name('tracks.update');
    Route::delete('/tracks/{track}', [$ctrl, 'tracksDelete'])->name('tracks.delete');

    // Playlists
    Route::get('/playlists', [$ctrl, 'playlists'])->name('playlists');
    Route::get('/playlists/{playlist}', [$ctrl, 'playlistShow'])->name('playlist.show');
    Route::get('/playlists/{playlist}/items', [$ctrl, 'playlistItems'])->name('playlist.items');
    Route::post('/playlists/{playlist}/items', [$ctrl, 'playlistAddItem'])->name('playlist.items.add');
    Route::delete('/playlist-items/{item}', [$ctrl, 'playlistRemoveItem'])->name('playlist.items.remove');
    Route::post('/playlists/{playlist}/reorder', [$ctrl, 'playlistReorder'])->name('playlist.reorder');

    // Schedules
    Route::get('/schedules', [$ctrl, 'schedules'])->name('schedules');
    Route::get('/schedules/json', [$ctrl, 'schedulesJson'])->name('schedules.json');
    Route::post('/schedules', [$ctrl, 'schedulesStore'])->name('schedules.store');
    Route::put('/schedules/{schedule}', [$ctrl, 'schedulesUpdate'])->name('schedules.update');
    Route::delete('/schedules/{schedule}', [$ctrl, 'schedulesDelete'])->name('schedules.delete');

    // Relay Network
    Route::get('/relay', [$ctrl, 'relayConfig'])->name('relay');
    Route::post('/relay/toggle', [$ctrl, 'relayToggle'])->name('relay.toggle');
    Route::get('/relay/logs', [$ctrl, 'relayLogs'])->name('relay.logs');

    // Live Stream
    Route::get('/live/status', [$ctrl, 'liveStatus'])->name('live.status');
    Route::post('/live/start', [$ctrl, 'liveStart'])->name('live.start');
    Route::post('/live/end', [$ctrl, 'liveEnd'])->name('live.end');

    // Now Playing
    Route::get('/now-playing', [$ctrl, 'nowPlaying'])->name('nowplaying');
    Route::get('/rundown', [$ctrl, 'rundown'])->name('rundown');

    // API
    Route::get('/stations', [$ctrl, 'stations'])->name('stations');
    Route::get('/genres', [$ctrl, 'genres'])->name('genres');
    Route::post('/switch-station', [$ctrl, 'switchStation'])->name('switch-station');
});

// Login khusus Studio
Route::get('/manage/login', function () {
    return view('studio.login');
})->name('studio.login');

Route::post('/manage/login', function (Illuminate\Http\Request $req) {
    if (!auth()->attempt($req->only('email', 'password'), $req->boolean('remember'))) {
        return back()->withErrors(['email' => 'Email atau password salah.']);
    }
    $req->session()->regenerate();
    return redirect()->intended('/manage');
})->name('studio.login.post');

// Logout
Route::post('/logout', function (Illuminate\Http\Request $req) {
    auth()->logout();
    $req->session()->regenerate();
    return redirect()->route('home');
})->name('logout');
