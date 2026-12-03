<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ApiDataHelper;
use App\Helpers\ResponseMobileHelper;
use App\Helpers\TokenHelper;
use App\Http\Controllers\Controller;
use App\Models\TarikData;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    /* public function getData()
    {
        $tarik      = TarikData::where(['jam_tarik' => null, 'jam_selesai' => null, 'deleted_at' => null])->orderBy('id', 'ASC')->first();
        if (!$tarik) {
            TarikData::query()->update(['jam_tarik' => null, 'jam_selesai' => null]);
            return 'Data kosong, Resetting Cron';
        }

        $id             = $tarik->id;
        $nama           = $tarik->nama;
        $url            = $tarik->api_tarik;
        $user           = $tarik->user_auth;
        $pass           = $tarik->password_auth;
        $method         = $tarik->method;
        $table          = $tarik->table;
        $model          = $tarik->models;
        $function_name  = $tarik->function_name;

        // dd($method);

        $jam_tarik  = date('Y-m-d H:i:s');

        // dd($function_name);

        $tarik_mang     = $this->$function_name($url, $user, $pass, $method, $table, $model);

        // dd($tarik_mang);
        $res            = json_decode($tarik_mang->getContent());
        $total_data     = $res->jumlah ?? null;
        $message        = $res->message ?? null;
        $jam_selesai    = date('Y-m-d H:i:s');

        $data = [
            'jam_tarik'     => $jam_tarik,
            'jam_selesai'   => $jam_selesai,
            'status'        => $message,
            'total_data'    => $total_data,

        ];
        $update = TarikData::where('id', $id)->update($data);
        return response()->json(['nama_cron' => $nama, 'data' => $data, 'error' => isset($res->error) ? $res->error : null]);
    } */

    public function getData()
    {

        $tarik = TarikData::where('deleted_at', null)->orderBy('id', 'ASC')->get();

        foreach ($tarik as $value) {
            $id             = $value->id;
            $nama           = $value->nama;
            $url            = $value->api_tarik;
            $user           = $value->user_auth;
            $pass           = $value->password_auth;
            $method         = $value->method;
            $table          = $value->table;
            $model          = $value->models;
            $function_name  = $value->function_name;

            $jam_tarik  = date('Y-m-d H:i:s');

            $tarik_mang     = $this->$function_name($url, $user, $pass, $method, $table, $model);

            $res            = json_decode($tarik_mang->getContent());
            $total_data     = $res->jumlah ?? null;
            $message        = $res->message ?? null;
            $jam_selesai    = date('Y-m-d H:i:s');

            $data = [
                'jam_tarik'     => $jam_tarik,
                'jam_selesai'   => $jam_selesai,
                'status'        => $message,
                'total_data'    => $total_data,

            ];
            $update = TarikData::where('id', $id)->update($data);
        }
        return response()->json(['nama_cron' => $nama, 'data' => $data, 'error' => isset($res->error) ? $res->error : null]);
    }

    public function getEventSurabaya($url, $user = null, $pass = null, $method, $table, $model)
    {
        // DB::beginTransaction();

        try {
            // Siapkan request HTTP
            $request = Http::withOptions(['verify' => false]);

            // Tambahkan autentikasi jika ada $user dan $pass
            if ($user && $pass) {
                $request = $request->withBasicAuth($user, $pass);
            }

            // Kirim request ke API
            $response = $request->$method($url);
            // Pastikan respons sukses
            if (!$response->successful()) {
                throw new \Exception("API request failed with status: " . $response->status());
            }
            // Ambil data dari API
            $responseData = $response->json();
            $data = ApiDataHelper::arrayResponse($url, $responseData);
            if (empty($data)) {
                throw new \Exception("No data available from API response.");
            }

            // Validasi model
            if (!class_exists($model)) {
                throw new \Exception("Model $model does not exist.");
            }

            $mod = new $model();
            if (!$mod instanceof \Illuminate\Database\Eloquent\Model) {
                throw new \Exception("$model is not a valid Eloquent model.");
            }

            // Hapus data lama dan masukkan data baru
            // $mod::query()->delete();
            $insertData = ApiDataHelper::arrayInsert($url, $data);
            // dd($insertData);
            // $mod::insert($insertData);
            foreach ($insertData as $item) {
                // Pastikan data memiliki primary key 'id_event' dan field 'opd'
                if (isset($item['id_event'], $item['opd'])) {
                    $primaryKey = $item['id_event'];
                    $opd = $item['opd'];

                    // Hapus field 'id' jika ada
                    unset($item['id']);

                    // Update or insert data berdasarkan 'id_event' dan 'opd'
                    $mod::updateOrCreate(
                        ['id_event' => $primaryKey, 'opd' => $opd], // Kondisi pencocokan
                        $item // Data yang akan diupdate atau diinsert
                    );
                }

                // Update or insert data berdasarkan 'id_category_event'
                if (isset($item['id_category_event'])) {
                    $mod::updateOrCreate(
                        ['id_category_event' => $item['id_category_event']],
                        $item
                    );
                }
            }

            // DB::commit();

            return response()->json([
                'status' => true,
                'jumlah' => count($insertData),
                'message' => 'Data berhasil disimpan.',
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan data.',
                'error' => $th->getMessage(),
            ], 500);
        }
    }
    public function getEventIkp($url, $user = null, $pass = null, $method = 'GET', $table = null, $model = null)
    {

        try {
            // Validasi model
            if (!class_exists($model)) {
                throw new \Exception("Model $model does not exist.");
            }

            $mod = new $model();
            if (!$mod instanceof \Illuminate\Database\Eloquent\Model) {
                throw new \Exception("$model is not a valid Eloquent model.");
            }

            $headers = [
                $user => $pass
            ];

            $response = Http::withHeaders($headers)->get($url);
            $allData = $response->json();


            $allData = ApiDataHelper::arrayInsert($url, $allData);
            // Update atau insert data ke database
            foreach ($allData as $item) {
                // Pastikan data memiliki primary key 'id' dan field 'opd'
                $primaryKey = $item['id_event'] ?? null;
                $opd = $item['opd'] ?? null;

                if (!$primaryKey || !$opd) {
                    throw new \Exception("Item does not have a valid primary key or 'opd' field.");
                }
                // dd($primaryKey, $item);
                // Update or insert data
                $mod::updateOrCreate(
                    ['id_event' => $primaryKey, 'opd' => $opd], // Kondisi pencocokan
                    $item // Data yang akan diupdate atau diinsert
                );
            }

            return response()->json([
                'status' => true,
                'jumlah' => count($allData),
                'message' => 'Data berhasil disimpan atau diperbarui.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan data.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function generateToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);
        if ($validator->fails()) {
            return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);
        }
        $nik = $request->nik;
        $password = $request->password;
        try {
            $token = TokenHelper::generateToken($nik, $password);
            return ResponseMobileHelper::sanitize(true, 'Token berhasil di generate.', $token, 200);
        } catch (\Throwable $th) {
            return ResponseMobileHelper::sanitize(false, $th->getMessage(), [], 500);
        }
    }
}
