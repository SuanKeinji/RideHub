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

        // Get car counts by type (only available vehicles)
        $autoCount = Auto::where('availability_status', 'available')->count();
        $suvCount = Suv::where('availability_status', 'available')->count();
        $vanCount = Van::where('availability_status', 'available')->count();
        $totalCars = $autoCount + $suvCount + $vanCount;
        $activeBookingsCount = Booking::where('status', 'active')->count();
        $cancelledBookingsCount = Booking::where('status', 'cancelled')->count();

        // Get actual active bookings for display with full details
        $activeBookings = Booking::where('status', 'active')
            ->with(['user.customer', 'vehicle.user.carOwner'])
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

        // Get banned users count
        $bannedUsersCount = User::whereNotNull('banned_at')->count();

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
            'cancelledBookingsCount',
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
            'pendingReports',
            'bannedUsersCount'
        ));
    }

    public function listAllCars()
    {
        $autos = Auto::all();
        $suvs = Suv::all();
        $vans = Van::all();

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
            'total_cars' => Auto::count() + Suv::count() + Van::count(),
            'active_bookings' => Booking::where('status', 'active')->count(),
        ];

        return response()->json($stats);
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

            // If the user is a car owner, make all their vehicles unavailable
            if ($user->user_type === 'car_owner') {
                Auto::where('user_id', $user->id)->update(['availability_status' => 'not_available']);
                Suv::where('user_id', $user->id)->update(['availability_status' => 'not_available']);
                Van::where('user_id', $user->id)->update(['availability_status' => 'not_available']);
            }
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
              ->where('reported_type', $user->user_type)
              ->where('status', 'pending')
              ->update(['status' => 'banned']);

        // If the user is a car owner, make all their vehicles unavailable
        if ($user->user_type === 'car_owner') {
            Auto::where('user_id', $userId)->update(['availability_status' => 'not_available']);
            Suv::where('user_id', $userId)->update(['availability_status' => 'not_available']);
            Van::where('user_id', $userId)->update(['availability_status' => 'not_available']);
        }

        Log::info("User ID {$userId} permanently banned");

        return redirect()->back()->with('success', 'User has been permanently banned.');
    }

    /**
     * Submit a report (customer or car owner)
     */
    public function submitReport(Request $request)
    {
        $request->validate([
            'reported_email' => 'required|email|exists:users,email',
            'reported_type' => 'required|in:customer,car_owner,admin',
            'details' => 'required|string',
            'image1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'image3' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $reportedUser = User::where('email', $request->reported_email)->first();

        // Ensure the reported user type matches
        if ($reportedUser->user_type !== $request->reported_type) {
            return redirect()->back()->withErrors(['reported_email' => 'The reported user type does not match.']);
        }

        $imagePaths = [];

        // Handle image uploads
        for ($i = 1; $i <= 3; $i++) {
            $imageKey = 'image' . $i;
            if ($request->hasFile($imageKey)) {
                $image = $request->file($imageKey);
                $imageName = time() . '_' . $i . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('uploads/reports'), $imageName);
                $imagePaths['image' . $i . '_path'] = 'uploads/reports/' . $imageName;
            } else {
                $imagePaths['image' . $i . '_path'] = null;
            }
        }

        Report::create([
            'reporter_id' => Auth::id(),
            'reported_type' => $request->reported_type,
            'reported_id' => $reportedUser->id,
            'subject' => 'User Report',
            'details' => $request->details,
            'status' => 'pending',
            'image1_path' => $imagePaths['image1_path'],
            'image2_path' => $imagePaths['image2_path'],
            'image3_path' => $imagePaths['image3_path'],
        ]);

        Log::info("Report submitted by user ID " . Auth::id() . " against user ID " . $reportedUser->id . " (type: " . $request->reported_type . ")");

        return redirect()->back()->with('success', 'Report submitted successfully.');
    }

    /**
     * View all reports for a specific reported user
     */
    public function viewUserReports($userId)
    {
        $reportedUser = User::findOrFail($userId);
        $reports = Report::where('reported_id', $userId)
            ->where('reported_type', $reportedUser->user_type)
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
            $query->where('status', 'pending')->where('reported_type', 'customer');
        })
        ->withCount(['reports' => function($query) {
            $query->where('status', 'pending')->where('reported_type', 'customer');
        }])
        ->with('reports.reporter')
        ->orderBy('reports_count', 'desc')
        ->get();

        return view('manage-reported-customers', compact('reportedCustomers'));
    }

    /**
     * Show all reported car owners for admin management
     */
    public function viewReportedCarOwners()
    {
        $reportedCarOwners = User::whereHas('reports', function($query) {
            $query->where('status', 'pending')->where('reported_type', 'car_owner');
        })
        ->withCount(['reports' => function($query) {
            $query->where('status', 'pending')->where('reported_type', 'car_owner');
        }])
        ->with('reports.reporter')
        ->orderBy('reports_count', 'desc')
        ->get();

        return view('manage-reported-car-owners', compact('reportedCarOwners'));
    }

    /**
     * List all banned users
     */
    public function listBannedUsers()
    {
        $bannedUsers = User::whereNotNull('banned_at')
            ->with(['customer', 'carOwner'])
            ->orderBy('banned_at', 'desc')
            ->get();

        return view('admin-banned-users', compact('bannedUsers'));
    }

    public function listActiveBookings()
    {
        $activeBookings = Booking::where('status', 'active')
            ->with(['user.customer', 'vehicle.user.carOwner'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin-active-bookings-list', compact('activeBookings'));
    }

    public function listCancelledBookings()
    {
        $cancelledBookings = Booking::where('status', 'cancelled')
            ->with(['user.customer', 'vehicle.user.carOwner'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin-cancelled-bookings-list', compact('cancelledBookings'));
    }

    /**
     * Show report form with restriction check
     */
    public function showReportForm()
    {
        $user = Auth::user();

        // Check if user has already submitted a report
        $existingReport = Report::where('reporter_id', $user->id)->first();

        if ($existingReport) {
            // User has already reported, show restriction message
            return view('report-restriction', [
                'message' => 'You have already submitted a report. You can only submit one report per account.',
                'reportDate' => $existingReport->created_at->format('M d, Y H:i'),
                'reportStatus' => ucfirst($existingReport->status)
            ]);
        }

        // User hasn't reported yet, show the form
        $firstName = '';
        $lastName = '';
        $email = $user->email;

        if ($user->user_type === 'customer') {
            $firstName = $user->customer->firstname ?? $user->name ?? '';
            $lastName = $user->customer->lastname ?? '';
        } elseif ($user->user_type === 'car_owner') {
            $firstName = $user->carOwner->firstname ?? $user->name ?? '';
            $lastName = $user->carOwner->lastname ?? '';
        }

        return view('report-customers', compact('firstName', 'lastName', 'email'));
    }
}
