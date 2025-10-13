<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Reset Password - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-black text-white px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-white rounded-full p-2">
                    <i class="fas fa-car text-black text-xl"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold">RIDEHUB</h1>
                    <p class="text-xs text-gray-300">TRANSPORTATION</p>
                </div>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="/" class="hover:text-blue-400 transition-colors">HOME</a>
                <div class="relative group">
                    <a href="#" class="hover:text-blue-400 transition-colors flex items-center">
                        ABOUT <i class="fas fa-chevron-down ml-1 text-xs"></i>
                    </a>
                </div>
                <a href="#" class="hover:text-blue-400 transition-colors">FLEET</a>
                <a href="#" class="hover:text-blue-400 transition-colors">CONTACT</a>
                <a href="#" class="hover:text-blue-400 transition-colors">RESERVATION</a>
                <a href="#" class="hover:text-blue-400 transition-colors">EN</a>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <i class="fas fa-bars text-xl"></i>
            </div>
        </div>
    </nav>

    <!-- Reset Password Form -->
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <div class="flex justify-center">
                    <div class="bg-black rounded-full p-3">
                        <i class="fas fa-car text-white text-2xl"></i>
                    </div>
                </div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Reset your password
                </h2>

                @if(session('success'))
                    <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mt-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <p class="mt-2 text-center text-sm text-gray-600">
                    Enter your new password below.
                </p>
            </div>
            <form class="mt-8 space-y-6" action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ request('token') }}">
                <input type="hidden" name="email" value="{{ request('email') }}">

                <div class="rounded-md shadow-sm -space-y-px">
                    <div class="mb-4">
                        <label for="password" class="sr-only">New Password</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="New Password">
                    </div>
                    <div>
                        <label for="password_confirmation" class="sr-only">Confirm New Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Confirm New Password">
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-lock text-blue-500 group-hover:text-blue-400"></i>
                        </span>
                        Reset Password
                    </button>
                </div>

                <div class="text-center">
                    <a href="/login" class="font-medium text-blue-600 hover:text-blue-500">
                        Back to login
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-black text-white py-8">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p>&copy; 2025 RideHub Transportation. All rights reserved.</p>
        </div>
    </footer>

    <script>
        console.log('Reset Password page loaded');

        // Check for success message
        const successAlert = document.querySelector('.bg-green-100');
        if (successAlert) {
            console.log('Success message displayed:', successAlert.textContent.trim());
        }

        // Check for error messages
        const errorAlert = document.querySelector('.bg-red-100');
        if (errorAlert) {
            console.error('Error message displayed:', errorAlert.textContent.trim());
            const errorList = errorAlert.querySelectorAll('li');
            errorList.forEach((error, index) => {
                console.error(`Error ${index + 1}:`, error.textContent.trim());
            });
        }

        // Password strength validation
        document.getElementById('password').addEventListener('blur', function() {
            console.log('Password field blurred, length:', this.value.length);
            if (this.value.length < 8) {
                console.warn('Password is too short (minimum 8 characters)');
            }
        });

        // Password confirmation validation
        document.getElementById('password_confirmation').addEventListener('blur', function() {
            const password = document.getElementById('password').value;
            console.log('Password confirmation field blurred');
            if (this.value !== password) {
                console.warn('Password confirmation does not match');
            }
        });

        // Form submission logging
        document.querySelector('form').addEventListener('submit', function(e) {
            console.log('Reset password form submitted');
            console.log('Password length:', document.getElementById('password').value.length);
            console.log('Passwords match:', document.getElementById('password').value === document.getElementById('password_confirmation').value);
            console.log('Token:', document.querySelector('input[name="token"]').value);
            console.log('Email:', document.querySelector('input[name="email"]').value);
            console.log('CSRF token:', document.querySelector('input[name="_token"]').value);
        });

        // Log any errors that might occur
        window.addEventListener('error', function(e) {
            console.error('JavaScript error on reset password page:', e.error);
        });

        console.log('Reset password page initialization complete');
    </script>

</body>
</html>
