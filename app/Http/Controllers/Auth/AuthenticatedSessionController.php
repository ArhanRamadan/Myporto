<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;   // <-- INI WAJIB
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        // 1. Generate OTP
        $otp = rand(100000, 999999);

        // 2. Simpan OTP dalam session
        session(['otp' => $otp]);

        // 3. Kirim OTP ke email user
        Mail::raw("Kode OTP Anda: $otp", function($message) use ($request) {
            $message->to($request->user()->email)
                    ->subject('Kode OTP Login');
        });

        // 4. Redirect ke halaman verifikasi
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
