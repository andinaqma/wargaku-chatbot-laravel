<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ResponseMobileHelper;
use App\Http\Controllers\Controller;
use App\Models\M_kecamatan;
use App\Models\M_kelurahan;
use App\Models\M_kota_kabupaten;
use App\Models\M_provinsi;
use App\Models\M_wilayah_strategis;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    // API untuk mendapatkan data provinsi
    public function dataProvinsi(Request $request, M_provinsi $model)
    {
        try {
            $provinsiId = $request->input('provinsiId');
            $data = $model;
            // ? jika terdapat id provinsi (di hardcode jawa timur -> surabaya)
            if ($provinsiId) {
                $data = $data->where('m_provinsi_id', $provinsiId);
            }
            $data = $data->get();
            return ResponseMobileHelper::sanitize(true, 'Berhasil mendapatkan data provinsi.', $data, 200);
        } catch (\Throwable $th) {
            return ResponseMobileHelper::sanitize(false, $th->getMessage(), [], 500);
        }
    }

    // API untuk mendapatkan data kota/kabupaten berdasarkan provinsi
    public function dataKotaKabupaten(Request $request, M_kota_kabupaten $model)
    {
        try {
            $provinsiId = $request->input('provinsiId');
            $kotaKabupatenId = $request->input('kotaKabupatenId');
            $data = $model->where('m_provinsi_id', $provinsiId);
            // ? jika kota/kabupaten ada (di hardcode kota surabaya)
            if($kotaKabupatenId)
            {
                $data = $data->where('m_kota_kabupaten_id', $kotaKabupatenId);
            }
            $data = $data->get();
            return ResponseMobileHelper::sanitize(true, 'Berhasil mendapatkan data kota/kabupaten.', $data, 200);
        } catch (\Throwable $th) {
            return ResponseMobileHelper::sanitize(false, $th->getMessage(), [], 500);
        }
    }

    // API untuk mendapatkan data kecamatan berdasarkan provinsi dan kota/kabupaten
    public function dataKecamatan(Request $request, M_kecamatan $model)
    {
        try {
            $provinsiId = $request->input('provinsiId');
            $kotaKabupatenId = $request->input('kotaKabupatenId');
            $data = $model->where([
                'm_provinsi_id' => $provinsiId,
                'm_kota_kabupaten_id' => $kotaKabupatenId
            ])->get();
            return ResponseMobileHelper::sanitize(true, 'Berhasil mendapatkan data kecamatan.', $data, 200);
        } catch (\Throwable $th) {
            return ResponseMobileHelper::sanitize(false, $th->getMessage(), [], 500);
        }
    }

    // API untuk mendapatkan data kelurahan berdasarkan provinsi, kota/kabupaten, dan kecamatan
    public function dataKelurahan(Request $request, M_kelurahan $model)
    {
        try {
            $provinsiId = $request->input('provinsiId');
            $kotaKabupatenId = $request->input('kotaKabupatenId');
            $kecamatanId = $request->input('kecamatanId');
            $data = $model->where([
                'm_provinsi_id' => $provinsiId,
                'm_kota_kabupaten_id' => $kotaKabupatenId,
                'm_kecamatan_id' => $kecamatanId
            ])->get();
            return ResponseMobileHelper::sanitize(true, 'Berhasil mendapatkan data kelurahan.', $data, 200);
        } catch (\Throwable $th) {
            return ResponseMobileHelper::sanitize(false, $th->getMessage(), [], 500);
        }
    }

    public function wilayahStrategis()
    {
        $wilayah = M_wilayah_strategis::orderBy('nama_wilayah_strategis')->get();
        return ResponseMobileHelper::sanitize(true, 'Berhasil mendapatkan data.', $wilayah, 200);
    }
}
