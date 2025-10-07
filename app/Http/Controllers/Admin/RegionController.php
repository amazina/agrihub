<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Region;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::latest()->paginate(20);
        return view('admin.regions.index', compact('regions'));
    }

    public function create()
    {
        return view('admin.regions.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:regions'],
            'description' => ['nullable', 'string'],
        ]);
        
        Region::create($validatedData);
        
        return redirect()->route('admin.regions.index')->with('success', 'Region created successfully.');
    }

    public function edit($id)
    {
        $region = Region::findOrFail($id);
        return view('admin.regions.edit', compact('region'));
    }

    public function update(Request $request, $id)
    {
        $region = Region::findOrFail($id);
        
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:regions,name,' . $region->id],
            'description' => ['nullable', 'string'],
        ]);
        
        $region->update($validatedData);
        
        return redirect()->route('admin.regions.index')->with('success', 'Region updated successfully.');
    }

    public function destroy($id)
    {
        $region = Region::findOrFail($id);
        $region->delete();
        
        return redirect()->route('admin.regions.index')->with('success', 'Region deleted successfully.');
    }
}