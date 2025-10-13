<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Auto;
use App\Models\Van;
use App\Models\Suv;

class CustomerController extends Controller
{
    /**
     * 🏠 Show the customer's profile dashboard.
     */
    public function profile()
    {
        return view('customer-profile-dashboard');
    }

    /**
     * 🚗 Helper: Find a vehicle by its vehicle_id across multiple tables.
     */
    private function findVehicleByVehicleId($vehicle_id)
    {
        if (!$vehicle_id) {
            return null;
        }

        return Auto::where('vehicle_id', $vehicle_id)->first()
            ?? Van::where('vehicle_id', $vehicle_id)->first()
            ?? Suv::where('vehicle_id', $vehicle_id)->first();
    }

    /**
     * 📋 Display all reservations for the logged-in customer.
     * Combines database + session-based multi-bookings.
     */
    public function viewReservations()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Please login to view your reservations.');
        }

        // ✅ 1. Fetch persisted bookings from the database
        $dbBookings = Booking::where('customer_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $display = [];

        foreach ($dbBookings as $booking) {
            $vehicle = $this->findVehicleByVehicleId($booking->vehicle_id);

            $display[] = [
                'vehicle' => $vehicle,
                'booking' => $booking,
                'source'  => 'database',
            ];
        }

        // ✅ 2. Add temporary (session) bookings
        $sessionBookings = session('bookings', []);

        foreach ($sessionBookings as $sb) {
            $vehicleId = $sb['bookingData']['vehicle_id'] ?? ($sb['vehicle_id'] ?? null);
            $vehicle = $this->findVehicleByVehicleId($vehicleId);

            $bookingObj = (object) ($sb['bookingData'] ?? $sb);

            $display[] = [
                'vehicle' => $vehicle,
                'booking' => $bookingObj,
                'source'  => 'session',
            ];
        }

        // ✅ 3. Pass all combined bookings to Blade
        return view('reservation-lists', [
            'bookings' => $display,
        ]);
    }
}
