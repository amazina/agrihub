<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MarketPrice;
use App\Models\Subscription;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalFarmers = User::where('role', 'farmer')->count();
        $totalBuyers = User::where('role', 'buyer')->count();
        $totalTransactions = Subscription::count();
        $totalRevenue = Subscription::where('status', 'active')->sum('price');
        
        // Recent activity
        $recentUsers = User::latest()->take(5)->get();
        $recentSubscriptions = Subscription::with('user')->latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalFarmers',
            'totalBuyers',
            'totalTransactions',
            'totalRevenue',
            'recentUsers',
            'recentSubscriptions'
        ));
    }
}