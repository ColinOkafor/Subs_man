<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $adminEmail    = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        if (
            Auth::check() &&
            Auth::user()->email === $adminEmail &&
            Hash::check($adminPassword, Auth::user()->password)
        ) {
            return $next($request);
        }

        return redirect()->route('dashboard')
            ->with('error', 'You do not have permission to access the admin area.');
    }
}
