<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reservations | RideHub</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Favicon (optional) -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
</head>
<body class="bg-gray-100 text-gray-900">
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
                <a href="#" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">RESERVATION</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>
        </div>
    </nav>


    <!-- Reservations Section -->
    <main class="max-w-7xl mx-auto py-12 px-6">
        <h1 class="text-4xl font-bold mb-8 text-gray-800 text-center">My Reservations</h1>

        @if (count($bookings) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($bookings as $item)
                    @php
                        $vehicle = $item['vehicle'];
                        $booking = $item['booking'];
                        $class = get_class($vehicle);
                        $vehicleClass = match($class) {
                            'App\Models\Auto' => 'Auto',
                            'App\Models\Suv' => 'SUV',
                            'App\Models\Van' => 'Van',
                            default => 'Unknown'
                        };
                    @endphp

                    <div class="bg-white shadow-lg rounded-xl overflow-hidden hover:shadow-2xl transition transform hover:scale-105 duration-300">
                        <!-- Vehicle Image -->
                        @if (!empty($vehicle->image_path) && file_exists(storage_path('app/public/' . $vehicle->image_path)))
                            <img src="{{ asset('storage/' . $vehicle->image_path) }}" alt="Vehicle Image" class="w-full h-48 object-cover">
                        @elseif (!empty($vehicle->image))
                            <img src="{{ asset('storage/' . $vehicle->image) }}" alt="Vehicle Image" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">
                                <i class="fas fa-car text-5xl"></i>
                            </div>
                        @endif

                        <!-- Vehicle Info -->
                        <div class="p-5">
                            <h2 class="text-2xl font-semibold text-gray-900 mb-2">
                                {{ $vehicle->make ?? 'Unknown Vehicle' }} {{ $vehicle->model ?? '' }}
                            </h2>
                            <p class="text-gray-600 mb-1"><strong>Booking ID:</strong> {{ $booking->id ?? '—' }}</p>
                            <p class="text-gray-600 mb-1"><strong>Vehicle Class:</strong> {{ $vehicleClass }}</p>
                            <p class="text-gray-600 mb-1">
                                <strong>Status:</strong>
                                <span class="px-2 py-1 rounded-md text-white 
                                    @if(($booking->status ?? '') === 'approved') bg-green-600 
                                    @elseif(($booking->status ?? '') === 'pending') bg-yellow-500 
                                    @elseif(($booking->status ?? '') === 'rejected') bg-red-600 
                                    @else bg-gray-500 @endif">
                                    {{ ucfirst($booking->status ?? 'Pending') }}
                                </span>
                            </p>
                            <p class="text-gray-600 mb-1"><strong>Start Date:</strong> {{ $booking->pickup_date ? $booking->pickup_date->format('M d, Y') : '' }}</p>
                            <p class="text-gray-600 mb-1"><strong>End Date:</strong> {{ $booking->dropoff_date ? $booking->dropoff_date->format('M d, Y') : '' }}</p>
                            <p class="text-gray-800 font-semibold mt-3">
                                <strong>Total Price:</strong> ₱{{ number_format($booking->total_amount ?? 0, 2) }}
                            </p>
                        </div>

                        <!-- Source Tag -->
                        <div class="bg-gray-100 text-gray-600 text-sm px-5 py-3 flex justify-between items-center border-t">
                            <span>Source: {{ ucfirst($item['source']) }}</span>
                            <i class="fas fa-clock text-gray-500"></i>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-600 text-center mt-10 text-lg">You have no reservations yet.</p>
        @endif
    </main>

    <!-- Footer -->
    <footer class="bg-black text-gray-400 text-center py-4 mt-10">
        <p>&copy; {{ date('Y') }} RideHub. All Rights Reserved.</p>
    </footer>

</body>
</html>
