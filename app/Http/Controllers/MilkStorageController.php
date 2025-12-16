<?php

namespace App\Http\Controllers;

use App\Models\MilkStorage;
use App\Models\MilkRecord;
use App\Models\MilkDispatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MilkStorageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = MilkStorage::with(['user']);
        
        // Filter by storage date if provided
        if ($request->has('storage_date')) {
            $query->whereDate('storage_date', $request->storage_date);
        }
        
        // Filter by date range if provided
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('storage_date', [$request->start_date, $request->end_date]);
        }
        
        // Filter by storage location if provided
        if ($request->has('storage_location')) {
            $query->where('storage_location', 'like', '%' . $request->storage_location . '%');
        }
        
        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $milkStorages = $query->latest('storage_date')->paginate(15);
        
        // Get total milk in storage
        $totalMilkInStorage = MilkStorage::where('status', 'in_storage')
            ->sum('current_volume');
        
        // Get total milk collected today
        $todayCollection = MilkRecord::whereDate('record_date', date('Y-m-d'))
            ->sum('quantity');
        
        // Get total milk dispatched today
        $todayDispatch = MilkDispatch::whereDate('dispatch_date', date('Y-m-d'))
            ->sum('quantity');
        
        return view('milk-storage.index', compact('milkStorages', 'totalMilkInStorage', 'todayCollection', 'todayDispatch'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get milk records that haven't been stored yet
        $milkRecords = MilkRecord::where('storage_status', 'not_stored')
            ->orderBy('record_date', 'desc')
            ->get();
        
        // Calculate total milk available for storage
        $totalMilkAvailable = $milkRecords->sum('quantity');
        
        return view('milk-storage.create', compact('milkRecords', 'totalMilkAvailable'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'storage_date' => 'required|date',
            'current_volume' => 'required|numeric|min:0',
            'storage_location' => 'required|string|max:255',
            'temperature' => 'nullable|numeric',
            'batch_number' => 'required|string|max:255',
            'quality_test_results' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
            'milk_record_ids' => 'required|array',
            'milk_record_ids.*' => 'exists:milk_records,id',
        ]);
        
        // Start a database transaction
        DB::beginTransaction();
        
        try {
            // Create the milk storage record
            $validated['user_id'] = Auth::id();
            $validated['status'] = 'in_storage';
            
            $milkStorage = MilkStorage::create([
                'tank_id' => $validated['batch_number'], // Use batch number as tank_id
                'tank_name' => $validated['storage_location'], // Use storage location as tank name
                'capacity' => $validated['current_volume'] * 1.5, // Set capacity to 1.5 times the current volume as a default
                'storage_date' => $validated['storage_date'],
                'current_volume' => $validated['current_volume'],
                'storage_location' => $validated['storage_location'],
                'temperature' => $validated['temperature'],
                'batch_number' => $validated['batch_number'],
                'quality_test_results' => $validated['quality_test_results'],
                'notes' => $validated['notes'],
                'user_id' => $validated['user_id'],
                'status' => $validated['status'],
            ]);
            
            // Update the milk records to mark them as stored
            MilkRecord::whereIn('id', $validated['milk_record_ids'])
                ->update([
                    'storage_status' => 'stored',
                    'milk_storage_id' => $milkStorage->id
                ]);
            
            DB::commit();
            
            return redirect()->route('milk-storage.storage.show', $milkStorage)
                ->with('success', 'Milk storage record created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'An error occurred while creating the milk storage record: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(MilkStorage $storage)
    {
        $storage->load(['user', 'milkRecords']);
        
        // Get milk dispatches related to this storage
        $milkDispatches = MilkDispatch::where('tank_id', $storage->id)
            ->with('user')
            ->get();
        
        return view('milk-storage.show', compact('storage', 'milkDispatches'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MilkStorage $storage)
    {
        $storage->load('milkRecords');
        
        // Get milk records that haven't been stored yet or belong to this storage
        $milkRecords = MilkRecord::where('storage_status', 'not_stored')
            ->orWhere('milk_storage_id', $storage->id)
            ->orderBy('record_date', 'desc')
            ->get();
        
        // Get milk dispatches related to this storage
        $milkDispatches = MilkDispatch::where('tank_id', $storage->id)
            ->with('user')
            ->get();
        
        return view('milk-storage.edit', compact('storage', 'milkRecords', 'milkDispatches'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MilkStorage $storage)
    {
        $validated = $request->validate([
            'storage_date' => 'required|date',
            'current_volume' => 'required|numeric|min:0',
            'storage_location' => 'required|string|max:255',
            'temperature' => 'nullable|numeric',
            'batch_number' => 'required|string|max:255',
            'quality_test_results' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
            'status' => 'required|in:in_storage,dispatched,expired',
            'milk_record_ids' => 'required|array',
            'milk_record_ids.*' => 'exists:milk_records,id',
        ]);
        
        // Start a database transaction
        DB::beginTransaction();
        
        try {
            // Update the milk storage record
            $storage->update([
                'tank_name' => $validated['storage_location'], // Update tank name to match storage location
                'storage_date' => $validated['storage_date'],
                'current_volume' => $validated['current_volume'],
                'storage_location' => $validated['storage_location'],
                'temperature' => $validated['temperature'],
                'batch_number' => $validated['batch_number'],
                'quality_test_results' => $validated['quality_test_results'],
                'notes' => $validated['notes'],
                'status' => $validated['status'],
            ]);
            
            // Get the current milk records associated with this storage
            $currentMilkRecordIds = $storage->milkRecords->pluck('id')->toArray();
            
            // Find records to remove from this storage
            $recordsToRemove = array_diff($currentMilkRecordIds, $validated['milk_record_ids']);
            
            // Find records to add to this storage
            $recordsToAdd = array_diff($validated['milk_record_ids'], $currentMilkRecordIds);
            
            // Update records to remove
            if (!empty($recordsToRemove)) {
                MilkRecord::whereIn('id', $recordsToRemove)
                    ->update([
                        'storage_status' => 'not_stored',
                        'milk_storage_id' => null
                    ]);
            }
            
            // Update records to add
            if (!empty($recordsToAdd)) {
                MilkRecord::whereIn('id', $recordsToAdd)
                    ->update([
                        'storage_status' => 'stored',
                        'milk_storage_id' => $storage->id
                    ]);
            }
            
            DB::commit();
            
            return redirect()->route('milk-storage.show', $storage)
                ->with('success', 'Milk storage record updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'An error occurred while updating the milk storage record: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MilkStorage $milkStorage)
    {
        // Start a database transaction
        DB::beginTransaction();
        
        try {
            // Update associated milk records to mark them as not stored
            MilkRecord::where('milk_storage_id', $milkStorage->id)
                ->update([
                    'storage_status' => 'not_stored',
                    'milk_storage_id' => null
                ]);
            
            // Delete the milk storage record
            $milkStorage->delete();
            
            DB::commit();
            
            return redirect()->route('milk-storage.index')
                ->with('success', 'Milk storage record deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withErrors(['error' => 'An error occurred while deleting the milk storage record: ' . $e->getMessage()]);
        }
    }
}
