<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ResUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;

class AccountSettingController extends Controller
{
    public function index()
    {
        $loggedUser = auth()->user() ?? session('user');
        $user = $loggedUser->load('address');

        // ? check role
        $user->role_name = $loggedUser->getRoleNames();

        return view('pages.dashboard.account', compact('user'));
    }

    public function update(Request $request, User $account)
    {
        $validator = Validator::make($request->all(), [
            'suffix' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date'],
            'sex' => ['required', 'string'],
            'password' => ['nullable', 'string', 'min:8'],
            'provinsi' => ['required', 'string', 'max:255'],
            'kota_kabupaten' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kelurahan' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
        ]);

        if ($request->ajax()) {
            if ($validator->fails()) return response()->json(['errors' => $validator->errors()->all()], 422);
        }
        if ($validator->fails()) return back()->withErrors($validator)->withInput();


        try {
            DB::beginTransaction();

            $account->update([
                'username' => $request->suffix ? ($account->nik . $request->suffix) : null,
                'name' => $request->name,
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
                'sex' => $request->sex,
                'password' => $request->password ? $request->password : $account->password
            ]);

            $account->address()->update([
                'provinsi' => $request->provinsi,
                'kota_kabupaten' => $request->kota_kabupaten,
                'kecamatan' => $request->kecamatan,
                'kelurahan' => $request->kelurahan,
                'address' => $request->address
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Data akun anda berhasil diperbarui!']);
            }
            return back()->with('success', 'Data akun anda berhasil diperbarui!');
        } catch (\Throwable $th) {
            //throw $th;

            DB::rollBack();

            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Data akun anda gagal diperbarui!']);
            }
            return back()->with('error', 'Data akun anda gagal diperbarui!');
        }
    }

