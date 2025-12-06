<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Details - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            background: url('https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?ixlib=rb-4.1.0&q=60&w=3000') 
                no-repeat center center fixed;
            background-size: cover;
            font-family: 'Inter', sans-serif;
            backdrop-filter: blur(6px);
        } 
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: rgba(31, 35, 46, 0.85);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }
        .form-group {
            margin-bottom: 1.5rem;
            color: #ffffff;
        }
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 400;
            color: white;
        }
        .form-input {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #ffffff;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            color: black;
        }
        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .btn-primary {
            background-color: #0765f1ff;
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
        }
        .btn-primary:hover {
            background-color: #0749acff;
        }
        .btn-secondary {
            background-color: #6b7280;
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            margin-top: 0.5rem;
        }
        .btn-secondary:hover {
            background-color: #4b5563;
        }
        .gender-options {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
        }
        .gender-option {
            flex: 1;
            text-align: center;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .gender-option.active {
            background-color: #0765f1ff;
            color: white;
            border-color: #0765f1ff;
        }
        .gender-option:hover {
            border-color: #0765f1ff;
        }
        .password-strength {
            margin-top: 0.5rem;
            font-size: 0.875rem;
        }
        .strength-weak { color: #ef4444; }
        .strength-medium { color: #f59e0b; }
        .strength-strong { color: #10b981; }
    </style>
</head>
<body">
    <!-- Navigation -->
    <nav class="bg-black text-white px-6">
    <div class="max-w-7xl mx-auto flex justify-between items-center h-20"> 
        <div class="flex items-center space-x-3">
            <div class="h-full flex items-center"> 
                <a href="{{ url('customer-profile') }}"> 
                    <img src="{{ asset('logo.png') }}" alt="RideHub Logo" class="logo-img h-[80px] w-auto object-contain" />
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto mt-8 px-4">
        <div class="form-container">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-white mb-2">Account Details</h1>
                    <p class="text-white/80">Update your personal information and account settings</p>
                </div>

            <form id="accountDetailsForm" method="POST" action="{{ route('account-details.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')



                <!-- First Name -->
                <div class="form-group">
                    <label for="first_name" class="form-label ">First Name</label>
                    <input type="text" id="first_name" name="first_name" class="form-input"
                           value="{{ old('first_name', auth()->user()->first_name ?? '') }}"
                           placeholder="Enter your first name" required>
                    @error('first_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Last Name -->
                <div class="form-group">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" id="last_name" name="last_name" class="form-input"
                           value="{{ old('last_name', auth()->user()->last_name ?? '') }}"
                           placeholder="Enter your last name" required>
                    @error('last_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gender -->
                <div class="form-group">
                    <label class="form-label">Gender</label>
                    <div class="gender-options">
                        <div class="gender-option {{ (old('gender', auth()->user()->gender ?? '') === 'male') ? 'active' : '' }}"
                             onclick="selectGender('male')">
                            <i class="fas fa-mars mr-2"></i>Male
                        </div>
                        <div class="gender-option {{ (old('gender', auth()->user()->gender ?? '') === 'female') ? 'active' : '' }}"
                             onclick="selectGender('female')">
                            <i class="fas fa-venus mr-2"></i>Female
                        </div>
                        <div class="gender-option {{ (old('gender', auth()->user()->gender ?? '') === 'other') ? 'active' : '' }}"
                             onclick="selectGender('other')">
                            <i class="fas fa-genderless mr-2"></i>Other
                        </div>
                    </div>
                    <input type="hidden" id="gender" name="gender" value="{{ old('gender', auth()->user()->gender ?? '') }}">
                    @error('gender')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Contact Number -->
                <div class="form-group">
                    <label for="contact_number" class="form-label">Contact Number</label>
                    <input type="tel" id="contact_number" name="contact_number" class="form-input"
                           value="{{ old('contact_number', auth()->user()->contact_number ?? '') }}"
                           placeholder="Enter your contact number" required>
                    @error('contact_number')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Birth Date -->
                <div class="form-group">
                    <label for="birth_date" class="form-label">Birth Date</label>
                    <input type="date" id="birth_date" name="birth_date" class="form-input"
                           value="{{ old('birth_date', auth()->user()->birth_date ?? '') }}" required>
                    @error('birth_date')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Change Password Section -->
                <div class="border-t pt-6 mt-8">
                    <h3 class="text-lg font-semibold text-white mb-4">Change Password</h3>

                    <!-- Current Password -->
                    <div class="form-group">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-input"
                               placeholder="Enter your current password">
                        @error('current_password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" id="password" name="password" class="form-input"
                               placeholder="Enter your new password" onkeyup="checkPasswordStrength()">
                        <div id="password-strength" class="password-strength" style="display: none;"></div>
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm New Password -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input"
                               placeholder="Confirm your new password" onkeyup="checkPasswordMatch()">
                        <div id="password-match" class="password-strength" style="display: none;"></div>
                        @error('password_confirmation')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col gap-3 mt-8">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                    <button type="button" class="btn-secondary" onclick="resetForm()">
                        <i class="fas fa-undo mr-2"></i>Reset Form
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function selectGender(gender) {
            // Remove active class from all options
            document.querySelectorAll('.gender-option').forEach(option => {
                option.classList.remove('active');
            });

            // Add active class to selected option
            event.target.classList.add('active');

            // Set hidden input value
            document.getElementById('gender').value = gender;
        }

        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthDiv = document.getElementById('password-strength');

            if (password.length === 0) {
                strengthDiv.style.display = 'none';
                return;
            }

            let strength = 0;
            let feedback = '';

            // Length check
            if (password.length >= 8) strength += 1;
            else feedback += 'At least 8 characters. ';

            // Uppercase check
            if (/[A-Z]/.test(password)) strength += 1;
            else feedback += 'One uppercase letter. ';

            // Lowercase check
            if (/[a-z]/.test(password)) strength += 1;
            else feedback += 'One lowercase letter. ';

            // Number check
            if (/[0-9]/.test(password)) strength += 1;
            else feedback += 'One number. ';

            // Special character check
            if (/[^A-Za-z0-9]/.test(password)) strength += 1;
            else feedback += 'One special character.';

            strengthDiv.style.display = 'block';

            if (strength <= 2) {
                strengthDiv.className = 'password-strength strength-weak';
                strengthDiv.innerHTML = '<i class="fas fa-times-circle"></i> Weak: ' + feedback;
            } else if (strength <= 4) {
                strengthDiv.className = 'password-strength strength-medium';
                strengthDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Medium: ' + feedback;
            } else {
                strengthDiv.className = 'password-strength strength-strong';
                strengthDiv.innerHTML = '<i class="fas fa-check-circle"></i> Strong password!';
            }
        }

        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const matchDiv = document.getElementById('password-match');

            if (confirmPassword.length === 0) {
                matchDiv.style.display = 'none';
                return;
            }

            matchDiv.style.display = 'block';

            if (password === confirmPassword) {
                matchDiv.className = 'password-strength strength-strong';
                matchDiv.innerHTML = '<i class="fas fa-check-circle"></i> Passwords match!';
            } else {
                matchDiv.className = 'password-strength strength-weak';
                matchDiv.innerHTML = '<i class="fas fa-times-circle"></i> Passwords do not match!';
            }
        }

        function resetForm() {
            if (confirm('Are you sure you want to reset all changes?')) {
                document.getElementById('accountDetailsForm').reset();

                // Reset gender selection
                document.querySelectorAll('.gender-option').forEach(option => {
                    option.classList.remove('active');
                });

                // Hide password strength indicators
                document.getElementById('password-strength').style.display = 'none';
                document.getElementById('password-match').style.display = 'none';
            }
        }



        // Form validation before submission
        document.getElementById('accountDetailsForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;

            if (password && password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }

            if (password && password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long!');
                return false;
            }
        });
    </script>
</body>
</html>
