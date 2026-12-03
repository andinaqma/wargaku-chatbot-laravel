<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\GuzzleHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\ResUser;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ResetPasswordController extends Controller
{
    /**
     * Tampilkan form reset password.
     */
    public function showResetForm(Request $request, $token = null)
    {
        return view('pages.auth.reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    /**
     * Proses reset password.
     */
    public function reset(Request $request)
    {
        // ! validasi input
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email|exists:users',
            'password' => 'required|string|min:12|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).+$/|confirmed',
            'password_confirmation' => 'required',
        ], [
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol (misal: !@#$%^&*()_+-=[]{}|;:",.<>?).',
        ]);

        // ! jika validasi gagal
        if ($validator->fails()) return back()->withErrors($validator)->withInput();

        // ? reset password
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();

            }
        );

        $hash_odoo = $this->hashOdoo($request->password);
        // dd($request->all());
        $user = User::where('email',  $request->email)->first();

        //kondisi lama ketika field login di tabel ResUser berisi email / nik
        // $data_where = ['nik' => $request->email];
        // if (filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
        //     $data_where = ['login' => $request->email];
        // }
        // $user_medcen = ResUser::where($data_where)->first();
        // if ($user_medcen) {
        //     DB::table('res_users')
        //         ->where('login', $user_medcen->login)
        //         ->update(['password' => $hash_odoo]);
        // }
        //karena nik pada tabel res_users unik, tidak ada yang kembar maka dijadikan acuan, sedangkan untuk kolom login setelah dilakukan pengecekan banyak data yang sama isinya, jadi tidak bisa digunakan sebagai acuan
        $user_medcen = ResUser::where('nik', $user->nik)->first();

        if ($user_medcen) {
            DB::table('res_users')
                ->where('nik', $user_medcen->nik)
                ->update(['password' => $hash_odoo]);
        }

        // ? getter user
        // $user = User::where('email', $request->email)->first();

        // ! jika user tidak ditemukan
        // if (!$user) return back()->withErrors(['email' => 'Email tidak ditemukan.']);

        // $guzzle = new GuzzleHelper();

        // $bodyLogin = $guzzle->post('https://api-mc.surabaya.go.id/api/mediacenter/login', [
        //     'user' => $request->email,
        //     'password' => $request->password,
        // ]);

        // if (!$bodyLogin['status']) return back()->withErrors(['email' => $bodyLogin['message']]);

        // $params = [
        //     'params' => [
        //         'old_password' => $request->password,
        //         'new_password' => $request->password,
        //         'confirm_password' => $request->password_confirmation
        //     ]
        // ];
        // $bodyUbahPassword = Http::withHeaders([
        //     'access-token' => $bodyLogin['access_token']
        // ])->post('https://mediacenter.surabaya.go.id/api/gantipassword', $params);
        // $bodyUbahPassword = json_decode($bodyUbahPassword, true);

        // if (!$bodyUbahPassword['result']['status']) return back()->withErrors(['email' => $bodyUbahPassword['result']['message']]);

        // ? periksa status dan kembalikan respons
        return $status == Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    public function hashOdoo($plainPassword)
    {
        $iterations = 25000;

        // Salt raw binary (12–16 bytes sesuai Odoo)
        $saltBytes = random_bytes(16);

        // Salt encoded base64 (standar base64, Odoo tidak ubah salt-nya)
        $salt_b64 = base64_encode($saltBytes);

        // Generate binary hash
        $hash = hash_pbkdf2('sha512', $plainPassword, $saltBytes, $iterations, 64, true);

        // Hash base64 (dengan format Odoo: + → ., tanpa padding)
        $hash_b64 = rtrim(strtr(base64_encode($hash), '+', '.'), '=');

        // Gabungkan hasil sesuai format Odoo
        $odooHash = '$pbkdf2-sha512$' . $iterations . '$' . $salt_b64 . '$' . $hash_b64;

        return $odooHash;
    }
}
