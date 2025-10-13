<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
            'class' => 'required|string|in:VAN,SUV,AUTO',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'color' => 'required|string|max:255',
            'seats' => 'required|integer|min:1',
            'engine_cc' => 'required|string|max:50',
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
        }

        // Prepare data for saving
        $data = $request->only([
            'owner', 'make', 'class', 'year', 'color', 'seats', 'engine_cc',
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
        $data['status'] = 'pending'; // Set status to pending for admin approval
        $data['user_id'] = Auth::id();

        // Save to the appropriate table based on class from the form input
        switch ($vehicleClass) {
            case 'VAN':
                $van = Van::create($data);
                if (!$van) {
                    return redirect()->back()->withErrors(['save_error' => 'Failed to save VAN vehicle'])->withInput();
                }
                break;
            case 'AUTO':
                $auto = Auto::create($data);
                if (!$auto) {
                    return redirect()->back()->withErrors(['save_error' => 'Failed to save AUTO vehicle'])->withInput();
                }
                break;
            case 'SUV':
                $suv = Suv::create($data);
                if (!$suv) {
                    return redirect()->back()->withErrors(['save_error' => 'Failed to save SUV vehicle'])->withInput();
                }
                break;
            default:
                return redirect()->back()->withErrors(['class' => 'Invalid vehicle class'])->withInput();
        }

        return redirect()->route('view-car-listings')->with('success', 'Vehicle added successfully!');
    }

    /**
     * Show browse available cars with filtering by class.
     */
    public function browseAvailableCars(Request $request)
    {
        $filterClass = strtoupper($request->query('class', 'ALL'));

        // Show only approved vehicles for customers to browse (they can see availability status)
        $autos = Auto::where('status', 'approved')->get();
        $vans = Van::where('status', 'approved')->get();
        $suvs = Suv::where('status', 'approved')->get();

        $allVehicles = $autos->concat($vans)->concat($suvs);

        // Debug: Log all vehicles being displayed
        Log::info("Browse Available Cars - Filter: {$filterClass}");
        foreach ($allVehicles as $index => $vehicle) {
            Log::info("Vehicle {$index}: ID={$vehicle->id}, Make={$vehicle->make}, Class={$vehicle->class}, Owner={$vehicle->owner}");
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
    public function updateAvailability(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'availability_status' => 'required|in:available,not_available,in_use',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Invalid availability status'], 400);
        }

        $user = Auth::user();

        // Find the vehicle across all tables
        $vehicle = Auto::where('id', $id)->where('owner', $user->email)->first() ??
                  Van::where('id', $id)->where('owner', $user->email)->first() ??
                  Suv::where('id', $id)->where('owner', $user->email)->first();

        if (!$vehicle) {
            return response()->json(['error' => 'Vehicle not found or not owned by you'], 404);
        }

        $vehicle->update(['availability_status' => $request->availability_status]);

        return response()->json(['success' => true, 'availability_status' => $vehicle->availability_status]);
    }


}
