<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomPermission; // Import CustomPermission

class PermissionController extends Controller
{
    public function index()
    {
        // Otorisasi dengan model CustomPermission
        $this->authorize('lihat permissions', CustomPermission::class);

        return view('pages.dashboard.admin.permissions');
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $this->authorize('tambah permissions', CustomPermission::class);

        $request->validate([
            'name' => 'required',
        ]);

        // Menggunakan CustomPermission untuk create permission baru
        $permission = CustomPermission::create(['name' => $request->name]);

        return redirect()->route('dashboard.admin.permissions.index');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        $this->authorize('edit permissions', CustomPermission::class);

        $request->validate([
            'name' => 'required',
        ]);

        // Menggunakan CustomPermission untuk update permission
        $permission = CustomPermission::find($id);
        $permission->name = $request->name;
        $permission->save();

        return redirect()->route('dashboard.admin.permissions.index');
    }

    public function destroy(string $id)
    {
        $this->authorize('hapus permissions', CustomPermission::class);

        // Menggunakan CustomPermission untuk delete permission
        $permission = CustomPermission::find($id);
        $permission->delete();

        return redirect()->route('dashboard.admin.permissions.index');
    }
}
