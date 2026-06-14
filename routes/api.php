<?php

use App\Models\Category;
use App\Models\Event;
use App\Models\Post;
use App\Models\Episode;
use App\Models\Station;
use Illuminate\Support\Facades\Route;

Route::post('/posts', function () {
    $station = Station::where('domain', request()->getHost())->where('is_active', true)->first();
    if (!$station) {
        return response()->json(['error' => 'Station not found'], 404);
    }

    $data = request()->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'excerpt' => 'nullable|string',
        'categoryId' => 'nullable',
        'author' => 'nullable|string|max:255',
        'published' => 'boolean',
    ]);

    $slug = str($data['title'])->slug()->limit(200)->toString();

    $post = Post::create([
        'station_id' => $station->id,
        'category_id' => $data['categoryId'] ?? null,
        'title' => $data['title'],
        'slug' => $slug,
        'body' => $data['content'],
        'excerpt' => $data['excerpt'] ?? substr($data['content'], 0, 200),
        'author' => $data['author'] ?? null,
        'is_published' => $data['published'] ?? true,
        'published_at' => now(),
    ]);

    return response()->json($post, 201);
});

Route::get('/posts/{category?}', function ($category = null) {
    $station = \App\Models\Station::where('domain', request()->getHost())->where('is_active', true)->first();
    if (!$station) {
        return response()->json(['error' => 'Station not found'], 404);
    }
    $query = \App\Models\Post::where('station_id', $stationId)->where('is_published', true);
    if ($category && $category !== 'semua') {
        $catModel = \App\Models\Category::where('slug', $category)->where('station_id', $station->id)->first();
        if ($catModel) {
            $query->where('category_id', $catModel->id);
        } else {
            return response()->json(['data' => []]);
        }
    }
    $posts = $query->latest()->take(12)->get()->map(function ($p) {
        return [
            'id' => $p->id,
            'title' => $p->title,
            'slug' => $p->slug,
            'excerpt' => $p->excerpt,
            'body' => substr(strip_tags($p->body), 0, 200),
            'category' => $p->category?->name,
            'category_slug' => $p->category?->slug,
            'featured_image' => $p->featured_image ? asset('storage/' . $p->featured_image) : null,
            'published_at' => ($p->published_at ?? $p->created_at)->format('d M Y'),
            'source_url' => $p->source_url,
        ];
    });
    return response()->json(['data' => $posts]);
})->name('api.posts');

Route::get('/categories/bidang/{parent?}', function ($parent = null) {
    $station = Station::where('domain', request()->getHost())->where('is_active', true)->first();
    if (!$station) return response()->json([]);
    if ($parent && $parent !== 'semua') {
        $parentCat = Category::where('slug', $parent)->where('station_id', $station->id)->whereNull('parent_id')->first();
        if (!$parentCat) return response()->json([]);
        return response()->json(Category::where('parent_id', $parentCat->id)->get(['id', 'name', 'slug']));
    }
    return response()->json(Category::where('station_id', $station->id)->where('group', 'bidang')->whereNull('parent_id')->get(['id', 'name', 'slug']));
})->name('api.categories.bidang');

Route::get('/posts/group/{group}/{parent?}/{child?}', function ($group, $parent = null, $child = null) {
    $station = Station::where('domain', request()->getHost())->where('is_active', true)->first();
    $stationId = $station?->id ?? 1;

    $query = Post::where('station_id', $stationId)->where('is_published', true);

    if ($studioSlug = request("studio")) {
        $studio = App\Models\Studio::where("slug", $studioSlug)->where("station_id", $stationId)->first();
        if ($studio) {
            $query->where("studio_id", $studio->id);
        }
    }
    if ($parent && $parent !== 'semua') {
        $parentCat = Category::where('slug', $parent)->where('station_id', $stationId)->whereNull('parent_id')->first();
        if ($parentCat) {
            if ($child && $child !== 'semua') {
                $childCat = Category::where('slug', $child)->where('parent_id', $parentCat->id)->first();
                if ($childCat) {
                    $query->where('category_id', $childCat->id);
                } else {
                    return response()->json(['data' => []]);
                }
            } else {
                $childIds = Category::where('parent_id', $parentCat->id)->pluck('id');
                if ($childIds->isNotEmpty()) {
                    $query->whereIn('category_id', $childIds);
                } else {
                    $query->where('category_id', $parentCat->id);
                }
            }
        } else {
            $directCat = Category::where('slug', $parent)->where('station_id', $stationId)->first();
            if ($directCat) {
                $query->where('category_id', $directCat->id);
            } else {
                return response()->json(['data' => []]);
            }
        }
    } else {
        $childIds = Category::where('station_id', $stationId)->where('group', $group)->pluck('id');
        $query->whereIn('category_id', $childIds);
    }

    $perPage = min((int) request('per_page', 12), 50);
    $posts = $query->latest()->paginate($perPage)->through(function ($p) {
        return [
            'id' => $p->id, 'title' => $p->title, 'slug' => $p->slug,
            'body' => substr(strip_tags($p->body), 0, 200),
            'category' => $p->category?->name, 'category_slug' => $p->category?->slug,
            'featured_image' => $p->featured_image ? asset('storage/' . $p->featured_image) : null,
            'published_at' => ($p->published_at ?? $p->created_at)->format('d M Y'),
            'source_url' => $p->source_url,
        ];
    });
    return response()->json($posts);
})->name('api.posts.group');

