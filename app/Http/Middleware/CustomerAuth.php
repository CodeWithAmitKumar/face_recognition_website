<?php

namespace App\Http\Middleware;

use Closure;

class CustomerAuth
{
    public function handle($request, Closure $next)
    {
        if (!session()->has('customer_id')) {
            return redirect('/login')->with('error', 'Please login first');
        }

        return $next($request);
    }
}
