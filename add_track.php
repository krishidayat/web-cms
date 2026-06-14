<?php

require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$t = new App\Models\AudioTrack();
$t->station_id = 1;
$t->title = 'Test Song';
$t->artist = 'Test Artist';
$t->file_path = 'audio/01KTD70EYTN01JRDRD7DHK0E6A.mp3';
$t->duration = 180;
$t->is_active = true;
$t->save();
echo "OK: " . $t->id . "\n";
