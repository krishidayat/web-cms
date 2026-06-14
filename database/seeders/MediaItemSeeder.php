<?php

namespace Database\Seeders;

use App\Models\MediaItem;
use App\Models\Station;
use Illuminate\Database\Seeder;

class MediaItemSeeder extends Seeder
{
    public function run(): void
    {
        $suara = Station::where('slug', 'suara-pgiw-jabar')->first();
        if (!$suara) return;

        $items = [
            ['youtube', 'Ibadah Syukur PGIW Jabar', 'https://youtube.com/watch?v=dQw4w9WgXcQ', 'dQw4w9WgXcQ', 1],
            ['youtube', 'Renungan Pagi Bersama PGIW', 'https://youtube.com/watch?v=dQw4w9WgXcQ', 'dQw4w9WgXcQ', 2],
            ['youtube', 'Kegiatan Bakti Sosial PGIW', 'https://youtube.com/watch?v=dQw4w9WgXcQ', 'dQw4w9WgXcQ', 3],
            ['youtube_short', 'Shorts: Ayat Hari Ini', 'https://youtube.com/shorts/abc123', 'abc123', 4],
            ['youtube_short', 'Shorts: Renungan Singkat', 'https://youtube.com/shorts/abc123', 'abc123', 5],
            ['youtube_short', 'Shorts: Kegiatan Pemuda', 'https://youtube.com/shorts/abc123', 'abc123', 6],
            ['instagram', 'Instagram PGIW', 'https://instagram.com/pgiwjabar', null, 7],
            ['instagram', 'Instagram PGIW', 'https://instagram.com/pgiwjabar', null, 8],
            ['instagram', 'Instagram PGIW', 'https://instagram.com/pgiwjabar', null, 9],
            ['instagram', 'Instagram PGIW', 'https://instagram.com/pgiwjabar', null, 10],
        ];

        foreach ($items as $i) {
            MediaItem::create([
                'station_id' => $suara->id,
                'platform' => $i[0],
                'title' => $i[1],
                'url' => $i[2],
                'video_id' => $i[3],
                'sort_order' => $i[4],
                'is_active' => true,
            ]);
        }
    }
}
