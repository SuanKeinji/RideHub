<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Booking | RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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
    .cancel-form {
        border: 1px solid rgba(255, 255, 255, 0.10);
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        padding: 32px;
        width: 90%;
        max-width: 600px;
        margin: 100px auto 0 auto;
        background-color: rgba(31, 35, 46, 0.85);
        color: white;
    }
</style>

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
            <a href="{{ route('dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">HOME</a>
            <a href="/customer-profile" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">PROFILE</a>
            <a href="{{ route('browse-available-cars') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">FLEET</a>
            <a href="{{ route('reservation-lists') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">RESERVATIONS</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
            </form>
        </div>
    </div>
    </nav>

    <!-- Cancellation Form -->
    <main class="py-12">
        <h1 class="text-4xl font-bold text-white text-center mb-8">Request Booking Cancellation</h1>

        <div class="cancel-form">
            <!-- Booking Details -->
            <div class="mb-6">
                <h2 class="text-2xl font-semibold mb-4">Booking Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-300"><strong>Booking ID:</strong> {{ $booking->id }}</p>
                        <p class="text-gray-300"><strong>Vehicle:</strong> {{ $vehicle->make ?? 'Unknown' }} {{ $vehicle->model ?? '' }}</p>
                        <p class="text-gray-300"><strong>Status:</strong>
                            <span class="px-2 py-1 rounded-md text-white
                                @if($booking->status === 'active') bg-green-600
                                @elseif($booking->status === 'completed') bg-blue-600
                                @elseif($booking->status === 'pending') bg-yellow-600
                                @elseif($booking->status === 'rejected') bg-red-600
                                @elseif($booking->status === 'cancelled') bg-red-600
                                @else bg-gray-500 @endif">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-300"><strong>Pickup Date:</strong> {{ $booking->pickup_date ? $booking->pickup_date->format('M d, Y') : 'N/A' }}</p>
                        <p class="text-gray-300"><strong>Drop-off Date:</strong> {{ $booking->dropoff_date ? $booking->dropoff_date->format('M d, Y') : 'N/A' }}</p>
                        <p class="text-gray-300"><strong>Total Amount:</strong> ₱{{ number_format($booking->total_amount ?? 0, 2) }}</p>
                    </div>
                </div>
            </div>

            <!-- Cancellation Form -->
            <form method="POST" action="{{ route('cancel.booking', $booking->id) }}">
                @csrf

                <div class="mb-4">
                    <label for="reason" class="block text-white font-semibold mb-2">Reason for Cancellation *</label>
                    <select id="reason" name="reason" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 bg-gray-700 text-white" required>
                        <option value="">Select a reason</option>
                        <option value="change_of_plans">Change of plans</option>
                        <option value="found_alternative">Found alternative transportation</option>
                        <option value="personal_emergency">Personal emergency</option>
                        <option value="booking_error">Booking error</option>
                        <option value="vehicle_issues">Vehicle issues</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="mb-6">
                    <label for="comments" class="block text-white font-semibold mb-2">Additional Comments (Optional)</label>
                    <textarea id="comments" name="comments" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 bg-gray-700 text-white" placeholder="Please provide any additional details about your cancellation request..."></textarea>
                </div>

                <div class="flex justify-between">
                    <a href="{{ route('reservation-lists') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-md transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md transition-colors">
                        Submit Cancellation Request
                    </button>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="text-white text-center mt-10">
        <p>&copy; {{ date('Y') }} RideHub. All Rights Reserved.</p>
    </footer>

</body>
</html>
