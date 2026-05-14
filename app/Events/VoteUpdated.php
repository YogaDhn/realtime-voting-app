<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VoteUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $votes;

    public function __construct($votes)
    {
        $this->votes = $votes;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('votes'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'vote.updated';
    }
}