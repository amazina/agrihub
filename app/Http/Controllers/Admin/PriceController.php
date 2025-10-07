<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MarketPrice;
use App\Models\Product;
use App\Models\Market;

class PriceController extends Controller
{
    public function index()
    {
        $prices = MarketPrice::with(['product', 'market'])->latest()->paginate(20);
        return view('admin.prices.index', compact('prices'));
    }

    public function create()
    {
        $products = Product::all();
        $markets = Market::all();
        return view('admin.prices.create', compact('products', 'markets'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'market_id' => ['required', 'exists:markets,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'change_percentage' => ['nullable', 'numeric'],
        ]);
        
        $validatedData['last_updated'] = now();
        
        MarketPrice::create($validatedData);
        
        return redirect()->route('admin.prices.index')->with('success', 'Price created successfully.');
    }

    public function edit($id)
    {
        $price = MarketPrice::findOrFail($id);
        $products = Product::all();
        $markets = Market::all();
        return view('admin.prices.edit', compact('price', 'products', 'markets'));
    }

    public function update(Request $request, $id)
    {
        $price = MarketPrice::findOrFail($id);
        
        $validatedData = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'market_id' => ['required', 'exists:markets,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'change_percentage' => ['nullable', 'numeric'],
        ]);
        
        $validatedData['last_updated'] = now();
        
        $price->update($validatedData);
        
        return redirect()->route('admin.prices.index')->with('success', 'Price updated successfully.');
    }

    public function destroy($id)
    {
        $price = MarketPrice::findOrFail($id);
        $price->delete();
        
        return redirect()->route('admin.prices.index')->with('success', 'Price deleted successfully.');
    }
}