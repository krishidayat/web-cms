<?php

namespace Database\Seeders;

use App\Models\Community;
use App\Models\CommunityMember;
use App\Models\Station;
use App\Models\Studio;
use App\Models\User;
use Illuminate\Database\Seeder;

class HierarchySeeder extends Seeder
{
    public function run(): void
    {
        $stations = Station::where("is_active", true)->get();

        foreach ($stations as $station) {
            // 1. Admin user
            $admin = User::firstOrCreate(
                ["email" => "admin@" . $station->slug . ".live"],
                ["name" => "Admin " . $station->name, "password" => bcrypt("password"), "role" => "admin"]
            );

            // 2. Community (one per station)
            $community = Community::firstOrCreate(
                ["station_id" => $station->id],
                ["name" => $station->name, "slug" => $station->slug, "description" => "Komunitas " . $station->name, "created_by" => $admin->id, "is_active" => true]
            );

            // 3. Community owner
            CommunityMember::firstOrCreate(
                ["community_id" => $community->id, "user_id" => $admin->id],
                ["role" => "owner", "status" => "approved", "joined_at" => now()]
            );

            // 4. Studios + users
            $studioNames = ["Podcast", "Music", "News", "Creative"];
            foreach ($studioNames as $name) {
                $slug = $station->slug . "-" . strtolower($name);

                $studio = Studio::firstOrCreate(
                    ["slug" => $slug],
                    ["community_id" => $community->id, "name" => $name, "station_id" => $station->id, "description" => "Studio " . $name, "is_active" => true]
                );

                $user = User::firstOrCreate(
                    ["email" => strtolower($name) . "@" . $station->slug . ".live"],
                    ["name" => $name . " " . $station->name, "password" => bcrypt("password"), "studio_id" => $studio->id, "role" => "user"]
                );

                CommunityMember::firstOrCreate(
                    ["community_id" => $community->id, "user_id" => $user->id],
                    ["role" => "member", "status" => "approved", "joined_at" => now()]
                );
            }
        }

        $this->command->info("Hierarki selesai!");
    }
}