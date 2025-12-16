<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Models\Insemination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InseminationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Insemination::with(['cow', 'user']);
        
        // Filter by cow if provided
        if ($request->has('cow_id')) {
            $query->where('cow_id', $request->cow_id);
        }
        
        // Filter by inseminator if provided
        if ($request->has('inseminator')) {
            $query->where('inseminator', 'like', '%' . $request->inseminator . '%');
        }
        
        // Filter by date if provided
        if ($request->has('insemination_date')) {
            $query->whereDate('insemination_date', $request->insemination_date);
        }
        
        // Filter by date range if provided
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('insemination_date', [$request->start_date, $request->end_date]);
        }
        
        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $inseminations = $query->latest('insemination_date')->paginate(15);
        
        return view('inseminations.index', compact('inseminations'));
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
        
        if ($request->has('cow_id')) {
            $selectedCow = Cow::findOrFail($request->cow_id);
        }
        
        return view('inseminations.create', compact('cows', 'selectedCow'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'insemination_date' => 'required|date',
            'semen_type' => 'required|string|max:255',
            'bull_name' => 'nullable|string|max:255',
            'bull_breed' => 'nullable|string|max:255',
            'straw_batch_number' => 'nullable|string|max:255',
            'inseminator' => 'nullable|string|max:255',
            'insemination_cost' => 'nullable|numeric|min:0',
            'expected_pregnancy_check_date' => 'nullable|date|after:insemination_date',
            'expected_calving_date' => 'nullable|date|after:insemination_date',
            'status' => 'required|in:pending,successful,failed',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $validated['user_id'] = Auth::id();
        
        $insemination = Insemination::create($validated);
        
        return redirect()->route('inseminations.show', $insemination)
            ->with('success', 'Insemination record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Insemination $insemination)
    {
        $insemination->load(['cow', 'user']);
        
        return view('inseminations.show', compact('insemination'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Insemination $insemination)
    {
        $cows = Cow::where('status', 'active')
            ->where('gender', 'female')
            ->orderBy('tag_id')
            ->get();
        
        return view('inseminations.edit', compact('insemination', 'cows'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Insemination $insemination)
    {
        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'insemination_date' => 'required|date',
            'semen_type' => 'required|string|max:255',
            'bull_name' => 'nullable|string|max:255',
            'bull_breed' => 'nullable|string|max:255',
            'straw_batch_number' => 'nullable|string|max:255',
            'inseminator' => 'nullable|string|max:255',
            'insemination_cost' => 'nullable|numeric|min:0',
            'expected_pregnancy_check_date' => 'nullable|date|after:insemination_date',
            'expected_calving_date' => 'nullable|date|after:insemination_date',
            'status' => 'required|in:pending,successful,failed',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $insemination->update($validated);
        
        return redirect()->route('inseminations.show', $insemination)
            ->with('success', 'Insemination record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Insemination $insemination)
    {
        $insemination->delete();
        
        return redirect()->route('inseminations.index')
            ->with('success', 'Insemination record deleted successfully.');
    }
}
