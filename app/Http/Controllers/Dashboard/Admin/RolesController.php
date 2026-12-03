<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomRole;  // Menggunakan CustomRole

class RolesController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('lihat roles', CustomRole::class);

        return view('pages.dashboard.admin.roles');
    }

    public function store(Request $request)
    {
        $this->authorize('tambah roles', CustomRole::class);

        $request->validate([
            'name' => 'required',
            'permissions' => 'array',
        ]);

        if (!$request->permissions) {
            $request->permissions = [];
        }

        // ! menggunakan CustomRole untuk create role baru
        $role = CustomRole::create(['name' => $request->name]);

        $role->syncPermissions($request->permissions);

        return redirect()->route('dashboard.admin.roles.index');
    }

    public function update(Request $request, $id)
    {
        $this->authorize('edit roles', CustomRole::class);

        $request->validate([
            'name' => 'required',
            'permissions' => 'array',
        ]);

        if (!$request->permissions) {
            $request->permissions = [];
        }

        // ! menggunakan CustomRole untuk update role
        $role = CustomRole::find($id);
        $role->name = $request->name;
        $role->save();

        $role->syncPermissions($request->permissions);

        return redirect()->route('dashboard.admin.roles.index');
    }

    public function destroy($id)
    {
        $this->authorize('hapus roles', CustomRole::class);

        // Menggunakan CustomRole untuk delete role
        $role = CustomRole::find($id);
        $role->permissions()->detach();
        $role->delete();

        return redirect()->route('dashboard.admin.roles.index');
    }
}
