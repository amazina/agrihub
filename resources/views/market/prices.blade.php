<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Market Prices - AgriHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-green-800 text-white">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center">
                <i class="fas fa-leaf text-2xl mr-2"></i>
                <h1 class="text-2xl font-bold">AgriHub</h1>
            </div>
            <nav class="hidden md:flex space-x-6">
                @auth
                    @if(Auth::user()->role === 'farmer')
                        <a href="{{ route('farmers') }}" class="hover:text-green-200">Dashboard</a>
                    @elseif(Auth::user()->role === 'buyer')
                        <a href="{{ route('buyers') }}" class="hover:text-green-200">Dashboard</a>
                    @elseif(Auth::user()->role === 'admin')
                        <a href="{{ route('dashboard') }}" class="hover:text-green-200">Dashboard</a>
                    @endif
                    <a href="{{ route('market.prices') }}" class="hover:text-green-200">Market Prices</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-green-200">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-green-200">Login</a>
                    <a href="{{ route('register') }}" class="hover:text-green-200">Register</a>
                @endauth
                <a href="{{ route('market.prices') }}" class="hover:text-green-200">Market Prices</a>
                <a href="{{ route('farmers') }}" class="hover:text-green-200">For Farmers</a>
                <a href="{{ route('buyers') }}" class="hover:text-green-200">For Buyers</a>
            </nav>
            <button class="md:hidden text-xl">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-green-700 to-green-900 text-white py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl md:text-4xl font-bold mb-4">Real-Time Market Prices</h1>
            <p class="text-xl max-w-3xl">Access up-to-date agricultural commodity prices across different markets in Rwanda to make informed buying and selling decisions.</p>
        </div>
    </section>

    <!-- Filters and Search -->
    <section class="py-8 bg-white shadow">
        <div class="container mx-auto px-4">
            <form method="GET" action="{{ route('market.prices') }}">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <h2 class="text-2xl font-bold text-green-800">Current Market Prices</h2>
                        <p class="text-gray-600">Last updated: {{ now()->format('F j, Y \a\t g:i A') }}</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <div class="relative">
                            <select name="region_id" class="appearance-none bg-gray-50 border border-gray-300 rounded-lg py-2 pl-4 pr-8 focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">All Regions</option>
                                @foreach($regions as $region)
                                    <option value="{{ $region->id }}" {{ request('region_id') == $region->id ? 'selected' : '' }}>{{ $region->name }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="relative">
                            <select name="category_id" class="appearance-none bg-gray-50 border border-gray-300 rounded-lg py-2 pl-4 pr-8 focus:outline-none focus:ring-2 focus:ring-green-500">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="relative">
                            <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}" class="bg-gray-50 border border-gray-300 rounded-lg py-2 pl-10 pr-4 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-search text-gray-400"></i>
                            </div>
                        </div>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Price Table -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-green-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase tracking-wider">Product</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase tracking-wider">Category</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase tracking-wider">Region</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase tracking-wider">Market</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase tracking-wider">Price (RF)</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase tracking-wider">Change</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase tracking-wider">Last Updated</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($prices as $price)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-seedling text-green-700"></i>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $price->product->name ?? 'Unknown Product' }}</div>
                                            <div class="text-sm text-gray-500">{{ $price->product->variety ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $price->product->category->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $price->market->region->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $price->market->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">RWF {{ number_format($price->price, 2) }}/{{ $price->product->unit ?? 'kg' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm {{ $price->change_percentage >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    <i class="fas {{ $price->change_percentage >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' }} mr-1"></i> {{ abs($price->change_percentage) }}%
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $price->last_updated ? $price->last_updated->diffForHumans() : 'N/A' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                                    No market prices available at the moment.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($prices->hasPages())
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    {{ $prices->links() }}
                </div>
                @endif
            </div>

            <!-- Price Trends -->
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-green-800 mb-6">Price Trends</h2>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-lg font-semibold mb-4">Coffee Prices (Last 30 Days)</h3>
                        <div class="h-64 flex items-center justify-center bg-gray-50 rounded">
                            <p class="text-gray-500">Price Trend Visualization</p>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h3 class="text-lg font-semibold mb-4">Maize Prices (Last 30 Days)</h3>
                        <div class="h-64 flex items-center justify-center bg-gray-50 rounded">
                            <p class="text-gray-500">Price Trend Visualization</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Premium Access -->
    <section class="bg-green-50 py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-green-800 mb-4">Get Premium Market Insights</h2>
                <p class="text-xl text-gray-600 mb-8">Upgrade to AgriHub Premium for advanced analytics, price forecasts, and personalized market recommendations.</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-lg shadow p-6">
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
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg">Current Plan</button>
                    </div>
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
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg">Upgrade Now</button>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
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
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg">Contact Sales</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-green-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-leaf text-2xl mr-2"></i>
                        <h3 class="text-2xl font-bold">AgriHub</h3>
                    </div>
                    <p class="text-green-200">Empowering Rwanda's agricultural sector through technology and innovation.</p>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        @auth
                            @if(Auth::user()->role === 'farmer')
                                <li><a href="{{ route('farmers') }}" class="text-green-200 hover:text-white">Dashboard</a></li>
                            @elseif(Auth::user()->role === 'buyer')
                                <li><a href="{{ route('buyers') }}" class="text-green-200 hover:text-white">Dashboard</a></li>
                            @elseif(Auth::user()->role === 'admin')
                                <li><a href="{{ route('dashboard') }}" class="text-green-200 hover:text-white">Dashboard</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('login') }}" class="text-green-200 hover:text-white">Login</a></li>
                            <li><a href="{{ route('register') }}" class="text-green-200 hover:text-white">Register</a></li>
                        @endauth
                        <li><a href="{{ route('market.prices') }}" class="text-green-200 hover:text-white">Market Prices</a></li>
                        <li><a href="{{ route('financial.loans') }}" class="text-green-200 hover:text-white">Financial Services</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Services</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('farmers') }}" class="text-green-200 hover:text-white">For Farmers</a></li>
                        <li><a href="{{ route('buyers') }}" class="text-green-200 hover:text-white">For Buyers</a></li>
                        <li><a href="{{ route('market.prices') }}" class="text-green-200 hover:text-white">Market Information</a></li>
                        <li><a href="{{ route('financial.loans') }}" class="text-green-200 hover:text-white">Loans & Insurance</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Contact Us</h4>
                    <ul class="space-y-2 text-green-200">
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Kigali, Rwanda</li>
                        <li><i class="fas fa-phone mr-2"></i> +250 788 000 000</li>
                        <li><i class="fas fa-envelope mr-2"></i> info@agrihub.rw</li>
                    </ul>
                    <div class="flex space-x-4 mt-4">
                        <a href="#" class="text-green-200 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-green-200 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-green-200 hover:text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-green-200 hover:text-white"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-green-700 mt-8 pt-8 text-center text-green-200">
                <p>&copy; 2025 AgriHub. All rights reserved.</p>
            </div>
        </div>
    </footer>
