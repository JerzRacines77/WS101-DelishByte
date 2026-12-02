<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check both that the admin guard has an authenticated session AND
        // that the authenticated model is actually an Admin instance.
        // This prevents a regular User session from ever leaking through.
        $admin = Auth::guard('admin')->user();

        if (! $admin instanceof Admin) {
            // If a regular customer is logged in, give them a 403 so it's
            // clear they are forbidden (not just "not logged in").
            if (Auth::guard('web')->check()) {
                abort(403, 'Access denied. Admin privileges required.');
            }

            // Otherwise redirect to the admin login page.
            return redirect()->route('admin.login');
        }

        // Inside admin pages, auth()->user() resolves to the admin.
        Auth::shouldUse('admin');

        return $next($request);
    }
}
