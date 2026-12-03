<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ForgotPasswordController extends Controller
{
    /**
     * Tampilkan form untuk memasukkan email.
     */
    public function showLinkRequestForm()
    {
        return view('pages.auth.forgot-password'); // Pastikan view ini tersedia
    }

    /**
     * Kirimkan email link reset password.
     */
    public function sendResetLinkEmail(Request $request)
    {
        $email = $request->input('email');
        $key = 'forgot-password:' . $email; // Kunci untuk rate limiter berdasarkan email

        // Check jika melebihi batas rate limiter
        if (RateLimiter::tooManyAttempts($key, 1)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak permintaan. Silakan coba lagi dalam ' . $seconds . ' detik.'
            ]);
        }

        // Validasi email
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users',
        ]);

        // Jika validasi gagal
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Hit rate limiter (catat percobaan)
        RateLimiter::hit($key, 60); // Set durasi blokir selama 60 detik

        // Kirim link reset password ke email user
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // Periksa status dan kembalikan respons
        return $status === Password::RESET_LINK_SENT
            ? back()->with(['success' => __($status)])
            : back()->withErrors(['errors' => __($status)]);
    }
}
