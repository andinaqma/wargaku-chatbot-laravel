<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Panduan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;


class PanduanController extends Controller
{
    public function index()
    {
        $panduans = DB::table('m_panduan')->where('peruntukan_halaman', 'BO')->whereNull('deleted_at')->get();
        return view('pages.dashboard.panduan', compact("panduans"));
    }

    public function download($id)
    {
        $guide = Panduan::findOrFail($id);
        $file_panduan = str_replace('storage', 'public', $guide->lokasi_file);

        if (Storage::exists($file_panduan)) {
            $lokasi_file = str_replace('storage/', '', $guide->lokasi_file);

            $url = asset($guide->lokasi_file);
            return redirect($url);
        }

        abort(404, 'File tidak ditemukan.');
        // return response()->download(storage_path('app/public/' . $guide->lokasi_file));
    }

    public function buku_panduan()
    {
        return view('pages.dashboard.buku_panduan');
    }

    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_panduan' => 'required|string|max:255',
            'peruntukan_halaman' => 'required|string|max:255',
            'lokasi_file' => 'required|file|mimes:pdf|max:2048', // maksimal 5MB
            'description' => 'nullable|string',
        ]);

        if ($validated === false) {
            return redirect()->back()->withInput()->withErrors($request->all());
        }
        // Simpan file ke storage
        $file = $request->file('lokasi_file');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . time() . '.' . $file->getClientOriginalExtension();
        $filepath = $file->storeAs('public/panduan', $filename);

        // Simpan ke database
        $panduan = new Panduan();
        $panduan->nama_panduan = $validated['nama_panduan'];
        $panduan->peruntukan_halaman = $validated['peruntukan_halaman'];
        $panduan->lokasi_file = Storage::url($filepath); // path yang bisa diakses publik
        $panduan->save();

        return redirect()->back()->with('success', 'Panduan berhasil ditambahkan.');
    }


    public function update(Request $request, Panduan $panduan)
    {
        $validated = $request->validate([
            'nama_panduan' => 'required|string|max:255',
            'peruntukan_halaman' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf|max:2048', // maksimal 2MB
        ]);

        if ($validated === false) {
            return redirect()->back()->withInput()->withErrors($request->all());
        }
        // Update data
        $panduan->nama_panduan = $request->nama_panduan;
        $panduan->peruntukan_halaman = $request->peruntukan_halaman;

        // Jika ada file baru diupload
        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($panduan->lokasi_file && Storage::disk('public')->exists($panduan->lokasi_file)) {
                Storage::disk('public')->delete($panduan->lokasi_file);
            }

            // Simpan file baru
            $filePath = $request->file('file')->store('panduan', 'public');
            $panduan->lokasi_file = $filePath;
        }

        $panduan->save();

        return redirect()->back()->with('success', 'Panduan berhasil diperbarui.');
    }


    public function destroy(Panduan $panduan)
    {
        // Hapus file jika ada
        if ($panduan->lokasi_file && Storage::disk('public')->exists($panduan->lokasi_file)) {
            Storage::disk('public')->delete($panduan->lokasi_file);
        }

        // Hapus data dari database
        $panduan->delete();

        return redirect()->back()->with('success', 'Panduan berhasil dihapus.');
    }
}
