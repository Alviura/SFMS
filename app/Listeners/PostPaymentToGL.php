<?php

namespace App\Listeners;

use App\Events\PaymentRecorded;
use App\Services\PoultryAccountingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class PostPaymentToGL implements ShouldQueue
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
    public function handle(PaymentRecorded $event): void
    {
        try {
            $this->accountingService->postPayment($event->payment);
            
            Log::info('Payment posted to GL', [
                'payment_id' => $event->payment->id,
                'reference_number' => $event->payment->reference_number,
                'amount' => $event->payment->amount,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to post payment to GL', [
                'payment_id' => $event->payment->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(PaymentRecorded $event, \Throwable $exception): void
    {
        Log::error('Payment GL posting job failed', [
            'payment_id' => $event->payment->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
