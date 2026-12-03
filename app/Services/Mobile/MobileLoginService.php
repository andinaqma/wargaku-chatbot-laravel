<?php

namespace App\Services\Mobile;

use App\Helpers\GuzzleHelper;
use App\Helpers\InputHelper;
use App\Helpers\RateLimiterHelper;
use App\Helpers\ResponseMobileHelper;
use App\Helpers\TokenHelper; // Import TokenHelper
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class MobileLoginService
{

    public function login(array $arrayData, string $medcenUrl): array
    {
        if (!$this->validateCredentials($arrayData)) {
            return ['success' => false, 'message' => 'NIK dan password harus diisi.'];
        }

        $username = $arrayData['username'];
        $password = $arrayData['password'];
        $type = InputHelper::checkInputType($username);
        $key = $this->rateLimitKey($username);

        RateLimiterHelper::checkRateLimit($key, 3, 1);

        $user = match ($type) {
            'nik' => User::where('username', $username)->orWhere('nik', $username)->first(),
            'email' => User::where('email', $username)->first(),
        };

        if ($user && Hash::check($password, $user->password)) {
            RateLimiterHelper::clearRateLimit($key);
            // $tokenResponse = TokenHelper::generateToken($username, $password);
            $token = $user->createToken('passportToken')->accessToken;
            // Ambil token CSRF yang akan dikirim sebagai cookie
            // $request->session()->regenerate(); // penting agar laravel_session baru dibuat

            return ResponseMobileHelper::sanitize(true, 'Login Berhasil', ['access_token' => $token], 200);
            // return $tokenResponse['status']
            //     ? ResponseMobileHelper::sanitize(true, 'Login Berhasil', $tokenResponse['data'], 200)
            //     : ResponseMobileHelper::sanitize(false, $tokenResponse['message'], [], 400);
        }
        // else{
        //     return ResponseMobileHelper::sanitize(false, 'Password salah!', [], 400);
        // }



        // Kalau bukan NIK dan user tidak ditemukan atau password salah, arahkan ke authMedcen
        if ($type !== 'nik') {
            $arrayData['email'] = $username;
            unset($arrayData['username']);
            $data = $this->authMedcen($arrayData, $medcenUrl);
            if ($data['status']) {
                $data = array_merge($data, ['email' => $arrayData['email']]);
                $data = array_merge($data, ['password' => $arrayData['password']]);
            }
            return $data;
        }

        // Jika NIK dan gagal login, hit rate limiter
        RateLimiterHelper::hitRateLimit($key);
        return ResponseMobileHelper::sanitize(false, 'NIK atau password salah', [], 400);
    }


    protected function authMedcen(array $arrayData, string $url): array
    {
        // Validasi URL endpoint
        if (!$url) {
            return ['success' => false, 'message' => 'Invalid URL.'];
        }

        // Inisialisasi rate limiting berdasarkan email user
        $key = $this->rateLimitKey($arrayData['email']);

        // Cek batasan rate limit (max 3 percobaan dalam 1 menit)
        RateLimiterHelper::checkRateLimit($key, 3, 1);
        // Lakukan request autentikasi ke Media Center
        $guzzleHelper = new GuzzleHelper();
        $response = $guzzleHelper->post($url, [
            'user' => $arrayData['email'],
            'password' => $arrayData['password']
        ]);
        // Proses response dari Media Center
        if (!$response['status']) {
            // Catat percobaan gagal ke rate limiter
            RateLimiterHelper::hitRateLimit($key);
            return ResponseMobileHelper::sanitize(false, $response['message'], [], 400);
        }
        // Reset rate limit jika autentikasi berhasil
        RateLimiterHelper::clearRateLimit($key);

        // Proses redirect setelah autentikasi berhasil
        return $this->redirectCheck($response, $arrayData);
    }

    protected function redirectCheck(array $resBody, array $arrayData): array
    {
        // Validasi response Media Center
        if (!$resBody['status']) {
            return [
                'success' => false,
                'message' => 'Email atau password Media Center salah.'
            ];
        }

        // Cek keberadaan user di database lokal
        $userData = User::where('email', $arrayData['email'])->first();
        // Proses untuk user yang belum terdaftar
        if (!$userData) {
            // Simpan data sementara di session untuk proses registrasi
            $datas = [
                'status_from_medcen' => true,
                'res_body' => $resBody,
                'user_password' => $arrayData['password'],
            ];

            $guzzleHelper = new GuzzleHelper();
            $profileMedcen = $guzzleHelper->get('https://api-mc.surabaya.go.id/api/mediacenter/profile', [], ['token' => $datas['res_body']['access_token']]);
            $datas =[
                'profileMedcen' => $profileMedcen['result'],
                'status_from_medcen' => true,
                'res_body' => $profileMedcen['result'],
                'user_password' => $arrayData['password'],
            ];
            // $profileMedcen = array_merge($profileMedcen, $datas);
            $queryString = http_build_query($datas);

            return ResponseMobileHelper::sanitize(true, 'redirect to webview', 'https://wargaku.surabaya.go.id/update-user-media-center-mobile/?' . $queryString,  77);
            // return ResponseMobileHelper::sanitize(true, 'redirect to webview', 'http://10.255.240.156/wargaku/public/update-user-media-center-mobile/?' . $queryString,  77);
        }

        return ResponseMobileHelper::sanitize(true, 'Login Berhasil', [], 200);
    }

    protected function validateCredentials(array $arrayData): bool
    {
        return !empty($arrayData['username']) && !empty($arrayData['password']);
    }

    protected function rateLimitKey(string $nik): string
    {
        return 'login-attempts:' . strtolower($nik);
    }
}
