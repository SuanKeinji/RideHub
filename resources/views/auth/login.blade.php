
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RideHub Transportation</title>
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

        .login-container {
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
</head>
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
        <div id="hamburgerBtn" class="md:hidden cursor-pointer z-50">
            <i class="fas fa-bars text-2xl"></i>
        </div>
        <div class="hidden md:flex items-center space-x-6">
            <a href="{{ url('/') }}" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-2 transition duration-300">Home</a>
            <a href="/login" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-2 transition duration-300">Login</a>
            <a href="/register" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-2 transition duration-300">Register</a>
        </div>
        </div>
    <div id="mobileMenu" class="hidden fixed top-20 left-0 w-full bg-black/90 text-white flex flex-col items-center space-y-3 py-4 md:hidden z-40">
        <a href="{{ url('/') }}" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-4 transition duration-300 w-3/4 text-center">Home</a>
        <a href="/login" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-4 transition duration-300 w-3/4 text-center">Login</a>
        <a href="/register" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-4 transition duration-300 w-3/4 text-center">Register</a>
    </div>
    </nav>
    <!-- Login Form -->
    <div class="flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="login-container space-y-8">
            <div>
                <div class="flex justify-center">
                    <div class="bg-black rounded-full p-3">
                        <i class="fas fa-car text-white text-2xl"></i>
                    </div>
                </div>
                <h2 class="mt-6 text-center text-2xl font-extrabold text-white">
                    Sign in to your account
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
                <p class="mt-2 text-center text-sm text-white/90">
                    Or
                    <a href="/register" class="font-medium text-blue-600 hover:text-blue-500">
                        create a new account
                    </a>
                </p>
            </div>
            <!-- Unified Login Form -->
            <form class="mt-8 space-y-6" action="/login" method="POST">
                @csrf
                <input type="hidden" name="remember" value="true" />
                <div class="rounded-md shadow-sm space-y-1">
                    <div>
                        <label for="email" class="sr-only">Email address</label>
                        <input id="email" name="email" type="email" autocomplete="email" required class="bg-neutral-300 appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900  focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Email address">
                    </div>
                    <div>
                        <label for="password" class="sr-only">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required class="bg-neutral-300 appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Password">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded cursor-pointer  ">
                        <label for="remember-me" class="ml-2 block text-sm text-white">
                            Remember me
                        </label>
                    </div>

                    <div class="text-sm">
                        <a href="/forgot-password" class="font-medium text-blue-600 hover:text-blue-500">
                            Forgot your password?
                        </a>
                    </div>
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-lock text-blue-500 group-hover:text-blue-400"></i>
                        </span>
                        Sign in
                    </button>
                </div>
            </form>
        </div>
    </div>


    <!-- Footer -->
    <footer class="text-white text-center mt-12 text-[14px]">
            <p>&copy; 2025 RideHub Transportation. All rights reserved.</p>
    </footer>
<script>
const hamburgerBtn = document.getElementById("hamburgerBtn");
const mobileMenu = document.getElementById("mobileMenu");

hamburgerBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
});
</script>

    <script>
        // Basic form validation
        document.getElementById('email').addEventListener('blur', function() {
            if (this.value && !this.value.includes('@')) {
                console.warn('Email format may be invalid');
            }
        });
    </script>

</body>
</html>
