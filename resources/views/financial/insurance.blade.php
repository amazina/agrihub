<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insurance - AgriHub</title>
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
            <h1 class="text-3xl md:text-4xl font-bold mb-4">Agricultural Insurance</h1>
            <p class="text-xl max-w-3xl">Protect your farm and crops against unforeseen risks with comprehensive insurance coverage tailored for Rwandan farmers.</p>
        </div>
    </section>

    <!-- Navigation Tabs -->
    <section class="py-8 bg-white shadow">
        <div class="container mx-auto px-4">
            <div class="flex border-b">
                <a href="{{ route('financial.loans') }}" class="py-4 px-6 font-medium text-gray-500 hover:text-green-700">Loans</a>
                <a href="{{ route('financial.insurance') }}" class="py-4 px-6 font-medium text-green-700 border-b-2 border-green-700">Insurance</a>
                <a href="#" class="py-4 px-6 font-medium text-gray-500 hover:text-green-700">Savings</a>
                <a href="#" class="py-4 px-6 font-medium text-gray-500 hover:text-green-700">Payment Solutions</a>
            </div>
        </div>
    </section>

    <!-- Insurance Products -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold text-green-800 mb-6">Insurance Products</h2>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-green-700 text-white p-6">
                        <h3 class="text-xl font-bold">Crop Insurance</h3>
                        <p class="text-green-200">Protection against crop failure due to natural disasters</p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Drought coverage</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Flood protection</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Hail damage coverage</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Pest and disease protection</span>
                            </li>
                        </ul>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            Get Quote
                        </button>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-green-700 text-white p-6">
                        <h3 class="text-xl font-bold">Livestock Insurance</h3>
                        <p class="text-green-200">Protection for your livestock against death and illness</p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Death coverage</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Accident protection</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Theft coverage</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Medical expenses</span>
                            </li>
                        </ul>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            Get Quote
                        </button>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-green-700 text-white p-6">
                        <h3 class="text-xl font-bold">Farm Equipment Insurance</h3>
                        <p class="text-green-200">Protection for your farming machinery and tools</p>
                    </div>
                    <div class="p-6">
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Theft protection</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Fire and explosion coverage</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Accidental damage</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-green-500 mt-1 mr-2"></i>
                                <span>Mechanical breakdown</span>
                            </li>
                        </ul>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            Get Quote
                        </button>
                    </div>
                </div>
            </div>

            <!-- How It Works -->
            <h2 class="text-2xl font-bold text-green-800 mb-6">How AgriHub Insurance Works</h2>
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-700">1</span>
                        </div>
                        <h3 class="font-bold mb-2">Get a Quote</h3>
                        <p class="text-gray-600 text-sm">Select your insurance product and get an instant quote</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-700">2</span>
                        </div>
                        <h3 class="font-bold mb-2">Apply Online</h3>
                        <p class="text-gray-600 text-sm">Complete our simple online application form</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-700">3</span>
                        </div>
                        <h3 class="font-bold mb-2">Pay Premium</h3>
                        <p class="text-gray-600 text-sm">Make payment through mobile money or bank transfer</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-700">4</span>
                        </div>
                        <h3 class="font-bold mb-2">Coverage Starts</h3>
                        <p class="text-gray-600 text-sm">Your insurance coverage begins immediately</p>
                    </div>
                </div>
            </div>

            <!-- Claims Process -->
            <h2 class="text-2xl font-bold text-green-800 mb-6">Making a Claim</h2>
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-xl font-bold mb-4">Simple Claims Process</h3>
                        <ol class="space-y-4">
                            <li class="flex">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <span class="text-green-700 font-bold">1</span>
                                </div>
                                <div>
                                    <h4 class="font-bold">Report Incident</h4>
                                    <p class="text-gray-600">Notify us immediately about the incident through our mobile app or hotline</p>
                                </div>
                            </li>
                            <li class="flex">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <span class="text-green-700 font-bold">2</span>
                                </div>
                                <div>
                                    <h4 class="font-bold">Submit Documentation</h4>
                                    <p class="text-gray-600">Provide required documents and evidence of loss</p>
                                </div>
                            </li>
                            <li class="flex">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <span class="text-green-700 font-bold">3</span>
                                </div>
                                <div>
                                    <h4 class="font-bold">Assessment</h4>
                                    <p class="text-gray-600">Our team will assess the claim and verify details</p>
                                </div>
                            </li>
                            <li class="flex">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <span class="text-green-700 font-bold">4</span>
                                </div>
                                <div>
                                    <h4 class="font-bold">Settlement</h4>
                                    <p class="text-gray-600">Upon approval, compensation will be transferred to your account</p>
                                </div>
                            </li>
                        </ol>
                    </div>
                    <div class="bg-green-50 rounded-lg p-6">
                        <h3 class="text-xl font-bold text-green-800 mb-4">Need Help?</h3>
                        <p class="text-gray-600 mb-6">Our insurance experts are available to assist you with any questions about our products or the claims process.</p>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-phone text-green-700"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Call Us</p>
                                    <p class="text-gray-600">+250 788 000 000</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-envelope text-green-700"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Email Us</p>
                                    <p class="text-gray-600">insurance@agrihub.rw</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                    <i class="fas fa-comments text-green-700"></i>
                                </div>
                                <div>
                                    <p class="font-medium">Live Chat</p>
                                    <p class="text-gray-600">Available 24/7 on our platform</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonials -->
            <h2 class="text-2xl font-bold text-green-800 my-12 text-center">Insurance Success Stories</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center mr-4">
                            <span class="text-green-800 font-bold">ND</span>
                        </div>
                        <div>
                            <h4 class="font-bold">Niyonzima David</h4>
                            <p class="text-green-600">Maize Farmer, Eastern Province</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"When unexpected hailstorms destroyed 70% of my maize crop, AgriHub's crop insurance covered my losses. The claim process was straightforward and I received compensation within two weeks. This insurance is a lifesaver for farmers like us."</p>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center mr-4">
                            <span class="text-green-800 font-bold">UK</span>
                        </div>
                        <div>
                            <h4 class="font-bold">Uwase Kampire</h4>
                            <p class="text-green-600">Dairy Farmer, Southern Province</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"Losing a dairy cow to illness would have been financially devastating, but thanks to AgriHub's livestock insurance, I was compensated quickly. The mobile claims process made it so easy - I submitted everything from my phone and got paid within days."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-green-800 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Protect Your Agricultural Investment</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Don't let unexpected events derail your farming success. Get comprehensive insurance coverage tailored for your needs.</p>
            <a href="{{ route('register') }}" class="bg-yellow-500 hover:bg-yellow-600 text-green-900 font-bold py-3 px-8 rounded-full text-lg transition duration-300">Get Insured Today</a>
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