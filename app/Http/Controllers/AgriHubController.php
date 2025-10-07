<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Farmer;
use App\Models\User;
use App\Models\MarketPrice;
use App\Models\PriceAlert;

class AgriHubController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function loginProcess(Request $request)
    {
        // Validate the login request
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to authenticate the user
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerate session to prevent session fixation attacks
            $request->session()->regenerate();

            // Get the authenticated user
            $user = Auth::user();

            // Show a welcome message
            $welcomeMessage = 'Welcome back, ' . $user->name . '!';

            // Redirect based on user role
            switch ($user->role) {
                case 'farmer':
                    return redirect()->intended(route('farmers'))->with('success', $welcomeMessage);
                case 'admin':
                    return redirect()->intended(route('dashboard'))->with('success', $welcomeMessage);
                case 'buyer':
                default:
                    return redirect()->intended(route('buyers'))->with('success', $welcomeMessage);
            }
        }

        // Authentication failed
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function registerProcess(Request $request)
    {
        try {
            // Define base validation rules
            $validationRules = [
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'phone' => ['required', 'string', 'max:20'],
                'district' => ['required', 'string', 'max:255'],
                'sector' => ['required', 'string', 'max:255'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'role' => ['required', 'string', 'in:farmer,buyer,financial'],
            ];

            // Validate the registration request
            $validatedData = $request->validate($validationRules);

            // Use a database transaction to ensure data consistency
            $user = DB::transaction(function () use ($validatedData, $request) {
                // Create the user
                $user = User::create([
                    'name' => $validatedData['first_name'] . ' ' . $validatedData['last_name'],
                    'email' => $validatedData['email'],
                    'role' => $validatedData['role'],
                    'password' => Hash::make($validatedData['password']),
                ]);

                // If the user is a farmer, create a farmer record with default values
                if ($validatedData['role'] === 'farmer') {
                    Farmer::create([
                        'user_id' => $user->id,
                        'first_name' => $validatedData['first_name'],
                        'last_name' => $validatedData['last_name'],
                        'email' => $validatedData['email'],
                        'phone' => $validatedData['phone'],
                        'district' => $validatedData['district'],
                        'sector' => $validatedData['sector'],
                        // Optional fields with defaults
                        'cell' => $request->cell ?? 'Not provided',
                        'village' => $request->village ?? 'Not provided',
                        'farm_size' => 0,
                        'primary_crop' => 'Not specified',
                        'secondary_crops' => null,
                        'farming_since' => date('Y'),
                        'national_id' => 'Not provided',
                        'date_of_birth' => '1900-01-01',
                        'gender' => 'male',
                        'verified' => false, // Default to unverified
                    ]);
                }

                return $user;
            });

            // Log the user in
            Auth::login($user);

            // Redirect based on role with success message
            switch ($user->role) {
                case 'farmer':
                    return redirect()->route('farmers')->with('success', 'Registration successful! Welcome to AgriHub, ' . $user->name . '.');
                case 'admin':
                    return redirect()->route('dashboard')->with('success', 'Registration successful! Welcome to AgriHub, ' . $user->name . '.');
                case 'buyer':
                case 'financial':
                default:
                    return redirect()->route('buyers')->with('success', 'Registration successful! Welcome to AgriHub, ' . $user->name . '.');
            }
        } catch (\Exception $e) {
            // Return back with error message
            return back()->withErrors([
                'registration' => 'Registration failed. Please check all required fields and try again. Error: ' . $e->getMessage()
            ])->withInput();
        }
    }

    public function dashboard()
    {
        return view('dashboard.index');
    }

    public function farmers()
    {
        // Get the authenticated farmer
        $user = Auth::user();
        $farmer = Farmer::where('user_id', $user->id)->first();
        
        // Get market prices for the farmer's primary crop
        $marketPrices = MarketPrice::with(['product', 'market'])
            ->whereHas('product', function($query) use ($farmer) {
                $query->where('name', $farmer->primary_crop ?? 'Beans');
            })
            ->latest()
            ->take(5)
            ->get();
            
        // Get recent price alerts for the farmer's crops
        $priceAlerts = PriceAlert::with('product')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();
        
        return view('farmers.index', compact('farmer', 'marketPrices', 'priceAlerts'));
    }

    public function farmerProfile()
    {
        return view('farmers.profile');
    }

    public function farmersSettings()
    {
        return view('farmers.settings');
    }

    public function buyers()
    {
        // Get the authenticated user
        $user = Auth::user();
        
        // Get latest market prices
        $marketPrices = MarketPrice::with(['product', 'market'])
            ->latest()
            ->take(10)
            ->get();
            
        // Get recent orders (placeholder for now)
        $recentOrders = [];
        
        return view('buyers.index', compact('marketPrices', 'recentOrders'));
    }

    public function buyersSettings()
    {
        return view('buyers.settings');
    }

    public function marketPrices()
    {
        return view('market.prices');
    }

    public function weather()
    {
        return view('market.weather');
    }

    public function loans()
    {
        return view('financial.loans');
    }

    public function insurance()
    {
        return view('financial.insurance');
    }

    public function dashboardSettings()
    {
        return view('dashboard.settings');
    }

    // API methods
    public function apiFarmers()
    {
        $farmers = Farmer::all();
        return response()->json($farmers);
    }

    public function apiFarmer($id)
    {
        $farmer = Farmer::find($id);
        if (!$farmer) {
            return response()->json(['error' => 'Farmer not found'], 404);
        }
        return response()->json($farmer);
    }
}