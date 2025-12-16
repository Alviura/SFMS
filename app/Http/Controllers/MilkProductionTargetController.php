<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Models\MilkProductionTarget;
use Illuminate\Http\Request;

class MilkProductionTargetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
        return view('milk-production-targets.create', compact('cows', 'selectedCow'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'morning_target' => 'required|numeric|min:0',
            'afternoon_target' => 'required|numeric|min:0',
            'evening_target' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $validated['total_daily_target'] = $validated['morning_target'] + $validated['afternoon_target'] + $validated['evening_target'];

        MilkProductionTarget::create($validated);

        return redirect()->route('cows.show', $validated['cow_id'])
            ->with('success', 'Milk production target set successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MilkProductionTarget $milkProductionTarget)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MilkProductionTarget $milkProductionTarget)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MilkProductionTarget $milkProductionTarget)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MilkProductionTarget $milkProductionTarget)
    {
        //
    }
}
