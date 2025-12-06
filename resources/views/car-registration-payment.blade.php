<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Registration Payment - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            overflow-x: hidden;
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
                <a href="{{ route('dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">HOME</a>
                <a href="#" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">RESERVATION</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-[rgba(33,34,41,0.95)] shadow-lg rounded-lg p-8 shadow-gray-500">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-white mb-2">Vehicle Registration Payment</h1>
                    <p class="text-gray-400">Review your vehicle details and complete the registration fee payment</p>
                </div>

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Vehicle Summary -->
                <div class="border border-gray-300 rounded-lg p-6 mb-8">
                    <h2 class="text-xl font-semibold text-white mb-4">Vehicle Summary</h2>
                    @if(session('vehicle_data.image'))
                        <div class="mb-6 flex justify-center">
                            <img src="{{ asset('storage/' . session('vehicle_data.image')) }}" alt="Vehicle Image" class="w-48 h-32 object-cover rounded-lg border border-gray-300">
                        </div>
                    @endif
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-300">Manufacturer:</span>
                                <span class="text-gray-300">{{ session('vehicle_data.make') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-300">Class:</span>
                                <span class="text-gray-300">{{ session('vehicle_data.class') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-300">Year:</span>
                                <span class="text-gray-300">{{ session('vehicle_data.year') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-300">Color:</span>
                                <span class="text-gray-300">{{ session('vehicle_data.color') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-300">Seats:</span>
                                <span class="text-gray-300">{{ session('vehicle_data.seats') }}</span>
                            </div>
                        </div>
                        <div class="space-y-3">

                            <div class="flex justify-between">
                                <span class="font-medium text-gray-300">Fuel:</span>
                                <span class="text-gray-300">{{ session('vehicle_data.fuel_used') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-300">Transmission:</span>
                                <span class="text-gray-300">{{ session('vehicle_data.transmission') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-300">Daily Rate:</span>
                                <span class="text-gray-300">₱{{ number_format((float) session('vehicle_data.price'), 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-300">Address:</span>
                                <span class="text-gray-300">{{ session('vehicle_data.address') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Summary -->
                <div class="border border-gray-400 rounded-lg p-6 mb-8">
                    <h2 class="text-xl font-semibold text-white mb-4">Payment Summary</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="font-medium text-gray-300">Vehicle Registration Fee:</span>
                            <span class="text-2xl font-bold text-green-600">₱200.00</span>
                        </div>
                        <div class="border-t border-gray-300 pt-3">
                            <div class="flex justify-between items-center">
                                <span class="font-semibold text-gray-200">Total Amount:</span>
                                <span class="text-3xl font-bold text-green-600">₱200.00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-between items-center">
                    <a href="{{ route('add.vehicle') }}" class="bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-gray-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Form
                    </a>
                    <form method="POST" action="{{ route('confirm-vehicle-registration') }}" class="inline">
                        @csrf
                        @foreach(session('vehicle_data') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors">
                            <i class="fas fa-credit-card mr-2"></i>Proceed to Payment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
