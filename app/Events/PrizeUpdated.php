<?php

namespace App\Events;

use App\Models\Prize;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PrizeUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public Prize $prize,
        public string $action // 'created', 'updated', 'deleted', 'restored'
    ) {
        //
    }
}
