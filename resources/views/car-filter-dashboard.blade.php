<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Car Filter Dashboard - RideHub Transportation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

    <style>
        /* Sticky footer layout */
        html, body {
            height: 100%;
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
        main {
            flex: 1;
        }

        nav {
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .filter-card {
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            padding: 16px;
            width: 80%;
            margin: 150px auto 0 auto;
            background-color: rgba(31, 35, 46, 0.85);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            color: white;
        }

        .car-card {
            background-color: rgba(31, 35, 46, 0.85);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
            overflow: hidden;
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .car-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
        }

        footer {
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            padding: 15px 0;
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
                <a href="{{ route('dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">HOME</a>
                <a href="{{ route('customer-profile') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">PROFILE</a>
                <a href="{{ route('browse-available-cars') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">FLEET</a>
                <a href="{{ route('reservation-lists') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">RESERVATION</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>

            <div class="md:hidden">
                <i class="fas fa-bars text-xl"></i>
            </div>
        </div>
    </nav>

    <main>

        <!-- Filter Card -->
        <div class="max-w-7xl mx-auto">
            <div class="filter-card">
                <h1 class="text-3xl font-bold text-white mb-8 flex items-center gap-2">
                    <i class="fa fa-car-side text-white"></i> Search Car Filter
                </h1>

                <form id="filter-form" method="POST" action="{{ route('car-filter.filter') }}" class="mb-10">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                        <div>
                            <label class="block text-sm font-semibold text-white mb-1">
                                <i class="fa fa-calendar-alt mr-1"></i> Pick-up Date
                            </label>
                            <input type="date" name="pickup_date" required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-blue-500" />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-white mb-1">
                                <i class="fa fa-clock mr-1"></i> Pick-up Time
                            </label>
                            <input type="time" name="pickup_time" required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-blue-500" />
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-white mb-1">
                                <i class="fa fa-car mr-1"></i> Vehicle Type
                            </label>
                            <select name="vehicle_type"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-gray-700 focus:ring-2 focus:ring-blue-500">
                                <option value="">All Types</option>
                                <option value="auto">Auto</option>
                                <option value="van">Van</option>
                                <option value="suv">SUV</option>
                            </select>
                        </div>

                    </div>
                </form>

                <div class="flex justify-end gap-4">
                    <button type="submit" form="filter-form"
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition-all flex items-center gap-2">
                        <i class="fa fa-search"></i> Search
                    </button>
                    <a href="{{ route('browse-available-cars') }}"
                        class="px-6 py-3 bg-gray-600 text-white rounded-lg shadow hover:bg-gray-700 transition-all flex items-center gap-2">
                        <i class="fa fa-car"></i> Browse Cars
                    </a>
                </div>
            </div>

            <!-- Filtered Results Section -->
            @if(isset($vehicles))
                <div class="mt-10">
                    <h2 class="text-4xl font-bold text-white mb-6 text-center">Available Vehicles</h2>
                    @if($vehicles->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($vehicles as $vehicle)
                                <div class="car-card">
                                    @if($vehicle->image_path)
                                        <img src="{{ asset('storage/' . $vehicle->image_path) }}" class="w-full h-48 object-cover">
                                    @else
                                        <img src="https://via.placeholder.com/400x240?text=No+Image" class="w-full h-48 object-cover">
                                    @endif
                                    <div class="p-4">
                                        <h3 class="text-lg font-semibold text-white">{{ $vehicle->make }}</h3>
                                        <p class="text-neutral-300">{{ $vehicle->owner }}</p>
                                        <p class="text-neutral-300">{{ $vehicle->address }}</p>
                                        <div class="flex justify-between items-center mt-2">
                                            <span class="text-lg font-bold text-blue-400">PHP {{ number_format($vehicle->price, 2) }}</span>
                                            <a href="{{ route('view-reservations', $vehicle->vehicle_id) }}"
                                                class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors">
                                                Book Now
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-300 text-center">No vehicles available for the selected criteria.</p>
                    @endif
                </div>
            @endif
        </div>

    </main>

    <footer>
        © 2025 RideHub. All Rights Reserved.
    </footer>

</body>
</html>
