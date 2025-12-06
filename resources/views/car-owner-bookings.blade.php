<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Car Bookings - RideHub Transportation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            background: url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fGRhcmslMjBjYXJ8ZW58MHx8MHx8fDA%3D&fm=jpg&q=60&w=3000') 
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
            <div class="flex items-center space-x-3">
                <a href="{{ url('car-owner-dashboard') }}"> 
                    <div class="h-full flex items-center"> 
                        <!-- Logo wrapper keeps nav height steady -->
                        <img src="{{ asset('logo.png') }}" alt="RideHub Logo" class="logo-img h-[80px] w-auto object-contain" />
                    </div>
                </a>
            </div>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
        </div>
    </nav>
    <div class="py-2 mt-2">
        <div class="max-w-7xl mx-auto px-6">
            <a href="{{ route('car-owner-dashboard') }}" class="bg-[rgba(31,35,46,0.65)] border border-[rgba(31,35,46,0.95)] text-white hover:bg-[rgba(31,35,46,0.95)] inline-flex items-center px-4 py-2 rounded-lg shadow-sm transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
            </a>
        </div>
    </div>
   <!-- Bookings Content -->
<div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="bg-[rgba(31,35,46,0.85)] shadow-xl rounded-2xl p-8">

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-6 rounded-lg border border-green-300 bg-green-50 text-green-800 px-4 py-3 text-sm shadow-sm">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-lg border border-red-300 bg-red-50 text-red-800 px-4 py-3 text-sm shadow-sm">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Bookings Table -->
            @if($bookings->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg shadow-sm">
                        <thead>
                            <tr class="bg-[rgba(41,45,56,0.95)]">
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Booking ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Renter Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Vehicle</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Pickup Date & Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Dropoff Date & Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Additional Driver</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Total Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white">
                            @foreach($bookings as $booking)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                        #{{ $booking->id }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                        {{ $booking->customer->customer->firstname ?? $booking->customer->first_name ?? 'N/A' }} {{ $booking->customer->customer->lastname ?? $booking->customer->last_name ?? '' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                        @php
                                            $vehicle = null;
                                            if ($booking->vehicle_type === 'App\\Models\\Auto') {
                                                $vehicle = \App\Models\Auto::where('vehicle_id', $booking->vehicle_id)->first();
                                            } elseif ($booking->vehicle_type === 'App\\Models\\Suv') {
                                                $vehicle = \App\Models\Suv::where('vehicle_id', $booking->vehicle_id)->first();
                                            } elseif ($booking->vehicle_type === 'App\\Models\\Van') {
                                                $vehicle = \App\Models\Van::where('vehicle_id', $booking->vehicle_id)->first();
                                            }
                                        @endphp
                                        {{ $vehicle ? ($vehicle->make . ' ' . $vehicle->model) : 'Unknown Vehicle' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                        {{ $booking->pickup_date ? $booking->pickup_date->format('M d, Y') : 'N/A' }}<br>
                                        <span class="text-white">{{ $booking->pickup_time ? $booking->pickup_time->format('g:i A') : 'N/A' }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                        {{ $booking->dropoff_date ? $booking->dropoff_date->format('M d, Y') : 'N/A' }}<br>
                                        <span class="text-white">{{ $booking->dropoff_time ? $booking->dropoff_time->format('g:i A') : 'N/A' }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                        @if($booking->additional_driver)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                <i class="fas fa-check mr-1"></i> Yes
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <i class="fas fa-times mr-1"></i> No
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if(in_array(strtolower($booking->status), ['confirmed', 'active']))
                                            <form method="POST" action="{{ route('car-owner-bookings.complete', $booking->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800 hover:bg-orange-200 transition-colors cursor-pointer">
                                                    <i class="fas fa-check mr-1"></i>
                                                    Mark as Done
                                                </button>
                                            </form>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if(strtolower($booking->status) === 'completed') bg-blue-100 text-blue-800
                                                @elseif(strtolower($booking->status) === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif(strtolower($booking->status) === 'cancelled') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800 @endif">
                                                @if(strtolower($booking->status) === 'completed')
                                                    <i class="fas fa-check-double mr-1"></i>
                                                @elseif(strtolower($booking->status) === 'pending')
                                                    <i class="fas fa-clock mr-1"></i>
                                                @elseif(strtolower($booking->status) === 'cancelled')
                                                    <i class="fas fa-times-circle mr-1"></i>
                                                @else
                                                    <i class="fas fa-question-circle mr-1"></i>
                                                @endif
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                        ₱{{ number_format($booking->total_amount, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-12">
                    <i class="fas fa-calendar-times text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-lg font-medium text-white mb-2">No Bookings Yet</h3>
                    <p class="text-white">You don't have any bookings for your cars at the moment.</p>
                </div>
            @endif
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
