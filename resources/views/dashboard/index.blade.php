<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AgriHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-gray-800 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-leaf text-2xl mr-2"></i>
                    <span class="text-xl font-bold">AgriHub</span>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('dashboard') }}" class="text-gray-300 border-b-2 border-gray-300 pb-1">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>
                    <a href="{{ route('dashboard.settings') }}" class="hover:text-gray-300 transition">
                        <i class="fas fa-cog mr-1"></i> Settings
                    </a>
                    <a href="{{ route('farmers') }}" class="hover:text-gray-300 transition">
                        <i class="fas fa-users mr-1"></i> Farmers
                    </a>
                    <a href="{{ route('buyers') }}" class="hover:text-gray-300 transition">
                        <i class="fas fa-shopping-cart mr-1"></i> Buyers
                    </a>
                    <div class="relative group">
                        <button class="flex items-center hover:text-gray-300 transition">
                            <i class="fas fa-user-circle text-xl"></i>
                            <span class="ml-2">{{ Auth::user()->name }}</span>
                            <i class="fas fa-chevron-down ml-1 text-xs"></i>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-md shadow-lg py-2 hidden group-hover:block z-10">
                            <a href="{{ route('dashboard.settings') }}" class="block px-4 py-2 hover:bg-gray-100">
                                <i class="fas fa-cog mr-2"></i> Settings
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100">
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
            <h1 class="text-3xl font-bold text-gray-800">Welcome, {{ Auth::user()->name }}!</h1>
            <p class="text-gray-600">Manage the AgriHub platform and monitor system performance</p>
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
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Farmers</p>
                        <p class="text-2xl font-bold">142</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                        <i class="fas fa-shopping-cart text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Buyers</p>
                        <p class="text-2xl font-bold">87</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                        <i class="fas fa-coins text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Transactions</p>
                        <p class="text-2xl font-bold">1,254</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Platform Revenue</p>
                        <p class="text-2xl font-bold">RWF 25,000,000</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Overview -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">User Registration Trend</h2>
                <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                    <p class="text-gray-500">Chart visualization would appear here</p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Recent System Activity</h2>
                <div class="space-y-4">
                    <div class="flex items-start">
                        <div class="p-2 rounded-full bg-green-100 text-green-600">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-medium">New farmer registered: John Doe</p>
                            <p class="text-sm text-gray-500">10 minutes ago</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="p-2 rounded-full bg-blue-100 text-blue-600">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-medium">New order placed: Order #9876</p>
                            <p class="text-sm text-gray-500">25 minutes ago</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="p-2 rounded-full bg-yellow-100 text-yellow-600">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-medium">System alert: High CPU usage detected</p>
                            <p class="text-sm text-gray-500">1 hour ago</p>
                        </div>
                    </div>
                    <div class="flex items-start">
                        <div class="p-2 rounded-full bg-purple-100 text-purple-600">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <div class="ml-3">
                            <p class="font-medium">Database backup completed successfully</p>
                            <p class="text-sm text-gray-500">2 hours ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4">AgriHub</h3>
                    <p class="text-gray-300">Connecting farmers, buyers, and financial institutions for a thriving agricultural ecosystem.</p>
                </div>
                <div>
                    <h4 class="text-md font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white">Dashboard</a></li>
                        <li><a href="{{ route('farmers') }}" class="hover:text-white">Farmers</a></li>
                        <li><a href="{{ route('buyers') }}" class="hover:text-white">Buyers</a></li>
                        <li><a href="{{ route('financial.loans') }}" class="hover:text-white">Loans</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-md font-semibold mb-4">Resources</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-white">Farming Guides</a></li>
                        <li><a href="#" class="hover:text-white">Best Practices</a></li>
                        <li><a href="#" class="hover:text-white">Market Analysis</a></li>
                        <li><a href="#" class="hover:text-white">Success Stories</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-md font-semibold mb-4">Contact Us</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><i class="fas fa-envelope mr-2"></i> info@agrihub.com</li>
                        <li><i class="fas fa-phone mr-2"></i> +250 788 000 000</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Kigali, Rwanda</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-300">
                <p>&copy; 2025 AgriHub. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>