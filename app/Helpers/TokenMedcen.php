<?php

namespace App\Helpers;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TokenMedcen
{
    public static function generateToken($request,$url)
    {
        $arrayData = $request->all();
        $username = $arrayData['username'];
        $password = $arrayData['password'];
        $email = User::where('email', $username)
                ->orWhere('nik', $username)
                ->first();
        if (!$email) {
            return ['success' => false, 'message' => 'Email tidak ditemukan'];
        }
        $email = $email->email;
        $guzzleHelper = new GuzzleHelper();
        $response = $guzzleHelper->post($url, [
            'user' => $email,
            'password' => $password
        ]);
        if (!$response['status']) {
            return ['success' => false, 'message' => $response['message']];
        }
        session()->put('medcen_token', $response['access_token']);
        session()->put('medcen_uid', $response['uid']);
    }

    public static function generateTokenMobile($request,$url)
    {
        // dd($request);
        $user = DB::table('users')->where('username', $request->username)->orWhere('nik', $request->username)->orWhere('email', $request->username)->first();
        // dd($user['data']['user'],$request,$url);
        // $email = $request->username;
        $email = isset($user) ? $user->email : $request->username;
        $password = $request->password;
        $guzzleHelper = new GuzzleHelper();
        $response = $guzzleHelper->post($url, [
            'user' => $email,
            'password' => $password
        ]);

        if($response['status'])
        {
            $data = ['access_token' => $response['access_token'], 'uid' => $response['uid'], 'id_instansi' => $response['id_instansi']];
        }
        return $data ?? null;
    }
}
