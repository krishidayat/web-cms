<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class InstagramService
{
    public function fetchPost(string $url): ?array
    {
        $shortcode = $this->extractShortcode($url);
        if (!$shortcode) return null;

        $data = $this->viaOEmbed($url);
        if ($data) return $data;

        return $this->viaShortcode($shortcode);
    }

    public function extractShortcode(string $url): ?string
    {
        preg_match('/(?:instagram\.com\/p\/|instagram\.com\/reel\/|instagr\.am\/p\/)([a-zA-Z0-9_-]+)/', $url, $m);
        return $m[1] ?? null;
    }

    private function viaOEmbed(string $url): ?array
    {
        try {
            $resp = Http::get('https://api.instagram.com/oembed', [
                'url' => $url,
                'access_token' => config('services.instagram.access_token'),
                'maxwidth' => 640,
            ]);

            if ($resp->successful()) {
                $data = $resp->json();
                return [
                    'title' => $data['title'] ?? '',
                    'caption' => $data['title'] ?? '',
                    'thumbnail_url' => $data['thumbnail_url'] ?? '',
                    'author_name' => $data['author_name'] ?? '',
                    'author_url' => $data['author_url'] ?? '',
                    'embed_html' => $data['html'] ?? '',
                ];
            }
        } catch (\Exception $e) {
            //
        }
        return null;
    }

    private function viaShortcode(string $shortcode): array
    {
        return [
            'title' => 'Instagram Post',
            'caption' => '',
            'thumbnail_url' => $this->thumbnailFromShortcode($shortcode),
            'author_name' => 'Instagram @pgiwjabar',
            'author_url' => "https://www.instagram.com/p/{$shortcode}/",
            'embed_html' => '',
        ];
    }

    public function thumbnailFromShortcode(string $shortcode): string
    {
        return "https://www.instagram.com/p/{$shortcode}/media/?size=l";
    }
}
