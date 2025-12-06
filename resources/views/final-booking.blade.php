<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Final Booking Summary - RideHub</title>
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
        .summary-container {
            background: rgba(33,34,41,0.95);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 32px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 3px solid #e5e7eb;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }

        @media (max-width: 768px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #797979ff;
        }

        .summary-label {
            font-weight: 600;
            color: white;
        }

        .summary-value {
            color: #bebfc0ff;
            font-weight: 500;
        }

        .cost-breakdown {
            background: rgba(33,34,41,0.95);
            border: 2px solid #797979ff;
            border-radius: 8px;
            padding: 20px;
            margin: 24px 0;
        }

        .cost-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
        }

        .cost-label {
            font-weight: 500;
            color: white;
        }

        .cost-value {
            font-weight: 600;
            color: #bebfc0ff;
        }

        .total-cost {
            border-top: 2px solid #667eea;
            padding-top: 16px;
            margin-top: 16px;
            font-size: 18px;
            font-weight: 700;
            color: #667eea;
        }

        .btn-primary {
            background-color: #667eea;
            color: white;
            padding: 14px 32px;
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
            padding: 14px 32px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #4b5563;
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

    <!-- Hero Section -->
    <div class="hero-gradient py-16 px-4">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-4xl font-bold mb-4">Final Booking Summary</h1>
            <p class="text-xl">Review your booking details and confirm</p>
        </div>
    </div>

    <!-- Booking Summary -->
    <div class="max-w-4xl mx-auto mt-8 px-4 pb-12">
        <div class="summary-container">
            <!-- Vehicle Information -->
            <div class="section-title">
                <i class="fas fa-car mr-2"></i>Vehicle Information
            </div>
            @if($vehicle->image_path)
            <img src="{{ asset('storage/' . $vehicle->image_path) }}" alt="{{ $vehicle->make ?? 'Vehicle' }} Image" class="w-full h-48 object-cover rounded mb-4">
            @else
            <div class="w-full h-48 bg-gray-200 rounded mb-4 flex items-center justify-center">
                <i class="fas fa-image text-4xl text-gray-400"></i>
                <p class="text-gray-500 ml-2">No Image Available</p>
            </div>
            @endif
            <div class="summary-grid">
                <div class="summary-item">
                    <span class="summary-label">Owner:</span>
                    <span class="summary-value">{{ $vehicle->owner ?? 'N/A' }}</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Class:</span>
                    <span class="summary-value">{{ strtoupper($vehicle->class ?? 'N/A') }}</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Vehicle ID:</span>
                    <span class="summary-value">{{ $vehicle->vehicle_id ?? 'N/A' }}</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Seats:</span>
                    <span class="summary-value">{{ $vehicle->seats ?? 'N/A' }}</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Daily Rate:</span>
                    <span class="summary-value">PHP {{ number_format($vehicle->price ?? 0, 2) }}</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Transmission:</span>
                    <span class="summary-value">{{ $vehicle->transmission ?? 'N/A' }}</span>
                </div>
                <div class="summary-item">
                    <span class="summary-label">Contact:</span>
                    <span class="summary-value">{{ $vehicle->contact_number ?? 'N/A' }}</span>
                </div>
            </div>

                    <!-- Trip Details -->
                    <div class="section-title mt-6">
                        <i class="fas fa-route mr-2"></i>Trip Details
                    </div>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <span class="summary-label">Pickup Date & Time:</span>
                            <span class="summary-value">{{ $bookingData['pickup_date'] }} at {{ $bookingData['pickup_time'] }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Drop-off Date & Time:</span>
                            <span class="summary-value">{{ $bookingData['dropoff_date'] }} at {{ $bookingData['dropoff_time'] }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Duration:</span>
                            <span class="summary-value">{{ $durationDays }} days ({{ $durationHours }} hours)</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Additional Driver:</span>
                            <span class="summary-value">{{ $bookingData['additional_driver'] ? 'Yes' : 'No' }}</span>
                        </div>
                    </div>

                    <!-- Cost Breakdown -->
                    <div class="section-title mt-6">
                        <i class="fas fa-calculator mr-2"></i>Cost Breakdown
                    </div>
                    <div class="cost-breakdown">
                        <div class="cost-item">
                            <span class="cost-label">Daily Rate:</span>
                            <span class="cost-value">PHP {{ number_format($vehicle->price ?? 0, 2) }}</span>
                        </div>
                        <div class="cost-item">
                            <span class="cost-label">Number of Days:</span>
                            <span class="cost-value">{{ $durationDays }}</span>
                        </div>
                        <div class="cost-item">
                            <span class="cost-label">Subtotal:</span>
                            <span class="cost-value">PHP {{ number_format(($vehicle->price ?? 0) * $durationDays, 2) }}</span>
                        </div>
                        <div class="cost-item">
                            <span class="cost-label">System Fee:</span>
                            <span class="cost-value">PHP {{ number_format((($vehicle->price ?? 0) * $durationDays) * 0.15, 2) }}</span>
                        </div>
                        @if($bookingData['additional_driver'])
                        <div class="cost-item">
                            <span class="cost-label">Additional Driver Fee:</span>
                            <span class="cost-value">PHP 1,500.00</span>
                        </div>
                        @endif
                        <div class="total-cost">
                            <div class="cost-item">
                                <span class="cost-label">Total Amount:</span>
                                <span class="cost-value">PHP {{ number_format((($vehicle->price ?? 0) * $durationDays) * 1.15 + ($bookingData['additional_driver'] ? 1500 : 0), 2) }}</span>
                            </div>
                        </div>
                    </div>
                                <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-between items-center pt-6 border-t">
                <a href="{{ route('browse-available-cars') }}" class="btn-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Browse
                </a>
                <div class="flex gap-4">
                    <a href="{{ route('view-reservations', $vehicle->vehicle_id) }}" class="btn-secondary">
                        <i class="fas fa-edit mr-2"></i>Edit Booking
                    </a>
                    <form method="POST" action="{{ route('confirm-booking') }}" class="inline">
                        @csrf
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-check mr-2"></i>Confirm Booking
                        </button>
                    </form>

                </div>
            </div>
                </div>




            <!-- Important Notes -->
            <div class="mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <h3 class="font-semibold text-yellow-800 mb-2">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Important Notes:
                </h3>
                <ul class="text-sm text-yellow-700 space-y-1">
                    <li>• Please arrive 15 minutes before your scheduled pickup time</li>
                    <li>• The car owner will contact you to arrange pickup details</li>
                </ul>
            </div>
        </div>
    </div>
</body>

</html>
