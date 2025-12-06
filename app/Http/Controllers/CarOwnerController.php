<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Auto;
use App\Models\Suv;
use App\Models\Van;

class CarOwnerController extends Controller
{
    /**
     * Display the car owner dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        if (!$user || !$user->carOwner) {
            return redirect()->route('login')->with('error', 'Please login as a car owner.');
        }

        // Get all vehicles owned by this car owner
        $autos = Auto::where('user_id', $user->id)->get();
        $suvs = Suv::where('user_id', $user->id)->get();
        $vans = Van::where('user_id', $user->id)->get();

        $vehicles = collect();
        $vehicles = $vehicles->merge($autos)->merge($suvs)->merge($vans);

        return view('car-owner-dashboard', compact('vehicles'));
    }

    /**
     * Display all bookings for the car owner's vehicles.
     */
    public function viewBookings()
    {
        $user = Auth::user();

        if (!$user || !$user->carOwner) {
            return redirect()->route('login')->with('error', 'Please login as a car owner.');
        }

        // Get all vehicle IDs owned by this car owner
        $autoVehicleIds = Auto::where('user_id', $user->id)->pluck('vehicle_id')->toArray();
        $suvVehicleIds = Suv::where('user_id', $user->id)->pluck('vehicle_id')->toArray();
        $vanVehicleIds = Van::where('user_id', $user->id)->pluck('vehicle_id')->toArray();

        $allVehicleIds = array_merge($autoVehicleIds, $suvVehicleIds, $vanVehicleIds);

        // Fetch bookings for these vehicles
        $bookings = Booking::whereIn('vehicle_id', $allVehicleIds)
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('car-owner-bookings', compact('bookings'));
    }

    /**
     * Mark a booking as completed.
     */
    public function completeBooking($booking_id)
    {
        $user = Auth::user();

        if (!$user || !$user->carOwner) {
            return redirect()->route('login')->with('error', 'Please login as a car owner.');
        }

        // Find the booking
        $booking = Booking::findOrFail($booking_id);

        // Check if the booking belongs to this car owner's vehicle
        $autoVehicleIds = Auto::where('user_id', $user->id)->pluck('vehicle_id')->toArray();
        $suvVehicleIds = Suv::where('user_id', $user->id)->pluck('vehicle_id')->toArray();
        $vanVehicleIds = Van::where('user_id', $user->id)->pluck('vehicle_id')->toArray();
        $allVehicleIds = array_merge($autoVehicleIds, $suvVehicleIds, $vanVehicleIds);

        if (!in_array($booking->vehicle_id, $allVehicleIds)) {
            return redirect()->route('car-owner-bookings')->with('error', 'You are not authorized to update this booking.');
        }

        // Only allow completion if status is confirmed or active
        if (!in_array(strtolower($booking->status), ['confirmed', 'active'])) {
            return redirect()->route('car-owner-bookings')->with('error', 'This booking cannot be marked as completed.');
        }

        // Update status to completed
        $booking->update(['status' => 'completed']);

        return redirect()->route('car-owner-bookings')->with('success', 'Booking marked as completed successfully.');
    }

    /**
     * Display cancellation requests for the car owner's vehicles.
     */
    public function viewCancellations()
    {
        $user = Auth::user();

        if (!$user || !$user->carOwner) {
            return redirect()->route('login')->with('error', 'Please login as a car owner to view cancellations.');
        }

        // Get all vehicle IDs owned by this car owner
        $autoVehicleIds = Auto::where('user_id', $user->id)->pluck('vehicle_id')->toArray();
        $suvVehicleIds = Suv::where('user_id', $user->id)->pluck('vehicle_id')->toArray();
        $vanVehicleIds = Van::where('user_id', $user->id)->pluck('vehicle_id')->toArray();

        $allVehicleIds = array_merge($autoVehicleIds, $suvVehicleIds, $vanVehicleIds);

        // Fetch cancellation requests for these vehicles
        $cancellations = Booking::whereIn('vehicle_id', $allVehicleIds)
            ->where('status', 'cancellation_requested')
            ->with('customer')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('car-owner-cancellations', compact('cancellations'));
    }

    /**
     * Approve or reject a cancellation request.
     */
    public function handleCancellation(Request $request, $booking_id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
        ]);

        $user = Auth::user();

        if (!$user || !$user->carOwner) {
            return redirect()->route('login')->with('error', 'Please login as a car owner.');
        }

        // Find the booking
        $booking = Booking::findOrFail($booking_id);

        // Check if the booking belongs to this car owner's vehicle
        $autoVehicleIds = Auto::where('user_id', $user->id)->pluck('vehicle_id')->toArray();
        $suvVehicleIds = Suv::where('user_id', $user->id)->pluck('vehicle_id')->toArray();
        $vanVehicleIds = Van::where('user_id', $user->id)->pluck('vehicle_id')->toArray();
        $allVehicleIds = array_merge($autoVehicleIds, $suvVehicleIds, $vanVehicleIds);

        if (!in_array($booking->vehicle_id, $allVehicleIds)) {
            return redirect()->route('car-owner-cancellations')->with('error', 'You are not authorized to handle this cancellation request.');
        }

        // Only allow handling if status is cancellation_requested
        if ($booking->status !== 'cancellation_requested') {
            return redirect()->route('car-owner-cancellations')->with('error', 'This booking is not in a cancellation requested state.');
        }

        if ($request->action === 'approve') {
            $booking->update(['status' => 'cancelled']);
            $message = 'Cancellation request approved successfully. The booking has been cancelled.';
        } elseif ($request->action === 'reject') {
            $booking->update(['status' => 'confirmed']); // Reset to confirmed status
            $message = 'Cancellation request rejected. The booking remains active.';
        }

        return redirect()->route('car-owner-cancellations')->with('success', $message);
    }
}