Route::get('/kbrbaik/categories', function () {
    $station = Station::where('domain', request()->getHost())->where('is_active', true)->first();
    $stationId = $station?->id ?? 1;
    return response()->json(Category::where('station_id', $stationId)->where('group', 'kbrbaik')->get(['id', 'name', 'slug']));
})->name('api.kbrbaik.categories');

Route::get('/agenda', function () {
    $station = Station::where('domain', request()->getHost())->where('is_active', true)->first();
    if (!$station) return response()->json(['data' => []]);
    $events = Event::where('station_id', $station->id)->where('is_published', true)->orderBy('event_date', 'asc')->get()->map(function ($e) {
        return [
            'id' => $e->id, 'title' => $e->title, 'slug' => $e->slug,
            'type' => ucfirst($e->type), 'event_date' => $e->event_date->format('Y-m-d'),
            'location' => $e->location, 'organizer' => $e->organizer,
            'featured_image' => $e->featured_image ? asset('storage/' . $e->featured_image) : null,
            'gallery_count' => $e->galleryItems->count(),
        ];
    });
    return response()->json(['data' => $events]);
})->name('api.agenda');

Route::get('/agenda/type/{type}', function ($type) {
    $station = Station::where('domain', request()->getHost())->where('is_active', true)->first();
    if (!$station) return response()->json(['data' => []]);
    $events = Event::where('station_id', $station->id)->where('is_published', true)->where('type', $type)->orderBy('event_date', 'asc')->get()->map(function ($e) {
        return [
            'id' => $e->id, 'title' => $e->title, 'slug' => $e->slug,
            'type' => ucfirst($e->type), 'event_date' => $e->event_date->format('Y-m-d'),
            'location' => $e->location, 'organizer' => $e->organizer,
            'featured_image' => $e->featured_image ? asset('storage/' . $e->featured_image) : null,
            'gallery_count' => $e->galleryItems->count(),
        ];
    });
    return response()->json(['data' => $events]);
})->name('api.agenda.type');

