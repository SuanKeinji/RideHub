<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>All Cars - Admin - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <style>
        .admin-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-black text-white px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <div class="flex-shrink-0">
                    <i class="fas fa-car text-white text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold">RideHub</h1>
                    <p class="text-xs text-gray-300">ADMINISTRATION</p>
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
        </div>
    </nav>

    <!-- Header -->
    <div class="admin-gradient py-16 px-4">
        <div class="max-w-7xl mx-auto text-center text-white">
            <h1 class="text-4xl font-bold mb-4">All Cars</h1>
            <p class="text-xl">Complete list of all approved vehicles</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($cars as $car)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
<img src="{{ $car->image_path ? asset('storage/' . $car->image_path) : asset('logo.png') }}" alt="{{ $car->make ?? 'Vehicle Image' }}" class="w-full h-48 object-cover" />
            <div class="p-4">
                <h2 class="text-lg font-semibold mb-2">{{ $car->make ?? 'N/A' }}</h2>
                <p class="text-gray-600 mb-1"><strong>Owner:</strong> {{ $car->owner->first_name ?? 'N/A' }} {{ $car->owner->last_name ?? '' }}</p>
                <p class="text-gray-600 mb-1"><strong>Class:</strong> 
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
                <p class="text-gray-600 mb-1"><strong>Year:</strong> {{ $car->year ?? 'N/A' }}</p>
                <p class="text-gray-600 mb-1"><strong>Color:</strong> {{ $car->color ?? 'N/A' }}</p>
                <p class="text-gray-600 mb-1"><strong>Seats:</strong> {{ $car->seats ?? 'N/A' }}</p>
                <p class="text-gray-600 mb-1"><strong>Engine CC:</strong> {{ $car->engine_cc ?? 'N/A' }}</p>
                <p class="text-gray-600 mb-1"><strong>Fuel Used:</strong> {{ $car->fuel_used ?? 'N/A' }}</p>
                <p class="text-gray-600 mb-1"><strong>Transmission:</strong> {{ $car->transmission ?? 'N/A' }}</p>
                <p class="text-gray-600 mb-1"><strong>Price (PHP):</strong> {{ $car->price ? number_format($car->price, 2) : 'N/A' }}</p>
                <p class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $car->status == 'approved' ? 'bg-green-200 text-green-700' : 'bg-gray-200 text-gray-700' }}">
                    {{ ucfirst($car->status) ?? 'N/A' }}
                </p>
            </div>
        </div>
        @empty
        <p class="text-center text-gray-500 col-span-full">No cars found.</p>
        @endforelse
    </div>
</body>
</html>
