<?php

namespace App\Http\Controllers;

use App\Models\InsurancePolicy;
use App\Models\InsuranceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InsurancePolicyController extends Controller
{
    public function index()
    {
        $policies = InsurancePolicy::with(['provider'])->latest()->paginate(10);
        return view('insurance-policies.index', compact('policies'));
    }

    public function create()
    {
        $providers = InsuranceProvider::where('is_active', true)->get();
        $cows = \App\Models\Cow::all(); // Load all cows for selection
        return view('insurance-policies.create', compact('providers', 'cows'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'insurance_provider_id' => 'required|exists:insurance_providers,id',
            'policy_number' => 'required|string|unique:insurance_policies',
            'policy_name' => 'required|string|max:255',
            'coverage_type' => 'required|in:death,theft,disease,calving,comprehensive',
            'premium_amount' => 'required|numeric|min:0',
            'coverage_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'payment_frequency' => 'required|in:monthly,quarterly,semi_annual,annual',
            'cow_id' => 'required|exists:cows,id',
            'status' => 'in:active,expired,cancelled,pending'
        ]);

        // Map form fields to database columns
        $policyData = [
            'provider_id' => $request->insurance_provider_id,
            'policy_number' => $request->policy_number,
            'insured_value' => $request->coverage_amount,
            'coverage_type' => $request->coverage_type,
            'premium_amount' => $request->premium_amount,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'payment_frequency' => $request->payment_frequency,
            'cow_id' => $request->cow_id,
            'user_id' => Auth::id(),
            'is_active' => $request->status !== 'inactive',
            'notes' => $request->notes,
        ];

        InsurancePolicy::create($policyData);

        return redirect()->route('insurance-policies.index')->with('success', 'Insurance policy created successfully.');
    }

    public function show(InsurancePolicy $policy)
    {
        $policy->load(['provider', 'claims', 'premiumPayments']);
        return view('insurance-policies.show', ['policy' => $policy]);
    }

    public function edit(InsurancePolicy $policy)
    {
        $providers = InsuranceProvider::where('is_active', true)->get();
        $cows = \App\Models\Cow::all(); // Load all cows for selection
        return view('insurance-policies.edit', [
            'policy' => $policy,
            'providers' => $providers,
            'cows' => $cows
        ]);
    }

    public function update(Request $request, InsurancePolicy $policy)
    {
        $request->validate([
            'insurance_provider_id' => 'required|exists:insurance_providers,id',
            'policy_number' => 'required|string|unique:insurance_policies,policy_number,' . $policy->id,
            'policy_name' => 'required|string|max:255',
            'coverage_type' => 'required|in:crop,livestock,property,liability,equipment,comprehensive',
            'premium_amount' => 'required|numeric|min:0',
            'coverage_amount' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'payment_frequency' => 'required|in:monthly,quarterly,semi_annual,annual',
            'status' => 'in:active,expired,cancelled,pending'
        ]);

        $policy->update($request->all() + ['updated_by' => Auth::id()]);

        return redirect()->route('insurance-policies.show', $policy)->with('success', 'Insurance policy updated successfully.');
    }

    public function destroy(InsurancePolicy $policy)
    {
        $policy->delete();
        return redirect()->route('insurance-policies.index')->with('success', 'Insurance policy deleted successfully.');
    }
}
