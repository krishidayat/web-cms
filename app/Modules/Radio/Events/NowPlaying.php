<?php

namespace App\Modules\Radio\Events;

use App\Models\Station;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class NowPlaying implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public Station $station,
        public string $title,
        public ?string $artist = null,
        public ?string $album = null,
        public ?string $artwork = null,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel("station.{$this->station->id}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'now-playing';
    }
}
