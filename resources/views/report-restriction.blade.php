<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Restriction - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    body {
        position: relative;
        background: url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.1.0&q=60&w=3000')
            no-repeat center center fixed;
        background-size: cover;
        font-family: 'Inter', sans-serif;
    }

    body::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.55);
        backdrop-filter: blur(6px);
        z-index: -1;
    }

    .restriction-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        margin-top: 120px;
        padding: 0 16px;
    }

    .restriction-header {
        text-align: center;
        color: white;
        margin-bottom: 24px;
    }

    .restriction-header h1 {
        font-size: 2.25rem;
        font-weight: 700;
    }

    .restriction-header p {
        font-size: 1.25rem;
    }

    .restriction-card {
        background-color: rgba(31, 35, 46, 0.85);
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(6, 6, 6, 0.6);
        border:1px solid rgba(4, 4, 4, 0.4);
        padding: 24px;
        margin-bottom: 24px;
        max-width: 600px;
        width: 100%;
    }

    .restriction-info {
        background-color: rgba(239, 68, 68, 0.1);
        border: 1px solid rgba(239, 68, 68, 0.3);
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 20px;
    }

    .restriction-info h3 {
        color: #ef4444;
        font-weight: 600;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }

    .restriction-info h3 i {
        margin-right: 8px;
    }

    .restriction-info p {
        color: #ffffff;
        margin-bottom: 12px;
    }

    .report-details {
        background-color: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 20px;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #ffffff;
    }

    .detail-value {
        color: #ffffff;
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-pending {
        background-color: rgba(251, 191, 36, 0.2);
        color: #fbbf24;
        border: 1px solid rgba(251, 191, 36, 0.3);
    }

    .status-warned {
        background-color: rgba(245, 158, 11, 0.2);
        color: #f59e0b;
        border: 1px solid rgba(245, 158, 11, 0.3);
    }

    .status-banned {
        background-color: rgba(239, 68, 68, 0.2);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .back-btn {
        background: #6b7280;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: background 0.25s;
        text-decoration: none;
        display: inline-block;
        text-align: center;
    }

    .back-btn:hover {
        background: #4b5563;
    }

    .back-btn i {
        margin-right: 6px;
    }
    </style>
</head>
<body>
     <!-- Navigation -->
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
            <a href="{{ Auth::user()->user_type === 'car_owner' ? route('car-owner-dashboard') : route('car-filter-dashboard') }}" class="bg-[rgba(31,35,46,0.65)] border border-[rgba(31,35,46,0.95)] text-white hover:bg-[rgba(31,35,46,0.95)] inline-flex items-center px-4 py-2 rounded-lg shadow-sm transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
            </a>
        </div>
    </div>

    <!-- Restriction Content -->
    <div class="restriction-wrapper">
        <div class="restriction-header">
            <h1>Report Submission Restricted</h1>
            <p>You have already submitted a report</p>
        </div>

        <div class="restriction-card">
            <div class="restriction-info">
                <h3><i class="fas fa-exclamation-triangle"></i>Report Limit Reached</h3>
                <p>{{ $message }}</p>
                <p>This policy helps maintain fair usage and prevents abuse of the reporting system.</p>
            </div>

            <div class="report-details">
                <h4 class="text-white font-semibold mb-3">Your Existing Report Details:</h4>

                <div class="detail-item">
                    <span class="detail-label">Submission Date:</span>
                    <span class="detail-value">{{ $reportDate }}</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Current Status:</span>
                    <span class="status-badge status-{{ strtolower($reportStatus) }}">{{ $reportStatus }}</span>
                </div>
            </div>

            <div class="text-center">
                <a href="{{ Auth::user()->user_type === 'car_owner' ? route('car-owner-dashboard') : route('car-filter-dashboard') }}" class="back-btn">
                    <i class="fas fa-home"></i>Return to Dashboard
                </a>
            </div>
        </div>
    </div>

</body>
</html>
