<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Auth;
use App\Helpers\GuzzleHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\StoreUserMedcen;
use App\Models\User;
use App\Services\RegisterService;
use Illuminate\Http\Request;

use function PHPSTORM_META\map;

class UpdateUserMedcenController extends Controller
{
    /**
     * Menampilkan halaman update profil untuk user Media Center.
     *
     * Fungsi ini mengambil data profil user dari session dan Media Center API,
     * kemudian menampilkan form update profil dengan data tersebut.
     *
     * @return \Illuminate\View\View Halaman form update profil
     */
    public function index()
    {
        // Ambil data dari session yang disimpan saat proses login
        $statusFromMedcen = session()->get('status_from_medcen');
        $resBody = session()->get('res_body');
        $userPassword = session()->get('user_password');

        // Ambil data profil lengkap dari API Media Center
        $guzzleHelper = new GuzzleHelper();
        // $profileMedcenApi = $guzzleHelper->get('https://mediacenter.surabaya.go.id/api/profile', [], ['access-token' => $resBody['access_token']]);
        $profileMedcenApi = $guzzleHelper->get('https://api-mc.surabaya.go.id/api/mediacenter/profile', [], ['token' => $resBody['access_token']]);

        $profileMedcen = $profileMedcenApi['result'];
        // Set default jika kelurahan_id atau kecamatan_id null/kosong array
        if (empty($profileMedcen['kelurahan_id'])) {
            $profileMedcen['kelurahan_id'] = [
                'id' => 184,
            ];
        }
        if (empty($profileMedcen['kecamatan_id'])) {
            $profileMedcen['kecamatan_id'] = [
                'id' => 41,
            ];
        }        // Tampilkan form update profil dengan data yang sudah diambil

        if ($profileMedcen['nik'] == false) {
            $editable = true;
        } else {
            $editable = false;
        }

        return view('pages.auth.update-user-medcen', compact('statusFromMedcen', 'profileMedcen', 'userPassword', 'editable'));
    }

    /**
     * Memproses update data profil user Media Center.
     *
     * Fungsi ini menyimpan data profil yang diupdate ke database lokal,
     * menghapus data sementara dari session, dan mengarahkan user ke halaman login.
     *
     * @param RegisterRequest $request Request yang sudah divalidasi
     * @param RegisterService $service Service untuk memproses registrasi
     * @param User $model Model User untuk interaksi dengan database
     * @return \Illuminate\Http\RedirectResponse Redirect ke halaman login atau kembali ke form
     */
    public function store(RegisterRequest $request, RegisterService $service, User $model)
    {
        // Update data user menggunakan service
        $result = $service->updateMedcenRegister($request->all(), $model);

        // Jika update gagal, kembali ke form dengan pesan error
        if (!$result['success']) {
            return redirect()
                ->back()
                ->with('error', 'Registrasi Gagal');
        }

        $user = User::where('email', $request->email)->first();
        Auth::login($user);

        // Hapus data sementara dari session
        session()->forget([
            'status_from_medcen',
            'res_body'
        ]);

        // Redirect ke halaman login dengan pesan sukses
        return redirect()
            // ->route('login')
            ->route('verification.notice');
            // ->with('success', 'User sudah diupdate. Silahkan login kembali.');
    }
}
