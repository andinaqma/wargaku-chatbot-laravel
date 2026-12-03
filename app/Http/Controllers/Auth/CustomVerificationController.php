<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomVerificationController extends Controller
{
    //
    public function index()
    {
        return view('pages.auth.verify');
    }

    // Fungsi untuk mengirim ulang email verifikasi
    public function resend(Request $request)
    {
        if (Auth::user()->hasVerifiedEmail()) {
            return redirect('/dashboard');
        }

        Auth::user()->sendEmailVerificationNotification();

        return back()->with('resent', true);
    }

    // Fungsi untuk memverifikasi email
    public function verify(EmailVerificationRequest $request)
    {
        $request->fulfill(); // Selesaikan proses verifikasi email

        return redirect('/dashboard'); // Arahkan ke dashboard setelah verifikasi
    }
}
