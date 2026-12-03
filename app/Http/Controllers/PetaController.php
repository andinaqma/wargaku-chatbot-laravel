<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationCategory;
use App\Models\CategoryEvent;
use App\Models\Event;
use App\Models\T_bookmark;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class PetaController extends Controller
{
    public function get_sidebar_peta()
    {
        $kategori = DB::table('m_kategori_lokasi')
            ->orderBy('id_m_kategori_lokasi')
            ->get();

        foreach ($kategori as $item) {

            $item->jenis = DB::table('m_jenis_lokasi')
                ->where('id_m_kategori_lokasi', $item->id_m_kategori_lokasi)
                ->orderBy('nama_jenis_lokasi')
                ->get();

        }

        return response()->json($kategori);
    }

    public function lokasi_peta($idName)
    {
        $jenis = DB::table('m_jenis_lokasi')
            ->where('id_name', $idName)
            ->first();

        if (!$jenis) {
            return response()->json([]);
        }

        $lokasi = DB::table('t_lokasi')
            ->where('id_m_jenis_lokasi', $jenis->id_m_jenis_lokasi)
            ->get();

        return response()->json([
            'jenis' => $jenis,
            'lokasi' => $lokasi
        ]);
    }

    public function searchLokasi(Request $request)
    {
        $keyword = $request->keyword;

        $lokasi = DB::table('t_lokasi as t')
            ->select('j.id_name', 'j.class_name', 't.latitude', 't.longitude', 't.nama_lokasi')
            ->join(
                'm_jenis_lokasi as j',
                'j.id_m_jenis_lokasi',
                '=',
                't.id_m_jenis_lokasi'
            )
            ->join(
                'm_kategori_lokasi as k',
                'k.id_m_kategori_lokasi',
                '=',
                't.id_m_kategori_lokasi'
            )
            ->whereRaw(
                'LOWER(t.nama_lokasi) LIKE ?',
                ['%' . strtolower($keyword) . '%']
            )
            ->get();

        return response()->json($lokasi);
    }
}