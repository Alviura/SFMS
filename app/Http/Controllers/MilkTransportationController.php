<?php

namespace App\Http\Controllers;

use App\Models\MilkTransportation;
use App\Models\Vehicle;
use App\Models\MilkDispatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MilkTransportationController extends Controller
{
    public function index()
    {
        $transportations = MilkTransportation::with(['vehicle', 'dispatch'])->latest()->paginate(10);
        return view('milk-transportations.index', compact('transportations'));
    }

    public function create()
    {
        $vehicles = Vehicle::where('is_active', true)->get();
        $drivers = \App\Models\Employee::whereNull('deleted_at')->get();
        return view('milk-transportations.create', compact('vehicles', 'drivers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'milk_dispatch_id' => 'required|exists:milk_dispatches,id',
            'driver_name' => 'required|string|max:255',
            'departure_time' => 'required|date',
            'arrival_time' => 'nullable|date|after:departure_time',
            'route' => 'required|string',
            'distance_km' => 'nullable|numeric|min:0',
            'fuel_used' => 'nullable|numeric|min:0',
            'status' => 'required|in:scheduled,in_transit,delivered,cancelled'
        ]);

        MilkTransportation::create($request->all() + ['created_by' => Auth::id()]);

        return redirect()->route('milk-transportations.index')->with('success', 'Transportation scheduled successfully.');
    }

    public function show(MilkTransportation $milkTransportation)
    {
        $milkTransportation->load(['vehicle', 'dispatch']);
        return view('milk-transportations.show', compact('milkTransportation'));
    }

    public function edit(MilkTransportation $milkTransportation)
    {
        $vehicles = Vehicle::where('is_active', true)->get();
        $drivers = \App\Models\Employee::whereNull('deleted_at')->get();
        return view('milk-transportations.edit', compact('milkTransportation', 'vehicles', 'drivers'));
    }

    public function update(Request $request, MilkTransportation $milkTransportation)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'milk_dispatch_id' => 'required|exists:milk_dispatches,id',
            'driver_name' => 'required|string|max:255',
            'departure_time' => 'required|date',
            'arrival_time' => 'nullable|date|after:departure_time',
            'route' => 'required|string',
            'distance_km' => 'nullable|numeric|min:0',
            'fuel_used' => 'nullable|numeric|min:0',
            'status' => 'required|in:scheduled,in_transit,delivered,cancelled'
        ]);

        $milkTransportation->update($request->all() + ['updated_by' => Auth::id()]);

        return redirect()->route('milk-transportations.show', $milkTransportation)->with('success', 'Transportation updated successfully.');
    }

    public function destroy(MilkTransportation $milkTransportation)
    {
        $milkTransportation->delete();
        return redirect()->route('milk-transportations.index')->with('success', 'Transportation deleted successfully.');
    }
}
