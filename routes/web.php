<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\AgriHubController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MarketPriceController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PriceController as AdminPriceController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\MarketController as AdminMarketController;
use App\Http\Controllers\Admin\RegionController as AdminRegionController;
use App\Http\Controllers\Admin\ProductCategoryController as AdminProductCategoryController;
use App\Models\Farmer;

// Main landing page
Route::get('/', [AgriHubController::class, 'index'])->name('home');

// Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Public routes
Route::get('/market-prices', [MarketPriceController::class, 'index'])->name('market.prices');

// Market routes
Route::get('/market/weather', [AgriHubController::class, 'weather'])->name('market.weather');

// Financial routes
Route::get('/financial/loans', [AgriHubController::class, 'loans'])->name('financial.loans');
Route::get('/financial/insurance', [AgriHubController::class, 'insurance'])->name('financial.insurance');

// Dashboard routes
Route::get('/dashboard/settings', [AgriHubController::class, 'dashboardSettings'])->name('dashboard.settings');

// Protected user routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    
    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('/subscriptions/plans', [SubscriptionController::class, 'showPlans'])->name('subscriptions.plans');
    Route::post('/subscriptions', [SubscriptionController::class, 'subscribe'])->name('subscriptions.subscribe');
    Route::get('/subscriptions/{id}/manage', [SubscriptionController::class, 'manage'])->name('subscriptions.manage');
    
    Route::get('/price-alerts', function () {
        return view('price-alerts.index');
    })->name('price-alerts.index');
});

// Protected farmer routes
Route::middleware(['auth', 'role:farmer'])->group(function () {
    Route::get('/farmers', [AgriHubController::class, 'farmers'])->name('farmers');
    Route::get('/farmers/profile', [AgriHubController::class, 'farmerProfile'])->name('farmers.profile');
    Route::get('/farmers/settings', [AgriHubController::class, 'farmersSettings'])->name('farmers.settings');
});

// Protected buyer routes
Route::middleware(['auth', 'role:buyer'])->group(function () {
    Route::get('/buyers', [AgriHubController::class, 'buyers'])->name('buyers');
    Route::get('/buyers/settings', [AgriHubController::class, 'buyersSettings'])->name('buyers.settings');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // User management
    Route::resource('users', AdminUserController::class);
    
    // Price management
    Route::resource('prices', AdminPriceController::class);
    
    // Product management
    Route::resource('products', AdminProductController::class);
    
    // Market management
    Route::resource('markets', AdminMarketController::class);
    
    // Region management
    Route::resource('regions', AdminRegionController::class);
    
    // Product category management
    Route::resource('categories', AdminProductCategoryController::class);
});

// Test route to verify database connection
Route::get('/test-db', function () {
    try {
        $farmers = Farmer::all();
        return response()->json([
            'status' => 'success',
            'message' => 'Database connection successful',
            'data' => $farmers
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Database connection failed: ' . $e->getMessage()
        ], 500);
    }
});