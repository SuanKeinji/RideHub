<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Auto;
use App\Models\Van;
use App\Models\Suv;
use App\Models\Booking;
use Carbon\Carbon;

class CarFilterController extends Controller
{
    public function index()
    {
        return view('car-filter-dashboard');
    }

    public function filter(Request $request)
    {
        $request->validate([
            'pickup_date' => 'required|date|after_or_equal:today',
            'pickup_time' => 'required',
            'vehicle_type' => 'nullable|in:auto,van,suv',
        ]);

        $pickupDate = $request->pickup_date;
        $pickupTime = $request->pickup_time;
        $vehicleType = $request->vehicle_type;

        // Combine date and time for pickup
        $pickupDateTime = Carbon::createFromFormat('Y-m-d H:i', $pickupDate . ' ' . $pickupTime);

        // Get all vehicles based on type or all if no type specified
        $vehicles = collect();

        if (!$vehicleType || $vehicleType === 'auto') {
            $autos = Auto::where('availability_status', 'available')->get();
            $vehicles = $vehicles->merge($this->filterAvailableVehicles($autos, $pickupDateTime));
        }

        if (!$vehicleType || $vehicleType === 'van') {
            $vans = Van::where('availability_status', 'available')->get();
            $vehicles = $vehicles->merge($this->filterAvailableVehicles($vans, $pickupDateTime));
        }

        if (!$vehicleType || $vehicleType === 'suv') {
            $suvs = Suv::where('availability_status', 'available')->get();
            $vehicles = $vehicles->merge($this->filterAvailableVehicles($suvs, $pickupDateTime));
        }

        return view('car-filter-dashboard', compact('vehicles'));
    }

    private function filterAvailableVehicles($vehicles, $pickupDateTime)
    {
        return $vehicles->filter(function ($vehicle) use ($pickupDateTime) {
            // Check if vehicle has any conflicting bookings
            $conflictingBookings = Booking::where('vehicle_id', $vehicle->vehicle_id)
                ->where('vehicle_type', strtoupper(class_basename($vehicle)))
                ->active()
                ->where(function ($query) use ($pickupDateTime) {
                    $query->where(function ($q) use ($pickupDateTime) {
                        // Booking starts before or at pickup and ends after pickup
                        $q->where('pickup_date', '<=', $pickupDateTime->toDateString())
                          ->where('dropoff_date', '>=', $pickupDateTime->toDateString());
                    });
                })
                ->exists();

            return !$conflictingBookings;
        });
    }
}
