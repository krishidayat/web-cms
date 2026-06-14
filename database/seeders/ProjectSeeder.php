<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Station;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $kbr = Station::where('slug', 'kbrbaik')->first();
        if (!$kbr) return;

        $projects = [
            [
                'title' => 'Project Media',
                'slug' => 'project-media',
                'category' => 'media',
                'description' => 'Portal berita dan media informasi PGIW Jawa Barat. Menyajikan berita gereja, renungan harian, dan dokumentasi kegiatan melalui website suara.kbrbaik.live.',
                'icon' => '📺',
                'url' => 'https://suara.kbrbaik.live',
                'sort_order' => 1,
            ],
            [
                'title' => 'Project AI',
                'slug' => 'project-ai',
                'category' => 'ai',
                'description' => 'Eksplorasi dan pengembangan kecerdasan buatan untuk pelayanan gereja. Otomatisasi konten, asisten virtual, dan analisis data untuk mendukung misi PGIW.',
                'icon' => '🤖',
                'url' => null,
                'sort_order' => 2,
            ],
            [
                'title' => 'Project Podcast Muda',
                'slug' => 'project-podcast-muda',
                'category' => 'podcast',
                'description' => 'Jaringan podcast anak muda PGIW Jabar. Wadah kreator muda untuk berkarya, berbagi inspirasi, dan membangun komunitas melalui konten audio digital.',
                'icon' => '🎙️',
                'url' => 'https://pojok.kbrbaik.live',
                'sort_order' => 3,
            ],
            [
                'title' => 'Project Kolaborasi',
                'slug' => 'project-kolaborasi',
                'category' => 'kolaborasi',
                'description' => 'Platform kolaborasi lintas gereja dan organisasi Kristen di Jawa Barat. Sinergi program, sumber daya, dan jaringan untuk dampak pelayanan yang lebih luas.',
                'icon' => '🤝',
                'url' => null,
                'sort_order' => 4,
            ],
        ];

        foreach ($projects as $data) {
            Project::create(array_merge($data, [
                'station_id' => $kbr->id,
                'is_active' => true,
            ]));
        }
    }
}
