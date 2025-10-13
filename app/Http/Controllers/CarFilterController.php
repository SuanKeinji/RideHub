<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarFilterController extends Controller
{
    public function index()
    {
        return view('car-filter-dashboard');
    }
}
