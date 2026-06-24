<?php

namespace Database\Seeders;

use App\Models\Station;
use Illuminate\Database\Seeder;

class StationSeeder extends Seeder
{
    public function run(): void
    {
        Station::create([
            'name' => 'Radio Kabar Baik',
            'slug' => 'kbrbaik',
            'domain' => 'kbrbaik.live',
            'description' => 'Radio Kabar Baik - Menyiarkan kebaikan untuk semua',
            'stream_mount' => '/kbrbaik',
            'stream_port' => 8000,
            'is_active' => true,
        ]);

        Station::create([
            'name' => 'Suara PGIW Jawa Barat',
            'slug' => 'suara-pgiw-jabar',
            'domain' => 'suara.kbrbaik.live',
            'description' => 'Radio Suara PGIW Jawa Barat',
            'stream_mount' => '/suara',
            'stream_port' => 8000,
            'is_active' => true,
        ]);

        Station::create([
            'name' => 'Radio KBRBaik (Workshop Media)',
            'slug' => 'radio-workshop',
            'domain' => 'radio.kbrbaik.live',
            'description' => 'Radio KBRBaik - Workshop Media dan Studio Management',
            'stream_mount' => '/stream',
            'stream_port' => 8000,
            'stream_mode' => 'icecast',
            'is_active' => true,
        ]);
    }
}
