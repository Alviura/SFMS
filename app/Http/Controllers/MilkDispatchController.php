<?php

namespace App\Http\Controllers;

use App\Models\MilkDispatch;
use App\Models\MilkStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MilkDispatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = MilkDispatch::with(['milkStorage', 'user']);
        
        // Filter by dispatch date if provided
        if ($request->has('dispatch_date')) {
            $query->whereDate('dispatch_date', $request->dispatch_date);
        }
        
        // Filter by date range if provided
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('dispatch_date', [$request->start_date, $request->end_date]);
        }
        
        // Filter by destination if provided
        if ($request->has('destination')) {
            $query->where('destination', 'like', '%' . $request->destination . '%');
        }
        
        // Filter by vehicle if provided
        if ($request->has('vehicle_info')) {
            $query->where('vehicle_info', 'like', '%' . $request->vehicle_info . '%');
        }
        
        $milkDispatches = $query->latest('dispatch_date')->paginate(15);
        
        // Get total milk dispatched
        $totalMilkDispatched = MilkDispatch::sum('quantity');
        
        // Get total milk dispatched today
        $todayDispatch = MilkDispatch::whereDate('dispatch_date', date('Y-m-d'))
            ->sum('quantity');
        
        // Get available milk in storage
        $availableMilk = MilkStorage::where('status', 'in_storage')
            ->sum('current_volume');
        
        return view('milk-dispatches.index', compact('milkDispatches', 'totalMilkDispatched', 'todayDispatch', 'availableMilk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get milk storage records that are in storage
        $milkStorages = MilkStorage::where('status', 'in_storage')
            ->orderBy('storage_date', 'desc')
            ->get();
        
        // Calculate total milk available for dispatch
        $totalMilkAvailable = $milkStorages->sum('current_volume');
        
        return view('milk-dispatches.create', compact('milkStorages', 'totalMilkAvailable'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tank_id' => 'required|exists:milk_storage,id',
            'dispatch_date' => 'required|date',
            'dispatch_time' => 'required',
            'quantity' => 'required|numeric|min:0',
            'destination' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'recipient_contact' => 'nullable|string|max:255',
            'vehicle_info' => 'nullable|string|max:255',
            'driver_name' => 'nullable|string|max:255',
            'driver_contact' => 'nullable|string|max:255',
            'quality_check' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);
        
        // Start a database transaction
        DB::beginTransaction();
        
        try {
            // Get the milk storage record
            $milkStorage = MilkStorage::findOrFail($validated['tank_id']);
            
            // Check if there's enough milk in storage
            if ($milkStorage->current_volume < $validated['quantity']) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['quantity' => 'Not enough milk in storage. Available: ' . $milkStorage->current_volume . ' liters']);
            }
            
            // Create the milk dispatch record
            $validated['user_id'] = Auth::id();
            
            $milkDispatch = MilkDispatch::create([
                'tank_id' => $validated['tank_id'],
                'dispatch_date' => $validated['dispatch_date'],
                'dispatch_time' => $validated['dispatch_time'],
                'quantity' => $validated['quantity'],
                'destination' => $validated['destination'],
                'recipient_name' => $validated['recipient_name'],
                'recipient_contact' => $validated['recipient_contact'],
                'vehicle_info' => $validated['vehicle_info'],
                'driver_name' => $validated['driver_name'],
                'driver_contact' => $validated['driver_contact'],
                'quality_check' => $validated['quality_check'],
                'notes' => $validated['notes'],
                'user_id' => $validated['user_id'],
            ]);
            
            // Update the milk storage record
            $milkStorage->current_volume -= $validated['quantity'];
            
            // If all milk is dispatched, update the status
            if ($milkStorage->current_volume <= 0) {
                $milkStorage->status = 'dispatched';
            }
            
            $milkStorage->save();
            
            DB::commit();
            
            return redirect()->route('milk-dispatches.show', $milkDispatch)
                ->with('success', 'Milk dispatch record created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'An error occurred while creating the milk dispatch record: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(MilkDispatch $dispatch)
    {
        $dispatch->load(['milkStorage', 'user']);
        
        return view('milk-dispatches.show', compact('dispatch'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MilkDispatch $dispatch)
    {
        $dispatch->load('milkStorage');
        
        // Get milk storage records that are in storage
        $milkStorages = MilkStorage::where('status', 'in_storage')
            ->orWhere('id', $dispatch->tank_id)
            ->orderBy('storage_date', 'desc')
            ->get();
        
        return view('milk-dispatches.edit', compact('dispatch', 'milkStorages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MilkDispatch $dispatch)
    {
        $validated = $request->validate([
            'tank_id' => 'required|exists:milk_storage,id',
            'dispatch_date' => 'required|date',
            'dispatch_time' => 'required',
            'quantity' => 'required|numeric|min:0',
            'destination' => 'required|string|max:255',
            'recipient_name' => 'required|string|max:255',
            'recipient_contact' => 'nullable|string|max:255',
            'vehicle_info' => 'nullable|string|max:255',
            'driver_name' => 'nullable|string|max:255',
            'driver_contact' => 'nullable|string|max:255',
            'quality_check' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);
        
        // Start a database transaction
        DB::beginTransaction();
        
        try {
            // If milk storage or quantity changed, adjust storage levels
            if ($dispatch->tank_id != $validated['tank_id'] || $dispatch->quantity != $validated['quantity']) {
                // Return the original quantity to the original storage's stock
                $originalStorage = MilkStorage::findOrFail($dispatch->tank_id);
                $originalStorage->current_volume += $dispatch->quantity;
                
                // Update original storage status
                if ($originalStorage->status == 'dispatched' && $originalStorage->current_volume > 0) {
                    $originalStorage->status = 'in_storage';
                }
                
                $originalStorage->save();
                
                // Deduct the new quantity from the new storage's stock
                $newStorage = MilkStorage::findOrFail($validated['tank_id']);
                
                // Check if there's enough milk in storage
                if ($newStorage->current_volume < $validated['quantity']) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['quantity' => 'Not enough milk in storage. Available: ' . $newStorage->current_volume . ' liters']);
                }
                
                $newStorage->current_volume -= $validated['quantity'];
                
                // If all milk is dispatched, update the status
                if ($newStorage->current_volume <= 0) {
                    $newStorage->status = 'dispatched';
                }
                
                $newStorage->save();
            }
            
            // Update the milk dispatch record
            $dispatch->update([
                'tank_id' => $validated['tank_id'],
                'dispatch_date' => $validated['dispatch_date'],
                'dispatch_time' => $validated['dispatch_time'],
                'quantity' => $validated['quantity'],
                'destination' => $validated['destination'],
                'recipient_name' => $validated['recipient_name'],
                'recipient_contact' => $validated['recipient_contact'],
                'vehicle_info' => $validated['vehicle_info'],
                'driver_name' => $validated['driver_name'],
                'driver_contact' => $validated['driver_contact'],
                'quality_check' => $validated['quality_check'],
                'notes' => $validated['notes'],
            ]);
            
            DB::commit();
            
            return redirect()->route('milk-dispatches.show', $dispatch)
                ->with('success', 'Milk dispatch record updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'An error occurred while updating the milk dispatch record: ' . $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MilkDispatch $dispatch)
    {
        // Start a database transaction
        DB::beginTransaction();
        
        try {
            // Return the quantity to the storage's stock
            $storage = MilkStorage::findOrFail($dispatch->tank_id);
            $storage->current_volume += $dispatch->quantity;
            
            // Update storage status
            if ($storage->status == 'dispatched' && $storage->current_volume > 0) {
                $storage->status = 'in_storage';
            }
            
            $storage->save();
            
            // Delete the milk dispatch record
            $dispatch->delete();
            
            DB::commit();
            
            return redirect()->route('milk-dispatches.index')
                ->with('success', 'Milk dispatch record deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withErrors(['error' => 'An error occurred while deleting the milk dispatch record: ' . $e->getMessage()]);
        }
    }
}
