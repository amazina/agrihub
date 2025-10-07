<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Services - AgriHub</title>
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
            <h1 class="text-3xl md:text-4xl font-bold mb-4">Financial Services for Farmers</h1>
            <p class="text-xl max-w-3xl">Access loans, insurance, and savings products tailored specifically for the agricultural sector in Rwanda.</p>
        </div>
    </section>

    <!-- Navigation Tabs -->
    <section class="py-8 bg-white shadow">
        <div class="container mx-auto px-4">
            <div class="flex border-b">
                <a href="{{ route('financial.loans') }}" class="py-4 px-6 font-medium text-green-700 border-b-2 border-green-700">Loans</a>
                <a href="{{ route('financial.insurance') }}" class="py-4 px-6 font-medium text-gray-500 hover:text-green-700">Insurance</a>
                <a href="#" class="py-4 px-6 font-medium text-gray-500 hover:text-green-700">Savings</a>
                <a href="#" class="py-4 px-6 font-medium text-gray-500 hover:text-green-700">Payment Solutions</a>
            </div>
        </div>
    </section>

    <!-- Loan Products -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold text-green-800 mb-6">Loan Products</h2>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-12">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-green-700 text-white p-6">
                        <h3 class="text-xl font-bold">Input Loan</h3>
                        <p class="text-green-200">For purchasing seeds, fertilizers, and other farming inputs</p>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Interest Rate</span>
                            <span class="font-bold">8% per annum</span>
                        </div>
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Loan Amount</span>
                            <span class="font-bold">RF 50,000 - 500,000</span>
                        </div>
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Repayment Term</span>
                            <span class="font-bold">6 - 12 months</span>
                        </div>
                        <div class="flex justify-between mb-6">
                            <span class="text-gray-600">Processing Time</span>
                            <span class="font-bold">3 - 5 business days</span>
                        </div>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            Apply Now
                        </button>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-green-700 text-white p-6">
                        <h3 class="text-xl font-bold">Equipment Loan</h3>
                        <p class="text-green-200">For purchasing farm machinery and equipment</p>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Interest Rate</span>
                            <span class="font-bold">10% per annum</span>
                        </div>
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Loan Amount</span>
                            <span class="font-bold">RF 200,000 - 2,000,000</span>
                        </div>
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Repayment Term</span>
                            <span class="font-bold">12 - 36 months</span>
                        </div>
                        <div class="flex justify-between mb-6">
                            <span class="text-gray-600">Processing Time</span>
                            <span class="font-bold">5 - 7 business days</span>
                        </div>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            Apply Now
                        </button>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <div class="bg-green-700 text-white p-6">
                        <h3 class="text-xl font-bold">Working Capital Loan</h3>
                        <p class="text-green-200">For day-to-day farm operations and cash flow</p>
                    </div>
                    <div class="p-6">
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Interest Rate</span>
                            <span class="font-bold">12% per annum</span>
                        </div>
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Loan Amount</span>
                            <span class="font-bold">RF 100,000 - 1,000,000</span>
                        </div>
                        <div class="flex justify-between mb-4">
                            <span class="text-gray-600">Repayment Term</span>
                            <span class="font-bold">6 - 18 months</span>
                        </div>
                        <div class="flex justify-between mb-6">
                            <span class="text-gray-600">Processing Time</span>
                            <span class="font-bold">2 - 4 business days</span>
                        </div>
                        <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            Apply Now
                        </button>
                    </div>
                </div>
            </div>

            <!-- How It Works -->
            <h2 class="text-2xl font-bold text-green-800 mb-6">How AgriHub Loans Work</h2>
            <div class="bg-white rounded-lg shadow-lg p-8 mb-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-700">1</span>
                        </div>
                        <h3 class="font-bold mb-2">Apply Online</h3>
                        <p class="text-gray-600 text-sm">Complete our simple online application form with your farm details</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-700">2</span>
                        </div>
                        <h3 class="font-bold mb-2">Document Verification</h3>
                        <p class="text-gray-600 text-sm">Upload required documents for verification</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-700">3</span>
                        </div>
                        <h3 class="font-bold mb-2">Approval</h3>
                        <p class="text-gray-600 text-sm">Get instant decision on your loan application</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <span class="text-2xl font-bold text-green-700">4</span>
                        </div>
                        <h3 class="font-bold mb-2">Funds Disbursed</h3>
                        <p class="text-gray-600 text-sm">Receive funds directly to your mobile money or bank account</p>
                    </div>
                </div>
            </div>

            <!-- Loan Calculator -->
            <h2 class="text-2xl font-bold text-green-800 mb-6">Loan Calculator</h2>
            <div class="bg-white rounded-lg shadow-lg p-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <div class="mb-6">
                            <label class="block text-gray-700 font-medium mb-2">Loan Amount (RF)</label>
                            <input type="range" min="50000" max="1000000" step="50000" value="200000" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" id="loanAmount">
                            <div class="flex justify-between text-sm text-gray-600 mt-1">
                                <span>50,000</span>
                                <span id="amountValue">200,000</span>
                                <span>1,000,000</span>
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-medium mb-2">Loan Term (Months)</label>
                            <input type="range" min="6" max="36" step="1" value="12" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" id="loanTerm">
                            <div class="flex justify-between text-sm text-gray-600 mt-1">
                                <span>6</span>
                                <span id="termValue">12</span>
                                <span>36</span>
                            </div>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-gray-700 font-medium mb-2">Interest Rate</label>
                            <input type="range" min="5" max="20" step="0.5" value="10" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" id="interestRate">
                            <div class="flex justify-between text-sm text-gray-600 mt-1">
                                <span>5%</span>
                                <span id="rateValue">10%</span>
                                <span>20%</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-green-50 rounded-lg p-6">
                        <h3 class="text-xl font-bold text-green-800 mb-4">Loan Summary</h3>
                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span>Principal Amount:</span>
                                <span class="font-bold" id="principalAmount">RF 200,000</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Interest Rate:</span>
                                <span class="font-bold" id="interestRateValue">10% per annum</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Loan Term:</span>
                                <span class="font-bold" id="loanTermValue">12 months</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Total Interest:</span>
                                <span class="font-bold" id="totalInterest">RF 20,000</span>
                            </div>
                            <div class="flex justify-between border-t border-gray-300 pt-2">
                                <span>Total Repayment:</span>
                                <span class="font-bold" id="totalRepayment">RF 220,000</span>
                            </div>
                            <div class="flex justify-between border-t border-gray-300 pt-2">
                                <span>Monthly Payment:</span>
                                <span class="font-bold" id="monthlyPayment">RF 18,333</span>
                            </div>
                        </div>
                        <button class="w-full mt-6 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300">
                            Apply for This Loan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Testimonials -->
            <h2 class="text-2xl font-bold text-green-800 my-12 text-center">Success Stories</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center mr-4">
                            <span class="text-green-800 font-bold">JM</span>
                        </div>
                        <div>
                            <h4 class="font-bold">Jean Marie Kabanda</h4>
                            <p class="text-green-600">Coffee Farmer, Gakenke</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"The input loan from AgriHub helped me purchase high-quality coffee seedlings and fertilizers. My harvest increased by 40% and my income doubled within one season."</p>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-200 rounded-full flex items-center justify-center mr-4">
                            <span class="text-green-800 font-bold">UD</span>
                        </div>
                        <div>
                            <h4 class="font-bold">Uwimana Diane</h4>
                            <p class="text-green-600">Banana Farmer, Musanze</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"Getting an equipment loan was so easy through AgriHub. I purchased a motorized sprayer which reduced my spraying time from 3 days to just 4 hours. Highly recommended!"</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-green-800 text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Ready to Grow Your Farming Business?</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Access the financial services you need to take your agricultural operations to the next level.</p>
            <a href="{{ route('register') }}" class="bg-yellow-500 hover:bg-yellow-600 text-green-900 font-bold py-3 px-8 rounded-full text-lg transition duration-300">Apply for a Loan Today</a>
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

    <script>
        // Update loan calculator values
        document.getElementById('loanAmount').addEventListener('input', function() {
            const amount = parseInt(this.value);
            document.getElementById('amountValue').textContent = amount.toLocaleString();
            document.getElementById('principalAmount').textContent = 'RF ' + amount.toLocaleString();
            updateLoanCalculation();
        });
        
        document.getElementById('loanTerm').addEventListener('input', function() {
            const term = parseInt(this.value);
            document.getElementById('termValue').textContent = term;
            document.getElementById('loanTermValue').textContent = term + ' months';
            updateLoanCalculation();
        });
        
        document.getElementById('interestRate').addEventListener('input', function() {
            const rate = parseFloat(this.value);
            document.getElementById('rateValue').textContent = rate + '%';
            document.getElementById('interestRateValue').textContent = rate + '% per annum';
            updateLoanCalculation();
        });
        
        function updateLoanCalculation() {
            const principal = parseInt(document.getElementById('loanAmount').value);
            const term = parseInt(document.getElementById('loanTerm').value);
            const rate = parseFloat(document.getElementById('interestRate').value);
            
            // Calculate interest (simple interest for demonstration)
            const interest = principal * (rate/100) * (term/12);
            const totalRepayment = principal + interest;
            const monthlyPayment = totalRepayment / term;
            
            document.getElementById('totalInterest').textContent = 'RF ' + Math.round(interest).toLocaleString();
            document.getElementById('totalRepayment').textContent = 'RF ' + Math.round(totalRepayment).toLocaleString();
            document.getElementById('monthlyPayment').textContent = 'RF ' + Math.round(monthlyPayment).toLocaleString();
        }
        
        // Initialize calculation
        updateLoanCalculation();
    </script>
</body>
</html>