Route::get('/agenda/source/{source}', function ($source) {
    $station = Station::where('domain', request()->getHost())->where('is_active', true)->first();
    if (!$station) return response()->json(['data' => []]);

    $sources = ['komunitas', 'studio', 'blog', 'pelatihan', 'live', 'siaran_langsung'];

    $all = [];

    if (in_array($source, ['semua', 'komunitas'])) {
        $events = Event::where('station_id', $station->id)->where('is_published', true)
            ->where(function ($q) {
                $q->where('organizer', 'like', '%Komunitas%')
                  ->orWhere('organizer', 'like', '%komunitas%');
            })
            ->orderBy('event_date', 'asc')->get()->map(function ($e) {
                return [
                    'id' => $e->id, 'title' => $e->title, 'slug' => $e->slug,
                    'type' => 'Komunitas', 'event_date' => $e->event_date->format('Y-m-d'),
                    'location' => $e->location, 'featured_image' => $e->featured_image ? asset('storage/'.$e->featured_image) : null,
                    'url' => '/agenda/'.$e->slug,
                ];
            });
        $all = array_merge($all, $events->toArray());
    }

    if (in_array($source, ['semua', 'studio'])) {
        $episodes = Episode::whereHas('studio', function ($q) use ($station) {
                $q->where('station_id', $station->id)->where('is_active', true);
            })->where('is_published', true)->orderBy('published_at', 'desc')->get()->map(function ($e) {
                return [
                    'id' => $e->id, 'title' => $e->title, 'slug' => $e->slug,
                    'type' => 'Studio', 'event_date' => $e->published_at ? $e->published_at->format('Y-m-d') : now()->format('Y-m-d'),
                    'location' => $e->studio?->name ?? 'Studio', 'featured_image' => $e->thumbnail ? asset('storage/'.$e->thumbnail) : null,
                    'url' => '/komunitas/'.$e->studio?->community?->slug.'/studio/'.$e->studio?->slug,
                ];
            });
        $all = array_merge($all, $episodes->toArray());
    }

    if (in_array($source, ['semua', 'blog'])) {
        $posts = Post::where('station_id', $stationId)->where('is_published', true)
            ->orderBy('published_at', 'desc')->get()->map(function ($p) {
                return [
                    'id' => $p->id, 'title' => $p->title, 'slug' => $p->slug,
                    'type' => 'Blog', 'event_date' => $p->published_at ? $p->published_at->format('Y-m-d') : $p->created_at->format('Y-m-d'),
                    'location' => null, 'featured_image' => $p->featured_image ? asset('storage/'.$p->featured_image) : null,
                    'url' => '/'.$p->slug,
                ];
            });
        $all = array_merge($all, $posts->toArray());
    }

    if (in_array($source, ['semua', 'pelatihan'])) {
        $pelatihan = Event::where('station_id', $station->id)->where('is_published', true)
            ->where('type', 'pelatihan')->orderBy('event_date', 'asc')->get()->map(function ($e) {
                return [
                    'id' => $e->id, 'title' => $e->title, 'slug' => $e->slug,
                    'type' => 'Pelatihan', 'event_date' => $e->event_date->format('Y-m-d'),
                    'location' => $e->location, 'featured_image' => $e->featured_image ? asset('storage/'.$e->featured_image) : null,
                    'url' => '/agenda/'.$e->slug,
                ];
            });
        $all = array_merge($all, $pelatihan->toArray());
    }

    if (in_array($source, ['semua', 'live', 'siaran_langsung'])) {
        $live = Event::where('station_id', $station->id)->where('is_published', true)
            ->where(function ($q) {
                $q->where('type', 'live')->orWhere('type', 'siaran_langsung');
            })->orderBy('event_date', 'asc')->get()->map(function ($e) {
                return [
                    'id' => $e->id, 'title' => $e->title, 'slug' => $e->slug,
                    'type' => 'Siaran Live', 'event_date' => $e->event_date->format('Y-m-d'),
                    'location' => $e->location, 'featured_image' => $e->featured_image ? asset('storage/'.$e->featured_image) : null,
                    'url' => '/agenda/'.$e->slug,
                ];
            });
        $all = array_merge($all, $live->toArray());
    }

    usort($all, function ($a, $b) {
        return strcmp($b['event_date'], $a['event_date']);
    });

    return response()->json(['data' => array_values($all)]);
})->name('api.agenda.source');

