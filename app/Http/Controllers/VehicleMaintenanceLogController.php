<?php

namespace App\Http\Controllers;

use App\Models\VehicleMaintenanceLog;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VehicleMaintenanceLogController extends Controller
{
    public function index()
    {
        $maintenanceLogs = VehicleMaintenanceLog::with('vehicle')->latest()->paginate(10);
        return view('vehicle-maintenance-logs.index', compact('maintenanceLogs'));
    }

    public function create()
    {
        $vehicles = Vehicle::where('is_active', true)->get();
        return view('vehicle-maintenance-logs.create', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_date' => 'required|date',
            'maintenance_type' => 'required|in:routine,preventive,corrective,emergency,inspection',
            'service_type' => 'required|string',
            'description' => 'required|string',
            'total_cost' => 'nullable|numeric|min:0',
            'labor_hours' => 'nullable|numeric|min:0',
            'labor_rate' => 'nullable|numeric|min:0',
            'parts_cost' => 'nullable|numeric|min:0',
            'other_costs' => 'nullable|numeric|min:0',
            'odometer_reading' => 'nullable|numeric|min:0',
            'service_provider' => 'nullable|string|max:255',
            'next_service_date' => 'nullable|date|after:service_date',
            'next_service_odometer' => 'nullable|numeric|min:0',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
            'parts_replaced' => 'nullable|string',
            'warranty_expiry' => 'nullable|date',
            'technician' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        // Map form fields to database fields
        $data = $request->all();
        $data['maintenance_date'] = $request->service_date;
        $data['next_maintenance_date'] = $request->next_service_date;
        $data['user_id'] = Auth::id();
        $data['created_by'] = Auth::id();

        VehicleMaintenanceLog::create($data);

        return redirect()->route('vehicle-maintenance-logs.index')->with('success', 'Maintenance log recorded successfully.');
    }

    public function show(VehicleMaintenanceLog $vehicleMaintenanceLog)
    {
        $vehicleMaintenanceLog->load('vehicle');
        $maintenanceLog = $vehicleMaintenanceLog;
        return view('vehicle-maintenance-logs.show', compact('maintenanceLog'));
    }

    public function edit(VehicleMaintenanceLog $vehicleMaintenanceLog)
    {
        $vehicles = Vehicle::where('is_active', true)->get();
        return view('vehicle-maintenance-logs.edit', compact('vehicleMaintenanceLog', 'vehicles'));
    }

    public function update(Request $request, VehicleMaintenanceLog $vehicleMaintenanceLog)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'service_date' => 'required|date',
            'maintenance_type' => 'required|in:routine,preventive,corrective,emergency,inspection',
            'service_type' => 'required|string',
            'description' => 'required|string',
            'total_cost' => 'nullable|numeric|min:0',
            'labor_hours' => 'nullable|numeric|min:0',
            'labor_rate' => 'nullable|numeric|min:0',
            'parts_cost' => 'nullable|numeric|min:0',
            'other_costs' => 'nullable|numeric|min:0',
            'odometer_reading' => 'nullable|numeric|min:0',
            'service_provider' => 'nullable|string|max:255',
            'next_service_date' => 'nullable|date|after:service_date',
            'next_service_odometer' => 'nullable|numeric|min:0',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled',
            'parts_replaced' => 'nullable|string',
            'warranty_expiry' => 'nullable|date',
            'technician' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        // Map form fields to database fields
        $data = $request->all();
        $data['maintenance_date'] = $request->service_date;
        $data['next_maintenance_date'] = $request->next_service_date;
        $data['updated_by'] = Auth::id();

        $vehicleMaintenanceLog->update($data);

        return redirect()->route('vehicle-maintenance-logs.show', $vehicleMaintenanceLog)->with('success', 'Maintenance log updated successfully.');
    }

    public function destroy(VehicleMaintenanceLog $vehicleMaintenanceLog)
    {
        $vehicleMaintenanceLog->delete();
        return redirect()->route('vehicle-maintenance-logs.index')->with('success', 'Maintenance log deleted successfully.');
    }
}
