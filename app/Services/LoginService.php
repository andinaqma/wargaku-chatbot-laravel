<?php

namespace App\Services;

use App\Helpers\GuzzleHelper;
use App\Helpers\InputHelper;
use App\Helpers\RateLimiterHelper;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginService
{
    public function login(array $arrayData, string $medcenUrl): array
    {
        // Validasi input
        if (empty($arrayData['username']) || empty($arrayData['password'])) {
            return ['success' => false, 'message' => 'Email/NIK dan password harus diisi.'];
        }

        // Tentukan tipe input (email atau NIK)
        $type = InputHelper::checkInputType($arrayData['username']);
        if (!in_array($type, ['email', 'nik'])) {
            return ['success' => false, 'message' => 'Tipe data tidak valid.'];
        }

        // Cek batas percobaan login (rate limit)
        $rateLimitKey = $this->rateLimitKey($arrayData['username']);
        if (RateLimiterHelper::checkRateLimit($rateLimitKey)) {
            return ['success' => false, 'message' => 'Terlalu banyak percobaan login. Silakan coba lagi nanti.'];
        }

        // Tentukan user dan kredensial berdasarkan tipe input
        $user = $this->getUserByType($type, $arrayData['username']);
        $credentials = $this->getCredentials($type, $user, $arrayData);

        // Autentikasi user
        if ($user && Auth::attempt($credentials)) {
            // ✅ Cek verifikasi email
            if ($user && $user->email_verified_at == null) {
                Auth::logout();
                return [
                    'success' => false,
                    'status' => 'unverified',
                    'message' => 'Email Anda belum diverifikasi. Silakan cek email Anda untuk verifikasi.'
                ];
            }

            session()->regenerate(); // Regenerasi sesi setelah login berhasil
            RateLimiterHelper::clearRateLimit($rateLimitKey); // Reset rate limit
            return ['success' => true, 'redirect' => $this->getRedirectRoute()];
        }

        // Jika tipe input adalah email, coba autentikasi melalui Medcen
        if ($type === 'email') {
            //ccek di wargaku dulu
            $user = User::where('email', $arrayData['username'])->first();
            if ($user) { // CEK DI DB WARGAKU DULU

                if (!$user->email_verified_at) {
                    // return back()->withInput()->with('unverified_email', 'Email Anda belum diverifikasi. Silakan cek email Anda untuk verifikasi.');
                    return [
                        'success' => false,
                        'status' => 'unverified',
                        'message' => 'Email Anda belum diverifikasi. Silakan cek email Anda untuk verifikasi.'
                    ];
                }

                if (Hash::check($arrayData['password'], $user->password)) {
                    // Password cocok
                    return ['success' => true, 'redirect' => $this->getRedirectRoute()];
                }else{
                    return ['success' => false, 'message' => 'Username atau Password salah.'];
                }

            }else{
                $arrayData['email'] = $arrayData['username']; //cek
                unset($arrayData['username']); // Hapus "username" setelah mengubah menjadi "email"
                return $this->authMedcen($arrayData, $medcenUrl);
            }
        }

        // Jika autentikasi gagal
        RateLimiterHelper::hitRateLimit($rateLimitKey);
        return [
            'success' => false,
            'message' => $type === 'email' ? 'Email atau password salah.' : 'NIK atau password salah.'
        ];
    }

    private function getUserByType(string $type, string $username): ?User
    {
        if ($type === 'email') {
            return User::where('email', $username)->first();
        }

        return User::where('username', $username)
            ->orWhere('nik', $username)
            ->first();
    }

    private function getCredentials(string $type, ?User $user, array $arrayData): array
    {
        if ($type === 'email') {
            return ['email' => $arrayData['username'], 'password' => $arrayData['password']];
        }

        return [
            $user && !empty($user->username) ? 'username' : 'nik' => $arrayData['username'],
            'password' => $arrayData['password']
        ];
    }

    private function getRedirectRoute(): string
    {
        return Auth::user()->hasRole(['Admin', 'Asisten','OPD']) ? 'dashboard.index' : 'landing.index';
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
            // return ['success' => false, 'message' => $response['message'] . '<br>Lakukan reset password di Media Center'];
            // return ['success' => false, 'message' => 'Username atau password salah.<br>
            // Akun Anda terdaftar di Media Center, namun belum terdaftar di Wargaku.<br>
            // Silakan reset password melalui Media Center.'];
            return ['success' => false, 'message' => 'Username atau password salah.<br>'];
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
                'message' => 'Email atau password Media Center salah. Lakukan Reset Password di Media Center!.'
            ];
        }

        // Cek keberadaan user di database lokal
        $userData = User::where('email', $arrayData['email'])->first();
        // Proses untuk user yang belum terdaftar
        if (!$userData) {
            // Simpan data sementara di session untuk proses registrasi
            session()->put([
                'status_from_medcen' => true,
                'res_body' => $resBody,
                'user_password' => $arrayData['password']
            ]);

            return [
                'success' => true,
                'redirect' => 'update.user.media-center'
            ];
        }

        // Proses untuk user yang sudah terdaftar
        Auth::login($userData);

        return [
            'success' => true,
            'redirect' => 'landing.index'
        ];
    }

    protected function validateCredentials(array $arrayData): bool
    {
        return !empty($arrayData['username']) && !empty($arrayData['password']);
    }

    protected function rateLimitKey(string $username): string
    {
        return 'login-attempts:' . strtolower($username);
    }
}
