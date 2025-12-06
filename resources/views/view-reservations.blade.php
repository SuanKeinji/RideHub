<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Vehicle - RideHub</title>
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
        .form-container {
            background: rgba(33,34,41,0.95);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(97, 96, 96, 0.1);
            padding: 32px;
        }
        .form-group {
            margin-bottom: 24px;
        }
        .form-label {
            display: block;
            font-weight: 600;
            color: white;
            margin-bottom: 8px;
        }
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #838383ff;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn-primary {
            background-color: #667eea;
            color: white;
            padding: 12px 32px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #5a67d8;
        }
        .btn-secondary {
            background-color: #6b7280;
            color: white;
            padding: 12px 32px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #4b5563;
        }
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        input:checked + .slider {
            background-color: #667eea;
        }
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: white;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 2px solid #b8b8b8ff;
        }
        .date-time-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        @media (max-width: 768px) {
            .date-time-grid {
                grid-template-columns: 1fr;
            }
        }
        .vehicle-summary {
            background: rgba(33,34,41,0.95);
            border: 1px solid #838383ff;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 24px;
        }
        .vehicle-summary h3 {
            color: #1f2937;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .vehicle-summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        .vehicle-summary-item {
            display: flex;
            justify-content: space-between;
        }
        .vehicle-summary-label {
            font-weight: 600;
            color: white;
        }
        .vehicle-summary-value {
            color: #c2c2c2ff;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="bg-black text-white px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <div class="flex-shrink-0">
                    <i class="fas fa-car text-white text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold">RideHub</h1>
                    <p class="text-xs text-gray-300">TRANSPORTATION</p>
                </div>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('dashboard') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">HOME</a>
                <a href="/customer-profile" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">PROFILE</a>
                <a href="{{ route('browse-available-cars') }}" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">FLEET</a>
                <a href="#" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">RESERVATION</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors">LOGOUT</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Checkout Summary Section -->
    <div id="checkout-summary-section" class="max-w-4xl mx-auto mt-8 px-4 hidden">
        <div class="form-container">
            <div class="section-title">
                <i class="fas fa-shopping-cart mr-2"></i>Checkout Summary
            </div>
            <div id="checkout-items" class="mb-4">
                <!-- Items will be populated here -->
            </div>
            <div class="border-t pt-4 bg-blue-50 p-4 rounded">
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="font-semibold">Total System Fees (15%):</span>
                        <span id="checkout-total-system-fees" class="text-gray-700">PHP 0.00</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-semibold">Total Driver Fees:</span>
                        <span id="checkout-total-driver-fees" class="text-gray-700">PHP 0.00</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold border-t pt-2">
                        <span>Grand Total:</span>
                        <span id="checkout-grand-total" class="text-green-600">PHP 0.00</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero-gradient py-16 px-4">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-4xl font-bold mb-4">Book Your Vehicle</h1>
            <p class="text-xl">Complete your reservation details below</p>
        </div>
    </div>

    <!-- Booking Form -->
    <div class="max-w-4xl mx-auto mt-8 px-4 pb-12">
        <div class="form-container">
            <form action="{{ route('final-booking.post') }}" method="POST" id="booking-form">
                @csrf
                <input type="hidden" name="vehicle_id" value="{{ $vehicle->vehicle_id }}">

                <!-- Vehicle Information -->
                <div class="section-title">
                    <i class="fas fa-car mr-2"></i>Vehicle Information
                </div>
                <div class="vehicle-summary">
                    @if($vehicle->image_path)
                        <img src="{{ asset('storage/' . $vehicle->image_path) }}" alt="{{ $vehicle->make ?? 'Vehicle' }} Image" class="w-full h-48 object-cover rounded mb-4">
                    @else
                        <div class="w-full h-48 bg-gray-200 rounded mb-4 flex items-center justify-center">
                            <i class="fas fa-image text-4xl text-gray-400"></i>
                            <p class="text-gray-500 ml-2">No Image Available</p>
                        </div>
                    @endif
                    <div class="vehicle-summary-grid">
                        <div class="vehicle-summary-item">
                            <span class="vehicle-summary-label">Owner:</span>
                            <span class="vehicle-summary-value">{{ $vehicle->owner ?? 'N/A' }}</span>
                        </div>
                        <div class="vehicle-summary-item">
                            <span class="vehicle-summary-label">Class:</span>
                            <span class="vehicle-summary-value">{{ strtoupper($vehicle->class ?? 'N/A') }}</span>
                        </div>
                        <div class="vehicle-summary-item">
                            <span class="vehicle-summary-label">Vehicle ID:</span>
                            <span class="vehicle-summary-value">{{ $vehicle->vehicle_id ?? 'N/A' }}</span>
                        </div>
                        <div class="vehicle-summary-item">
                            <span class="vehicle-summary-label">Seats:</span>
                            <span class="vehicle-summary-value">{{ $vehicle->seats ?? 'N/A' }}</span>
                        </div>
                        <div class="vehicle-summary-item">
                            <span class="vehicle-summary-label">Daily Rate:</span>
                            <span class="vehicle-summary-value">PHP {{ number_format($vehicle->price ?? 0, 2) }}</span>
                        </div>
                        <div class="vehicle-summary-item">
                            <span class="vehicle-summary-label">Transmission:</span>
                            <span class="vehicle-summary-value">{{ $vehicle->transmission ?? 'N/A' }}</span>
                        </div>
                        <div class="vehicle-summary-item">
                            <span class="vehicle-summary-label">Contact:</span>
                            <span class="vehicle-summary-value">{{ $vehicle->contact_number ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Pickup Details -->
                <div class="section-title">
                    <i class="fas fa-calendar-plus mr-2"></i>Pickup Details
                </div>
                <div class="date-time-grid">
                    <div class="form-group">
                        <label class="form-label" for="pickup_date">Pick up Date *</label>
                        <input type="date" id="pickup_date" name="pickup_date" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="pickup_time">Pick up Time *</label>
                        <input type="time" id="pickup_time" name="pickup_time" class="form-input" required>
                    </div>
                </div>

                <!-- Drop-off Details -->
                <div class="section-title">
                    <i class="fas fa-calendar-minus mr-2"></i>Drop-off Details
                </div>
                <div class="date-time-grid">
                    <div class="form-group">
                        <label class="form-label" for="dropoff_date">Drop off Date *</label>
                        <input type="date" id="dropoff_date" name="dropoff_date" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="dropoff_time">Drop off Time *</label>
                        <input type="time" id="dropoff_time" name="dropoff_time" class="form-input" required>
                    </div>
                </div>

                <!-- Additional Options -->
                <div class="section-title">
                    <i class="fas fa-cogs mr-2"></i>Additional Options
                </div>

                <!-- Additional Driver -->
                <div class="form-group">
                    <label class="form-label" for="additional_driver_switch">Additional Driver</label>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-300">Add driver - 1,500</span>
                        <label class="switch" for="additional_driver_switch">
                            <input type="checkbox" name="additional_driver" id="additional_driver_switch">
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
            
                <!-- Submit Buttons -->
                <div class="form-group flex justify-between items-center pt-6 border-t relative gap-2">
                    <a href="{{ route('browse-available-cars') }}" class="btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Browse
                    </a>

                    <div class="flex gap-2 items-center">
                        <!-- Reset Button -->
                        <button type="reset" class="btn-secondary">
                            <i class="fas fa-undo mr-2"></i>Reset
                        </button>

                        <!-- Submit Button -->
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-paper-plane mr-2"></i>Review Booking
                        </button>
                    </div>
                </div>

                <!-- Hidden field for all multi-vehicle data -->
                <input type="hidden" name="multi_vehicles" id="multi_vehicles">

            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const bookingForm = document.querySelector('form');

            // Submit final booking
            bookingForm?.addEventListener('submit', () => {
                const multiBooking = localStorage.getItem('multiBooking');
                if (multiBooking) {
                    document.getElementById('multi_vehicles').value = multiBooking;
                    localStorage.removeItem('multiBooking');
                }
            });
        });
    </script>

    <script>
        console.log('🚗 View Reservations page loaded');

        // Handle Additional Driver Switch
        document.getElementById('additional_driver_switch').addEventListener('change', function() {
            console.log('🔄 Additional driver switch changed:', this.checked);
            const driverText = document.querySelector('.text-gray-600');

            if (this.checked) {
                driverText.textContent = 'Additional driver included - 1,500';
            } else {
                driverText.textContent = 'Add driver - 1,500';
            }
        });

        // Date validation
        document.getElementById('dropoff_date').addEventListener('change', function() {
            console.log('📅 Dropoff date changed:', this.value);
            const pickupDate = new Date(document.getElementById('pickup_date').value);
            const dropoffDate = new Date(this.value);

            if (dropoffDate <= pickupDate) {
                console.log('❌ Invalid date range detected');
                alert('Drop-off date must be after pick-up date');
                this.value = '';
            }
        });

        // Form submission with loading state
        document.getElementById('booking-form').addEventListener('submit', function(e) {
            console.log('📝 Form submission started');
            e.preventDefault(); // Prevent default form submission for debugging

            // Get all form values
            const formData = new FormData(this);
            const pickupDate = document.getElementById('pickup_date').value;
            const pickupTime = document.getElementById('pickup_time').value;
            const dropoffDate = document.getElementById('dropoff_date').value;
            const dropoffTime = document.getElementById('dropoff_time').value;
            const vehicleId = document.querySelector('input[name="vehicle_id"]').value;
            const additionalDriver = document.getElementById('additional_driver_switch').checked;

            // Convert vehicle_id to integer (remove prefix like "VAN-", "AUTO-", etc.)
            const vehicleIdInt = parseInt(vehicleId.replace(/\D/g, '')) || 1;

            console.log('📊 Form data collected:', {
                vehicle_id: vehicleId,
                vehicle_id_int: vehicleIdInt,
                pickup_date: pickupDate,
                pickup_time: pickupTime,
                dropoff_date: dropoffDate,
                dropoff_time: dropoffTime,
                additional_driver: additionalDriver,
                csrf_token: formData.get('_token')
            });

            // Update the form data with correct types
            formData.set('vehicle_id', vehicleIdInt.toString());
            formData.set('additional_driver', additionalDriver.toString());

            // Check if all required fields are filled
            if (!pickupDate || !pickupTime || !dropoffDate || !dropoffTime) {
                console.log('❌ Missing required fields');
                alert('Please fill in all required fields (pickup date/time and dropoff date/time)');
                return;
            }

            console.log('✅ All required fields are filled, proceeding with submission');

            // Show loading state
            const submitButton = document.querySelector('button[type="submit"]');
            console.log('🔄 Showing loading state');
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
            submitButton.disabled = true;

            console.log('🚀 Submitting form to:', this.action);
            console.log('📡 Form method:', this.method);

            // Submit the form
            this.submit();
            console.log('✅ Form submitted successfully');
        });

        // Add event listeners to track field changes
        document.getElementById('pickup_date').addEventListener('change', function() {
            console.log('📅 Pickup date changed:', this.value);
        });

        document.getElementById('pickup_time').addEventListener('change', function() {
            console.log('🕐 Pickup time changed:', this.value);
        });

        document.getElementById('dropoff_time').addEventListener('change', function() {
            console.log('🕐 Dropoff time changed:', this.value);
        });

        // Log any errors that might occur
        window.addEventListener('error', function(e) {
            console.error('❌ JavaScript error:', e.error);
        });

        console.log('🎯 View Reservations debugging initialized');
    </script>
</body>
</html>
