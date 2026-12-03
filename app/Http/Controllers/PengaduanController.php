<?php

namespace App\Http\Controllers;

use App\Helpers\GuzzleHelper;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Helpers\NotifHelper;

class PengaduanController extends Controller
{
    private $client;
    private $baseUrl = 'https://api-mc.surabaya.go.id/api/mediacenter/';
    private $defaultHeaders;

    public function __construct(Client $client)
    {
        $this->client = $client;
        $this->defaultHeaders = [
            'Cookie' => 'laravel_session=njKlEUgYMlLzzoPjZVrl53INOaViFpXTFajyX2tV'
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        $roles = Auth()->user()->roles[0]->name;

        return view('pages.dashboard.pengaduan.index', compact('roles'));
    }

    public function checkTokenMedcen()
    {
        $token = session()->get('medcen_token');
        $isOPD = auth()->user()->roles[0]->name === 'OPD';
        $user = Auth::user();

        if (!$token) {
            $redirect = $isOPD ? route('dashboard.account.index') : route('dashboard.change-password', ['id' => $user->id]);
            $message = $isOPD ? 'Silahkan melakukan Ubah Password pada halaman Akun Saya untuk menyamakan Password dengan Mediacenter' : 'Silahkan melakukan Ubah Password pada halaman Lupa Password untuk menyamakan Password dengan Mediacenter';
            // $message = $isOPD ? 'Silahkan melakukan Ubah Password pada halaman Akun Saya untuk menyamakan Password dengan Mediacenter' : 'Silakan login terlebih dahulu. Apabila setelah login data pengaduan masih belum dapat diakses, silakan lakukan Ubah Password melalui menu Lupa Password agar sesuai dengan password Mediacenter.';
            return response()->json(['status' => false, 'message' => $message, 'redirect' => $redirect, 'is_opd' => $isOPD]);
        }

        return response()->json(['status' => true]);
    }

    private function makeRequest(string $method, string $endpoint, array $headers = [], array $options = [])
    {
        $url = $this->baseUrl . $endpoint;
        $mergedHeaders = array_merge($this->defaultHeaders, $headers);
        $options['headers'] = $mergedHeaders;

        $response = $this->client->request($method, $url, $options);
        return json_decode($response->getBody()->getContents(), true);
    }

    public function listPengaduan()
    {
        $token = session()->get('medcen_token');
        $data = $this->makeRequest('POST', 'keluhan', ['token' => $token]);

        // Mapping data berdasarkan role
        $pengaduanWarga = [];
        $pengaduanInstansi = [];

        if (isset($data['result']) && is_array($data['result'])) {
            foreach ($data['result'] as $item) {
                if (isset($item['role']) && $item['role'] === 'warga') {
                    $pengaduanWarga[] = $item;
                } elseif (isset($item['role']) && $item['role'] === 'instansi') {
                    $pengaduanInstansi[] = $item;
                }
            }
        }

        // Contoh: return response json untuk frontend
        return response()->json([
            'status' => $data['status'] ?? false,
            'warga' => $pengaduanWarga,
            'instansi' => $pengaduanInstansi,
            'userRole' => Auth()->user()->roles[0]->name,
            'result' => $data['result'] ?? [],
        ]);
    }

    public function listTabPengaduan(Request $request)
    {
        $token = session()->get('medcen_token');

        if (auth()->user()->roles[0]->name == 'OPD') {
            $roles = 'instansi';
        } else if (auth()->user()->roles[0]->name == 'User') {
            $roles = 'warga';
        } else {
            return response()->json(['status' => false, 'message' => 'Anda tidak memiliki hak akses untuk mengakses halaman ini']);
        }

        $tanggal_start = $request->input('tanggal_start') ? Carbon::parse($request->input('tanggal_start'))->format('Y-m-d') : null;
        $tanggal_end = $request->input('tanggal_end') ? Carbon::parse($request->input('tanggal_end'))->format('Y-m-d') : null;
        $response = Http::withHeaders([
            'token' => $token,
            'Cookie' => 'laravel_session=ZIgklsjo7WXBiNHpnSyKXJLtVmuc37kFEPmlV8VS',
        ])->asMultipart()->post('https://api-mc.surabaya.go.id/api/mediacenter/keluhan', [
            ['name' => 'page', 'contents' => $request->input('page')],
            ['name' => 'per_page', 'contents' => /* $request->input('per_page') */ 1000],
            ['name' => 'role', 'contents' => $roles],
            ['name' => 'status', 'contents' => $request->input('status')],
            ['name' => 'name', 'contents' => $request->input('name')],
            ['name' => 'nama_warga', 'contents' => $request->input('nama_warga')],
            ['name' => 'kecamatan_id', 'contents' => $request->input('kecamatan_id')],
            ['name' => 'kelurahan_id', 'contents' => $request->input('kelurahan_id')],
            ['name' => 'topik_id', 'contents' => $request->input('topik_id')],
            ['name' => 'kategori_id', 'contents' => $request->input('kategori_id')],
            ['name' => 'tanggal_start', 'contents' => $tanggal_start],
            ['name' => 'tanggal_end', 'contents' => $tanggal_end],
        ]);

        $data = $response->json();
        // dd($data);

        return response()->json([
            'status' => $data['status'] ?? false,
            'result' => $data['result'] ?? [],
        ]);
    }

    public function listTabTanggapan(Request $request)
    {
        $token = session()->get('medcen_token');

        $tanggal_start = $request->input('tanggal_start') ? Carbon::parse($request->input('tanggal_start'))->format('Y-m-d') : null;
        $tanggal_end = $request->input('tanggal_end') ? Carbon::parse($request->input('tanggal_end'))->format('Y-m-d') : null;

        $response = Http::withHeaders([
            'token' => $token,
        ])->asMultipart()->post('https://api-mc.surabaya.go.id/api/mediacenter/keluhan', [
            [
                'name' => 'page',
                'contents' => $request->page ?? ''
            ],
            [
                'name' => 'per_page',
                'contents' => 1000
            ],
            [
                'name' => 'role',
                'contents' => 'warga'
            ],
            [
                'name' => 'status',
                'contents' => $request->status ?? ''
            ],
            [
                'name' => 'name',
                'contents' => $request->name ?? ''
            ],
            [
                'name' => 'nama_warga',
                'contents' => $request->nama_warga ?? ''
            ],
            [
                'name' => 'kecamatan_id',
                'contents' => $request->kecamatan_id ?? ''
            ],
            [
                'name' => 'kelurahan_id',
                'contents' => $request->kelurahan_id ?? ''
            ],
            [
                'name' => 'topik_id',
                'contents' => $request->topik_id ?? ''
            ],
            [
                'name' => 'kategori_id',
                'contents' => $request->kategori_id ?? ''
            ],
            [
                'name' => 'tanggal_start',
                'contents' => $tanggal_start
            ],
            [
                'name' => 'tanggal_end',
                'contents' => $tanggal_end
            ],
        ]);

        $data = $response->json();

        return response()->json([
            'status' => $data['status'] ?? false,
            'userRole' => Auth()->user()->roles[0]->name,
            'result' => $data['result'] ?? [],
        ]);
    }

    public function detailPengaduan($id)
    {
        $token = session()->get('medcen_token');
        $uid = session()->get('medcen_uid');
        $id_opd_medcen = Auth()->user()->instansi_id_medcen;
        $id_kec_kel = Auth()->user()->is_kec_kel;
        $id_role = Auth()->user()->roles[0]->id;

        $response = $this->makeRequest('GET', 'keluhan/' . $id, ['token' => $token]);
        $data = $response['result'];

        $data['status_chat'] = false;
        $data['btn_delete'] = false;

        if($id_kec_kel){
            if ($data['instansi_id'] == $id_opd_medcen || $data['user_id'] == $uid){
                $data['status_chat'] = true;
            }
        } else{
            $data['status_chat'] = true;
        }

        if ($uid == $data['user_id'] && $data['status'] == 'BELUM DITANGGAPI') {
            $data['btn_delete'] = true;
        }

        $data['id_role'] = $id_role;

        $nama_warga = '';
        // if (auth()->user()->roles[0]->name == 'OPD') {
        //     $nama_warga = $data['nama_warga'] == "" ? '-' : $data['nama_warga'];
        // } else {
        //     $nama_warga = $data['nama_nik'] == "" ? '-' : $data['nama_nik'];
        // }
        // if ($data['nama_warga'] == "" && $data['nama_nik'] == "" && $data['nama_author'] == "") {
        //     $nama_warga = '-';
        // } else if ($data['nama_warga'] == "" && $data['nama_nik'] == ""){
        //     $nama_warga = $data['nama_author'];
        // } elseif ($data['nama_warga'] == "") {
        //     $nama_warga = $data['nama_nik'];
        // } else{
        //     $nama_warga = $data['nama_warga'];
        // }

        $nama_warga = $data['nama_warga'] ?: ($data['nama_nik'] ?: ($data['nama_author'] ?: '-'));

        $renderContent = '<div class="information-content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold mb-0">Instansi Perangkat Daerah</label>
                                                <div class="form-control-plaintext py-1">' . $data['instansi'] . '</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold mb-0">Nama Warga</label>
                                                <div class="form-control-plaintext py-1">' . $nama_warga . '</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold mb-0">Kategori Pengaduan</label>
                                                <div class="form-control-plaintext d-flex align-items-center py-1">
                                                    <span class="badge bg-info me-2">' . $data['kategori'] . '</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold mb-0">Nomor Telepon</label>
                                                <div class="form-control-plaintext py-1">' . ($data['telepon'] == false ? '-' : $data['telepon']) . '</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold mb-0">Topik Pengaduan</label>
                                                <div class="form-control-plaintext py-1">' . $data['topik'] . '</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold mb-0">Alamat Email</label>
                                                <div class="form-control-plaintext py-1">' . $data['email'] . '</div>
                                            </div>
                                        </div>
                                    </div>';
        if (auth()->user()->roles[0]->name == 'OPD') {
            $renderContent .= '<div class="row">
                                                                        <div class="col-md-6">
                                                                            <div class="mb-3">
                                                                                <label class="form-label fw-bold mb-0">Tanggal Pengaduan</label>
                                                                                <div class="form-control-plaintext py-1">' . $data['tanggal_keluhan'] . '</div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <div class="mb-3">
                                                                                <label class="form-label fw-bold mb-0">Jenis Kelamin</label>
                                                                                <div class="form-control-plaintext py-1">' . $data['jenis_kelamin'] . '</div>
                                                                            </div>
                                                                        </div>
                                                                    </div>';
        }

        $renderContent .= '  <div class="mb-3">
                                        <label class="form-label fw-bold mb-0">Isi Pengaduan</label>
                                        <div class="form-control-plaintext bg-light px-3 rounded py-2">
                                        ' . $data['keluhan'] . '
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Lokasi Kejadian</label>
                                        <div class="card">
                                            <div class="card-body p-0">
                                                <div id="mapDetail" style="height: 150px; background-color: #e9ecef;"
                                                    class="rounded">
                                                    <div class="d-flex justify-content-center align-items-center h-100 text-muted">
                                                        <i class="fas fa-map-marker-alt me-2"></i>Peta Lokasi
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-light p-2">
                                                <div class="mb-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <div>
                                                            <small class="text-muted d-block">Alamat Lengkap:</small>
                                                            <strong>' . ($data['alamat'] == false ? '-' : $data['alamat']) . '</strong>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row g-2">
                                                    <div class="col-md-6">
                                                        <small class="text-muted d-block">Kecamatan:</small>
                                                        <strong>Kecamatan ' . $data['kecamatan'] . '</strong>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <small class="text-muted d-block">Kelurahan:</small>
                                                        <strong>Kelurahan ' . $data['kelurahan'] . '</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>';
        if ($data['foto']) {
            $renderContent .=  '<div class="mb-3">
                                            <label class="form-label fw-bold">Lampiran</label>
                                            <div class="row g-2">
                                                <div class="col-md-6 col-12">
                                                    <div class="card h-100 border">
                                                        <img src="' . $data['foto'] . '" class="card-img-top"
                                                            alt="Lampiran 1">
                                                        <div class="card-footer p-2 bg-light">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <small class="text-muted">foto1</small>
                                                                <a href="' . $data['foto'] . '" target="_blank" class="btn btn-sm btn-outline-danger">
                                                                    <i class="fas fa-download"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>';
        }
        $renderContent .= '</div>';

        return response()->json(['content' => $renderContent, 'data' => $data]);
    }

    public function masterKategori()
    {
        $data = $this->makeRequest('GET', 'kategori');

        // Urutkan berdasarkan name
        usort($data['result'], function ($a, $b) {
            return strcmp($a['name'] ?? '', $b['name'] ?? '');
        });

        return response()->json($data);
    }

    public function masterTopik()
    {
        $data = $this->makeRequest('GET', 'topik');

        // Urutkan berdasarkan name
        usort($data['result'], function ($a, $b) {
            return strcmp($a['name'] ?? '', $b['name'] ?? '');
        });

        // Format untuk select2
        // $formatted = array_map(function ($item) {
        //     return [
        //         'id' => $item['id'],
        //         'name' => $item['name']
        //     ];
        // }, $data['result']);

        // return response()->json(['result' => $formatted]);
        return response()->json($data);
    }

    public function masterInstansi()
    {
        $data = $this->makeRequest('POST', 'get_instansi');
        return response()->json($data);
    }

    public function masterJenisTopik()
    {
        $data = $this->makeRequest('GET', 'topik');
        return response()->json($data);
    }

    public function masterKecamatan()
    {
        $data = $this->makeRequest('GET', 'kecamatan');
        return response()->json($data);
    }

    public function masterKelurahan(Request $request)
    {
        $idKecamatan = $request->input('idKecamatan');
        if (!$idKecamatan) {
            return response()->json(['error' => 'idKecamatan is required'], 400);
        }
        $data = $this->makeRequest('GET', 'kelurahan?id_kec=' . $idKecamatan);
        return response()->json($data);
    }
    public function masterStatus()
    {
        $data = $this->makeRequest('GET', 'status_list');
        return response()->json($data);
    }

    public function masterChannel()
    {
        $data = $this->makeRequest('GET', 'channel');
        return response()->json($data);
    }

    public function listTanggapan($id)
    {
        $token = session()->get('medcen_token');
        $data = $this->makeRequest('POST', 'tanggapan?keluhan_id=' . $id . '', ['token' => $token]);
        return response()->json($data);
    }
    public function insertTanggapan(Request $request)
    {
        // try {
        $client = new Client();

        // Ambil token dari session
        $token = session()->get('medcen_token');
        if (!$token) {
            return response()->json([
                'status' => false,
                'message' => 'Token tidak ditemukan. Silakan login kembali.',
            ], 401);
        }

        // Validasi input
        $request->validate([
            'tanggapan' => 'required|string',
            'keluhan_id' => 'required|integer',
            'foto' => 'nullable|file|mimes:jpg,jpeg,png|max:1024', // Foto opsional

            'tanggal_tindak_lanjut' => 'nullable',
            'pukul_tindak_lanjut' => 'required_with:tanggal_tindak_lanjut', // ✅ WAJIB kalau tanggal ada
        ]);
        // Siapkan data multipart
        $multipart = [
            [
                'name' => 'tanggapan',
                'contents' => $request->input('tanggapan'),
            ],
            [
                'name' => 'keluhan_id',
                'contents' => $request->input('keluhan_id'),
            ],
        ];

        //tambahkan jika ada tanggal tindak lanjut
        if ($request->filled('tanggal_tindak_lanjut')) {
            $tgl = $request->input('tanggal_tindak_lanjut') . $request->input('pukul_tindak_lanjut');
            $tanggal = Carbon::parse($tgl)->format('Y-m-d H:i');
            $multipart[] = [
                'name' => 'tanggal_tindak_lanjut',
                'contents' => $tanggal,
            ];
        }

        // Tambahkan file foto jika ada
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $multipart[] = [
                'name' => 'foto',
                'contents' => Utils::tryFopen($foto->getRealPath(), 'r'),
                'filename' => $foto->getClientOriginalName(),
                'headers' => [
                    'Content-Type' => $foto->getMimeType(),
                ],
            ];
        }

        // Kirim permintaan ke API
        $response = $client->request('POST', 'https://api-mc.surabaya.go.id/api/mediacenter/balas_riwikan', [
            'headers' => [
                'token' => $token,
                'Cookie' => 'laravel_session=FBPA4fKNPq1uzpNyhQ2YyiiEqUE3I62xr7smJFMc',
            ],
            'multipart' => $multipart,
        ]);

        // Decode respons dari API
        $result = json_decode($response->getBody(), true);

        //send notif
        $user = Auth::user();
        if (isset($request->nik)) {
            $title = 'Balasan baru dari '.$user->name;
            $body = 'Anda mendapat balasan baru untuk pengaduan '.$request->no_tiket. ': "'. $request->tanggapan.'"';

            // buat request baru ke route API
            $res = NotifHelper::pushNotif($request->nik, $title, $body);

        }

        // Kembalikan respons sukses
        return response()->json([
            'status' => true,
            'message' => 'Tanggapan berhasil ditambahkan.',
            'data' => $result,
        ], 200);
        // } catch (RequestException $e) {
        //     // Tangani error dari API
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Gagal menambahkan tanggapan.',
        //         'error' => $e->getMessage(),
        //     ], 500);
        // }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required',
            'instansi' => 'required',
            'topik' => 'required',
            'isi_pengaduan' => 'required',
            'location' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'kecamatan' => 'required',
            'kelurahan' => 'required',
            'lampiran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:1024',
        ], [
            'lampiran.required' => 'Maaf, file maksimal 1024 KB.',     // saat file kosong
        ]);
        try {
            $client = new Client();

            $lampiran = $request->file('lampiran');

            $multipart = [
                ['name' => 'keluhan', 'contents' => $request->isi_pengaduan ?? ''],
                ['name' => 'tanggal_keluhan', 'contents' => now()->format('Y-m-d H:i') ?? ''],
                ['name' => 'kecamatan', 'contents' => $request->kecamatan ?? ''],
                ['name' => 'kelurahan', 'contents' => $request->kelurahan ?? ''],
                ['name' => 'latitude', 'contents' => $request->latitude ?? ''],
                ['name' => 'longitude', 'contents' => $request->longitude ?? ''],
                ['name' => 'alamat', 'contents' => $request->location ?? ''],
                ['name' => 'topik_id', 'contents' => $request->topik ?? ''],
                ['name' => 'kategori_id', 'contents' => $request->kategori ?? ''],
                ['name' => 'instansi_id', 'contents' => $request->instansi ?? ''],
                ['name' => 'channel_id', 'contents' => $request->channel_id ?? ''],
                ['name' => 'konten', 'contents' => $request->isi_pengaduan ?? ''],
                ['name' => 'judul', 'contents' => $request->judul ?? ''],
                ['name' => 'social_media', 'contents' => $request->social_media ?? ''],
                ['name' => 'jenis_kelamin', 'contents' => $request->jenis_kelamin ?? ''],
                ['name' => 'nomor_telepon', 'contents' => $request->telepon ?? ''],
                ['name' => 'nama', 'contents' => $request->nama_warga ?? ''],
                [
                    'name' => 'foto',
                    'contents' => Utils::tryFopen($lampiran->getRealPath(), 'r'),
                    'filename' => $lampiran->getClientOriginalName(),
                    'headers' => ['Content-Type' => $lampiran->getMimeType()]
                ],
            ];

            $response = $client->request('POST', 'https://api-mc.surabaya.go.id/api/mediacenter/bikin_keluhan', [
                'headers' => [
                    'token' => session()->get('medcen_token')
                    // 'token' => 'access_token_294639a0346a95547401798f4446537a0d0fa10a'
                ],
                'multipart' => $multipart,
            ]);

            $result = json_decode($response->getBody(), true);
            return response()->json([
                'message' => 'Pengaduan berhasil dikirim.',
                'data' => $result
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal mengirim pengaduan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        try {
            $client = new Client();

            // Ambil token dari session
            $token = session()->get('medcen_token');
            if (!$token) {
                return response()->json([
                    'message' => 'Token tidak ditemukan. Silakan login kembali.',
                ], 401);
            }

            // Header untuk autentikasi
            $headers = [
                'token' => $token,
            ];

            // Data yang akan dikirim
            $options = [
                'multipart' => [
                    [
                        'name' => 'keluhan_id',
                        'contents' => $id, // ID pengaduan yang akan dihapus
                    ],
                ],
            ];

            // Kirim permintaan ke API
            $response = $client->request('POST', 'https://api-mc.surabaya.go.id/api/mediacenter/hapus_keluhan', [
                'headers' => $headers,
                'multipart' => $options['multipart'],
            ]);

            // Decode respons dari API
            $result = json_decode($response->getBody(), true);

            // Kembalikan respons sukses
            return response()->json([
                'message' => 'Pengaduan berhasil dihapus.',
                'data' => $result,
            ], 200);
        } catch (RequestException $e) {
            // Tangani error dari API
            return response()->json([
                'message' => 'Gagal menghapus pengaduan.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function selesaikanPengaduan($id)
    {
        $token = session()->get('medcen_token');
        $response = Http::withHeaders([
            'token' => $token,
            'Cookie' => 'laravel_session=ZIgklsjo7WXBiNHpnSyKXJLtVmuc37kFEPmlV8VS',
        ])->asMultipart()->post('https://api-mc.surabaya.go.id/api/mediacenter/keluhan_selesai', [
            ['name' => 'id_keluhan', 'contents' => $id],
        ]);

        $data = $response->json();
        if ($data['status']) {
            return response()->json([
                'message' => 'Berhasil menyelesaikan Pengaduan',
                'status' => true,
            ]);
        }else{
            return response()->json([
                'message' => 'Gagal menyelesaikan Pengaduan',
                'status' => false,
            ]);
        }
    }

    public function deletePengaduan(Request $request)
    {
        $token = session()->get('medcen_token');
        $pengaduanId = $request->input('pengaduanId');
        $response = Http::withHeaders([
            'token' => $token,
            // 'Cookie' => 'laravel_session=ZIgklsjo7WXBiNHpnSyKXJLtVmuc37kFEPmlV8VS',
        ])->asForm()->post('https://api-mc.surabaya.go.id/api/mediacenter/hapus_keluhan', [
            'keluhan_id' => $pengaduanId,
        ]);

        $data = $response->json();
        if ($data['status']) {
            return response()->json([
                'message' => $data['result']['message'],
                'status' => true,
            ]);
        }else{
            return response()->json([
                'message' => $data['result']['message'],
                'status' => false,
            ]);
        }
    }
}
