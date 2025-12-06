<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Report Details - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            overflow-x: hidden;
            flex-direction: column;
            background: url('https://images.unsplash.com/photo-1495435229349-e86db7bfa013?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8N3x8Y2FyJTIwYmFja2dyb3VuZHxlbnwwfHwwfHx8MA%3D%3D&fm=jpg&q=60&w=3000') 
                no-repeat center center fixed;
            background-size: cover;
            font-family: 'Inter', sans-serif;
            backdrop-filter: blur(2px);
        }
        .report-card {
            background: rgba(33,34,41,0.95);
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 24px;
            margin-bottom: 24px;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending {
            background-color: #dfb614ff;
            color: #ffffffff;
        }
        .status-warned {
            background-color: #991b1b;
            color: #fed7d7;
        }
        .status-banned {
            background-color: #fecaca;
            color: #991b1b;
        }
        .activity-item {
            padding: 16px;
            border-left: 4px solid #667eea;
            margin-bottom: 12px;
            background: #f8fafc;
            border-radius: 8px;
        }
    </style>
</head>
<body class="bg-gray-50">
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
        <div class="mb-6">
            <a href="{{ route('admin-dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition-colors ml-10 mt-6">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>
    <!-- Header -->
    <div class="py-16 px-4">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h1 class="text-4xl font-bold mb-4">Car Owner Report Details</h1>
            <p class="text-xl">View all complaints against this car owner</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Customer Profile Card -->
        <div class="report-card">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-red-600 text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ $reportedUser->name ?? 'N/A' }}</h2>
                        <p class="text-gray-600">{{ $reportedUser->email ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-500">User Type: {{ $reportedUser->user_type ?? 'customer' }}</p>
                        @if($reportedUser->banned_at)
                            <span class="status-badge status-banned mt-2 inline-block">
                                <i class="fas fa-ban mr-1"></i>Banned Since {{ \Carbon\Carbon::parse($reportedUser->banned_at)->format('M d, Y') }}
                            </span>
                        @else
                            <span class="status-badge status-pending mt-2 inline-block">
                                <i class="fas fa-user-check mr-1"></i>Active User
                            </span>
                        @endif
                    </div>
                </div>
                <div class="text-right space-y-2">
                    @if(!$reportedUser->banned_at)
                        <form method="POST" action="{{ route('admin.report.ban', $reports->first()->id ?? 0) }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded text-sm hover:bg-red-600 transition-colors" 
                                    onclick="return confirm('Are you sure you want to ban this user?')">
                                <i class="fas fa-ban mr-1"></i>Ban User
                            </button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-2xl font-bold text-gray-900">{{ $reports->count() }}</p>
                    <p class="text-sm text-gray-600">Total Complaints</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-2xl font-bold text-gray-900">{{ $reports->where('status', 'pending')->count() }}</p>
                    <p class="text-sm text-gray-600">Pending</p>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="text-2xl font-bold text-gray-900">{{ $reports->where('status', 'warned')->count() }}</p>
                    <p class="text-sm text-gray-600">Warned</p>
                </div>
            </div>
        </div>

        <!-- Reports List -->
        <div class="report-card">
            <h3 class="text-xl font-bold text-gray-300 mb-6">
                <i class="fas fa-list mr-2 text-red-600"></i>All Complaints ({{ $reports->count() }})
            </h3>
            @forelse($reports as $report)
                <div class="activity-item">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-user text-blue-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900">{{ $report->reporter->name ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500">{{ $report->reporter->email ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <span class="status-badge {{ $report->status === 'pending' ? 'status-pending' : ($report->status === 'warned' ? 'status-warned' : 'status-banned') }}">
                            {{ ucfirst($report->status) }}
                        </span>
                    </div>
                    <div class="ml-11">
                        <h4 class="font-medium text-gray-900 mb-2">{{ $report->subject }}</h4>
                        <p class="text-gray-700 mb-3">{{ $report->details }}</p>

                        <div class="flex items-center justify-between text-sm text-gray-500">
                            <span>{{ \Carbon\Carbon::parse($report->created_at)->format('M d, Y H:i') }}</span>
                            @if($report->status === 'pending')
                                <div class="space-x-2">
                                    <form method="POST" action="{{ route('admin.report.warn', $report->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-yellow-500 text-white px-3 py-1 rounded text-xs hover:bg-yellow-600 transition-colors">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>Warn
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.report.ban', $report->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-xs hover:bg-red-600 transition-colors"
                                                onclick="return confirm('Ban this user based on this report?')">
                                            <i class="fas fa-ban mr-1"></i>Ban
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>

                        <!-- Display uploaded images -->
                        @if($report->image1_path || $report->image2_path || $report->image3_path)
                            <div class="mt-3">
                                <p class="text-sm font-medium text-gray-700 mb-2">Supporting Images:</p>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    @if($report->image1_path)
                                        <div class="relative">
                                            <img src="{{ asset($report->image1_path) }}" alt="Supporting Image 1" class="w-full h-32 object-cover rounded-lg border cursor-pointer" onclick="openModal('{{ asset($report->image1_path) }}')">
                                        </div>
                                    @endif
                                    @if($report->image2_path)
                                        <div class="relative">
                                            <img src="{{ asset($report->image2_path) }}" alt="Supporting Image 2" class="w-full h-32 object-cover rounded-lg border cursor-pointer" onclick="openModal('{{ asset($report->image2_path) }}')">
                                        </div>
                                    @endif
                                    @if($report->image3_path)
                                        <div class="relative">
                                            <img src="{{ asset($report->image3_path) }}" alt="Supporting Image 3" class="w-full h-32 object-cover rounded-lg border cursor-pointer" onclick="openModal('{{ asset($report->image3_path) }}')">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-gray-400 text-4xl mb-4"></i>
                    <p class="text-gray-500 text-lg">No complaints found for this customer.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="relative max-w-4xl max-h-screen p-4">
            <button onclick="closeModal()" class="absolute top-2 right-2 bg-white text-black rounded-full w-8 h-8 flex items-center justify-center hover:bg-gray-200 transition-colors">
                <i class="fas fa-times"></i>
            </button>
            <img id="modalImage" src="" alt="Full Size Image" class="max-w-full max-h-full object-contain">
        </div>
    </div>

    <script>
        function openModal(imageSrc) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('imageModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('imageModal').classList.add('hidden');
        }

        // Close modal when clicking outside the image
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Close modal with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>
</body>
</html>
