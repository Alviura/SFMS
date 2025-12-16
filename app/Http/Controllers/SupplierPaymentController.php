<?php

namespace App\Http\Controllers;

use App\Models\MilkSupplier;
use App\Models\MilkCollection;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupplierPaymentController extends Controller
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
        $query = SupplierPayment::with(['supplier', 'milkCollection']);
        
        // Filter by supplier
        if ($request->has('supplier_id') && !empty($request->supplier_id)) {
            $query->where('supplier_id', $request->supplier_id);
        }
        
        // Filter by date range
        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('payment_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('payment_date', '<=', $request->date_to);
        }
        
        // Filter by payment method
        if ($request->has('payment_method') && !empty($request->payment_method)) {
            $query->where('payment_method', $request->payment_method);
        }
        
        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        // Sort options
        $sortField = $request->sort_by ?? 'payment_date';
        $sortDirection = $request->sort_direction ?? 'desc';
        
        $allowedSortFields = ['payment_date', 'amount', 'reference_number', 'status'];
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'payment_date';
        }
        
        $query->orderBy($sortField, $sortDirection);
        
        // Get unique payment methods for filter dropdown
        $paymentMethods = SupplierPayment::distinct()->pluck('payment_method')->filter()->sort();
        
        // Get suppliers for filter dropdown
        $suppliers = MilkSupplier::orderBy('name')->get();
        
        // Pagination
        $perPage = $request->per_page ?? 15;
        $allowedPerPage = [15, 25, 50, 100];
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 15;
        }
        
        $payments = $query->paginate($perPage)->appends($request->except('page'));
        
        return view('supplier-payments.index', compact('payments', 'suppliers', 'paymentMethods'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $suppliers = MilkSupplier::orderBy('name')->get();
        $selectedSupplierId = $request->supplier_id;
        
        $collections = collect();
        if ($selectedSupplierId) {
            $collections = MilkCollection::where('supplier_id', $selectedSupplierId)
                ->where(function($query) {
                    $query->where('payment_status', 'pending')
                        ->orWhere('payment_status', 'partial');
                })
                ->orderBy('collection_date', 'desc')
                ->get();
        }
        
        return view('supplier-payments.create', compact('suppliers', 'selectedSupplierId', 'collections'));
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
            'supplier_id' => 'required|exists:milk_suppliers,id',
            'milk_collection_id' => 'nullable|exists:milk_collections,id',
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|max:255',
            'reference_number' => 'nullable|string|max:255',
            'status' => 'required|in:pending,completed,failed',
            'notes' => 'nullable|string',
        ]);
        
        $validated['user_id'] = Auth::id();
        
        DB::beginTransaction();
        try {
            $payment = SupplierPayment::create($validated);
            
            // Update milk collection payment status if applicable
            if ($request->milk_collection_id) {
                $collection = MilkCollection::findOrFail($request->milk_collection_id);
                $totalPaid = $collection->payments()->sum('amount');
                
                if ($totalPaid >= $collection->total_value) {
                    $collection->payment_status = 'paid';
                } else if ($totalPaid > 0) {
                    $collection->payment_status = 'partial';
                }
                
                $collection->save();
            }
            
            DB::commit();
            
            return redirect()->route('supplier-payments.show', $payment)
                ->with('success', 'Payment recorded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to record payment: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\SupplierPayment  $supplierPayment
     * @return \Illuminate\Http\Response
     */
    public function show(SupplierPayment $supplierPayment)
    {
        $supplierPayment->load(['supplier', 'milkCollection', 'user']);
        return view('supplier-payments.show', compact('supplierPayment'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\SupplierPayment  $supplierPayment
     * @return \Illuminate\Http\Response
     */
    public function edit(SupplierPayment $supplierPayment)
    {
        $suppliers = MilkSupplier::orderBy('name')->get();
        $collections = MilkCollection::where('supplier_id', $supplierPayment->supplier_id)
            ->orderBy('collection_date', 'desc')
            ->get();
            
        return view('supplier-payments.edit', compact('supplierPayment', 'suppliers', 'collections'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\SupplierPayment  $supplierPayment
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, SupplierPayment $supplierPayment)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:milk_suppliers,id',
            'milk_collection_id' => 'nullable|exists:milk_collections,id',
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|max:255',
            'reference_number' => 'nullable|string|max:255',
            'status' => 'required|in:pending,completed,failed',
            'notes' => 'nullable|string',
        ]);
        
        DB::beginTransaction();
        try {
            // Store old collection ID for updating
            $oldCollectionId = $supplierPayment->milk_collection_id;
            
            $supplierPayment->update($validated);
            
            // Update old milk collection payment status if applicable
            if ($oldCollectionId) {
                $oldCollection = MilkCollection::findOrFail($oldCollectionId);
                $totalPaid = $oldCollection->payments()->sum('amount');
                
                if ($totalPaid >= $oldCollection->total_value) {
                    $oldCollection->payment_status = 'paid';
                } else if ($totalPaid > 0) {
                    $oldCollection->payment_status = 'partial';
                } else {
                    $oldCollection->payment_status = 'pending';
                }
                
                $oldCollection->save();
            }
            
            // Update new milk collection payment status if applicable
            if ($request->milk_collection_id && $request->milk_collection_id != $oldCollectionId) {
                $newCollection = MilkCollection::findOrFail($request->milk_collection_id);
                $totalPaid = $newCollection->payments()->sum('amount');
                
                if ($totalPaid >= $newCollection->total_value) {
                    $newCollection->payment_status = 'paid';
                } else if ($totalPaid > 0) {
                    $newCollection->payment_status = 'partial';
                }
                
                $newCollection->save();
            }
            
            DB::commit();
            
            return redirect()->route('supplier-payments.show', $supplierPayment)
                ->with('success', 'Payment updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Failed to update payment: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\SupplierPayment  $supplierPayment
     * @return \Illuminate\Http\Response
     */
    public function destroy(SupplierPayment $supplierPayment)
    {
        DB::beginTransaction();
        try {
            // Store collection ID for updating
            $collectionId = $supplierPayment->milk_collection_id;
            
            $supplierPayment->delete();
            
            // Update milk collection payment status if applicable
            if ($collectionId) {
                $collection = MilkCollection::findOrFail($collectionId);
                $totalPaid = $collection->payments()->sum('amount');
                
                if ($totalPaid >= $collection->total_value) {
                    $collection->payment_status = 'paid';
                } else if ($totalPaid > 0) {
                    $collection->payment_status = 'partial';
                } else {
                    $collection->payment_status = 'pending';
                }
                
                $collection->save();
            }
            
            DB::commit();
            
            return redirect()->route('supplier-payments.index')
                ->with('success', 'Payment deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to delete payment: ' . $e->getMessage());
        }
    }
}
