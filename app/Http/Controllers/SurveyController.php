<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SurveyController extends Controller
{

    public function cekNik(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => false, 'message' => 'Silahkan Login Terlebih Dahulu']);
        }
        $nik = Auth::user()->nik;
        $cek = DB::table('t_kuesioner')
            ->where('nik_warga', $nik)
            ->whereNull('deleted_at')
            ->count();

        if ($cek > 0) {
            return response()->json(['status' => false, 'message' => 'NIK sudah pernah mengisi survey']);
        } else {
            return response()->json(['status' => true, 'message' => 'NIK belum pernah mengisi survey']);
        }
    }
    public function listPertanyaan(Request $request)
    {
        // Mengambil data pertanyaan yang aktif dan belum dihapus
        $pertanyaan = DB::table('m_pertanyaan')
            ->whereNull('deleted_at')
            ->whereNull('status_nonaktif')
            ->orderBy('urutan_tampil', 'asc')
            ->get();

        $html_pertanyaan = '';
        $nomor = 1;

        foreach ($pertanyaan as $item) {
            // Mengambil pilihan jawaban untuk pertanyaan saat ini
            $jawaban = DB::table('m_pilihan_jawaban')
                ->whereNull('deleted_at')
                ->where('id_m_pertanyaan', $item->id_m_pertanyaan)
                ->orderBy('urutan_tampil', 'asc')
                ->get();

            $html_pertanyaan .= '<div class="col-12 mb-3">
                        <h6 class="mb-1">' . $nomor . '. ' . $item->pertanyaan . '</h6>';

            $dropdownOptions = [];

            foreach ($jawaban as $value) {
                // Mengambil jenis jawaban untuk pilihan jawaban saat ini
                $jenisJawaban = DB::table('m_jenis_jawaban')
                    ->whereNull('deleted_at')
                    ->where('id_m_jenis_jawaban', $value->id_m_jenis_jawaban)
                    ->first();
                if (!$jenisJawaban) {
                    continue;
                }

                switch ($jenisJawaban->id_m_jenis_jawaban) {
                    case 1: // Textarea
                        $html_pertanyaan .= '<textarea class="form-control"
                                        name="jawaban[' . $item->id_m_pertanyaan . '][' . $value->id_m_pilihan_jawaban . ']"
                                        rows="4"
                                        placeholder="' . $value->pilihan_jawaban . ' (jika tidak ada maka isi dengan - )" ></textarea>';
                        break;

                    case 2: // Radio Button
                        $html_pertanyaan .= '<div class="form-check form-check-inline mb-2">
                                        <input class="form-check-input"
                                               type="radio"
                                               name="jawaban[' . $item->id_m_pertanyaan . '][jawaban]"
                                               value="' . $value->pilihan_jawaban . '"
                                               id="radio_' . $value->id_m_pilihan_jawaban . '" required>
                                        <label class="form-check-label" for="radio_' . $value->id_m_pilihan_jawaban . '">' . $value->pilihan_jawaban . '</label>
                                    </div>';
                        break;

                    case 3: // Checkbox
                        $html_pertanyaan .= '<div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="jawaban[' . $item->id_m_pertanyaan . '][' . $value->id_m_pilihan_jawaban . ']"
                                               value="' . $value->pilihan_jawaban . '"
                                               id="checkbox_' . $value->id_m_pilihan_jawaban . '">
                                        <label class="form-check-label" for="checkbox_' . $value->id_m_pilihan_jawaban . '">' . $value->pilihan_jawaban . '</label>
                                    </div>';
                        break;

                    case 4: // Dropdown
                        if (!isset($dropdownOptions[$item->id_m_pertanyaan])) {
                            $dropdownOptions[$item->id_m_pertanyaan] = '<select class="form-select"
                                                               name="jawaban[' . $item->id_m_pertanyaan . ']">
                                                               <option selected disabled>Pilih jawaban</option>';
                        }
                        $dropdownOptions[$item->id_m_pertanyaan] .= '<option value="' . $value->pilihan_jawaban . '">' . $value->pilihan_jawaban . '</option>';
                        break;

                    case 5: // File Input
                        $html_pertanyaan .= '<input type="file" class="form-control"
                                     name="jawaban[' . $item->id_m_pertanyaan . '][' . $value->id_m_pilihan_jawaban . ']">';
                        break;

                    case 6: // Tanggal Input
                        $html_pertanyaan .= '<input type="date" class="form-control"
                                     name="jawaban[' . $item->id_m_pertanyaan . '][' . $value->id_m_pilihan_jawaban . ']">';
                        break;
                }
            }

            if (isset($dropdownOptions[$item->id_m_pertanyaan])) {
                $html_pertanyaan .= $dropdownOptions[$item->id_m_pertanyaan] . '</select>';
                unset($dropdownOptions[$item->id_m_pertanyaan]);
            }

            $html_pertanyaan .= '</div>';
            $nomor++;
        }

        return response()->json(['html' => $html_pertanyaan]);
    }

    public function saveSurvey(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['status' => false, 'message' => 'Silahkan Login Terlebih Dahulu']);
        }

        $jawaban = $request->jawaban;
        $nik = Auth::user()->nik;
        $idUser = Auth::user()->id;
        $tanggal_survey = date('Y-m-d');

        DB::beginTransaction();

        try {
            // Validasi jawaban tidak boleh kosong
            foreach ($jawaban as $idPertanyaan => $jawabanArray) {
                foreach ($jawabanArray as $idPilihanJawaban => $value) {
                    if (empty($value)) {
                        return response()->json(['status' => false, 'message' => 'Jawaban tidak boleh kosong']);
                    }
                }
            }

            // Simpan jawaban ke database
            foreach ($jawaban as $idPertanyaan => $jawabanArray) {
                foreach ($jawabanArray as $idJawaban => $value) {
                    if ($idJawaban == 'jawaban') {
                        $idJawaban = DB::table('m_pilihan_jawaban')
                            ->select('id_m_pilihan_jawaban')
                            ->where('pilihan_jawaban', $value)
                            ->where('id_m_pertanyaan', $idPertanyaan)
                            ->first()->id_m_pilihan_jawaban;
                    }

                    $nilai_jawaban = DB::table('m_pilihan_jawaban')
                        ->select('nilai_pilihan_jawaban')
                        ->where('id_m_pilihan_jawaban', $idJawaban)
                        ->first()->nilai_pilihan_jawaban;

                    DB::table('t_kuesioner')->insert([
                        'id_m_pertanyaan' => $idPertanyaan,
                        'id_m_pilihan_jawaban' => $idJawaban,
                        'nik_warga' => $nik,
                        'pilihan_jawaban' => $value,
                        'tanggal_survei' => $tanggal_survey,
                        'nilai_jawaban' => $nilai_jawaban,
                        'created_at' => now(),
                        'updated_at' => now(),
                        'created_by' => $idUser,
                    ]);
                }
            }

            DB::commit();

            return response()->json(['status' => true, 'message' => 'Survey submitted successfully!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Terjadi kesalahan saat menyimpan survey: ' . $e->getMessage()]);
        }
    }
}
