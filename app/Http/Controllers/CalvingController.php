<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Models\Calving;
use App\Models\Insemination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CalvingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Calving::with(['dam', 'user', 'insemination']);
        
        // Filter by cow if provided
        if ($request->has('dam_id')) {
            $query->where('dam_id', $request->dam_id);
        }
        
        // Filter by date if provided
        if ($request->has('calving_date')) {
            $query->whereDate('calving_date', $request->calving_date);
        }
        
        // Filter by date range if provided
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('calving_date', [$request->start_date, $request->end_date]);
        }
        
        // Filter by calf gender if provided
        if ($request->has('calf_gender')) {
            $query->where('calf_gender', $request->calf_gender);
        }
        
        // Filter by calving status if provided
        if ($request->has('calving_status')) {
            $query->where('calving_status', $request->calving_status);
        }
        
        $calvings = $query->latest('calving_date')->paginate(15);
        
        return view('calvings.index', compact('calvings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $cows = Cow::where('status', 'active')
            ->where('gender', 'female')
            ->orderBy('tag_id')
            ->get();
            
        $selectedCow = null;
        $insemination = null;
        
        if ($request->has('dam_id')) {
            $selectedCow = Cow::findOrFail($request->dam_id);
        }
        
        if ($request->has('insemination_id')) {
            $insemination = Insemination::findOrFail($request->insemination_id);
            $selectedCow = $insemination->cow;
        }
        
        return view('calvings.create', compact('cows', 'selectedCow', 'insemination'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'dam_id' => 'required|exists:cows,id',
            'insemination_id' => 'nullable|exists:inseminations,id',
            'calving_date' => 'required|date',
            'calving_status' => 'required|in:normal,assisted,complicated',
            'calf_tag_id' => 'required|string|max:255',
            'calf_gender' => 'required|in:male,female',
            'calf_weight' => 'nullable|numeric|min:0',
            'calf_status' => 'required|in:alive,stillborn,died_after_birth',
            'assisted_by' => 'nullable|string|max:255',
            'complications' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $validated['user_id'] = Auth::id();
        
        $calving = Calving::create($validated);
        
        // If this calving is linked to an insemination, update the insemination status
        if ($request->has('insemination_id') && $request->insemination_id) {
            $insemination = Insemination::find($request->insemination_id);
            if ($insemination) {
                $insemination->status = 'successful';
                $insemination->save();
            }
        }
        
        // If calf is alive, create a new cow record for the calf
        if ($request->calf_status == 'alive') {
            $mother = Cow::find($request->dam_id);
            
            $calf = new Cow([
                'tag_id' => $request->calf_tag_id,
                'name' => $request->calf_tag_id, // Default name to tag_id
                'gender' => $request->calf_gender,
                'breed' => $mother->breed,
                'date_of_birth' => $request->calving_date,
                'weight_at_birth' => $request->calf_weight,
                'status' => 'active',
                'source' => 'farm_bred',
                'dam_id' => $request->dam_id,
                'notes' => 'Automatically created from calving record #' . $calving->id,
                'photo' => 'images/default-cow.jpg', // Default photo
            ]);
            
            $calf->save();
        }
        
        return redirect()->route('calvings.show', $calving)
            ->with('success', 'Calving record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Calving $calving)
    {
        $calving->load(['dam', 'user', 'insemination']);
        
        // Check if there's a calf record created from this calving
        $calf = null;
        if ($calving->calf_status == 'alive') {
            $calf = Cow::where('tag_id', $calving->calf_tag_id)
                ->where('date_of_birth', $calving->calving_date)
                ->where('dam_id', $calving->dam_id)
                ->first();
        }
        
        return view('calvings.show', compact('calving', 'calf'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Calving $calving)
    {
        $cows = Cow::where('status', 'active')
            ->where('gender', 'female')
            ->orderBy('tag_id')
            ->get();
            
        $inseminations = Insemination::where('cow_id', $calving->dam_id)
            ->where('status', 'successful')
            ->get();
        
        return view('calvings.edit', compact('calving', 'cows', 'inseminations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Calving $calving)
    {
        // Find the existing calf record based on the current calving's calf_tag_id
        $existingCalf = Cow::where('tag_id', $calving->calf_tag_id)->first();

        $validated = $request->validate([
            'dam_id' => 'required|exists:cows,id',
            'insemination_id' => 'nullable|exists:inseminations,id',
            'calving_date' => 'required|date',
            'calving_status' => 'required|in:normal,assisted,complicated',
            'calf_tag_id' => [
                'required',
                'string',
                'max:255',
                // Check uniqueness in calvings table, excluding current record
                Rule::unique('calvings', 'calf_tag_id')->ignore($calving->id),
                // Also check uniqueness in cows table, excluding existing calf if any
                Rule::unique('cows', 'tag_id')->ignore($existingCalf ? $existingCalf->id : null),
            ],
            'calf_gender' => 'required|in:male,female',
            'calf_weight' => 'nullable|numeric|min:0',
            'calf_status' => 'required|in:alive,stillborn,died_after_birth',
            'assisted_by' => 'nullable|string|max:255',
            'total_cost' => 'nullable|numeric|min:0',
            'complications' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        // Update the calving record itself
        $calving->update($validated);

        // Now, manage the associated calf record based on status changes
        $mother = Cow::find($request->dam_id);

        // Case 1: Calf is now alive
        if ($request->calf_status === 'alive') {
            $calfData = [
                'tag_id' => $request->calf_tag_id,
                'name' => $request->calf_tag_id,
                'gender' => $request->calf_gender,
                'breed' => $mother->breed,
                'date_of_birth' => $request->calving_date,
                'weight_at_birth' => $request->calf_weight,
                'status' => 'active',
                'source' => 'farm_bred',
                'dam_id' => $request->dam_id,
                'notes' => $existingCalf
                    ? ($existingCalf->notes ? $existingCalf->notes . "\n" : '') . 'Updated from calving #' . $calving->id
                    : 'Automatically created from calving record #' . $calving->id,
                'photo' => 'images/default-cow.jpg',
            ];

            if ($existingCalf) {
                // Update the existing calf record
                $existingCalf->update($calfData);
            } else {
                // Create a new calf record
                Cow::create($calfData);
            }
        }
        // Case 2: Calf is no longer alive, but was before
        else if ($existingCalf) {
            $existingCalf->status = 'deceased'; // Or another appropriate status
            $existingCalf->notes = ($existingCalf->notes ? $existingCalf->notes . "\n" : '') .
                'Status updated due to calving record #' . $calving->id . ' update.';
            $existingCalf->save();
        }

        return redirect()->route('calvings.show', $calving)
            ->with('success', 'Calving record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Calving $calving)
    {
        $calving->delete();
        
        return redirect()->route('calvings.index')
            ->with('success', 'Calving record deleted successfully.');
    }
}
