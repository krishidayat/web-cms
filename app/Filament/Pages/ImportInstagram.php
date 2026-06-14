<?php

namespace App\Filament\Pages;

use App\Models\Category;
use App\Models\Post;
use App\Services\InstagramService;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportInstagram extends Page
{
    protected string $view = 'filament.pages.import-instagram';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCamera;

    public static function canAccess(): bool
    {
        return auth()->user()?->role !== 'user';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Content';
    }

    public string $url = '';
    public ?array $preview = null;
    public bool $imported = false;

    public function getTitle(): string
    {
        return 'Import Instagram';
    }

    public function fetchPost(): void
    {
        $this->validate([
            'url' => 'required|url',
        ]);

        $service = app(InstagramService::class);

        $shortcode = $service->extractShortcode($this->url);
        if (!$shortcode) {
            Notification::make()
                ->danger()
                ->title('URL tidak valid')
                ->body('Gunakan URL postingan Instagram seperti https://www.instagram.com/p/XXXXX/')
                ->send();
            return;
        }

        $this->imported = false;
        $this->preview = null;

        $data = $service->fetchPost($this->url);

        if (!$data) {
            Notification::make()
                ->danger()
                ->title('Gagal mengambil data')
                ->body('Gunakan URL postingan individu (instagram.com/p/...), bukan URL profil. Pastikan postingan bersifat publik.')
                ->send();
            return;
        }

        if ($data['thumbnail_url']) {
            try {
                $resp = Http::timeout(10)->get($data['thumbnail_url']);
                if ($resp->successful()) {
                    $filename = 'temp-instagram-' . $shortcode . '.jpg';
                    $tempPath = 'instagram/' . $filename;
                    Storage::disk('public')->put($tempPath, $resp->body());
                    $data['thumbnail_url'] = Storage::disk('public')->url($tempPath);
                }
            } catch (\Exception $e) {
                // use original URL
            }
        }

        $this->preview = $data;
    }

    public function import(): void
    {
        if (!$this->preview) return;

        $shortcode = app(InstagramService::class)->extractShortcode($this->url);
        $station = station();

        $category = Category::firstOrCreate([
            'station_id' => $station?->id,
            'slug' => 'instagram',
        ], [
            'name' => 'Instagram',
            'group' => 'media',
            'description' => 'Konten dari Instagram',
        ]);

        $title = $this->preview['title'] ?: 'Instagram Post';
        if (strlen($title) > 200) {
            $title = substr($title, 0, 200);
        }

        $slug = Str::slug($title) . '-' . $shortcode;
        $slug = substr($slug, 0, 200);

        $thumbnailUrl = $this->preview['thumbnail_url'] ?? '';
        $localPath = '';

        if ($thumbnailUrl and str_starts_with($thumbnailUrl, '/storage/')) {
            $localPath = str_replace('/storage/', '', $thumbnailUrl);
        } elseif ($thumbnailUrl) {
            if (!str_starts_with($thumbnailUrl, 'http')) {
                $thumbnailUrl = 'https:' . $thumbnailUrl;
            }
            try {
                $response = Http::timeout(10)->get($thumbnailUrl);
                if ($response->successful()) {
                    $filename = 'instagram-' . $shortcode . '.jpg';
                    $localPath = 'instagram/' . $filename;
                    Storage::disk('public')->put($localPath, $response->body());
                }
            } catch (\Exception $e) {
                $localPath = '';
            }
        }

        Post::create([
            'station_id' => $station?->id,
            'category_id' => $category->id,
            'title' => $title,
            'slug' => $slug,
            'body' => $this->preview['caption'] ?: $title,
            'excerpt' => Str::limit($this->preview['caption'] ?: $title, 200),
            'featured_image' => $localPath,
            'author' => $this->preview['author_name'] ?: 'Instagram @pgiwjabar',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->imported = true;
        $this->preview = null;
        $this->url = '';

        Notification::make()
            ->success()
            ->title('Berhasil diimport!')
            ->body('Postingan Instagram sudah tersimpan dan tampil di halaman Media.')
            ->send();
    }

    public function clear(): void
    {
        $this->url = '';
        $this->preview = null;
        $this->imported = false;
    }
}
