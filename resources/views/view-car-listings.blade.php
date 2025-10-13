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
        .vehicle-card {
            border: 1px solid #ddd;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 16px;
            margin-bottom: 20px;
            background-color: white;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .vehicle-image {
            width: 150px;
            height: 90px;
            object-fit: contain;
            border-radius: 8px;
        }
        .vehicle-info {
            flex: 1;
        }
        .vehicle-info b {
            font-weight: 700;
        }
        .btn-available {
            background-color: #d32f2f;
            color: white;
            padding: 10px 24px;
            border-radius: 24px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }
        .btn-available:hover {
            background-color: #b71c1c;
        }
        .btn-view {
            border: 1px solid #ccc;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            background-color: white;
            margin-bottom: 8px;
        }
        .vehicle-status {
            color: #d32f2f;
            font-weight: 600;
            margin-top: 8px;
        }
        .add-vehicle-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
            color: black;
            background-color: #f0f0f0;
            padding: 8px 16px;
            border-radius: 12px;
            text-decoration: none;
            margin-bottom: 20px;
            float: right;
        }
        .add-vehicle-btn:hover {
            background-color: #e0e0e0;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }
        .status-accepted {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-denied {
            background-color: #fee2e2;
            color: #991b1b;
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
                <a href="{{ route('dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">HOME</a>
                <a href="#" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">RESERVATION</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto mt-8 px-4">
        <a href="{{ route('add.vehicle') }}" class="add-vehicle-btn">
            <i class="fas fa-car-plus"></i> Add a new vehicle
        </a>

        @forelse($vehicles as $vehicle)
        <div class="vehicle-card">
            <div>
                @if($vehicle->image_path)
                    <img src="{{ asset('storage/' . $vehicle->image_path) }}" alt="Vehicle Image" class="vehicle-image" />
                @else
                    <img src="https://via.placeholder.com/150x90?text=No+Image" alt="No Image" class="vehicle-image" />
                @endif
            </div>
            <div class="vehicle-info">
                <div class="text-xl font-bold mb-2">{{ $vehicle->make }}</div>
                <div><b>Car Owner:</b> {{ $vehicle->owner }}</div>
                <div><b>Address:</b> {{ $vehicle->address }}</div>
                <div><b>Contact:</b> {{ $vehicle->contact_number }}</div>
                <div><b>Class:</b> {{ strtoupper($vehicle->class) }}</div>
                <div class="mt-2 text-red-600 font-semibold">
                    {{ $vehicle->transmission }}/MT: PHP {{ number_format($vehicle->price, 2) }}
                </div>
                <div class="mt-2">
                    <span class="status-badge {{ $vehicle->status === 'pending' ? 'status-pending' : ($vehicle->status === 'accepted' ? 'status-accepted' : 'status-denied') }}">
                        {{ ucfirst($vehicle->status ?? 'pending') }}
                    </span>
                </div>
            </div>
            <div class="flex flex-col items-center gap-4">
                <button class="btn-view">View Reservation</button>
                <button class="btn-available status-btn"
                        data-vehicle-id="{{ $vehicle->id }}"
                        data-current-status="{{ $vehicle->availability_status ?? 'available' }}"
                        onclick="toggleAvailability(this)">
                    {{ ucfirst(str_replace('_', ' ', $vehicle->availability_status ?? 'available')) }}
                </button>
            </div>
        </div>
        @empty
        <p>No vehicles found.</p>
        @endforelse
    </div>

    <script>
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
                        button.style.backgroundColor = '#d32f2f';
                        button.style.cursor = 'pointer';
                    } else {
                        button.style.backgroundColor = '#666';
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
