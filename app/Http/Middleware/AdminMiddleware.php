<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the user is authenticated
        if (!Auth::check()) {
            // Redirect to login if the user is not authenticated
            return redirect()->route('login')->with('error', 'You must be logged in to access this page.');
        }

        // Get the authenticated user
        $user = Auth::user();

        // Check if the authenticated user is an admin
        if (!$user->role || $user->role->name !== 'admin') {
            return redirect('/')->with('error', 'You do not have admin access.');
        }

        // Proceed with the request if the user is an admin
        return $next($request);
    }
}