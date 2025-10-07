<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Settings - AgriHub</title>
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
                    <a href="{{ route('farmers') }}" class="hover:text-green-200 transition">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>
                    <a href="{{ route('farmers.profile') }}" class="hover:text-green-200 transition">
                        <i class="fas fa-user mr-1"></i> Profile
                    </a>
                    <a href="{{ route('farmers.settings') }}" class="text-green-200 border-b-2 border-green-200 pb-1">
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
            <h1 class="text-3xl font-bold text-green-800">Settings</h1>
            <p class="text-gray-600">Manage your account settings and preferences</p>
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

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">There were errors with your submission:</h3>
                        <div class="mt-2 text-sm text-red-700">
                            <ul role="list" class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Settings Menu -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-green-800 mb-4">Settings Menu</h2>
                    <ul class="space-y-2">
                        <li>
                            <a href="#account" class="block py-2 px-4 rounded hover:bg-green-50 text-green-700 font-medium">
                                <i class="fas fa-user mr-2"></i> Account Settings
                            </a>
                        </li>
                        <li>
                            <a href="#profile" class="block py-2 px-4 rounded hover:bg-green-50 text-gray-600">
                                <i class="fas fa-address-card mr-2"></i> Profile Information
                            </a>
                        </li>
                        <li>
                            <a href="#notifications" class="block py-2 px-4 rounded hover:bg-green-50 text-gray-600">
                                <i class="fas fa-bell mr-2"></i> Notifications
                            </a>
                        </li>
                        <li>
                            <a href="#security" class="block py-2 px-4 rounded hover:bg-green-50 text-gray-600">
                                <i class="fas fa-shield-alt mr-2"></i> Security
                            </a>
                        </li>
                        <li>
                            <a href="#preferences" class="block py-2 px-4 rounded hover:bg-green-50 text-gray-600">
                                <i class="fas fa-sliders-h mr-2"></i> Preferences
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Settings Content -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold text-green-800 mb-6">Account Settings</h2>
                    
                    <!-- Account Information -->
                    <div id="account" class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Account Information</h3>
                        <form>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="name" class="block text-gray-700 font-medium mb-2">Full Name</label>
                                    <input type="text" id="name" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" value="{{ Auth::user()->name }}" required>
                                </div>
                                <div>
                                    <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
                                    <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" value="{{ Auth::user()->email }}" required>
                                </div>
                            </div>
                            
                            <div class="flex justify-end">
                                <button type="submit" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                    Update Account
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Profile Information -->
                    <div id="profile" class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Profile Information</h3>
                        <form>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="phone" class="block text-gray-700 font-medium mb-2">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="+250 788 000 000">
                                </div>
                                <div>
                                    <label for="district" class="block text-gray-700 font-medium mb-2">District</label>
                                    <select id="district" name="district" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500">
                                        <option value="">Select District</option>
                                        <option value="kigali">Kigali City</option>
                                        <option value="eastern">Eastern Province</option>
                                        <option value="western">Western Province</option>
                                        <option value="northern">Northern Province</option>
                                        <option value="southern">Southern Province</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="sector" class="block text-gray-700 font-medium mb-2">Sector</label>
                                    <input type="text" id="sector" name="sector" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Sector">
                                </div>
                                <div>
                                    <label for="cell" class="block text-gray-700 font-medium mb-2">Cell</label>
                                    <input type="text" id="cell" name="cell" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Cell">
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="village" class="block text-gray-700 font-medium mb-2">Village</label>
                                    <input type="text" id="village" name="village" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Village">
                                </div>
                                <div>
                                    <label for="farm_size" class="block text-gray-700 font-medium mb-2">Farm Size (acres)</label>
                                    <input type="number" step="0.01" id="farm_size" name="farm_size" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="0.00">
                                </div>
                            </div>
                            
                            <div class="mb-6">
                                <label for="primary_crop" class="block text-gray-700 font-medium mb-2">Primary Crop</label>
                                <input type="text" id="primary_crop" name="primary_crop" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="Primary Crop">
                            </div>
                            
                            <div class="flex justify-end">
                                <button type="submit" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                    Update Profile
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Security Settings -->
                    <div id="security" class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Security Settings</h3>
                        <form>
                            <div class="mb-6">
                                <label for="current_password" class="block text-gray-700 font-medium mb-2">Current Password</label>
                                <input type="password" id="current_password" name="current_password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="••••••••">
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="new_password" class="block text-gray-700 font-medium mb-2">New Password</label>
                                    <input type="password" id="new_password" name="new_password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="••••••••">
                                </div>
                                <div>
                                    <label for="confirm_password" class="block text-gray-700 font-medium mb-2">Confirm New Password</label>
                                    <input type="password" id="confirm_password" name="confirm_password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500" placeholder="••••••••">
                                </div>
                            </div>
                            
                            <div class="flex justify-end">
                                <button type="submit" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                    Change Password
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Preferences -->
                    <div id="preferences">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Preferences</h3>
                        <form>
                            <div class="mb-6">
                                <label class="block text-gray-700 font-medium mb-2">Email Notifications</label>
                                <div class="flex items-center mb-2">
                                    <input type="checkbox" id="notify_market" name="notify_market" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                                    <label for="notify_market" class="ml-2 block text-gray-700">Market price updates</label>
                                </div>
                                <div class="flex items-center mb-2">
                                    <input type="checkbox" id="notify_weather" name="notify_weather" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                                    <label for="notify_weather" class="ml-2 block text-gray-700">Weather alerts</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" id="notify_news" name="notify_news" class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                                    <label for="notify_news" class="ml-2 block text-gray-700">Agricultural news</label>
                                </div>
                            </div>
                            
                            <div class="flex justify-end">
                                <button type="submit" class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                    Save Preferences
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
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