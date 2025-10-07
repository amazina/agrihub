<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Settings - AgriHub</title>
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
                    <a href="{{ route('dashboard') }}" class="hover:text-gray-300 transition">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>
                    <a href="{{ route('dashboard.settings') }}" class="text-gray-300 border-b-2 border-gray-300 pb-1">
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
            <h1 class="text-3xl font-bold text-gray-800">Admin Settings</h1>
            <p class="text-gray-600">Manage system settings and administrative preferences</p>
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
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Settings Menu</h2>
                    <ul class="space-y-2">
                        <li>
                            <a href="#account" class="block py-2 px-4 rounded hover:bg-gray-50 text-gray-700 font-medium">
                                <i class="fas fa-user mr-2"></i> Account Settings
                            </a>
                        </li>
                        <li>
                            <a href="#system" class="block py-2 px-4 rounded hover:bg-gray-50 text-gray-600">
                                <i class="fas fa-cogs mr-2"></i> System Settings
                            </a>
                        </li>
                        <li>
                            <a href="#notifications" class="block py-2 px-4 rounded hover:bg-gray-50 text-gray-600">
                                <i class="fas fa-bell mr-2"></i> Notifications
                            </a>
                        </li>
                        <li>
                            <a href="#security" class="block py-2 px-4 rounded hover:bg-gray-50 text-gray-600">
                                <i class="fas fa-shield-alt mr-2"></i> Security
                            </a>
                        </li>
                        <li>
                            <a href="#users" class="block py-2 px-4 rounded hover:bg-gray-50 text-gray-600">
                                <i class="fas fa-users mr-2"></i> User Management
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Settings Content -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Account Settings</h2>
                    
                    <!-- Account Information -->
                    <div id="account" class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Account Information</h3>
                        <form>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="name" class="block text-gray-700 font-medium mb-2">Full Name</label>
                                    <input type="text" id="name" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500" value="{{ Auth::user()->name }}" required>
                                </div>
                                <div>
                                    <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
                                    <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500" value="{{ Auth::user()->email }}" required>
                                </div>
                            </div>
                            
                            <div class="flex justify-end">
                                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                    Update Account
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- System Settings -->
                    <div id="system" class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">System Settings</h3>
                        <form>
                            <div class="mb-6">
                                <label for="site_name" class="block text-gray-700 font-medium mb-2">Site Name</label>
                                <input type="text" id="site_name" name="site_name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500" placeholder="AgriHub">
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="default_currency" class="block text-gray-700 font-medium mb-2">Default Currency</label>
                                    <select id="default_currency" name="default_currency" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500">
                                        <option value="RWF">RWF (Rwandan Franc)</option>
                                        <option value="USD">USD (US Dollar)</option>
                                        <option value="EUR">EUR (Euro)</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="timezone" class="block text-gray-700 font-medium mb-2">Timezone</label>
                                    <select id="timezone" name="timezone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500">
                                        <option value="Africa/Kigali">Africa/Kigali</option>
                                        <option value="UTC">UTC</option>
                                        <option value="America/New_York">America/New_York</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="flex justify-end">
                                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                    Update System Settings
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
                                <input type="password" id="current_password" name="current_password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500" placeholder="••••••••">
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="new_password" class="block text-gray-700 font-medium mb-2">New Password</label>
                                    <input type="password" id="new_password" name="new_password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500" placeholder="••••••••">
                                </div>
                                <div>
                                    <label for="confirm_password" class="block text-gray-700 font-medium mb-2">Confirm New Password</label>
                                    <input type="password" id="confirm_password" name="confirm_password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-gray-500" placeholder="••••••••">
                                </div>
                            </div>
                            
                            <div class="flex justify-end">
                                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300">
                                    Change Password
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- User Management -->
                    <div id="users">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">User Management</h3>
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="font-medium text-gray-700">Registered Users</h4>
                                <button class="bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded-lg transition duration-300">
                                    <i class="fas fa-plus mr-1"></i> Add User
                                </button>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full bg-white">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="py-2 px-4 border-b text-left">Name</th>
                                            <th class="py-2 px-4 border-b text-left">Email</th>
                                            <th class="py-2 px-4 border-b text-left">Role</th>
                                            <th class="py-2 px-4 border-b text-left">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="py-2 px-4 border-b">John Farmer</td>
                                            <td class="py-2 px-4 border-b">john@example.com</td>
                                            <td class="py-2 px-4 border-b"><span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Farmer</span></td>
                                            <td class="py-2 px-4 border-b">
                                                <button class="text-blue-600 hover:text-blue-900 mr-2">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="text-red-600 hover:text-red-900">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="py-2 px-4 border-b">Jane Buyer</td>
                                            <td class="py-2 px-4 border-b">jane@example.com</td>
                                            <td class="py-2 px-4 border-b"><span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Buyer</span></td>
                                            <td class="py-2 px-4 border-b">
                                                <button class="text-blue-600 hover:text-blue-900 mr-2">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="text-red-600 hover:text-red-900">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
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