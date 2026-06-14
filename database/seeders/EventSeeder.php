<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Station;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $suara = Station::where('slug', 'suara-pgiw-jabar')->first();

        if (!$suara) return;

        $events = [
            [
                'date' => now()->addDays(2),
                'time' => '09:00',
                'title' => 'Rapat Pengurus PGIW',
                'slug' => 'rapat-pengurus-pgiw',
                'description' => 'Rapat bulanan pengurus PGIW Jawa Barat.',
                'notes' => "**Agenda:**\n1. Pembukaan\n2. Laporan kegiatan bulan lalu\n3. Program kerja bulan depan\n4. Lain-lain\n\n**Keputusan:**\n- Kegiatan bakti sosial akan dilaksanakan pada bulan depan.\n- Anggaran untuk kegiatan pemuda disetujui.",
                'location' => 'Gedung PGIW Jabar',
                'type' => 'meeting',
            ],
            [
                'date' => now()->addDays(5),
                'time' => '10:00',
                'title' => 'Ibadah Minggu Raya',
                'slug' => 'ibadah-minggu-raya',
                'description' => 'Ibadah minggu raya bersama PGIW Jawa Barat.',
                'location' => 'GKI Salatiga',
                'type' => 'event',
            ],
            [
                'date' => now()->addDays(7),
                'time' => '14:00',
                'title' => 'Rapat Bidang Komunikasi',
                'slug' => 'rapat-bidang-komunikasi',
                'description' => 'Membahas strategi komunikasi dan media sosial.',
                'notes' => "**Pembahasan:**\n- Update website suara.kbrbaik.live\n- Jadwal posting media sosial\n- Peliputan kegiatan",
                'location' => 'Ruang Media PGIW',
                'type' => 'meeting',
            ],
            [
                'date' => now()->addDays(10),
                'title' => 'Bakti Sosial PGIW',
                'slug' => 'bakti-sosial-pgiw',
                'description' => 'Kegiatan bakti sosial di panti asuhan.',
                'location' => 'Panti Asuhan Kasih Bunda',
                'type' => 'event',
            ],
        ];

        foreach ($events as $data) {
            Event::create(array_merge($data, [
                'station_id' => $suara->id,
                'is_published' => true,
            ]));
        }
    }
}