Route::get('/wiki/search', function () {
    $query = request('q');
    if (!$query || strlen($query) < 2) {
        return response()->json(['results' => []]);
    }

    $wikiDir = '/home/ubuntu/kbrbaik-wiki/wiki';
    $results = [];
    $keywords = array_map('trim', explode(' ', strtolower($query)));

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($wikiDir, RecursiveDirectoryIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        if ($file->getExtension() !== 'md') continue;
        $content = file_get_contents($file->getPathname());
        $lower = strtolower($content);

        $match = true;
        foreach ($keywords as $kw) {
            if ($kw && !str_contains($lower, $kw)) {
                $match = false;
                break;
            }
        }

        if (!$match) continue;

        $lines = explode("
", $content);
        $title = '';
        $excerpt = '';
        $answerLines = [];

        foreach ($lines as $i => $line) {
            if (preg_match('/^#\s+(.+)/', $line, $m)) {
                if (!$title) $title = $m[1];
            }
            // Collect 3 lines of context around the keyword match
            if (!$excerpt && preg_match('/' . preg_quote($query, '/') . '/i', $line)) {
                $start = max(0, $i - 1);
                $excerpt = implode(' ', array_slice($lines, $start, 5));
                $excerpt = strip_tags($excerpt);
                $excerpt = mb_substr($excerpt, 0, 300);
            }
        }

        if (!$title) $title = $file->getBasename('.md');

        $relativePath = str_replace($wikiDir . '/', '', $file->getPathname());
        $url = 'https://wiki.kbrbaik.live/' . pathinfo($relativePath, PATHINFO_DIRNAME) . '/' . $file->getBasename('.md');

        $results[] = [
            'title' => $title,
            'excerpt' => $excerpt ?: strip_tags(mb_substr($content, 0, 200)),
            'url' => $url,
            'path' => $relativePath,
        ];
    }

    // Sort by relevance: title match first, then excerpt length
    usort($results, function ($a, $b) use ($keywords, $query) {
        $aTitle = str_contains(strtolower($a['title']), $query) ? 0 : 1;
        $bTitle = str_contains(strtolower($b['title']), $query) ? 0 : 1;
        if ($aTitle !== $bTitle) return $aTitle - $bTitle;
        return strlen($a['excerpt']) <=> strlen($b['excerpt']);
    });

    return response()->json(['results' => array_slice($results, 0, 10)]);
})->name('api.wiki.search');

Route::get('/layanan/aktivitas', function () {
    $layananDir = '/home/ubuntu/kbrbaik-wiki/wiki/layanan';
    if (!is_dir($layananDir)) {
        return response()->json(['data' => []]);
    }

    $colors = ['sky', 'indigo', 'amber', 'purple'];
    $icons = [
        'M9.53 16.122a3 3 0 0 0-5.78 1.128 2.25 2.25 0 0 0 2.4 2.245 4.5 4.5 0 0 0 8.4-2.245c0-.399-.078-.78-.22-1.128m0 0a15.998 15.998 0 0 0 3.388-1.62m-5.043-.025a15.994 15.994 0 0 1 1.622-3.395m3.42 3.42a15.995 15.995 0 0 0 4.764-4.648l3.876-5.814a1.151 1.151 0 0 0-1.597-1.597L14.146 6.32a15.996 15.996 0 0 0-4.649 4.763m3.42 3.42a6.776 6.776 0 0 0-3.42-3.42',
        'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z',
        'M12 18.75a6 6 0 0 0 6-6v-1.5m-6 7.5a6 6 0 0 1-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 0 1-3-3V4.5a3 3 0 1 1 6 0v8.25a3 3 0 0 1-3 3Z',
        'M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z',
    ];

    $result = [];
    $idx = 0;
    $dirs = scandir($layananDir);
    sort($dirs);

    foreach ($dirs as $dirname) {
        if ($dirname === '.' || $dirname === '..') continue;
        $dirPath = $layananDir . '/' . $dirname;
        if (!is_dir($dirPath)) continue;

        $readme = $dirPath . '/README.md';
        if (!file_exists($readme)) continue;

        $content = file_get_contents($readme);
        $content = file_get_contents($readme);
        $lines = explode("\n", $content);

        $title = '';
        $description = '';
        $faqs = [];
        $currentQuestion = '';
        $currentAnswer = '';

        foreach ($lines as $line) {
            if (preg_match('/^#\s+(.+)/', $line, $m)) {
                $title = trim($m[1]);
                continue;
            }
            if (preg_match('/^>\s*(.+)/', $line, $m)) {
                $description = trim($m[1]);
                continue;
            }
            if (preg_match('/^\*\*(.+?)\*\*/', $line, $m)) {
                if ($currentQuestion) {
                    $faqs[] = ['q' => $currentQuestion, 'a' => trim($currentAnswer)];
                }
                $currentQuestion = trim($m[1]);
                $currentAnswer = '';
                continue;
            }
            if ($currentQuestion && trim($line) !== '') {
                $currentAnswer .= ' ' . trim($line);
            }
        }
        if ($currentQuestion) {
            $faqs[] = ['q' => $currentQuestion, 'a' => trim($currentAnswer)];
        }

        $badge = $dirname;
        if (preg_match('/aktivitas-\d+/', $badge, $m)) {
            $badge = ucfirst(str_replace('-', ' ', $m[0]));
        }

        $result[] = [
            'title' => $title,
            'description' => $description,
            'badge' => $badge,
            'color' => $colors[$idx % 4],
            'icon' => $icons[$idx % 4],
            'faqs' => $faqs,
        ];
        $idx++;
    }

    return response()->json(['data' => $result]);
})->name('api.layanan.aktivitas');

// Autopost: submit konten dari publik / WhatsApp
Route::post('/autopost', function (Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required|string',
        'author' => 'nullable|string|max:100',
        'category_id' => 'nullable|exists:categories,id',
        'station_id' => 'nullable|exists:stations,id',
        'image' => 'nullable|image|max:5120',
        'source' => 'nullable|string|max:50',
    ]);

    $station->id = $validated['station_id'] ?? station()?->id ?? 1;

    $post = new \App\Models\Post();
    $post->station_id = $station->id;
    $post->title = $validated['title'];
    $post->slug = \Illuminate\Support\Str::slug($validated['title']) . '-' . substr(md5(microtime()), 0, 6);
    $post->body = $validated['body'];
    $post->author = $validated['author'] ?? 'Kontributor';
    $post->category_id = $validated['category_id'] ?? null;
    $post->type = 'article';
    $post->body_format = 'markdown';
    $post->is_published = true;
    $post->published_at = now();
    $post->source_url = $validated['source'] ?? null;

    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('public');
        $post->featured_image = basename($path);
    }

    $post->save();

    return response()->json([
        'success' => true,
        'message' => 'Konten berhasil dipublikasikan',
        'data' => [
            'id' => $post->id,
            'title' => $post->title,
            'url' => url('/posts/' . $post->slug),
            'slug' => $post->slug,
        ],
    ]);
})->name('api.autopost');

