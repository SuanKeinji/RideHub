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

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();

        // Delete old avatar if exists
        if ($user->avatar && file_exists(storage_path('app/public/avatars/' . $user->avatar))) {
            unlink(storage_path('app/public/avatars/' . $user->avatar));
        }

        // Ensure avatars directory exists
        $avatarsPath = storage_path('app/public/avatars');
        if (!file_exists($avatarsPath)) {
            mkdir($avatarsPath, 0755, true);
        }

        // Store new avatar
        $avatarName = time() . '_' . $user->id . '.' . $request->avatar->extension();
        $storedPath = $request->avatar->storeAs('public/avatars', $avatarName);

        // Debug logging
        \Log::info('Avatar upload debug', [
            'user_id' => $user->id,
            'avatar_name' => $avatarName,
            'stored_path' => $storedPath,
            'full_path' => storage_path('app/public/avatars/' . $avatarName),
            'file_exists' => file_exists(storage_path('app/public/avatars/' . $avatarName)),
            'public_path' => public_path('storage/avatars/' . $avatarName),
            'asset_url' => asset('storage/avatars/' . $avatarName)
        ]);

        // Verify file was stored
        $fullPath = storage_path('app/public/avatars/' . $avatarName);
        if (!file_exists($fullPath)) {
            \Log::error('Avatar file not found after upload', ['path' => $fullPath]);
            return redirect()->back()->with('error', 'Failed to save avatar file.');
        }

        // Update user avatar
        $user->avatar = $avatarName;
        $user->save();

        \Log::info('Avatar updated successfully', ['user_id' => $user->id, 'avatar' => $avatarName]);

        return redirect()->back()->with('success', 'Profile picture updated successfully!');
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

    /**
     * 📋 Display reservations for a specific vehicle for the logged-in customer.
     */
    public function viewReservationsByVehicle($vehicle_id)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Please login to view your reservations.');
        }

        // ✅ 1. Fetch persisted bookings from the database for this vehicle
        $dbBookings = Booking::where('customer_id', $user->id)
            ->where('vehicle_id', $vehicle_id)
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

        // ✅ 2. Add temporary (session) bookings for this vehicle
        $sessionBookings = session('bookings', []);

        foreach ($sessionBookings as $sb) {
            $vehicleId = $sb['bookingData']['vehicle_id'] ?? ($sb['vehicle_id'] ?? null);
            if ($vehicleId === $vehicle_id) {
                $vehicle = $this->findVehicleByVehicleId($vehicleId);

                $bookingObj = (object) ($sb['bookingData'] ?? $sb);

                $display[] = [
                    'vehicle' => $vehicle,
                    'booking' => $bookingObj,
                    'source'  => 'session',
                ];
            }
        }

        // ✅ 3. Pass bookings for this vehicle to Blade
        return view('reservation-lists', [
            'bookings' => $display,
        ]);
    }

    /**
     * 📋 Display transaction history for the logged-in user (completed bookings).
     * Shows different data based on user type: customer bookings vs car owner earnings.
     */
    public function viewTransactionHistory()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'Please login to view your transaction history.');
        }

        $display = [];

        if ($user->user_type === 'customer') {
            // ✅ Customer: Show their completed and cancelled bookings
            $dbTransactions = Booking::where('customer_id', $user->id)
                ->whereIn('status', ['completed', 'cancelled'])
                ->orderBy('updated_at', 'desc')
                ->get();

            foreach ($dbTransactions as $booking) {
                $vehicle = $this->findVehicleByVehicleId($booking->vehicle_id);

                $display[] = [
                    'vehicle' => $vehicle,
                    'booking' => $booking,
                    'source'  => 'database',
                    'user_type' => 'customer',
                ];
            }
        } elseif ($user->user_type === 'car_owner') {
            // ✅ Car Owner: Show completed and cancelled bookings for their vehicles
            $carOwnerVehicles = collect();

            // Get all vehicles owned by this car owner
            $autos = Auto::where('user_id', $user->id)->get();
            $suvs = Suv::where('user_id', $user->id)->get();
            $vans = Van::where('user_id', $user->id)->get();

            $carOwnerVehicles = $carOwnerVehicles->merge($autos)->merge($suvs)->merge($vans);

            // Get completed and cancelled bookings for these vehicles
            $vehicleIds = $carOwnerVehicles->pluck('vehicle_id')->toArray();

            $dbTransactions = Booking::whereIn('vehicle_id', $vehicleIds)
                ->whereIn('status', ['completed', 'cancelled'])
                ->with(['user.customer']) // Include customer info
                ->orderBy('updated_at', 'desc')
                ->get();

            foreach ($dbTransactions as $booking) {
                $vehicle = $this->findVehicleByVehicleId($booking->vehicle_id);

                $display[] = [
                    'vehicle' => $vehicle,
                    'booking' => $booking,
                    'customer' => $booking->user->customer ?? null,
                    'source'  => 'database',
                    'user_type' => 'car_owner',
                ];
            }
        }

        // ✅ Pass transactions to Blade
        return view('transaction-history', [
            'transactions' => $display,
            'user_type' => $user->user_type,
        ]);
    }

    /**
     * Show the cancellation form for a booking.
     */
    public function showCancelForm($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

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
     * Process the cancellation form submission.
     */
    public function processCancelForm(Request $request, $booking_id)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
            'comments' => 'nullable|string|max:1000',
        ]);

        $booking = Booking::findOrFail($booking_id);

        // Ensure the booking belongs to the authenticated user
        if ($booking->customer_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Only allow cancellation request if status is not completed, cancelled, or already requested
        if (in_array($booking->status, ['completed', 'cancelled', 'cancellation_requested'])) {
            return redirect()->route('reservation-lists')->with('error', 'This booking cannot be cancelled.');
        }

        // Update booking status to cancellation_requested and save form data
        $booking->update([
            'status' => 'cancellation_requested',
            'cancellation_reason' => $request->reason,
            'cancellation_comments' => $request->comments,
        ]);

        return redirect()->route('reservation-lists')->with('success', 'Cancellation request submitted successfully.');
    }

    /**
     * Cancel a booking for the logged-in customer. (Legacy method - may be removed)
     */
    public function cancelBooking($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        // Ensure the booking belongs to the authenticated user
        if ($booking->customer_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Only allow cancellation if status is not completed or cancelled
        if (in_array($booking->status, ['completed', 'cancelled'])) {
            return redirect()->route('reservation-lists')->with('error', 'This booking cannot be cancelled.');
        }

        // Update booking status to cancelled
        $booking->update(['status' => 'cancelled']);

        return redirect()->route('reservation-lists')->with('success', 'Booking cancelled successfully.');
    }
}
