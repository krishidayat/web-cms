<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;

class GalleryItemController extends Controller
{
    protected ImageManager $image;

    public function __construct()
    {
        $this->image = new ImageManager(new Driver());
    }

    public function upload(Request $request)
    {
        $station = Station::where('domain', $request->getHost())->where('is_active', true)->first();
        if (!$station) {
            return $request->ajax() || $request->wantsJson()
                ? response()->json(['error' => 'Station not found'], 404)
                : back()->with('error', 'Station not found');
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'album' => 'nullable|string|max:100',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:102400',
        ]);

        $file = $request->file('image');
        $filename = 'gallery-' . Str::random(20) . '.' . $file->extension();
        $tempPath = $file->getRealPath();

        return $this->processAndSave($station->id, auth()->id(), $data['title'], $data['description'] ?? null, $data['album'] ?? null, $tempPath, $filename, $request);
    }

    public function importUnsplash(Request $request)
    {
        $station = Station::where('domain', $request->getHost())->where('is_active', true)->first();
        if (!$station) {
            return $request->ajax() || $request->wantsJson()
                ? response()->json(['error' => 'Station not found'], 404)
                : back()->with('error', 'Station not found');
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'album' => 'nullable|string|max:100',
            'unsplash_url' => 'required|url',
        ]);

        $imageUrl = $this->resolveUnsplashImageUrl($data['unsplash_url']);
        if (!$imageUrl) {
            return $request->ajax() || $request->wantsJson()
                ? response()->json(['error' => 'Gagal memproses URL Unsplash.'], 400)
                : back()->with('error', 'Gagal memproses URL Unsplash. Gunakan link foto Unsplash yang valid.');
        }

        $response = Http::timeout(30)->get($imageUrl);
        if (!$response->successful()) {
            return $request->ajax() || $request->wantsJson()
                ? response()->json(['error' => 'Gagal mengunduh gambar dari Unsplash.'], 502)
                : back()->with('error', 'Gagal mengunduh gambar dari Unsplash.');
        }

        $filename = 'unsplash-' . Str::random(16) . '.jpg';
        $tempPath = sys_get_temp_dir() . '/' . $filename;
        file_put_contents($tempPath, $response->body());

        $result = $this->processAndSave($station->id, auth()->id(), $data['title'], $data['description'] ?? null, $data['album'] ?? null, $tempPath, $filename, $request);

        @unlink($tempPath);
        return $result;
    }

    protected function resolveUnsplashImageUrl(string $url): ?string
    {
        if (preg_match("/images\.unsplash\.com\/photo-([a-zA-Z0-9_-]+)/", $url, $m)) {
            $base = rtrim(explode('?', $url)[0], '/');
            return $base . '?w=1920&q=80';
        }

        if (str_contains($url, 'unsplash.com/')) {
            $path = parse_url($url, PHP_URL_PATH);
            $last = basename($path);
            $id = str_contains($last, '-') ? substr(strrchr($last, '-'), 1) : $last;
            if ($id && preg_match("/^[a-zA-Z0-9_-]+$/", $id)) {
                return "https://images.unsplash.com/photo-{$id}?w=1920&q=80";
            }
        }

        $ext = strtolower(pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            return $url;
        }

        return null;
    }

    protected function processAndSave(int $stationId, ?int $userId, string $title, ?string $description, ?string $album, string $tempPath, string $filename, ?Request $request = null): mixed
    {
        try {
            $img = $this->image->decodePath($tempPath);

            $img->scaleDown(width: 1920);
            $mainPath = 'gallery/' . $filename;
            Storage::disk('public')->put($mainPath, $img->encode(new JpegEncoder(85))->toString());

            $thumb = $this->image->decodePath($tempPath);
            $thumb->cover(400, 400);
            $thumbPath = 'gallery/thumbs/' . $filename;
            Storage::disk('public')->put($thumbPath, $thumb->encode(new JpegEncoder(80))->toString());

            $item = GalleryItem::create([
                'station_id' => $stationId,
                'uploaded_by' => $userId,
                'title' => $title,
                'description' => $description,
                'album' => $album,
                'image_path' => $mainPath,
                'thumbnail_path' => $thumbPath,
                'is_active' => true,
            ]);

            $isAjax = $request && ($request->ajax() || $request->wantsJson());

            if ($isAjax) {
                return response()->json([
                    'success' => 'Foto berhasil ditambahkan!',
                    'item' => $this->itemJson($item),
                ]);
            }

            return redirect()->route('galeri')->with('success', 'Foto berhasil ditambahkan!');
        } catch (\Exception $e) {
            $isAjax = $request && ($request->ajax() || $request->wantsJson());
            if ($isAjax) {
                return response()->json(['error' => 'Gagal memproses gambar: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Gagal memproses gambar: ' . $e->getMessage());
        }
    }

    public function update(Request $request, GalleryItem $item)
    {
        $station = Station::where('domain', $request->getHost())->where('is_active', true)->first();
        if (!$station || $item->station_id !== $station->id) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'album' => 'nullable|string|max:100',
        ]);

        $item->update($data);

        return response()->json([
            'success' => 'Foto berhasil diperbarui!',
            'item' => $this->itemJson($item),
        ]);
    }

    public function destroy(Request $request, GalleryItem $item)
    {
        $station = Station::where('domain', $request->getHost())->where('is_active', true)->first();
        if (!$station || $item->station_id !== $station->id) {
            return response()->json(['error' => 'Not found'], 404);
        }

        Storage::disk('public')->delete($item->image_path);
        Storage::disk('public')->delete($item->thumbnail_path);
        $item->delete();

        return response()->json(['success' => 'Foto berhasil dihapus!']);
    }

    protected function itemJson(GalleryItem $item): array
    {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'description' => $item->description,
            'image_url' => asset('storage/' . $item->image_path),
            'thumbnail_url' => asset('storage/' . ($item->thumbnail_path ?? $item->image_path)),
        ];
    }
}
