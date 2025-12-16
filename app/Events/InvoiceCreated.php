<?php

namespace App\Events;

use App\Models\PoultryInvoice;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class InvoiceCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public PoultryInvoice $invoice;

    /**
     * Create a new event instance.
     */
    public function __construct(PoultryInvoice $invoice)
    {
        $this->invoice = $invoice;
    }
}
