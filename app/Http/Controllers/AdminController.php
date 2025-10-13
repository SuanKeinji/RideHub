<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Auto;
use App\Models\Suv;
use App\Models\Van;
use App\Models\Booking;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Report;

class AdminController extends Controller
{
    public function dashboard()
    {
        Log::info('AdminController: Dashboard method called');

        // Get statistics
        $carOwnersCount = User::where('user_type', 'car_owner')->count();
        $customersCount = User::where('user_type', 'customer')->count();

        // Get car counts by type (only approved vehicles)
        $autoCount = Auto::where('status', 'approved')->count();
        $suvCount = Suv::where('status', 'approved')->count();
        $vanCount = Van::where('status', 'approved')->count();
        $totalCars = $autoCount + $suvCount + $vanCount;
        $activeBookingsCount = Booking::where('status', 'active')->count();

        // Get actual active bookings for display
        $activeBookings = Booking::where('status', 'active')
            ->with(['user', 'vehicle'])
            ->limit(10)
            ->get();

        // Calculate growth percentages (mock data for now)
        $carOwnersGrowth = 12; // 12% growth
        $customersGrowth = 8;  // 8% growth
        $carsGrowth = 15;      // 15% growth
        $bookingsGrowth = 5;   // 5% growth

        // Get real reported counts (pending only)
        $reportedCustomersCount = Report::where('reported_type', 'customer')->where('status', 'pending')->count();
        $reportedCarOwnersCount = Report::where('reported_type', 'car_owner')->where('status', 'pending')->count();

        // Get pending reports for display
        $pendingReports = Report::with(['reporter', 'reported'])->where('status', 'pending')->orderBy('created_at', 'desc')->get();

        // Get car owners (without car counts)
        $carOwners = User::where('user_type', 'car_owner')
            ->limit(10)
            ->get();

        // Get customers (without booking counts)
        $customers = User::where('user_type', 'customer')
            ->limit(10)
            ->get();

        return view('admin-dashboard', compact(
            'carOwnersCount',
            'customersCount',
            'totalCars',
            'activeBookings',
            'activeBookingsCount',
            'carOwnersGrowth',
            'customersGrowth',
            'carsGrowth',
            'bookingsGrowth',
            'carOwners',
            'customers',
            'autoCount',
            'suvCount',
            'vanCount',
            'reportedCustomersCount',
            'reportedCarOwnersCount',
            'pendingReports'
        ));
    }

    public function listAllCars()
    {
        $autos = Auto::where('status', 'approved')->get();
        $suvs = Suv::where('status', 'approved')->get();
        $vans = Van::where('status', 'approved')->get();

        $cars = $autos->concat($suvs)->concat($vans);

        return view('admin-cars-list', compact('cars'));
    }

    public function listAllCustomers()
    {
        $customers = User::where('user_type', 'customer')->with('customer')->get();

        return view('admin-customers-list', compact('customers'));
    }

    public function listAllCarOwners()
    {
        $carOwners = User::with('carOwner')->where('user_type', 'car_owner')->get();

        return view('admin-car-owners-list', compact('carOwners'));
    }

    public function getCarOwners()
    {
        $carOwners = User::where('user_type', 'car_owner')
            ->limit(10)
            ->get();

        return response()->json($carOwners);
    }

    public function getCustomers()
    {
        $customers = User::where('user_type', 'customer')
            ->limit(10)
            ->get();

        return response()->json($customers);
    }

