<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Models\WeightRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WeightRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = WeightRecord::with(['cow', 'user']);
        
        // Filter by cow if provided
        if ($request->has('cow_id')) {
            $query->where('cow_id', $request->cow_id);
        }
        
        $weightRecords = $query->latest('record_date')->paginate(15);
        
        return view('weight-records.index', compact('weightRecords'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $cows = Cow::where('status', 'active')->orderBy('tag_id')->get();
        $selectedCow = null;
        
        if ($request->has('cow_id')) {
            $selectedCow = Cow::findOrFail($request->cow_id);
        }
        
        return view('weight-records.create', compact('cows', 'selectedCow'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'weight' => 'required|numeric|min:0',
            'record_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $validated['user_id'] = Auth::id();
        
        $weightRecord = WeightRecord::create($validated);
        
        // Update the cow's current weight
        $cow = Cow::find($request->cow_id);
        $cow->current_weight = $request->weight;
        $cow->save();
        
        return redirect()->route('weight-records.show', $weightRecord)
            ->with('success', 'Weight record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(WeightRecord $weightRecord)
    {
        $weightRecord->load(['cow', 'user']);
        
        return view('weight-records.show', compact('weightRecord'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WeightRecord $weightRecord)
    {
        $cows = Cow::where('status', 'active')->orderBy('tag_id')->get();
        
        return view('weight-records.edit', compact('weightRecord', 'cows'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WeightRecord $weightRecord)
    {
        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'weight' => 'required|numeric|min:0',
            'record_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $weightRecord->update($validated);
        
        // Update the cow's current weight if this is the latest weight record
        $latestRecord = WeightRecord::where('cow_id', $request->cow_id)
            ->latest('record_date')
            ->first();
            
        if ($latestRecord && $latestRecord->id === $weightRecord->id) {
            $cow = Cow::find($request->cow_id);
            $cow->current_weight = $request->weight;
            $cow->save();
        }
        
        return redirect()->route('weight-records.show', $weightRecord)
            ->with('success', 'Weight record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WeightRecord $weightRecord)
    {
        $cowId = $weightRecord->cow_id;
        $weightRecord->delete();
        
        // Update the cow's current weight to the latest available weight record
        $latestRecord = WeightRecord::where('cow_id', $cowId)
            ->latest('record_date')
            ->first();
            
        if ($latestRecord) {
            $cow = Cow::find($cowId);
            $cow->current_weight = $latestRecord->weight;
            $cow->save();
        }
        
        return redirect()->route('weight-records.index')
            ->with('success', 'Weight record deleted successfully.');
    }
}
