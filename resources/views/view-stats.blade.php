<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Fleet Stats - RideHub Transportation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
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
                <a href="#" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">RESERVATION</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <i class="fas fa-bars text-xl"></i>
            </div>
        </div>
    </nav>

    <div class="bg-gray-50 py-2">
        <div class="max-w-7xl mx-auto px-6">
            <a href="{{ route('car-owner-dashboard') }}" class="bg-white border border-blue-300 text-red-600 hover:bg-blue-50 hover:border-red-400 inline-flex items-center px-4 py-2 rounded-lg shadow-sm transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>
    </div>

    <main class="max-w-4xl mx-auto mt-8 bg-white p-8 rounded-lg shadow-lg">
        <h2 class="text-2xl font-bold mb-6">Fleet Statistics</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-800">
            <div class="border rounded-lg p-4 shadow-sm bg-blue-300">
                <strong>Total Cars:</strong>
                <p>{{ $totalCars }}</p>
            </div>
            <div class="border rounded-lg p-4 shadow-sm bg-gray-300">
                <strong>Cars Rented:</strong>
                <p>{{ $carsRented }}</p>
            </div>
            <div class="border rounded-lg p-4 shadow-sm bg-purple-300">
                <strong>Cars Available:</strong>
                <p>{{ $carsAvailable }}</p>
            </div>
        </div>
    </main>
</body>
</html>
