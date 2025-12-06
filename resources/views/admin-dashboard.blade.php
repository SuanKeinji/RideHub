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

        .stats-card {
            background-color: rgba(33, 34, 41, 0.95);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(248, 240, 240, 0.3);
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

            <div id="hamburgerBtn" class="md:hidden cursor-pointer">
                <i class="fas fa-bars text-2xl"></i>
            </div>
        </div>

        <!-- MOBILE MENU -->
        <div id="mobileMenu" class="hidden flex flex-col space-y-3 mt-4 md:hidden">
            <a href="{{ route('admin-dashboard') }}" class="px-4 py-2 rounded-lg bg-neutral-800">DASHBOARD</a>
            <a href="{{ route('admin-dashboard') }}" class="px-4 py-2 rounded-lg bg-blue-600">ADMIN</a>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="w-full text-left px-4 py-2 bg-neutral-800 rounded-lg">LOGOUT</button>
            </form>
        </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 py-8 ">
        <div class="max-w-7xl mx-auto text-center text-white mb-20">
            <h1 class="text-4xl font-bold mb-4">Admin Dashboard</h1>
            <p class="text-xl">Comprehensive overview of the RideHub platform</p>
        </div>
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 ">
            <!-- Total Car Owners -->
            <div class="stats-card ">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/90 text-sm font-medium">Total Car Owners</p>
                        <p class="text-3xl font-bold text-white/90">{{ $carOwnersCount ?? 0 }}</p>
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
                        <p class="text-white/90 text-sm font-medium">Total Customers</p>
                        <p class="text-3xl font-bold text-white/90">{{ $customersCount ?? 0 }}</p>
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
                        <p class="text-white/90 text-sm font-medium">Total Cars</p>
                        <p class="text-3xl font-bold text-white/90">{{ $totalCars ?? 0 }}</p>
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
                        <p class="text-white/90 text-sm font-medium">Active Bookings</p>
                        <p class="text-3xl font-bold text-white/90">{{ $activeBookingsCount ?? 0 }}</p>
                        <div class="mt-2">
                            <a href="{{ route('admin.active-bookings.list') }}" class="text-orange-600 hover:text-orange-800 text-sm font-medium inline-flex items-center">
                                <i class="fas fa-arrow-right mr-1"></i>Manage Active Bookings
                            </a>
                        </div>
                    </div>
                    <div class="stats-icon bg-orange-100 text-orange-600">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
            </div>

            <!-- Cancelled Bookings -->
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/90 text-sm font-medium">Cancelled Bookings</p>
                        <p class="text-3xl font-bold text-white/90">{{ $cancelledBookingsCount ?? 0 }}</p>
                        <div class="mt-2">
                            <a href="{{ route('admin.cancelled-bookings.list') }}" class="text-red-600 hover:text-red-800 text-sm font-medium inline-flex items-center">
                                <i class="fas fa-arrow-right mr-1"></i>View Cancelled Bookings
                            </a>
                        </div>
                    </div>
                    <div class="stats-icon bg-red-100 text-red-600">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                </div>
            </div>

            <!-- Reported Customers -->
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/90 text-sm font-medium">Reported Customers</p>
                        <p class="text-3xl font-bold text-white/90">{{ $reportedCustomersCount ?? 0 }}</p>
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
                        <p class="text-white/90 text-sm font-medium">Reported Car Owners</p>
                        <p class="text-3xl font-bold text-white/90">{{ $reportedCarOwnersCount ?? 0 }}</p>
                    </div>
                    <div class="stats-icon bg-orange-100 text-orange-600">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.reported-car-owners') }}" class="text-orange-600 hover:text-orange-800 text-sm font-medium">
                        <i class="fas fa-arrow-right mr-1"></i>Manage Reported Car Owners
                    </a>
                </div>
            </div>

            <!-- Banned Users -->
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/90 text-sm font-medium">Banned Users</p>
                        <p class="text-3xl font-bold text-white/90">{{ $bannedUsersCount ?? 0 }}</p>
                    </div>
                    <div class="stats-icon bg-red-100 text-red-600">
                        <i class="fas fa-ban"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.banned-users') }}" class="text-red-600 hover:text-red-800 text-sm font-medium">
                        <i class="fas fa-arrow-right mr-1"></i>View Banned Users
                    </a>
                </div>
            </div>


        </div>

        <!-- Interactive Pie Chart Section -->
        <div class="mb-8">
            <div class="bg-[rgba(33,34,41,0.95)] rounded-lg shadow-lg shadow-gray-400 p-6">
                <h3 class="text-xl font-bold text-white/90 mb-6 text-center">
                    <i class="fas fa-chart-pie mr-2 text-blue-600"></i>Platform Overview
                </h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Overall Pie Chart -->
                    <div class="flex flex-col items-center">
                        <h4 class="text-lg font-semibold text-white mb-2">Overall</h4>
                        <canvas id="overallChart" width="250" height="250"></canvas>
                    </div>

                    <!-- Chart Legend & Controls -->
                    <div class="flex flex-col justify-center">
                        <div id="chart-legend" class="space-y-3 mb-6">
                            <!-- Legend will be populated by Chart.js -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        <script>
        const hamburgerBtn = document.getElementById("hamburgerBtn");
        const mobileMenu = document.getElementById("mobileMenu");

        hamburgerBtn.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get data from PHP variables
            const carOwnersCount = {{ $carOwnersCount ?? 0 }};
            const customersCount = {{ $customersCount ?? 0 }};
            const autoCount = {{ $autoCount ?? 0 }};
            const suvCount = {{ $suvCount ?? 0 }};
            const vanCount = {{ $vanCount ?? 0 }};
            const cancelledBookingsCount = {{ $cancelledBookingsCount ?? 0 }};

            // Calculate total vehicles
            const totalVehicles = autoCount + suvCount + vanCount;

            // Create Overall pie chart
            const overallCanvas = document.getElementById('overallChart');
            if (overallCanvas) {
                const overallChart = new Chart(overallCanvas.getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: ['Car Owners', 'Customers', 'Vehicles', 'Active Bookings', 'Cancelled Bookings'],
                        datasets: [{
                            data: [carOwnersCount, customersCount, totalVehicles, {{ $activeBookingsCount ?? 0 }}, cancelledBookingsCount],
                            backgroundColor: ['#3B82F6', '#10B981', '#8B5CF6', '#F59E0B', '#EF4444'],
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
                            <span class="font-bold text-white/90">${value}</span>
                        `;

                        legendItem.addEventListener('click', () => {
                            toggleSectionVisibility(index);
                        });

                        legendContainer.appendChild(legendItem);
                    });
                }
            }
        });
    </script>
</body>
</html>

<!-- php artisan db:seed --class=AdminUserSeeder -->
