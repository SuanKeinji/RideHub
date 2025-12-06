<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class IsCustomer
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->user_type === 'customer' && Auth::user()->customer) {
            return $next($request);
        }

        if (Auth::check() && Auth::user()->user_type === 'customer' && !Auth::user()->customer) {
            return redirect('/personal-info')->with('error', 'Please complete your personal information.');
        }

        return redirect('/')->with('error', 'Access denied.');
    }
}
