<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - RideHub Transportation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;

        }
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
        .register-container {
            background: rgba(31, 35, 46, 0.85);
            backdrop-filter: blur(4px);
            padding: 2.5rem;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            width: 100%;
            max-width: 420px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            color: white;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <nav class="bg-black text-white px-6">
    <div class="max-w-7xl mx-auto flex justify-between items-center h-20"> 
        <!-- Fixed nav height -->
        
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
    <!-- Register Form -->
    <div class=" flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="register-container space-y-8">
            <div>
                <div class="flex justify-center">
                    <div class="bg-black rounded-full p-3">
                        <i class="fas fa-car text-white text-2xl"></i>
                    </div>
                </div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-white">
                    Create your Account
                </h2>
                <p class="mt-2 text-center text-sm text-white/90">
                    Or
                    <a href="/login" class="font-medium text-blue-600 hover:text-blue-500">
                        Sign in to your Account
                    </a>
                </p>
            </div>
            <form class="mt-8 space-y-6" action="/register" method="POST">
                @csrf
                <div class="rounded-md shadow-sm space-y-1">
                    <div>
                        <label for="email-address" class="sr-only">Email address</label>
                    <input id="email-address" name="email" type="email" autocomplete="email" required class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Email address">
                    @error('email')
                        <script>
                            alert("Email is already in use.");
                        </script>
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                    <div>
                        <label for="password" class="sr-only">Password</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Password">
                    </div>
                    <div>
                        <label for="password-confirm" class="sr-only">Confirm Password</label>
                        <input id="password-confirm" name="password_confirmation" type="password" autocomplete="new-password" required class="appearance-none rounded-md relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm" placeholder="Confirm Password">
                    </div>
                </div>

                <div class="flex items-center">
                    <input id="agree-terms" name="agree-terms" type="checkbox" required class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded cursor-pointer">
                    <label for="agree-terms" class="ml-2 block text-xs text-white/90">
                        I agree to the
                        <a href="{{ route('terms-and-conditions') }}" class="text-blue-600 hover:text-blue-500">Terms and Conditions</a>
                        and
                        <a href="{{ route('privacy-policy') }}" class="text-blue-600 hover:text-blue-500">Privacy Policy</a>
                    </label>
                </div>

                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-user-plus text-blue-500 group-hover:text-blue-400"></i>
                        </span>
                        Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 RideHub Transportation. All rights reserved.</p>
    </footer>
    <script>
const hamburgerBtn = document.getElementById("hamburgerBtn");
const mobileMenu = document.getElementById("mobileMenu");

hamburgerBtn.addEventListener("click", () => {
    mobileMenu.classList.toggle("hidden");
});
</script>
</body>
</html>
