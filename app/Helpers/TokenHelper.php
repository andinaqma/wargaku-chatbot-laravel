<?php

namespace App\Helpers;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TokenHelper
{
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Mengambil access token menggunakan NIK dan password.
     *
     * @param string $nik Nomor Induk Kependudukan
     * @param string $password Kata sandi pengguna
     * @return array
     */
    public static function generateToken(string $nik, string $password): array
    {
        // Mengirim permintaan untuk mendapatkan token
        $response = Http::post(env('APP_URL') . '/oauth/token', [
            'grant_type' => 'password',
            'client_id' => env('PASSPORT_PERSONAL_ACCESS_CLIENT_ID'),
            'client_secret' => env('PASSPORT_PERSONAL_ACCESS_CLIENT_SECRET'),
            'username' => $nik, // menggunakan NIK sebagai username
            'password' => $password,
            'scope' => '',
        ]);
        // Memeriksa apakah permintaan berhasil
        if ($response->successful()) {
            return ResponseMobileHelper::sanitize(true, 'Berhasil', $response->json(), 200);
        }

        Log::error('Token request failed: ' . $response->body());

        return ResponseMobileHelper::sanitize(false, 'Gagal mendapatkan token.', $response->json(), 400);
    }

    public static function authenticate($request, $redirectTo)
    {
        if ($request->mobile_token && !Auth::check()) {
            $response = Http::withHeaders([
                "Accept" => "application/json",
                "Authorization" => "Bearer " . $request->mobile_token
            ])->get("https://wargaku.surabaya.go.id/api/v1/user");
            // ])->get("http://10.255.240.156/wargaku/public/api/v1/user");

            $access = $response->json();

            Log::info('Received token: ' . $request->mobile_token);
            Log::info('API response: ' . json_encode($access));

            if (isset($access['data'])) {
                $user = User::find($access['data']['id']);

                if ($user) {
                    Auth::login($user);
                    $UDetail = User::find(Auth::id());

                    if (!$UDetail->status) {
                        return redirect()->route('403');
                    }

                    $request->session()->regenerate();

                    $app_url = $request->app_url ?? $redirectTo;
                    return redirect()->away($app_url);
                } else {
                    return redirect()->route('403');
                }
            } else {
                return redirect()->route('403');
            }
        }

        return null;
    }
}
