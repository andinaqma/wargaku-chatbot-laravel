<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\GuzzleHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Helpers\ResponseMobileHelper;
use App\Models\User;
use App\Services\RegisterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class UpdateUserMedcenMobileController extends Controller
{
    CONST FLAG_WARGA_SURABAYA = 'Kota Surabaya';

    public function index(Request $request)
    {
        // Ambil data dari session yang disimpan saat proses login
        $data = $request->all();
        $statusFromMedcen = $data['status_from_medcen'];
        $profileMedcen = $data['profileMedcen'];
        $userPassword = $data['user_password'];
        if ($profileMedcen['nik'] == false) {
            $editable = true;
        } else {
            $editable = false;
        }
        // Tampilkan form update profil dengan data yang sudah diambil
        return view('pages.auth.update-user-medcen-mobile', compact('statusFromMedcen','profileMedcen','userPassword', 'editable'));
    }

    public function store(RegisterRequest $request, RegisterService $service, User $model)
    {
        // Update data user menggunakan service
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'regex:/^(^08)\d{8,11}$/', 'max:14'],
            'date_of_birth' => ['date'],
            'jenis_kelamin' => ['required', 'string'],
            // 'status' => ['required', 'string', 'in:Active,Inactive,Suspended'],
            // 'is_surabaya' => ['required', 'string', 'in:1,0'],
            'address' => ['required', 'string', 'max:255'],
            'provinsi' => ['required', 'string', 'max:255'],
            'kota_kabupaten' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kelurahan' => ['required', 'string', 'max:255'],
        ]);

        if ($validator->fails()) return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);

        $result = $this->updateMedcenRegister($request->all(), $model);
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

    public function updateMedcenRegister(array $arrayData, $model): array
    {
        $result = $this->store2($arrayData, $model);

        if (!$result['success']) {
            return ['success' => $result['success'], 'message' => 'Registrasi Gagal.'];
        }

        return ['success' => $result['success'], 'message' => 'Registrasi Berhasil.'];
    }

    protected function store2(array $arrayData, $model): array
    {
        try {
            DB::beginTransaction();
            $flagWarga = $arrayData['kota_kabupaten'] === self::FLAG_WARGA_SURABAYA ? true : false;

            $user = $model->create([
                'email' => $arrayData['email'],
                'nik' => $arrayData['nik'],
                'name' => $arrayData['name'],
                'phone' => $arrayData['phone'],
                'date_of_birth' => $arrayData['date_of_birth'],
                'sex' => $arrayData['jenis_kelamin'],
                'password' => $arrayData['password'],
            ]);

            $user->address()->create([
                'address' => $arrayData['address'],
                'provinsi' => $arrayData['provinsi'],
                'kota_kabupaten' => $arrayData['kota_kabupaten'],
                'kecamatan' => $arrayData['kecamatan'],
                'kelurahan' => $arrayData['kelurahan'],
                'is_surabaya' => $flagWarga
            ]);

            $user->assignRole('User');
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
                'data' => []
            ];
        }
    }
}
