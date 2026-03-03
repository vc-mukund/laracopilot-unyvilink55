<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodOrder - @yield('title', 'Online Food Ordering')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <i class="fas fa-utensils text-2xl text-blue-600 mr-2"></i>
                        <a href="{{ route('restaurants.index') }}" class="text-2xl font-bold text-gray-900">FoodOrder</a>
                    </div>
                </div>
                
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="{{ route('restaurants.index') }}" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-store mr-1"></i> Restaurants
                        </a>
                        <a href="#" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-info-circle mr-1"></i> About Us
                        </a>
                        <a href="#" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-phone mr-1"></i> Contact
                        </a>
                        <a href="#" class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-question-circle mr-1"></i> Help
                        </a>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <button class="text-gray-700 hover:text-blue-600 focus:outline-none">
                            <i class="fas fa-shopping-cart text-xl"></i>
                            <span class="absolute -top-2 -right-2 bg-blue-600 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                        </button>
                    </div>
                    <div class="relative">
                        <button class="text-gray-700 hover:text-blue-600 focus:outline-none">
                            <i class="fas fa-user-circle text-xl"></i>
                        </button>
                    </div>
                    <div class="md:hidden">
                        <button id="mobile-menu-button" class="text-gray-700 hover:text-blue-600 focus:outline-none">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div id="mobile-menu" class="md:hidden hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="{{ route('restaurants.index') }}" class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium">
                    <i class="fas fa-store mr-2"></i> Restaurants
                </a>
                <a href="#" class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium">
                    <i class="fas fa-info-circle mr-2"></i> About Us
                </a>
                <a href="#" class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium">
                    <i class="fas fa-phone mr-2"></i> Contact
                </a>
                <a href="#" class="text-gray-700 hover:text-blue-600 block px-3 py-2 rounded-md text-base font-medium">
                    <i class="fas fa-question-circle mr-2"></i> Help
                </a>
            </div>
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-white">
        <div class="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
                <div class="lg:col-span-2">
                    <div class="flex items-center mb-4">
                        <i class="fas fa-utensils text-3xl text-blue-600 mr-3"></i>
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
                    <h3 class="text-lg font-semibold mb-4 text-blue-400">Quick Links</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('restaurants.index') }}" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-store mr-2 text-blue-400"></i> Browse Restaurants</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-blue-400"></i> About Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-phone mr-2 text-blue-400"></i> Contact Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-blog mr-2 text-blue-400"></i> Food Blog</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-blue-400">Customer Service</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-life-ring mr-2 text-blue-400"></i> Help Center</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-question-circle mr-2 text-blue-400"></i> FAQ</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-truck mr-2 text-blue-400"></i> Delivery Info</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-shield-alt mr-2 text-blue-400"></i> Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold mb-4 text-blue-400">Popular Cuisines</h3>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-pizza-slice mr-2 text-blue-400"></i> Italian</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-hamburger mr-2 text-blue-400"></i> American</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-drumstick-bite mr-2 text-blue-400"></i> Asian</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-200 flex items-center">
                            <i class="fas fa-taco mr-2 text-blue-400"></i> Mexican</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-12 pt-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="mb-4 md:mb-0">
                        <h4 class="text-lg font-semibold mb-2 text-blue-400">Subscribe to Our Newsletter</h4>
                        <p class="text-gray-300 text-sm">Get the latest updates, special offers, and food news delivered to your inbox.</p>
                    </div>
                    <div class="flex w-full md:w-auto">
                        <input type="email" placeholder="Your email address" class="bg-gray-800 text-white px-4 py-2 rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500 w-full md:w-64">
                        <button class="bg-blue-600 text-white px-6 py-2 rounded-r-md hover:bg-blue-700 transition-colors duration-200">Subscribe</button>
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
                    Made with love by <a href="https://laracopilot.com/" target="_blank" class="hover:underline transition-colors duration-200 text-blue-400">LaraCopilot</a>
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
    </script>

    @stack('scripts')
</body>
</html>
