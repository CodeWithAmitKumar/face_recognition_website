<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\ValidatePostSize as Middleware;

class ValidatePostSizeCustom extends Middleware
{
    /**
     * The names of the attributes that should not be checked for size.
     *
     * Note: Studio album uploads can be larger (up to 100MB) as they are auto-resized.
     *
     * @var array<int, string>
     */
    protected $except = [
        'images', // Studio album image uploads
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, \Closure $next)
    {
        // Skip post size validation for studio album uploads
        // The server-side compression will handle large files
        if ($request->is('studio/albums/*/images')) {
            return $next($request);
        }

        return parent::handle($request, $next);
    }
}
