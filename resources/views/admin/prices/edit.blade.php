@extends('layouts.app')

@section('title', 'Edit Market Price - AgriHub')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Edit Market Price</h1>
        <p class="text-gray-600">Update market price information</p>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="mb-6 rounded-lg bg-green-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">There were errors with your submission:</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul role="list" class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.prices.update', $price->id) }}">
            @csrf
            @method('PUT')
            
            <div class="mb-6">
                <label for="product_id" class="block text-gray-700 font-medium mb-2">Product</label>
                <select id="product_id" name="product_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    <option value="">Select a product</option>
                    @foreach($products ?? [] as $product)
                        <option value="{{ $product->id }}" {{ old('product_id', $price->product_id) == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} ({{ $product->variety ?? 'N/A' }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-6">
                <label for="market_id" class="block text-gray-700 font-medium mb-2">Market</label>
                <select id="market_id" name="market_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" required>
                    <option value="">Select a market</option>
                    @foreach($markets ?? [] as $market)
                        <option value="{{ $market->id }}" {{ old('market_id', $price->market_id) == $market->id ? 'selected' : '' }}>
                            {{ $market->name }} ({{ $market->region->name }})
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-6">
                <label for="price" class="block text-gray-700 font-medium mb-2">Price (RWF)</label>
                <input type="number" step="0.01" id="price" name="price" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" value="{{ old('price', $price->price) }}" required>
            </div>
            
            <div class="mb-6">
                <label for="change_percentage" class="block text-gray-700 font-medium mb-2">Change Percentage (%)</label>
                <input type="number" step="0.01" id="change_percentage" name="change_percentage" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" value="{{ old('change_percentage', $price->change_percentage) }}">
            </div>
            
            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.prices.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg">
                    Cancel
                </a>
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg">
                    Update Price
                </button>
            </div>
        </form>
    </div>
</div>
@endsection