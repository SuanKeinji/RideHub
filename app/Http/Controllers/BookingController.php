<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Van;
use App\Models\Auto;
use App\Models\Suv;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;


class BookingController extends Controller
{

/**
 * Show the cancel booking form.
 */
public function cancelForm($id)
{
    $booking = Booking::findOrFail($id);

    // Ensure the booking belongs to the authenticated user
    if ($booking->customer_id !== Auth::id()) {
        abort(403, 'Unauthorized');
    }

    // Only allow cancellation request if status is not completed, cancelled, or already requested
    if (in_array($booking->status, ['completed', 'cancelled', 'cancellation_requested'])) {
        return redirect()->route('reservation-lists')->with('error', 'This booking cannot be cancelled.');
    }

    $vehicle = $this->findVehicleByVehicleId($booking->vehicle_id);

    return view('cancel-booking', [
        'booking' => $booking,
        'vehicle' => $vehicle,
    ]);
}

    /**
     * Helper method to find a vehicle by vehicle_id across all tables
     */
    private function findVehicleByVehicleId($vehicle_id)
    {
        // Cast to string since vehicle_id in vehicles tables is string
        $vehicle_id_str = (string) $vehicle_id;
        // Check each table individually and return the first match
        $vehicle = Auto::where('vehicle_id', $vehicle_id_str)->first() ??
                  Van::where('vehicle_id', $vehicle_id_str)->first() ??
                  Suv::where('vehicle_id', $vehicle_id_str)->first();

        if ($vehicle) {
            Log::info("Vehicle found by helper: ID={$vehicle->id}, Vehicle ID={$vehicle->vehicle_id}, Make={$vehicle->make}, Class={$vehicle->class}, Table=" . get_class($vehicle));
        } else {
            Log::error("Vehicle not found by helper for Vehicle ID: {$vehicle_id}");
        }

        return $vehicle;
    }
// Removed misplaced Booking model definition. The Booking model should be defined in app/Models/Booking.php.


    /**
     * Show the booking form for a specific vehicle.
     */
    public function showBookingForm($vehicle_id)
    {
        // Debug: Log the vehicle ID being requested
        Log::info("Booking form requested for vehicle ID: {$vehicle_id}");

        // Find the vehicle using the helper method
        $vehicle = $this->findVehicleByVehicleId($vehicle_id);

        if (!$vehicle) {
            return redirect()->route('browse-available-cars')->with('error', 'Vehicle not found');
        }

        return view('view-reservations', compact('vehicle'));
    }

    /**
     * Submit a booking request and redirect to final booking page.
     */
    public function submitBooking(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->back()->with('error', 'You must be logged in to book a vehicle.')->withInput();
        }

