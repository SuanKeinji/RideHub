<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>All Customers - Admin - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
            <h1 class="text-4xl font-bold mb-4">All Customers</h1>
            <p class="text-xl">Complete list of all registered customers</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($customers as $customer)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 p-6">
          
            <p class="text-gray-700 mb-2"><i class="fa fa-user mr-2 text-blue-500"></i><strong>User Type:</strong> Customer</p>
            <p class="text-gray-700 mb-2"><i class="fa fa-envelope mr-2 text-blue-500"></i><strong>Email:</strong> {{ $customer->email ?? 'Not Provided' }}</p>
            <p class="text-gray-700 mb-2"><i class="fa fa-map-marker-alt mr-2 text-blue-500"></i><strong>Address:</strong> {{ $customer->customer->address ?? 'Not Provided' }}</p>
            <p class="text-gray-700 mb-2"><i class="fa fa-id-card mr-2 text-blue-500"></i><strong>First Name:</strong> {{ $customer->customer->firstname ?? 'Not Provided' }}</p>
            <p class="text-gray-700 mb-2"><i class="fa fa-id-card-clip mr-2 text-blue-500"></i><strong>Last Name:</strong> {{ $customer->customer->lastname ?? 'Not Provided' }}</p>
            <p class="text-gray-700 mb-2"><i class="fa fa-circle-check mr-2 text-blue-500"></i><strong>Account Status:</strong> 
                <span class="{{ $customer->banned_at ? 'text-red-600' : 'text-green-600 font-semibold' }}">
                    {{ $customer->banned_at ? 'Banned' : 'Active' }}
                </span>
            </p>
            <p class="text-gray-700 mb-2"><i class="fa fa-calendar-plus mr-2 text-blue-500"></i><strong>Member Since:</strong> {{ $customer->created_at ? $customer->created_at->format('M d, Y') : 'Not Provided' }}</p>
            <p class="text-gray-700 mb-2"><i class="fa fa-clock-rotate-left mr-2 text-blue-500"></i><strong>Last Login:</strong> {{ $customer->updated_at ? $customer->updated_at->format('M d, Y H:i') : 'Not Provided' }}</p>
        </div>
        @empty
        <p class="text-center text-gray-500 col-span-full">No customers found.</p>
        @endforelse
    </div>
</body>
</html>
