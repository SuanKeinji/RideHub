<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>All Customers - Admin - RideHub</title>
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
            <h1 class="text-4xl font-bold mb-4">All Customers</h1>
            <p class="text-xl">Complete list of all registered customers</p>
        </div>
    </div>

    <!-- Main Content -->
   <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
    @forelse($customers as $customer)
    <div class="bg-[rgba(33,34,41,0.95)] shadow-lg shadow-gray-500 rounded-2xl shadow-sm hover:shadow-xl hover:shadow-gray-400 transition-all duration-300 p-6">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-2">
                <i class="fa fa-user text-blue-500 text-lg"></i>
                <h3 class="lg:text-xl md:text-lg text-sm font-semibold text-white">Customer</h3>
            </div>
            <span class="px-3 py-1 text-xs rounded-full font-semibold 
                {{ $customer->banned_at ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                {{ $customer->banned_at ? 'Banned' : 'Active' }}
            </span>
        </div>

        <div class="space-y-5 text-sm text-white">
            <p><i class="fa fa-envelope mr-2 text-blue-500"></i><strong>Email:</strong> {{ $customer->email ?? 'Not Provided' }}</p>
            <p><i class="fa fa-map-marker-alt mr-2 text-blue-500"></i><strong>Address:</strong> {{ $customer->customer->address ?? 'Not Provided' }}</p>
            <p><i class="fa fa-id-card mr-2 text-blue-500"></i><strong>First Name:</strong> {{ $customer->customer->firstname ?? 'Not Provided' }}</p>
            <p><i class="fa fa-id-card-clip mr-2 text-blue-500"></i><strong>Last Name:</strong> {{ $customer->customer->lastname ?? 'Not Provided' }}</p>
            <p><i class="fa fa-calendar-plus mr-2 text-blue-500"></i><strong>Member Since:</strong> {{ $customer->created_at ? $customer->created_at->format('M d, Y') : 'Not Provided' }}</p>
            <p><i class="fa fa-clock-rotate-left mr-2 text-blue-500"></i><strong>Last Login:</strong> {{ $customer->updated_at ? $customer->updated_at->format('M d, Y H:i') : 'Not Provided' }}</p>
        </div>
    </div>
    @empty
    <p class="text-center text-gray-500 col-span-full">No customers found.</p>
    @endforelse
</div>

</body>
</html>
