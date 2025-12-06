<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\Van;
use App\Models\Auto;
use App\Models\Suv;

class CarController extends Controller
{
    /**
     * Helper method to find a vehicle by vehicle_id across all tables
     */
    private function findVehicleByVehicleId($vehicle_id)
    {
        // Check each table individually and return the first match
        $vehicle = Auto::where('vehicle_id', $vehicle_id)->first() ??
                  Van::where('vehicle_id', $vehicle_id)->first() ??
                  Suv::where('vehicle_id', $vehicle_id)->first();

        if ($vehicle) {
            Log::info("Vehicle found by helper: ID={$vehicle->id}, Vehicle ID={$vehicle->vehicle_id}, Make={$vehicle->make}, Class={$vehicle->class}, Table=" . get_class($vehicle));
        } else {
            Log::error("Vehicle not found by helper for Vehicle ID: {$vehicle_id}");
        }

        return $vehicle;
    }

    /**
     * Show the car owner dashboard.
     */
    public function dashboard()
    {
        return view('car-owner-dashboard');
    }

    /**
     * Display a listing of the vehicles.
     */
    public function index()
    {
        // Show all vehicles for browsing (customers can see all available cars)
        $autos = Auto::all();
        $vans = Van::all();
        $suvs = Suv::all();

        $vehicles = $autos->concat($vans)->concat($suvs);

        return view('browse-available-cars', compact('vehicles'));
    }

    /**
     * Store a newly created vehicle in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Get user's contact number from profile (permanent from registration)
        $contactNumber = $user->contact_number ?? ($user->carOwner->contact_number ?? null);

        if (!$contactNumber) {
            return redirect()->back()->withErrors(['contact_number' => 'Please set your contact number in your profile first.'])->withInput();
        }

        $validator = Validator::make($request->all(), [
            'owner' => 'required|string|max:255',
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'class' => 'required|string|in:VAN,SUV,AUTO',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'color' => 'required|string|max:255',
            'seats' => 'required|integer|min:1',
            'fuel_used' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'transmission' => 'required|string|in:AT,MT',
            'price' => ['required', 'regex:/^\d{1,3}(,\d{3})*(\.\d+)?$/'],
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cars', 'public');
            // Copy to public/storage for Windows compatibility
            \Illuminate\Support\Facades\File::copy(storage_path('app/public/' . $imagePath), public_path('storage/' . $imagePath));
        }

        // Prepare data for saving
        $data = $request->only([
            'owner', 'make', 'model', 'class', 'year', 'color', 'seats',
            'fuel_used', 'address', 'transmission', 'price'
        ]);

        // Use permanent contact number from user profile
        $data['contact_number'] = $contactNumber;

        // Ensure class is uppercase for consistency
        $vehicleClass = strtoupper($request->input('class'));

        // Generate a unique vehicle_id
        $data['vehicle_id'] = $vehicleClass . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

        // Remove commas from price and convert to float
        $data['price'] = floatval(str_replace(',', '', $data['price']));
        $data['image_path'] = $imagePath;
        $data['user_id'] = Auth::id();

        // Save to the appropriate table based on class from the form input
        $vehicle = null;
        switch ($vehicleClass) {
            case 'VAN':
                $vehicle = Van::create($data);
                if (!$vehicle) {
                    return redirect()->back()->withErrors(['save_error' => 'Failed to save VAN vehicle'])->withInput();
                }
                break;
            case 'AUTO':
                $vehicle = Auto::create($data);
                if (!$vehicle) {
                    return redirect()->back()->withErrors(['save_error' => 'Failed to save AUTO vehicle'])->withInput();
                }
                break;
            case 'SUV':
                $vehicle = Suv::create($data);
                if (!$vehicle) {
                    return redirect()->back()->withErrors(['save_error' => 'Failed to save SUV vehicle'])->withInput();
                }
                break;
            default:
                return redirect()->back()->withErrors(['class' => 'Invalid vehicle class'])->withInput();
        }

        // Initiate $200 registration payment
        $registrationFee = 20000; // $200 in centavos (PHP currency)

        $response = Http::withBasicAuth(config('services.paymongo.secret_key'), '')
            ->post('https://api.paymongo.com/v1/checkout_sessions', [
                'data' => [
                    'attributes' => [
                        'billing' => [
                            'name' => auth()->user()->name ?? 'Car Owner',
                            'email' => auth()->user()->email,
                            'phone' => auth()->user()->carOwner->contact_number ?? auth()->user()->contact_number ?? '+639000000000',
                        ],
                        'description' => 'Vehicle Registration Fee for RideHub',
                        'line_items' => [
                            [
                                'currency' => 'PHP',
                                'amount' => $registrationFee,
                                'description' => 'Vehicle Registration Fee',
                                'name' => 'RideHub Vehicle Registration',
                                'quantity' => 1
                            ]
                        ],
                        'payment_method_types' => ['card', 'gcash', 'paymaya'],
                        'send_email_receipt' => true,
                        'show_description' => true,
                        'show_line_items' => true,
                        'cancel_url' => route('add.vehicle'),
                        'success_url' => route('vehicle-registration-success', ['vehicle_id' => $vehicle->id]),
                    ]
                ]
            ]);

        if ($response->successful()) {
            $checkoutUrl = $response->json('data.attributes.checkout_url');
            return redirect($checkoutUrl);
        }

        // If payment initiation fails, delete the vehicle and show error
        $vehicle->delete();
        return redirect()->back()->withErrors(['payment_error' => 'Failed to initiate payment. Please try again.'])->withInput();
    }

    /**
     * Show browse available cars with filtering by class.
     */
    public function browseAvailableCars(Request $request)
    {
        $filterClass = strtoupper($request->query('class', 'ALL'));

        // Show only available vehicles for customers to browse
        $autos = Auto::where('availability_status', '!=', 'not_available')->get();
        $vans = Van::where('availability_status', '!=', 'not_available')->get();
        $suvs = Suv::where('availability_status', '!=', 'not_available')->get();

        $allVehicles = $autos->concat($vans)->concat($suvs);

        // Debug: Log all vehicles being displayed
        Log::info("Browse Available Cars - Filter: {$filterClass}");
        foreach ($allVehicles as $index => $vehicle) {
            Log::info("Vehicle {$index}: ID={$vehicle->id}, Make={$vehicle->make}, Class={$vehicle->class}, Owner={$vehicle->owner}, Status={$vehicle->availability_status}");
        }

        if ($filterClass === 'ALL') {
            $vehicles = $allVehicles;
        } else {
            $vehicles = $allVehicles->filter(function ($vehicle) use ($filterClass) {
                return strtoupper($vehicle->class) === $filterClass;
            });
        }

        return view('browse-available-cars', compact('vehicles', 'filterClass'));
    }

