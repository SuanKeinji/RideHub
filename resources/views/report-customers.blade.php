<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report User - RideHub</title>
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

.form-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    margin-top: 120px;
    padding: 0 16px;
}

.form-header {
    text-align: center;
    color: white;
    margin-bottom: 24px;
}

.form-header h1 {
    font-size: 2.25rem;
    font-weight: 700;
}

.form-header p {
    font-size: 1.25rem;
}

.form-card {
    background-color: rgba(31, 35, 46, 0.85);
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(6, 6, 6, 0.6);
    border:1px solid rgba(4, 4, 4, 0.4);
    padding: 24px;
    margin-bottom: 24px;
}

.form-group {
    margin-bottom: 18px;
}

.form-label {
    font-weight: 600;
    color: #ffffff;
    margin-bottom: 8px;
    display: block;
}

.form-input,
.form-textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid rgba(255,255,255,0.4);
    border-radius: 8px;
    font-size: 15px;
    background-color: #d4d4d4;
}

.form-textarea {
    min-height: 120px;
}

.button-container {
    text-align: center;
    margin-top: 8px;    
}

.submit-btn {
    background: #ef4444;
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: 600;
    border: none;
    cursor: pointer;
    transition: background 0.25s;
}

.submit-btn:hover {
    background: #dc2626;
}

.submit-btn i {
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
            <a href="{{ route('car-owner-dashboard') }}" class="bg-[rgba(31,35,46,0.65)] border border-[rgba(31,35,46,0.95)] text-white hover:bg-[rgba(31,35,46,0.95)] inline-flex items-center px-4 py-2 rounded-lg shadow-sm transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
            </a>
        </div>
    </div>
<!-- Form Content -->
<div class="flex justify-center items-center flex-col mt-10 px-4">
    
    <div class="text-center text-white mb-6">
        <h1 class="text-4xl font-bold">Report User</h1>
        <p class="text-xl">Provide details about the user issue</p>
    </div>

    <div class="form-card w-full max-w-xl backdrop-blur-lg bg-[rgba(31,35,46,0.75)]">
        <form method="POST" action="{{ route('report.customer.submit') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" value="{{ $firstName }}" class="form-input" required readonly>
            </div>

            <div class="form-group">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" value="{{ $lastName }}" class="form-input" required readonly>
            </div>

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ $email }}" class="form-input" required readonly>
            </div>

            <div class="form-group">
                <label class="form-label">Reported User Type</label>
                <select name="reported_type" class="form-input" required>
                    <option value="">Select user type</option>
                    <option value="customer" {{ request('reported_type') === 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="car_owner" {{ request('reported_type') === 'car_owner' ? 'selected' : '' }}>Car Owner</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Reported User Email</label>
                <input type="email" name="reported_email" class="form-input" placeholder="Enter the email of the user to report" value="{{ request('owner_email') }}" required>
            </div>

            <div class="form-group">
                <label class="form-label">Please provide details of the report</label>
                <textarea name="details" class="form-textarea" placeholder="Describe the issue in detail..." required></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Upload Image 1 (Optional)</label>
                <input type="file" name="image1" class="form-input" accept="image/*">
            </div>

            <div class="form-group">
                <label class="form-label">Upload Image 2 (Optional)</label>
                <input type="file" name="image2" class="form-input" accept="image/*">
            </div>

            <div class="form-group">
                <label class="form-label">Upload Image 3 (Optional)</label>
                <input type="file" name="image3" class="form-input" accept="image/*">
            </div>

            <div class="form-group text-center">
                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane mr-2"></i>Send Report
                </button>
            </div>
        </form>
    </div>
</div>


    @if(session('success'))
    <script>
        alert("report submitted");
    </script>
    @endif


</body>
</html>
