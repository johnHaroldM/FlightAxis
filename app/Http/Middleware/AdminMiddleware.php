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
        return redirect()->route('login')->with('error', 'You must be logged in to access this page.');
    }

    // Get the authenticated user
    $user = Auth::user();

    // Check if the authenticated user has admin OR dev_mode role
    if (!$user->role || !in_array($user->role->name, ['admin', 'dev_mode'])) {
        return redirect('/')->with('error', 'You do not have access to this page.');
    }

    // Proceed with the request
    return $next($request);
}

}