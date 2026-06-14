<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Post;
use App\Models\Station;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RssImportMedia extends Command
{
    protected $signature = 'rss:import {feedUrl} {category} {author?}';
    protected $description = 'Import posts from RSS feed to Media category';

    public function handle()
    {
        $feedUrl = $this->argument('feedUrl');
        $categorySlug = $this->argument('category');
        $author = $this->argument('author') ?? 'Media';

        $station = Station::where('slug', 'suara-pgiw-jabar')->first();
        if (!$station) {
            $this->error('Station not found');
            return 1;
        }

        $category = Category::firstOrCreate([
            'station_id' => $station->id,
            'slug' => $categorySlug,
        ], [
            'name' => Str::title(str_replace('-', ' ', $categorySlug)),
            'group' => 'media',
            'description' => "Auto-import dari {$author}",
        ]);

        $resp = Http::timeout(30)->get($feedUrl);
        if (!$resp->successful()) {
            $this->error('Failed to fetch RSS feed');
            return 1;
        }

        $xml = simplexml_load_string($resp->body());
        if (!$xml) {
            $this->error('Failed to parse RSS XML');
            return 1;
        }

        $imported = 0;
        $skipped = 0;

        foreach ($xml->channel->item as $item) {
            $link = (string) $item->link;
            $title = (string) $item->title;
            $pubDate = (string) $item->pubDate;
            $description = (string) $item->description;

            // Extract ID from link for dedup
            $id = md5($link);
            $slug = Str::slug($title ?: 'post') . '-' . substr($id, 0, 10);
            $slug = substr($slug, 0, 200);

            if (Post::where('slug', $slug)->exists()) {
                $skipped++;
                continue;
            }

            $caption = strip_tags($description);
            $caption = trim(preg_replace('/\s+/', ' ', $caption));
            $body = $caption ?: ($title ?: 'Post');

            // Get image from media:content
            $imageUrl = '';
            $mediaContent = $item->children('media', true)->content;
            if ($mediaContent) {
                $imageUrl = (string) $mediaContent->attributes()['url'];
            }
            if (!$imageUrl) {
                $itunesImage = $item->children('itunes', true)->image;
                if ($itunesImage) {
                    $imageUrl = (string) $itunesImage->attributes()['href'];
                }
            }

            // Download image
            $localPath = '';
            if ($imageUrl) {
                try {
                    $imgResp = Http::timeout(15)->get($imageUrl);
                    if ($imgResp->successful()) {
                        $filename = $categorySlug . '-' . substr($id, 0, 10) . '.jpg';
                        $localPath = $categorySlug . '/' . $filename;
                        Storage::disk('public')->put($localPath, $imgResp->body());
                    }
                } catch (\Exception $e) {
                    $localPath = '';
                }
            }

            $postTitle = $title ?: 'Post';
            if (strlen($postTitle) > 200) {
                $postTitle = substr($postTitle, 0, 200);
            }

            Post::create([
                'station_id' => $station->id,
                'category_id' => $category->id,
                'title' => $postTitle,
                'slug' => $slug,
                'body' => $body,
                'excerpt' => Str::limit($body, 200),
                'source_url' => $link,
                'featured_image' => $localPath,
                'author' => $author,
                'is_published' => true,
                'published_at' => $pubDate ? date('Y-m-d H:i:s', strtotime($pubDate)) : now(),
            ]);

            $imported++;
        }

        $this->info("Imported: {$imported}, Skipped: {$skipped}");
        return 0;
    }
}
