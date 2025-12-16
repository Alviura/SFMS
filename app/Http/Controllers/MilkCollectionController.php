<?php

namespace App\Http\Controllers;

use App\Models\MilkCollection;
use App\Models\MilkSupplier;
use App\Models\MilkStorage;
use App\Models\SupplierPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MilkCollectionController extends Controller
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
        $query = MilkCollection::with(['supplier', 'user', 'storage']);
        
        // Filter by collection date if provided
        if ($request->has('collection_date')) {
            $query->whereDate('collection_date', $request->collection_date);
        }
        
        // Filter by date range if provided
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('collection_date', [$request->start_date, $request->end_date]);
        }
        
        // Filter by supplier if provided
        if ($request->has('supplier_id') && !empty($request->supplier_id)) {
            $query->where('supplier_id', $request->supplier_id);
        }
        
        // Filter by collection center if provided
        if ($request->has('collection_center') && !empty($request->collection_center)) {
            $query->where('collection_center', 'like', '%' . $request->collection_center . '%');
        }
        
        // Filter by payment status if provided
        if ($request->has('payment_status') && !empty($request->payment_status)) {
            $query->where('payment_status', $request->payment_status);
        }
        
        // Filter by rejected milk if provided
        if ($request->has('has_rejected') && $request->has_rejected == 'yes') {
            $query->where('rejected_quantity', '>', 0);
        }
        
        // Sort options
        $sortField = $request->sort_by ?? 'collection_date';
        $sortDirection = $request->sort_direction ?? 'desc';
        
        $allowedSortFields = ['collection_date', 'collection_id', 'quantity', 'fat_percentage', 'price_per_liter', 'total_value'];
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'collection_date';
        }
        
        $query->orderBy($sortField, $sortDirection);
        
        // Get suppliers for filter dropdown
        $suppliers = MilkSupplier::where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();
        
        // Get collection centers for filter dropdown
        $collectionCenters = MilkCollection::distinct()
            ->pluck('collection_center')
            ->filter()
            ->sort();
        
        // Pagination
        $perPage = $request->per_page ?? 15;
        $allowedPerPage = [15, 25, 50, 100];
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 15;
        }
        
        $milkCollections = $query->paginate($perPage)->appends($request->except('page'));
        
        // Calculate summary statistics
        $totalCollected = MilkCollection::sum('quantity');
        $totalRejected = MilkCollection::sum('rejected_quantity');
        $totalAccepted = $totalCollected - $totalRejected;
        $totalValue = MilkCollection::sum('total_value');
        
        // Today's statistics
        $todayCollected = MilkCollection::whereDate('collection_date', date('Y-m-d'))
            ->sum('quantity');
        $todayRejected = MilkCollection::whereDate('collection_date', date('Y-m-d'))
            ->sum('rejected_quantity');
        $todayAccepted = $todayCollected - $todayRejected;
        $todayValue = MilkCollection::whereDate('collection_date', date('Y-m-d'))
            ->sum('total_value');
        
        return view('milk-collections.index', compact(
            'milkCollections', 
            'suppliers', 
            'collectionCenters',
            'totalCollected',
            'totalRejected',
            'totalAccepted',
            'totalValue',
            'todayCollected',
            'todayRejected',
            'todayAccepted',
            'todayValue'
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Get active suppliers
        $suppliers = MilkSupplier::where('is_active', true)
            ->orderBy('name', 'asc')
            ->get();
        
        // Get available storage tanks
        $storageTanks = MilkStorage::where('status', 'in_storage')
            ->orderBy('storage_date', 'desc')
            ->get();
        
        return view('milk-collections.create', compact('suppliers', 'storageTanks'));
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
            'storage_id' => 'nullable|exists:milk_storage,id',
            'collection_id' => 'nullable|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'fat_percentage' => 'nullable|numeric|min:0|max:100',
            'snf_percentage' => 'nullable|numeric|min:0|max:100',
            'density' => 'nullable|numeric|min:0',
            'price_per_liter' => 'required|numeric|min:0',
            'rejected_quantity' => 'nullable|numeric|min:0',
            'rejection_reason' => 'nullable|string|max:500',
            'payment_status' => 'required|string|in:pending,partial,paid',
            'collection_center' => 'nullable|string|max:255',
            'collection_route' => 'nullable|string|max:255',
            'collector_name' => 'nullable|string|max:255',
            'collection_date' => 'required|date',
            'collection_time' => 'nullable|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ]);
        
        // Start a database transaction
        DB::beginTransaction();
        
        try {
            // Calculate total value
            $totalValue = ($validated['quantity'] - ($validated['rejected_quantity'] ?? 0)) * $validated['price_per_liter'];
            
            // Create the milk collection record
            $validated['user_id'] = Auth::id();
            $validated['total_value'] = $totalValue;
            
            $milkCollection = MilkCollection::create($validated);
            
            // If storage_id is provided, update the storage record
            if (!empty($validated['storage_id'])) {
                $storage = MilkStorage::findOrFail($validated['storage_id']);
                $acceptedQuantity = $validated['quantity'] - ($validated['rejected_quantity'] ?? 0);
                $storage->current_volume += $acceptedQuantity;
                $storage->save();
            }
            
            DB::commit();
            
            return redirect()->route('milk-collections.collections.show', $milkCollection)
                ->with('success', 'Milk collection record created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'An error occurred while creating the milk collection record: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MilkCollection  $collection
     * @return \Illuminate\Http\Response
     */
    public function show(MilkCollection $collection)
    {
        $collection->load(['supplier', 'user', 'storage', 'payments']);
        
        return view('milk-collections.show', compact('collection'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MilkCollection  $collection
     * @return \Illuminate\Http\Response
     */
    public function edit(MilkCollection $collection)
    {
        $collection->load(['supplier', 'storage']);
        
        // Get active suppliers
        $suppliers = MilkSupplier::where('is_active', true)
            ->orWhere('id', $collection->supplier_id)
            ->orderBy('name', 'asc')
            ->get();
        
        // Get available storage tanks
        $storageTanks = MilkStorage::where('status', 'in_storage')
            ->orWhere('id', $collection->storage_id)
            ->orderBy('storage_date', 'desc')
            ->get();
        
        return view('milk-collections.edit', compact('collection', 'suppliers', 'storageTanks'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MilkCollection  $collection
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MilkCollection $collection)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:milk_suppliers,id',
            'storage_id' => 'nullable|exists:milk_storage,id',
            'collection_id' => 'nullable|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'fat_percentage' => 'nullable|numeric|min:0|max:100',
            'snf_percentage' => 'nullable|numeric|min:0|max:100',
            'density' => 'nullable|numeric|min:0',
            'price_per_liter' => 'required|numeric|min:0',
            'rejected_quantity' => 'nullable|numeric|min:0',
            'rejection_reason' => 'nullable|string|max:500',
            'payment_status' => 'required|string|in:pending,partial,paid',
            'collection_center' => 'nullable|string|max:255',
            'collection_route' => 'nullable|string|max:255',
            'collector_name' => 'nullable|string|max:255',
            'collection_date' => 'required|date',
            'collection_time' => 'nullable|date_format:H:i',
            'notes' => 'nullable|string|max:500',
        ]);
        
        // Start a database transaction
        DB::beginTransaction();
        
        try {
            // If storage_id or quantity changed, adjust storage levels
            if ($collection->storage_id != $validated['storage_id'] || 
                $collection->quantity != $validated['quantity'] || 
                $collection->rejected_quantity != ($validated['rejected_quantity'] ?? 0)) {
                
                // If there was a previous storage, update it
                if ($collection->storage_id) {
                    $oldStorage = MilkStorage::findOrFail($collection->storage_id);
                    $oldAcceptedQuantity = $collection->quantity - ($collection->rejected_quantity ?? 0);
                    $oldStorage->current_volume -= $oldAcceptedQuantity;
                    $oldStorage->save();
                }
                
                // If there's a new storage, update it
                if (!empty($validated['storage_id'])) {
                    $newStorage = MilkStorage::findOrFail($validated['storage_id']);
                    $newAcceptedQuantity = $validated['quantity'] - ($validated['rejected_quantity'] ?? 0);
                    $newStorage->current_volume += $newAcceptedQuantity;
                    $newStorage->save();
                }
            }
            
            // Calculate total value
            $totalValue = ($validated['quantity'] - ($validated['rejected_quantity'] ?? 0)) * $validated['price_per_liter'];
            $validated['total_value'] = $totalValue;
            
            // Update the milk collection record
            $collection->update($validated);
            
            DB::commit();
            
            return redirect()->route('milk-collections.collections.show', $collection)
                ->with('success', 'Milk collection record updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'An error occurred while updating the milk collection record: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MilkCollection  $collection
     * @return \Illuminate\Http\Response
     */
    public function destroy(MilkCollection $collection)
    {
        // Check if collection has related payments
        $hasPayments = $collection->payments()->count() > 0;
        
        if ($hasPayments) {
            return redirect()->route('milk-collections.collections.show', $collection)
                ->with('error', 'Cannot delete milk collection with related payments.');
        }
        
        // Start a database transaction
        DB::beginTransaction();
        
        try {
            // If there was a storage, update it
            if ($collection->storage_id) {
                $storage = MilkStorage::findOrFail($collection->storage_id);
                $acceptedQuantity = $collection->quantity - ($collection->rejected_quantity ?? 0);
                $storage->current_volume -= $acceptedQuantity;
                $storage->save();
            }
            
            // Delete the milk collection record
            $collection->delete();
            
            DB::commit();
            
            return redirect()->route('milk-collections.index')
                ->with('success', 'Milk collection record deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withErrors(['error' => 'An error occurred while deleting the milk collection record: ' . $e->getMessage()]);
        }
    }
}
