<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodOrder - Online Food Ordering</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-bg {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.9), rgba(251, 146, 60, 0.9)),
                        url('https://images.unsplash.com/photo-1513104890138-7c749659a591?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
        }
        
        .feature-card {
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        .cuisine-card {
            transition: all 0.3s ease;
        }
        
        .cuisine-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .testimonial-card {
            transition: all 0.3s ease;
        }
        
        .testimonial-card:hover {
            transform: scale(1.02);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <i class="fas fa-utensils text-2xl text-orange-600 mr-2"></i>
                        <a href="{{ route('restaurants.index') }}" class="text-2xl font-bold text-gray-900">FoodOrder</a>
                    </div>
                </div>
                
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="{{ route('restaurants.index') }}" class="text-gray-700 hover:text-orange-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-store mr-1"></i> Restaurants
                        </a>
                        <a href="#" class="text-gray-700 hover:text-orange-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-info-circle mr-1"></i> About Us
                        </a>
                        <a href="#" class="text-gray-700 hover:text-orange-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-phone mr-1"></i> Contact
                        </a>
                        <a href="#" class="text-gray-700 hover:text-orange-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-question-circle mr-1"></i> Help
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button class="text-gray-700 hover:text-orange-600 focus:outline-none">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            <span class="absolute -top-2 -right-2 bg-orange-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                        </button>
                    </div>
                    <div class="relative">
                        <button class="text-gray-700 hover:text-orange-600 focus:outline-none">
                            <i class="fas fa-user-circle text-xl"></i>
                        </button>
                    </div>
                    <div class="md:hidden">
                        <button id="mobile-menu-button" class="text-gray-700 hover:text-orange-600 focus:outline-none">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div id="mobile-menu" class="md:hidden hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('restaurants.index') }}" class="text-gray-700 hover:text-orange-600 block px-3 py-2 rounded-md text-base font-medium">
                    <i class="fas fa-store mr-2"></i> Restaurants
                </a>
                <a href="#" class="text-gray-700 hover:text-orange-600 block px-3 py-2 rounded-md text-base font-medium">
                    <i class="fas fa-info-circle mr-2"></i> About Us
                </a>
                <a href="#" class="text-gray-700 hover:text-orange-600 block px-3 py-2 rounded-md text-base font-medium">
                    <i class="fas fa-phone mr-2"></i> Contact
                </a>
                <a href="#" class="text-gray-700 hover:text-orange-600 block px-3 py-2 rounded-md text-base font-medium">
                    <i class="fas fa-question-circle mr-2"></i> Help
                </a>
            </div>
        </div>
    </nav>

    <main>
        <div class="hero-bg text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
                <div class="text-center">
                    <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
                        <span class="block">Order Food Online</span>
                        <span class="block text-orange-200">From Your Favorite Restaurants</span>
                    </h1>
                    <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
                        Fast, easy, and delicious food delivery right to your doorstep.
                    </p>
                    <div class="mt-8">
                        <a href="{{ route('restaurants.index') }}" class="inline-block bg-white text-orange-600 px-8 py-4 rounded-md text-lg font-medium hover:bg-gray-100 transition-all duration-300 transform hover:scale-105">
                            <i class="fas fa-utensils mr-2"></i> Browse Restaurants
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-extrabold text-gray-900 mb-4">Why Choose FoodOrder?</h2>
                    <p class="text-xl text-gray-600">We make food ordering easy, fast, and delicious.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="text-center feature-card">
                        <div class="text-5xl text-orange-600 mb-6">
                            <i class="fas fa-shipping-fast"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Lightning Fast Delivery</h3>
                        <p class="text-gray-600">Get your food delivered in 30 minutes or less from local restaurants near you.</p>
                    </div>
                    <div class="text-center feature-card">
                        <div class="text-5xl text-orange-600 mb-6">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Huge Selection</h3>
                        <p class="text-gray-600">Choose from hundreds of restaurants and thousands of dishes in your area.</p>
                    </div>
                    <div class="text-center feature-card">
                        <div class="text-5xl text-orange-600 mb-6">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Great Value</h3>
                        <p class="text-gray-600">Enjoy exclusive deals, discounts, and loyalty rewards on every order.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-20 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-extrabold text-gray-900 mb-4">How It Works</h2>
                    <p class="text-xl text-gray-600">Ordering food has never been easier.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="text-center">
                        <div class="text-6xl font-bold text-orange-600 mb-4">1</div>
                        <div class="text-4xl text-orange-600 mb-4">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Browse Restaurants</h3>
                        <p class="text-gray-600">Explore our wide selection of local restaurants and cuisines. Use filters to find exactly what you're craving.</p>
                    </div>
                    <div class="text-center">
                        <div class="text-6xl font-bold text-orange-600 mb-4">2</div>
                        <div class="text-4xl text-orange-600 mb-4">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Choose Your Meal</h3>
                        <p class="text-gray-600">Select your favorite dishes, customize your order, and add items to your cart with just a few clicks.</p>
                    </div>
                    <div class="text-center">
                        <div class="text-6xl font-bold text-orange-600 mb-4">3</div>
                        <div class="text-4xl text-orange-600 mb-4">
                            <i class="fas fa-motorcycle"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Enjoy Your Food</h3>
                        <p class="text-gray-600">Sit back and relax while our delivery partners bring your order right to your doorstep.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-extrabold text-gray-900 mb-4">Popular Cuisines</h2>
                    <p class="text-xl text-gray-600">Discover the most loved cuisines in your area.</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div class="bg-white rounded-xl shadow-lg p-8 text-center cuisine-card">
                        <div class="text-5xl text-orange-600 mb-4">
                            <i class="fas fa-pizza-slice"></i>
                        </div>
                        <h3 class="text-xl font-bold">Italian</h3>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-8 text-center cuisine-card">
                        <div class="text-5xl text-orange-600 mb-4">
                            <i class="fas fa-hamburger"></i>
                        </div>
                        <h3 class="text-xl font-bold">American</h3>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-8 text-center cuisine-card">
                        <div class="text-5xl text-orange-600 mb-4">
                            <i class="fas fa-drumstick-bite"></i>
                        </div>
                        <h3 class="text-xl font-bold">Asian</h3>
                    </div>
                    <div class="bg-white rounded-xl shadow-lg p-8 text-center cuisine-card">
                        <div class="text-5xl text-orange-600 mb-4">
                            <i class="fas fa-taco"></i>
                        </div>
                        <h3 class="text-xl font-bold">Mexican</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-20 bg-gradient-to-r from-orange-600 to-red-600 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl font-extrabold mb-4">Ready to Order?</h2>
                <p class="text-xl mb-8 max-w-2xl mx-auto">Start browsing restaurants and find your perfect meal in minutes.</p>
                <a href="{{ route('restaurants.index') }}" class="inline-block bg-white text-orange-600 px-10 py-4 rounded-md text-lg font-medium hover:bg-gray-100 transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-utensils mr-2"></i> Browse Restaurants Now
                </a>
            </div>
        </div>

        <div class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-extrabold text-gray-900 mb-4">What Our Customers Say</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-gray-50 rounded-xl p-6 testimonial-card">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-orange-600 rounded-full flex items-center justify-center text-white font-bold mr-4">JS</div>
                            <div>
                                <h4 class="font-bold">John Smith</h4>
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600">"FoodOrder has completely changed how I order food. The selection is amazing and delivery is always on time!"</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-6 testimonial-card">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-orange-600 rounded-full flex items-center justify-center text-white font-bold mr-4">SM</div>
                            <div>
                                <h4 class="font-bold">Sarah Miller</h4>
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600">"I love how easy it is to find exactly what I'm craving. The app is intuitive and the food is always delicious!"</p>
                    </div>
                    <div class="bg-gray-50 rounded-xl p-6 testimonial-card">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-orange-600 rounded-full flex items-center justify-center text-white font-bold mr-4">DB</div>
                            <div>
                                <h4 class="font-bold">David Brown</h4>
                                <div class="flex text-yellow-400">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600">"The best food delivery service I've ever used. Fast, reliable, and great customer service!"</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
                <div class="lg:col-span-2">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-utensils text-3xl text-orange-600 mr-3"></i>
                        <h3 class="text-2xl font-bold">FoodOrder</h3>
                    </div>
                    <p class="text-gray-300 mb-6">Your favorite food, delivered fast to your door. We connect you with the best local restaurants and make ordering easy and convenient.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-facebook-f text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-twitter text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-youtube text-xl"></i>
                        </a>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-orange-400">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('restaurants.index') }}" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-store mr-2 text-orange-400"></i> Browse Restaurants</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-orange-400"></i> About Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-phone mr-2 text-orange-400"></i> Contact Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-blog mr-2 text-orange-400"></i> Food Blog</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-orange-400">Customer Service</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-life-ring mr-2 text-orange-400"></i> Help Center</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-question-circle mr-2 text-orange-400"></i> FAQ</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-truck mr-2 text-orange-400"></i> Delivery Info</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-shield-alt mr-2 text-orange-400"></i> Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-orange-400">Popular Cuisines</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-pizza-slice mr-2 text-orange-400"></i> Italian</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-hamburger mr-2 text-orange-400"></i> American</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-drumstick-bite mr-2 text-orange-400"></i> Asian</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-taco mr-2 text-orange-400"></i> Mexican</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <h4 class="text-lg font-semibold mb-2 text-orange-400">Subscribe to Our Newsletter</h4>
                        <p class="text-gray-300 text-sm">Get the latest updates, special offers, and food news delivered to your inbox.</p>
                    </div>
                    <div class="flex w-full md:w-auto">
                        <input type="email" placeholder="Your email address" class="bg-gray-800 text-white px-4 py-2 rounded-l-md focus:outline-none focus:ring-2 focus:ring-orange-500 w-full md:w-64">
                        <button class="bg-orange-600 text-white px-6 py-2 rounded-r-md hover:bg-orange-700 transition-colors duration-200">Subscribe</button>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="mb-2 md:mb-0">© {{ date('Y') }} FoodOrder. All rights reserved.</p>
                    <div class="flex space-x-6">
                        <a href="#" class="hover:text-white transition-colors duration-200">Terms of Service</a>
                        <a href="#" class="hover:text-white transition-colors duration-200">Privacy Policy</a>
                        <a href="#" class="hover:text-white transition-colors duration-200">Cookie Policy</a>
                    </div>
                </div>
                <p class="mt-4">
                    <i class="fas fa-heart text-red-500 mr-1"></i>
                    Made with love by <a href="https://laracopilot.com/" target="_blank" class="hover:underline transition-colors duration-200 text-orange-400">LaraCopilot</a>
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>
