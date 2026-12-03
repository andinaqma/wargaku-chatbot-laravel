<?php

namespace App\Http\Controllers\Dashboard\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomOauthClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Client;
use Laravel\Passport\ClientRepository;

class PengaturanController extends Controller
{
    public function index()
    {
        // dd('kesini');
        return view('pages.dashboard.admin.pengaturan');
    }
}
