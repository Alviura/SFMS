<?php

namespace App\Listeners;

use App\Events\BatchCostRecorded;
use App\Services\PoultryAccountingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class PostBatchCostsToGL implements ShouldQueue
{
    use InteractsWithQueue;

    protected PoultryAccountingService $accountingService;

    /**
     * Create the event listener.
     */
    public function __construct(PoultryAccountingService $accountingService)
    {
        $this->accountingService = $accountingService;
    }

    /**
     * Handle the event.
     */
    public function handle(BatchCostRecorded $event): void
    {
        try {
            $this->accountingService->postBatchCost($event->batchCost);
            
            Log::info('Batch cost posted to GL', [
                'batch_cost_id' => $event->batchCost->id,
                'batch_id' => $event->batchCost->batch_id,
                'amount' => $event->batchCost->amount,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to post batch cost to GL', [
                'batch_cost_id' => $event->batchCost->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(BatchCostRecorded $event, \Throwable $exception): void
    {
        Log::error('Batch costs GL posting job failed', [
            'batch_cost_id' => $event->batchCost->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
