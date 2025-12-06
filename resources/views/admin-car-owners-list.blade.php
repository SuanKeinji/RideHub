<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>All Car Owners - Admin - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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

    <div class="py-16">
        <div class="max-w-7xl mx-auto text-center text-white">
            <h1 class="text-4xl font-bold mb-4">All Car Owners</h1>
            <p class="text-xl">Complete list of all registered car owners</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse($carOwners as $owner)
    <div class="bg-[rgba(33,34,41,0.95)] rounded-2xl shadow-sm hover:shadow-xl hover:shadow-gray-400 transition-all duration-300 p-6">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-2">
                <i class="fa fa-id-card text-indigo-500 text-lg"></i>
                <h2 class="text-lg font-semibold text-white">
                    {{ $owner->carOwner->firstname ?? 'N/A' }} {{ $owner->carOwner->lastname ?? '' }}
                </h2>
            </div>
            <span class="px-3 py-1 text-xs rounded-full font-semibold 
                {{ $owner->banned_at ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                {{ $owner->banned_at ? 'Banned' : 'Active' }}
            </span>
        </div>

        <div class="space-y-4 text-sm text-white">
            <p><i class="fa fa-venus-mars mr-2 text-indigo-500"></i><strong>Gender:</strong> {{ $owner->carOwner->gender ?? 'N/A' }}</p>
            <p><i class="fa fa-cake-candles mr-2 text-indigo-500"></i><strong>Date of Birth:</strong> {{ $owner->carOwner->dob ?? 'N/A' }}</p>
            <p><i class="fa fa-phone mr-2 text-indigo-500"></i><strong>Contact Number:</strong> {{ $owner->carOwner->contact_number ?? 'N/A' }}</p>
            <p><i class="fa fa-map-marker-alt mr-2 text-indigo-500"></i><strong>Address:</strong> {{ $owner->carOwner->address ?? 'N/A' }}</p>
            <p><i class="fa fa-location-pin mr-2 text-indigo-500"></i><strong>Zip Code:</strong> {{ $owner->carOwner->zip_code ?? 'N/A' }}</p>
            <p><i class="fa fa-envelope mr-2 text-indigo-500"></i><strong>Email:</strong> {{ $owner->email ?? 'N/A' }}</p>
        </div>
    </div>
    @empty
    <p class="text-center text-white col-span-full">No car owners found.</p>
    @endforelse
</div>

</body>
</html>
