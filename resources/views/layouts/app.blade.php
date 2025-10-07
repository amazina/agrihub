<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AgriHub - Agricultural Market Platform')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @yield('styles')
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-green-800 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <i class="fas fa-leaf text-2xl mr-2"></i>
                    <h1 class="text-2xl font-bold">AgriHub</h1>
                </div>
                <nav class="hidden md:flex space-x-6">
                    @auth
                        @if(Auth::user()->role === 'farmer')
                            <a href="{{ route('farmers') }}" class="hover:text-green-200 {{ request()->routeIs('farmers') ? 'text-green-200 border-b-2 border-green-200' : '' }}">Dashboard</a>
                        @elseif(Auth::user()->role === 'buyer')
                            <a href="{{ route('buyers') }}" class="hover:text-green-200 {{ request()->routeIs('buyers') ? 'text-green-200 border-b-2 border-green-200' : '' }}">Dashboard</a>
                        @elseif(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-green-200 {{ request()->routeIs('admin.dashboard') ? 'text-green-200 border-b-2 border-green-200' : '' }}">Dashboard</a>
                        @endif
                        <a href="{{ route('market.prices') }}" class="hover:text-green-200 {{ request()->routeIs('market.prices') ? 'text-green-200 border-b-2 border-green-200' : '' }}">Market Prices</a>
                        <a href="{{ route('profile') }}" class="hover:text-green-200">Profile</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-green-200">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-green-200 {{ request()->routeIs('login') ? 'text-green-200 border-b-2 border-green-200' : '' }}">Login</a>
                        <a href="{{ route('register') }}" class="hover:text-green-200 {{ request()->routeIs('register') ? 'text-green-200 border-b-2 border-green-200' : '' }}">Register</a>
                    @endauth
                </nav>
                <button class="md:hidden text-xl">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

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
                                <li><a href="{{ route('admin.dashboard') }}" class="text-green-200 hover:text-white">Dashboard</a></li>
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

    @yield('scripts')
</body>
</html>