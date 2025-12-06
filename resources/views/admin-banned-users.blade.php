<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banned Users - RideHub Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            overflow-x: hidden;
            flex-direction: column;
            background: url('https://images.unsplash.com/photo-1495435229349-e86db7bfa013?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8Y2FyJTIwYmFja2dyb3VuZHxlbnwwfHwwfHx8MA%3D%3D&fm=jpg&q=60&w=3000') 
                no-repeat center center fixed;
            background-size: cover;
            font-family: 'Inter', sans-serif;
            backdrop-filter: blur(2px);
        }
        .table-container {
            background: rgba(33,34,41,0.95);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(3,3,3,0.3);
            overflow: hidden;
        }
        .table-container:hover {
            box-shadow: 0 8px 20px rgba(5,5,5,0.5);
        }
        .table-header {
            background: rgba(33,34,41,0.95);
            padding: 16px 24px;
            border-bottom: 1px solid #7a7a7aff;
        }
        .table-body {
            padding: 12px;
        }
        .table-row {
            padding: 16px 24px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-row:last-child {
            border-bottom: none;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-banned {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="bg-black text-white px-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center h-20">
            <div class="flex items-center space-x-3">
                <div class="h-full flex items-center">
                    <img src="{{ asset('logo.png') }}" alt="RideHub Logo" class="logo-img h-[80px] w-auto object-contain" />
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('admin-dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">DASHBOARD</a>
                <a href="{{ route('admin-dashboard') }}" class="hover:text-blue-400 transition-colors bg-blue-600 px-3 py-1 rounded">ADMIN</a>
                <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>

            <div class="md:hidden">
                <i class="fas fa-bars text-xl"></i>
            </div>
        </div>
    </nav>
            <a href="{{ route('admin-dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg ml-14 ">
                <i class="fas fa-arrow-left mr-2 mt-8"></i>Back to Dashboard
            </a>
    <!-- Header -->
    <div class="py-16 px-4">
        <div class="max-w-7xl mx-auto text-center text-white">
            <h1 class="text-4xl font-bold mb-4">Banned Users</h1>
            <p class="text-xl">List of all banned users on the platform</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Banned Customers Section -->
        <div class="table-container mb-8">
            <div class="table-header">
                <h3 class="text-lg font-semibold text-gray-300">
                    <i class="fas fa-user-friends mr-2 text-red-600"></i>Banned Customers
                </h3>
            </div>
            <div class="table-body">
                @php
                    $bannedCustomers = $bannedUsers->where('user_type', 'customer');
                @endphp
                @forelse($bannedCustomers as $user)
                <div class="table-row">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-red-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $user->name ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500">{{ $user->email ?? 'N/A' }}</p>
                                @if($user->customer)
                                    <p class="text-xs text-gray-400">Customer: {{ $user->customer->firstname ?? '' }} {{ $user->customer->lastname ?? '' }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="status-badge status-banned">Banned</span>
                            <p class="text-sm text-gray-500 mt-1">Banned: {{ $user->banned_at ? \Carbon\Carbon::parse($user->banned_at)->format('M d, Y') : 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="table-row">
                    <p class="text-gray-400 py-8">No banned customers found.</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Banned Car Owners Section -->
        <div class="table-container">
            <div class="table-header">
                <h3 class="text-lg font-semibold text-gray-300">
                    <i class="fas fa-users mr-2 text-red-600"></i>Banned Car Owners
                </h3>
            </div>
            <div class="table-body">
                @php
                    $bannedCarOwners = $bannedUsers->where('user_type', 'car_owner');
                @endphp
                @forelse($bannedCarOwners as $user)
                <div class="table-row">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-red-600"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-300">{{ $user->name ?? 'N/A' }}</p>
                                <p class="text-md text-gray-300">{{ $user->email ?? 'N/A' }}</p>
                                @if($user->carOwner)
                                    <p class="text-xs text-gray-300">Car Owner: {{ $user->carOwner->firstname ?? '' }} {{ $user->carOwner->lastname ?? '' }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="status-badge status-banned">Banned</span>
                            <p class="text-sm text-gray-300 mt-1">Banned: {{ $user->banned_at ? \Carbon\Carbon::parse($user->banned_at)->format('M d, Y') : 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="table-row">
                    <p class="text-gray-500 text-center py-8">No banned car owners found.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>
