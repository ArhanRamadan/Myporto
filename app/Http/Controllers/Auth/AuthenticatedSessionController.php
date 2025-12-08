<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

public function store(LoginRequest $request)
{
    $request->authenticate();
    $user = $request->user();
    session(['user_pending_login' => $user->user_id]);
    $otp = rand(100000, 999999);
    session(['otp' => $otp]);
    Mail::raw("Kode OTP Anda: $otp", function ($message) use ($user) {
        $message->to($user->email)
            ->subject('Kode OTP Login');
    });

    return redirect()->route('auth.otp.verify');
}

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
