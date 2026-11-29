<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     */
    public function show(): View
    {
        return view('auth.confirm-password');
    }

    /**
     * Confirm the user's password.
     */
     public function store(Request $request): RedirectResponse
    {
       // The confirm-password form only asks for the password; check it against the signed-in user.
    $credentials = $request->validate([
        'password' => 'required',
    ]);
    $credentials['email'] = $request->user()->email;

    // Attempt authentication
    if (Auth::attempt($credentials)) {
        $user = Auth::user();

        // Check if the user account is inactive
        if (method_exists($user, 'isInactive') && $user->isInactive()) {
            Auth::logout();
            return back()->withErrors([
                'password' => 'Your account has been deactivated. Please contact an administrator.',
            ]);
        }

        // Regenerate session
        $request->session()->regenerate();

        // Store password confirmation timestamp
        $request->session()->put('auth.password_confirmed_at', time());

        // Redirect to intended page
        return redirect()->intended(route('dashboard', absolute: false));
    }

    // If authentication fails
    return back()->withErrors([
        'password' => 'The provided password is incorrect.',
    ]);
    }
}
