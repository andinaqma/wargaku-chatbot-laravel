<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChangePasswordController extends Controller
{
    public function index()
    {
        // dd($id);
        // $id = Crypt::decrypt($id);
        $id = Auth::user()->id;
        $user = User::with('address')->find($id);
        return view('pages.dashboard.change-password', compact('user'));
    }
}
