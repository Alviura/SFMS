<?php

namespace App\Http\Controllers;

use App\Models\FieldHarvest;
use App\Models\Field;
use App\Models\Crop;
use App\Models\CropPlanting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FieldHarvestController extends Controller
{
    public function index()
    {
        $harvests = FieldHarvest::with(['field', 'cropPlanting.crop'])->latest()->paginate(10);
        return view('field-harvests.index', compact('harvests'));
    }

    public function create()
    {
        $fields = Field::where('status', 'active')->get();
        $crops = Crop::whereIn('status', ['mature', 'ready'])->get();
        
        // Load crop plantings that are ready for harvest
        $cropPlantings = CropPlanting::with(['crop', 'field'])
            ->where('status', 'active')
            ->whereHas('field', function($query) {
                $query->where('status', 'active');
            })
            ->whereNotNull('expected_harvest_date')
            ->where('expected_harvest_date', '<=', now()->addDays(30)) // Include plantings expected to harvest within 30 days
            ->latest('planting_date')
            ->get();
            
        return view('field-harvests.create', compact('fields', 'crops', 'cropPlantings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
            'crop_planting_id' => 'required|exists:crop_plantings,id',
            'harvest_date' => 'required|date',
            'total_yield' => 'required|numeric|min:0',
            'yield_unit' => 'required|in:kg,tons,pounds,bushels,sacks',
            'quality_grade' => 'nullable|in:A,B,C,D',
            'storage_location' => 'nullable|string|max:255',
            'harvested_area' => 'required|numeric|min:0',
            'moisture_content' => 'nullable|numeric|min:0|max:100',
            'labor_cost' => 'nullable|numeric|min:0',
            'equipment_cost' => 'nullable|numeric|min:0',
            'transport_cost' => 'nullable|numeric|min:0',
            'other_costs' => 'nullable|numeric|min:0'
        ]);

        // Map quality grades to database values
        $qualityMapping = [
            'A' => 'excellent',
            'B' => 'good',
            'C' => 'average',
            'D' => 'poor'
        ];
        
        $quality = $request->quality_grade ? $qualityMapping[$request->quality_grade] : 'good';

        // Get the crop from the planting
        $cropPlanting = CropPlanting::with('crop')->findOrFail($request->crop_planting_id);

        $harvest = new FieldHarvest();
        $harvest->field_id = $request->field_id;
        $harvest->crop_planting_id = $request->crop_planting_id;
        $harvest->crop_id = $cropPlanting->crop_id; // Set crop_id from the planting
        $harvest->harvest_date = $request->harvest_date;
        $harvest->quantity = $request->total_yield;
        $harvest->unit = $request->yield_unit;
        $harvest->area_harvested = $request->harvested_area;
        $harvest->area_unit = 'acre'; // Default unit
        $harvest->quality = $quality;
        $harvest->moisture_content = $request->moisture_content;
        $harvest->storage_location = $request->storage_location;
        $harvest->labor_cost = $request->labor_cost;
        $harvest->equipment_cost = $request->equipment_cost;
        $harvest->transport_cost = $request->transport_cost;
        $harvest->other_costs = $request->other_costs;
        $harvest->price_per_unit = $request->market_price_per_unit;
        $harvest->buyer = $request->buyer;
        $harvest->status = 'stored'; // Default status
        $harvest->notes = $request->notes;
        $harvest->user_id = Auth::id();
        $harvest->save();

        return redirect()->route('field-harvests.index')->with('success', 'Harvest record created successfully.');
    }

    public function show(FieldHarvest $fieldHarvest)
    {
        $fieldHarvest->load(['field', 'cropPlanting.crop', 'user']);
        $harvest = $fieldHarvest; // Rename variable to match what the view expects
        return view('field-harvests.show', compact('harvest'));
    }

    public function edit(FieldHarvest $fieldHarvest)
    {
        $fieldHarvest->load(['field', 'cropPlanting.crop', 'user']);
        $fields = Field::all(); // Get all fields for editing
        $crops = Crop::all(); // Get all crops for editing
        return view('field-harvests.edit', compact('fieldHarvest', 'fields', 'crops'));
    }

    public function update(Request $request, FieldHarvest $fieldHarvest)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
            'crop_id' => 'required|exists:crops,id',
            'harvest_date' => 'required|date',
            'quantity_harvested' => 'required|numeric|min:0',
            'unit' => 'required|in:kg,tons,pounds,bushels,sacks',
            'quality_grade' => 'nullable|in:A,B,C,D',
            'storage_location' => 'nullable|string|max:255',
            'market_price_per_unit' => 'nullable|numeric|min:0',
            'harvested_area' => 'required|numeric|min:0',
            'moisture_content' => 'nullable|numeric|min:0|max:100',
            'labor_cost' => 'nullable|numeric|min:0',
            'equipment_cost' => 'nullable|numeric|min:0',
            'transport_cost' => 'nullable|numeric|min:0',
            'other_costs' => 'nullable|numeric|min:0'
        ]);

        // Map quality grades to database values
        $qualityMapping = [
            'A' => 'excellent',
            'B' => 'good',
            'C' => 'average',
            'D' => 'poor'
        ];
        
        $quality = $request->quality_grade ? $qualityMapping[$request->quality_grade] : null;

        $fieldHarvest->update([
            'field_id' => $request->field_id,
            'crop_id' => $request->crop_id,
            'harvest_date' => $request->harvest_date,
            'quantity' => $request->quantity_harvested,
            'unit' => $request->unit,
            'area_harvested' => $request->harvested_area,
            'quality' => $quality,
            'moisture_content' => $request->moisture_content,
            'storage_location' => $request->storage_location,
            'price_per_unit' => $request->market_price_per_unit,
            'labor_cost' => $request->labor_cost,
            'equipment_cost' => $request->equipment_cost,
            'transport_cost' => $request->transport_cost,
            'other_costs' => $request->other_costs,
            'total_value' => $request->quantity_harvested * ($request->market_price_per_unit ?? 0),
            'notes' => $request->notes,
        ]);

        return redirect()->route('field-harvests.show', $fieldHarvest)->with('success', 'Harvest record updated successfully.');
    }

    public function destroy(FieldHarvest $fieldHarvest)
    {
        $fieldHarvest->delete();
        return redirect()->route('field-harvests.index')->with('success', 'Harvest record deleted successfully.');
    }
}