        try {
            // Debug: Log all request data
            Log::info('Submit booking request received', [
                'all_data' => $request->all(),
                'user_id' => Auth::id(),
                'has_user' => Auth::check()
            ]);

            // Convert additional_driver to boolean
            $additionalDriver = $request->boolean('additional_driver');

            $validator = Validator::make($request->all(), [
                'vehicle_id' => 'required|string',
                'pickup_date' => 'required|date|after_or_equal:today',
                'pickup_time' => 'required',
                'dropoff_date' => 'required|date|after:pickup_date',
                'dropoff_time' => 'required',
            ]);

            if ($validator->fails()) {
                Log::error('Validation failed', ['errors' => $validator->errors()->all()]);
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // Find the vehicle using the helper method with the original vehicle_id string
            $vehicle = $this->findVehicleByVehicleId($request->vehicle_id);

            if (!$vehicle) {
                Log::error('Vehicle not found in submitBooking', [
                    'vehicle_id' => $request->vehicle_id,
                    'request_data' => $request->all()
                ]);
                return redirect()->route('browse-available-cars')->with('error', 'Vehicle not found');
            }

            // Calculate total amount using Booking model method
            $totalAmount = Booking::calculateTotalAmount(
                $vehicle,
                $request->pickup_date,
                $request->pickup_time,
                $request->dropoff_date,
                $request->dropoff_time,
                $request->additional_driver
            );

            // Prepare booking data
            $bookingData = [
                'customer_id' => Auth::id(),
                'vehicle_id' => $request->vehicle_id,
                'vehicle_type' => get_class($vehicle),
                'pickup_date' => $request->pickup_date,
                'pickup_time' => $request->pickup_time,
                'dropoff_date' => $request->dropoff_date,
                'dropoff_time' => $request->dropoff_time,
                'status' => 'pending',
                'total_amount' => $totalAmount,
                'additional_driver' => $request->additional_driver,
                'notes' => null
            ];

            // Store booking data in session instead of saving to database
            session(['booking_data' => $bookingData, 'vehicle' => $vehicle]);

            Log::info('Booking data stored in session', [
                'vehicle_id' => $request->vehicle_id,
                'customer_id' => Auth::id()
            ]);

            // Redirect to final booking page
            return redirect()->route('final-booking');
        } catch (\Exception $e) {
            Log::error('Exception in submitBooking', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()->with('error', 'An error occurred while processing your booking. Please try again.')->withInput();
        }
    }

    /**
     * Handle the final booking form submission and show the final booking page.
     */
    public function finalBooking(Request $request)
    {
        if (!Auth::check()) {
            Log::error('User not authenticated for final booking');
            return redirect()->back()->with('error', 'You must be logged in to book a vehicle.')->withInput();
        }

        try {
            // Debug: Log all request data
            Log::info('Final booking request received', [
                'all_data' => $request->all(),
                'user_id' => Auth::id(),
                'has_user' => Auth::check(),
                'session_data' => session()->all()
            ]);

            // Check if this is a multi-vehicle booking
            $multiVehicles = $request->input('multi_vehicles');
            if ($multiVehicles) {
                // Handle multiple vehicles booking
                $multiBookingData = json_decode($multiVehicles, true);
                if (!$multiBookingData || !is_array($multiBookingData)) {
                    return redirect()->back()->with('error', 'Invalid booking data.')->withInput();
                }

                $vehicles = [];
                $bookingDataArray = [];
                $totalAmount = 0;
                $totalDurationDays = 0;
                $totalDurationHours = 0;

                foreach ($multiBookingData as $bookingItem) {
                    // Find the vehicle using the helper method
                    $vehicle = $this->findVehicleByVehicleId($bookingItem['vehicle_id']);

                    if (!$vehicle) {
                        Log::error('Vehicle not found in multi-booking', [
                            'vehicle_id' => $bookingItem['vehicle_id'],
                            'booking_item' => $bookingItem
                        ]);
                        return redirect()->route('browse-available-cars')->with('error', 'One or more vehicles not found');
                    }

                    // Calculate total amount for this vehicle
                    $vehicleTotal = Booking::calculateTotalAmount(
                        $vehicle,
                        $bookingItem['pickup_date'],
                        $bookingItem['pickup_time'],
                        $bookingItem['dropoff_date'],
                        $bookingItem['dropoff_time'],
                        $bookingItem['additional_driver']
                    );

                    // Calculate duration for this booking
                    $pickupDateTime = Carbon::createFromFormat('Y-m-d H:i', $bookingItem['pickup_date'] . ' ' . $bookingItem['pickup_time']);
                    $dropoffDateTime = Carbon::createFromFormat('Y-m-d H:i', $bookingItem['dropoff_date'] . ' ' . $bookingItem['dropoff_time']);
                    $durationHours = $pickupDateTime->diffInHours($dropoffDateTime);
                    $durationDays = ceil($durationHours / 24);

                    // Prepare booking data for this vehicle
                    $bookingData = [
                        'customer_id' => Auth::id(),
                        'vehicle_id' => $bookingItem['vehicle_id'],
                        'vehicle_type' => get_class($vehicle),
                        'pickup_date' => $bookingItem['pickup_date'],
                        'pickup_time' => $bookingItem['pickup_time'],
                        'dropoff_date' => $bookingItem['dropoff_date'],
                        'dropoff_time' => $bookingItem['dropoff_time'],
                        'status' => 'pending',
                        'total_amount' => $vehicleTotal,
                        'additional_driver' => $bookingItem['additional_driver'],
                        'notes' => null,
                        'duration_days' => $durationDays,
                        'duration_hours' => $durationHours
                    ];

                    $vehicles[] = $vehicle;
                    $bookingDataArray[] = $bookingData;
                    $totalAmount += $vehicleTotal;
                    $totalDurationDays += $durationDays;
                    $totalDurationHours += $durationHours;
                }

                // Store multi-booking data in session
                session([
                    'multi_booking_data' => $bookingDataArray,
                    'multi_vehicles' => $vehicles,
                    'total_amount' => $totalAmount,
                    'total_duration_days' => $totalDurationDays,
                    'total_duration_hours' => $totalDurationHours
                ]);

                Log::info('Multi-booking data stored in session', [
                    'vehicle_count' => count($vehicles),
                    'total_amount' => $totalAmount,
                    'customer_id' => Auth::id()
                ]);

            } else {
                // Handle single vehicle booking (existing logic)
                // Convert additional_driver to boolean
                $additionalDriver = $request->boolean('additional_driver');

                $validator = Validator::make($request->all(), [
                    'vehicle_id' => 'required|string',
                    'pickup_date' => 'required|date|after_or_equal:today',
                    'pickup_time' => 'required',
                    'dropoff_date' => 'required|date|after:pickup_date',
                    'dropoff_time' => 'required',
                ]);

                if ($validator->fails()) {
                    Log::error('Validation failed', ['errors' => $validator->errors()->all()]);
                    return redirect()->back()->withErrors($validator)->withInput();
                }

                // Find the vehicle using the helper method with the original vehicle_id string
                $vehicle = $this->findVehicleByVehicleId($request->vehicle_id);

                if (!$vehicle) {
                    Log::error('Vehicle not found in finalBooking', [
                        'vehicle_id' => $request->vehicle_id,
                        'request_data' => $request->all()
                    ]);
                    return redirect()->route('browse-available-cars')->with('error', 'Vehicle not found');
                }

                // Calculate total amount using Booking model method
                $totalAmount = Booking::calculateTotalAmount(
                    $vehicle,
                    $request->pickup_date,
                    $request->pickup_time,
                    $request->dropoff_date,
                    $request->dropoff_time,
                    $request->additional_driver
                );

                // Prepare booking data
                $bookingData = [
                    'customer_id' => Auth::id(),
                    'vehicle_id' => $request->vehicle_id,
                    'vehicle_type' => get_class($vehicle),
                    'pickup_date' => $request->pickup_date,
                    'pickup_time' => $request->pickup_time,
                    'dropoff_date' => $request->dropoff_date,
                    'dropoff_time' => $request->dropoff_time,
                    'status' => 'pending',
                    'total_amount' => $totalAmount,
                    'additional_driver' => $request->additional_driver,
                    'notes' => null
                ];

                // Store booking data in session instead of saving to database
                session(['booking_data' => $bookingData, 'vehicle' => $vehicle]);

                Log::info('Booking data stored in session for final booking', [
                    'vehicle_id' => $request->vehicle_id,
                    'customer_id' => Auth::id()
                ]);

                // Calculate duration for display
                $pickupDateTime = Carbon::createFromFormat('Y-m-d H:i', $bookingData['pickup_date'] . ' ' . $bookingData['pickup_time']);
                $dropoffDateTime = Carbon::createFromFormat('Y-m-d H:i', $bookingData['dropoff_date'] . ' ' . $bookingData['dropoff_time']);
                $durationHours = $pickupDateTime->diffInHours($dropoffDateTime);
                $durationDays = ceil($durationHours / 24);

                // Store duration in session for the view
                session(['duration_days' => $durationDays, 'duration_hours' => $durationHours]);
            }

            // Redirect to final booking page instead of returning view directly
            return redirect()->route('final-booking');
        } catch (\Exception $e) {
            Log::error('Exception in finalBooking', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()->with('error', 'An error occurred while processing your booking. Please try again.')->withInput();
        }
    }

    /**
     * Show the final booking page with complete summary and calculations.
     */
    public function showFinalBooking()
    {
        // Get booking data from session
        $bookingData = session('booking_data');
        $vehicle = session('vehicle');

        if (!$bookingData || !$vehicle) {
            return redirect()->route('browse-available-cars')->with('error', 'No booking data found. Please try again.');
        }

        // Calculate duration for display
        $pickupDateTime = Carbon::createFromFormat('Y-m-d H:i', $bookingData['pickup_date'] . ' ' . $bookingData['pickup_time']);
        $dropoffDateTime = Carbon::createFromFormat('Y-m-d H:i', $bookingData['dropoff_date'] . ' ' . $bookingData['dropoff_time']);
        $durationHours = $pickupDateTime->diffInHours($dropoffDateTime);
        $durationDays = ceil($durationHours / 24);

        return view('final-booking', compact('bookingData', 'vehicle', 'durationDays', 'durationHours'));
    }
public function paymentSuccess(Request $request)
{
    try {
        Log::info('Payment success callback received', [
            'checkout_session_id' => $request->query('checkout_session_id'),
            'all_params' => $request->all(),
            'user_id' => Auth::id(),
            'session_keys' => array_keys(session()->all())
        ]);

        $checkoutSessionId = $request->query('checkout_session_id');

        if ($checkoutSessionId) {
            // Verify payment with PayMongo
            $response = Http::withBasicAuth(config('services.paymongo.secret_key'), '')
                ->get("https://api.paymongo.com/v1/checkout_sessions/{$checkoutSessionId}");

            if (!$response->successful()) {
                Log::error('PayMongo API verification failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return redirect()->route('browse-available-cars')->with('error', 'Failed to verify payment.');
            }

            $data = $response->json('data');
            $status = $data['attributes']['status'] ?? null;

            Log::info('PayMongo payment status', ['status' => $status]);

            if ($status !== 'paid') {
                Log::warning('Payment not completed', ['status' => $status]);
                return redirect()->route('browse-available-cars')->with('error', 'Payment not completed.');
            }
        } else {
            // For testing: if no checkout_session_id, assume payment successful if session data exists
            Log::warning('No checkout session ID provided - assuming test payment successful');
        }

        $bookingData = session('booking_data');
        $vehicle = session('vehicle');

        if (!$bookingData || !$vehicle) {
            Log::error('Session data missing', [
                'has_booking_data' => !empty($bookingData),
                'has_vehicle' => !empty($vehicle),
                'session_keys' => array_keys(session()->all())
            ]);
            return redirect()->route('browse-available-cars')->with('error', 'Booking data not found. Please try booking again.');
        }

        $dailyRate = $vehicle->price ?? 0;
        $durationDays = session('duration_days') ?? 1;
        $subtotal = $dailyRate * $durationDays;
        $systemFee = $subtotal * 0.15;
        $additionalDriverFee = $bookingData['additional_driver'] ? 1500 : 0;
        $totalAmount = $subtotal + $systemFee + $additionalDriverFee;

        Log::info('Creating booking in database', [
            'customer_id' => Auth::id(),
            'vehicle_id' => $vehicle->vehicle_id,
            'vehicle_type' => get_class($vehicle),
            'total_amount' => $totalAmount,
            'booking_data' => $bookingData
        ]);

        $booking = Booking::create([
            'customer_id' => Auth::id(),
            'vehicle_id' => $vehicle->vehicle_id,
            'vehicle_type' => get_class($vehicle),
            'pickup_date' => $bookingData['pickup_date'],
            'pickup_time' => $bookingData['pickup_time'],
            'dropoff_date' => $bookingData['dropoff_date'],
            'dropoff_time' => $bookingData['dropoff_time'],
            'status' => 'active',
            'total_amount' => $totalAmount,
            'additional_driver' => $bookingData['additional_driver'] ? true : false,
            'notes' => $bookingData['notes'] ?? '',
        ]);

        Log::info('Booking created successfully', [
            'booking_id' => $booking->id,
            'customer_id' => $booking->customer_id,
            'vehicle_id' => $booking->vehicle_id
        ]);

        // Clear session data
        session()->forget(['booking_data', 'vehicle', 'duration_days']);

        return view('payment-success');

    } catch (\Exception $e) {
        Log::error('Exception in paymentSuccess', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request_data' => $request->all(),
            'user_id' => Auth::id()
        ]);

        return redirect()->route('browse-available-cars')->with('error', 'An error occurred while processing your booking. Please contact support.');
    }
}




    /**
     * Confirm and finalize the booking.
     */
 public function confirmBooking(Request $request)
{
    $bookingData = session('booking_data');
    $vehicle = session('vehicle');

    if (!$bookingData || !$vehicle) {
        return redirect()->route('browse-available-cars')->with('error', 'No booking data found. Please try again.');
    }

    $dailyRate = $vehicle->price ?? 0;
    $durationDays = session('duration_days') ?? 1;

    $subtotal = $dailyRate * $durationDays;
    $systemFee = $subtotal * 0.15;
    $additionalDriverFee = $bookingData['additional_driver'] ? 1500 : 0;

    $totalAmount = $subtotal + $systemFee + $additionalDriverFee;
    $totalAmountInCents = (int) ($totalAmount * 100);

    if ($totalAmountInCents <= 0) {
        return back()->with('error', 'Invalid payment amount.');
    }

    $response = Http::withBasicAuth(config('services.paymongo.secret_key'), '')
        ->post('https://api.paymongo.com/v1/checkout_sessions', [
            'data' => [
                'attributes' => [
                    'billing' => [
                        'name' => Auth::user()->name ?? 'Guest User',
                        'email' => Auth::user()->email ?? 'guest@example.com',
                        'phone' => Auth::user()->phone ?? '+639000000000',
                    ],
                    'line_items' => [
                        [
                            'currency' => 'PHP',
                            'amount' => $totalAmountInCents,
                            'description' => 'RideHub Car Booking Payment',
                            'name' => 'Car Rental Payment',
                            'quantity' => 1
                        ]
                    ],
                    'payment_method_types' => ['card', 'gcash', 'paymaya'],
                    'send_email_receipt' => true,
                    'show_description' => false,
                    'show_line_items' => true,
                    'cancel_url' => config('app.url') . '/browse-available-cars',
                    'success_url' => rtrim(config('app.url'), '/') . '/payment-success',
                ]
            ]
        ]);

    if (!$response->successful()) {
        dd([
            'message' => 'PayMongo API failed',
            'status' => $response->status(),
            'body' => $response->body()
        ]);
    }

    $checkoutUrl = $response->json('data.attributes.checkout_url');
    return redirect($checkoutUrl);
}
}