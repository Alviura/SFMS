<?php

namespace App\Http\Controllers;

use App\Models\FieldActivity;
use App\Models\Field;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FieldActivityController extends Controller
{
    public function index()
    {
        $activities = FieldActivity::with(['field', 'employee'])->latest()->paginate(10);
        return view('field-activities.index', compact('activities'));
    }

    public function create()
    {
        $fields = Field::where('status', 'active')->get();
        $employees = Employee::where('is_active', true)->get();
        return view('field-activities.create', compact('fields', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
            'activity_type' => 'required|in:land_preparation,planting,fertilizer_application,pesticide_application,weeding,irrigation,pruning,harvesting,monitoring,other',
            'activity_date' => 'required|date',
            'employee_id' => 'nullable|exists:employees,id',
            'duration_hours' => 'nullable|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'description' => 'required|string'
        ]);

        $activity = new FieldActivity();
        $activity->field_id = $request->field_id;
        $activity->activity_type = $request->activity_type;
        $activity->activity_name = $request->activity_type; // Set activity_name same as type for now
        $activity->activity_date = $request->activity_date;
        $activity->employee_id = $request->employee_id;
        $activity->labor_hours = $request->duration_hours; // Use correct column name
        $activity->total_cost = $request->cost; // Use correct column name
        $activity->description = $request->description;
        $activity->notes = $request->notes;
        $activity->user_id = Auth::id(); // Use correct column name
        $activity->save();

        return redirect()->route('field-activities.index')->with('success', 'Field activity recorded successfully.');
    }

    public function show(FieldActivity $fieldActivity)
    {
        $fieldActivity->load(['field', 'employee', 'user']);
        return view('field-activities.show', compact('fieldActivity'));
    }

    public function edit(FieldActivity $fieldActivity)
    {
        $fields = Field::where('status', 'active')->get();
        $employees = Employee::where('is_active', true)->get();
        return view('field-activities.edit', compact('fieldActivity', 'fields', 'employees'));
    }

    public function update(Request $request, FieldActivity $fieldActivity)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
            'activity_type' => 'required|in:land_preparation,planting,fertilizer_application,pesticide_application,weeding,irrigation,pruning,harvesting,monitoring,other',
            'activity_date' => 'required|date',
            'employee_id' => 'nullable|exists:employees,id',
            'duration_hours' => 'nullable|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'description' => 'required|string'
        ]);

        $fieldActivity->update([
            'field_id' => $request->field_id,
            'activity_type' => $request->activity_type,
            'activity_name' => $request->activity_type,
            'activity_date' => $request->activity_date,
            'employee_id' => $request->employee_id,
            'labor_hours' => $request->duration_hours,
            'total_cost' => $request->cost,
            'description' => $request->description,
            'notes' => $request->notes
        ]);

        return redirect()->route('field-activities.show', $fieldActivity)->with('success', 'Field activity updated successfully.');
    }

    public function destroy(FieldActivity $fieldActivity)
    {
        $fieldActivity->delete();
        return redirect()->route('field-activities.index')->with('success', 'Field activity deleted successfully.');
    }

    public function getByField($fieldId)
    {
        $activities = FieldActivity::with(['employee'])
            ->where('field_id', $fieldId)
            ->latest('activity_date')
            ->get();
        
        return response()->json($activities);
    }
}
