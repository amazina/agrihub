<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MarketPrice;
use App\Models\Region;
use App\Models\ProductCategory;

class MarketPriceController extends Controller
{
    public function index()
    {
        $prices = MarketPrice::with(['product', 'market.region'])
            ->orderBy('last_updated', 'desc')
            ->paginate(20);
        
        $regions = Region::all();
        $categories = ProductCategory::all();
        
        return view('market.prices', compact('prices', 'regions', 'categories'));
    }

    public function filter(Request $request)
    {
        $query = MarketPrice::with(['product', 'market.region']);
        
        if ($request->region_id) {
            $query->whereHas('market', function ($q) use ($request) {
                $q->where('region_id', $request->region_id);
            });
        }
        
        if ($request->category_id) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }
        
        if ($request->search) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        
        $prices = $query->orderBy('last_updated', 'desc')->paginate(20);
        
        $regions = Region::all();
        $categories = ProductCategory::all();
        
        return view('market.prices', compact('prices', 'regions', 'categories'));
    }

    public function show($id)
    {
        $price = MarketPrice::with(['product', 'market.region'])->findOrFail($id);
        return view('market.show', compact('price'));
    }
}