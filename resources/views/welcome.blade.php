<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to RideHub Transportation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-welcome {
            background-image: url('https://images8.alphacoders.com/807/807564.jpg');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .hero-welcome::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(31, 32, 36, 0.7);
        }
        .hero-welcome > * {
            position: relative;
            z-index: 1;
        }
        .hero-cta {
            background-image: url('https://hips.hearstapps.com/autoweek/assets/s3fs-public/Screen%252520Shot%2525202018-04-16%252520at%2525203.39.09%252520PM.png');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .hero-cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(31, 32, 36, 0.7);
        }
        .hero-cta > * {
            position: relative;
            z-index: 1;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        .feature-card {
            transition: transform 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }

    </style>
</head>
<body class="bg-gray-50">
   <!-- Navigation -->
<nav class="bg-black text-white px-6">
    <div class="max-w-7xl mx-auto flex justify-between items-center h-20"> 
        <!-- Fixed nav height -->
        <div class="flex items-center space-x-3">
            <div class="h-full flex items-center"> 
                <img src="{{ asset('logo.png') }}" alt="RideHub Logo" class="logo-img h-[80px] w-auto object-contain" />
            </div>
        </div>

        <!-- ✅ FIXED: md:flex (no space) -->
        <div class="hidden md:flex items-center space-x-8">
            <a href="{{ route('dashboard') }}" 
               class="hover:bg-neutral-700 px-4 py-2 rounded-lg hover:scale-105 transition duration-200 ease-in-out">
                HOME
            </a>

            <a href="#" 
               class="hover:bg-neutral-700 px-4 py-2 rounded-lg hover:scale-105 transition duration-200 ease-in-out">
                FLEET
            </a>

            <a href="#" 
               class="hover:bg-neutral-700 px-4 py-2 rounded-lg hover:scale-105 transition duration-200 ease-in-out">
                RESERVATION
            </a>

            <a href="/login" 
               class="hover:bg-neutral-700 px-4 py-2 rounded-lg hover:scale-105 transition duration-200 ease-in-out">
                LOGIN
            </a>

            <a href="/register" 
               class="hover:bg-neutral-700 px-4 py-2 rounded-lg hover:scale-105 transition duration-200 ease-in-out">
                REGISTER
            </a>
        </div>

        <!-- Mobile menu button -->
        <div class="md:hidden">
            <i class="fas fa-bars text-xl"></i>
        </div>
    </div>
</nav>


    <!-- Hero Section -->
    <div class="hero-welcome lg:py-20 px-4 text-center ">
        <div class="max-w-4xl mx-auto text-center text-white ">
            <h1 class="lg:text-5xl text-xl font-bold mb-6">Welcome to RideHub</h1>
            <p class="text-sm lg:text-xl mb-8">Your trusted partner for premium transportation services</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/register" class="btn-primary text-white lg:px-8 lg:py-4 px-4 py-2 rounded-lg font-semibold lg:text-lg text-sm">
                    Get Started
                </a>
                <a href="/login" class="border-2 border-white text-white lg:px-8 lg:py-4 px-4 py-2 rounded-lg font-semibold lg:text-lg text-sm hover:bg-white hover:text-purple-600 transition-colors">
                    Sign In
                </a>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div class="py-16 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Why Choose RideHub?</h2>
                <p class="text-gray-600 text-lg">Experience the difference with our premium transportation services</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="feature-card bg-gray-300 p-8 rounded-lg shadow-lg shadow-gray-400 text-center">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-shield-alt text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Secure & Reliable</h3>
                    <p class="text-gray-600">Your safety and security are our top priorities with verified drivers and vehicles.</p>
                </div>

                <div class="feature-card bg-gray-300 p-8 rounded-lg shadow-lg shadow-gray-400 text-center">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-clock text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">24/7 Service</h3>
                    <p class="text-gray-600">Round-the-clock availability to meet your transportation needs anytime, anywhere.</p>
                </div>

                <div class="feature-card bg-gray-300 p-8 rounded-lg shadow-lg shadow-gray-400 text-center">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-star text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Premium Experience</h3>
                    <p class="text-gray-600">Luxury vehicles and professional service for an exceptional travel experience.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <div class="bg-gray-100 py-16 px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Our Services</h2>
                <p class="text-gray-600 text-lg">Comprehensive transportation solutions for all your needs</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                <div class="bg-zinc-300 p-8 rounded-lg shadow-md text-center">
                    <i class="fas fa-car text-blue-600 text-4xl mb-6"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Car Rentals</h3>
                    <p class="text-gray-600">Premium vehicles for personal and business use</p>
                </div>

                <div class="bg-zinc-300 p-8 rounded-lg shadow-md text-center">
                    <i class="fas fa-bus text-green-600 text-4xl mb-6"></i>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Group Transport</h3>
                    <p class="text-gray-600">Efficient transportation for groups and events</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="hero-cta py-16 px-4">
        <div class="max-w-4xl mx-auto text-center text-white ">
            <h2 class="text-3xl font-bold mb-4">Ready to Experience Premium Transportation?</h2>
            <p class="text-xl mb-8">Join thousands of satisfied customers who trust RideHub for their transportation needs</p>
            
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-black text-white py-8">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p>&copy; 2025 RideHub Transportation. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
