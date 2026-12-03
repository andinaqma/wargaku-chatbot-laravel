<?php

namespace App\Http\Controllers\Api\v1;

use App\Helpers\ResponseHelper;
use App\Helpers\ResponseMobileHelper;
use App\Helpers\TokenHelper;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\M_event_logout;
use App\Models\T_bookmark;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\ResUser;
use App\Models\Application;
use App\Models\ApplicationCategory;

class UserController extends Controller
{
    //
    public function index(User $model)
    {
        try {
            $userId = auth()->user()->id;
            // $userData = $model->find($userId)->load('address')->with('role');
            $userData = $model->with(['address', 'role'])->find($userId);
            $event = M_event_logout::select('id_m_event_logout', 'nama_event_logout', 'jumlah_waktu_durasi')->where('status_event_logout', true)->get();

            // Gabungkan user + event jadi satu array
            $data = $userData->toArray(); // convert model ke array
            $data['event_logout'] = $event; // tambahkan data baru

            return ResponseMobileHelper::sanitize(true, 'Berhasil mendapatkan user yang login.', $data, 200);
        } catch (\Throwable $th) {
            return ResponseMobileHelper::sanitize(false, $th->getMessage(), [], 500);
        }
    }

    public function updateUser(Request $request)
    {
        $user = $request->user();
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^(^08)\d{8,11}$/', 'max:14'],
            'date_of_birth' => ['required', 'date'],
            'sex' => ['required', 'string'],
            'status' => ['required', 'string', 'in:Active,Inactive,Suspended'],
            'is_surabaya' => ['required', 'string', 'in:1,0'],
            'address' => ['required', 'string', 'max:255'],
            'provinsi' => ['required', 'string', 'max:255'],
            'kota_kabupaten' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kelurahan' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:12', 'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d]).+$/'],
        ]);

        if ($validator->fails()) return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);
        try {
            DB::beginTransaction();

            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'nik' => $request->nik,
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
                'sex' => $request->sex,
                'status' => $request->status,
                'password' =>  Hash::make($request->password)
            ]);

            $user->address()->update([
                'is_surabaya' => $request->is_surabaya === '1' ? true : false,
                'address' => $request->address,
                'provinsi' => $request->provinsi,
                'kota_kabupaten' => $request->kota_kabupaten,
                'kecamatan' => $request->kecamatan,
                'kelurahan' => $request->kelurahan,
            ]);

            $hash_odoo = $this->hashOdoo($request->password);
            $user_medcen = ResUser::where('nik', $request->nik)->first();

            if ($user_medcen) {
                DB::table('res_users')
                    ->where('nik', $user_medcen->nik)
                    ->update(['password' => $hash_odoo]);
            }

            DB::commit();
            return ResponseMobileHelper::sanitize(true, 'Berhasil merubah data user ' . $user->name . '.', [], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseMobileHelper::sanitize(false, $th->getMessage(), [], 500);
        }
    }

    public function setBookmark(Request $request)
    {
        $user = $request->user();
        $id_user = $user->id;
        $validator = Validator::make($request->all(), [
            'application_id' => ['nullable'],
        ]);

        // if ($validator->fails()) return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);

        $application_id = $request->application_id;
        // Find the current maximum order value for the user
        if (!isset($application_id)) { //jika tidak ada application id munculkan listnya
            $applications = Application::whereHas('t_bookmark', function ($query) use ($id_user) {
                $query->where(['id_user' => $id_user, 'favorite' => true]);
            })
                ->with(['t_bookmark' => function ($query) use ($id_user) {
                    $query->where(['id_user' => $id_user, 'favorite' => true]);
                }, 'applicationCategory'])
                // ->where(function ($query) use ($search) {
                //     if ($search !== '') {
                //         $query->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                //             ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"]);
                //     }
                // })
                ->orderBy('name', 'asc')
                ->get();

            return ResponseMobileHelper::sanitize(true, 'data ditemukan', $applications, 200);
    
        }else{
            $maxOrder = T_bookmark::where('id_user', $user->id)->max('order');

            // Check if the bookmark already exists
            $bookmark = T_bookmark::where('id_user', $user->id)
                ->where('id_applications', $application_id)
                ->first();
    
            $message = 'Berhasil rebookmark aplikasi';
            if ($bookmark) {
                $check = 'f';
                if (!$bookmark->favorite) {
                    $check = 't';
                    $message = 'Berhasil bookmark aplikasi';
                }
                // If favorite is true, update it to false
                $bookmark->favorite = $check;
                $bookmark->updated_at = now();
                $bookmark->save();
            } else {
                // Create a new bookmark
                $data = [
                    'id_user' => $user->id,
                    'id_applications' => $application_id,
                    'favorite' => 1,
                    'order' => $maxOrder + 1, // Increment the order value
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                T_bookmark::create($data);
            }
    
            return ResponseMobileHelper::sanitize(true, $message, [], 200);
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
}
