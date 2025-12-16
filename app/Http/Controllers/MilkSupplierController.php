<?php

namespace App\Http\Controllers;

use App\Models\MilkSupplier;
use App\Models\MilkCollection;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MilkSupplierController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = MilkSupplier::query();
        
        // Search by supplier ID
        if ($request->has('supplier_id') && !empty($request->supplier_id)) {
            $query->where('supplier_id', 'like', '%' . $request->supplier_id . '%');
        }
        
        // Search by name
        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        
        // Search by contact person
        if ($request->has('contact_person') && !empty($request->contact_person)) {
            $query->where('contact_person', 'like', '%' . $request->contact_person . '%');
        }
        
        // Filter by location
        if ($request->has('location') && !empty($request->location)) {
            $query->where('location', $request->location);
        }
        
        // Filter by status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->is_active == 'active');
        }
        
        // Filter by payment method
        if ($request->has('payment_method') && !empty($request->payment_method)) {
            $query->where('payment_method', $request->payment_method);
        }
        
        // Sort options
        $sortField = $request->sort_by ?? 'name';
        $sortDirection = $request->sort_direction ?? 'asc';
        
        $allowedSortFields = ['supplier_id', 'name', 'contact_person', 'location', 'daily_capacity', 'rate_per_liter'];
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'name';
        }
        
        $query->orderBy($sortField, $sortDirection);
        
        // Get unique locations for filter dropdown
        $locations = MilkSupplier::distinct()->pluck('location')->filter()->sort();
        
        // Get unique payment methods for filter dropdown
        $paymentMethods = MilkSupplier::distinct()->pluck('payment_method')->filter()->sort();
        
        // Pagination
        $perPage = $request->per_page ?? 15;
        $allowedPerPage = [15, 25, 50, 100];
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 15;
        }
        
        $suppliers = $query->paginate($perPage)->appends($request->except('page'));
        
        return view('milk-suppliers.index', compact('suppliers', 'locations', 'paymentMethods'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('milk-suppliers.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|string|max:255|unique:milk_suppliers',
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'location' => 'nullable|string|max:255',
            'daily_capacity' => 'nullable|numeric|min:0',
            'rate_per_liter' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $supplier = MilkSupplier::create($validated);

        return redirect()->route('milk-suppliers.suppliers.show', $supplier)
            ->with('success', 'Milk supplier created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MilkSupplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function show(MilkSupplier $supplier)
    {
        // Load related records
        $milkCollections = $supplier->milkCollections()->orderBy('collection_date', 'desc')->take(10)->get();
        $payments = $supplier->payments()->orderBy('payment_date', 'desc')->take(10)->get();
        
        // Calculate summary statistics
        $totalMilkSupplied = $supplier->total_milk_supplied;
        $totalAmountPaid = $supplier->total_amount_paid;
        $totalAmountDue = $supplier->total_amount_due;
        
        // Get monthly milk collection data for chart
        $monthlyData = MilkCollection::where('supplier_id', $supplier->id)
            ->select(
                DB::raw('YEAR(collection_date) as year'),
                DB::raw('MONTH(collection_date) as month'),
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(total_value) as total_value')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();
        
        return view('milk-suppliers.show', compact(
            'supplier', 
            'milkCollections', 
            'payments', 
            'totalMilkSupplied', 
            'totalAmountPaid', 
            'totalAmountDue',
            'monthlyData'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MilkSupplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function edit(MilkSupplier $supplier)
    {
        return view('milk-suppliers.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MilkSupplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MilkSupplier $supplier)
    {
        $validated = $request->validate([
            'supplier_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('milk_suppliers')->ignore($supplier->id),
            ],
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'location' => 'nullable|string|max:255',
            'daily_capacity' => 'nullable|numeric|min:0',
            'rate_per_liter' => 'required|numeric|min:0',
            'is_active' => 'boolean',
            'bank_name' => 'nullable|string|max:255',
            'bank_account_number' => 'nullable|string|max:255',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $supplier->update($validated);

        return redirect()->route('milk-suppliers.suppliers.show', $supplier)
            ->with('success', 'Milk supplier updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MilkSupplier  $supplier
     * @return \Illuminate\Http\Response
     */
    public function destroy(MilkSupplier $supplier)
    {
        // Check if supplier has related records
        $hasRelatedRecords = 
            $supplier->milkCollections()->count() > 0 ||
            $supplier->payments()->count() > 0;
            
        if ($hasRelatedRecords) {
            return redirect()->route('milk-suppliers.suppliers.show', $supplier)
                ->with('error', 'Cannot delete supplier with related records. Consider marking as inactive instead.');
        }
        
        $supplier->delete();

        return redirect()->route('milk-suppliers.suppliers.index')
            ->with('success', 'Milk supplier deleted successfully.');
    }
}
