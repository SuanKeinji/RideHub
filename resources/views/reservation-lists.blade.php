<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reservations | RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Favicon (optional) -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
</head>

<style>
    html, body {
        height: 100%;
        margin: 0;
    }
    main {
        flex: 1;
    }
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
    nav {
      position: sticky;
      top: 0;
      width: 100%;
      background-color: black;
      color: white;
      z-index: 50;
    }
    .reservation-card{
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            padding: 16px;
            width: 90%;
            margin: 150px auto 0 auto;
            background-color: rgba(31, 35, 46, 0.85);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            color: white;
    }
    .reservation-card:hover {
  transform: translateY(-6px) scale(1.03);
  border-color: #ffffff;
  box-shadow: 0 10px 30px rgba(255, 255, 255, 0.35),
              0 4px 12px rgba(0, 0, 0, 0.25);
}
</style>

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
    <main class=" py-12">
        <h1 class="text-4xl font-bold text-white text-center -mb-20">My Reservations</h1>

        @if (count($bookings) > 0)
            <div class=" grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 ">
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

                    <div class="reservation-card overflow-hidden">
                        <!-- Vehicle Image -->
                        @if (!empty($vehicle->image_path) && file_exists(public_path('storage/' . $vehicle->image_path)))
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
                            <h2 class="text-2xl font-semibold text-white mb-2">
                                {{ $vehicle->make ?? 'Unknown Vehicle' }} {{ $vehicle->model ?? '' }}
                            </h2>
                            <p class="text-gray-300 mb-1"><strong>Booking ID:</strong> {{ $booking->id ?? '—' }}</p>
                            <p class="text-gray-300 mb-1"><strong>Vehicle Class:</strong> {{ $vehicleClass }}</p>
                            <p class="text-gray-300 mb-1">
                                <strong>Status:</strong>
                                <span class="px-2 py-1 rounded-md text-white
                                    @if(($booking->status ?? '') === 'active') bg-green-600
                                    @elseif(($booking->status ?? '') === 'completed') bg-blue-600
                                    @elseif(($booking->status ?? '') === 'pending') bg-yellow-600
                                    @elseif(($booking->status ?? '') === 'rejected') bg-red-600
                                    @elseif(($booking->status ?? '') === 'cancelled') bg-red-600
                                    @else bg-gray-500 @endif">
                                    
                                    {{ ucfirst($booking->status ?? 'Pending') }}
                                </span>
                            </p>
                            <p class="text-gray-300 mb-1"><strong>Start Date:</strong> {{ $booking->pickup_date ? $booking->pickup_date->format('M d, Y') : '' }}</p>
                            <p class="text-gray-300 mb-1"><strong>End Date:</strong> {{ $booking->dropoff_date ? $booking->dropoff_date->format('M d, Y') : '' }}</p>
                            <p class="text-white font-semibold mt-3">
                                <strong>Total Price:</strong> ₱{{ number_format($booking->total_amount ?? 0, 2) }}
                            </p>
                            @if(($booking->status ?? '') !== 'completed' && ($booking->status ?? '') !== 'cancelled' && ($booking->status ?? '') !== 'cancellation_requested')
                                <a href="{{ route('cancel.booking.form', $booking->id) }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md transition-colors inline-block mt-3">
                                    Request Cancellation
                                </a>
                            @endif
                        </div>


                    </div>
                @endforeach
            </div>
        @else
            <p class="text-white text-center mt-60 text-lg">You have no reservations yet.</p>
        @endif
    </main>

    <!-- Footer -->
    <footer class="text-white text-center mt-10">
        <p>&copy; {{ date('Y') }} RideHub. All Rights Reserved.</p>
    </footer>

</body>
</html>
