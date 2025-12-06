<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RideHub Transportation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
html {
    scroll-behavior: smooth;
}


.section-bg {
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    position: relative;
}

/* Blur + dark overlay */
.section-bg::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    backdrop-filter: blur(6px);
}

.content {
    position: relative;
    z-index: 10;
}

/* Linked Background Images */
#welcome.section-bg {
    background-image: url("https://images.unsplash.com/photo-1696524147929-56f1e4a05caf?ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8ZGFyayUyMGNhcnxlbnwwfHwwfHx8MA%3D%3D&fm=jpg&q=60&w=3000");
}
    
#why.section-bg {
    background-image: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTtI5UpHb7en5PKaRqBGgSV20FiFU3cF5IzWQ&s");
}

#services.section-bg {
    background-image: url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTxRT6GlpVPF9Fzwmpa02mYiDEOZ0W5xZ5fnA&s");
}

.service-card {
background-color: rgba(31, 35, 46, 0.85);
    padding: 2rem;
    border-radius: 1rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.35);
}

.service-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.45);
}
</style>
</head>

<body class="bg-gray-50 snap-y snap-mandatory overflow-y-scroll">

    <!-- NAV BAR -->
    <nav class="fixed top-0 w-full z-50 bg-black text-white px-6 h-20">
        <div class="max-w-7xl mx-auto flex justify-between items-center h-full">
            <img src="{{ asset('logo.png') }}" alt="RideHub Logo" class="h-[80px] w-auto object-contain"/>

            <div class="hidden md:flex items-center space-x-8">
                <a href="#welcome" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-2 transition duration-300">Home</a>
                <a href="#why" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-2 transition duration-300">About Us</a>
                <a href="#services" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-2 transition duration-300">Services</a>
                <a href="/login" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-2 transition duration-300">Login</a>
                <a href="/register" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-2 transition duration-300">Register</a>
            </div>
                <div id="hamburgerBtn" class="md:hidden cursor-pointer">
                    <i class="fas fa-bars text-2xl"></i>
                </div>
        </div>
<div id="mobileMenu" class="hidden fixed top-20 left-0 w-full bg-black/90 text-white flex flex-col items-center space-y-3 py-4 md:hidden z-40">
    <a href="#welcome" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-4 transition duration-300 w-3/4 text-center">Home</a>
    <a href="#why" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-4 transition duration-300 w-3/4 text-center">About Us</a>
    <a href="#services" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-4 transition duration-300 w-3/4 text-center">Services</a>
    <a href="/login" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-4 transition duration-300 w-3/4 text-center">Login</a>
    <a href="/register" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-4 transition duration-300 w-3/4 text-center">Register</a>
</div>
    </nav>

    <!-- SECTION 1 - Welcome -->
    <section id="welcome" class="section-bg h-screen snap-start flex justify-center items-center text-white" id="welcome-bg">
        <div class="content text-center px-4">
            <h1 class="text-5xl font-bold mb-6">Welcome to RideHub</h1>
            <p class="text-xl mb-8">Your trusted partner for premium transportation services</p>

            <div class="flex gap-4 justify-center">
                <a href="/register" class="bg-purple-600 px-8 py-4 rounded-lg font-semibold hover:bg-purple-700 transition">Get Started</a>
                <a href="/login" class="border-2 border-white px-8 py-4 rounded-lg font-semibold hover:bg-white hover:text-purple-600 transition">Sign In</a>
            </div>
        </div>
    </section>

    <!-- SECTION 2 - Why Choose RideHub -->
    <section id="why" class="section-bg h-screen px-4 snap-start flex flex-col justify-center" id="why-bg">
        <div class="content text-center mb-12 text-white">
            <h2 class="text-3xl font-bold mb-4">Why Choose RideHub?</h2>
            <p class="text-lg">Experience the difference with our premium transportation services</p>
        </div>

        <div class="content grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            <div class="service-card text-center transition">
                <i class="fas fa-shield-alt text-blue-600 text-4xl mb-4"></i>
                <h3 class="text-xl font-bold text-white">Secure & Reliable</h3>
                <p class="text-white/80 mt-2">Verified drivers ensure your safety.</p>
            </div>
            <div class="service-card text-center transition">
                <i class="fas fa-clock text-green-600 text-4xl mb-4"></i>
                <h3 class="text-xl font-bold text-white">24/7 Service</h3>
                <p class="text-white/80 mt-2">Anytime, anywhere availability.</p>
            </div>
            <div class="service-card text-center transition">
                <i class="fas fa-star text-purple-600 text-4xl mb-4"></i>
                <h3 class="text-xl font-bold text-white">Premium Experience</h3>
                <p class="text-white/80 mt-2">Luxury and professional service.</p>
            </div>
        </div>
    </section>

    <!-- SECTION 3 - Our Services -->
    <section id="services" class="section-bg min-h-screen px-4 py-20 flex flex-col justify-center snap-start" id="services-bg">

      <div class="content text-center mb-12 text-white">
        <h2 class="text-3xl font-bold mb-4">Our Services</h2>
        <p class="text-lg">Comprehensive transportation solutions</p>
      </div>

      <div class="content grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
        <div class="service-card text-center transition">
          <i class="fas fa-car text-blue-600 text-4xl mb-6"></i>
          <h3 class="text-xl font-semibold text-white mb-2">Car Rentals</h3>
          <p class="text-white/80">Convenient rental vehicles.</p>
        </div>

        <div class="service-card text-center transition">
          <i class="fas fa-bus text-green-600 text-4xl mb-6"></i>
          <h3 class="text-xl font-semibold text-white mb-2">Group Transport</h3>
          <p class="text-white/80">Efficient group travel.</p>
        </div>
      </div>

      <div class="content text-center mt-16 text-white">
        <h2 class="text-xl font-bold mb-4">Ready to Experience Premium Transportation?</h2>
        <p class="text-lg mb-8">Trusted by thousands of satisfied customers</p>
      </div>

      <footer class="content text-center text-gray-200 mt-16">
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
