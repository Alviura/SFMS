<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\PoultryStaffAssignment;
use App\Models\Employee;
use App\Models\PoultryFarm;
use App\Models\PoultryHouse;
use App\Models\PoultryBatch;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    /**
     * Display a listing of staff assignments
     */
    public function index(Request $request)
    {
        $query = PoultryStaffAssignment::with(['employee', 'farm', 'house', 'batch']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('house_id')) {
            $query->where('house_id', $request->house_id);
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('start_date_from')) {
            $query->whereDate('start_date', '>=', $request->start_date_from);
        }

        if ($request->filled('start_date_to')) {
            $query->whereDate('start_date', '<=', $request->start_date_to);
        }

        $assignments = $query->latest()->paginate(20);
        $farms = PoultryFarm::all();
        $houses = PoultryHouse::all();
        $employees = Employee::all();

        // Calculate statistics
        $allAssignments = PoultryStaffAssignment::all();
        $activeCount = $allAssignments->where('status', 'active')->count();
        $completedCount = $allAssignments->where('status', 'completed')->count();
        
        // Calculate average duration
        $avgDuration = $allAssignments->filter(function($assignment) {
            return $assignment->duration !== null;
        })->avg('duration') ?? 45;
        $avgDuration = round($avgDuration);

        // Count by role
        $supervisorCount = $allAssignments->where('role', 'supervisor')->where('status', 'active')->count();
        $feederCount = $allAssignments->where('role', 'feeder')->where('status', 'active')->count();
        $collectorCount = $allAssignments->where('role', 'collector')->where('status', 'active')->count();
        $healthOfficerCount = $allAssignments->where('role', 'health_officer')->where('status', 'active')->count();

        return view('poultry.staff.index', compact(
            'assignments', 
            'farms', 
            'houses',
            'employees',
            'activeCount',
            'completedCount',
            'avgDuration',
            'supervisorCount',
            'feederCount',
            'collectorCount',
            'healthOfficerCount'
        ));
    }

    /**
     * Show the form for creating a new staff assignment
     */
    public function create()
    {
        $employees = Employee::all();
        $farms = PoultryFarm::all();
        $houses = PoultryHouse::all();
        $batches = PoultryBatch::where('status', 'active')->get();

        return view('poultry.staff.create', compact('employees', 'farms', 'houses', 'batches'));
    }

    /**
     * Store a newly created staff assignment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'farm_id' => 'nullable|exists:poultry_farms,id',
            'house_id' => 'nullable|exists:poultry_houses,id',
            'batch_id' => 'nullable|exists:poultry_batches,id',
            'role' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'notes' => 'nullable|string',
        ]);

        $validated['status'] = 'active';

        PoultryStaffAssignment::create($validated);

        return redirect()->route('poultry.staff.index')
            ->with('success', 'Staff assignment created successfully.');
    }

    /**
     * Display the specified staff assignment
     */
    public function show(PoultryStaffAssignment $staff)
    {
        $staff->load(['employee', 'farm', 'house', 'batch']);
        
        return view('poultry.staff.show', compact('staff'));
    }

    /**
     * Show the form for editing the specified staff assignment
     */
    public function edit(PoultryStaffAssignment $staff)
    {
        $employees = Employee::all();
        $farms = PoultryFarm::all();
        $houses = PoultryHouse::all();
        $batches = PoultryBatch::where('status', 'active')->get();

        return view('poultry.staff.edit', compact('staff', 'employees', 'farms', 'houses', 'batches'));
    }

    /**
     * Update the specified staff assignment
     */
    public function update(Request $request, PoultryStaffAssignment $staff)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'farm_id' => 'nullable|exists:poultry_farms,id',
            'house_id' => 'nullable|exists:poultry_houses,id',
            'batch_id' => 'nullable|exists:poultry_batches,id',
            'role' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'status' => 'required|in:active,completed',
            'notes' => 'nullable|string',
        ]);

        $staff->update($validated);

        return redirect()->route('poultry.staff.show', $staff)
            ->with('success', 'Staff assignment updated successfully.');
    }

    /**
     * Remove the specified staff assignment
     */
    public function destroy(PoultryStaffAssignment $staff)
    {
        $staff->delete();

        return redirect()->route('poultry.staff.index')
            ->with('success', 'Staff assignment deleted successfully.');
    }

    /**
     * Complete a staff assignment
     */
    public function complete(PoultryStaffAssignment $staff)
    {
        $staff->complete();

        return redirect()->route('poultry.staff.show', $staff)
            ->with('success', 'Staff assignment marked as completed.');
    }

    /**
     * Get active assignments for a specific farm
     */
    public function getByFarm($farmId)
    {
        $assignments = PoultryStaffAssignment::with(['employee', 'house', 'batch'])
            ->where('farm_id', $farmId)
            ->where('status', 'active')
            ->get();

        return response()->json($assignments);
    }
}
