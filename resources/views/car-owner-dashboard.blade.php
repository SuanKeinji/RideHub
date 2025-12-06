<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Car Owner Dashboard - RideHub Transportation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
      background: url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.1.0&q=60&w=3000') 
        no-repeat center center fixed;
      background-size: cover;
      font-family: 'Inter', sans-serif;
      backdrop-filter: blur(6px);
}  
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body>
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
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>
            <!-- Mobile menu button -->
            <div id="hamburgerBtn" class="md:hidden cursor-pointer">
                <i class="fas fa-bars text-xl"></i>
            </div>
        </div>
        <div id="mobileMenu" class="hidden fixed top-20 left-0 w-full bg-black/90 text-white flex flex-col items-center space-y-3 py-4 md:hidden z-40">
                <a href="{{ route('dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">HOME</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
    </div>
    </nav>

   <!-- Dashboard Content -->
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
            <!-- Welcome -->
            <h1 class="text-3xl font-bold text-white mb-6">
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
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 bg">
                <!-- Manage Cars -->
                <div class="p-6 bg-[rgba(31,35,46,0.85)] rounded-xl shadow hover:shadow-lg hover:shadow-blue-500 shadow-2 shadow-blue-400 transition-all">
                    <div class="flex items-center">
                        <div class="bg-blue-600 p-3 rounded-full shadow-md">
                            <i class="fas fa-car text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-white">Manage Cars</h3>
                            <p class="text-white/70 text-sm">Add and manage your vehicles</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('manage.cars') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                            <i class="fas fa-arrow-right mr-1"></i> Manage Cars
                        </a>
                    </div>
                </div>

                <!-- Bookings -->
                <div class=" p-6 bg-[rgba(31,35,46,0.85)] hover:shadow-green-500 shadow-2 shadow-green-400 rounded-xl shadow hover:shadow-lg transition-all">
                    <div class="flex items-center">
                        <div class="bg-green-600 p-3 rounded-full shadow-md">
                            <i class="fas fa-calendar-check text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-white">Bookings</h3>
                            <p class="text-white/70 text-sm">View customer reservations</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('car-owner-bookings') }}" class="text-green-600 hover:text-green-800 font-medium text-sm">
                            <i class="fas fa-arrow-right mr-1"></i> View Bookings
                        </a>
                    </div>
                </div>

                <!-- Booking Cancellations -->
                <div class="p-6 bg-[rgba(31,35,46,0.85)] hover:shadow-red-500 shadow-2 shadow-red-400 rounded-xl shadow hover:shadow-lg transition-all">
                    <div class="flex items-center">
                        <div class="bg-red-600 p-3 rounded-full shadow-md">
                            <i class="fas fa-times-circle text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-white">Booking Cancellations</h3>
                            <p class="text-white/70 text-sm">Review cancellation requests</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('car-owner-cancellations') }}" class="text-red-600 hover:text-red-800 font-medium text-sm">
                            <i class="fas fa-arrow-right mr-1"></i> View Cancellations
                        </a>
                    </div>
                </div>

                <!-- Stats -->
                <div class="p-6 bg-[rgba(31,35,46,0.85)] hover:shadow-indigo-500 shadow-2 shadow-indigo-400 rounded-xl shadow hover:shadow-lg transition-all">
                    <div class="flex items-center">
                        <div class="bg-indigo-600 p-3 rounded-full shadow-md">
                            <i class="fas fa-chart-bar text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-white">Stats</h3>
                            <p class="text-white/70 text-sm">Track your performance</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('stats.page') }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                            <i class="fas fa-arrow-right mr-1"></i> View Stats
                        </a>
                    </div>
                </div>

                <!-- Account Details -->
                <div class="p-6 bg-[rgba(31,35,46,0.85)] hover:shadow-orange-500 shadow-2 shadow-orange-400 rounded-xl shadow hover:shadow-lg transition-all">
                    <div class="flex items-center">
                        <div class="bg-orange-600 p-3 rounded-full shadow-md">
                            <i class="fas fa-user text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-white">Account Details</h3>
                            <p class="text-white/70 text-sm">Update your personal info</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('carowner-account-details.show') }}" class="text-orange-600 hover:text-orange-800 font-medium text-sm">
                            <i class="fas fa-arrow-right mr-1"></i> Update Details
                        </a>
                    </div>
                </div>

                <!-- Transaction History -->
                <div class="p-6 bg-[rgba(31,35,46,0.85)] rounded-xl hover:shadow-orange-500 shadow-2 shadow-orange-400 shadow hover:shadow-lg transition-all">
                    <div class="flex items-center">
                        <div class="bg-orange-600 p-3 rounded-full shadow-md">
                            <i class="fas fa-history text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-semibold text-white">Transaction History</h3>
                            <p class="text-white/70 text-sm">View your payment records</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('transaction-history') }}" class="text-orange-600 hover:text-orange-800 font-medium text-sm">
                            <i class="fas fa-arrow-right mr-1"></i> View History
                        </a>
                    </div>
                </div>
            </div>

            <!-- User Info Section -->
            <div class="mt-10 p-6 bg-[rgba(31,35,46,0.85)] rounded-xl shadow-sm p-6 max-w-md">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 rounded-lg flex items-center justify-center text-white text-xl font-bold overflow-hidden bg-blue-600 mr-4">
                        @php
                            $firstname = Auth::user()->carOwner->firstname ?? (explode(' ', trim(Auth::user()->name ?? ''))[0] ?? '');
                            $lastname = Auth::user()->carOwner->lastname ?? (count(explode(' ', trim(Auth::user()->name ?? ''))) > 1 ? explode(' ', trim(Auth::user()->name ?? ''))[1] : '');
                            $initials = strtoupper(substr($firstname, 0, 1) . substr($lastname, 0, 1));
                        @endphp
                        {{ $initials }}
                    </div>
                    <h2 class="text-xl font-bold text-white">Account Information</h2>
                </div>
                <dl class="space-y-4">
                    @if(Auth::user()->carOwner)
                    <div>
                        <dt class="text-sm font-medium text-white/70">First Name</dt>
                        <dd class="text-white">{{ Auth::user()->carOwner->firstname ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Last Name</dt>
                        <dd class="text-white">{{ Auth::user()->carOwner->lastname ?? 'N/A' }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt class="text-sm font-medium text-white/70">Email</dt>
                        <dd class="text-white">{{ Auth::user()->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">Member Since</dt>
                        <dd class="text-white">{{ Auth::user()->created_at->format('M d, Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-white/70">User Type</dt>
                        <dd class="capitalize text-white">{{ Auth::user()->user_type }}</dd>
                    </div>
                    @if(Auth::user()->carOwner)
                    <div>
                        <dt class="text-sm font-medium text-white/70">Zip Code</dt>
                        <dd class="text-white">{{ Auth::user()->carOwner->zip_code }}</dd>
                    </div>
                    @endif
                </dl>
            </div>
    </div>
</div>

    <!-- Footer -->
    <footer class="text-white py-8 text-center">
            <p>&copy; 2025 RideHub Transportation. All rights reserved.</p>
    </footer>
    <script>
        const hamburgerBtn = document.getElementById("hamburgerBtn");
        const mobileMenu = document.getElementById("mobileMenu");
        hamburgerBtn.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });
    </script>
</body>
</html>
