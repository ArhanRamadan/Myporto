<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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

        if ($request->otp == session('otp')) {

            session()->forget('otp'); // hapus otp

            return redirect()->route('admin.dashboard')
                ->with('success', 'OTP berhasil diverifikasi!');
        }

        return back()->withErrors([
            'otp' => 'Kode OTP salah!'
        ]);
    }
}
