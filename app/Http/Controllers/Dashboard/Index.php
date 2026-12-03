<?php

namespace App\Http\Controllers\Dashboard;

use App\Helpers\GuzzleHelper;
use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\ApplicationCategory;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Index extends Controller
{
    public function index(Request $request)
    {
        // if (
        //     auth()->check()
        //     && auth()->user()->hasAnyRole(['OPD', 'Asisten', 'sdo', 'Admin'])
        //     && !session()->has('showModal')
        // ) {
        //     session()->flash('showModal', true);
        // }

        return view('pages.dashboard.index');
    }


    public function getApplications(Request $request)
    {
        $search = $request->input('layanan');
        $applicationCategories = ApplicationCategory::with(['applications' => function ($query) use ($search) {
            if ($search) {
                $query->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($search) . '%']);
            }
        }])->get();

        $applicationsFound = false;

        // Membuat HTML sebagai string
        $html = '';

        foreach ($applicationCategories as $category) {
            if ($category->applications->isNotEmpty()) {
                $applicationsFound = true;
                $html .= '<div class="p-5">';
                $html .= '<div class="flex">';
                $icon = file_exists(public_path('images/icon/' . $category->name . '.svg'))
                    ? file_get_contents(public_path('images/icon/' . $category->name . '.svg'))
                    : '';
                $html .= '<i class="pl-2 pb-3 pt-1 pr-2 w-10 opacity-80">' . $icon . '</i>';
                $html .= '<h3 class="font-medium text-2xl mb-5 text-graytitle dark:text-white">' . $category->name . '</h3>';
                $html .= '</div>';
                $html .= '<div class="grid grid-cols-1 gap-15 sm:grid-cols-2 md:grid-cols-3 pb-20">';

                foreach ($category->applications as $appValue) {
                    $onclick = '';
                    if ($appValue->name === 'Cek Gamis') {
                        $onclick = 'onclick="openGamisModal(event)"';
                    } elseif ($appValue->name === 'Media Center') {
                        $onclick = 'onclick="openPengaduanModal(event)"';
                    } else {
                        $onclick = 'target="_blank"';
                    }

                    $html .= '<a href="' . $appValue->auth_url . '" ' . $onclick .
                        ' class="flex flex-col items-center justify-center bg-white shadow-md rounded-md transition ease-in-out delay-100 hover:scale-105 duration-300" ' .
                        ' style="background-color: ' . $category->bg_color . '">';
                    $html .= '<div class="relative" style="top: 10px;">
                                <input id="default-checkbox" type="checkbox" value="" class="check-bookmark w-4 h-4 rounded">
                            </div>';
                    $html .= '<img class="max-h-48 translate-y-7 animate-fade-up" src="' . $appValue->image . '" alt="subcategory" />';
                    $html .= '<div class="text-lg w-50 text-center font-medium bg-primaryRed text-white p-3 rounded-md shadow-md translate-y-7 hover:opacity-90 mb-3">' .
                        $appValue->name . '</div>';
                    $html .= '<div class="h-28 p-5 mt-5 overflow-hidden">';
                    $html .= '<p class="text-sm w-full h-full leading-relaxed text-center overflow-y-scroll scrollable-content">' .
                        $appValue->description . '</p>';
                    $html .= '</div></a>';
                }
                $html .= '</div></div>';
            }
        }

        if (!$applicationsFound) {
            $html .= '<div class="p-5 text-center">';
            $html .= '<h3 class="text-lg font-semibold text-black">Tidak ada layanan.</h3>';
            $html .= '</div>';
        }
        return response($html);
    }

    public function cekGamis(Request $request)
    {
        $nik = Auth::user()->nik;
        $client = new Client();
        $url = 'https://api.surabaya.go.id/integrasi/api/padat-karya/cek-status-miskin?nik=' . $nik;

        $username = 'wargaku';
        $password = 'Yta62@p(K1';
        $auth = base64_encode("$username:$password");
        $headers = [
            'Authorization' => 'Basic ' . $auth
        ];

        try {
            $response = $client->request('GET', $url, ['headers' => $headers]);
            $response = json_decode($response->getBody(), true);
            return response()->json([ 'status' => $response['status'], 'message' => $response['message'], 'data' => $response['data'] ]);
        } catch (RequestException $e) {
            return response()->json([ 'status' => false, 'message' => $e->getMessage() ]);
        }
    }
    // public function index()
    // {
    //     // $bearerToken = session()->get('oauth_credentials')
    //     $applicationCategories = \App\Models\ApplicationCategory::with('applications')->get();

    //     // return view('pages.dashboard.index', compact('applicationCategories', 'bearerToken'));
    //     return view('pages.dashboard.index', compact('applicationCategories'));
    // }

    // public function testingPassport()
    // {
    //     $bearerToken = session()->get('oauth_credentials');
    //     $guzzle = new GuzzleHelper();
    //     $res = $guzzle->get('http://127.0.0.1:8000/api/v1/user', [], $bearerToken);
    //     return ResponseHelper::sanitize($res['status'], $res['message'], $res['data']);
    // }
}
