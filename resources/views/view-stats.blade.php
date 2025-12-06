<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Fleet Stats - RideHub Transportation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
</head>
<style>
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
</style>
<body>
    <nav class="bg-black text-white px-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center h-20"> 
            <div class="flex items-center space-x-3">
                <a href="{{ url('car-owner-dashboard') }}"> 
                    <div class="h-full flex items-center"> 
                        <!-- Logo wrapper keeps nav height steady -->
                        <img src="{{ asset('logo.png') }}" alt="RideHub Logo" class="logo-img h-[80px] w-auto object-contain" />
                    </div>
                </a>
            </div>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
        </div>
    </nav>

    <div class="py-2 mt-2">
        <div class="max-w-7xl mx-auto px-6">
            <a href="{{ route('car-owner-dashboard') }}" class="bg-[rgba(31,35,46,0.65)] border border-[rgba(31,35,46,0.95)] text-white hover:bg-[rgba(31,35,46,0.95)] inline-flex items-center px-4 py-2 rounded-lg shadow-sm transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
            </a>
        </div>
    </div>

    <main class="max-w-4xl mx-auto mt-8 bg-[rgba(31,35,46,0.65)] p-8 rounded-lg shadow-lg">
        <h2 class="text-2xl font-bold mb-6 text-white">Fleet Statistics</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-800">
            <div class="border rounded-lg p-4 shadow-sm bg-blue-300">
                <strong>Total Cars:</strong>
                <p>{{ $totalCars }}</p>
            </div>
            <div class="border rounded-lg p-4 shadow-sm bg-purple-300">
                <strong>Cars Available:</strong>
                <p>{{ $carsAvailable }}</p>
            </div>
        </div>
    </main>
</body>
</html>
