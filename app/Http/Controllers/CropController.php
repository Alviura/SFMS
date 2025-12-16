<?php

namespace App\Http\Controllers;

use App\Models\Crop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CropController extends Controller
{
    public function index()
    {
        $crops = Crop::with('user')->paginate(10);
        return view('crops.index', compact('crops'));
    }

    public function create()
    {
        return view('crops.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'crop_name' => 'required|string|max:255',
            'scientific_name' => 'nullable|string|max:255',
            'category' => 'required|in:cereal,legume,vegetable,fruit,root,tuber,forage,fiber,oil,sugar,other',
            'type' => 'nullable|in:annual,perennial,biennial',
            'growing_period_days' => 'nullable|integer|min:1|max:365',
            'description' => 'nullable|string',
            'planting_instructions' => 'nullable|string',
            'harvesting_instructions' => 'nullable|string'
        ]);

        $crop = new Crop();
        $crop->crop_id = 'CROP-' . strtoupper(uniqid());
        $crop->name = $request->crop_name;  // Database has 'name' not 'crop_name'
        $crop->scientific_name = $request->scientific_name;
        $crop->category = $request->category;
        $crop->type = $request->type ?? 'annual';
        $crop->description = $request->description;
        $crop->planting_instructions = $request->planting_instructions;
        $crop->harvesting_instructions = $request->harvesting_instructions;
        
        // Map growing period to min/max if provided
        if ($request->growing_period_days) {
            $crop->growing_days_min = $request->growing_period_days;
            $crop->growing_days_max = $request->growing_period_days;
        }
        
        $crop->user_id = Auth::id(); // Database has 'user_id' not 'created_by'
        $crop->save();

        return redirect()->route('crops.index')->with('success', 'Crop added successfully.');
    }

    public function show(Crop $crop)
    {
        $crop->load(['user']);
        return view('crops.show', compact('crop'));
    }

    public function edit(Crop $crop)
    {
        return view('crops.edit', compact('crop'));
    }

    public function update(Request $request, Crop $crop)
    {
        $request->validate([
            'crop_name' => 'required|string|max:255',
            'scientific_name' => 'nullable|string|max:255',
            'category' => 'required|in:cereal,legume,vegetable,fruit,root,tuber,forage,fiber,oil,sugar,other',
            'type' => 'nullable|in:annual,perennial,biennial',
            'growing_period_days' => 'nullable|integer|min:1|max:365',
            'description' => 'nullable|string',
            'planting_instructions' => 'nullable|string',
            'harvesting_instructions' => 'nullable|string'
        ]);

        $updateData = [
            'name' => $request->crop_name,
            'scientific_name' => $request->scientific_name,
            'category' => $request->category,
            'type' => $request->type ?? 'annual',
            'description' => $request->description,
            'planting_instructions' => $request->planting_instructions,
            'harvesting_instructions' => $request->harvesting_instructions
        ];

        // Map growing period to min/max if provided
        if ($request->growing_period_days) {
            $updateData['growing_days_min'] = $request->growing_period_days;
            $updateData['growing_days_max'] = $request->growing_period_days;
        }

        $crop->update($updateData);

        return redirect()->route('crops.show', $crop)->with('success', 'Crop updated successfully.');
    }

    public function destroy(Crop $crop)
    {
        $crop->delete();
        return redirect()->route('crops.index')->with('success', 'Crop deleted successfully.');
    }
}
