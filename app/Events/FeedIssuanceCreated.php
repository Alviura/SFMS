<?php

namespace App\Events;

use App\Models\FeedIssuance;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class FeedIssuanceCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public FeedIssuance $feedIssuance;

    /**
     * Create a new event instance.
     */
    public function __construct(FeedIssuance $feedIssuance)
    {
        $this->feedIssuance = $feedIssuance;
    }
}
