<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Terms and Conditions - RideHub</title>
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

    <div class="text-white max-w-5xl mx-auto px-6 py-10 bg-black/80 backdrop-blur-md mt-28 shadow rounded-lg">
        <h1 class="text-3xl font-bold text-center mb-8">TERMS AND CONDITIONS</h1>
        <p class="text-lg font-semibold mb-4">RideHub Car Rental Services</p>
        <p class="text-sm text-gray-600 mb-8">Effective Date: September 30, 2025</p>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">1. DEFINITIONS</h2>
        <p class="mb-4"><strong>1.1</strong> In these Terms and Conditions:</p>
        <ul class="list-disc list-inside mb-6">
            <li>"Company," "We," "Us," or "Our" refers to RideHub Car Rental Services</li>
            <li>"Customer," "You," or "Your" refers to the individual or entity renting the vehicle</li>
            <li>"Vehicle" refers to the automobile rented under this agreement</li>
            <li>"Rental Period" refers to the duration specified in the rental agreement</li>
            <li>"Agreement" refers to these Terms and Conditions together with the rental contract</li>
        </ul>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">2. RENTAL REQUIREMENTS</h2>
        <h3 class="text-xl font-semibold mb-2">2.1 Driver Eligibility</h3>
        <ul class="list-disc list-inside mb-4">
            <li>Minimum age: 21 years (25 years for luxury and premium vehicles)</li>
            <li>Valid driver's license held for at least 2 years</li>
            <li>Valid government-issued identification</li>
            <li>Major credit card in the driver's name</li>
        </ul>
        <h3 class="text-xl font-semibold mb-2">2.2 Additional Drivers</h3>
        <ul class="list-disc list-inside mb-6">
            <li>Must meet the same eligibility requirements</li>
            <li>Must be present at time of rental to provide documentation</li>
            <li>Additional fees apply per extra driver</li>
        </ul>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">3. PAYMENT TERMS</h2>
        <h3 class="text-xl font-semibold mb-2">3.1 Rental Charges</h3>
        <ul class="list-disc list-inside mb-4">
            <li>Daily/weekly rental rate as specified in the rental agreement</li>
            <li>Additional mileage charges beyond the included allowance</li>
            <li>Fuel charges if vehicle is not returned with the same fuel level</li>
            <li>Applicable taxes and fees</li>
        </ul>
        <h3 class="text-xl font-semibold mb-2">3.2 Security Deposit</h3>
        <ul class="list-disc list-inside mb-4">
            <li>A refundable security deposit is required at the time of rental</li>
            <li>Deposit will be held on the customer's credit card</li>
            <li>Refund processed within 7-14 business days after vehicle return, subject to inspection</li>
        </ul>
        <h3 class="text-xl font-semibold mb-2">3.3 Payment Methods</h3>
        <ul class="list-disc list-inside mb-6">
            <li>Major credit cards accepted (Visa, Mastercard, American Express)</li>
            <li>Debit cards may be accepted with additional deposit requirements</li>
            <li>Cash payments require prior approval and enhanced security measures</li>
        </ul>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">4. VEHICLE USE AND RESTRICTIONS</h2>
        <h3 class="text-xl font-semibold mb-2">4.1 Permitted Use</h3>
        <p class="mb-4">The vehicle may only be used for lawful purposes and in accordance with this agreement.</p>
        <h3 class="text-xl font-semibold mb-2">4.2 Prohibited Uses</h3>
        <p class="mb-2">The customer shall not:</p>
        <ul class="list-disc list-inside mb-6">
            <li>Use the vehicle for commercial transport or ride-sharing services</li>
            <li>Drive the vehicle while under the influence of alcohol or drugs</li>
            <li>Operate the vehicle in a reckless, negligent, or illegal manner</li>
            <li>Allow unauthorized persons to drive the vehicle</li>
            <li>Use the vehicle for racing, competitions, or towing</li>
            <li>Transport illegal substances or contraband</li>
            <li>Drive the vehicle outside the permitted geographic area without prior authorization</li>
            <li>Exceed the vehicle's passenger or cargo capacity</li>
        </ul>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">5. INSURANCE AND LIABILITY</h2>
        <h3 class="text-xl font-semibold mb-2">5.1 Insurance Coverage</h3>
        <ul class="list-disc list-inside mb-4">
            <li>Basic insurance coverage is included in the rental rate</li>
            <li>Collision Damage Waiver (CDW) available at additional cost</li>
            <li>Personal Accident Insurance (PAI) available at additional cost</li>
            <li>Supplemental Liability Insurance (SLI) available at additional cost</li>
        </ul>
        <h3 class="text-xl font-semibold mb-2">5.2 Customer Liability</h3>
        <p class="mb-2">The customer is responsible for:</p>
        <ul class="list-disc list-inside mb-4">
            <li>Any damage to the vehicle during the rental period</li>
            <li>All traffic violations, parking tickets, and toll charges</li>
            <li>Loss or damage to vehicle keys, accessories, or equipment</li>
            <li>Full vehicle replacement cost in case of theft if CDW was declined</li>
        </ul>
        <h3 class="text-xl font-semibold mb-2">5.3 Liability Limitations</h3>
        <p class="mb-2">The Company shall not be liable for:</p>
        <ul class="list-disc list-inside mb-6">
            <li>Personal property left in the vehicle</li>
            <li>Indirect or consequential damages</li>
            <li>Delays or losses due to vehicle breakdown or unavailability</li>
        </ul>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">6. VEHICLE CONDITION AND MAINTENANCE</h2>
        <h3 class="text-xl font-semibold mb-2">6.1 Pre-Rental Inspection</h3>
        <ul class="list-disc list-inside mb-4">
            <li>Customer must inspect the vehicle before departure</li>
            <li>Any existing damage must be noted on the rental agreement</li>
            <li>Failure to report damage may result in customer liability</li>
        </ul>
        <h3 class="text-xl font-semibold mb-2">6.2 Maintenance Requirements</h3>
        <ul class="list-disc list-inside mb-4">
            <li>Customer must check and maintain proper fluid levels</li>
            <li>Report any warning lights or mechanical issues immediately</li>
            <li>Follow manufacturer's recommendations for fuel type</li>
        </ul>
        <h3 class="text-xl font-semibold mb-2">6.3 Breakdowns and Accidents</h3>
        <ul class="list-disc list-inside mb-6">
            <li>Contact RideHub immediately in case of breakdown or accident</li>
            <li>Do not attempt unauthorized repairs</li>
            <li>Complete an accident report and obtain police report when required</li>
            <li>Roadside assistance available 24/7</li>
        </ul>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">7. RENTAL PERIOD AND EXTENSIONS</h2>
        <h3 class="text-xl font-semibold mb-2">7.1 Rental Duration</h3>
        <ul class="list-disc list-inside mb-4">
            <li>Rental period begins at the time specified on the rental agreement</li>
            <li>Late returns subject to additional hourly or daily charges</li>
            <li>Grace period of 30 minutes provided</li>
        </ul>
        <h3 class="text-xl font-semibold mb-2">7.2 Extensions</h3>
        <ul class="list-disc list-inside mb-6">
            <li>Extensions must be requested and approved before the scheduled return time</li>
            <li>Subject to vehicle availability and additional charges</li>
            <li>Unauthorized extensions may result in late fees and loss of insurance coverage</li>
        </ul>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">8. VEHICLE RETURN</h2>
        <h3 class="text-xl font-semibold mb-2">8.1 Return Requirements</h3>
        <ul class="list-disc list-inside mb-4">
            <li>Return vehicle to the designated location at the agreed time</li>
            <li>Vehicle must be returned in the same condition as received</li>
            <li>Fuel tank must be at the same level as at pickup (or refueling charges apply)</li>
            <li>All personal belongings must be removed</li>
        </ul>
        <h3 class="text-xl font-semibold mb-2">8.2 After-Hours Return</h3>
        <ul class="list-disc list-inside mb-6">
            <li>Available at select locations with prior arrangement</li>
            <li>Customer remains responsible for vehicle until inspected by staff</li>
            <li>Drop-box procedures must be followed precisely</li>
        </ul>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">9. CANCELLATION AND REFUND POLICY</h2>
        <h3 class="text-xl font-semibold mb-2">9.1 Customer Cancellations</h3>
        <ul class="list-disc list-inside mb-4">
            <li>More than 48 hours before pickup: Full refund</li>
            <li>24-48 hours before pickup: 50% refund</li>
            <li>Less than 24 hours before pickup: No refund</li>
            <li>No-shows: No refund</li>
        </ul>
        <h3 class="text-xl font-semibold mb-2">9.2 Company Cancellations</h3>
        <ul class="list-disc list-inside mb-6">
            <li>Full refund if we cannot provide a vehicle</li>
            <li>We reserve the right to substitute a vehicle of similar or higher category</li>
        </ul>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">10. FINES AND VIOLATIONS</h2>
        <h3 class="text-xl font-semibold mb-2">10.1 Traffic Violations</h3>
        <ul class="list-disc list-inside mb-4">
            <li>Customer is responsible for all traffic citations and violations</li>
            <li>Administrative fee applies for processing violations on behalf of customer</li>
            <li>Unpaid fines may be charged to the credit card on file</li>
        </ul>
        <h3 class="text-xl font-semibold mb-2">10.2 Toll Charges</h3>
        <ul class="list-disc list-inside mb-6">
            <li>Electronic toll collection service available at daily fee</li>
            <li>Unpaid tolls plus administrative fees charged to customer</li>
        </ul>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">11. DATA PROTECTION AND PRIVACY</h2>
        <p class="mb-4"><strong>11.1</strong> We collect and process personal information in accordance with applicable data protection laws.</p>
        <p class="mb-4"><strong>11.2</strong> Customer data may be used for rental processing, vehicle tracking, billing, and communications.</p>
        <p class="mb-6"><strong>11.3</strong> We do not sell personal information to third parties.</p>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">12. DISPUTE RESOLUTION</h2>
        <h3 class="text-xl font-semibold mb-2">12.1 Governing Law</h3>
        <p class="mb-4">This agreement is governed by the laws of the jurisdiction where the rental originates.</p>
        <h3 class="text-xl font-semibold mb-2">12.2 Dispute Resolution</h3>
        <ul class="list-disc list-inside mb-6">
            <li>Disputes shall first be addressed through good-faith negotiation</li>
            <li>Mediation or arbitration may be pursued before litigation</li>
            <li>Legal proceedings must be initiated within applicable statute of limitations</li>
        </ul>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">13. MODIFICATIONS TO TERMS</h2>
        <p class="mb-4"><strong>13.1</strong> RideHub reserves the right to modify these Terms and Conditions at any time.</p>
        <p class="mb-4"><strong>13.2</strong> Changes will be effective immediately upon posting to our website.</p>
        <p class="mb-6"><strong>13.3</strong> Continued use of our services constitutes acceptance of modified terms.</p>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">14. GENERAL PROVISIONS</h2>
        <h3 class="text-xl font-semibold mb-2">14.1 Severability</h3>
        <p class="mb-4">If any provision is found invalid or unenforceable, the remaining provisions remain in full effect.</p>
        <h3 class="text-xl font-semibold mb-2">14.2 Entire Agreement</h3>
        <p class="mb-4">This agreement constitutes the entire understanding between the parties and supersedes all prior agreements.</p>
        <h3 class="text-xl font-semibold mb-2">14.3 Waiver</h3>
        <p class="mb-4">Failure to enforce any provision does not constitute a waiver of that provision.</p>
        <h3 class="text-xl font-semibold mb-2">14.4 Assignment</h3>
        <p class="mb-6">Customer may not assign or transfer this agreement without written consent.</p>
        <hr class="mb-8">

        <h2 class="text-2xl font-bold mb-4">15. CONTACT INFORMATION</h2>
        <p class="mb-4"><strong>RideHub Car Rental Services</strong></p>
        <p class="mb-4">Customer Service: Available 24/7</p>
        <p class="mb-4">Email: admin@ridehub.com</p>
        <p class="mb-4">Phone: [69]</p>
        <hr class="mb-8">

        <p class="text-center italic mb-4">By signing the rental agreement or using our services, you acknowledge that you have read, understood, and agree to be bound by these Terms and Conditions.</p>
        <hr class="mb-8">
        <p class="text-sm text-gray-600 text-center">Last Updated: September 30, 2025 | Version 1.0</p>
    </div>
</body>
</html>
