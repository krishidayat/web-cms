<?php

Route::domain("pojok.kbrbaik.live")->get("/public/{period}", function ($period) {
    $station = request("station");
    $playlist = App\Models\Playlist::where("station_id", $station->id)
        ->where("period", $period)->firstOrFail();
    $items = $playlist->activeItems()->get();
    $periodIcons = ["subuh"=>"\xF0\x9F\x8C\x85","pagi"=>"\xE2\x98\x80\xEF\xB8\x8F","siang"=>"\xF0\x9F\x8C\xA4\xEF\xB8\x8F","sore"=>"\xF0\x9F\x8C\x86","malam"=>"\xF0\x9F\x8C\x99"];
    return view("pojok.public", compact("station", "playlist", "items", "periodIcons"));
})->name("pojok.public");

Route::get("/pojok/public/{period}", function ($period) {
    $station = request("station");
    $playlist = App\Models\Playlist::where("station_id", $station->id)
        ->where("period", $period)->firstOrFail();
    $items = $playlist->activeItems()->get();
    $periodIcons = ["subuh"=>"\xF0\x9F\x8C\x85","pagi"=>"\xE2\x98\x80\xEF\xB8\x8F","siang"=>"\xF0\x9F\x8C\xA4\xEF\xB8\x8F","sore"=>"\xF0\x9F\x8C\x86","malam"=>"\xF0\x9F\x8C\x99"];
    return view("pojok.public", compact("station", "playlist", "items", "periodIcons"));
})->name("pojok.public.alt");
