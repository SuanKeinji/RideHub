<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>All Cars - Admin - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            margin: 0;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            background: url('https://images.unsplash.com/photo-1495435229349-e86db7bfa013?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8Y2FyJTIwYmFja2dyb3VuZHxlbnwwfHwwfHx8MA%3D%3D&fm=jpg&q=60&w=3000') 
                no-repeat center center fixed;
            background-size: cover;
            font-family: 'Inter', sans-serif;
            backdrop-filter: blur(2px);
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

    <!-- Header -->
    <div class="admin-gradient py-16 px-4">
        <div class="max-w-7xl mx-auto text-center text-white">
            <h1 class="text-4xl font-bold mb-4">All Cars</h1>
            <p class="text-xl">Complete list of all  vehicles</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($cars as $car)
        <div class="bg-[rgba(33,34,41,0.95)] rounded-lg shadow-md shadow-gray-400 hover:shadow-gray-500 overflow-hidden hover:shadow-lg transition-shadow duration-300">
<img src="{{ $car->image_path ? asset('storage/' . $car->image_path) : asset('logo.png') }}" alt="{{ $car->make ?? 'Vehicle Image' }}" class="w-full h-48 object-cover" />
            <div class="p-4">
                <h2 class="text-lg text-white font-semibold mb-2">{{ $car->make ?? 'N/A' }}</h2>
                <p class="text-gray-300 mb-1"><strong>Owner:</strong> {{ $car->owner->first_name ?? 'N/A' }} {{ $car->owner->last_name ?? '' }}</p>
                <p class="text-gray-300 mb-1"><strong>Class:</strong> 
                    @if($car instanceof \App\Models\Auto)
                        Auto
                    @elseif($car instanceof \App\Models\Suv)
                        SUV
                    @elseif($car instanceof \App\Models\Van)
                        Van
                    @else
                        Unknown
                    @endif
                </p>
                <p class="text-gray-300 mb-1"><strong>Year:</strong> {{ $car->year ?? 'N/A' }}</p>
                <p class="text-gray-300 mb-1"><strong>Seats:</strong> {{ $car->seats ?? 'N/A' }}</p>

                <p class="text-gray-300 mb-1"><strong>Fuel Used:</strong> {{ $car->fuel_used ?? 'N/A' }}</p>
                <p class="text-gray-300 mb-1"><strong>Transmission:</strong> {{ $car->transmission ?? 'N/A' }}</p>
                <p class="text-gray-300 mb-1"><strong>Price (PHP):</strong> {{ $car->price ? number_format($car->price, 2) : 'N/A' }}</p>
                <p class="text-gray-300 mb-1"><strong>Status:</strong>
                    @if($car->availability_status === 'not_available')
                        <span class="text-red-700 font-semibold">No longer available</span>
                    @else
                        <span class="text-green-700 font-semibold">Available</span>
                    @endif
                </p>

            </div>
        </div>
        @empty
        <p class="text-center text-gray-500 col-span-full">No cars found.</p>
        @endforelse
    </div>
</body>
</html>
