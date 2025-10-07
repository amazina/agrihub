@extends('layouts.app')

@section('title', 'Buyer Dashboard - AgriHub')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-blue-800">Welcome, {{ Auth::user()->name }}!</h1>
        <p class="text-gray-600">Discover quality agricultural products and connect with farmers</p>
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
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-shopping-cart text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Active Orders</p>
                    <p class="text-2xl font-bold">7</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Connected Farmers</p>
                    <p class="text-2xl font-bold">24</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-coins text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Spent</p>
                    <p class="text-2xl font-bold">RWF 1,250,000</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Market Price</p>
                    <p class="text-2xl font-bold">RWF 450/kg</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-blue-800 mb-4">Recent Activity</h2>
            <div class="space-y-4">
                <div class="flex items-start">
                    <div class="p-2 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium">Order #5678 placed for 500kg beans</p>
                        <p class="text-sm text-gray-500">1 hour ago</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="p-2 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium">Order #4321 delivered successfully</p>
                        <p class="text-sm text-gray-500">3 hours ago</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="p-2 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium">Weather alert: Heavy rain expected</p>
                        <p class="text-sm text-gray-500">1 day ago</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-blue-800 mb-4">Market Insights</h2>
            <div class="space-y-4">
                <div class="flex justify-between items-center pb-2 border-b">
                    <span>Beans</span>
                    <span class="font-bold">RWF 420/kg</span>
                    <span class="text-green-600">↑ 5%</span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b">
                    <span>Maize</span>
                    <span class="font-bold">RWF 380/kg</span>
                    <span class="text-red-600">↓ 2%</span>
                </div>
                <div class="flex justify-between items-center pb-2 border-b">
                    <span>Potatoes</span>
                    <span class="font-bold">RWF 250/kg</span>
                    <span class="text-green-600">↑ 3%</span>
                </div>
                <div class="flex justify-between items-center">
                    <span>Cassava</span>
                    <span class="font-bold">RWF 180/kg</span>
                    <span class="text-red-600">↓ 1%</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection