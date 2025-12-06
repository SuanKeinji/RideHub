<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Forgot Password - RideHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
</head>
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
        .forgot-container {
            background: rgba(31, 35, 46, 0.85);
            backdrop-filter: blur(4px);
            padding: 2.5rem;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 420px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
</style>
<body>
    <!-- Navigation -->
    <nav class="bg-black text-white px-6">
    <div class="max-w-7xl mx-auto flex justify-between items-center h-20"> 
        <div class="flex items-center space-x-3">
            <div class="h-full flex items-center">
                  <a href="{{ url('/') }}"> 
                    <img src="{{ asset('logo.png') }}" alt="RideHub Logo" class="logo-img h-[80px] w-auto object-contain" />
                 </a>
            </div>
        </div>


            <!-- Mobile menu button -->
            <div class="md:hidden">
                <i class="fas fa-bars text-xl"></i>
            </div>
        </div>
    </nav>  
    <!-- Forgot Password Form -->
    <div class="flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="forgot-container space-y-8">
            <div>
                <div class="flex justify-center">
                    <div class="bg-black rounded-full p-3">
                        <i class="fas fa-car text-white text-2xl"></i>
                    </div>
                </div>
                <h2 class="mt-6 text-center text-2xl font-extrabold text-white">
                    Forgot your Password?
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
                <p class="mt-2 text-center text-sm text-white/70">
                    Enter your email address and we'll send you a link to reset your password.
                </p>
            </div>
            <form class="mt-8 space-y-6" action="/forgot-password" method="POST">
                @csrf
                <div class="rounded-md shadow-sm -space-y-px">
                    <div>
                        <label for="email" class="sr-only">Email address</label>
                        <input id="email" name="email" type="email" autocomplete="email" required class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Email address">
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-envelope text-blue-500 group-hover:text-blue-400"></i>
                        </span>
                        Send Reset Link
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
    <footer class="text-white text-center mt-16">
            <p>&copy; 2025 RideHub Transportation. All rights reserved.</p>
    </footer>

    <script>
        console.log('Forgot Password page loaded');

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

        // Basic form validation
        document.getElementById('email').addEventListener('blur', function() {
            console.log('Email field blurred, value:', this.value);
            if (this.value && !this.value.includes('@')) {
                console.warn('Email format may be invalid');
            }
        });

        // Form submission logging
        document.querySelector('form').addEventListener('submit', function(e) {
            console.log('Forgot password form submitted');
            console.log('Email value:', document.getElementById('email').value);
            console.log('CSRF token:', document.querySelector('input[name="_token"]').value);
        });

        // Log any errors that might occur
        window.addEventListener('error', function(e) {
            console.error('JavaScript error on forgot password page:', e.error);
        });

        console.log('Forgot password page initialization complete');
    </script>

</body>
</html>
