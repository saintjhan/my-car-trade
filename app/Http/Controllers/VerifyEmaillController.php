<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class VerifyEmaillController extends Controller
{
    public function emailVerify($id):RedirectResponse
    {
        $user = User::where('id',$id)->get()->first();
        
        if (!$user) {
            abort(404, 'User not found');
        }

        if (! request()->hasValidSignature()) {
            abort(403, 'Invalid or expired verification link.');
        }

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect(route('home'))->with('email_verified', true);
    }
    public function emailNotice()
    {
        return view('auth.verify-email');
    }

    public function resend(): RedirectResponse
    {
        $user = request()->user();

        if ($user && ! $user->hasVerifiedEmail()) {
            $user->sendEmailVerificationNotification();
        }

        return back()->with('verification_email_sent', true);
    }
}