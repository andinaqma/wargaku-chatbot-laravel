<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Services\RegisterService;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function index()
    {
        $client = new \GuzzleHttp\Client();

        $kecamatan = json_decode($client->request('GET', 'https://api-mc.surabaya.go.id/api/mediacenter/kecamatan')->getBody());

        return view('pages.auth.register', [
            'kecamatan' => $kecamatan->result,
        ]);
    }

    public function getKelurahan($id_kec)
    {
        $client = new \GuzzleHttp\Client();

        $kelurahan = json_decode($client->request('GET', 'https://api-mc.surabaya.go.id/api/mediacenter/kelurahan/?id_kec=' . $id_kec)->getBody());

        return response()->json($kelurahan->result);
    }

    public function register(RegisterRequest $request, RegisterService $service, User $model)
    {
        $result = $service->webRegister($request->all(), $model);

        if (!$result['success']) {
            return back()->withErrors($result['message']);
        }

        return redirect()->route('login')->with('success', $result['message']);
    }

    public function cekNIK(Request $request)
    {
        abort(404, 'File tidak ditemukan.');
        $nik = $request->input('nik');

        $client = new Client();

        try {
            $response = $client->post('https://api.surabaya.go.id/integrasi/api/cek-nik-sby', [
                'headers' => [
                    'user' => 'kependudukan@2022',
                    'password' => '887trw'
                ],
                'multipart' => [
                    [
                        'name' => 'nik',
                        'contents' => $nik
                    ]
                ]
            ]);

            $body = $response->getBody();
            $data = json_decode($body, true);
            if ($data['status'] == false) {
                return response()->json([
                    'status' => false,
                    'message' => $data['message']
                ]);
            }
            return response()->json([
                'status' => $data['status'],
                'result' => $data['data']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat memeriksa NIK.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function cekNIKEnc(Request $request)
    {
        $is_update_medcen = $request->input('is_update_medcen');

        $request->validate([
            'nik'        => 'required',
            'tgl_lahir'  => $is_update_medcen ? 'nullable' : 'required|date',
            'captcha'    => $is_update_medcen ? 'nullable' : 'required|captcha'
        ], [
            'captcha.required' => 'Captcha wajib diisi',
            'captcha.captcha'  => 'Captcha salah'
        ]);

        $nik = decrypt($request->input('nik'));

        $client = new Client();
        $multipart = [
            [
                'name' => 'nik',
                'contents' => $nik
            ]
        ];

        if (!$is_update_medcen) {
            $multipart[] = [
                'name' => 'tgl_lahir',
                'contents' => $request->input('tgl_lahir')
            ];
        }
    

        try {
            $response = $client->post('https://api.surabaya.go.id/integrasi/api/cek-nik-sby', [
                'headers' => [
                    'user' => 'kependudukan@2022',
                    'password' => '887trw'
                ],
                'multipart' => $multipart
            ]);

            $body = $response->getBody();
            $data = json_decode($body, true);
            if ($data['status'] == false) {
                return response()->json([
                    'status' => false,
                    'message' => $data['message']
                ]);
            }
            return response()->json([
                'status' => $data['status'],
                'result' => $data['data']
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat memeriksa NIK.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function encryptNIK(Request $request)
    {
        $enc = encrypt($request->nik);
        return response()->json(['success' => true, 'encrypted' => $enc]);

    }

    
}


