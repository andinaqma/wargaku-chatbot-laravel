<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Carbon\Carbon;

class VerificationController extends Controller
{
    public function notice()
    {
        return view('pages.auth.verify');
    }

    public function verify(EmailVerificationRequest $request)
    {
        //function ini sudah tidak dipakai
        $request->fulfill();

        return view('pages.auth.verified');
    }

    public function verifyInput()
    {
        // $user = Auth::user();
        // Auth::login($user);
        return view('pages.auth.verify-input-email');
    }

    public function sendVerificationNotification(Request $request)
    {
        // ? unique key for rate limiter
        $key = 'resend-verification-email-' . $request->user()->id;

        // ? check if rate limit exceeded
        if (RateLimiter::tooManyAttempts($key, 1)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors(['errors' => 'Mohon coba lagi dalam ' . $seconds . ' detik.']);
        }

        // ? hit rate limit
        RateLimiter::hit($key, 60);

        // ? send verification email
        $request->user()->sendEmailVerificationNotification();

        return back()->with('success', 'Link verifikasi email telah dikirim!');
    }

    public function sendVerificationNotificationInput(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if(!$user){
            return back()->withErrors(['errors' => 'Email anda belum terdaftar']);
        }
        // ? unique key for rate limiter
        $key = 'resend-verification-email-' . $user->id;

        // // ? check if rate limit exceeded
        // if (RateLimiter::tooManyAttempts($key, 1)) {
        //     $seconds = RateLimiter::availableIn($key);
        //     return back()->withErrors(['errors' => 'Mohon coba lagi dalam ' . $seconds . ' detik.']);
        // }

        // // ? hit rate limit
        // RateLimiter::hit($key, 3600);

        $now = Carbon::now();
        if ($user->kirim_verifikasi_email) {
            $waktu_kirim = Carbon::parse($user->kirim_verifikasi_email);

            if ($now->diffInMinutes($waktu_kirim) < 60) {
                $data['kirim_verifikasi_email_terakhir'] = Carbon::parse($user->kirim_verifikasi_email)->format('d-m-Y H:i:s');
                return back()->withErrors(['errors' => 'Anda sudah mengirim verifikasi email, silakan tunggu 1 jam sebelum mengirim lagi.']);
            }

            $user->kirim_verifikasi_email = $now;
            $user->save();

            $user->sendEmailVerificationNotification();
        }

        // ? send verification email
        $user->kirim_verifikasi_email = $now;
        $user->save();

        $user->sendEmailVerificationNotification();

        return back()->with('success', 'Link verifikasi email telah dikirim!');
    }
}
