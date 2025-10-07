<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Market;
use App\Models\Region;

class MarketController extends Controller
{
    public function index()
    {
        $markets = Market::with('region')->latest()->paginate(20);
        return view('admin.markets.index', compact('markets'));
    }

    public function create()
    {
        $regions = Region::all();
        return view('admin.markets.create', compact('regions'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'region_id' => ['required', 'exists:regions,id'],
            'location' => ['nullable', 'string'],
            'contact_info' => ['nullable', 'string'],
        ]);
        
        Market::create($validatedData);
        
        return redirect()->route('admin.markets.index')->with('success', 'Market created successfully.');
    }

    public function edit($id)
    {
        $market = Market::findOrFail($id);
        $regions = Region::all();
        return view('admin.markets.edit', compact('market', 'regions'));
    }

    public function update(Request $request, $id)
    {
        $market = Market::findOrFail($id);
        
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'region_id' => ['required', 'exists:regions,id'],
            'location' => ['nullable', 'string'],
            'contact_info' => ['nullable', 'string'],
        ]);
        
        $market->update($validatedData);
        
        return redirect()->route('admin.markets.index')->with('success', 'Market updated successfully.');
    }

    public function destroy($id)
    {
        $market = Market::findOrFail($id);
        $market->delete();
        
        return redirect()->route('admin.markets.index')->with('success', 'Market deleted successfully.');
    }
}