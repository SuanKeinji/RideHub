<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Available Cars - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-gradient {
             background-image: url('https://hips.hearstapps.com/autoweek/assets/s3fs-public/Screen%252520Shot%2525202018-04-16%252520at%2525203.39.09%252520PM.png');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        .filter-btn {
            padding: 8px 16px;
            border-radius: 20px;
            border: 2px solid #ddd;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .filter-btn.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        .vehicle-card {
            border: 1px solid #ddd;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 16px;
            margin-bottom: 20px;
            background-color: white;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .vehicle-image {
            width: 150px;
            height: 90px;
            object-fit: contain;
            border-radius: 8px;
        }
        .vehicle-info {
            flex: 1;
        }
        .vehicle-info b {
            font-weight: 700;
        }
        .btn-available {
            background-color: #d32f2f;
            color: white;
            padding: 10px 24px;
            border-radius: 24px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }
        .btn-available:hover {
            background-color: #b71c1c;
        }
        .btn-view {
            border: 1px solid #ccc;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            background-color: white;
            margin-bottom: 8px;
        }
        .btn-book {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
            margin-bottom: 8px;
        }
        .btn-book:hover {
            background-color: #45a049;
        }
        .vehicle-status {
            color: #d32f2f;
            font-weight: 600;
            margin-top: 8px;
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
            <h1 class="text-4xl font-bold mb-4">Browse Available Cars</h1>
            <p class="text-xl">Find the perfect vehicle for your transportation needs</p>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="max-w-4xl mx-auto mt-8 px-4">
        <div class="flex flex-wrap gap-4 justify-center mb-8">
            <a href="{{ route('browse-available-cars') }}" class="filter-btn {{ $filterClass === 'ALL' ? 'active' : '' }}">ALL</a>
            <a href="{{ route('browse-available-cars', ['class' => 'AUTO']) }}" class="filter-btn {{ $filterClass === 'AUTO' ? 'active' : '' }}">AUTO</a>
            <a href="{{ route('browse-available-cars', ['class' => 'SUV']) }}" class="filter-btn {{ $filterClass === 'SUV' ? 'active' : '' }}">SUV</a>
            <a href="{{ route('browse-available-cars', ['class' => 'VAN']) }}" class="filter-btn {{ $filterClass === 'VAN' ? 'active' : '' }}">VAN</a>
        </div>

        <!-- Vehicle Listings -->
        <div class="grid grid-cols-2 gap-6 max-w-4xl mx-auto mt-8 px-4">
        @forelse($vehicles as $vehicle)
            <div class="bg-white rounded-2xl border border-gray-300 shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 flex flex-col">
                {{-- Vehicle Image --}}
                <div>
                    @if($vehicle->image_path)
                        <img src="{{ asset('storage/' . $vehicle->image_path) }}" alt="Vehicle Image" class="w-full h-48 object-cover rounded-t-2xl">
                    @else
                        <img src="https://via.placeholder.com/400x240?text=No+Image" alt="No Image" class="w-full h-48 object-cover rounded-t-2xl">
                    @endif
                </div>

                {{-- Vehicle Info --}}
                <div class="p-5 space-y-3 flex-1 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-gray-900">{{ $vehicle->make }}</h2>
                        <span class="px-3 py-1 lg:text-lg tex-xs font-semibold rounded-full 
                            {{ ($vehicle->availability_status ?? 'available') === 'available' 
                                ? 'bg-green-100 text-green-700' 
                                : 'bg-gray-300 text-red-600' }}">
                            {{ ucfirst(str_replace('_', ' ', $vehicle->availability_status ?? 'available')) }}
                        </span>
                    </div>
                         
                    <div class="flex items-center justify-between">
                        <span class="text-gray-600 font-medium">Price:</span>
                        <span class="text-gray-600 font-bold text-lg">PHP {{ number_format($vehicle->price, 2) }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-x-6 gap-y-2 text-sm text-gray-700">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-user text-blue-500"></i> {{ $vehicle->seats ?? 'N/A' }} seats
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-cog text-blue-500"></i> {{ ucfirst($vehicle->transmission ?? 'N/A') }}
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-user-tie text-blue-500"></i> {{ $vehicle->owner }}
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-blue-500"></i> {{ $vehicle->address }}
                        </div>
                        <div class="flex items-center gap-2 col-span-2">
                            <i class="fas fa-phone text-blue-500"></i> {{ $vehicle->contact_number }}
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="p-5 border-t flex flex-col sm:flex-row gap-3 ">
                    <a href="{{ route('reservation-lists') }}" 
                          class="flex-1 text-center px-4 py-2 rounded-lg border-2 border-gray-500 hover:bg-gray-500 hover:text-white transition duration-300 hover:scale-105">
                          View Reservations
                    </a>

                    @if(($vehicle->availability_status ?? 'available') === 'available')
                        <a href="{{ route('view-reservations', ['vehicle_id' => $vehicle->vehicle_id]) }}" 
                           class="flex-1 text-center px-4 py-2 rounded-lg bg-green-500 text-white font-semibold hover:bg-red-700 transition duration-300 hover:scale-105"
                           title="Vehicle ID: {{ $vehicle->vehicle_id }}">
                            Book Now
                        </a>
                    @else
                        <button disabled 
                           class="flex-1 text-center px-4 py-2 rounded-lg bg-red-400 text-white cursor-not-allowed">
                            Unavailable
                        </button>
                    @endif
                </div>
            </div>
        @empty
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">No vehicles found for the selected filter.</p>
        </div>
        @endforelse
        </div>
    </div>
</body>
</html>
