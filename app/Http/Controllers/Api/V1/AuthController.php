<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ResponseHelper;
use App\Helpers\ResponseMobileHelper;
use App\Helpers\TokenHelper;
use App\Helpers\TokenMedcen;
use App\Http\Controllers\Controller;
use App\Models\M_event_logout;
use App\Models\ModelHasRoles;
use App\Models\User;
use App\Models\ResUser;
use App\Notifications\WhatsAppNotification;
use App\Services\Mobile\MobileLoginService;
use App\Services\RegisterService;
use Illuminate\Http\Request;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Twilio\Rest\Client;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request, RegisterService $service, User $model)
    {
        // ? menambahkan validasi
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users',
            'nik' => 'required|string|max:16|unique:users',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'password' => 'required|string|min:6',
            'confirm_password' => 'required|same:password',
            'date_of_birth' => 'required|date',
            'jenis_kelamin' => 'required|string',
            'provinsi' => 'required|string|max:255',
            'kota_kabupaten' => 'required|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kelurahan' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        // ? mengecek validasi
        if ($validator->fails()) return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);

        // * menjalankan service
        $result = $service->apiRegister($request->all(), $model);

        // ? mengembalikan respons dengan status dan pesan
        return ResponseMobileHelper::sanitize($result['status'], $result['message'], $result['data'], $result['statusCode']);
    }

    public function login(Request $request, MobileLoginService $service)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Untuk melakukan pengecekan verifikasi email pada db wargaku
        $user = User::leftjoin('model_has_roles', 'model_has_roles.model_id', 'users.id')->where('email', $request->username)->orWhere('nik', $request->username)->first();
        // Kembalikan respon gagal jika validasi gagal
        if ($validator->fails()) {
            return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);
        }

        // Proses login menggunakan MobileLoginService
        $result = $service->login(
            $request->only('username', 'password'),
            'https://api-mc.surabaya.go.id/api/mediacenter/login'
        );

        if ($result['status'] == true) {
            $res_medcen = TokenMedcen::generateTokenMobile($request,'https://api-mc.surabaya.go.id/api/mediacenter/login');
            $tokenMedcen = null;
            $uid = null;
            if ($res_medcen) {
                $tokenMedcen = $res_medcen['access_token'];
                $uid = $res_medcen['uid'];
                $id_instansi = $res_medcen['id_instansi'] ?? null;
            }
            // Update last_login
            if ($result['statusCode'] != 77) {
                $user->last_login = now();
                $user->save();
                $result['statusUpdateLastLogin'] = 'Berhasil';
            }
        }

        $result['role_id'] = isset($user) ? $user->role_id : null;

        if ($user && $user->email_verified_at) {
            $cek_email = true;
        }elseif ($result['statusCode'] == 77) { //beri flag status false jika user ada di medcen tapi ga ada di wargaku
            $cek_email = false;
            $result['status'] = false;
        } else {
            $result['statusCode'] = 403;
            $cek_email = false;
        }

        $data = $result['data'] ?? [];
        $xsrfToken = csrf_token();
        $set_cookie = Cookie::make(
            'XSRF-TOKEN',
            $xsrfToken, // HARUS token CSRF, bukan token OAuth
            60,
            '/',
            '.surabaya.go.id',
            true,  // secure
            false, // httpOnly false agar bisa dibaca oleh JS
            false,
            'Lax'
        );

        return response()->json(
            ResponseMobileHelper::sanitize(
                $result['status'],
                $result['message'],
                $data, // Gunakan null jika 'data' tidak ada
                $result['statusCode'] ?? 200,// StatusCode default jika tidak tersedia
                $result['tokenMedcen'] = $tokenMedcen ?? null,
                $cek_email,
                $result['statusUpdateLastLogin'],
                $result['uid'] = $uid ?? null,
                $result['id_instansi'] = $id_instansi ?? null,
                $result['role_id'] ?? null, 200))->withCookie($set_cookie);
    }

    // Kirim email reset password
    public function forgotPassword(Request $request)
    {
        // Validasi email
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email'
        ]);
        if ($validator->fails()) {
            return ResponseMobileHelper::sanitize(false, 'Email anda tidak valid. Silahkan menghubungi nomor Layanan Media Center 081230257000 untuk dapat dilakukan reset password secara manual.', [], 400);
        }

        // Kirim email reset password
        $status = Password::sendResetLink(
            $request->only('email')
        );
        return $status === Password::RESET_LINK_SENT ? ResponseMobileHelper::sanitize(true, 'Link reset password telah dikirim ke email.', null, 200) : ResponseMobileHelper::sanitize(false, 'Gagal mengirim link reset password.', null, 500);
    }

    // Reset password dengan token
    public function changePassword(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'nik' => 'required|string|regex:/^[0-9]*$/|max:16',
            'suffix' => 'nullable|string', // Suffix opsional tapi harus string jika diisi
            'old_password' => 'required|string',
            'password' => 'required|string|min:12|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).+$/'
        ], [
            'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol.',
        ]);

        if ($validator->fails()) {
            return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);
        }

        // Cari pengguna berdasarkan NIK
        $user = User::where('nik', $request->nik)->first();

        if (!$user) {
            return ResponseMobileHelper::sanitize(false, 'Pengguna tidak ditemukan.', null, 404);
        }

        // Jika terdapat input suffix, perbarui kolom username dengan nik + suffix
        if ($request->filled('suffix')) {
            $user->username = $request->nik . $request->suffix;
        }
        // Verifikasi password lama
        if (!Hash::check($request->old_password, $user->password)) {
            return ResponseMobileHelper::sanitize(false, 'Password lama tidak valid.', null, 400);
        }

        // Cek apakah password baru sama dengan password lama
        if (Hash::check($request->password, $user->password)) {
            return ResponseMobileHelper::sanitize(false, 'Password baru tidak boleh sama dengan password lama.', null, 400);
        }

        // Reset password jika password lama valid
        $user->forceFill([
            'password' => Hash::make($request->password)
        ])->setRememberToken(Str::random(60));

        $user->save();
        $hash_odoo = $this->hashOdoo($request->password);
        $data_where = ['nik' => $user->nik];
        $user_medcen = ResUser::where($data_where)->first();
        if ($user_medcen) {
            DB::table('res_users')
                ->where('nik', $user_medcen->nik)
                ->update(['password' => $hash_odoo]);
        }

        return ResponseMobileHelper::sanitize(true, 'Berhasil mengubah password.', null, 200);
    }

    /**
     * Send a WhatsApp message using Twilio API.
     *
     * @param string $toRecipient The recipient's WhatsApp number in the format "whatsapp:+1234567890".
     * @param string $messageBody The message body to send.
     * @return bool Returns true if the message was sent successfully.
     * @throws \Twilio\Exceptions\TwilioException If there is an error in sending the message.
     */
    public function sendWhatsAppMessage(Request $request,)
    {
        $phone_number = $request->phone_number;
        $messageBody = $request->message;
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $twilio = new Client($sid, $token);
        $toRecipient = 'whatsapp:+' . $phone_number;

        try {
            $message = $twilio->messages->create(
                $toRecipient, // to
                [
                    "from" => "whatsapp:+14155238886",
                    "body" => $messageBody,
                    // Optional: Remove or modify the following lines if you don't use contentSid and contentVariables
                    // "contentSid" => "HX229f5a04fd0510ce1b071852155d3e75",
                    // "contentVariables" => json_encode(["1" => "409173"])
                ]
            );

            return response()->json([
                'status' => true,
                'message' => 'Message sent successfully',
                'data' => $message->sid
            ], 200);
        } catch (\Exception $e) {
            // Handle the exception and return a response with an error message
            return response()->json([
                'status' => false,
                'message' => 'Failed to send WhatsApp message',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function verifEmail(Request $request, RegisterService $service, User $model)
    {
        // ? menambahkan validasi
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        // ? mengecek validasi
        if ($validator->fails()) return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);

        // * menjalankan service
        // ? unique key for rate limiter
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return ResponseMobileHelper::sanitize(false, 'Email anda tidak ditemukan / tidak valid. Silahkan menghubungi nomor Layanan Media Center 081230257000 untuk dapat dilakukan reset password secara manual', [], 404);
        }
        $key = 'resend-verification-email-' . $user->id;

        //cek jika active
        if ($user->email_verified_at) {
            return ResponseMobileHelper::sanitize(false, 'Halaman ini tidak berlaku, email sudah terverifikasi', [], 404);
        }
        // ? check if rate limit exceeded
        // if (RateLimiter::tooManyAttempts($key, 1)) {
        //     $seconds = RateLimiter::availableIn($key);
        //     return ResponseMobileHelper::sanitize(false, 'Mohon coba lagi dalam ' . $seconds . ' detik.', [], 400);
        // }

        // // ? hit rate limit
        // RateLimiter::hit($key, 60);

        //cek batas waktu kirim email
        $now = Carbon::now();
        if ($user->kirim_verifikasi_email) {
            $waktu_kirim = Carbon::parse($user->kirim_verifikasi_email);

            if ($now->diffInMinutes($waktu_kirim) < 60) {
                $data['kirim_verifikasi_email_terakhir'] = Carbon::parse($user->kirim_verifikasi_email)->format('d-m-Y H:i:s');
                return ResponseMobileHelper::sanitize(false, 'Anda sudah mengirim verifikasi email, silakan tunggu 1 jam sebelum mengirim lagi.', $data, 429);
            }

            $user->kirim_verifikasi_email = $now;
            $user->save();

            $user->sendEmailVerificationNotification();

            return ResponseMobileHelper::sanitize(true, 'Link verifikasi email telah dikirim!', [], 200);
        }

        // // ? send verification email
        $user->kirim_verifikasi_email = $now;
        $user->save();

        $user->sendEmailVerificationNotification();

        return ResponseMobileHelper::sanitize(true, 'Link verifikasi email telah dikirim!', [], 200);
    }

    public function updateUser(Request $request, RegisterService $service, User $model)
    {
         // Update data user menggunakan service
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^(^08)\d{8,11}$/', 'max:14'],
            // 'date_of_birth' => ['date'],
            // 'jenis_kelamin' => ['required', 'string'],
            // 'status' => ['required', 'string', 'in:Active,Inactive,Suspended'],
            // 'is_surabaya' => ['required', 'string', 'in:1,0'],
            'address' => ['required', 'string', 'max:255'],
            'provinsi' => ['required', 'string', 'max:255'],
            'kota_kabupaten' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kelurahan' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:12', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).+$/'],
        ]);

        if ($validator->fails()) return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);

        $result = $this->updateMedcenRegister($request->all(), $service, $model);
        // Jika update gagal, kembali ke form dengan pesan error
        if (!$result['success']) {
            // return redirect()
            //     ->back()
            //     ->with('error', 'Registrasi Gagal');
            return ResponseMobileHelper::sanitize(
                false,
                'Registrasi Gagal',
                [],
                400);
        }

        // Redirect ke halaman login dengan pesan sukses
        // return redirect()
        //     ->route('login')
        //     ->with('success', 'User sudah diupdate. Silahkan login kembali.');
        return ResponseMobileHelper::sanitize(
                true,
                'Registrasi Berhasil',
                [],
                200
        );
    }

    public function updateMedcenRegister(array $arrayData, $service, $model): array
    {
        $result = $this->store2($arrayData, $service, $model);

        if (!$result['success']) {
            return ['success' => $result['success'], 'message' => 'Registrasi Gagal, '.$result['message']];
        }

        return ['success' => $result['success'], 'message' => 'Registrasi Berhasil.'];
    }

    protected function store2(array $arrayData, $service, $model): array
    {
        try {
            DB::beginTransaction();
            // $flagWarga = $arrayData['kota_kabupaten'] === self::FLAG_WARGA_SURABAYA ? true : false;
            $cek_nik = $service->cekNIK($arrayData['nik']);
            $is_surabaya = $cek_nik['status'] ? true : false;

            $user = $model->create([
                'email' => $arrayData['email'],
                'nik' => $arrayData['nik'],
                'name' => $arrayData['name'],
                'phone' => $arrayData['phone'],
                'date_of_birth' => $cek_nik ? $cek_nik['result']['tgl_lahir'] : null,
                'sex' => $arrayData['sex'],
                'password' => $arrayData['password'],
            ]);

            $user->address()->create([
                'address' => $arrayData['address'],
                'provinsi' => $arrayData['provinsi'],
                'kota_kabupaten' => $arrayData['kota_kabupaten'],
                'kecamatan' => $arrayData['kecamatan'],
                'kelurahan' => $arrayData['kelurahan'],
                'is_surabaya' => $is_surabaya
            ]);

            $user->assignRole('User');

            $hash_odoo = $this->hashOdoo($arrayData['password']);
            $user_medcen = ResUser::where('nik', $arrayData['nik'])->first();

            if ($user_medcen) {
                DB::table('res_users')
                    ->where('nik', $user_medcen->nik)
                    ->update(['password' => $hash_odoo]);
            }

            DB::commit();

            unset($user->id);

            return [
                'success' => true,
                'data' => $user
            ];
        } catch (\Throwable $th) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => $th,
                'data' => []
            ];
        }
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

    public function ssoLogin(Request $request, User $model)
    {
        $userId = auth()->user()->id;
        $url_auth = $request->get('url_auth');
        try {
            $user   = User::findOrFail($userId); // Ambil instance model
            // auth()->loginById($userId);
            Auth::guard('web')->login($user);    // Baru login di guard web
            return redirect($url_auth);
        } catch (\Throwable $th) {
            return ResponseMobileHelper::sanitize(false, $th->getMessage(), [], 500);
        }
    }

}
