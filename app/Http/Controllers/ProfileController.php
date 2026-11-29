<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\EmailVerificationOtp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Mail\EmailVerificationOtp as EmailVerificationOtpMail;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $oldEmail = $user->email;
        
        // Check if email is being changed
        if ($request->email !== $user->email) {
            // Store the pending email change in session
            session([
                'pending_profile_update' => $request->validated(),
                'pending_email_change' => $request->email
            ]);
            
            // Send OTP to new email
            $this->generateAndSendOtpForNewEmail($request->email, $user);
            
            return Redirect::route('profile.edit')
                ->with('otp-modal', true)
                ->with('status', 'otp-sent');
        }

        // No email change, proceed with normal update
        $user->fill($request->validated());
        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Send OTP for email verification
     */
    public function sendEmailVerificationOtp(Request $request): RedirectResponse
    {
        $user = $request->user();
        
        if ($user->hasVerifiedEmail()) {
            return back()->with('error', 'Email is already verified.');
        }

        $this->generateAndSendOtp($user);

        return back()->with('status', 'verification-otp-sent');
    }

    /**
     * Generate and send OTP to user's current email
     */
    private function generateAndSendOtp($user): void
    {
        $otp = $this->generateOtp($user, $user->email);
        
        Mail::to($user->email)->send(new EmailVerificationOtpMail($otp));
    }

    /**
     * Generate and send OTP to new email for email change verification
     */
    private function generateAndSendOtpForNewEmail($newEmail, $user): void
    {
        $otp = $this->generateOtp($user, $newEmail);
        
        Mail::to($newEmail)->send(new EmailVerificationOtpMail($otp));
    }

    /**
     * Verify email using OTP and apply pending changes
     */
    public function verifyEmailWithOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        $user = $request->user();
        
        // Find valid OTP
        $otpRecord = EmailVerificationOtp::where('user_id', $user->id)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otpRecord) {
            return back()
                ->withErrors(['otp' => 'Invalid or expired OTP.'])
                ->with('otp-modal', true);
        }

        // Check if there's a pending profile update
        if (session()->has('pending_profile_update')) {
            $pendingData = session('pending_profile_update');
            
            // Apply the pending changes
            $user->fill($pendingData);
            
            // If email was changed, mark new email as verified
            if (session()->has('pending_email_change')) {
                $user->email_verified_at = now();
            }
            
            $user->save();
            
            // Clear pending data
            session()->forget(['pending_profile_update', 'pending_email_change']);
            
            // Delete used OTP
            $otpRecord->delete();
            
            // Clean up any old OTPs for this user
            EmailVerificationOtp::where('user_id', $user->id)->delete();

            return Redirect::route('profile.edit')->with('status', 'profile-updated-verified');
        }

        // Regular email verification (for existing unverified emails)
        $user->markEmailAsVerified();
        
        // Delete used OTP
        $otpRecord->delete();
        
        // Clean up any old OTPs for this user
        EmailVerificationOtp::where('user_id', $user->id)->delete();

        return Redirect::route('profile.edit')->with('status', 'email-verified');
    }

    /**
     * Generate OTP for user
     */
    private function generateOtp($user, $email): string
    {
        // Delete any existing OTPs for this user
        EmailVerificationOtp::where('user_id', $user->id)->delete();
        
        // Generate 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Store OTP in database (expires in 10 minutes)
        EmailVerificationOtp::create([
            'user_id' => $user->id,
            'email' => $email,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
        ]);

        return $otp;
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Invoices and expenses are business records and are kept, so such accounts can't delete themselves.
        if ($user->ownsBusinessRecords()) {
            return back()->withErrors([
                'password' => 'Your account owns invoices or expenses, so it can\'t be deleted. Ask an administrator to deactivate it instead.',
            ], 'userDeletion');
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}