    /**
     * Show the car owner vehicle listings.
     */
    public function viewCarListings()
    {
        $user = Auth::user();

        // Only show vehicles owned by the current logged-in car owner
        $autos = Auto::where('owner', $user->email)->get();
        $vans = Van::where('owner', $user->email)->get();
        $suvs = Suv::where('owner', $user->email)->get();

        $vehicles = $autos->concat($vans)->concat($suvs);

        return view('view-car-listings', compact('vehicles'));
    }

    /**
     * Update the availability status of a vehicle.
     */
    public function updateAvailability(Request $request, $vehicle_id)
    {
        $validator = Validator::make($request->all(), [
            'availability_status' => 'required|in:available,not_available,in_use',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Invalid availability status'], 400);
        }

        $user = Auth::user();

        // Find the vehicle across all tables using vehicle_id
        $vehicle = Auto::where('vehicle_id', $vehicle_id)->where('owner', $user->email)->first() ??
                  Van::where('vehicle_id', $vehicle_id)->where('owner', $user->email)->first() ??
                  Suv::where('vehicle_id', $vehicle_id)->where('owner', $user->email)->first();

        if (!$vehicle) {
            return response()->json(['error' => 'Vehicle not found or not owned by you'], 404);
        }

        $vehicle->update(['availability_status' => $request->availability_status]);

        return response()->json(['success' => true, 'availability_status' => $vehicle->availability_status]);
    }

    /**
     * Store vehicle data in session for payment review
     */
    public function storeVehicleSession(Request $request)
    {
        $request->validate([
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'class' => 'required|string|in:VAN,SUV,AUTO',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'color' => 'required|string|max:255',
            'seats' => 'required|integer|min:1',
            'fuel_used' => 'required|string|max:255',
            'address' => 'required|string|max:500',
            'transmission' => 'required|string|in:AT,MT',
            'price' => 'required|string',
            'owner' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cars', 'public');
            // Copy to public/storage for Windows compatibility
            \Illuminate\Support\Facades\File::copy(storage_path('app/public/' . $imagePath), public_path('storage/' . $imagePath));
        }

        // Get all request data
        $vehicleData = $request->all();

        // Remove commas from price and convert to float
        $vehicleData['price'] = floatval(str_replace(',', '', $vehicleData['price']));

        // Replace image with the stored path
        $vehicleData['image'] = $imagePath;

        // Store vehicle data in session
        session(['vehicle_data' => $vehicleData]);

        return redirect()->route('car-registration-payment');
    }

    /**
     * Confirm vehicle registration and initiate PayMongo payment
     */
    public function confirmVehicleRegistration(Request $request)
    {
        Log::info('confirmVehicleRegistration called', [
            'request_data' => $request->all(),
            'session_data' => session()->all(),
            'user_id' => Auth::id()
        ]);

        $user = Auth::user();

        // Get vehicle data from session
        $vehicleData = session('vehicle_data');

        if (!$vehicleData) {
            Log::error('No vehicle data in session');
            return redirect()->route('add.vehicle')->with('error', 'No vehicle data found. Please try again.');
        }

        // Get user's contact number from profile (permanent from registration)
        $contactNumber = $user->contact_number ?? ($user->carOwner->contact_number ?? null);

        if (!$contactNumber) {
            Log::error('No contact number found for user', ['user_id' => $user->id]);
            return redirect()->back()->withErrors(['contact_number' => 'Please set your contact number in your profile first.'])->withInput();
        }

        // Initiate $200 registration payment
        $registrationFee = 20000; // $200 in centavos (PHP currency)

        $paymongoData = [
            'data' => [
                'attributes' => [
                    'billing' => [
                        'name' => auth()->user()->name ?? 'Car Owner',
                        'email' => auth()->user()->email,
                        'phone' => auth()->user()->carOwner->contact_number ?? auth()->user()->contact_number ?? '+639000000000',
                    ],
                    'description' => 'Vehicle Registration Fee for RideHub',
                    'line_items' => [
                        [
                            'currency' => 'PHP',
                            'amount' => $registrationFee,
                            'description' => 'Vehicle Registration Fee',
                            'name' => 'RideHub Vehicle Registration',
                            'quantity' => 1
                        ]
                    ],
                    'payment_method_types' => ['card', 'gcash', 'paymaya'],
                    'send_email_receipt' => true,
                    'show_description' => true,
                    'show_line_items' => true,
                    'cancel_url' => route('add.vehicle'),
                    'success_url' => route('vehicle-registration-success'),
                ]
            ]
        ];

        Log::info('PayMongo request data', ['data' => $paymongoData]);

        $response = Http::withBasicAuth(config('services.paymongo.secret_key'), '')
            ->post('https://api.paymongo.com/v1/checkout_sessions', $paymongoData);

        Log::info('PayMongo response', [
            'status' => $response->status(),
            'successful' => $response->successful(),
            'body' => $response->body()
        ]);

        if ($response->successful()) {
            $checkoutUrl = $response->json('data.attributes.checkout_url');
            Log::info('Redirecting to PayMongo checkout', ['checkout_url' => $checkoutUrl]);
            return redirect($checkoutUrl);
        }

        // If payment initiation fails, show error
        Log::error('PayMongo payment initiation failed', ['response' => $response->body()]);
        return redirect()->back()->withErrors(['payment_error' => 'Failed to initiate payment. Please try again.'])->withInput();
    }

    /**
     * Show the list of rented cars for the car owner.
     */
    public function viewRentedCars()
    {
        $user = Auth::user();

        // Only show rented vehicles owned by the current logged-in car owner
        $rentedAutos = Auto::where('user_id', $user->id)->where('availability_status', 'rented')->get();
        $rentedVans = Van::where('user_id', $user->id)->where('availability_status', 'rented')->get();
        $rentedSuvs = Suv::where('user_id', $user->id)->where('availability_status', 'rented')->get();

        $vehicles = $rentedAutos->concat($rentedVans)->concat($rentedSuvs);

        return view('view-car-listings', compact('vehicles'));
    }

    /**
     * Handle vehicle registration payment success
     */
    public function vehicleRegistrationSuccess(Request $request)
    {
        $checkoutSessionId = $request->query('checkout_session_id');

        // Get vehicle data from session
        $vehicleData = session('vehicle_data');

        if (!$vehicleData) {
            Log::error('No vehicle data in session');
            return redirect()->route('add.vehicle')->with('error', 'No vehicle data found. Please try again.');
        }

        $user = Auth::user();

        // Get user's contact number from profile (permanent from registration)
        $contactNumber = $user->contact_number ?? ($user->carOwner->contact_number ?? null);

        if (!$contactNumber) {
            Log::error('No contact number found for user', ['user_id' => $user->id]);
            return redirect()->route('add.vehicle')->withErrors(['contact_number' => 'Please set your contact number in your profile first.'])->withInput();
        }

        if ($checkoutSessionId) {
            // Verify payment with PayMongo
            $response = Http::withBasicAuth(config('services.paymongo.secret_key'), '')
                ->get("https://api.paymongo.com/v1/checkout_sessions/{$checkoutSessionId}");

            if ($response->successful()) {
                $status = $response->json('data.attributes.payment_status');

                Log::info('Vehicle registration PayMongo payment status', ['status' => $status]);

                if ($status === 'paid') {
                    // Create the vehicle now that payment is confirmed
                    $data = $vehicleData;
                    $data['contact_number'] = $contactNumber;
                    $data['image_path'] = $vehicleData['image'];
                    $data['user_id'] = Auth::id();
                    $data['owner'] = $user->email;

                    // Ensure class is uppercase for consistency
                    $vehicleClass = strtoupper($vehicleData['class']);

                    // Generate a unique vehicle_id
                    $data['vehicle_id'] = $vehicleClass . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

                    // Remove commas from price and convert to float
                    $data['price'] = floatval(str_replace(',', '', $data['price']));

                    Log::info('Creating vehicle after payment', ['data' => $data]);

                    // Save to the appropriate table based on class from the form input
                    $vehicle = null;
                    switch ($vehicleClass) {
                        case 'VAN':
                            $vehicle = Van::create($data);
                            break;
                        case 'AUTO':
                            $vehicle = Auto::create($data);
                            break;
                        case 'SUV':
                            $vehicle = Suv::create($data);
                            break;
                        default:
                            Log::error('Invalid vehicle class', ['class' => $vehicleClass]);
                            return redirect()->route('add.vehicle')->withErrors(['class' => 'Invalid vehicle class'])->withInput();
                    }

                    if ($vehicle) {
                        // Clear session data
                        session()->forget('vehicle_data');
                        return redirect()->route('view-car-listings')->with('success', 'Vehicle registered successfully! Payment confirmed.');
                    } else {
                        Log::error('Failed to create vehicle after payment');
                        return redirect()->route('add.vehicle')->with('error', 'Failed to register vehicle. Please contact support.');
                    }
                } else {
                    // Payment not completed
                    return redirect()->route('add.vehicle')->with('error', 'Payment was not completed. Vehicle registration cancelled.');
                }
            } else {
                Log::error('Failed to verify vehicle registration payment', ['response' => $response->body()]);
                return redirect()->route('add.vehicle')->with('error', 'Failed to verify payment. Please contact support.');
            }
        } else {
            // For testing: if no checkout_session_id, assume payment successful
            Log::warning('No checkout session ID provided for vehicle registration - assuming test payment successful');

            // Create the vehicle
            $data = $vehicleData;
            $data['contact_number'] = $contactNumber;
            $data['image_path'] = $vehicleData['image'];
            $data['user_id'] = Auth::id();
            $data['owner'] = $user->email;

            // Ensure class is uppercase for consistency
            $vehicleClass = strtoupper($vehicleData['class']);

            // Generate a unique vehicle_id
            $data['vehicle_id'] = $vehicleClass . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            // Remove commas from price and convert to float
            $data['price'] = floatval(str_replace(',', '', $data['price']));

            // Save to the appropriate table based on class from the form input
            $vehicle = null;
            switch ($vehicleClass) {
                case 'VAN':
                    $vehicle = Van::create($data);
                    break;
                case 'AUTO':
                    $vehicle = Auto::create($data);
                    break;
                case 'SUV':
                    $vehicle = Suv::create($data);
                    break;
            }

            if ($vehicle) {
                // Clear session data
                session()->forget('vehicle_data');
                return redirect()->route('view-car-listings')->with('success', 'Vehicle registered successfully!');
            }
        }

        return redirect()->route('add.vehicle')->with('error', 'Vehicle registration failed. Please try again.');
    }

}
