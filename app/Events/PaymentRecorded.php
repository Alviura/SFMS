<?php

namespace App\Events;

use App\Models\PoultryPayment;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PaymentRecorded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public PoultryPayment $payment;

    /**
     * Create a new event instance.
     */
    public function __construct(PoultryPayment $payment)
    {
        $this->payment = $payment;
    }
}
