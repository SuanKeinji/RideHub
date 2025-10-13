<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Auto;
use App\Models\Suv;
use App\Models\Van;

class StatsController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalAutos = Auto::where('user_id', $userId)->count();
        $totalSuvs = Suv::where('user_id', $userId)->count();
        $totalVans = Van::where('user_id', $userId)->count();
        $totalCars = $totalAutos + $totalSuvs + $totalVans;

        $rentedAutos = Auto::where('user_id', $userId)->where('availability_status', 'rented')->count();
        $rentedSuvs = Suv::where('user_id', $userId)->where('availability_status', 'rented')->count();
        $rentedVans = Van::where('user_id', $userId)->where('availability_status', 'rented')->count();
        $carsRented = $rentedAutos + $rentedSuvs + $rentedVans;

        $carsAvailable = $totalCars - $carsRented;

        return view('view-stats', compact('totalCars', 'carsRented', 'carsAvailable'));
    }
}
