@extends('layouts.app')

@section('title', 'Price Alerts - AgriHub')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Price Alerts</h1>
            <p class="text-gray-600">Manage your price alerts for agricultural products</p>
        </div>
        <button class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg">
            <i class="fas fa-plus mr-1"></i> Create Alert
        </button>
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

    <!-- Active Alerts -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Active Alerts</h2>
        
        @if(isset($activeAlerts) && count($activeAlerts) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($activeAlerts as $alert)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="font-bold text-gray-800">{{ $alert->product->name }}</h3>
                            <p class="text-gray-600 text-sm">{{ $alert->product->variety ?? 'N/A' }}</p>
                        </div>
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                    </div>
                    <div class="mt-3">
                        <p class="text-gray-700">Target Price: <span class="font-bold">RWF {{ number_format($alert->target_price, 2) }}</span></p>
                        <p class="text-gray-600 text-sm">Current Price: RWF {{ number_format($alert->product->marketPrices->first()->price ?? 0, 2) }}</p>
                    </div>
                    <div class="mt-4 flex justify-between">
                        <button class="text-sm text-blue-600 hover:text-blue-800">
                            <i class="fas fa-edit mr-1"></i> Edit
                        </button>
                        <button class="text-sm text-red-600 hover:text-red-800">
                            <i class="fas fa-bell-slash mr-1"></i> Disable
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-bell-slash text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-600">You don't have any active price alerts.</p>
                <button class="mt-4 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg">
                    Create Your First Alert
                </button>
            </div>
        @endif
    </div>

    <!-- Alert History -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Alert History</h2>
        
        @if(isset($alertHistory) && count($alertHistory) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Target Price</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($alertHistory as $alert)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $alert->product->name }}</div>
                                <div class="text-sm text-gray-500">{{ $alert->product->variety ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">RWF {{ number_format($alert->target_price, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($alert->is_active) bg-green-100 text-green-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ $alert->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $alert->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button class="text-indigo-600 hover:text-indigo-900 mr-3">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                @if($alert->is_active)
                                    <button class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-bell-slash"></i> Disable
                                    </button>
                                @else
                                    <button class="text-green-600 hover:text-green-900">
                                        <i class="fas fa-bell"></i> Enable
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-history text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-600">No alert history found.</p>
            </div>
        @endif
    </div>
</div>
@endsection