@extends('layouts.app')

@section('title', 'Admin Dashboard - AgriHub')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
        <p class="text-gray-600">Manage the AgriHub platform and monitor system performance</p>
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

    <!-- Dashboard Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Users</p>
                    <p class="text-2xl font-bold">{{ $totalUsers ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-seedling text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Farmers</p>
                    <p class="text-2xl font-bold">{{ $totalFarmers ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-shopping-cart text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Buyers</p>
                    <p class="text-2xl font-bold">{{ $totalBuyers ?? 0 }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-coins text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Revenue</p>
                    <p class="text-2xl font-bold">RWF {{ number_format($totalRevenue ?? 0) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Sections -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">User Management</h2>
            <p class="text-gray-600 mb-4">Manage users, farmers, and buyers in the system</p>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                Manage Users
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Product Management</h2>
            <p class="text-gray-600 mb-4">Manage agricultural products and categories</p>
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                Manage Products
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Market Management</h2>
            <p class="text-gray-600 mb-4">Manage markets, regions, and pricing</p>
            <a href="{{ route('admin.markets.index') }}" class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                Manage Markets
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Price Management</h2>
            <p class="text-gray-600 mb-4">Manage market prices and updates</p>
            <a href="{{ route('admin.prices.index') }}" class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                Manage Prices
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Region Management</h2>
            <p class="text-gray-600 mb-4">Manage regions and locations</p>
            <a href="{{ route('admin.regions.index') }}" class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                Manage Regions
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Category Management</h2>
            <p class="text-gray-600 mb-4">Manage product categories</p>
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center text-green-600 hover:text-green-800 font-medium">
                Manage Categories
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Recent Users</h2>
            <div class="space-y-4">
                @foreach($recentUsers ?? [] as $user)
                <div class="flex items-center justify-between pb-2 border-b">
                    <div class="flex items-center">
                        <div class="p-2 rounded-full bg-gray-100 text-gray-600">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-medium">{{ $user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $user->email }}</p>
                        </div>
                    </div>
                    <span class="text-sm text-gray-500">{{ $user->created_at->diffForHumans() }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Recent Subscriptions</h2>
            <div class="space-y-4">
                @foreach($recentSubscriptions ?? [] as $subscription)
                <div class="flex items-center justify-between pb-2 border-b">
                    <div class="flex items-center">
                        <div class="p-2 rounded-full bg-gray-100 text-gray-600">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-medium">{{ $subscription->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ ucfirst($subscription->plan_type) }} Plan</p>
                        </div>
                    </div>
                    <span class="text-sm text-gray-500">{{ $subscription->created_at->diffForHumans() }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection