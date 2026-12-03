<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    public function indexRespon()
    {
        return view('pages.dashboard.admin.monitoring.respon.index');
    }

    public function indexPengaduanMasyarakat()
    {
        $latestDataDate = DB::table('pengaduan')->select('create_date')
            ->orderBy('create_date', 'desc') // Urutkan berdasarkan kolom 'create_date' secara descending
            ->first();

        $formattedDate = $latestDataDate ? \Carbon\Carbon::parse($latestDataDate->create_date)
            ->locale('id')
            ->isoFormat('D MMMM YYYY, HH:mm') . ' WIB' : null;

        return view('pages.dashboard.admin.monitoring.pengaduan-masyarakat.index', compact('formattedDate'));
    }

    public function tes()
    {
        return response()->json(['name' => 'Abigail', 'state' => 'CA']);
    }

    public function getYear()
    {
        $years = DB::table('pengaduan')
            ->selectRaw("DISTINCT(to_char(tanggal_keluhan, 'yyyy')) AS tahun")
            ->orderByRaw("to_char(tanggal_keluhan, 'yyyy')")
            ->get();

        return response()->json(['years' => $years]);
    }

    public function getDataDashboardPenganduan(Request $request)
    {
        $tahun = $request->input('tahun', date('Y'));

        $pengaduan = DB::table('pengaduan')
            ->selectRaw("
            COUNT(*) FILTER (
                WHERE active = TRUE AND to_char(tanggal_keluhan, 'yyyy') = ?
            ) AS total,

            COUNT(*) FILTER (
                WHERE active = TRUE AND state = 'belum_ditanggapi' AND to_char(tanggal_keluhan, 'yyyy') = ?
            ) AS belum_direspon,

            COUNT(*) FILTER (
                WHERE active = TRUE AND state = 'ditunda' AND to_char(tanggal_keluhan, 'yyyy') = ?
            ) AS pengaduan_tunda,

            COUNT(*) FILTER (
                WHERE active = TRUE AND state = 'sedang_ditindaklanjuti' AND to_char(tanggal_keluhan, 'yyyy') = ?
            ) AS sedang_ditindak,

            COUNT(*) FILTER (
                WHERE active = TRUE AND state = 'sudah_ditindaklanjuti' AND to_char(tanggal_keluhan, 'yyyy') = ?
            ) AS sudah_ditindak,

            COUNT(*) FILTER (
                WHERE active = TRUE AND state = 'selesai' AND to_char(tanggal_keluhan, 'yyyy') = ?
            ) AS selesai,

            COUNT(*) FILTER (
                WHERE active = TRUE
                AND (respon_tanggapan_sehari IS NULL OR respon_tanggapan_sehari <> 'Kurang dari 24 jam')
                AND state IN ('ditunda', 'sedang_ditindaklanjuti', 'selesai', 'sudah_ditindaklanjuti')
                AND to_char(tanggal_keluhan, 'yyyy') = ?
            ) AS lebih_24jam
        ", array_fill(0, 7, $tahun))
            ->first();

        $pengaduanByDay = DB::table('pengaduan')
            ->select(
                'group_hari_respon_keluhan',
                DB::raw('COUNT(*) AS count')
            )
            ->where('active', true)
            ->where('state', 'selesai')
            ->whereRaw("to_char(tanggal_keluhan, 'yyyy') = ?", [$tahun])
            ->groupBy('group_hari_respon_keluhan')
            ->orderBy('group_hari_respon_keluhan', 'ASC')
            ->get();

            $topPengaduanTahunan = DB::table('pengaduan_top_10_tahunan')
            ->where('tahun', $tahun) // Filter berdasarkan tahun
            ->orderBy('count', 'desc') // Urutkan berdasarkan kolom 'count' secara descending
            ->limit(10) // Batasi hasil hanya 10 baris
            ->get();
        $data = [
            'total' => $pengaduan->total,
            'belum_direspon' => $pengaduan->belum_direspon,
            'pengaduan_tunda' => $pengaduan->pengaduan_tunda,
            'sedang_ditindak' => $pengaduan->sedang_ditindak,
            'sudah_ditindak' => $pengaduan->sudah_ditindak,
            'selesai' => $pengaduan->selesai,
            'lebih_24jam' => $pengaduan->lebih_24jam,
            'pengaduanByDay' => $pengaduanByDay,
            'topPengaduan' => $topPengaduanTahunan
        ];

        return response()->json(['data' => $data]);
    }
}
