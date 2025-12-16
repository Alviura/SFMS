<?php

namespace App\Listeners;

use App\Events\FeedIssuanceCreated;
use App\Services\PoultryAccountingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class PostFeedIssuanceToGL implements ShouldQueue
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
    public function handle(FeedIssuanceCreated $event): void
    {
        try {
            $this->accountingService->postFeedIssuance($event->feedIssuance);
            
            Log::info('Feed issuance posted to GL', [
                'feed_issuance_id' => $event->feedIssuance->id,
                'amount' => $event->feedIssuance->total_cost,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to post feed issuance to GL', [
                'feed_issuance_id' => $event->feedIssuance->id,
                'error' => $e->getMessage(),
            ]);
            
            // Consider whether to re-throw or handle silently
            // For now, we'll log and continue
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(FeedIssuanceCreated $event, \Throwable $exception): void
    {
        Log::error('Feed issuance GL posting job failed', [
            'feed_issuance_id' => $event->feedIssuance->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
