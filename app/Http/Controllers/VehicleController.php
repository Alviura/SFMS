<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with(['employee'])->latest()->paginate(10);
        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $employees = Employee::where('is_active', true)->get();
        return view('vehicles.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:car,motorbike,truck,van,other',
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'registration_number' => 'required|string|unique:vehicles',
            'purchase_cost' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'employee_id' => 'nullable|exists:employees,id',
            'capacity' => 'nullable|numeric|min:0',
            'insurance_expiry' => 'nullable|date|after:today',
            'inspection_expiry' => 'nullable|date|after:today',
            'is_active' => 'boolean'
        ]);

        // Generate unique vehicle_id
        $vehicleId = 'VH' . str_pad(Vehicle::count() + 1, 4, '0', STR_PAD_LEFT);

        $vehicle = Vehicle::create([
            'vehicle_id' => $vehicleId,
            'type' => $request->type,
            'make' => $request->make,
            'model' => $request->model,
            'year' => $request->year,
            'registration_number' => $request->registration_number,
            'purchase_cost' => $request->purchase_cost,
            'purchase_date' => $request->purchase_date,
            'employee_id' => $request->employee_id,
            'capacity' => $request->capacity,
            'insurance_expiry' => $request->insurance_expiry,
            'inspection_expiry' => $request->inspection_expiry,
            'is_active' => $request->is_active ?? true,
            'notes' => $request->notes,
        ]);

        return redirect()->route('vehicles.index')->with('success', 'Vehicle registered successfully.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['employee', 'fuelLogs', 'maintenanceLogs', 'milkTransportations', 'operatingCostLogs']);
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $employees = Employee::where('is_active', true)->get();
        return view('vehicles.edit', compact('vehicle', 'employees'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'type' => 'required|in:car,motorbike,truck,van,other',
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'registration_number' => 'required|string|unique:vehicles,registration_number,' . $vehicle->id,
            'purchase_cost' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'employee_id' => 'nullable|exists:employees,id',
            'capacity' => 'nullable|numeric|min:0',
            'insurance_expiry' => 'nullable|date',
            'inspection_expiry' => 'nullable|date',
            'is_active' => 'boolean'
        ]);

        $vehicle->update([
            'type' => $request->type,
            'make' => $request->make,
            'model' => $request->model,
            'year' => $request->year,
            'registration_number' => $request->registration_number,
            'purchase_cost' => $request->purchase_cost,
            'purchase_date' => $request->purchase_date,
            'employee_id' => $request->employee_id,
            'capacity' => $request->capacity,
            'insurance_expiry' => $request->insurance_expiry,
            'inspection_expiry' => $request->inspection_expiry,
            'is_active' => $request->is_active ?? $vehicle->is_active,
            'notes' => $request->notes,
        ]);

        return redirect()->route('vehicles.show', $vehicle)->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted successfully.');
    }
}
