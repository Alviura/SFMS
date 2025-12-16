<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryPayment;
use App\Models\PoultryInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = PoultryPayment::with(['invoice.customer']);

        if ($request->has('invoice_id')) {
            $query->where('invoice_id', $request->invoice_id);
        }

        if ($request->has('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->has('start_date')) {
            $query->where('payment_date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('payment_date', '<=', $request->end_date);
        }

        $payments = $query->latest('payment_date')->paginate(30);

        return view('poultry.payments.index', compact('payments'));
    }

    public function create()
    {
        $invoices = PoultryInvoice::where('payment_status', 'unpaid')
            ->orWhere('payment_status', 'partial')
            ->where('balance_due', '>', 0)
            ->with(['customer', 'order'])
            ->get();
        
        return view('poultry.payments.create', compact('invoices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:poultry_invoices,id',
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,mpesa,bank_transfer,check,card',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $invoice = PoultryInvoice::findOrFail($validated['invoice_id']);

        if ($validated['amount'] > $invoice->balance_due) {
            return back()->withInput()
                ->with('error', 'Payment amount cannot exceed balance: ' . number_format($invoice->balance_due, 2));
        }

        DB::beginTransaction();
        try {
            $validated['created_by'] = Auth::id();
            $payment = PoultryPayment::create($validated);

            // Update invoice
            $invoice->amount_paid += $validated['amount'];
            $invoice->balance_due = $invoice->total_amount - $invoice->amount_paid;
            
            if ($invoice->balance_due <= 0) {
                $invoice->payment_status = 'paid';
            } elseif ($invoice->amount_paid > 0) {
                $invoice->payment_status = 'partial';
            }
            
            $invoice->save();

            DB::commit();

            return redirect()->route('poultry.payments.show', $payment)
                            ->with('success', 'Payment recorded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to record payment: ' . $e->getMessage());
        }
    }

    public function show(PoultryPayment $payment)
    {
        $payment->load(['invoice.customer', 'invoice.order', 'creator']);

        return view('poultry.payments.show', compact('payment'));
    }

    public function destroy(PoultryPayment $payment)
    {
        DB::beginTransaction();
        try {
            $invoice = $payment->invoice;
            
            // Reverse payment on invoice
            $invoice->amount_paid -= $payment->amount;
            $invoice->balance_due = $invoice->total_amount - $invoice->amount_paid;
            
            if ($invoice->balance_due > 0) {
                $invoice->payment_status = $invoice->amount_paid > 0 ? 'partial' : 'unpaid';
            }
            
            $invoice->save();
            
            $payment->delete();

            DB::commit();

            return redirect()->route('poultry.payments.index')
                            ->with('success', 'Payment deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete payment: ' . $e->getMessage());
        }
    }

    public function report(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());

        $payments = PoultryPayment::with(['invoice.customer'])
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->get();

        $summary = [
            'total_payments' => $payments->count(),
            'total_amount' => $payments->sum('amount'),
            'by_method' => $payments->groupBy('payment_method')->map(function($items) {
                return [
                    'count' => $items->count(),
                    'amount' => $items->sum('amount'),
                ];
            }),
        ];

        return view('poultry.payments.report', compact('payments', 'summary', 'startDate', 'endDate'));
    }

    public function receipt(PoultryPayment $payment)
    {
        $payment->load(['invoice.customer', 'invoice.order', 'creator']);

        return view('poultry.payments.receipt', compact('payment'));
    }
}
