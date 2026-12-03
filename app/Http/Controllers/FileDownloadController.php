<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FileDownloadController extends Controller
{
    public function downloadGuidebook()
    {
        // Ambil file dari database
        // $file = DB::table('m_panduan')->where('peruntukan_halaman', 'FO')->whereNull('deleted_at')->first();

        // if (!$file || !file_exists(storage_path('app/' . $file->lokasi_file))) {
        //     abort(404, 'File not found');
        // }
        // // dd(file(storage_path('app/' . $file->lokasi_file)));

        // return response()->file(storage_path('app/' . $file->lokasi_file));

        $file =  DB::table('m_panduan')->where('peruntukan_halaman', 'FO')->whereNull('deleted_at')->first();
        $file_panduan = str_replace('storage', 'public', $file->lokasi_file);

        if (Storage::exists($file_panduan)) {
            $lokasi_file = str_replace('storage/', '', $file->lokasi_file);

            $url = asset($file->lokasi_file);
            return redirect($url);
        }

        abort(404, 'File tidak ditemukan.');
    }
}
