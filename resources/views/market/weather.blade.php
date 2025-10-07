<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather Forecast - AgriHub</title>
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
                <a href="{{ route('login') }}" class="hover:text-green-200">Login</a>
                <a href="{{ route('register') }}" class="hover:text-green-200">Register</a>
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
            <h1 class="text-3xl md:text-4xl font-bold mb-4">Agricultural Weather Forecast</h1>
            <p class="text-xl max-w-3xl">Access accurate weather information and agricultural advisories tailored for farming activities in Rwanda.</p>
        </div>
    </section>

    <!-- Current Location and Weather -->
    <section class="py-8 bg-white shadow">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <h2 class="text-2xl font-bold text-green-800">Current Weather</h2>
                    <p class="text-gray-600">Gakenke District, Northern Province</p>
                </div>
                <div class="flex items-center">
                    <div class="relative">
                        <select class="appearance-none bg-gray-50 border border-gray-300 rounded-lg py-2 pl-4 pr-8 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option>Gakenke District</option>
                            <option>Musanze District</option>
                            <option>Rubavu District</option>
                            <option>Huye District</option>
                            <option>Kicukiro District</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Current Weather Card -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="flex items-center mb-6 md:mb-0">
                        <div class="text-6xl font-light mr-6">28°</div>
                        <div>
                            <div class="text-2xl font-bold">Sunny</div>
                            <div class="text-gray-600">Partly cloudy throughout the day</div>
                        </div>
                    </div>
                    <div class="flex space-x-8">
                        <div class="text-center">
                            <div class="text-gray-600">Humidity</div>
                            <div class="text-xl font-bold">65%</div>
                        </div>
                        <div class="text-center">
                            <div class="text-gray-600">Wind</div>
                            <div class="text-xl font-bold">12 km/h</div>
                        </div>
                        <div class="text-center">
                            <div class="text-gray-600">Rainfall</div>
                            <div class="text-xl font-bold">0.2 mm</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 7-Day Forecast -->
            <h2 class="text-2xl font-bold text-green-800 mb-6">7-Day Forecast</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-7 gap-4 mb-12">
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="font-medium">Mon</div>
                    <div class="my-2 text-2xl">☀️</div>
                    <div class="font-bold">28°</div>
                    <div class="text-gray-600">18°</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="font-medium">Tue</div>
                    <div class="my-2 text-2xl">⛅</div>
                    <div class="font-bold">26°</div>
                    <div class="text-gray-600">17°</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="font-medium">Wed</div>
                    <div class="my-2 text-2xl">🌧️</div>
                    <div class="font-bold">24°</div>
                    <div class="text-gray-600">16°</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="font-medium">Thu</div>
                    <div class="my-2 text-2xl">🌧️</div>
                    <div class="font-bold">23°</div>
                    <div class="text-gray-600">15°</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="font-medium">Fri</div>
                    <div class="my-2 text-2xl">⛅</div>
                    <div class="font-bold">25°</div>
                    <div class="text-gray-600">16°</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="font-medium">Sat</div>
                    <div class="my-2 text-2xl">☀️</div>
                    <div class="font-bold">27°</div>
                    <div class="text-gray-600">17°</div>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <div class="font-medium">Sun</div>
                    <div class="my-2 text-2xl">☀️</div>
                    <div class="font-bold">29°</div>
                    <div class="text-gray-600">18°</div>
                </div>
            </div>

            <!-- Agricultural Advisories -->
            <h2 class="text-2xl font-bold text-green-800 mb-6">Agricultural Advisories</h2>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-start mb-4">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <i class="fas fa-seedling text-green-700 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-green-800">Planting Advisory</h3>
                            <p class="text-gray-600">Based on current weather patterns, now is an optimal time for planting maize and beans in your region.</p>
                        </div>
                    </div>
                    <div class="bg-green-50 border-l-4 border-green-500 p-4">
                        <p class="text-green-700"><i class="fas fa-lightbulb mr-2"></i>Tip: Ensure proper spacing between plants to maximize yield.</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-start mb-4">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <i class="fas fa-tint text-blue-700 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-green-800">Irrigation Advisory</h3>
                            <p class="text-gray-600">Moderate rainfall expected this week. Reduce irrigation frequency to avoid waterlogging.</p>
                        </div>
                    </div>
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4">
                        <p class="text-blue-700"><i class="fas fa-info-circle mr-2"></i>Info: Check soil moisture levels before irrigating.</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-start mb-4">
                        <div class="bg-yellow-100 p-3 rounded-full mr-4">
                            <i class="fas fa-exclamation-triangle text-yellow-700 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-green-800">Weather Alert</h3>
                            <p class="text-gray-600">Heavy rains forecasted for Thursday. Take precautions to protect your crops and storage facilities.</p>
                        </div>
                    </div>
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4">
                        <p class="text-yellow-700"><i class="fas fa-shield-alt mr-2"></i>Recommendation: Harvest ripe crops early to prevent losses.</p>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-start mb-4">
                        <div class="bg-purple-100 p-3 rounded-full mr-4">
                            <i class="fas fa-bug text-purple-700 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-green-800">Pest Control Advisory</h3>
                            <p class="text-gray-600">Humid conditions favor the development of fungal diseases. Monitor your crops regularly.</p>
                        </div>
                    </div>
                    <div class="bg-purple-50 border-l-4 border-purple-500 p-4">
                        <p class="text-purple-700"><i class="fas fa-spray-can mr-2"></i>Action: Apply appropriate fungicides as preventive measure.</p>
                    </div>
                </div>
            </div>

            <!-- Premium Weather Services -->
            <div class="mt-12 bg-gradient-to-r from-green-700 to-green-900 rounded-lg shadow-lg p-8 text-white">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="mb-6 md:mb-0">
                        <h2 class="text-2xl font-bold mb-2">Get Precision Weather Insights</h2>
                        <p class="text-green-200">Upgrade to AgriHub Weather Pro for hyperlocal forecasts, SMS alerts, and customized agricultural advisories.</p>
                    </div>
                    <div>
                        <button class="bg-yellow-500 hover:bg-yellow-600 text-green-900 font-bold py-3 px-6 rounded-full transition duration-300">
                            Upgrade to Pro
                        </button>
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
                        <li><a href="{{ route('login') }}" class="text-green-200 hover:text-white">Login</a></li>
                        <li><a href="{{ route('register') }}" class="text-green-200 hover:text-white">Register</a></li>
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
</body>
</html>