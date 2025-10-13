<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Owner Dashboard - RideHub Transportation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
                <!-- Logo wrapper keeps nav height steady -->
                <img src="{{ asset('logo.png') }}" alt="RideHub Logo" class="logo-img h-[80px] w-auto object-contain" />
            </div>
        </div>


            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">HOME</a>
                <a href="#" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">RESERVATION</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <i class="fas fa-bars text-xl"></i>
            </div>
        </div>
    </nav>

   <!-- Dashboard Content -->
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white shadow-xl rounded-2xl p-8">
            <!-- Welcome -->
            <h1 class="text-3xl font-bold text-gray-900 mb-6">
                Welcome to your Car Owner Dashboard, 
                <span class="text-blue-600">
                    {{ Auth::user()->carOwner->firstname ?? Auth::user()->email }}
                </span>!
            </h1>

            <!-- Success Alert -->
            @if(session('success'))
                <div class="mb-6 rounded-lg border border-green-300 bg-green-50 text-green-800 px-4 py-3 text-sm shadow-sm">
                    <i class="fas fa-check-circle mr-2"></i> 
                    {{ session('success') }}
                </div>
            @endif

            <!-- Cards Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Manage Cars -->
                <div class="p-6 bg-gradient-to-br from-blue-50  to-blue-100 border  border-blue-200 rounded-xl shadow hover:shadow-lg hover:shadow-blue-500 shadow-2 shadow-blue-400 transition-all">
                    <div class="flex items-center">
                        <div class="bg-blue-600 p-3 rounded-full shadow-md">
                            <i class="fas fa-car text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">Manage Cars</h3>
                            <p class="text-gray-600 text-sm">Add and manage your vehicles</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('manage.cars') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                            <i class="fas fa-arrow-right mr-1"></i> Manage Cars
                        </a>
                    </div>
                </div>

                <!-- Bookings -->
                <div class="p-6 bg-gradient-to-br from-green-50 to-green-100 border border-green-200 hover:shadow-green-500 shadow-2 shadow-green-400 rounded-xl shadow hover:shadow-lg transition-all">
                    <div class="flex items-center">
                        <div class="bg-green-600 p-3 rounded-full shadow-md">
                            <i class="fas fa-calendar-check text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">Bookings</h3>
                            <p class="text-gray-600 text-sm">View customer reservations</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="#" class="text-green-600 hover:text-green-800 font-medium text-sm">
                            <i class="fas fa-arrow-right mr-1"></i> View Bookings
                        </a>
                    </div>
                </div>

                <!-- Stats -->
                <div class="p-6 bg-gradient-to-br from-indigo-50 to-indigo-100 border border-indigo-200 hover:shadow-indigo-500 shadow-2 shadow-indigo-400 rounded-xl shadow hover:shadow-lg transition-all">
                    <div class="flex items-center">
                        <div class="bg-indigo-600 p-3 rounded-full shadow-md">
                            <i class="fas fa-chart-bar text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">Stats</h3>
                            <p class="text-gray-600 text-sm">Track your performance</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('stats.page') }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                            <i class="fas fa-arrow-right mr-1"></i> View Stats
                        </a>
                    </div>
                </div>

                <!-- Account Details -->
                <div class="p-6 bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200 hover:shadow-orange-500 shadow-2 shadow-orange-400 rounded-xl shadow hover:shadow-lg transition-all">
                    <div class="flex items-center">
                        <div class="bg-orange-600 p-3 rounded-full shadow-md">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">Account Details</h3>
                            <p class="text-gray-600 text-sm">Update your personal info</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('carowner-account-details.show') }}" class="text-orange-600 hover:text-orange-800 font-medium text-sm">
                            <i class="fas fa-arrow-right mr-1"></i> Update Details
                        </a>
                    </div>
                </div>

                <!-- Report Customer -->
                <div class="p-6 bg-gradient-to-br from-red-50 to-red-100 border border-red-200 rounded-xl hover:shadow-red-500 shadow-2 shadow-red-400 shadow hover:shadow-lg transition-all">
                    <div class="flex items-center">
                        <div class="bg-red-600 p-3 rounded-full shadow-md">
                            <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-gray-900">Report Customer</h3>
                            <p class="text-gray-600 text-sm">Report misconduct easily</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('report.customer') }}" class="text-red-600 hover:text-red-800 font-medium text-sm">
                            <i class="fas fa-arrow-right mr-1"></i> Report Customer
                        </a>
                    </div>
                </div>
            </div>

            <!-- User Info Section -->
            <div class="mt-10 bg-white border border-gray-200 rounded-xl shadow-sm p-6 max-w-md">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Account Information</h2>
                <dl class="space-y-4">
                    @if(Auth::user()->carOwner)
                    <div>
                        <dt class="text-sm font-medium text-gray-600">First Name</dt>
                        <dd class="text-gray-900">{{ Auth::user()->carOwner->firstname ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Last Name</dt>
                        <dd class="text-gray-900">{{ Auth::user()->carOwner->lastname ?? 'N/A' }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Email</dt>
                        <dd class="text-gray-900">{{ Auth::user()->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Member Since</dt>
                        <dd class="text-gray-900">{{ Auth::user()->created_at->format('M d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-600">User Type</dt>
                        <dd class="capitalize text-gray-900">{{ Auth::user()->user_type }}</dd>
                    </div>
                    @if(Auth::user()->carOwner)
                    <div>
                        <dt class="text-sm font-medium text-gray-600">Zip Code</dt>
                        <dd class="text-gray-900">{{ Auth::user()->carOwner->zip_code }}</dd>
                    </div>
                    @endif
                </dl>
            </div>
        </div>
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
