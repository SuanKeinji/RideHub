<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Profile - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .profile-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(4, 4, 4, 0.4);
            padding: 24px;
            margin-bottom: 24px;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #374151;
        }
        .info-value {
            color: #6b7280;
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
                <a href="/customer-profile" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">PROFILE</a>
                <a href="{{ route('browse-available-cars') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">FLEET</a>
                <a href="{{ route('reservation-lists') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">RESERVATION</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-gradient py-16 px-4">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-4xl font-bold mb-4">Customer Profile</h1>
            <p class="text-xl">Manage your account information and preferences</p>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="max-w-4xl mx-auto mt-8 px-4">
        <div class="profile-card">
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                        {{ strtoupper(substr((auth()->user()->customer ? auth()->user()->customer->firstname : auth()->user()->name) ?? '', 0, 1)) }}
                    </div>
                    <div class="ml-4">
                        <h2 class="text-2xl font-bold">
                            @if(auth()->user()->customer && auth()->user()->customer->firstname)
                                {{ auth()->user()->customer->firstname }} {{ auth()->user()->customer->lastname ?? '' }}
                            @else
                                {{ auth()->user()->name }}
                            @endif
                        </h2>
                        <p class="text-gray-600"><i class="fa fa-envelope mr-2 text-blue-500"></i>{{ auth()->user()->email  }}</p>
                    </div>
                </div>


                <div class="info-item">
                    <span class="info-label"><i class="fa fa-user-tag mr-2 text-blue-500"></i>User Type:</span>
                    
                    <span class="info-value">{{ ucfirst(auth()->user()->user_type) }}</span>
                </div>

                <div class="info-item">
                    <span class="info-label"> <i class="fa fa-id-card mr-2 text-blue-500"></i>First Name:</span>
                    <span class="info-value">{{ optional(auth()->user()->customer)->firstname ?? (explode(' ', trim(auth()->user()->name ?? ''))[0] ?? 'N/A') }}</span>
                </div>

                <div class="info-item">
                    <span class="info-label">  <i class="fa fa-id-card-clip mr-2 text-blue-500"></i>Last Name:</span>
                    <span class="info-value">{{ optional(auth()->user()->customer)->lastname ?? (count(explode(' ', trim(auth()->user()->name ?? ''))) > 1 ? explode(' ', trim(auth()->user()->name ?? ''))[1] : 'N/A') }}</span>
                </div>

                <div class="info-item">
                    <span class="info-label">      <i class="fa fa-circle-check mr-2 text-blue-500"></i>Account Status:</span>
                    <span class="info-value text-green-600 font-semibold">Active</span>
                </div>

            <div class="info-item">
                <span class="info-label"><i class="fa fa-calendar-plus mr-2 text-blue-500"></i> Member Since:</span>
                <span class="info-value">{{ auth()->user()->created_at->format('M d, Y') }}</span>
            </div>

            <div class="info-item">
                <span class="info-label"><i class="fa fa-clock-rotate-left mr-2 text-blue-500"></i>Last Login:</span>
                <span class="info-value">{{ auth()->user()->updated_at->format('M d, Y H:i') }}</span>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="profile-card">
            <h3 class="text-xl font-bold mb-4">Quick Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('browse-available-cars') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg text-center hover:bg-blue-700 transition-colors">
                    <i class="fas fa-car mr-2"></i>Browse Cars
                </a>
                <a href="{{ route('reservation-lists') }}" class="bg-green-600 text-white px-6 py-3 rounded-lg text-center hover:bg-green-700 transition-colors">
                    <i class="fas fa-calendar-alt mr-2"></i>My Reservations
                </a>
                <a href="{{ route('account-details.show') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg text-center hover:bg-purple-700 transition-colors">
                    <i class="fas fa-user mr-2"></i>Account Settings
                </a>
            </div>
        </div>
    </div>
</body>
</html>
