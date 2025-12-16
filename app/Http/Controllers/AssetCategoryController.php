<?php

namespace App\Http\Controllers;

use App\Models\AssetCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetCategoryController extends Controller
{
    public function index()
    {
        $categories = AssetCategory::with('assets')->latest()->paginate(10);
        return view('asset-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('asset-categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:asset_categories',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        AssetCategory::create($request->all() + ['created_by' => Auth::id()]);

        return redirect()->route('asset-categories.index')->with('success', 'Asset category created successfully.');
    }

    public function show(AssetCategory $assetCategory)
    {
        $assetCategory->load(['assets', 'creator']);
        return view('asset-categories.show', compact('assetCategory'));
    }

    public function edit(AssetCategory $assetCategory)
    {
        return view('asset-categories.edit', compact('assetCategory'));
    }

    public function update(Request $request, AssetCategory $assetCategory)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:asset_categories,name,' . $assetCategory->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        $assetCategory->update($request->all() + ['updated_by' => Auth::id()]);

        return redirect()->route('asset-categories.show', $assetCategory)->with('success', 'Asset category updated successfully.');
    }

    public function destroy(AssetCategory $assetCategory)
    {
        if ($assetCategory->assets()->count() > 0) {
            return redirect()->route('asset-categories.index')->with('error', 'Cannot delete category that has assets.');
        }

        $assetCategory->delete();
        return redirect()->route('asset-categories.index')->with('success', 'Asset category deleted successfully.');
    }
}
