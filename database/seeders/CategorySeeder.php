<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Station;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $suara = Station::where('slug', 'suara-pgiw-jabar')->first();

        if ($suara) {
            $categories = [
                ['name' => 'Berita', 'slug' => 'berita', 'description' => 'Liputan kegiatan PGIW dan gereja anggota'],
                ['name' => 'Renungan', 'slug' => 'renungan', 'description' => 'Renungan harian/mingguan'],
                ['name' => 'Kegiatan', 'slug' => 'kegiatan', 'description' => 'Informasi kegiatan yang akan datang'],
                ['name' => 'Pengumuman', 'slug' => 'pengumuman', 'description' => 'Pengumuman resmi PGIW'],
            ];

            foreach ($categories as $category) {
                Category::create(array_merge($category, ['station_id' => $suara->id]));
            }
        }
    }
}
