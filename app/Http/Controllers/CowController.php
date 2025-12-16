<?php

namespace App\Http\Controllers;

use App\Models\Cow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CowController extends Controller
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
        $query = Cow::query();
        
        // Search by tag ID
        if ($request->has('tag_id') && !empty($request->tag_id)) {
            $query->where('tag_id', 'like', '%' . $request->tag_id . '%');
        }
        
        // Search by name
        if ($request->has('name') && !empty($request->name)) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }
        
        // Search by breed
        if ($request->has('breed') && !empty($request->breed)) {
            $query->where('breed', 'like', '%' . $request->breed . '%');
        }
        
        // Filter by gender
        if ($request->has('gender') && !empty($request->gender)) {
            $query->where('gender', $request->gender);
        }
        
        // Filter by status
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        // Filter by reproductive status
        if ($request->has('reproductive_status') && !empty($request->reproductive_status)) {
            $query->where('reproductive_status', $request->reproductive_status);
        }
        
        // Age range filter
        if ($request->has('min_age') && !empty($request->min_age)) {
            $maxDate = now()->subYears($request->min_age);
            $query->where('date_of_birth', '<=', $maxDate);
        }
        
        if ($request->has('max_age') && !empty($request->max_age)) {
            $minDate = now()->subYears($request->max_age + 1)->addDay();
            $query->where('date_of_birth', '>=', $minDate);
        }
        
        // Sort options
        $sortField = $request->sort_by ?? 'tag_id';
        $sortDirection = $request->sort_direction ?? 'asc';
        
        $allowedSortFields = ['tag_id', 'name', 'breed', 'date_of_birth', 'status', 'current_weight'];
        if (!in_array($sortField, $allowedSortFields)) {
            $sortField = 'tag_id';
        }
        
        $query->orderBy($sortField, $sortDirection);
        
        // Get unique breeds for filter dropdown
        $breeds = Cow::distinct()->pluck('breed')->sort();
        
        // Pagination
        $perPage = $request->per_page ?? 15;
        $allowedPerPage = [15, 25, 50, 100];
        if (!in_array($perPage, $allowedPerPage)) {
            $perPage = 15;
        }
        
        $cows = $query->paginate($perPage)->appends($request->except('page'));
        
        return view('cows.index', compact('cows', 'breeds'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('cows.create');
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
            'tag_id' => 'required|string|max:255|unique:cows',
            'name' => 'nullable|string|max:255',
            'breed' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string|in:male,female',
            'color' => 'nullable|string|max:255',
            'weight_at_birth' => 'nullable|numeric|min:0',
            'current_weight' => 'nullable|numeric|min:0',
            'status' => 'required|string|in:active,sold,deceased',
            'reproductive_status' => 'required_if:gender,female|nullable|string|in:open,pregnant,lactating,dry,heifer',
            'dam_id' => 'nullable|exists:cows,id',
            'sire_id' => 'nullable|exists:cows,id',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_from' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('cows', 'public');
            $validated['photo'] = $photoPath;
        }

        $validated['user_id'] = Auth::id();
        
        $cow = Cow::create($validated);

        return redirect()->route('cows.show', $cow)
            ->with('success', 'Cow created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Cow  $cow
     * @return \Illuminate\Http\Response
     */
    public function show(Cow $cow)
    {
        // Load related records
        $healthRecords = $cow->healthRecords()->orderBy('created_at', 'desc')->take(5)->get();
        
        // Aggregate milk records by date
        $milkRecords = $cow->milkRecords()
            ->orderBy('record_date', 'desc')
            ->get()
            ->groupBy(function($record) {
                return $record->record_date->format('Y-m-d');
            })
            ->map(function($dailyRecords) {
                $firstRecord = $dailyRecords->first();
                $morning = $dailyRecords->where('session', 'morning')->first();
                $afternoon = $dailyRecords->where('session', 'afternoon')->first();
                $evening = $dailyRecords->where('session', 'evening')->first();

                return (object)[
                    'record_date' => $firstRecord->record_date,
                    'morning_amount' => $morning ? $morning->quantity : 0,
                    'afternoon_amount' => $afternoon ? $afternoon->quantity : 0,
                    'evening_amount' => $evening ? $evening->quantity : 0,
                    'total_amount' => $dailyRecords->sum('quantity'),
                    'id' => $firstRecord->id, // For linking to a specific record
                ];
            })->take(5);
            
        $weightRecords = $cow->weightRecords()->orderBy('created_at', 'desc')->take(5)->get();
        $vaccinations = $cow->vaccinations()->orderBy('created_at', 'desc')->take(5)->get();
        $inseminations = $cow->inseminations()->orderBy('created_at', 'desc')->take(5)->get();
        $calvings = $cow->calvings()->orderBy('created_at', 'desc')->take(5)->get();
        
        return view('cows.show', compact(
            'cow', 
            'healthRecords', 
            'milkRecords', 
            'weightRecords', 
            'vaccinations', 
            'inseminations', 
            'calvings'
        ));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Cow  $cow
     * @return \Illuminate\Http\Response
     */
    public function edit(Cow $cow)
    {
        // Get potential dam and sire options
        $females = Cow::where('gender', 'female')
            ->where('id', '!=', $cow->id)
            ->orderBy('tag_id', 'asc')
            ->get();
            
        $males = Cow::where('gender', 'male')
            ->where('id', '!=', $cow->id)
            ->orderBy('tag_id', 'asc')
            ->get();
            
        return view('cows.edit', compact('cow', 'females', 'males'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cow  $cow
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Cow $cow)
    {
        $validated = $request->validate([
            'tag_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('cows')->ignore($cow->id),
            ],
            'name' => 'nullable|string|max:255',
            'breed' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string|in:male,female',
            'color' => 'nullable|string|max:255',
            'weight_at_birth' => 'nullable|numeric|min:0',
            'current_weight' => 'nullable|numeric|min:0',
            'status' => 'required|string|in:active,sold,deceased',
            'reproductive_status' => 'required_if:gender,female|nullable|string|in:open,pregnant,lactating,dry,heifer',
            'dam_id' => 'nullable|exists:cows,id',
            'sire_id' => 'nullable|exists:cows,id',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'purchase_from' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'photo' => $cow->photo ? 'nullable|image|mimes:jpeg,png,jpg|max:2048' : 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo if it exists
            if ($cow->photo) {
                Storage::disk('public')->delete($cow->photo);
            }
            
            $photoPath = $request->file('photo')->store('cows', 'public');
            $validated['photo'] = $photoPath;
        }

        $cow->update($validated);

        return redirect()->route('cows.show', $cow)
            ->with('success', 'Cow updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Cow  $cow
     * @return \Illuminate\Http\Response
     */
    public function destroy(Cow $cow)
    {
        // Check if cow has related records
        $hasRelatedRecords = 
            $cow->healthRecords()->count() > 0 ||
            $cow->milkRecords()->count() > 0 ||
            $cow->weightRecords()->count() > 0 ||
            $cow->vaccinations()->count() > 0 ||
            $cow->inseminations()->count() > 0 ||
            $cow->calvings()->count() > 0;
            
        if ($hasRelatedRecords) {
            return redirect()->route('cows.show', $cow)
                ->with('error', 'Cannot delete cow with related records. Consider marking as sold or deceased instead.');
        }
        
        // Delete photo if it exists
        if ($cow->photo) {
            Storage::disk('public')->delete($cow->photo);
        }
        
        $cow->delete();

        return redirect()->route('cows.index')
            ->with('success', 'Cow deleted successfully.');
    }
}
