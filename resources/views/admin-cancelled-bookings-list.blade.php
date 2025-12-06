<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelled Bookings List - RideHub Admin</title>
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
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(3,3,3,0.3);
            overflow: hidden;
        }
        .table-container:hover {
            box-shadow: 0 8px 20px rgba(92, 91, 91, 0.5);
        }
        .table-header {
            background: rgba(33,34,41,0.95);
            padding: 16px 24px;

        }
        .table-body {
            padding: 12px;
            background: rgba(33,34,41,0.95);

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
        .status-active {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-completed {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .status-cancelled {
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

        <div class="max-w-7xl mx-auto text-center mt-16">
            <h1 class="text-4xl text-white font-bold mb-4">Cancelled Bookings Management</h1>
            <p class="text-xl text-white/80">Monitor and manage all cancelled bookings on the platform</p>
        </div>


    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Back Button -->


        <!-- Cancelled Bookings Table -->
        <div class="table-container">
            <div class="table-header">
                <h3 class="text-lg font-semibold text-white">
                    <i class="fas fa-calendar-times mr-2 text-red-600"></i>All Cancelled Bookings
                </h3>
                <p class="text-sm text-gray-200 mt-1">Total: {{ $cancelledBookings->count() }} cancelled bookings</p>
            </div>
            <div class="table-body">
                @forelse($cancelledBookings as $booking)
                <div class="table-row">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                                <i class="fas fa-calendar-times text-red-600"></i>
                            </div>
                            <div class="flex-1">
                                <div class="mb-2">
                                    <p class="font-semibold text-white">Booking #{{ $booking->id }}</p>
                                    <p class="text-sm text-gray-300">{{ $booking->created_at->format('M d, Y H:i') }}</p>
                                </div>
                                <div class="border-l-2 border-gray-300 pl-3 space-y-1">
                                    <p class="font-medium text-gray-300">
                                        <i class="fas fa-user mr-1 text-blue-600"></i>
                                        Renter: {{ $booking->user->customer->firstname ?? $booking->user->first_name ?? 'N/A' }} {{ $booking->user->customer->lastname ?? $booking->user->last_name ?? '' }}
                                    </p>
                                    <p class="font-medium text-gray-300">
                                        <i class="fas fa-car mr-1 text-green-600"></i>
                                        Vehicle: {{ $booking->vehicle ? ($booking->vehicle->make . ' ' . $booking->vehicle->model) : 'Unknown Vehicle' }}
                                    </p>
                                    <p class="font-medium text-gray-300">
                                        <i class="fas fa-user-tie mr-1 text-purple-600"></i>
                                        Owner: {{ $booking->vehicle ? ($booking->vehicle->user->carOwner->firstname ?? $booking->vehicle->user->name ?? 'N/A') . ' ' . ($booking->vehicle->user->carOwner->lastname ?? '') : 'N/A' }}
                                    </p>
                                    <p class="text-sm text-gray-300">
                                        <i class="fas fa-calendar-alt mr-1"></i>
                                        {{ $booking->pickup_date->format('M d, Y') }} - {{ $booking->dropoff_date->format('M d, Y') }}
                                    </p>
                                    <p class="text-sm text-gray-300">
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ $booking->pickup_time->format('g:i A') }} - {{ $booking->dropoff_time->format('g:i A') }}
                                    </p>
                                    <p class="text-sm font-semibold text-green-600">
                                        <i class="fas fa-peso-sign mr-1"></i>
                                        ₱{{ number_format($booking->total_amount, 2) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="status-badge status-cancelled">{{ ucfirst($booking->status) }}</span>
                            @if($booking->additional_driver)
                                <p class="text-xs text-blue-600 mt-1">
                                    <i class="fas fa-user-plus mr-1"></i>Additional Driver
                                </p>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="table-row">
                    <p class="text-gray-500 text-center ml-6 py-8">No cancelled bookings found.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>
