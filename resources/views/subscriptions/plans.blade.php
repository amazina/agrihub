@extends('layouts.app')

@section('title', 'Subscription Plans - AgriHub')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-800">Choose Your Plan</h1>
        <p class="text-gray-600 max-w-2xl mx-auto">Select the subscription plan that best fits your needs and unlock premium features.</p>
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

    <!-- Error Message -->
    @if (session('error'))
        <div class="mb-6 rounded-lg bg-red-50 p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700">
                        {{ session('error') }}
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
        <!-- Basic Plan -->
        <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
            <h3 class="text-lg font-bold mb-2">Basic</h3>
            <div class="text-3xl font-bold text-green-700 mb-4">Free</div>
            <ul class="space-y-2 mb-6">
                <li class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span>Current prices</span>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span>Basic search</span>
                </li>
            </ul>
            <button class="w-full bg-gray-300 text-gray-700 py-2 px-4 rounded-lg cursor-not-allowed" disabled>
                Current Plan
            </button>
        </div>

        <!-- Professional Plan -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-2 border-green-500 relative">
            <div class="absolute top-0 right-0 bg-green-500 text-white px-4 py-1 rounded-bl-lg rounded-tr-lg">Popular</div>
            <h3 class="text-lg font-bold mb-2">Professional</h3>
            <div class="text-3xl font-bold text-green-700 mb-4">RF 5,000<span class="text-lg">/month</span></div>
            <ul class="space-y-2 mb-6">
                <li class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span>Everything in Basic</span>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span>Price forecasts</span>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span>Historical trends</span>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span>Price alerts</span>
                </li>
            </ul>
            <form method="POST" action="{{ route('subscriptions.subscribe') }}">
                @csrf
                <input type="hidden" name="plan_type" value="professional">
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg">
                    Upgrade Now
                </button>
            </form>
        </div>

        <!-- Enterprise Plan -->
        <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
            <h3 class="text-lg font-bold mb-2">Enterprise</h3>
            <div class="text-3xl font-bold text-green-700 mb-4">RF 15,000<span class="text-lg">/month</span></div>
            <ul class="space-y-2 mb-6">
                <li class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span>Everything in Professional</span>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span>Custom analytics</span>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span>Dedicated support</span>
                </li>
                <li class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span>API access</span>
                </li>
            </ul>
            <form method="POST" action="{{ route('subscriptions.subscribe') }}">
                @csrf
                <input type="hidden" name="plan_type" value="enterprise">
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg">
                    Contact Sales
                </button>
            </form>
        </div>
    </div>

    <!-- Features Comparison -->
    <div class="bg-white rounded-lg shadow-md p-6 mt-12 max-w-5xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Plan Features Comparison</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Feature</th>
                        <th class="px-6 py-3 bg-gray-50 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Basic</th>
                        <th class="px-6 py-3 bg-gray-50 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Professional</th>
                        <th class="px-6 py-3 bg-gray-50 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Enterprise</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Current Market Prices</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Basic Search</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Price Forecasts</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-times text-red-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Historical Trends</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-times text-red-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Price Alerts</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-times text-red-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Custom Analytics</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-times text-red-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-times text-red-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Dedicated Support</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-times text-red-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-times text-red-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">API Access</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-times text-red-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-times text-red-500"></i></td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-500"><i class="fas fa-check text-green-500"></i></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection