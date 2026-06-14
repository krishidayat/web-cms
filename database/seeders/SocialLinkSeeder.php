<?php

namespace Database\Seeders;

use App\Models\SocialLink;
use App\Models\Station;
use Illuminate\Database\Seeder;

class SocialLinkSeeder extends Seeder
{
    public function run(): void
    {
        $suara = Station::where('slug', 'suara-pgiw-jabar')->first();
        if (!$suara) return;

        SocialLink::create([
            'station_id' => $suara->id,
            'platform' => 'youtube',
            'label' => 'YouTube PGIW Jabar',
            'url' => 'https://youtube.com/@pgiwjabar',
            'embed_code' => '<iframe width="100%" height="100%" src="https://www.youtube.com/embed/?listType=user_uploads&list=UC_PLACEHOLDER" title="YouTube" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        SocialLink::create([
            'station_id' => $suara->id,
            'platform' => 'instagram',
            'label' => 'Instagram PGIW Jabar',
            'url' => 'https://instagram.com/pgiwjabar',
            'embed_code' => '<iframe src="https://www.instagram.com/pgiwjabar/embed/" width="400" height="480" frameborder="0" scrolling="no" allowtransparency="true"></iframe>',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        SocialLink::create([
            'station_id' => $suara->id,
            'platform' => 'instagram',
            'label' => 'IG PGIS',
            'url' => 'https://instagram.com/pgis_',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        SocialLink::create([
            'station_id' => $suara->id,
            'platform' => 'instagram',
            'label' => 'Ig POUK',
            'url' => 'https://instagram.com/pouk_',
            'sort_order' => 4,
            'is_active' => true,
        ]);
    }
}
