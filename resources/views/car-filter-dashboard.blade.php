<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Car Filter Dashboard - RideHub Transportation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .car-card {
            transition: box-shadow 0.3s ease;
        }
        .car-card:hover {
            box-shadow: 0 10px 15px rgba(0,0,0,0.3);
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
                <a href="{{ route('dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg  transition-colors font-semibold">HOME</a>
                <a href="/customer-profile" class="hover:bg-neutral-700 px-4 py-2 rounded-lg  transition-colors">PROFILE</a>
                <a href="{{ route('browse-available-cars') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg  transition-colors">FLEET</a>
                <a href="{{ route('reservation-lists') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg  transition-colors">RESERVATION</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg  transition-colors">LOGOUT</button>
                </form>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <i class="fas fa-bars text-xl"></i>
            </div>
        </div>
    </nav>

    <!-- Car Filter Content -->
   <div class="min-h-screen py-12 px-4 mt-20 sm:px-6 lg:px-8 bg-gray-50">
    <div class="max-w-8xl mx-auto">
        <div class="bg-white shadow-lg shadow-gray-400 rounded-2xl p-8 border border-gray-300">
            <!-- Title -->
            <h1 class="text-3xl font-bold text-gray-900 mb-8 flex items-center gap-2">
                <i class="fa fa-car-side text-blue-600"></i> Search Car Filter
            </h1>

            <!-- Filter Form -->
            <form class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                <!-- Pick-up Date -->
                <div>
                    <label for="pickup-date" class="block text-sm font-semibold text-gray-700 mb-1">
                        <i class="fa fa-calendar-alt mr-1 text-blue-500"></i> Pick-up Date
                    </label>
                    <input type="date" id="pickup-date" name="pickup_date"
                        class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 px-3 py-2 text-gray-700" />
                </div>

                <!-- Pick-up Time -->
                <div>
                    <label for="pickup-time" class="block text-sm font-semibold text-gray-700 mb-1">
                        <i class="fa fa-clock mr-1 text-blue-500"></i> Pick-up Time
                    </label>
                    <input type="time" id="pickup-time" name="pickup_time"
                        class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 px-3 py-2 text-gray-700" />
                </div>

                <!-- Drop-off Date -->
                <div>
                    <label for="dropoff-date" class="block text-sm font-semibold text-gray-700 mb-1">
                        <i class="fa fa-calendar-check mr-1 text-blue-500"></i> Drop-off Date
                    </label>
                    <input type="date" id="dropoff-date" name="dropoff_date"
                        class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 px-3 py-2 text-gray-700" />
                </div>

                <!-- Drop-off Time -->
                <div>
                    <label for="dropoff-time" class="block text-sm font-semibold text-gray-700 mb-1">
                        <i class="fa fa-clock-rotate-left mr-1 text-blue-500"></i> Drop-off Time
                    </label>
                    <input type="time" id="dropoff-time" name="dropoff_time"
                        class="mt-1 block w-full rounded-lg border border-gray-300 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 px-3 py-2 text-gray-700" />
                </div>
            </form>

            <!-- Buttons -->
            <div class="flex justify-end gap-4">
                <button type="submit"
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition-all flex items-center gap-2">
                    <i class="fa fa-search"></i> Search
                </button>
                <a href="{{ route('browse-available-cars') }}"
                    class="px-6 py-3 bg-gray-600 text-white rounded-lg shadow hover:bg-gray-700 transition-all flex items-center gap-2">
                    <i class="fa fa-car"></i> Browse Cars
                </a>
            </div>
        </div>
    </div>
</div>
