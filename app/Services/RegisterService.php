<?php

namespace App\Services;

use App\Helpers\GuzzleHelper;
use App\Models\M_kecamatan;
use App\Models\M_kelurahan;
use App\Models\ResUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use GuzzleHttp\Client;

class RegisterService
{
    CONST FLAG_WARGA_SURABAYA = 'Kota Surabaya';

    public function webRegister(array $arrayData, $model): array
    {
        // ? validasi kredensial
        $requestMediaCenter = $this->dataRegionMediaCenter($arrayData);
        // $store = $this->store($arrayData, $model);
        $storeByMediaCenter = $this->storeByMediaCenter($requestMediaCenter, 'https://api-mc.surabaya.go.id/api/mediacenter/register');
        // ? response berdasarkan balikan api mc middleware
        return ['success' => $storeByMediaCenter['status'], 'message' => $storeByMediaCenter['message']];
        // return ['success' => true, 'message' => 'Registrasi Berhasil'];
    }

    public function apiRegister(array $arrayData, $model): array
    {
        // ? anda bisa melakukan validasi tambahan di sini jika diperlukan
        $result = $this->store($arrayData, $model);

        // ! response jika registrasi gagal
        if (!$result['success']) {
           /*  return [
                'status' => 400,
                'message' => 'Registrasi Gagal.',
                'data' => $result['data'],
            ]; */
            return [
                'status' => true,
                'message' => 'Registrasi Gagal.',
                'data' => [],
                'statusCode' => 400
            ];
        }

        // ? response jika registrasi sukses
        /* return [
            'status' => 201,
            'message' => 'Registrasi Berhasil.',
            'data' => $result['data'],
        ]; */
        return [
            'status' => true,
            'message' => 'Registrasi Berhasil.',
            'data' => $result['data'],
            'statusCode' => 201,
        ];
    }

    public function updateMedcenRegister(array $arrayData, $model): array
    {
        $result = $this->store($arrayData, $model);

        if (!$result['success']) {
            return ['success' => $result['success'], 'message' => 'Registrasi Gagal.'];
        }

        return ['success' => $result['success'], 'message' => 'Registrasi Berhasil.'];
    }

    protected function store(array $arrayData, $model): array
    {
        // dd($arrayData['nik']);
        try {
            DB::beginTransaction();
            $flagWarga = $arrayData['kota_kabupaten'] === self::FLAG_WARGA_SURABAYA ? true : false;
            $user = $model->create([
                'email' => $arrayData['email'],
                'nik' => $arrayData['nik'],
                'name' => $arrayData['name'],
                'phone' => $arrayData['phone'],
                'date_of_birth' => $arrayData['date_of_birth'],
                'sex' => $arrayData['jenis_kelamin'] ?? '',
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
                'data' => []
            ];
        }
    }

    protected function storeByMediaCenter(array $arrayData, $url): array
    {
        // ? memanggil guzzle helper
        $guzzleHelper = new GuzzleHelper();

        // ? mengisi field yang tidak ada
        $arrayData['user'] = $arrayData['email'];
        $arrayData['tanggal_lahir'] = $arrayData['date_of_birth'];
        $arrayData['alamat'] = $arrayData['address'];
        $arrayData['c_password'] = $arrayData['password'];
        // ! menghilangkan field yang tidak diperlukan
        unset(
            $arrayData['email'],
            $arrayData['date_of_birth'],
            $arrayData['provinsi'],
            $arrayData['kota_kabupaten'],
            $arrayData['address'],
            $arrayData['kecamatan'],
            $arrayData['kelurahan'],
            $arrayData['password_confirmation'],
            $arrayData['_token']
        );
        // ? mengirimkan permintaan POST ke url serta return hasil post
        $response = $guzzleHelper->post($url, $arrayData);
        if (!$response['status']) {
            $response['message'] .= ' Silakan login menggunakan email dan password yang sudah terdaftar di Media Center';
        }
        else{
            $response['message'] = 'Registrasi Berhasil.';
        }
        return $response;
    }

    protected function dataRegionMediaCenter(array $arrayData): array
    {
        $kecamatan = M_kecamatan::where('nm_kecamatan', $arrayData['kecamatan'])
            ->whereNotNull('kecamatan_medcen_id')
            ->first();

        $kelurahan = M_kelurahan::where('nm_kelurahan', $arrayData['kelurahan'])
            ->whereNotNull('kelurahan_medcen_id')
            ->first();

        if (!$kecamatan || !$kelurahan) return $arrayData;

        $arrayData['kecamatan_id'] = $kecamatan->kecamatan_medcen_id;
        $arrayData['kelurahan_id'] = $kelurahan->kelurahan_medcen_id;

        return $arrayData;
    }

    public function cekNIK($nik)
    {
        $client = new Client();

        try {
            $response = $client->post('https://api.surabaya.go.id/integrasi/api/cek-nik-sby', [
                'headers' => [
                    'user' => 'kependudukan@2022',
                    'password' => '887trw'
                ],
                'multipart' => [
                    [
                        'name' => 'nik',
                        'contents' => $nik
                    ]
                ]
            ]);

            $body = $response->getBody();
            $data = json_decode($body, true);
            if ($data['status'] == false) {
                return ([
                    'status' => false,
                    'message' => $data['message']
                ]);
            }
            return ([
                'status' => $data['status'],
                'result' => $data['data']
            ]);
        } catch (\Exception $e) {
            return ([
                'status' => false,
                'message' => 'Terjadi kesalahan saat memeriksa NIK.',
                'error' => $e->getMessage()
            ]);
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
