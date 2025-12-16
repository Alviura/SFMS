<?php

namespace App\Http\Controllers;

use App\Models\InsuranceClaim;
use App\Models\InsurancePolicy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InsuranceClaimController extends Controller
{
    public function index()
    {
        $claims = InsuranceClaim::with(['policy.provider'])->latest()->paginate(10);
        return view('insurance-claims.index', compact('claims'));
    }

    public function create()
    {
        $policies = InsurancePolicy::where('is_active', true)->with('provider')->get();
        $providers = \App\Models\InsuranceProvider::all();
        $cows = \App\Models\Cow::all();
        return view('insurance-claims.create', compact('policies', 'providers', 'cows'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'policy_id' => 'required|exists:insurance_policies,id',
            'provider_id' => 'required|exists:insurance_providers,id',
            'cow_id' => 'required|exists:cows,id',
            'claim_number' => 'required|string|unique:insurance_claims',
            'incident_date' => 'required|date|before_or_equal:today',
            'claim_type' => 'required|in:death,theft,disease,calving,other',
            'claimed_amount' => 'required|numeric|min:0',
            'incident_description' => 'required|string',
            'status' => 'required|in:draft,filed,under_review,approved,rejected,settled'
        ]);

        InsuranceClaim::create($request->all() + ['user_id' => Auth::id()]);

        return redirect()->route('insurance-claims.index')->with('success', 'Insurance claim submitted successfully.');
    }

    public function show(InsuranceClaim $insuranceClaim)
    {
        $insuranceClaim->load(['policy.provider', 'user', 'cow', 'provider']);
        $claim = $insuranceClaim; // Alias for the view
        return view('insurance-claims.show', compact('claim'));
    }

    public function edit(InsuranceClaim $insuranceClaim)
    {
        // Load the claim with its related models
        $insuranceClaim->load(['policy', 'provider', 'cow', 'user']);
        
        $policies = InsurancePolicy::where('is_active', true)->with('provider')->get();
        $providers = \App\Models\InsuranceProvider::all();
        $cows = \App\Models\Cow::all();
        return view('insurance-claims.edit', compact('insuranceClaim', 'policies', 'providers', 'cows'));
    }

    public function update(Request $request, InsuranceClaim $insuranceClaim)
    {
        $request->validate([
            'policy_id' => 'required|exists:insurance_policies,id',
            'provider_id' => 'required|exists:insurance_providers,id',
            'cow_id' => 'required|exists:cows,id',
            'claim_number' => 'required|string|unique:insurance_claims,claim_number,' . $insuranceClaim->id,
            'incident_date' => 'required|date|before_or_equal:today',
            'claim_type' => 'required|in:death,theft,disease,calving,other',
            'claimed_amount' => 'required|numeric|min:0',
            'settlement_amount' => 'nullable|numeric|min:0',
            'incident_description' => 'required|string',
            'status' => 'required|in:draft,filed,under_review,approved,rejected,settled',
            'notes' => 'nullable|string'
        ]);

        $insuranceClaim->update($request->all());

        return redirect()->route('insurance-claims.show', $insuranceClaim)->with('success', 'Insurance claim updated successfully.');
    }

    public function destroy(InsuranceClaim $insuranceClaim)
    {
        $insuranceClaim->delete();
        return redirect()->route('insurance-claims.index')->with('success', 'Insurance claim deleted successfully.');
    }

    public function approve(InsuranceClaim $insuranceClaim, Request $request)
    {
        $request->validate([
            'approved_amount' => 'required|numeric|min:0|max:' . $insuranceClaim->claim_amount
        ]);

        $insuranceClaim->update([
            'status' => 'approved',
            'approved_amount' => $request->approved_amount,
            'approved_date' => now(),
            'approved_by' => Auth::id()
        ]);

        return redirect()->route('insurance-claims.show', $insuranceClaim)->with('success', 'Insurance claim approved successfully.');
    }

    public function deny(InsuranceClaim $insuranceClaim, Request $request)
    {
        $request->validate([
            'denial_reason' => 'required|string'
        ]);

        $insuranceClaim->update([
            'status' => 'denied',
            'denial_reason' => $request->denial_reason,
            'denied_date' => now(),
            'denied_by' => Auth::id()
        ]);

        return redirect()->route('insurance-claims.show', $insuranceClaim)->with('success', 'Insurance claim denied.');
    }
}
