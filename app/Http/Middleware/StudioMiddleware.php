<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudioMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('studio_id')) {
            return redirect('/login')
                ->with('error', 'Please login as Studio');
        }

        $studioId = session('studio_id');
        $studio = DB::table('studios')
            ->where('studio_id', $studioId)
            ->select('status')
            ->first();

        if (!$studio) {
            session()->flush();
            return redirect('/login')
                ->with('error', 'Studio not found. Please login again.');
        }

        if ($studio->status === 'inactive' && !in_array($request->method(), ['GET', 'HEAD'], true)) {
            return back()->with('error', 'Your studio account is deactivated. You can only view data.');
        }

        return $next($request);
    }
}
