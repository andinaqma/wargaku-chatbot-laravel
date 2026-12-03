<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ResponseMobileHelper;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function getBanner()
    {
        // Ambil data dari model Banner
        $data = Banner::get();

        // URL domain untuk prefix gambar
        $baseUrl = config('app.url') . '/storage/';

        // Tambahkan URL domain ke image
        $data = $data->map(function ($item) use ($baseUrl) {
            $item->image = $baseUrl . $item->image; // Gabungkan URL domain dengan path image
            return $item;
        });

        // Debugging data jika diperlukan
        // dd($data->toArray());

        if ($data->isNotEmpty()) {
            return ResponseMobileHelper::sanitize(true, 'Data berhasil diambil.', $data, 200);
        } else {
            return ResponseMobileHelper::sanitize(false, 'Data tidak ditemukan.', null, 404);
        }
    }
}