    public function update_v2(Request $request)
    {
        $id = Auth::user()->id;
        $account = User::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'suffix' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            // 'date_of_birth' => ['required', 'date'],
            // 'sex' => ['required', 'string'],
            'password' => ['nullable', 'string', 'min:8'],
            'provinsi' => ['required', 'string', 'max:255'],
            'kota_kabupaten' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kelurahan' => ['required', 'string', 'max:255'],
            // 'address' => ['required', 'string', 'max:255'],
        ]);

        if ($request->ajax()) {
            if ($validator->fails()) return response()->json(['errors' => $validator->errors()->all()], 422);
        }
        if ($validator->fails()) return back()->withErrors($validator)->withInput();

        $user = Auth::user();

        $name = str_contains($request->name, '*')
            ? $user->name
            : $request->name;
    
        $phone = str_contains($request->phone, '*')
            ? $user->phone
            : $request->phone;


        // try {
            DB::beginTransaction();
            $account->update([
                'username' => $request->suffix ? ($account->nik . $request->suffix) : null,
                'name' => $name,
                'phone' => $phone,
                // 'date_of_birth' => $request->date_of_birth,
                // 'sex' => $request->sex,
                'password' => $request->password ? $request->password : $account->password
            ]);

            $account->address()->update([
                'provinsi' => $request->provinsi,
                'kota_kabupaten' => $request->kota_kabupaten,
                'kecamatan' => $request->kecamatan,
                'kelurahan' => $request->kelurahan,
                // 'address' => $request->address
            ]);

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Data akun anda berhasil diperbarui!']);
            }
            return back()->with('success', 'Data akun anda berhasil diperbarui!');
        // } catch (\Throwable $th) {
        //     //throw $th;

        //     DB::rollBack();

        //     if ($request->ajax()) {
        //         return response()->json(['success' => false, 'message' => 'Data akun anda gagal diperbarui!']);
        //     }
        //     return back()->with('error', 'Data akun anda gagal diperbarui!');
        // }
    }


    public function deleteAccount(Request $request)
    {
        // Ambil data pengguna yang sedang login
        $user = auth()->user();
        $auth = Auth::user();

        // Validasi input
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8',
        ]);

        // Jika validasi gagal, kembalikan respon dengan error
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Cek apakah kata sandi cocok
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Kata sandi yang Anda masukkan salah.',
            ], 401);
        }

        try {
            $user->update([
                'deleted_by' => $auth->id,
            ]);

            // Hapus semua data yang terkait dengan pengguna
            DB::transaction(function () use ($user) {
                $user->delete(); // Hapus akun pengguna
            });

            // Logout setelah penghapusan berhasil
            auth()->logout();

            return response()->json([
                'success' => true,
                'message' => 'Akun Anda berhasil dihapus.',
            ]);
        } catch (\Exception $e) {
            // Tangani error jika penghapusan gagal
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus akun. Silakan coba lagi.',
            ], 500);
        }
    }

    public function changePassword(Request $request)
    {
        $request->validate(
            [
                'old_password' => ['required'],
                'password' => ['required', 'different:old_password'],
                // 'password' => ['required', 'confirmed', 'different:old_password'],
            ],
            [
                'password.different' => 'Password baru tidak boleh sama dengan password lama.',
            ]
        );

        $user = Auth::user();

        // Cek password lama
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Password lama tidak sesuai.'])->withInput();
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        //update odoo medcen
        $hash_odoo = $this->hashOdoo($request->password);
        $user_medcen = ResUser::where('nik', $user->nik)->first();

        if ($user_medcen) {
            DB::table('res_users')
                ->where('nik', $user_medcen->nik)
                ->update(['password' => $hash_odoo]);
        }
        //update odoo medcen

        // Optional: Logout user setelah ganti password
        Auth::logout();
        return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login kembali.');
        // return back()->with('success', 'Password berhasil diubah.');
    }

    public function changePasswordUser(Request $request)
    {
        $request->validate(
            [
                'old_password' => ['required'],
                'password' =>  ['required', 'different:old_password', 'string', 'min:12', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).+$/', 'confirmed'],
                'password_confirmation' =>  ['required'],
                // 'password' => ['required', 'confirmed', 'different:old_password'],
            ],
            [
                'password.different' => 'Password baru tidak boleh sama dengan password lama.',
                'password.regex' => 'Password harus mengandung huruf besar, huruf kecil, angka, dan simbol (misal: !@#$%^&*()_+-=[]{}|;:",.<>?).',
                // 'password_confirmation.confirmed' => 'Konfirmasi kata sandi tidak cocok',
            ]
        );

        $user = Auth::user();

        //Cek password lama
        if (!Hash::check($request->old_password, $user->password)) {
            // return back()->withErrors(['old_password' => 'Password lama tidak sesuai.'])->withInput();
            return response()->json([
                'success' => false,
                'message' => 'Password lama tidak sesuai..',
            ]);
        }else{
            $user->password = Hash::make($request->password);
            DB::beginTransaction();
            try {
                $user->save();

                $hash_odoo = $this->hashOdoo($request->password);

                //kondisi lama ketika field login di tabel ResUser berisi email / nik
                // $data_where = ['nik' => $user->email];
                // if (filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                //     $data_where = ['login' => $user->email];
                //     $data_where = ['nik' => $user->email];
                // }

                //karena nik pada tabel res_users unik, tidak ada yang kembar maka dijadikan acuan, sedangkan untuk kolom login setelah dilakukan pengecekan banyak data yang sama isinya, jadi tidak bisa digunakan sebagai acuan
                $user_medcen = ResUser::where('nik', $user->nik)->first();

                if ($user_medcen) {
                    DB::table('res_users')
                        ->where('nik', $user_medcen->nik)
                        ->update(['password' => $hash_odoo]);
                }

                //SIMPAN KE MEDCEN
                // $token = session()->get('medcen_token');
                // $response = Http::withHeaders([
                //     'token' => $token,
                //     'Cookie' => 'laravel_session=ZIgklsjo7WXBiNHpnSyKXJLtVmuc37kFEPmlV8VS',
                // ])->asMultipart()->post('https://api-mc.surabaya.go.id/api/mediacenter/gantipassword', [
                //     ['name' => 'new_password', 'contents' => $request->input('password')],
                //     ['name' => 'confirm_password', 'contents' => $request->input('password_confirmation')],
                //     ['name' => 'old_password', 'contents' => $request->input('old_password')],
                // ]);

                // $data = $response->json();
                // if ($data['status']) {
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'message' => 'Ubah Password berhasil diperbarui.',
                    ]);
                // }else{
                //     return response()->json([
                //         'status' => false,
                //         'message' => $data['message']
                //     ]);
                // }


                //SIMPAN KE MEDCEN

                // Optional: Logout user setelah ganti password
                // Auth::logout();
                // return redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan login kembali.');
                // return back()->with('success', 'Password berhasil diubah.');

            } catch (\Exception $e) {
                DB::rollBack();

                $errors = $e instanceof \Illuminate\Validation\ValidationException
                    ? implode("\n", $e->validator->errors()->all())
                    : $e->getMessage();

                return response()->json([
                    'status' => false,
                    'message' => 'Error: ' . $errors
                ]);
            }
        }
        // dd('sukses');

        // Update password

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
