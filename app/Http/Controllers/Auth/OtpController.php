<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class OtpController extends Controller
{
    public function index()
    {
        return view('auth.verify-otp');
    }

    public function verify(Request $request)
    {

        $request->validate([
            'otp' => 'required'
        ]);

        if (!session()->has('otp') || !session()->has('user_pending_login')) {
            return redirect()->route('login')
                ->with('error', 'Sesi OTP kadaluarsa, silakan login ulang.');
        }

        if ($request->otp != session('otp')) {
            return back()->withErrors([
                'otp' => 'Kode OTP salah!'
            ]);
        }

        $user = User::find(session('user_pending_login'));

        if (!$user) {
            return redirect()->route('login')->with('error', 'User tidak ditemukan.');
        }

        $user->email_verified_at = now();
        $user->save();

        session()->forget(['otp', 'user_pending_login']);

        Auth::login($user);

        return redirect()->route('admin.dashboard')
            ->with('success', 'OTP berhasil diverifikasi!');
    }
}
