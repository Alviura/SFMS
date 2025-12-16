<?php

namespace App\Listeners;

use App\Events\InvoiceCreated;
use App\Services\PoultryAccountingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class PostInvoiceToGL implements ShouldQueue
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
    public function handle(InvoiceCreated $event): void
    {
        try {
            $this->accountingService->postInvoice($event->invoice);
            
            Log::info('Invoice posted to GL', [
                'invoice_id' => $event->invoice->id,
                'invoice_number' => $event->invoice->invoice_number,
                'amount' => $event->invoice->total_amount,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to post invoice to GL', [
                'invoice_id' => $event->invoice->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(InvoiceCreated $event, \Throwable $exception): void
    {
        Log::error('Invoice GL posting job failed', [
            'invoice_id' => $event->invoice->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
