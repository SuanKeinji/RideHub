<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Browse Available Cars - RideHub</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
      background: url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.1.0&q=60&w=3000') 
        no-repeat center center fixed;
      background-size: cover;
      font-family: 'Inter', sans-serif;
      backdrop-filter: blur(6px);
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -1;
    }

    nav {
      position: sticky;
      top: 0;
      width: 100%;
      background-color: black;
      color: white;
      z-index: 50;
    }

    .content-container {
      flex: 1;
      padding-bottom: 2rem;
    }

    /* scrollbar */
    .content-container::-webkit-scrollbar {
      width: 10px;
    }
    .content-container::-webkit-scrollbar-thumb {
      background-color: rgba(255,255,255,0.3);
      border-radius: 8px;
    }

    .vehicle-card {
      border: 1px solid rgba(255, 255, 255, 0.10);
      border-radius: 12px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.3);
      padding: 16px;
      background-color: rgba(31, 35, 46, 0.85);
      display: flex;
      flex-direction: column;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      color: white;
    }

    .vehicle-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    }

    footer {
      color: white;
      text-align: center;
      font-size: 14px;
    }
  </style>
</head>

<body>
  <div class="overlay"></div>

  <!-- Navigation -->
  <nav class="px-6">
    <div class="max-w-7xl mx-auto flex justify-between items-center h-20">
      <div class="flex items-center space-x-3">
        <img src="{{ asset('logo.png') }}" alt="RideHub Logo" class="h-[70px] w-auto object-contain" />
      </div>

      <div class="flex items-center space-x-6">
        <a href="{{ route('dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">HOME</a>
        <a href="{{ route('customer-profile') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">PROFILE</a>
        <a href="{{ route('browse-available-cars') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">FLEET</a>
        <a href="{{ route('reservation-lists') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">RESERVATION</a>
        <form method="POST" action="{{ route('logout') }}" class="inline">
          @csrf
          <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
        </form>
      </div>
    </div>
  </nav>

  <!-- Scrollable Content -->
  <div class="content-container">
    <div class="py-12 px-4 text-center text-white">
      <h1 class="text-4xl font-bold mb-2 drop-shadow-lg">Browse Available Cars</h1>
      <p class="text-lg text-gray-200">Find the perfect vehicle for your transportation needs</p>
    </div>

      <div class="ml-20 flex justify-start mb-8  top-24 z-50 ">
        <form id="filterForm" class="relative flex items-center w-56">
          <i class="fas fa-filter text-white absolute left-3 text-sm pointer-events-none"></i>
          <select id="vehicleFilter" name="vehicleFilter" class="w-30 bg-black/70 border border-gray-400/30 text-white rounded-lg pl-10 pr-4 py-2">
            <option value="ALL" {{ $filterClass === 'ALL' ? 'selected' : '' }}>ALL</option>
            <option value="AUTO" {{ $filterClass === 'AUTO' ? 'selected' : '' }}>AUTO</option>
            <option value="SUV" {{ $filterClass === 'SUV' ? 'selected' : '' }}>SUV</option>
            <option value="VAN" {{ $filterClass === 'VAN' ? 'selected' : '' }}>VAN</option>
          </select>
        </form>
      </div>

    <div class="max-w-9xl mx-auto mt-4 px-4">
      <!-- Vehicle Listings -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($vehicles as $vehicle)
        <div class="vehicle-card flex flex-col">
  <!-- Vehicle Image -->
  <div>
    @if($vehicle->image_path)
      <img src="{{ asset('storage/' . $vehicle->image_path) }}" alt="Vehicle Image" class="w-full h-48 object-cover rounded-t-2xl">
    @else
      <img src="https://via.placeholder.com/400x240?text=No+Image" alt="No Image" class="w-full h-48 object-cover rounded-t-2xl">
    @endif
  </div>

  <!-- Vehicle Info -->
  <div class="p-5 flex-1 flex flex-col justify-between text-white space-y-3">
    <div class="flex items-center justify-between">
      <h2 class="text-xl font-bold">{{ $vehicle->make }}</h2>
      <span class="px-3 py-1 text-sm font-semibold rounded-full {{ ($vehicle->availability_status ?? 'available') === 'available' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
        {{ ucfirst(str_replace('_', ' ', $vehicle->availability_status ?? 'available')) }}
      </span>
    </div>

    <div class="flex items-center justify-between">
      <span class="text-gray-400 font-medium">Price:</span>
      <span class="text-gray-100 font-bold text-lg">PHP {{ number_format($vehicle->price, 2) }}</span>
    </div>

    <!-- Vehicle Details - Mobile Responsive -->
    <div class="grid grid-cols-1 sm:grid-cols-1 gap-2 text-sm text-gray-300 mt-3">
      <div class="flex items-center gap-2"><i class="fas fa-user text-blue-400"></i> {{ $vehicle->seats ?? 'N/A' }} seats</div>
      <div class="flex items-center gap-2"><i class="fas fa-cog text-blue-400"></i> {{ ucfirst($vehicle->transmission ?? 'N/A') }}</div>
      <div class="flex items-center gap-2"><i class="fas fa-user-tie text-blue-400"></i> {{ $vehicle->owner }}</div>
      <div class="flex items-center gap-2"><i class="fas fa-map-marker-alt text-blue-400"></i> {{ $vehicle->address }}</div>
      <div class="flex items-center gap-2 sm:col-span-2"><i class="fas fa-phone text-blue-400"></i> {{ $vehicle->contact_number }}</div>
    </div>
  </div>

  <!-- Action Buttons -->
  <div class="p-5 border-t flex flex-col sm:flex-row gap-3 mt-3">
    <a href="{{ route('view-reservations-by-vehicle', $vehicle->vehicle_id) }}" class="flex-1 text-center px-4 py-2 rounded-lg border-2 border-gray-500 hover:bg-gray-500 hover:text-white transition duration-300">
      View Reservations
    </a>
    <button id="book-btn-{{ $vehicle->vehicle_id }}" class="flex-1 text-center px-4 py-2 rounded-lg bg-green-500 text-white font-semibold hover:bg-green-800 transition duration-300 book-btn"
      data-vehicle-id="{{ $vehicle->vehicle_id }}" data-availability="{{ $vehicle->availability_status ?? 'available' }}">
      Book Now
    </button>
  </div>
</div>

        @empty
          <div class="text-center py-12 text-gray-200 text-lg">No vehicles found for the selected filter.</div>
        @endforelse
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    © 2025 RideHub. All Rights Reserved.
  </footer>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const bookButtons = document.querySelectorAll('.book-btn');
      bookButtons.forEach(button => {
        const availability = button.getAttribute('data-availability');
        const vehicleId = button.getAttribute('data-vehicle-id');
        if (availability === 'available') {
          button.addEventListener('click', () => {
            window.location.href = `/view-reservations/${vehicleId}`;
          });
        } else {
          button.disabled = true;
          button.textContent = 'Unavailable';
          button.classList.add('bg-red-500', 'cursor-not-allowed');
        }
      });
    });

    document.getElementById('vehicleFilter').addEventListener('change', function () {
      const selected = this.value;
      let url = '';
      if (selected === 'ALL') {
        url = "{{ route('browse-available-cars') }}";
      } else {
        url = "{{ route('browse-available-cars', ['class' => '__TYPE__']) }}".replace('__TYPE__', selected);
      }
      window.location.href = url;
    });
  </script>

</body>
</html>