Route::post('/studio/submit', function (Illuminate\Http\Request $request) {
    $type = $request->input('type');
    $studioId = $request->input('studio_id');
    $author = $request->input('author', 'Kontributor Studio');

    $studio = \App\Models\Studio::find($studioId);
    if (!$studio) {
        return response()->json(['success' => false, 'message' => 'Studio tidak ditemukan.'], 404);
    }

    switch ($type) {
        case 'narasi':
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'body' => 'required|string',
            ]);
            $post = new \App\Models\Post();
            $post->station_id = $studio->station_id;
            $post->studio_id = $studio->id;
            $post->title = $validated['title'];
            $post->slug = \Illuminate\Support\Str::slug($validated['title']) . '-' . substr(md5(microtime()), 0, 6);
            $post->body = $validated['body'];
            $post->author = $author;
            $post->type = 'article';
            $post->body_format = 'markdown';
            $post->is_published = false;
            $post->save();
            return response()->json(['success' => true, 'message' => 'Narasi berhasil dikirim.', 'id' => $post->id]);

        case 'foto':
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
                'image' => 'required|image|max:10240',
            ]);
            // Process image with Intervention
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $file = $request->file('image');
            $filename = md5(microtime()) . '.jpg';

            // Main image — resize to max 1920px
            $img = $manager->decodePath($file->getRealPath());
            $img->resizeDown(1920, 1920);
            \Illuminate\Support\Facades\Storage::disk('public')->put(
                'gallery/' . $filename,
                $img->encode(new \Intervention\Image\Encoders\JpegEncoder(85))->toString()
            );

            // Thumbnail — 400x400 with letterboxing
            $thumb = $manager->decodePath($file->getRealPath());
            $thumb->cover(400, 400);
            \Illuminate\Support\Facades\Storage::disk('public')->put(
                'gallery/thumbs/' . $filename,
                $thumb->encode(new \Intervention\Image\Encoders\JpegEncoder(80))->toString()
            );

            $item = new \App\Models\GalleryItem();
            $item->station_id = $studio->station_id;
            $item->studio_id = $studio->id;
            $item->title = $validated['title'];
            $item->description = $validated['description'] ?? null;
            $item->image_path = 'gallery/' . $filename;
            $item->thumbnail_path = 'gallery/thumbs/' . $filename;
            $item->is_active = true;
            $item->save();
            return response()->json(['success' => true, 'message' => 'Foto berhasil diupload.', 'id' => $item->id]);

        case 'podcast':
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'audio' => 'nullable|file|max:51200',
                'url' => 'nullable|url|max:500',
            ]);
            if ($request->hasFile('audio')) {
                $path = $request->file('audio')->store('public/episodes');
                $audioPath = str_replace('public/', '', $path);
            } else {
                $audioPath = $validated['url'] ?? null;
            }
            $episode = new \App\Models\Episode();
            $episode->studio_id = $studio->id;
            $episode->station_id = $studio->station_id;
            $episode->title = $validated['title'];
            $episode->audio_file = $audioPath;
            $episode->is_published = true;
            $episode->save();
            return response()->json(['success' => true, 'message' => 'Podcast berhasil ditambahkan.', 'id' => $episode->id]);

        case 'youtube':
            $validated = $request->validate([
                'url' => 'required|url|max:500',
            ]);
            $studio->youtube_url = $validated['url'];
            $studio->save();
            return response()->json(['success' => true, 'message' => 'URL YouTube diperbarui.']);

        case 'live':
            $validated = $request->validate([
                'url' => 'required|url|max:500',
            ]);
            $studio->stream_url = $validated['url'];
            $studio->save();
            return response()->json(['success' => true, 'message' => 'URL Live Streaming diperbarui.']);

        default:
            return response()->json(['success' => false, 'message' => 'Tipe tidak dikenal.'], 400);
    }
})->name('api.studio.submit');