<script>
// Fetch real market data
async function fetchMarketPrices(region = 'all', category = 'all') {
    try {
        const response = await fetch(`/api/market-prices?region=${region}&category=${category}`);
        const prices = await response.json();
        updatePriceTable(prices);
    } catch (error) {
        console.error('Error fetching market prices:', error);
    }
}

// Update table with real data
function updatePriceTable(prices) {
    const tbody = document.querySelector('tbody');
    tbody.innerHTML = '';
    
    prices.forEach(price => {
        const row = document.createElement('tr');
        const changeClass = price.change_percentage >= 0 ? 'text-green-600' : 'text-red-600';
        const changeIcon = price.change_percentage >= 0 ? 'fa-arrow-up' : 'fa-arrow-down';
        
        row.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas ${price.product.icon} text-green-700"></i>
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900">${price.product.name}</div>
                        <div class="text-sm text-gray-500">${price.product.variety}</div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${price.product.category.name}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${price.market.region.name}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${price.market.name}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">${price.price}/${price.product.unit}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm ${changeClass}">
                <i class="fas ${changeIcon} mr-1"></i> ${Math.abs(price.change_percentage)}%
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatTimeAgo(price.last_updated)}</td>
        `;
        tbody.appendChild(row);
    });
}

// Handle filter changes
document.querySelectorAll('select').forEach(select => {
    select.addEventListener('change', function() {
        const region = document.querySelector('select:nth-child(1)').value;
        const category = document.querySelector('select:nth-child(2)').value;
        fetchMarketPrices(region, category);
    });
});

// Search functionality
document.querySelector('input[type="text"]').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const productName = row.querySelector('td:first-child .text-sm.font-medium').textContent.toLowerCase();
        row.style.display = productName.includes(searchTerm) ? '' : 'none';
    });
});

// Initial load
document.addEventListener('DOMContentLoaded', function() {
    fetchMarketPrices();
});
</script>
</body>
</html>