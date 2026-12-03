<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ResUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class CekUserController extends Controller
{
    //
    public function index()
    {
        return view('pages.dashboard.admin.cek-user');
    }

    public function getUsersData(Request $request)
    {
        $search = request('search')['value'] ?? null;

        $query = DB::table('users')->leftJoin('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
            ->leftJoin('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->select('users.*', 'roles.name as Roles');

        if ($search) {
            $search = strtolower($search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(users.name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(users.email) LIKE ?', ["%{$search}%"])
                    ->orWhereHas('roles', function ($r) use ($search) {
                        $r->whereRaw('LOWER(roles.name) LIKE ?', ["%{$search}%"]);
                    });
            });
        }

        $keyword = $request->email;
        // 👉 filter utama (WAJIB agar data keluar)
        if ($keyword) {
            $keywordLower = strtolower($keyword);

            // 1️⃣ EMAIL
            if (filter_var($keyword, FILTER_VALIDATE_EMAIL)) {

                $query->whereRaw('LOWER(users.email) LIKE ?', [
                    '%' . $keywordLower . '%'
                ]);
            }
            // 2️⃣ NIK (16 digit angka)
            elseif (ctype_digit($keyword) && strlen($keyword) === 16) {

                $query->where('users.nik', $keyword);
            }
            // 3️⃣ USERNAME / NAME
            else {

                $query->whereRaw('LOWER(users.name) LIKE ?', [
                    '%' . $keywordLower . '%'
                ]);
            }
        } else {
            // ❌ tanpa filter → kosong
            return response()->json([
                'draw' => $request->draw,
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
            ]);
        }

        $total = $query->count();

        $users = $query
            ->offset(request('start'))
            ->limit(request('length'))
            ->get();

        $data = $users->map(function ($row) {

            return [
                'nik'   => $row->nik,
                'name'   => $row->name,
                'email'  => $row->email,
                // 'roles'  => $row->roles->pluck('name')->implode(', '),

                // 👇 render action buttons
                'action' => view('users.action', compact('row'))->render(),
            ];
        });

        return response()->json([
            'draw' => request('draw'),
            'recordsTotal' => User::count(),
            'recordsFiltered' => $total,
            'data' => $data,
        ]);
    }

    public function verifEmail($id)
    {
        // $user = DB::table('users')->where('id',$id)->first();
        // $user->update([
        //     'email_verified_at' => now(),
        // ]);

        $user = DB::table('users')->where('id', $id)->first();

        DB::table('users')
            ->where('nik', $user->nik)
            ->update([
                'email_verified_at' => now(),
            ]);

        $user->sendUserWasVerifiedNotification();

        return redirect()->back()->with('success', 'Email sudah diverifikasi');
    }

    public function aktivasiUser($id)
    {
        $user = DB::table('users')->where('id', $id)->first();
        DB::table('users')
            ->where('nik', $user->nik)
            ->update([
            'deleted_at' => null,
        ]);

        return redirect()->back()->with('success', 'User sudah diaktivasi kembali');
    }
}
