<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use App\Models\HealthRecord;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HealthRecordController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = HealthRecord::with('cow', 'user');
        
        // Filter by cow
        if ($request->filled('cow_id')) {
            $query->where('cow_id', $request->cow_id);
        }
        
        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('record_date', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('record_date', '<=', $request->date_to);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by diagnosis
        if ($request->filled('diagnosis')) {
            $query->where('diagnosis', 'like', '%' . $request->diagnosis . '%');
        }
        
        // Filter by treatment
        if ($request->filled('treatment')) {
            $query->where('treatment', 'like', '%' . $request->treatment . '%');
        }
        
        // Filter by user (veterinarian)
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        // Filter by cost range
        if ($request->filled('cost_min')) {
            $query->where('cost', '>=', $request->cost_min);
        }
        
        if ($request->filled('cost_max')) {
            $query->where('cost', '<=', $request->cost_max);
        }
        
        // Search in multiple fields
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('diagnosis', 'like', '%' . $searchTerm . '%')
                  ->orWhere('treatment', 'like', '%' . $searchTerm . '%')
                  ->orWhere('notes', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('cow', function($cowQuery) use ($searchTerm) {
                      $cowQuery->where('tag_id', 'like', '%' . $searchTerm . '%')
                              ->orWhere('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        
        // Sort results
        $sortField = $request->filled('sort') ? $request->sort : 'id';
        $sortDirection = $request->filled('direction') ? $request->direction : 'desc';
        $query->orderBy($sortField, $sortDirection);
        
        // Paginate with more options
        $perPage = $request->filled('per_page') ? (int)$request->per_page : 15;
        $healthRecords = $query->paginate($perPage)->appends($request->except('page'));
        
        // Get all cows and users for filter dropdowns
        $cows = Cow::where('status', 'active')->orderBy('tag_id', 'asc')->get();
        $users = User::whereIn('role', ['admin', 'veterinarian', 'farm_manager'])->orderBy('name', 'asc')->get();
        
        return view('health-records.index', compact('healthRecords', 'cows', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $cows = Cow::where('status', 'active')->orderBy('tag_id', 'asc')->get();
        return view('health-records.create', compact('cows'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'record_date' => 'required|date',
            'symptoms' => 'required|string',
            'diagnosis' => 'required|string',
            'treatment' => 'required|string',
            'notes' => 'nullable|string',
            'status' => 'required|string|in:active,resolved',
            'follow_up_date' => 'nullable|date',
            'cost' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('health-records', 'public');
            $validated['image_path'] = $imagePath;
        }

        $validated['user_id'] = Auth::id();
        $validated['record_type'] = 'Treatment'; // Set a default record_type
        
        $healthRecord = HealthRecord::create($validated);

        return redirect()->route('health-records.show', $healthRecord)
            ->with('success', 'Health record created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\HealthRecord  $healthRecord
     * @return \Illuminate\Http\Response
     */
    public function show(HealthRecord $healthRecord)
    {
        return view('health-records.show', compact('healthRecord'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\HealthRecord  $healthRecord
     * @return \Illuminate\Http\Response
     */
    public function edit(HealthRecord $healthRecord)
    {
        $cows = Cow::where('status', 'active')->orderBy('tag_id', 'asc')->get();
        return view('health-records.edit', compact('healthRecord', 'cows'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\HealthRecord  $healthRecord
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, HealthRecord $healthRecord)
    {
        $validated = $request->validate([
            'cow_id' => 'required|exists:cows,id',
            'record_date' => 'required|date',
            'symptoms' => 'required|string',
            'diagnosis' => 'required|string',
            'treatment' => 'required|string',
            'notes' => 'nullable|string',
            'status' => 'required|string|in:active,resolved',
            'follow_up_date' => 'nullable|date',
            'cost' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($healthRecord->image_path) {
                Storage::disk('public')->delete($healthRecord->image_path);
            }
            
            $imagePath = $request->file('image')->store('health-records', 'public');
            $validated['image_path'] = $imagePath;
        }

        // Preserve the record_type when updating
        $validated['record_type'] = $healthRecord->record_type;
        
        $healthRecord->update($validated);

        return redirect()->route('health-records.show', $healthRecord)
            ->with('success', 'Health record updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\HealthRecord  $healthRecord
     * @return \Illuminate\Http\Response
     */
    public function destroy(HealthRecord $healthRecord)
    {
        // Delete image if it exists
        if ($healthRecord->image_path) {
            Storage::disk('public')->delete($healthRecord->image_path);
        }
        
        $healthRecord->delete();

        return redirect()->route('health-records.index')
            ->with('success', 'Health record deleted successfully.');
    }
}