    public function getStatistics()
    {
        $stats = [
            'car_owners' => User::where('user_type', 'car_owner')->count(),
            'customers' => User::where('user_type', 'customer')->count(),
            'total_cars' => Auto::where('status', 'approved')->count() + Suv::where('status', 'approved')->count() + Van::where('status', 'approved')->count(),
            'active_bookings' => Booking::where('status', 'active')->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Show pending vehicles for admin approval
     */
    public function viewPendingVehicles()
    {
        // Get all pending vehicles across all tables (include null as pending for legacy data)
        $pendingAutos = Auto::with('user')->whereIn('status', ['pending', null])->get();
        $pendingSuvs = Suv::with('user')->whereIn('status', ['pending', null])->get();
        $pendingVans = Van::with('user')->whereIn('status', ['pending', null])->get();

        // Set null statuses to 'pending' for consistency
        foreach ($pendingAutos as $auto) {
            if ($auto->status === null) {
                $auto->status = 'pending';
                $auto->save();
            }
        }
        foreach ($pendingSuvs as $suv) {
            if ($suv->status === null) {
                $suv->status = 'pending';
                $suv->save();
            }
        }
        foreach ($pendingVans as $van) {
            if ($van->status === null) {
                $van->status = 'pending';
                $van->save();
            }
        }

        $pendingVehicles = $pendingAutos->concat($pendingSuvs)->concat($pendingVans);

        return view('accept-vehicles', compact('pendingVehicles'));
    }

    /**
     * Accept a vehicle (change status to approved)
     */
    public function acceptVehicle(Request $request, $id)
    {
        $type = $request->vehicle_type ?? null;
        $vehicle = null;

        if ($type === 'auto') {
            $vehicle = Auto::find($id);
        } elseif ($type === 'suv') {
            $vehicle = Suv::find($id);
        } elseif ($type === 'van') {
            $vehicle = Van::find($id);
        }

        if (!$vehicle) {
            return redirect()->back()->with('error', 'Vehicle not found.');
        }

        if (!in_array($vehicle->status, ['pending', null])) {
            return redirect()->back()->with('error', 'Vehicle is not pending approval.');
        }

        Log::info("Approving vehicle ID {$id} ({$type}) with status: " . ($vehicle->status ?? 'null'));

        $vehicle->status = 'approved';
        $vehicle->save();

        return redirect()->back()->with('success', 'Vehicle approved successfully.');
    }

    /**
     * Deny a vehicle (change status to denied)
     */
    public function denyVehicle(Request $request, $id)
    {
        $type = $request->vehicle_type ?? null;
        $vehicle = null;

        if ($type === 'auto') {
            $vehicle = Auto::find($id);
        } elseif ($type === 'suv') {
            $vehicle = Suv::find($id);
        } elseif ($type === 'van') {
            $vehicle = Van::find($id);
        }

        if (!$vehicle) {
            return redirect()->back()->with('error', 'Vehicle not found.');
        }

        if (!in_array($vehicle->status, ['pending', null])) {
            return redirect()->back()->with('error', 'Vehicle is not pending approval.');
        }

        Log::info("Denying vehicle ID {$id} ({$type}) with status: " . ($vehicle->status ?? 'null'));

        $vehicle->status = 'denied';
        $vehicle->save();

        return redirect()->back()->with('success', 'Vehicle denied successfully.');
    }

    /**
     * Warn a reported user
     */
    public function warnReport($id)
    {
        $report = Report::find($id);

        if (!$report) {
            return redirect()->back()->with('error', 'Report not found.');
        }

        if ($report->status !== 'pending') {
            return redirect()->back()->with('error', 'Report is not pending.');
        }

        $report->status = 'warned';
        $report->save();

        Log::info("Report ID {$id} marked as warned");

        return redirect()->back()->with('success', 'User warned successfully.');
    }

    /**
     * Ban a reported user
     */
    public function banReport($id)
    {
        $report = Report::find($id);

        if (!$report) {
            return redirect()->back()->with('error', 'Report not found.');
        }

        if ($report->status !== 'pending') {
            return redirect()->back()->with('error', 'Report is not pending.');
        }

        $report->status = 'banned';
        $report->save();

        // Ban the user by setting banned_at
        $user = User::find($report->reported_id);
        if ($user) {
            $user->banned_at = now();
            $user->save();
        }

        Log::info("Report ID {$id} marked as banned, user banned");

        return redirect()->back()->with('success', 'User banned successfully.');
    }

    /**
     * Permanently ban a user (updates all related reports and sets banned_at)
     */
    public function banUser($userId)
    {
        $user = User::findOrFail($userId);

        if ($user->banned_at) {
            return redirect()->back()->with('error', 'User is already banned.');
        }

        // Set permanent ban
        $user->banned_at = now();
        $user->save();

        // Update all pending reports for this user to banned
        Report::where('reported_id', $userId)
              ->where('reported_type', 'customer')
              ->where('status', 'pending')
              ->update(['status' => 'banned']);

        Log::info("User ID {$userId} permanently banned");

        return redirect()->back()->with('success', 'User has been permanently banned.');
    }

    /**
     * Submit a customer report
     */
    public function submitReport(Request $request)
    {
        $request->validate([
            'reported_email' => 'required|email|exists:users,email',
            'subject' => 'required|string|max:255',
            'details' => 'required|string',
        ]);

        $reportedUser = User::where('email', $request->reported_email)->first();

        Report::create([
            'reporter_id' => Auth::id(),
            'reported_type' => 'customer',
            'reported_id' => $reportedUser->id,
            'subject' => $request->subject,
            'details' => $request->details,
            'status' => 'pending',
        ]);

        Log::info("Report submitted by user ID " . Auth::id() . " against user ID " . $reportedUser->id);

        return redirect()->back()->with('success', 'Report submitted successfully.');
    }

    /**
     * View all reports for a specific reported user
     */
    public function viewUserReports($userId)
    {
        $reportedUser = User::findOrFail($userId);
        $reports = Report::where('reported_id', $userId)
            ->where('reported_type', 'customer')
            ->with('reporter')
            ->orderBy('created_at', 'desc')
            ->limit(1)
            ->get();

        return view('admin-report-details', compact('reportedUser', 'reports'));
    }

    /**
     * Show all reported customers for admin management
     */
    public function viewReportedCustomers()
    {
        $reportedCustomers = User::whereHas('reports', function($query) {
            $query->where('reported_type', 'customer')
                  ->where('status', 'pending');
        })
        ->withCount(['reports' => function($query) {
            $query->where('reported_type', 'customer')
                  ->where('status', 'pending');
        }])
        ->with('reports.reporter')
        ->orderBy('reports_count', 'desc')
        ->get();

        return view('manage-reported-customers', compact('reportedCustomers'));
    }
}
