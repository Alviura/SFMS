<?php

namespace App\Http\Controllers;

use App\Models\VehicleFuelLog;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleFuelLogController extends Controller
{
    public function index()
    {
        $fuelLogs = VehicleFuelLog::with('vehicle')->latest()->paginate(10);
        return view('vehicle-fuel-logs.index', compact('fuelLogs'));
    }

    public function create()
    {
        $vehicles = Vehicle::where('is_active', true)->get();
        return view('vehicle-fuel-logs.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'fuel_date' => 'required|date',
            'fuel_type' => 'required|in:petrol,diesel,other',
            'fuel_amount' => 'required|numeric|min:0',
            'cost_per_liter' => 'required|numeric|min:0',
            'odometer_reading' => 'nullable|numeric|min:0',
            'station_name' => 'nullable|string|max:255',
            'fuel_time' => 'nullable|date_format:H:i'
        ]);

        $fuelLog = new VehicleFuelLog();
        $fuelLog->vehicle_id = $request->vehicle_id;
        $fuelLog->fill_date = $request->fuel_date;
        $fuelLog->fuel_type = $request->fuel_type;
        $fuelLog->quantity = $request->fuel_amount;
        $fuelLog->cost_per_liter = $request->cost_per_liter;
        $fuelLog->total_cost = $request->fuel_amount * $request->cost_per_liter;
        $fuelLog->odometer_reading = $request->odometer_reading;
        $fuelLog->fuel_station = $request->station_name;
        $fuelLog->fill_time = $request->fuel_time ?? '12:00:00';
        $fuelLog->receipt_number = $request->receipt_number;
        $fuelLog->notes = $request->notes;
        $fuelLog->user_id = Auth::id();
        $fuelLog->save();

        return redirect()->route('vehicle-fuel-logs.index')->with('success', 'Fuel log recorded successfully.');
    }

    public function show(VehicleFuelLog $vehicleFuelLog)
    {
        $vehicleFuelLog->load('vehicle');
        $fuelLog = $vehicleFuelLog; // Alias for view compatibility
        return view('vehicle-fuel-logs.show', compact('fuelLog'));
    }

    public function edit(VehicleFuelLog $vehicleFuelLog)
    {
        $vehicles = Vehicle::where('is_active', true)->get();
        return view('vehicle-fuel-logs.edit', compact('vehicleFuelLog', 'vehicles'));
    }

    public function update(Request $request, VehicleFuelLog $vehicleFuelLog)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'fuel_date' => 'required|date',
            'fuel_type' => 'required|in:petrol,diesel,other',
            'fuel_amount' => 'required|numeric|min:0',
            'cost_per_liter' => 'required|numeric|min:0',
            'odometer_reading' => 'nullable|numeric|min:0',
            'station_name' => 'nullable|string|max:255',
            'fuel_time' => 'nullable|date_format:H:i'
        ]);

        $vehicleFuelLog->update([
            'vehicle_id' => $request->vehicle_id,
            'fill_date' => $request->fuel_date,
            'fuel_type' => $request->fuel_type,
            'quantity' => $request->fuel_amount,
            'cost_per_liter' => $request->cost_per_liter,
            'total_cost' => $request->fuel_amount * $request->cost_per_liter,
            'odometer_reading' => $request->odometer_reading,
            'fuel_station' => $request->station_name,
            'fill_time' => $request->fuel_time ?? '12:00:00',
            'receipt_number' => $request->receipt_number,
            'notes' => $request->notes,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('vehicle-fuel-logs.show', $vehicleFuelLog)->with('success', 'Fuel log updated successfully.');
    }

    public function destroy(VehicleFuelLog $vehicleFuelLog)
    {
        $vehicleFuelLog->delete();
        return redirect()->route('vehicle-fuel-logs.index')->with('success', 'Fuel log deleted successfully.');
    }
}
