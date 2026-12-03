<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ResUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
    public function index()
    {
        return view('pages.dashboard.admin.users');
    }

    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'nik' => [
                'required',
                'string',
                'max:16',
            ],
            'phone' => ['required', 'string', 'regex:/^(^08)\d{8,11}$/', 'max:14'],
            'date_of_birth' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'string'],
            'status' => ['required', 'string', 'in:Active,Inactive,Suspended'],
            'is_surabaya' => ['required', 'string', 'in:1,0'],
            'address' => ['required', 'string', 'max:255'],
            'provinsi' => ['required', 'string', 'max:255'],
            'kota_kabupaten' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kelurahan' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) return back()->withErrors($validator)->withInput();


        try {
            DB::beginTransaction();

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'nik' => $request->nik,
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
                'jenis_kelamin' => $request->jenis_kelamin,
                'status' => $request->status,
            ]);

            $user->address()->update([
                'is_surabaya' => $request->is_surabaya === '1' ? true : false,
                'address' => $request->address,
                'provinsi' => $request->provinsi,
                'kota_kabupaten' => $request->kota_kabupaten,
                'kecamatan' => $request->kecamatan,
                'kelurahan' => $request->kelurahan,
            ]);

            // Pastikan roles adalah array
            $roleIds = is_array($request->input('roles')) ? $request->input('roles') : explode(',', $request->input('roles'));

            // Mengubah string menjadi integer
            $roleIds = array_map('intval', $roleIds);

            // Sinkronisasi roles ke user
            $user->syncRoles(Role::whereIn('id', $roleIds)->get());

            DB::commit();
            return redirect()->back()->with('success', 'User sudah diupdate');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', 'User gagal diupdate');
        }
    }

    public function destroy($id)
    {
        $auth = Auth::user();
        $user = User::find($id);
        $user->update([
            'deleted_by' => $auth->id,
        ]);
        $user->address()->delete();
        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus');
    }

    public function verify($id)
    {
        $user = User::find($id);
        $user->update([
            'email_verified_at' => now(),
        ]);

        $user->sendUserWasVerifiedNotification();

        return redirect()->back()->with('success', 'User sudah diverifikasi');
    }

    public function resetPassword($id)
    {
        $user = User::find($id);

        //fungsi untuk random password
        // $password = str()->random(8);
        $password = 'SurabayaMakmur@2025';
        $hash_odoo = $this->hashOdoo($password);

        $user_medcen = ResUser::where('nik', $user->nik)->first();

        $user->update([
            'password' => bcrypt($password),
        ]);

        if ($user_medcen) {
            DB::table('res_users')
                ->where('nik', $user_medcen->nik)
                ->update(['password' => $hash_odoo]);
        }

        $user->sendPasswordWasReset($password);

        return redirect()->back()->with('success', 'Password sudah direset');
    }

    public function getRoles(Request $request)
    {
        $roles = Role::where('deleted_at', null)->get();
        $user = User::find($request->id);
        $userRoles = $user ? $user->getRoleNames() : [];

        return response()->json([
            'success' => true,
            'roles' => $roles,
            'userRoles' => $userRoles,
        ]);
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
