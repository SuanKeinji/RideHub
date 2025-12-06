<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Profile - RideHub</title>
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
    .content-container {
      flex: 1;
      overflow-y: auto;
      padding-bottom: 2rem;
    }
        nav {
      position: sticky;
      top: 0;
      width: 100%;
      background-color: black;
      color: white;
      z-index: 50;
    }
        .profile-card {
            background-color: rgba(31, 35, 46, 0.85);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(6, 6, 6, 0.6);
            border:1px solid rgba(4, 4, 4, 0.4);
            padding: 24px;
            margin-bottom: 24px;
        }
        .quick-actions {
            background-color: rgba(31, 35, 46, 0.85);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid gray;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color:  white;
        }
        .info-value {
            color: #ffffff;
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
                <a href="{{ route('customer-profile') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">PROFILE</a>
                <a href="{{ route('browse-available-cars') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">FLEET</a>
                <a href="{{ route('reservation-lists') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">RESERVATION</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>
        </div>
    </nav>

<!-- Page Content -->
<div class="content-container">
    <div class="max-w-4xl mx-auto mt-16 px-4 text-center text-white">
        <h1 class="text-4xl font-bold mb-2 drop-shadow-lg">Customer Profile</h1>
        <p class="text-lg text-white/80 mb-10">Manage your account information and preferences</p>

        <!-- Warning Notification -->
        @php
            $userWarnings = \App\Models\Report::where('reported_id', auth()->id())
                ->where('reported_type', auth()->user()->user_type)
                ->where('status', 'warned')
                ->count();
        @endphp
        @if($userWarnings > 0)
            <div class="bg-yellow-500 text-black px-6 py-4 rounded-lg mb-6 border-l-4 border-yellow-700 shadow-lg">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-2xl"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-lg font-bold">Warning Notice</h3>
                        <p class="text-sm">You have received {{ $userWarnings }} warning{{ $userWarnings > 1 ? 's' : '' }} from the administration. Please review your behavior and ensure compliance with our terms of service.</p>
                    </div>
                    <div class="ml-auto">
                        <button onclick="dismissWarning()" class="text-black hover:text-gray-800 text-xl">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Profile Card -->
        <div class="profile-card">
            <div class="flex items-center mb-6">
                <div class="w-16 h-16 rounded-lg flex items-center justify-center text-white text-2xl font-bold overflow-hidden bg-blue-600">
                    @php
                        $firstname = auth()->user()->customer->firstname ?? (explode(' ', trim(auth()->user()->name ?? ''))[0] ?? '');
                        $lastname = auth()->user()->customer->lastname ?? (count(explode(' ', trim(auth()->user()->name ?? ''))) > 1 ? explode(' ', trim(auth()->user()->name ?? ''))[1] : '');
                        $initials = strtoupper(substr($firstname, 0, 1) . substr($lastname, 0, 1));
                    @endphp
                    {{ $initials }}
                </div>
                <div class="ml-4">
                    <h2 class="text-2xl font-bold">
                        @if(auth()->user()->customer && auth()->user()->customer->firstname)
                            {{ auth()->user()->customer->firstname }} {{ auth()->user()->customer->lastname ?? '' }}
                        @else
                            {{ auth()->user()->name }}
                        @endif
                    </h2>
                    <p class="text-white/70"><i class="fa fa-envelope mr-2 text-white"></i>{{ auth()->user()->email }}</p>
                </div>
            </div>



            <div class="info-item">
                <span class="info-label"><i class="fa fa-user-tag mr-2 text-white"></i>User Type:</span>
                <span class="info-value">{{ ucfirst(auth()->user()->user_type) }}</span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fa fa-id-card mr-2 text-white"></i>First Name:</span>
                <span class="info-value">{{ optional(auth()->user()->customer)->firstname ?? (explode(' ', trim(auth()->user()->name ?? ''))[0] ?? 'N/A') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fa fa-id-card-clip mr-2 text-white"></i>Last Name:</span>
                <span class="info-value">{{ optional(auth()->user()->customer)->lastname ?? (count(explode(' ', trim(auth()->user()->name ?? ''))) > 1 ? explode(' ', trim(auth()->user()->name ?? ''))[1] : 'N/A') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fa fa-circle-check mr-2 text-white"></i>Account Status:</span>
                <span class="info-value text-green-600 font-semibold">Active</span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fa fa-calendar-plus mr-2 text-white"></i>Member Since:</span>
                <span class="info-value">{{ auth()->user()->created_at->format('M d, Y') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label"><i class="fa fa-clock-rotate-left mr-2 text-white"></i>Last Login:</span>
                <span class="info-value">{{ auth()->user()->updated_at->format('M d, Y H:i') }}</span>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions mt-8">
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
                <a href="{{ route('transaction-history') }}" class="bg-orange-600 text-white px-6 py-3 rounded-lg text-center hover:bg-orange-700 transition-colors">
                    <i class="fa fa-history mr-2"></i>Transaction History
                </a>
                
            </div>
        </div>

    </div>
</div>

<script>
function dismissWarning() {
    // Hide the warning notification
    const warningDiv = document.querySelector('.bg-yellow-500');
    if (warningDiv) {
        warningDiv.style.display = 'none';
    }
}


</script>

</body>
</html>
