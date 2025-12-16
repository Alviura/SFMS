<?php

namespace App\Events;

use App\Models\BatchCost;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BatchCostRecorded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public BatchCost $batchCost;

    /**
     * Create a new event instance.
     */
    public function __construct(BatchCost $batchCost)
    {
        $this->batchCost = $batchCost;
    }
}
