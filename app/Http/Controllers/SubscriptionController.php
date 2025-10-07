<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Subscription;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $subscriptions = $user->subscriptions;
        return view('subscriptions.index', compact('subscriptions'));
    }

    public function showPlans()
    {
        // In a real application, you would fetch plans from a database or config
        $plans = [
            'basic' => [
                'name' => 'Basic',
                'price' => 0,
                'features' => ['Current prices', 'Basic search']
            ],
            'professional' => [
                'name' => 'Professional',
                'price' => 5000,
                'features' => ['Everything in Basic', 'Price forecasts', 'Historical trends', 'Price alerts']
            ],
            'enterprise' => [
                'name' => 'Enterprise',
                'price' => 15000,
                'features' => ['Everything in Professional', 'Custom analytics', 'Dedicated support', 'API access']
            ]
        ];
        
        return view('subscriptions.plans', compact('plans'));
    }

    public function subscribe(Request $request)
    {
        $user = Auth::user();
        
        $validatedData = $request->validate([
            'plan_type' => ['required', 'string', 'in:basic,professional,enterprise'],
        ]);
        
        // In a real application, you would integrate with a payment gateway
        $planPrices = [
            'basic' => 0,
            'professional' => 5000,
            'enterprise' => 15000
        ];
        
        $expiresAt = now()->addMonth();
        
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_type' => $validatedData['plan_type'],
            'status' => 'active',
            'expires_at' => $expiresAt,
        ]);
        
        return redirect()->route('subscriptions.index')->with('success', 'Subscription created successfully.');
    }

    public function manage(Request $request, $id)
    {
        $subscription = Subscription::where('user_id', Auth::id())->findOrFail($id);
        
        // Handle different actions (cancel, renew, etc.)
        if ($request->action === 'cancel') {
            $subscription->update(['status' => 'cancelled']);
            return redirect()->back()->with('success', 'Subscription cancelled successfully.');
        }
        
        return view('subscriptions.manage', compact('subscription'));
    }
}