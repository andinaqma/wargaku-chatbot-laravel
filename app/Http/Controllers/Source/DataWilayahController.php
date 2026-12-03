<?php

namespace App\Http\Controllers\Source;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\M_kecamatan;
use App\Models\M_kelurahan;
use App\Models\M_kota_kabupaten;
use App\Models\M_provinsi;

class DataWilayahController extends Controller
{
    public function dataProvinsi(M_provinsi $model)
    {
        try {
            $data = $model->where('m_provinsi_id', 35)->get();
            
            return ResponseHelper::sanitize(200, 'Success', $data);
        } catch (\Throwable $th) {
            return ResponseHelper::sanitize(500, $th->getMessage(), []);
        }
    }

    public function dataKotaKabupaten($provinsiId, M_kota_kabupaten $model)
    {
        try {
            $data = $model->where('m_provinsi_id', $provinsiId)->where(['m_provinsi_id' => $provinsiId, 'm_kota_kabupaten_id' => 78])->get();

            return ResponseHelper::sanitize(200, 'Success', $data);
        } catch (\Throwable $th) {
            return ResponseHelper::sanitize(500, $th->getMessage());
        }
    }

    public function dataKecamatan($provinsiId, $kotaKabupatenId, M_kecamatan $model)
    {
        try {
            $data = $model->where([
                'm_provinsi_id' => $provinsiId,
                'm_kota_kabupaten_id' => $kotaKabupatenId
            ])->get();

            return ResponseHelper::sanitize(200, 'Success', $data);
        } catch (\Throwable $th) {
            return ResponseHelper::sanitize(500, $th->getMessage());
        }
    }

    public function dataKelurahan($provinsiId, $kotaKabupatenId, $kecamatanId, M_kelurahan $model)
    {
        try {
            $data = $model->where([
                'm_provinsi_id' => $provinsiId,
                'm_kota_kabupaten_id' => $kotaKabupatenId,
                'm_kecamatan_id' => $kecamatanId
            ])->get();

            return ResponseHelper::sanitize(200, 'Success', $data);
        } catch (\Throwable $th) {
            return ResponseHelper::sanitize(500, $th->getMessage());
        }
    }
}
