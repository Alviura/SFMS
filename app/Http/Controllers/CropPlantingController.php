<?php

namespace App\Http\Controllers;

use App\Models\CropPlanting;
use App\Models\Field;
use App\Models\Crop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CropPlantingController extends Controller
{
    public function index()
    {
        $plantings = CropPlanting::with(['field', 'crop'])->latest()->paginate(10);
        return view('crop-plantings.index', compact('plantings'));
    }

    public function create()
    {
        $fields = Field::where('status', 'active')->get();
        $crops = Crop::where('status', 'active')->get();
        return view('crop-plantings.create', compact('fields', 'crops'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
            'crop_id' => 'required|exists:crops,id',
            'planting_date' => 'required|date',
            'area_planted' => 'required|numeric|min:0',
            'seed_quantity' => 'nullable|numeric|min:0',
            'seed_unit' => 'nullable|string|max:50',
            'seed_variety' => 'nullable|string|max:255',
            'seeding_rate' => 'nullable|numeric|min:0',
            'expected_harvest_date' => 'nullable|date|after:planting_date',
            'status' => 'required|in:planned,active,harvested,failed,abandoned'
        ]);

        // Map form field names to database column names
        $data = $request->all();
        $data['planted_area'] = $data['area_planted'] ?? null;
        $data['user_id'] = Auth::id();
        
        // Generate unique planting ID
        $data['planting_id'] = $this->generatePlantingId();
        
        // Remove the form field name to avoid confusion
        unset($data['area_planted']);

        CropPlanting::create($data);

        return redirect()->route('crop-plantings.index')->with('success', 'Crop planting recorded successfully.');
    }

    public function show(CropPlanting $cropPlanting)
    {
        $cropPlanting->load(['field', 'crop', 'user']);
        return view('crop-plantings.show', compact('cropPlanting'));
    }

    public function edit(CropPlanting $cropPlanting)
    {
        $fields = Field::where('status', 'active')->get();
        $crops = Crop::where('status', 'active')->get();
        return view('crop-plantings.edit', compact('cropPlanting', 'fields', 'crops'));
    }

    public function update(Request $request, CropPlanting $cropPlanting)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
            'crop_id' => 'required|exists:crops,id',
            'planting_date' => 'required|date',
            'area_planted' => 'required|numeric|min:0',
            'seed_quantity' => 'nullable|numeric|min:0',
            'seed_unit' => 'nullable|string|max:50',
            'seed_variety' => 'nullable|string|max:255',
            'seeding_rate' => 'nullable|numeric|min:0',
            'expected_harvest_date' => 'nullable|date|after:planting_date',
            'status' => 'required|in:planned,active,harvested,failed,abandoned'
        ]);

        // Map form field names to database column names
        $data = $request->all();
        $data['planted_area'] = $data['area_planted'] ?? null;
        
        // Remove the form field name to avoid confusion
        unset($data['area_planted']);

        $cropPlanting->update($data);

        return redirect()->route('crop-plantings.show', $cropPlanting)->with('success', 'Crop planting updated successfully.');
    }

    public function destroy(CropPlanting $cropPlanting)
    {
        $cropPlanting->delete();
        return redirect()->route('crop-plantings.index')->with('success', 'Crop planting deleted successfully.');
    }

    /**
     * Generate a unique planting ID
     *
     * @return string
     */
    private function generatePlantingId()
    {
        $prefix = 'PLT';
        $year = date('Y');
        $month = date('m');
        
        // Find the next sequential number for this month
        $latestPlanting = CropPlanting::where('planting_id', 'like', $prefix . $year . $month . '%')
                                    ->orderBy('planting_id', 'desc')
                                    ->first();
        
        if ($latestPlanting) {
            $lastNumber = (int) substr($latestPlanting->planting_id, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        return $prefix . $year . $month . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
