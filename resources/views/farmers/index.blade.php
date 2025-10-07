<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Dashboard - AgriHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-green-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-green-800 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-leaf text-2xl mr-2"></i>
                    <span class="text-xl font-bold">AgriHub</span>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('farmers') }}" class="text-green-200 border-b-2 border-green-200 pb-1">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>
                    <a href="{{ route('farmers.profile') }}" class="hover:text-green-200 transition">
                        <i class="fas fa-user mr-1"></i> Profile
                    </a>
                    <a href="{{ route('farmers.settings') }}" class="hover:text-green-200 transition">
                        <i class="fas fa-cog mr-1"></i> Settings
                    </a>
                    <a href="{{ route('market.prices') }}" class="hover:text-green-200 transition">
                        <i class="fas fa-chart-line mr-1"></i> Market Prices
                    </a>
                    <a href="{{ route('market.weather') }}" class="hover:text-green-200 transition">
                        <i class="fas fa-cloud-sun mr-1"></i> Weather
                    </a>
                    <div class="relative group">
                        <button class="flex items-center hover:text-green-200 transition">
                            <i class="fas fa-user-circle text-xl"></i>
                            <span class="ml-2">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white text-green-800 rounded-md shadow-lg py-2 hidden group-hover:block z-10">
                            <a href="{{ route('farmers.profile') }}" class="block px-4 py-2 hover:bg-green-100">
                                <i class="fas fa-user mr-2"></i> Profile
                            </a>
                            <a href="{{ route('farmers.settings') }}" class="block px-4 py-2 hover:bg-green-100">
                                <i class="fas fa-cog mr-2"></i> Settings
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-green-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-green-800">Welcome, {{ Auth::user()->name }}!</h1>
            <p class="text-gray-600">Manage your farm and connect with buyers</p>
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
                        <i class="fas fa-seedling text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Current Crops</p>
                        <p class="text-2xl font-bold">{{ $farmer->primary_crop ?? 'Not specified' }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-shopping-cart text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Pending Orders</p>
                        <p class="text-2xl font-bold">0</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="fas fa-coins text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Earnings</p>
                        <p class="text-2xl font-bold">RWF 0</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Farm Size</p>
                        <p class="text-2xl font-bold">{{ $farmer->farm_size ?? 0 }} acres</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-green-800 mb-4">Recent Activity</h2>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="p-2 rounded-full bg-green-100 text-green-600">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-medium">Order #1234 completed</p>
                            <p class="text-sm text-gray-500">2 hours ago</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="p-2 rounded-full bg-blue-100 text-blue-600">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-medium">New order received</p>
                            <p class="text-sm text-gray-500">5 hours ago</p>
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
                <h2 class="text-xl font-bold text-green-800 mb-4">Market Insights</h2>
                <div class="space-y-4">
                    @forelse($marketPrices as $price)
                    <div class="flex justify-between items-center pb-2 border-b">
                        <span>{{ $price->product->name ?? 'Unknown Product' }}</span>
                        <span class="font-bold">RWF {{ number_format($price->price, 2) }}/kg</span>
                        @if($price->change_percentage > 0)
                            <span class="text-green-600">↑ {{ number_format($price->change_percentage, 2) }}%</span>
                        @elseif($price->change_percentage < 0)
                            <span class="text-red-600">↓ {{ number_format(abs($price->change_percentage), 2) }}%</span>
                        @else
                            <span class="text-gray-600">→ {{ number_format($price->change_percentage, 2) }}%</span>
                        @endif
                    </div>
                    @empty
                    <div class="flex justify-between items-center pb-2 border-b">
                        <span>No market prices available</span>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Alerts -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-bold text-green-800 mb-4">Recent Alerts</h2>
            <div class="space-y-4">
                @forelse($priceAlerts as $alert)
                <div class="flex items-start">
                    <div class="p-2 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium">Price alert for {{ $alert->product->name ?? 'Unknown Product' }}</p>
                        <p class="text-sm text-gray-500">Target price: RWF {{ number_format($alert->target_price, 2) }}</p>
                    </div>
                </div>
                @empty
                <div class="flex items-start">
                    <div class="p-2 rounded-full bg-green-100 text-green-600">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium">No recent alerts</p>
                        <p class="text-sm text-gray-500">Set up price alerts to get notified</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <footer class="bg-green-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4">AgriHub</h3>
                    <p class="text-green-200">Connecting farmers, buyers, and financial institutions for a thriving agricultural ecosystem.</p>
                </div>
                <div>
                    <h4 class="text-md font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-green-200">
                        <li><a href="{{ route('farmers') }}" class="hover:text-white">Dashboard</a></li>
                        <li><a href="{{ route('market.prices') }}" class="hover:text-white">Market Prices</a></li>
                        <li><a href="{{ route('market.weather') }}" class="hover:text-white">Weather</a></li>
                        <li><a href="{{ route('financial.loans') }}" class="hover:text-white">Loans</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-md font-semibold mb-4">Resources</h4>
                    <ul class="space-y-2 text-green-200">
                        <li><a href="#" class="hover:text-white">Farming Guides</a></li>
                        <li><a href="#" class="hover:text-white">Best Practices</a></li>
                        <li><a href="#" class="hover:text-white">Market Analysis</a></li>
                        <li><a href="#" class="hover:text-white">Success Stories</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-md font-semibold mb-4">Contact Us</h4>
                    <ul class="space-y-2 text-green-200">
                        <li><i class="fas fa-envelope mr-2"></i> info@agrihub.com</li>
                        <li><i class="fas fa-phone mr-2"></i> +250 788 000 000</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Kigali, Rwanda</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-green-700 mt-8 pt-6 text-center text-green-200">
                <p>&copy; 2025 AgriHub. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>