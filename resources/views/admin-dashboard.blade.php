<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .admin-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .stats-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(3,3,3,0.3);
            padding: 24px;

        }
        .stats-card:hover {
  box-shadow: 0 8px 20px rgba(5,5,5,0.5);
}
        .stats-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(3,3,3,0.3);
            overflow: hidden;
        }
        .table-container:hover {
  box-shadow: 0 8px 20px rgba(5,5,5,0.5);
}
        .table-header {
            background: #f8fafc;
            padding: 16px 24px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-body {
            padding: 0;
        }
        .table-row {
            padding: 16px 24px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-row:hover {
            background-color: #f8fafc;
        }
        .table-row:last-child {
            border-bottom: none;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-active {
            background-color: #d1fae5;
            color: #065f46;
        }
        .status-inactive {
            background-color: #fee2e2;
            color: #991b1b;
        }
        .activity-item {
            padding: 12px 16px;
            border-left: 4px solid #667eea;
            margin-bottom: 8px;
            background: white;
            border-radius: 8px;
        }
        .chart-container {
            min-height: 300px;
            height: 300px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
           
        }
        canvas {
            width: 250px !important;
            height: 250px !important;
            flex-shrink: 0;
        }
        /* Prevent layout shifts during chart rendering */
        .chart-wrapper {
            contain: layout style paint;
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
                <a href="" class="hover:bg-neutral-700 px-4 py-2 rounded-lg transition-colors font-semibold">DASHBOARD</a>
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
            <h1 class="text-4xl font-bold mb-4">Admin Dashboard</h1>
            <p class="text-xl">Comprehensive overview of the RideHub platform</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8">
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Car Owners -->
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Car Owners</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $carOwnersCount ?? 0 }}</p>
                        <div class="mt-2">
                            <a href="{{ route('admin.car-owners.list') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium inline-flex items-center">
                                <i class="fas fa-arrow-right mr-1"></i>Manage Car Owners List
                            </a>
                        </div>
                    </div>
                    <div class="stats-icon bg-blue-100 text-blue-600">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>

            <!-- Total Customers -->
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Customers</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $customersCount ?? 0 }}</p>
                        <div class="mt-2">
                            <a href="{{ route('admin.customers.list') }}" class="text-green-600 hover:text-green-800 text-sm font-medium inline-flex items-center">
                                <i class="fas fa-arrow-right mr-1"></i>Manage Customers List
                            </a>
                        </div>
                    </div>
                    <div class="stats-icon bg-green-100 text-green-600">
                        <i class="fas fa-user-friends"></i>
                    </div>
                </div>
            </div>

            <!-- Total Cars -->
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Cars</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $totalCars ?? 0 }}</p>
                        <div class="mt-2">
                            <a href="{{ route('admin.cars.list') }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium inline-flex items-center">
                                <i class="fas fa-arrow-right mr-1"></i>Manage Cars List
                            </a>
                        </div>
                    </div>
                    <div class="stats-icon bg-purple-100 text-purple-600">
                        <i class="fas fa-car"></i>
                    </div>
                </div>
            </div>

            <!-- Active Bookings -->
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Active Bookings</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $activeBookingsCount ?? 0 }}</p>
                    </div>
                    <div class="stats-icon bg-orange-100 text-orange-600">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
            </div>

            <!-- Reported Customers -->
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Reported Customers</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $reportedCustomersCount ?? 0 }}</p>
                    </div>
                    <div class="stats-icon bg-red-100 text-red-600">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.reported-customers') }}" class="text-red-600 hover:text-red-800 text-sm font-medium">
                        <i class="fas fa-arrow-right mr-1"></i>Manage Reported Customers
                    </a>
                </div>
            </div>

            <!-- Reported Car Owners -->
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Reported Car Owners</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $reportedCarOwnersCount ?? 0 }}</p>
                    </div>
                    <div class="stats-icon bg-orange-100 text-orange-600">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
            </div>

            <!-- Manage Cars -->
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Manage Cars</p>
                        <p class="text-lg font-semibold text-gray-900">View & Edit Fleet</p>
                    </div>
                    <div class="stats-icon bg-purple-100 text-purple-600">
                        <i class="fas fa-car"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.pending-vehicles') }}" class="text-purple-600 hover:text-purple-800 text-sm font-medium">
                        <i class="fas fa-arrow-right mr-1"></i>Review Pending Cars
                    </a>
                </div>
            </div>
        </div>

        <!-- Interactive Pie Chart Section -->
        <div class="mb-8">
            <div class="bg-white rounded-lg shadow-lg shadow-gray-400 border-2 border-gray-300 p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-6 text-center">
                    <i class="fas fa-chart-pie mr-2 text-blue-600"></i>Platform Overview
                </h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Overall Pie Chart -->
                    <div class="flex flex-col items-center">
                        <h4 class="text-lg font-semibold text-gray-700 mb-2">Overall</h4>
                        <canvas id="overallChart" width="250" height="250"></canvas>
                    </div>

                    <!-- Chart Legend & Controls -->
                    <div class="flex flex-col justify-center">
                        <div id="chart-legend" class="space-y-3 mb-6">
                            <!-- Legend will be populated by Chart.js -->
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-gray-600 mb-2">💡 Click on any section to view details</p>
                            <button id="show-all-sections" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fas fa-eye mr-1"></i>Show All Sections
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Dashboard Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column - Car Owners & Customers -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Car Owners Section -->
                <div class="table-container" id="car-owners-section">
                    <div class="table-header">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-users mr-2 text-blue-600"></i>Car Owners
                        </h3>
                    </div>
                    <div class="table-body">
                        @forelse($carOwners ?? [] as $owner)
                        <div class="table-row">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-blue-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $owner->name ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-500">{{ $owner->email ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="status-badge status-active">Active</span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="table-row">
                            <p class="text-gray-500 text-center py-8">No car owners found.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Customers Section -->
                <div class="table-container" id="customers-section">
                    <div class="table-header">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-user-friends mr-2 text-green-600"></i>Customers
                        </h3>
                    </div>
                    <div class="table-body">
                        @forelse($customers ?? [] as $customer)
                        <div class="table-row">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $customer->name ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-500">{{ $customer->email ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="status-badge status-active">Active</span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="table-row">
                            <p class="text-gray-500 text-center py-8">No customers found.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Active Bookings Section -->
                <div class="table-container" id="bookings-section">
                    <div class="table-header">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-calendar-check mr-2 text-orange-600"></i>Active Bookings
                        </h3>
                    </div>
                    <div class="table-body">
                        @forelse($activeBookings ?? [] as $booking)
                        <div class="table-row">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-calendar text-orange-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900">Booking #{{ $booking->id ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-500">{{ $booking->created_at ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="status-badge status-active">Active</span>
                                    <p class="text-sm text-gray-500 mt-1">{{ $booking->status ?? 'Active' }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="table-row">
                            <p class="text-gray-500 text-center py-8">No active bookings found.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Pending Reports Section -->
                <div class="table-container" id="reports-section">
                    <div class="table-header">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-exclamation-triangle mr-2 text-red-600"></i>Pending Reports
                        </h3>
                    </div>
                    <div class="table-body">
                        @forelse($pendingReports ?? [] as $report)
                        <div class="table-row">
                            <div class="flex items-start justify-between">
                                <div class="flex items-start space-x-4">
                                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-user text-red-600"></i>
                                    </div>
                                    <div class="flex-1">
                                        <div class="mb-2">
                                            <p class="font-semibold text-gray-900">Reported by: {{ $report->reporter->name ?? 'N/A' }} ({{ $report->reporter->user_type ?? 'N/A' }})</p>
                                            <p class="text-sm text-gray-500">{{ $report->reporter->email ?? 'N/A' }}</p>
                                        </div>
                                        <div class="border-l-2 border-gray-300 pl-3">
                                            <p class="font-semibold text-gray-900">Reported User: {{ $report->reported->name ?? 'N/A' }}</p>
                                            <p class="text-sm text-gray-500">{{ $report->reported->email ?? 'N/A' }}</p>
                                            <a href="{{ route('admin.view.user.reports', $report->reported_id) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium inline-flex items-center mt-1">
                                                <i class="fas fa-eye mr-1"></i>View All Complaints
                                            </a>
                                        </div>
                                        <p class="font-medium text-gray-800 mt-2">{{ $report->subject }}</p>
                                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($report->details, 100) }}</p>
                                        <p class="text-xs text-gray-400 mt-1">{{ $report->created_at->format('M d, Y H:i') }}</p>
                                    </div>
                                </div>
                                <div class="text-right space-y-2">
                                    <form method="POST" action="{{ route('admin.report.warn', $report->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm hover:bg-yellow-600 transition-colors">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>Warn
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.report.ban', $report->id) }}" class="inline ml-2">
                                        @csrf
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600 transition-colors">
                                            <i class="fas fa-ban mr-1"></i>Ban
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="table-row">
                            <p class="text-gray-500 text-center py-8">No pending reports found.</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Column - Cars Overview & Recent Activity -->
            <div class="space-y-8">
                <!-- Cars by Type -->
                <div class="table-container" id="cars-section">
                    <div class="table-header">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-car mr-2 text-purple-600"></i>Cars Overview
                        </h3>
                    </div>
                    <div class="table-body">
                        <div class="table-row">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-car text-blue-600 text-sm"></i>
                                    </div>
                                    <span class="font-medium">Auto</span>
                                </div>
                                <span class="font-bold text-gray-900">{{ $autoCount ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="table-row">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-suv text-green-600 text-sm"></i>
                                    </div>
                                    <span class="font-medium">SUV</span>
                                </div>
                                <span class="font-bold text-gray-900">{{ $suvCount ?? 0 }}</span>
                            </div>
                        </div>
                        <div class="table-row">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-van-shuttle text-orange-600 text-sm"></i>
                                    </div>
                                    <span class="font-medium">Van</span>
                                </div>
                                <span class="font-bold text-gray-900">{{ $vanCount ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- System Status -->
                <div class="table-container" id="system-section">
                    <div class="table-header">
                        <h3 class="text-lg font-semibold text-gray-900">
                            <i class="fas fa-server mr-2 text-gray-600"></i>System Status
                        </h3>
                    </div>
                    <div class="table-body">
                        <div class="table-row">
                            <div class="flex items-center justify-between">
                                <span class="font-medium">Database</span>
                                <span class="status-badge status-active">Online</span>
                            </div>
                        </div>
                        <div class="table-row">
                            <div class="flex items-center justify-between">
                                <span class="font-medium">File Storage</span>
                                <span class="status-badge status-active">Online</span>
                            </div>
                        </div>
                        <div class="table-row">
                            <div class="flex items-center justify-between">
                                <span class="font-medium">Email Service</span>
                                <span class="status-badge status-active">Online</span>
                            </div>
                        </div>
                        <div class="table-row">
                            <div class="flex items-center justify-between">
                                <span class="font-medium">Payment Gateway</span>
                                <span class="status-badge status-active">Online</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get data from PHP variables
            const carOwnersCount = {{ $carOwnersCount ?? 0 }};
            const customersCount = {{ $customersCount ?? 0 }};
            const autoCount = {{ $autoCount ?? 0 }};
            const suvCount = {{ $suvCount ?? 0 }};
            const vanCount = {{ $vanCount ?? 0 }};

            // Calculate total vehicles
            const totalVehicles = autoCount + suvCount + vanCount;

            // Create Overall pie chart
            const overallCanvas = document.getElementById('overallChart');
            if (overallCanvas) {
                const overallChart = new Chart(overallCanvas.getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: ['Car Owners', 'Customers', 'Vehicles'],
                        datasets: [{
                            data: [carOwnersCount, customersCount, totalVehicles],
                            backgroundColor: ['#3B82F6', '#10B981', '#8B5CF6'],
                            borderWidth: 2,
                            borderColor: '#ffffff',
                            hoverBorderWidth: 3,
                            hoverBorderColor: '#000000'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        animation: {
                            duration: 0
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = ((value / total) * 100).toFixed(1);
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        },
                        onClick: function(event, elements) {
                            if (elements.length > 0) {
                                const clickedIndex = elements[0].index;
                                toggleSectionVisibility(clickedIndex);
                            }
                        }
                    }
                });

                // Create custom legend for overall chart
                const legendContainer = document.getElementById('chart-legend');
                if (legendContainer) {
                    legendContainer.innerHTML = '';

                    // Add Overall legend items
                    overallChart.data.labels.forEach((label, index) => {
                        const color = overallChart.data.datasets[0].backgroundColor[index];
                        const value = overallChart.data.datasets[0].data[index];

                        const legendItem = document.createElement('div');
                        legendItem.className = 'flex items-center justify-between p-2 rounded-lg cursor-pointer transition-colors';
                        legendItem.style.backgroundColor = 'rgba(255, 255, 255, 0.5)';
                        legendItem.innerHTML = `
                            <div class="flex items-center space-x-3">
                                <div class="w-4 h-4 rounded-full" style="background-color: ${color}"></div>
                                <span class="font-medium text-gray-700">${label}</span>
                            </div>
                            <span class="font-bold text-gray-900">${value}</span>
                        `;

                        legendItem.addEventListener('click', () => {
                            toggleSectionVisibility(index);
                        });

                        legendContainer.appendChild(legendItem);
                    });
                }
            }

            // Function to toggle section visibility
            function toggleSectionVisibility(clickedIndex) {
                const showAllBtn = document.getElementById('show-all-sections');
                if (!showAllBtn) return;

                // Hide all sections first
                hideAllSections();

                // Show specific section based on clicked index
                switch(clickedIndex) {
                    case 0: // Car Owners
                        const carOwnersSection = document.getElementById('car-owners-section');
                        if (carOwnersSection) {
                            carOwnersSection.style.display = 'block';
                        }
                        break;
                    case 1: // Customers
                        const customersSection = document.getElementById('customers-section');
                        if (customersSection) {
                            customersSection.style.display = 'block';
                        }
                        break;
                    case 2: // Vehicles
                        const carsSection = document.getElementById('cars-section');
                        if (carsSection) {
                            carsSection.style.display = 'block';
                        }
                        break;
                }

                // Update show all button text
                showAllBtn.textContent = 'Show All Sections';
            }

            // Function to hide all sections
            function hideAllSections() {
                const sections = document.querySelectorAll('.table-container');
                sections.forEach(section => {
                    section.style.display = 'none';
                });
            }

            // Show all sections function
            function showAllSections() {
                const sections = document.querySelectorAll('.table-container');
                sections.forEach(section => {
                    section.style.display = 'block';
                });
                const showAllBtn = document.getElementById('show-all-sections');
                if (showAllBtn) {
                    showAllBtn.textContent = 'Showing All Sections';
                }
            }

            // Show all sections button event listener
            const showAllBtn = document.getElementById('show-all-sections');
            if (showAllBtn) {
                showAllBtn.addEventListener('click', showAllSections);
            }

            // All sections are visible by default - no need to call showAllSections initially

            // Remove the interval to prevent any performance issues
            // setInterval(function() {
            //     console.log('Refreshing dashboard data...');
            // }, 120000);
        });
    </script>
</body>
</html>
