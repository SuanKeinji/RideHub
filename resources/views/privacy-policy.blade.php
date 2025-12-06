<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Privacy Policy - RideHub</title>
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
</style>
<body>
    <nav class="bg-black text-white px-6">
    <div class="max-w-7xl mx-auto flex justify-between items-center h-20"> 
        <div class="flex items-center space-x-3">
            <div class="h-full flex items-center">
                  <a href="{{ url('/') }}"> 
                    <img src="{{ asset('logo.png') }}" alt="RideHub Logo" class="logo-img h-[80px] w-auto object-contain" />
                 </a>
            </div>
        </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="/login" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-2 transition duration-300">Login</a>
                <a href="/register" class="hover:bg-neutral-700 hover:rounded-md hover:py-1 px-2 transition duration-300">Register</a>
            </div>
            <!-- Mobile menu button -->
            <div class="md:hidden">
                <i class="fas fa-bars text-xl"></i>
            </div>
        </div>
    </nav>

    <!-- Privacy Policy Section -->
    <section class="text-white max-w-5xl mx-auto px-6 py-10 bg-black/80 backdrop-blur-md mt-28 shadow rounded-lg">
        <h2 class="text-3xl font-bold mb-4">Privacy Policy</h2>
        <p class="text-sm text-gray-500 mb-6">Effective Date: [October 18, 2025]</p>

        <div class="space-y-6 text-justify leading-relaxed">
            <div>
                <h3 class="text-xl font-semibold mb-2">1. Introduction</h3>
                <p>Welcome to RideHub Car Rental ("RideHub", "we", "our", or "us"). Your privacy is important to us. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you use our services, visit our website, or interact with us in any way.</p>
                <p>By using our services, you agree to the collection and use of information in accordance with this Privacy Policy.</p>
            </div>

            <div>
                <h3 class="text-xl font-semibold mb-2">2. Information We Collect</h3>
                <p>We may collect the following types of information:</p>
                <ul class="list-disc pl-6">
                    <li><strong>Personal Information:</strong> Name, Email address, Phone number, Date of birth, Payment information, Billing address</li>
                    <li><strong>Rental Information:</strong> Rental history, Vehicle preferences, Pickup and drop-off locations, Accident or incident reports</li>
                </ul>
            </div>

            <div>
                <h3 class="text-xl font-semibold mb-2">3. How We Use Your Information</h3>
                <ul class="list-disc pl-6">
                    <li>To process reservations and manage your rentals</li>
                    <li>To verify your identity and eligibility to rent</li>
                    <li>To communicate with you</li>
                    <li>To process payments and issue invoices</li>
                    <li>To respond to customer service inquiries</li>
                    <li>To improve our website and services</li>
                    <li>For legal, regulatory, or insurance purposes</li>
                </ul>
            </div>

            <div>
                <h3 class="text-xl font-semibold mb-2">4. Sharing Your Information</h3>
                <p>We may share your information with:</p>
                <ul class="list-disc pl-6">
                    <li>Payment processors</li>
                    <li>Insurance providers</li>
                    <li>Law enforcement or legal authorities</li>
                    <li>Third-party service providers</li>
                    <li>Partners or affiliates</li>
                </ul>
                <p>We do not sell your personal information to third parties.</p>
            </div>

            <div>
                <h3 class="text-xl font-semibold mb-2">5. Data Security</h3>
                <p>We implement appropriate security measures to protect your data. However, no method of transmission over the Internet or electronic storage is 100% secure. While we strive to use commercially acceptable means to protect your information, we cannot guarantee absolute security.</p>
            </div>

            <div>
                <h3 class="text-xl font-semibold mb-2">6. Your Privacy Rights</h3>
                <p>Depending on your location, you may have the right to:</p>
                <ul class="list-disc pl-6">
                    <li>Access the personal data we hold about you</li>
                    <li>Request correction of inaccurate data</li>
                    <li>Request deletion of your data</li>
                    <li>Object to or restrict certain processing</li>
                    <li>Withdraw consent at any time (where applicable)</li>
                </ul>
                <p>To exercise your rights, please contact us at: [insert contact email]</p>
            </div>

            <div>
                <h3 class="text-xl font-semibold mb-2">7. Cookies and Tracking Technologies</h3>
                <p>Our website uses cookies and similar technologies to enhance your experience, analyze usage, and improve our services. You can adjust your browser settings to disable cookies, though some features may not function properly.</p>
            </div>

            <div>
                <h3 class="text-xl font-semibold mb-2">8. Children’s Privacy</h3>
                <p>Our services are not directed to individuals under the age of 18. We do not knowingly collect personal data from minors. If we become aware of such collection, we will delete the information promptly.</p>
            </div>

            <div>
                <h3 class="text-xl font-semibold mb-2">9. International Users</h3>
                <p>If you are accessing our services from outside [Insert Country], be aware that your data may be transferred to, stored, and processed in [Insert Country] where our servers are located and our central database is operated.</p>
            </div>

            <div>
                <h3 class="text-xl font-semibold mb-2">10. Changes to This Policy</h3>
                <p>We may update this Privacy Policy from time to time. We will notify you of any significant changes by posting the new policy on our website and updating the “Last Updated” date.</p>
            </div>

            <div>
                <h3 class="text-xl font-semibold mb-2">11. Contact Us</h3>
                <p>If you have any questions or concerns about this Privacy Policy, or if you wish to exercise your rights, please contact us:</p> 
                <p>
                    RideHub Car Rental<br>
                    <br>
                    Email: [Ridehub@gmail.com]<br>
                </p>
            </div>
        </div>
    </section>
</body>
</html>
