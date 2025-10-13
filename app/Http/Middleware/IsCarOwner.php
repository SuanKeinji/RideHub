<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsCarOwner
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->user_type === 'car_owner') {
            return $next($request);
        }

        return redirect('/')->with('error', 'Access denied.');
    }
}
