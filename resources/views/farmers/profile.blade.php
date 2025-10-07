<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - AgriHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Sidebar -->
    <div class="flex">
        <div class="w-64 bg-green-800 text-white min-h-screen">
            <div class="p-4 border-b border-green-700">
                <div class="flex items-center">
                    <i class="fas fa-leaf text-2xl mr-2"></i>
                    <h1 class="text-xl font-bold">AgriHub</h1>
                </div>
            </div>
            <nav class="mt-6">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-green-200 hover:bg-green-700">
                    <i class="fas fa-home mr-3"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('farmers.profile') }}" class="flex items-center px-4 py-3 bg-green-900 text-white">
                    <i class="fas fa-user mr-3"></i>
                    <span>My Profile</span>
                </a>
                <a href="{{ route('market.prices') }}" class="flex items-center px-4 py-3 text-green-200 hover:bg-green-700">
                    <i class="fas fa-chart-line mr-3"></i>
                    <span>Market Prices</span>
                </a>
                <a href="{{ route('market.weather') }}" class="flex items-center px-4 py-3 text-green-200 hover:bg-green-700">
                    <i class="fas fa-cloud-sun mr-3"></i>
                    <span>Weather Forecast</span>
                </a>
                <a href="{{ route('financial.loans') }}" class="flex items-center px-4 py-3 text-green-200 hover:bg-green-700">
                    <i class="fas fa-money-bill-wave mr-3"></i>
                    <span>Financial Services</span>
                </a>
                <a href="#" class="flex items-center px-4 py-3 text-green-200 hover:bg-green-700">
                    <i class="fas fa-shopping-cart mr-3"></i>
                    <span>Marketplace</span>
                </a>
                <a href="#" class="flex items-center px-4 py-3 text-green-200 hover:bg-green-700">
                    <i class="fas fa-cog mr-3"></i>
                    <span>Settings</span>
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <!-- Top Bar -->
            <div class="bg-white shadow">
                <div class="flex justify-between items-center p-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800">My Profile</h2>
                        <p class="text-gray-600">Manage your personal information</p>
                    </div>
                    <div class="flex items-center">
                        <button class="mr-4 text-gray-600 hover:text-gray-800">
                            <i class="fas fa-bell"></i>
                        </button>
                        <div class="relative">
                            <button class="flex items-center text-gray-600">
                                <img class="w-8 h-8 rounded-full mr-2" src="https://ui-avatars.com/api/?name=Jean+Marie&background=4ade80&color=fff" alt="User">
                                <span>Jean Marie</span>
                                <i class="fas fa-chevron-down ml-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Content -->
            <div class="p-6">
                <div class="bg-white rounded-lg shadow p-6 mb-8">
                    <div class="flex flex-col md:flex-row items-center mb-6">
                        <div class="relative mb-4 md:mb-0 md:mr-8">
                            <img class="w-24 h-24 rounded-full" src="https://ui-avatars.com/api/?name=Jean+Marie&background=4ade80&color=fff&size=96" alt="Profile">
                            <button class="absolute bottom-0 right-0 bg-green-600 text-white rounded-full p-2 hover:bg-green-700">
                                <i class="fas fa-camera"></i>
                            </button>
                        </div>
                        <div class="text-center md:text-left">
                            <h3 class="text-2xl font-bold">Jean Marie Kabanda</h3>
                            <p class="text-gray-600">Coffee Farmer</p>
                            <div class="flex flex-wrap justify-center md:justify-start mt-2">
                                <span class="bg-green-100 text-green-800 text-sm px-3 py-1 rounded-full mr-2 mb-2">Gakenke District</span>
                                <span class="bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full mr-2 mb-2">Member since 2023</span>
                                <span class="bg-yellow-100 text-yellow-800 text-sm px-3 py-1 rounded-full mb-2">Verified</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Personal Information -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-lg shadow p-6 mb-6">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-lg font-semibold">Personal Information</h3>
                                <button class="text-green-600 hover:text-green-800">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Full Name</label>
                                    <p class="mt-1">Jean Marie Kabanda</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Email Address</label>
                                    <p class="mt-1">jeanmarie@example.com</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Phone Number</label>
                                    <p class="mt-1">+250 788 123 456</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Date of Birth</label>
                                    <p class="mt-1">June 15, 1985</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Gender</label>
                                    <p class="mt-1">Male</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">National ID</label>
                                    <p class="mt-1">1198506150001234</p>
                                </div>
                            </div>
                        </div>

                        <!-- Farm Information -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-lg font-semibold">Farm Information</h3>
                                <button class="text-green-600 hover:text-green-800">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">District</label>
                                    <p class="mt-1">Gakenke</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Sector</label>
                                    <p class="mt-1">Mukarange</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Cell</label>
                                    <p class="mt-1">Rugarama</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Village</label>
                                    <p class="mt-1">Kigarama</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Farm Size</label>
                                    <p class="mt-1">2.5 hectares</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Primary Crop</label>
                                    <p class="mt-1">Coffee Beans</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Secondary Crops</label>
                                    <p class="mt-1">Bananas, Beans</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Farming Since</label>
                                    <p class="mt-1">2010</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div>
                        <!-- Verification Status -->
                        <div class="bg-white rounded-lg shadow p-6 mb-6">
                            <h3 class="text-lg font-semibold mb-4">Verification Status</h3>
                            <div class="space-y-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                        <i class="fas fa-check text-green-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-medium">Phone Number</p>
                                        <p class="text-sm text-gray-500">Verified</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                        <i class="fas fa-check text-green-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-medium">National ID</p>
                                        <p class="text-sm text-gray-500">Verified</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                                        <i class="fas fa-check text-green-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-medium">Farm Location</p>
                                        <p class="text-sm text-gray-500">Verified</p>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center">
                                        <i class="fas fa-exclamation text-yellow-600"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="font-medium">Bank Account</p>
                                        <p class="text-sm text-gray-500">Not verified</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Membership Benefits -->
                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-semibold mb-4">Membership Benefits</h3>
                            <ul class="space-y-3">
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                    <span>Access to premium market information</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                    <span>Priority customer support</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                    <span>Lower transaction fees</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                    <span>Access to financial services</span>
                                </li>
                                <li class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                    <span>Training and workshops</span>
                                </li>
                            </ul>
                            <button class="w-full mt-4 bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg">
                                Upgrade Membership
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>