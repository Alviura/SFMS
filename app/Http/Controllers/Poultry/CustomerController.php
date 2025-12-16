<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryCustomer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = PoultryCustomer::query();

        if ($request->has('customer_type')) {
            $query->where('customer_type', $request->customer_type);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('customer_code', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(20);

        return view('poultry.customers.index', compact('customers'));
    }

    public function create()
    {
        $customerCode = $this->generateCustomerCode();
        return view('poultry.customers.create', compact('customerCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_code' => 'required|string|max:50|unique:poultry_customers,customer_code',
            'name' => 'required|string|max:255',
            'customer_type' => 'required|in:wholesale,retail,contract,individual',
            'email' => 'nullable|email|max:255|unique:poultry_customers,email',
            'phone' => 'required|string|max:20',
            'alternate_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'business_name' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:50',
            'credit_limit' => 'nullable|numeric|min:0',
            'payment_terms' => 'nullable|in:cash,credit_7,credit_14,credit_30,credit_60',
            'status' => 'required|in:active,inactive,blocked',
            'notes' => 'nullable|string',
        ]);

        // Map form fields to database fields
        $validated['customer_name'] = $validated['name'];
        unset($validated['name']);

        // Map address to physical_address
        if (isset($validated['address'])) {
            $validated['physical_address'] = $validated['address'];
            unset($validated['address']);
        }

        // Map payment_terms to payment_terms_days if it's a credit term
        if (isset($validated['payment_terms']) && str_starts_with($validated['payment_terms'], 'credit_')) {
            $days = str_replace('credit_', '', $validated['payment_terms']);
            $validated['payment_terms_days'] = (int)$days;
            unset($validated['payment_terms']);
        }

        $validated['created_by'] = Auth::id();

        $customer = PoultryCustomer::create($validated);

        return redirect()->route('poultry.customers.show', $customer)
                        ->with('success', 'Customer created successfully.');
    }

    public function show(PoultryCustomer $customer)
    {
        $customer->load(['orders' => function($query) {
            $query->latest()->take(10);
        }, 'invoices' => function($query) {
            $query->latest()->take(10);
        }]);

        $stats = [
            'total_orders' => $customer->orders()->count(),
            'total_value' => $customer->orders()->sum('total_amount'),
            'pending_invoices' => $customer->invoices()->where('payment_status', 'unpaid')->count(),
            'outstanding_balance' => $customer->invoices()->where('payment_status', 'unpaid')->sum('balance_due'),
        ];

        return view('poultry.customers.show', compact('customer', 'stats'));
    }

    public function edit(PoultryCustomer $customer)
    {
        return view('poultry.customers.edit', compact('customer'));
    }

    public function update(Request $request, PoultryCustomer $customer)
    {
        $validated = $request->validate([
            'customer_code' => 'required|string|max:50|unique:poultry_customers,customer_code,' . $customer->id,
            'name' => 'required|string|max:255',
            'customer_type' => 'required|in:wholesale,retail,contract,individual',
            'email' => 'nullable|email|max:255|unique:poultry_customers,email,' . $customer->id,
            'phone' => 'required|string|max:20',
            'alternate_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'region' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'business_name' => 'nullable|string|max:255',
            'tax_id' => 'nullable|string|max:50',
            'credit_limit' => 'nullable|numeric|min:0',
            'payment_terms' => 'nullable|in:cash,credit_7,credit_14,credit_30,credit_60',
            'status' => 'required|in:active,inactive,blocked',
            'notes' => 'nullable|string',
        ]);

        // Map form fields to database fields
        $validated['customer_name'] = $validated['name'];
        unset($validated['name']);

        // Map address to physical_address
        if (isset($validated['address'])) {
            $validated['physical_address'] = $validated['address'];
            unset($validated['address']);
        }

        // Map payment_terms to payment_terms_days if it's a credit term
        if (isset($validated['payment_terms']) && str_starts_with($validated['payment_terms'], 'credit_')) {
            $days = str_replace('credit_', '', $validated['payment_terms']);
            $validated['payment_terms_days'] = (int)$days;
            unset($validated['payment_terms']);
        }

        $validated['updated_by'] = Auth::id();
        $customer->update($validated);

        return redirect()->route('poultry.customers.show', $customer)
                        ->with('success', 'Customer updated successfully.');
    }

    public function destroy(PoultryCustomer $customer)
    {
        if ($customer->orders()->exists()) {
            return back()->with('error', 'Cannot delete customer with existing orders.');
        }

        $customer->delete();

        return redirect()->route('poultry.customers.index')
                        ->with('success', 'Customer deleted successfully.');
    }

    public function statement(PoultryCustomer $customer, Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth());
        $endDate = $request->input('end_date', now());

        $orders = $customer->orders()
            ->whereBetween('order_date', [$startDate, $endDate])
            ->with(['items', 'invoice'])
            ->get();

        $invoices = $customer->invoices()
            ->whereBetween('invoice_date', [$startDate, $endDate])
            ->with(['payments'])
            ->get();

        $summary = [
            'total_orders' => $orders->count(),
            'total_order_value' => $orders->sum('total_amount'),
            'total_invoices' => $invoices->count(),
            'total_invoiced' => $invoices->sum('total_amount'),
            'total_paid' => $invoices->sum('paid_amount'),
            'outstanding_balance' => $invoices->sum('balance'),
        ];

        return view('poultry.customers.statement', compact('customer', 'orders', 'invoices', 'summary', 'startDate', 'endDate'));
    }

    /**
     * Generate a unique customer code in format CUST-YYYY-XXXX
     * where XXXX starts from 0001 for each year
     */
    private function generateCustomerCode()
    {
        $currentYear = date('Y');

        // Get the last customer code for the current year
        $lastCustomer = PoultryCustomer::where('customer_code', 'like', "CUST-{$currentYear}-%")
            ->orderBy('customer_code', 'desc')
            ->first();

        if ($lastCustomer) {
            // Extract the sequential number and increment
            $parts = explode('-', $lastCustomer->customer_code);
            $lastNumber = (int) end($parts);
            $nextNumber = $lastNumber + 1;
        } else {
            // First customer for this year
            $nextNumber = 1;
        }

        // Format as 4-digit number with leading zeros
        $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return "CUST-{$currentYear}-{$formattedNumber}";
    }
}
