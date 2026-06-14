<?php

namespace App\Events;

use App\Models\Station;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class StudioStatus implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public Station $station,
        public string $status, // 'on-air', 'off-air', 'connecting'
        public ?string $dj = null,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel("station.{$this->station->id}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'studio-status';
    }
}
