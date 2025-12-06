<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History | RideHub</title>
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
    .transaction-card{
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
    .transaction-card:hover {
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
                <a href="{{ route('car-owner-dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">PROFILE</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>
        </div>
    </nav>


    <!-- Transaction History Section -->
    <main class=" py-12">
        <h1 class="text-4xl font-bold text-white text-center mb-8">Transaction History</h1>

        @if (count($transactions) > 0)
            <div class="max-w-6xl mx-auto px-4">
                <div class="bg-[rgba(33,34,41,0.95)] rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-black/50">
                                <tr class="text-white">
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Vehicle</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Transaction ID</th>
                                    @if($user_type === 'car_owner')
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Customer</th>
                                    @endif
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Dates</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">{{ $user_type === 'car_owner' ? 'Earnings' : 'Total Price' }}</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Completed</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($transactions as $item)
                                    @php
                                        $vehicle = $item['vehicle'];
                                        $booking = $item['booking'];
                                        $customer = $item['customer'] ?? null;
                                        $class = get_class($vehicle);
                                        $vehicleClass = match($class) {
                                            'App\Models\Auto' => 'Auto',
                                            'App\Models\Suv' => 'SUV',
                                            'App\Models\Van' => 'Van',
                                            default => 'Unknown'
                                        };
                                    @endphp
                                    <tr class="bg-white/5 hover:bg-white/10 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-12 w-12">
                                                    @if (!empty($vehicle->image_path) && file_exists(public_path('storage/' . $vehicle->image_path)))
                                                        <img src="{{ asset('storage/' . $vehicle->image_path) }}" alt="Vehicle" class="h-12 w-12 rounded-lg object-cover">
                                                    @elseif (!empty($vehicle->image))
                                                        <img src="{{ asset('storage/' . $vehicle->image) }}" alt="Vehicle" class="h-12 w-12 rounded-lg object-cover">
                                                    @else
                                                        <img src="https://via.placeholder.com/48x48?text=No+Img" alt="No Image" class="h-12 w-12 rounded-lg object-cover">
                                                    @endif
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-white">
                                                        {{ $vehicle->make ?? 'Unknown' }} {{ $vehicle->model ?? '' }}
                                                    </div>
                                                    <div class="text-sm text-gray-300">{{ $vehicleClass }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                            TXN-{{ str_pad($booking->id ?? 0, 6, '0', STR_PAD_LEFT) }}
                                        </td>
                                        @if($user_type === 'car_owner')
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                            @if($customer)
                                                <div>{{ $customer->firstname ?? '' }} {{ $customer->lastname ?? '' }}</div>
                                                <div class="text-gray-300">{{ $booking->user->email ?? '' }}</div>
                                            @else
                                                <div class="text-gray-300">N/A</div>
                                            @endif
                                        </td>
                                        @endif
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                                @if(($booking->status ?? '') === 'completed') bg-green-600 text-white
                                                @elseif(($booking->status ?? '') === 'cancelled') bg-red-600 text-white
                                                @else bg-gray-500 text-white @endif">
                                                {{ ucfirst($booking->status ?? 'Completed') }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                            <div>{{ $booking->pickup_date ? $booking->pickup_date->format('M d, Y') : '' }}</div>
                                            <div class="text-gray-300">to {{ $booking->dropoff_date ? $booking->dropoff_date->format('M d, Y') : '' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-white">
                                            @if(($booking->status ?? '') === 'cancelled')
                                                <span class="text-red-400 font-semibold">Cancelled</span>
                                            @else
                                                ₱{{ number_format($booking->total_amount ?? 0, 2) }}
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-white">
                                            {{ $booking->updated_at ? $booking->updated_at->format('M d, Y') : '' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            @if($user_type === 'customer')
                                                <div class="bg-red-600 text-white px-3 py-2 rounded-lg text-xs hover:bg-red-700 transition-colors cursor-pointer text-center border border-red-500 shadow-lg">
                                                    <i class="fa fa-flag mr-1"></i>
                                                    <a href="{{ route('report.customer') }}" class="text-white hover:text-white no-underline">Report Car Owner</a>
                                                </div>
                                            @elseif($user_type === 'car_owner')
                                                <div class="bg-red-600 text-white px-3 py-2 rounded-lg text-xs hover:bg-red-700 transition-colors cursor-pointer text-center border border-red-500 shadow-lg">
                                                    <i class="fa fa-flag mr-1"></i>
                                                    <a href="{{ route('report.customer') }}?reported_email={{ $booking->user->email ?? '' }}&reported_type=customer" class="text-white hover:text-white no-underline">Report Customer</a>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <p class="text-white text-center mt-60 text-lg">You have no transaction history yet.</p>
        @endif
    </main>

    <!-- Footer -->
    <footer class="text-white text-center mt-10">
        <p>&copy; {{ date('Y') }} RideHub. All Rights Reserved.</p>
    </footer>

</body>
</html>
