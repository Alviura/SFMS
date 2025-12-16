<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryInvoice;
use App\Models\PoultryOrder;
use App\Models\PoultryCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = PoultryInvoice::with(['customer', 'order']);

        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('start_date')) {
            $query->where('invoice_date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('invoice_date', '<=', $request->end_date);
        }

        $invoices = $query->latest('invoice_date')->paginate(30);
        $customers = PoultryCustomer::active()->get();

        return view('poultry.invoices.index', compact('invoices', 'customers'));
    }

    public function create()
    {
        $orders = PoultryOrder::whereDoesntHave('invoice')
            ->where('order_status', 'delivered')
            ->with(['customer'])
            ->get();
        
        return view('poultry.invoices.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:poultry_orders,id',
            'invoice_number' => 'required|string|max:50|unique:poultry_invoices,invoice_number',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'payment_terms' => 'nullable|in:cash,credit_7,credit_14,credit_30,credit_60',
            'notes' => 'nullable|string',
        ]);

        $order = PoultryOrder::findOrFail($validated['order_id']);
        
        $validated['customer_id'] = $order->customer_id;
        $validated['subtotal'] = $order->subtotal;
        $validated['tax_amount'] = $order->tax_amount;
        $validated['total_amount'] = $order->total_amount;
        $validated['paid_amount'] = 0;
        $validated['balance'] = $order->total_amount;
        $validated['status'] = 'pending';
        $validated['created_by'] = Auth::id();

        $invoice = PoultryInvoice::create($validated);

        return redirect()->route('poultry.invoices.show', $invoice)
                        ->with('success', 'Invoice created successfully.');
    }

    public function show(PoultryInvoice $invoice)
    {
        $invoice->load(['customer', 'order.items.inventory', 'payments', 'creator']);

        return view('poultry.invoices.show', compact('invoice'));
    }

    public function edit(PoultryInvoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->with('error', 'Cannot edit paid invoices.');
        }

        return view('poultry.invoices.edit', compact('invoice'));
    }

    public function update(Request $request, PoultryInvoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return back()->with('error', 'Cannot update paid invoices.');
        }

        $validated = $request->validate([
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'payment_terms' => 'nullable|in:cash,credit_7,credit_14,credit_30,credit_60',
            'notes' => 'nullable|string',
        ]);

        $validated['updated_by'] = Auth::id();
        $invoice->update($validated);

        return redirect()->route('poultry.invoices.show', $invoice)
                        ->with('success', 'Invoice updated successfully.');
    }

    public function destroy(PoultryInvoice $invoice)
    {
        if ($invoice->paid_amount > 0) {
            return back()->with('error', 'Cannot delete invoices with payments.');
        }

        $invoice->delete();

        return redirect()->route('poultry.invoices.index')
                        ->with('success', 'Invoice deleted successfully.');
    }

    public function pending()
    {
        $invoices = PoultryInvoice::with(['customer', 'order'])
            ->where('status', 'pending')
            ->latest('invoice_date')
            ->paginate(30);

        $stats = [
            'total_pending' => $invoices->total(),
            'total_amount' => PoultryInvoice::where('status', 'pending')->sum('balance'),
        ];

        return view('poultry.invoices.pending', compact('invoices', 'stats'));
    }

    public function overdue()
    {
        $invoices = PoultryInvoice::with(['customer', 'order'])
            ->where('status', 'pending')
            ->where('due_date', '<', now())
            ->latest('invoice_date')
            ->paginate(30);

        $stats = [
            'total_overdue' => $invoices->total(),
            'total_amount' => $invoices->sum('balance'),
        ];

        return view('poultry.invoices.overdue', compact('invoices', 'stats'));
    }

    public function print(PoultryInvoice $invoice)
    {
        $invoice->load(['customer', 'order.items.inventory', 'creator']);

        return view('poultry.invoices.print', compact('invoice'));
    }

    public function report(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());

        $invoices = PoultryInvoice::with(['customer'])
            ->whereBetween('invoice_date', [$startDate, $endDate])
            ->get();

        $summary = [
            'total_invoices' => $invoices->count(),
            'total_amount' => $invoices->sum('total_amount'),
            'total_paid' => $invoices->sum('paid_amount'),
            'total_outstanding' => $invoices->sum('balance'),
            'by_status' => $invoices->groupBy('status')->map(function($items) {
                return [
                    'count' => $items->count(),
                    'amount' => $items->sum('total_amount'),
                ];
            }),
        ];

        return view('poultry.invoices.report', compact('invoices', 'summary', 'startDate', 'endDate'));
    }
}
