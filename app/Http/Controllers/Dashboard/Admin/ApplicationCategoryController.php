<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationCategoryController extends Controller
{
    public function index()
    {
        $this->authorize('lihat kategori aplikasi', \App\Models\ApplicationCategory::class);

        return view('pages.dashboard.admin.application-categories');
    }

    public function store(Request $request)
    {
        $this->authorize('tambah kategori aplikasi', \App\Models\ApplicationCategory::class);

        $request->validate([
            'name' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'bg_color' => 'nullable|string',
        ]);
        $imagePath = null;

        if ($request->hasFile('image')) {
            $folderName = 'icon';
            // Generate unique file name
            $fileName = time() . '.' . $request->file('image')->getClientOriginalExtension();
            // Store the file and get the path
            $imagePath = $request->file('image')->storeAs($folderName, $fileName, 'public');
        }

        $category = \App\Models\ApplicationCategory::create([
            'name' => $request->name,
            'icon' => $fileName,
            'bg_color' => $request->bg_color
        ]);

        return redirect()->route('dashboard.admin.application-categories.index')->with('success', 'Category created successfully');
    }

    public function update(Request $request, $id)
    {
        $this->authorize('edit kategori aplikasi', \App\Models\ApplicationCategory::class);

        // Perbarui validasi untuk memastikan nama kategori yang baru unik kecuali untuk kategori yang sama
        $request->validate([
            'name' => 'required|string|unique:application_categories,name,' . $id,
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'bg_color' => 'nullable|string',
        ]);

        $category = \App\Models\ApplicationCategory::findOrFail($id);

        // Cek jika ada file baru untuk diunggah
        if ($request->hasFile('icon')) {
            // Hapus gambar lama
            Storage::disk('public')->delete('application-categories/' . $category->icon);

            // Simpan gambar baru dan perbarui kolom icon di kategori
            $fileName = time() . '.' . $request->file('icon')->getClientOriginalExtension();
            $request->file('icon')->storeAs('application-categories', $fileName, 'public');
            $category->icon = $fileName;
        }

        // Perbarui nama dan warna latar belakang kategori
        $category->name = $request->name;
        $category->bg_color = $request->bg_color;
        $category->save();

        return redirect()->route('dashboard.admin.application-categories.index')->with('success', 'Category updated successfully');
    }


    public function destroy($id)
    {
        $this->authorize('hapus kategori aplikasi', \App\Models\ApplicationCategory::class);

        $category = \App\Models\ApplicationCategory::findOrFail($id);
        $category->delete();

        return redirect()->route('dashboard.admin.application-categories.index')->with('success', 'Category deleted successfully');
    }
}
