<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Models\Vaccination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VaccinationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Vaccination::with(['cow', 'user']);
        
        // Filter by cow if provided
        if ($request->filled('cow_id')) {
            $query->where('cow_id', $request->cow_id);
        }
        
        // Filter by vaccine type if provided
        if ($request->filled('vaccine_type')) {
            $query->where('vaccine_type', 'like', '%' . $request->vaccine_type . '%');
        }
        
        // Filter by administered_by if provided
        if ($request->filled('administered_by')) {
            $query->where('administered_by', 'like', '%' . $request->administered_by . '%');
        }
        
        // Filter by date if provided
        if ($request->filled('vaccination_date')) {
            $query->whereDate('vaccination_date', $request->vaccination_date);
        }
        
        // Filter by date range if provided
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('vaccination_date', [$request->start_date, $request->end_date]);
        } elseif ($request->filled('start_date')) {
            $query->whereDate('vaccination_date', '>=', $request->start_date);
        } elseif ($request->filled('end_date')) {
            $query->whereDate('vaccination_date', '<=', $request->end_date);
        }
        
        // General search across multiple fields
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('vaccine_name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('vaccine_type', 'like', '%' . $searchTerm . '%')
                  ->orWhere('batch_number', 'like', '%' . $searchTerm . '%')
                  ->orWhere('administered_by', 'like', '%' . $searchTerm . '%')
                  ->orWhere('notes', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('cow', function($query) use ($searchTerm) {
                      $query->where('tag_id', 'like', '%' . $searchTerm . '%')
                            ->orWhere('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        
        // Set the number of items per page
        $perPage = $request->input('per_page', 15);
        
        $vaccinations = $query->latest('vaccination_date')->paginate($perPage);
        
        // Append all query parameters to pagination links
        $vaccinations->appends($request->except('page'));
        
        return view('vaccinations.index', compact('vaccinations'));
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
        
        return view('vaccinations.create', compact('cows', 'selectedCow'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'vaccine_type' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'vaccination_date' => 'required|date',
            'next_vaccination_date' => 'nullable|date|after:vaccination_date',
            'administered_by' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);
        
        $validated['user_id'] = Auth::id();
        
        // Set vaccine_name to be the same as vaccine_type if not provided
        $validated['vaccine_name'] = $request->input('vaccine_name', $request->input('vaccine_type'));
        
        $vaccination = Vaccination::create($validated);
        
        return redirect()->route('vaccinations.show', $vaccination)
            ->with('success', 'Vaccination record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vaccination $vaccination)
    {
        $vaccination->load(['cow', 'user']);
        
        return view('vaccinations.show', compact('vaccination'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vaccination $vaccination)
    {
        $cows = Cow::where('status', 'active')->orderBy('tag_id')->get();
        
        return view('vaccinations.edit', compact('vaccination', 'cows'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vaccination $vaccination)
    {
        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'vaccine_type' => 'required|string|max:255',
            'dosage' => 'required|string|max:255',
            'vaccination_date' => 'required|date',
            'next_vaccination_date' => 'nullable|date|after:vaccination_date',
            'administered_by' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'expiry_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);
        
        // Set vaccine_name to be the same as vaccine_type if not provided
        $validated['vaccine_name'] = $request->input('vaccine_name', $request->input('vaccine_type'));
        
        $vaccination->update($validated);
        
        return redirect()->route('vaccinations.show', $vaccination)
            ->with('success', 'Vaccination record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vaccination $vaccination)
    {
        $vaccination->delete();
        
        return redirect()->route('vaccinations.index')
            ->with('success', 'Vaccination record deleted successfully.');
    }
}
