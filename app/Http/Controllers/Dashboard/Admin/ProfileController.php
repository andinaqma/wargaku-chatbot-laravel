<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        // dd($id);
        $id = Auth::user()->id;
        $user = User::with('address')->find($id);
        // dd($user);
        return view('pages.dashboard.profile-public', compact('user'));
    }
}
