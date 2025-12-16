<?php

namespace App\Http\Controllers\Poultry;

use App\Http\Controllers\Controller;
use App\Models\VaccinationSchedule;
use App\Models\PoultryBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VaccinationScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = VaccinationSchedule::with(['batch.farm']);

        if ($request->has('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('start_date')) {
            $query->where('vaccination_date', '>=', $request->start_date);
        }

        $schedules = $query->orderBy('vaccination_date')->paginate(30);
        $batches = PoultryBatch::active()->get();

        return view('poultry.vaccination-schedules.index', compact('schedules', 'batches'));
    }

    public function create()
    {
        $batches = PoultryBatch::active()->get();
        return view('poultry.vaccination-schedules.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:poultry_batches,id',
            'vaccine_name' => 'required|string|max:255',
            'disease_target' => 'required|string|max:255',
            'vaccination_date' => 'required|date',
            'bird_age_days' => 'nullable|integer|min:0',
            'administration_method' => 'required|in:injection,oral,spray,water,eye_drop',
            'dosage' => 'nullable|string|max:100',
            'vaccine_batch_number' => 'nullable|string|max:100',
            'vaccine_manufacturer' => 'nullable|string|max:255',
            'vaccine_expiry_date' => 'nullable|date',
            'number_of_birds' => 'nullable|integer|min:0',
            'cost_per_dose' => 'nullable|numeric|min:0',
            'total_cost' => 'nullable|numeric|min:0',
            'veterinarian_name' => 'nullable|string|max:255',
            'status' => 'required|in:scheduled,completed,missed,cancelled',
            'notes' => 'nullable|string',
        ]);

        // Map controller field names to database column names
        $validated['age_in_days'] = $validated['bird_age_days'] ?? null;
        unset($validated['bird_age_days']);

        $validated['scheduled_by'] = Auth::id();

        $schedule = VaccinationSchedule::create($validated);

        return redirect()->route('poultry.vaccination-schedules.show', $schedule)
                        ->with('success', 'Vaccination schedule created successfully.');
    }

    public function show(VaccinationSchedule $vaccinationSchedule)
    {
        $vaccinationSchedule->load(['batch.farm', 'batch.house']);

        return view('poultry.vaccination-schedules.show', ['schedule' => $vaccinationSchedule]);
    }

    public function edit(VaccinationSchedule $vaccinationSchedule)
    {
        $batches = PoultryBatch::active()->get();
        return view('poultry.vaccination-schedules.edit', compact('vaccinationSchedule', 'batches'));
    }

    public function update(Request $request, VaccinationSchedule $vaccinationSchedule)
    {
        $validated = $request->validate([
            'vaccine_name' => 'required|string|max:255',
            'disease_target' => 'required|string|max:255',
            'vaccination_date' => 'required|date',
            'bird_age_days' => 'nullable|integer|min:0',
            'administration_method' => 'required|in:injection,oral,spray,water,eye_drop',
            'dosage' => 'nullable|string|max:100',
            'vaccine_batch_number' => 'nullable|string|max:100',
            'vaccine_manufacturer' => 'nullable|string|max:255',
            'vaccine_expiry_date' => 'nullable|date',
            'number_of_birds' => 'nullable|integer|min:0',
            'cost_per_dose' => 'nullable|numeric|min:0',
            'total_cost' => 'nullable|numeric|min:0',
            'veterinarian_name' => 'nullable|string|max:255',
            'status' => 'required|in:scheduled,completed,missed,cancelled',
            'notes' => 'nullable|string',
        ]);

        // Map controller field names to database column names
        $validated['age_in_days'] = $validated['bird_age_days'] ?? null;
        unset($validated['bird_age_days']);

        $vaccinationSchedule->update($validated);

        return redirect()->route('poultry.vaccination-schedules.show', $vaccinationSchedule)
                        ->with('success', 'Vaccination schedule updated successfully.');
    }

    public function destroy(VaccinationSchedule $vaccinationSchedule)
    {
        if ($vaccinationSchedule->status === 'completed') {
            return back()->with('error', 'Cannot delete completed vaccination record.');
        }

        $vaccinationSchedule->delete();

        return redirect()->route('poultry.vaccination-schedules.index')
                        ->with('success', 'Vaccination schedule deleted successfully.');
    }

    public function complete(Request $request, VaccinationSchedule $vaccinationSchedule)
    {
        $validated = $request->validate([
            'actual_date' => 'required|date',
            'number_of_birds' => 'required|integer|min:0',
            'total_cost' => 'required|numeric|min:0',
            'administered_by' => 'required|string|max:255',
        ]);

        // Ensure we have a valid existing record
        if (!$vaccinationSchedule->exists) {
            return back()->with('error', 'Vaccination schedule not found.');
        }

        // Update the record with completion details
        $vaccinationSchedule->update([
            'status' => 'completed',
            'actual_vaccination_date' => $validated['actual_date'],
            'number_of_birds' => $validated['number_of_birds'],
            'total_cost' => $validated['total_cost'],
            'administered_by' => $validated['administered_by'],
            'completed_by' => Auth::id(),
            'completion_date' => now(),
        ]);

        return back()->with('success', 'Vaccination marked as completed.');
    }

    public function upcoming(Request $request)
    {
        $days = $request->input('days', 7);
        
        $schedules = VaccinationSchedule::with(['batch.farm'])
            ->where('status', 'scheduled')
            ->whereBetween('vaccination_date', [now(), now()->addDays($days)])
            ->orderBy('vaccination_date')
            ->get();

        return view('poultry.vaccination-schedules.upcoming', compact('schedules', 'days'));
    }

    public function byBatch(PoultryBatch $batch)
    {
        $schedules = $batch->vaccinationSchedules()
            ->orderBy('vaccination_date')
            ->paginate(30);

        $stats = [
            'total_scheduled' => $schedules->where('status', 'scheduled')->count(),
            'total_completed' => $schedules->where('status', 'completed')->count(),
            'total_cost' => $schedules->where('status', 'completed')->sum('total_cost'),
        ];

        return view('poultry.vaccination-schedules.by-batch', compact('batch', 'schedules', 'stats'));
    }
}
