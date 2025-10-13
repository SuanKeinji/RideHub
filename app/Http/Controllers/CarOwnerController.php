<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CarOwnerController extends Controller
{
    public function index()
    {
        return view('car-owner-dashboard');
    }
}