Route::post('/studio/import-rss', function (Illuminate\Http\Request $request) {
    $studioId = $request->input('studio_id');
    $rssUrl = $request->input('rss_url');

    $studio = \App\Models\Studio::find($studioId);
    if (!$studio) {
        return response()->json(['success' => false, 'message' => 'Studio tidak ditemukan.'], 404);
    }
    if (!$rssUrl || !filter_var($rssUrl, FILTER_VALIDATE_URL)) {
        return response()->json(['success' => false, 'message' => 'URL RSS tidak valid.'], 400);
    }

    try {
        $xml = simplexml_load_file($rssUrl);
        if (!$xml) {
            return response()->json(['success' => false, 'message' => 'Gagal membaca RSS.'], 400);
        }
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Gagal mengunduh RSS: ' . $e->getMessage()], 400);
    }

    $imported = 0;
    $namespace = $xml->getNamespaces(true);
    $itunes = $namespace['itunes'] ?? 'http://www.itunes.com/dtds/podcast-1.0.dtd';

    foreach ($xml->channel->item as $item) {
        $title = (string) $item->title;
        if (!$title) continue;

        $description = (string) $item->description;
        $audioUrl = '';
        $duration = 0;
        $pubDate = null;

        // Get audio enclosure
        if ($item->enclosure) {
            $audioUrl = (string) $item->enclosure['url'];
        }

        // Get duration from iTunes
        $dur = $item->children($itunes)->duration ?? '';
        $dur = (string) $dur;
        if ($dur) {
            $parts = explode(':', $dur);
            if (count($parts) === 3) {
                $duration = (int) $parts[0] * 3600 + (int) $parts[1] * 60 + (int) $parts[2];
            } elseif (count($parts) === 2) {
                $duration = (int) $parts[0] * 60 + (int) $parts[1];
            } else {
                $duration = (int) $dur;
            }
        }

        if ($item->pubDate) {
            try {
                $pubDate = \Carbon\Carbon::parse((string) $item->pubDate);
            } catch (\Exception $e) {
                $pubDate = null;
            }
        }

        $existing = \App\Models\Episode::where('studio_id', $studio->id)
            ->where('title', $title)->first();
        if ($existing) continue;

        $episode = new \App\Models\Episode();
        $episode->station_id = $studio->station_id;
        $episode->studio_id = $studio->id;
        $episode->title = $title;
        $episode->description = $description;
        $episode->audio_file = $audioUrl;
        $episode->duration = $duration;
        $episode->is_published = true;
        $episode->published_at = $pubDate ?? now();
        $episode->save();
        $imported++;
    }

    return response()->json([
        'success' => true,
        'message' => "Berhasil mengimpor {$imported} episode.",
        'imported' => $imported,
    ]);
})->name('api.studio.import-rss');

Route::get('/galeri/albums', function () {
    $station = \App\Models\Station::where('domain', request()->getHost())->where('is_active', true)->first();
    $stationId = $station?->id ?? 1;
    $albums = \App\Models\GalleryItem::where('station_id', $stationId)
        ->where('is_active', true)
        ->whereNotNull('album')
        ->where('album', '!=', '')
        ->select('album', \Illuminate\Support\Facades\DB::raw('COUNT(*) as count'))
        ->groupBy('album')
        ->orderBy('album')
        ->get();
    return response()->json($albums);
})->name('api.galeri.albums');


Route::get("/studios", function () {
    $station = App\Models\Station::where("domain", request()->getHost())->where("is_active", true)->first();
    if (!$station) return response()->json([]);
    return response()->json($station->studios()->where("is_active", true)->get(["id", "slug", "name"]));
})->name("api.studios");
