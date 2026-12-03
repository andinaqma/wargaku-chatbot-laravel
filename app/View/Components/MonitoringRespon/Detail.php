<?php

namespace App\View\Components\MonitoringRespon;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\View\Component;

class Detail extends Component
{
    public $modalId;
    public $rowId;
    public $showModal = false;
    public $rowData = [];
    public $dataDetail = [];

    /**
     * Create a new component instance.
     */
    public function __construct($modalId, $rowId, $showModal = false, $rowData = [], $dataDetail = [])
    {
        $rataRataSkor = $this->rataRataSkor($rowId);
        $detailJawaban = $this->detailJawaban($rowId);
        $dataDetail = [
            'rata_rata_skor' => $rataRataSkor,
            'detail_jawaban' => $detailJawaban,
        ];
        $this->modalId = $modalId;
        $this->rowId = $rowId;
        $this->showModal = $showModal;
        $this->rowData = $rowData;
        $this->dataDetail = $dataDetail;
    }

    public function rataRataSkor($id_m_pertanyaan)
    {
        $query = DB::table('m_pilihan_jawaban')
            ->select([
                DB::raw('ROW_NUMBER() OVER (ORDER BY m_pilihan_jawaban.nilai_pilihan_jawaban DESC) AS nomor'),
                'm_pilihan_jawaban.id_m_pertanyaan',
                'm_pilihan_jawaban.id_m_pilihan_jawaban',
                'm_pilihan_jawaban.pilihan_jawaban',
                'm_pilihan_jawaban.nilai_pilihan_jawaban',
                DB::raw("CASE WHEN m_pilihan_jawaban.nilai_pilihan_jawaban = 1 THEN 'Baik' ELSE 'Tidak Baik' END AS nilai_pilihan"),
                'jum_jawaban.jum_jawaban',
                'jum_responden.jum_responden',
                DB::raw("ROUND(CASE WHEN jum_responden.jum_responden > 0 THEN (jum_jawaban.jum_jawaban::NUMERIC / jum_responden.jum_responden) * 100 ELSE 0 END, 2) AS presentase")
            ])
            ->leftJoin(DB::raw(
                '(
                SELECT
                    t_kuesioner.id_m_pilihan_jawaban,
                    COUNT(DISTINCT t_kuesioner.nik_warga) AS jum_jawaban
                FROM t_kuesioner
                JOIN m_pilihan_jawaban
                    ON t_kuesioner.id_m_pilihan_jawaban = m_pilihan_jawaban.id_m_pilihan_jawaban
                WHERE t_kuesioner.deleted_at IS NULL
                GROUP BY t_kuesioner.id_m_pilihan_jawaban
            ) AS jum_jawaban'
            ), 'jum_jawaban.id_m_pilihan_jawaban', '=', 'm_pilihan_jawaban.id_m_pilihan_jawaban')
            ->leftJoin(DB::raw(
                '(
                SELECT
                    t_kuesioner.id_m_pertanyaan,
                    COUNT(DISTINCT t_kuesioner.nik_warga) AS jum_responden
                FROM t_kuesioner
                JOIN m_pilihan_jawaban
                    ON t_kuesioner.id_m_pilihan_jawaban = m_pilihan_jawaban.id_m_pilihan_jawaban
                WHERE t_kuesioner.deleted_at IS NULL
                    AND m_pilihan_jawaban.id_m_jenis_jawaban IN (2, 3, 4)
                GROUP BY t_kuesioner.id_m_pertanyaan
            ) AS jum_responden'
            ), 'jum_responden.id_m_pertanyaan', '=', 'm_pilihan_jawaban.id_m_pertanyaan')
            ->whereNull('m_pilihan_jawaban.deleted_at')
            ->where('m_pilihan_jawaban.id_m_pertanyaan', $id_m_pertanyaan)
            ->whereNotNull('m_pilihan_jawaban.nilai_pilihan_jawaban')
            ->orderByDesc('m_pilihan_jawaban.nilai_pilihan_jawaban')
            ->get()
            ->toArray();
        return $query;
    }

    public function detailJawaban($id_m_pertanyaan)
    {
        $jawaban = DB::table('m_pilihan_jawaban')
            ->where('id_m_pertanyaan', $id_m_pertanyaan)
            ->get();

        $respon = [];

        foreach ($jawaban as $value) {
            $data = DB::table('t_kuesioner')
                ->distinct()
                ->join('m_pilihan_jawaban', 't_kuesioner.id_m_pilihan_jawaban', '=', 'm_pilihan_jawaban.id_m_pilihan_jawaban')
                ->join('users', 't_kuesioner.nik_warga', '=', 'users.nik')
                ->select(
                    't_kuesioner.nik_warga',
                    'users.name as nama_warga',
                    DB::raw("to_char(t_kuesioner.tanggal_survei, 'dd-mm-yyyy') as tanggal_survei"),
                    't_kuesioner.id_m_pilihan_jawaban',
                    'm_pilihan_jawaban.nilai_pilihan_jawaban',
                    't_kuesioner.pilihan_jawaban'
                )
                ->whereNull('t_kuesioner.deleted_at')
                ->where('t_kuesioner.id_m_pertanyaan', $id_m_pertanyaan)
                ->whereIn('t_kuesioner.nik_warga', function ($sub) use ($value, $id_m_pertanyaan) {
                    $sub->select('t_kuesioner.nik_warga')
                        ->from('t_kuesioner')
                        ->join('m_pilihan_jawaban', 't_kuesioner.id_m_pilihan_jawaban', '=', 'm_pilihan_jawaban.id_m_pilihan_jawaban')
                        ->whereNull('t_kuesioner.deleted_at')
                        ->where('t_kuesioner.id_m_pilihan_jawaban', $value->id_m_pilihan_jawaban)
                        ->where('t_kuesioner.id_m_pertanyaan', $id_m_pertanyaan);
                })
                ->orderBy('t_kuesioner.nik_warga')
                ->orderBy('m_pilihan_jawaban.nilai_pilihan_jawaban')
                ->get()
                ->toArray();

            $respon[$value->nilai_pilihan_jawaban] = $data;
        }
        // Struktur baru
        $finalRespon = [];

        if (!empty($respon)) {
            foreach ($respon as $nilai => $items) {
                foreach ($items as $item) {
                    $nik = $item->nik_warga;
                    if (!isset($finalRespon[$nilai][$nik])) {
                        $finalRespon[$nilai][$nik] = [
                            'nik_warga' => $item->nik_warga,
                            'nama_warga' => $item->nama_warga,
                            'tanggal_survei' => $item->tanggal_survei,
                            'nilai' => $item->nilai_pilihan_jawaban,
                            'pilihan_jawaban' => $item->pilihan_jawaban,
                            'uraian' => 'Tidak ada jawaban', // default
                        ];
                    }

                    // Kalau pilihan jawaban kosong/null, update 'uraian'
                    if (is_null($item->nilai_pilihan_jawaban)) {
                        $finalRespon[$nilai][$nik]['uraian'] = $item->pilihan_jawaban ?? 'Tidak ada jawaban';
                    }
                }
            }
        }

        // Membentuk array akhir
        $arr_jawaban = [];
        foreach ($jawaban as $value) {
            $nilai = $value->nilai_pilihan_jawaban;
            if ($nilai !== null) {
                $arr_jawaban[] = [
                    'jawaban' => $value,
                    'detail' => isset($finalRespon[$nilai]) ? array_values($finalRespon[$nilai]) : [],
                ];
            }
        }
        return $arr_jawaban;
    }
    public function countJawaban($id_m_pertanyaan)
    {
        $query = DB::table('m_pilihan_jawaban')
            ->select('id_m_pilihan_jawaban', 'pilihan_jawaban', 'nilai_pilihan_jawaban')
            ->whereNull('deleted_at')
            ->where('id_m_pertanyaan', $id_m_pertanyaan)
            ->whereNotNull('nilai_pilihan_jawaban')
            ->orderByDesc('nilai_pilihan_jawaban')->get();

        return $query;
    }



    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.monitoring-respon.detail');
    }
}
