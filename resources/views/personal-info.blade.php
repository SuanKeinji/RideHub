<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Information - RideHub Transportation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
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
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body>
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
        </div>
    </nav>

    <!-- Personal Info Form -->
    <div class="min-h-screen py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto bg-[rgba(31,35,46,0.85)] shadow-lg rounded-lg p-8">
            <h2 class="text-3xl font-bold text-center text-white mb-8">Complete Your Profile</h2>

            <form method="POST" action="{{ route('personal-info.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Email (Read-only) -->
                <div>
                    <label for="email" class="block text-sm font-medium text-white/80">Email</label>
                    <input type="email" id="email" name="email" value="{{ $email }}" readonly
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100 cursor-not-allowed">
                </div>

                <!-- First Name -->
                <div>
                    <label for="firstname" class="block text-sm font-medium text-white/80">First Name</label>
                    <input type="text" id="firstname" name="firstname" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Last Name -->
                <div>
                    <label for="lastname" class="block text-sm font-medium text-white/80">Last Name</label>
                    <input type="text" id="lastname" name="lastname" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Gender -->
                <div>
                    <label for="gender" class="block text-sm font-medium text-white/80">Gender</label>
                    <select id="gender" name="gender" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <!-- Date of Birth -->
                <div>
                    <label for="dob" class="block text-sm font-medium text-white/80">Date of Birth</label>
                    <input type="date" id="dob" name="dob" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Contact Number -->
                <div>
                    <label for="contact_number" class="block text-sm font-medium text-white/80">Contact Number</label>
                    <input type="tel" id="contact_number" name="contact_number" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-white/80">Address</label>
                    <textarea id="address" name="address" rows="3" required
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                </div>

                <!-- Car Owner Checkbox -->
                <div class="flex items-center">
                    <input type="checkbox" id="car_owner" name="car_owner" value="1"
                           class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                    <label for="car_owner" class="ml-2 block text-sm text-white/80">
                        I am a Car Owner
                    </label>
                </div>

                <!-- Zip Code (Conditional) -->
                <div id="zip_code_field" class="hidden">
                    <label for="zip_code" class="block text-sm font-medium text-white/80">Zip Code</label>
                    <input type="text" id="zip_code" name="zip_code"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button type="submit"
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Save Information
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('car_owner').addEventListener('change', function() {
            const zipField = document.getElementById('zip_code_field');
            if (this.checked) {
                zipField.classList.remove('hidden');
            } else {
                zipField.classList.add('hidden');
            }
        });

        // Function to calculate age from date of birth
        function calculateAge(dob) {
            const today = new Date();
            const birthDate = new Date(dob);
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            return age;
        }

        // Form submission handler for age validation
        document.querySelector('form').addEventListener('submit', function(event) {
            const dobInput = document.getElementById('dob');
            const dobValue = dobInput.value;
            if (dobValue) {
                const age = calculateAge(dobValue);
                if (age < 18) {
                    alert('You must be at least 18 years old to proceed.');
                    event.preventDefault(); // Prevent form submission
                    return false;
                }
            }
        });
    </script>

    <!-- Footer -->
    <footer class="text-white text-center">
            <p>&copy; 2025 RideHub Transportation. All rights reserved.</p>
    </footer>
</body>
</html>
