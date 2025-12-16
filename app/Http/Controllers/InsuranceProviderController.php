<?php

namespace App\Http\Controllers;

use App\Models\InsuranceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InsuranceProviderController extends Controller
{
    public function index()
    {
        $providers = InsuranceProvider::with('insurancePolicies')->latest()->paginate(10);
        return view('insurance-providers.index', compact('providers'));
    }

    public function create()
    {
        return view('insurance-providers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        InsuranceProvider::create($request->all());

        return redirect()->route('insurance-providers.index')->with('success', 'Insurance provider created successfully.');
    }

    public function show(InsuranceProvider $insuranceProvider)
    {
        $insuranceProvider->load(['insurancePolicies', 'insuranceClaims', 'interactionLogs']);
        return view('insurance-providers.show', compact('insuranceProvider'));
    }

    public function edit(InsuranceProvider $insuranceProvider)
    {
        return view('insurance-providers.edit', compact('insuranceProvider'));
    }

    public function update(Request $request, InsuranceProvider $insuranceProvider)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $insuranceProvider->update($request->all());

        return redirect()->route('insurance-providers.show', $insuranceProvider)->with('success', 'Insurance provider updated successfully.');
    }

    public function destroy(InsuranceProvider $insuranceProvider)
    {
        if ($insuranceProvider->insurancePolicies()->count() > 0) {
            return redirect()->route('insurance-providers.index')->with('error', 'Cannot delete provider that has policies.');
        }

        $insuranceProvider->delete();
        return redirect()->route('insurance-providers.index')->with('success', 'Insurance provider deleted successfully.');
    }
}
