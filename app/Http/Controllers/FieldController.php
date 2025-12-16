<?php

namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FieldController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fields = Field::orderBy('created_at', 'desc')->paginate(15);
        return view('fields.index', compact('fields'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('fields.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'field_name' => 'required|string|max:255',
            'field_number' => 'nullable|string|max:50',
            'location' => 'nullable|string|max:255',
            'size_acres' => 'nullable|numeric|min:0',
            'soil_type' => 'nullable|string|max:100',
            'ph_level' => 'nullable|numeric|min:0|max:14',
            'irrigation_type' => 'nullable|string|max:100',
            'field_status' => 'required|in:active,inactive,fallow,under_preparation',
            'notes' => 'nullable|string',
            'description' => 'nullable|string',
            'elevation' => 'nullable|numeric|min:0'
        ]);

        // Generate field_id if not provided
        $fieldId = $request->field_number;
        if (empty($fieldId)) {
            $fieldId = 'F' . str_pad(Field::count() + 1, 3, '0', STR_PAD_LEFT);
        }

        // Map form fields to model fields
        $data = [
            'field_id' => $fieldId,               // Map field_number to field_id
            'name' => $request->field_name,       // Map field_name to name
            'size' => $request->size_acres ?: 0,  // Map size_acres to size (default 0)
            'size_unit' => 'acre',                // Set default unit
            'status' => $request->field_status,   // Map field_status to status
            'location' => $request->location,
            'soil_type' => $request->soil_type,
            'ph_level' => $request->ph_level,
            'irrigation_type' => $request->irrigation_type ?: 'none', // Default to 'none' if empty
            'notes' => $request->notes,
            'user_id' => Auth::id(),              // Map to user_id instead of created_by
        ];

        // Add optional fields if present
        if ($request->has('description')) {
            $data['notes'] = $request->description . ($request->notes ? "\n\nAdditional Notes:\n" . $request->notes : '');
        }

        Field::create($data);

        return redirect('farming/fields')
            ->with('success', 'Field created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Field $field)
    {
        // Load the field with necessary relationships
        $field->load(['user', 'cropPlantings.crop', 'fieldActivities']);
        
        // Get current plantings (active plantings)
        $currentPlantings = $field->cropPlantings()->where('status', 'active')->with('crop')->get();
        
        // Get recent activities
        $activities = $field->fieldActivities()->orderBy('activity_date', 'desc')->limit(10)->get();
        
        // Get total plantings count
        $totalPlantings = $field->cropPlantings()->count();

        return view('fields.show', compact('field', 'currentPlantings', 'activities', 'totalPlantings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Field $field)
    {
        return view('fields.edit', compact('field'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Field $field)
    {
        try {
            $validatedData = $request->validate([
                'field_name' => 'required|string|max:255',
                'field_code' => 'nullable|string|max:50',
                'area_hectares' => 'nullable|numeric|min:0',
                'status' => 'required|in:active,inactive,fallow,under_preparation',
                'soil_type' => 'nullable|string|max:100',
                'water_source' => 'nullable|string|max:100',
                'gps_coordinates' => 'nullable|string|max:255',
                'notes' => 'nullable|string'
            ]);

            // Map form fields to model fields to match edit form
            $data = [
                'field_id' => $request->field_code ?: $field->field_id, // Map field_code to field_id
                'name' => $request->field_name,       // Map field_name to name
                'size' => $request->area_hectares ?: $field->size, // Map area_hectares to size
                'size_unit' => 'hectare',             // Set unit to hectare (matching the form)
                'status' => $request->status,         // Direct mapping
                'soil_type' => $request->soil_type,
                'irrigation_type' => $request->water_source ?: 'none', // Map water_source to irrigation_type
                'coordinates' => $request->gps_coordinates, // Map gps_coordinates to coordinates
                'notes' => $request->notes,
            ];

            $field->update($data);

            // Handle AJAX requests
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Field updated successfully!',
                    'redirect_url' => url('farming/fields/' . $field->id)
                ]);
            }

            return redirect('farming/fields/' . $field->id)
                ->with('success', 'Field updated successfully!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred while updating the field: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->withErrors(['error' => 'An error occurred while updating the field.'])
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Field $field)
    {
        $field->delete();

        return redirect('farming/fields')
            ->with('success', 'Field deleted successfully.');
    }

    /**
     * Get active fields for API
     */
    public function getActiveFields()
    {
        $fields = Field::where('status', 'active')
            ->select('id', 'name', 'field_id', 'size')
            ->get();

        return response()->json($fields);
    }

    /**
     * Display field utilization report
     */
    public function utilizationReport()
    {
        $totalFields = Field::count();
        $activeFields = Field::where('status', 'active')->count();
        $fallowFields = Field::where('status', 'fallow')->count();
        $totalAcreage = Field::sum('size');
        
        $fieldsByStatus = Field::selectRaw('status, COUNT(*) as count, SUM(size) as total_acres')
            ->groupBy('status')
            ->get();
            
        $soilTypeStats = Field::selectRaw('soil_type, COUNT(*) as count, SUM(size) as total_acres')
            ->whereNotNull('soil_type')
            ->groupBy('soil_type')
            ->get();

        return view('fields.utilization-report', compact(
            'totalFields', 
            'activeFields', 
            'fallowFields',
            'totalAcreage',
            'fieldsByStatus',
            'soilTypeStats'
        ));
    }
}
