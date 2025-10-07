@extends('layouts.app')

@section('title', 'My Subscriptions - AgriHub')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">My Subscriptions</h1>
        <p class="text-gray-600">Manage your subscription plans</p>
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

    <!-- Current Subscription -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Current Subscription</h2>
        
        @if($currentSubscription ?? null)
            <div class="flex justify-between items-center p-4 bg-green-50 rounded-lg">
                <div>
                    <h3 class="text-lg font-semibold">{{ ucfirst($currentSubscription->plan_type) }} Plan</h3>
                    <p class="text-gray-600">Status: 
                        <span class="font-medium 
                            @if($currentSubscription->status === 'active') text-green-600
                            @elseif($currentSubscription->status === 'cancelled') text-red-600
                            @else text-yellow-600 @endif">
                            {{ ucfirst($currentSubscription->status) }}
                        </span>
                    </p>
                    <p class="text-gray-600">Expires: {{ $currentSubscription->expires_at->format('M d, Y') }}</p>
                </div>
                <div>
                    @if($currentSubscription->status === 'active')
                        <a href="{{ route('subscriptions.manage', $currentSubscription->id) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg">
                            Manage
                        </a>
                    @endif
                </div>
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-file-contract text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-600">You don't have an active subscription.</p>
                <a href="{{ route('subscriptions.plans') }}" class="mt-4 inline-block bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg">
                    View Plans
                </a>
            </div>
        @endif
    </div>

    <!-- Subscription History -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">Subscription History</h2>
        
        @if(isset($subscriptions) && count($subscriptions) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">End Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($subscriptions as $subscription)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ ucfirst($subscription->plan_type) }} Plan</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    @if($subscription->status === 'active') bg-green-100 text-green-800
                                    @elseif($subscription->status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ ucfirst($subscription->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $subscription->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $subscription->expires_at ? $subscription->expires_at->format('M d, Y') : 'N/A' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-history text-4xl text-gray-300 mb-4"></i>
                <p class="text-gray-600">No subscription history found.</p>
            </div>
        @endif
    </div>
</div>
@endsection