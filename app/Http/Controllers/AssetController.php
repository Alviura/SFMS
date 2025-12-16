<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetController extends Controller
{
    public function index()
    {
        $assets = Asset::with(['category', 'creator'])->latest()->paginate(10);
        return view('assets.index', compact('assets'));
    }

    public function create()
    {
        $categories = AssetCategory::all();
        return view('assets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:asset_categories,id',
            'asset_tag' => 'nullable|string|unique:assets,asset_code|max:100',
            'purchase_date' => 'required|date',
            'purchase_price' => 'required|numeric|min:0',
            'current_value' => 'nullable|numeric|min:0',
            'useful_life' => 'nullable|integer|min:1',
            'salvage_value' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,maintenance,disposed',
            'description' => 'nullable|string',
            'serial_number' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'depreciation_method' => 'nullable|in:straight_line,declining_balance,units_of_production',
            'supplier' => 'nullable|string|max:255',
            'condition' => 'nullable|in:excellent,good,fair,poor',
            'maintenance_interval' => 'nullable|in:weekly,monthly,quarterly,annually',
        ]);

        // Map form fields to database fields
        $data = $request->all();
        $data['asset_code'] = $request->asset_tag;
        $data['purchase_cost'] = $request->purchase_price;
        $data['useful_life_years'] = $request->useful_life;
        $data['vendor'] = $request->supplier;
        
        // Set current_value to purchase_price if not provided
        if (!$data['current_value']) {
            $data['current_value'] = $data['purchase_cost'];
        }
        
        Asset::create($data + ['created_by' => Auth::id()]);

        return redirect()->route('assets.index')->with('success', 'Asset created successfully.');
    }

    public function show(Asset $asset)
    {
        $asset->load(['category', 'maintenances', 'depreciations', 'disposal']);
        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset)
    {
        $categories = AssetCategory::all();
        return view('assets.edit', compact('asset', 'categories'));
    }

    public function update(Request $request, Asset $asset)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:asset_categories,id',
            'asset_tag' => 'nullable|string|max:100|unique:assets,asset_code,' . $asset->id,
            'purchase_date' => 'required|date',
            'purchase_price' => 'required|numeric|min:0',
            'current_value' => 'nullable|numeric|min:0',
            'useful_life' => 'nullable|integer|min:1',
            'salvage_value' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive,maintenance,disposed',
            'description' => 'nullable|string',
            'serial_number' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'manufacturer' => 'nullable|string|max:255',
            'depreciation_method' => 'nullable|in:straight_line,declining_balance,units_of_production',
            'supplier' => 'nullable|string|max:255',
            'condition' => 'nullable|in:excellent,good,fair,poor',
            'maintenance_interval' => 'nullable|in:weekly,monthly,quarterly,annually',
        ]);

        // Map form fields to database fields
        $data = $request->all();
        $data['asset_code'] = $request->asset_tag;
        $data['purchase_cost'] = $request->purchase_price;
        $data['useful_life_years'] = $request->useful_life;
        $data['vendor'] = $request->supplier;
        
        // Set current_value to purchase_price if not provided
        if (!$data['current_value']) {
            $data['current_value'] = $data['purchase_cost'];
        }
        
        $asset->update($data + ['updated_by' => Auth::id()]);

        return redirect()->route('assets.show', $asset)->with('success', 'Asset updated successfully.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('assets.index')->with('success', 'Asset deleted successfully.');
    }
}
