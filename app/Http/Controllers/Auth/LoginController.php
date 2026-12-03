<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\TokenAuthenticator;
use App\Helpers\TokenHelper;
use App\Helpers\TokenMedcen;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Services\LoginService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    protected $redirectTo = RouteServiceProvider::HOME;

    public function index(Request $request)
    {
        $redirect = TokenHelper::authenticate($request,$this->redirectTo);
        if ($redirect) {
            return $redirect;
        }

        return view('pages.auth.login', ['admin' => 0]);
    }

    // public function adminLogin()
    // {
    //     return view('pages.auth.login', ['admin' => 1]);
    // }

    public function login(LoginRequest $request, LoginService $service)
    {
        // * menjalankan service login menggunakan parameter NIK dan password
        $redirect = request()->session()->pull('client', []);

        $result = $service->login($request->only('username', 'password'), 'https://api-mc.surabaya.go.id/api/mediacenter/login');

        // * menjalankan service login menggunakan parameter email dan password
        // $result = $service->login($request->only('email', 'password'), 'https://api-mc.surabaya.go.id/api/mediacenter/login');
        if (isset($result['status']) && $result['status'] == 'unverified') {
            return back()
                ->withInput()
                ->with('unverified_email', $result['message']); // INI YANG NGIRIM KE BLADE
        }
        if ($result['success']) {
            TokenMedcen::generateToken($request,'https://api-mc.surabaya.go.id/api/mediacenter/login');
			if (array_key_exists("client_id", $redirect)) {
				# code...
				// $app = new \App\Models\Application();

				$id = $redirect['client_id'];

				$app = \App\Models\Application::where('oauth_clients_id', $id)->get()->first();
				if ($app->iframe) {
					# code...
					return redirect()->route('landing.one-page',$app->slug);
				}else{
					// dd('kesini');
					return redirect()->away($app->auth_url);
				}
			}else {
				# code...
				return redirect()->route($result['redirect']);
			}

        }



        return back()->withErrors(['email' => $result['message']]);
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        Auth::logout();
        return redirect()->route('landing.index');
    }
}
