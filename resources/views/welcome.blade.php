<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriHub - Connecting Farmers and Buyers in Rwanda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-green-50">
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
    <section class="bg-gradient-to-r from-green-700 to-green-900 text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">Empowering Rwanda's Agricultural Sector</h1>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Connecting farmers with buyers, providing market information, and offering financial services for a thriving agricultural economy.</p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('register') }}" class="bg-yellow-500 hover:bg-yellow-600 text-green-900 font-bold py-3 px-6 rounded-full text-lg transition duration-300">Join as Farmer</a>
                <a href="{{ route('register') }}" class="bg-white hover:bg-gray-100 text-green-800 font-bold py-3 px-6 rounded-full text-lg transition duration-300">Join as Buyer</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-green-800">Our Services</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                    <i class="fas fa-exchange-alt text-4xl text-green-700 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Marketplace</h3>
                    <p class="text-gray-600">Connect directly with buyers and sellers across Rwanda for fair trade and better prices.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                    <i class="fas fa-chart-line text-4xl text-green-700 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Market Information</h3>
                    <p class="text-gray-600">Access real-time market prices, weather forecasts, and agricultural tips.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg text-center">
                    <i class="fas fa-money-bill-wave text-4xl text-green-700 mb-4"></i>
                    <h3 class="text-xl font-bold mb-2">Financial Services</h3>
                    <p class="text-gray-600">Get access to loans, insurance, and other financial products tailored for farmers.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="bg-green-100 py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-green-800">Impact in Numbers</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-green-700">5,000+</div>
                    <div class="text-gray-600">Farmers Connected</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-green-700">200+</div>
                    <div class="text-gray-600">Buyers Registered</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-green-700">RF 2.5M+</div>
                    <div class="text-gray-600">Transactions Processed</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-green-700">15+</div>
                    <div class="text-gray-600">Districts Covered</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-green-800">What Farmers Say</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center mr-4">
                            <span class="text-green-800 font-bold">JM</span>
                        </div>
                        <div>
                            <h4 class="font-bold">Jean Marie</h4>
                            <p class="text-green-600">Coffee Farmer, Gakenke District</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"AgriHub helped me connect with buyers in Kigali who pay fair prices for my coffee. My income has increased by 40% since I joined!"</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center mr-4">
                            <span class="text-green-800 font-bold">UD</span>
                        </div>
                        <div>
                            <h4 class="font-bold">Uwimana Diane</h4>
                            <p class="text-green-600">Banana Farmer, Musanze District</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"The weather information and market prices on AgriHub have helped me make better decisions about when to harvest and sell my produce."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-green-800 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Ready to Transform Your Agricultural Business?</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Join thousands of farmers and buyers already using AgriHub to grow their businesses.</p>
            <a href="{{ route('register') }}" class="bg-yellow-500 hover:bg-yellow-600 text-green-900 font-bold py-3 px-8 rounded-full text-lg transition duration-300">Get Started Today</a>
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