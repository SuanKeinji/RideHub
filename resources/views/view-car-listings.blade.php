<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Car Listings - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
<style>
    html, body {
        height: 100%;
    }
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

    /* Vehicle card */
    .vehicle-card {
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        padding: 16px;
        margin-bottom: 20px;
        background-color: rgba(31, 35, 46, 0.85);
        display: flex;
        align-items: center;
        gap: 20px;
    }

    /* Vehicle image */
    .vehicle-image {
        width: 150px;
        height: 90px;
        object-fit: contain;
        border-radius: 8px;
    }

    .vehicle-info {
        flex: 1;
        color: white;
    }

    .vehicle-info b {
        font-weight: 700;
    }

    /* Availability button */
    .btn-available {
        background-color: #068b11ff;
        color: white;
        padding: 10px 24px;
        border-radius: 24px;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: background-color 0.3s ease;
    }

    .btn-available:hover {
        background-color: #056b0aff;
    }

    /* Add vehicle button */
    .add-vehicle-btn {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        color: white;
        background-color: rgba(31, 35, 46, 0.85);
        padding: 8px 16px;
        border-radius: 12px;
        text-decoration: none;
        margin: 30px auto 50px auto; /* Center horizontally */
        width: 220px;
        justify-content: center;
    }

    .add-vehicle-btn:hover {
        background-color: rgba(31, 35, 46, 0.95);
    }

    /* Mobile view adjustments */
    @media (max-width: 768px) {
        .vehicle-card {
            flex-direction: column; /* Stack image on top for mobile */
            align-items: flex-start;
        }

        .vehicle-card .vehicle-image {
            width: 100%; /* Full width image on mobile */
            height: auto;
        }

        .vehicle-card .vehicle-info {
            width: 100%; /* Full width info below image */
        }

        .vehicle-card .btn-available {
            width: 100%; /* Full width button under info */
            text-align: center;
        }

        .add-vehicle-btn {
            width: 60%;
        }
    }
</style>
</head>
<body>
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
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>
        <div id="hamburgerBtn" class="md:hidden cursor-pointer z-50">
            <i class="fas fa-bars text-2xl"></i>
        </div>
    </div>
        </div>
    <div id="mobileMenu" class="hidden fixed top-20 left-0 w-full bg-black/90 text-white flex flex-col items-center space-y-3 py-4 md:hidden z-40">
        <a href="{{ route('dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">HOME</a>
        <form method="POST" action="{{ route('logout') }}">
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
 <a href="{{ route('add.vehicle') }}" class="add-vehicle-btn">
            <i class="fas fa-car-plus"></i>+ Add a new vehicle
        </a>
    <div class="max-w-4xl mx-auto mt-8 px-4 space-y-6">
        @forelse($vehicles as $vehicle)
        <div class="vehicle-card">
            <div class="w-full md:w-32 mb-4 md:mb-0">
                @if($vehicle->image_path)
                    <img src="{{ asset('storage/' . $vehicle->image_path) }}" alt="Vehicle Image" class="vehicle-image" />
                @else
                    <img src="https://via.placeholder.com/150x90?text=No+Image" alt="No Image" class="vehicle-image" />
                @endif
            </div>
            <div class="vehicle-info flex-1 mb-4 md:mb-0">
                <div class="text-xl font-bold mb-2">{{ $vehicle->make }}</div>
                <div><b>Car Owner:</b> {{ $vehicle->owner }}</div>
                <div><b>Address:</b> {{ $vehicle->address }}</div>
                <div><b>Contact:</b> {{ $vehicle->contact_number }}</div>
                <div><b>Class:</b> {{ strtoupper($vehicle->class) }}</div>
                <div class="mt-2 text-red-600 font-semibold">
                    {{ $vehicle->transmission }}/MT: PHP {{ number_format($vehicle->price, 2) }}
                </div>

            </div>
            <div class="flex flex-col items-center gap-4">
                <!-- <button class="btn-view">View Reservation</button> -->
                <button class="btn-available status-btn"
                        data-vehicle-id="{{ $vehicle->vehicle_id }}"
                        data-current-status="{{ $vehicle->availability_status ?? 'available' }}"
                        onclick="toggleAvailability(this)">
                    {{ ucfirst(str_replace('_', ' ', $vehicle->availability_status ?? 'available')) }}
                </button>
            </div>
        </div>
        @empty
        <p class="text-white">No vehicles found.</p>
        @endforelse
    </div>

    <script>
            const hamburgerBtn = document.getElementById("hamburgerBtn");
    const mobileMenu = document.getElementById("mobileMenu");
    hamburgerBtn.addEventListener("click", () => {
        mobileMenu.classList.toggle("hidden");
    });
        function toggleAvailability(button) {
            const vehicleId = button.getAttribute('data-vehicle-id');
            const currentStatus = button.getAttribute('data-current-status');
            const newStatus = currentStatus === 'available' ? 'not_available' : 'available';

            // Disable button during request
            button.disabled = true;
            button.textContent = 'Updating...';

            // Make AJAX request
            fetch(`/cars/${vehicleId}/availability`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                                   document.querySelector('input[name="_token"]')?.value
                },
                body: JSON.stringify({
                    availability_status: newStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update button text and status
                    button.setAttribute('data-current-status', data.availability_status);
                    button.textContent = data.availability_status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());

                    // Change button color based on status
                    if (data.availability_status === 'available') {
                        button.style.backgroundColor = '#068b11ff'; // green
                        button.style.cursor = 'pointer';
                    } else {
                        button.style.backgroundColor = '#d32f2f'; // red
                        button.style.cursor = 'not-allowed';
                    }

                    // Show success message
                    alert('Status updated successfully!');
                } else {
                    throw new Error(data.error || 'Failed to update status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to update availability status. Please try again.');

                // Reset button text
                button.textContent = currentStatus.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
            })
            .finally(() => {
                // Re-enable button
                button.disabled = false;
            });
        }
    </script>
</body>
</html>
