<?php

use App\Http\Controllers\Dashboard\PanduanController;
use App\Http\Controllers\PengaduanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\FileDownloadController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// ? route root
Route::get('/', [App\Http\Controllers\LandingController::class, 'index'])->name('landing.index');
Route::get('/app-list', [App\Http\Controllers\LandingController::class, 'appList'])->name('landing.app-list');
Route::get('/cfd', [App\Http\Controllers\LandingController::class, 'cfd'])->name('landing.cfd');
Route::get('/one-page/{slug}', [App\Http\Controllers\LandingController::class, 'one_page'])->name('landing.one-page');
// Route::post('/one-page-event', [App\Http\Controllers\LandingController::class, 'one_page_event'])->name('landing.one-page-event');
Route::get('/one-page-event/{id}', [App\Http\Controllers\LandingController::class, 'one_page_event'])->name('landing.one-page-event');
Route::get('kebijakan-privasi', [App\Http\Controllers\LandingController::class, 'kebijakanPrivasi'])->name('landing.kebijakan-privasi');
Route::get('faq', [App\Http\Controllers\LandingController::class, 'faq'])->name('landing.faq');
Route::get('/event', [App\Http\Controllers\LandingController::class, 'event'])->name('event');
Route::get('/informasi', [App\Http\Controllers\LandingController::class, 'informasi'])->name('informasi');
Route::get('/peta-coba', [App\Http\Controllers\LandingController::class, 'peta_coba'])->name('peta-coba');
Route::get('/search-lokasi', [App\Http\Controllers\PetaController::class, 'searchLokasi']);
Route::get('/peta', [App\Http\Controllers\LandingController::class, 'peta'])->name('peta');
Route::get('/get-sidebar-peta', [App\Http\Controllers\PetaController::class, 'get_sidebar_peta'])->name('get-sidebar-peta');
Route::get('/lokasi-peta/{id}', [App\Http\Controllers\PetaController::class, 'lokasi_peta'])->name('lokasi-peta');
Route::get('/data-stunting', [App\Http\Controllers\LandingController::class, 'dataStunting'])->name('data-stunting');
Route::post('/load-events', [App\Http\Controllers\LandingController::class, 'loadEvents'])->name('event.load');
Route::get('/load-events-page', [App\Http\Controllers\LandingController::class, 'loadEventsPage'])->name('event.load.page');
Route::get('/detail-event/{id}', [App\Http\Controllers\LandingController::class, 'detailEvent'])->name('event.detail');
Route::get('/bookmark', [App\Http\Controllers\LandingController::class, 'bookmark'])->name('bookmark');
Route::post('/set-bookmark', [App\Http\Controllers\LandingController::class, 'setBookmark'])->name('setBookmark');
Route::post('/unset-bookmark', [App\Http\Controllers\LandingController::class, 'unsetBookmark'])->name('unsetBookmark');

Route::post('/cek-nik-survey', [App\Http\Controllers\SurveyController::class, 'cekNik'])->name('cekNik');
Route::post('/list-pertanyaan-survey', [App\Http\Controllers\SurveyController::class, 'listPertanyaan'])->name('listPertanyaan');
Route::post('/save-survey', [App\Http\Controllers\SurveyController::class, 'saveSurvey'])->name('saveSurvey');

Route::get('/update-user-media-center-mobile', [App\Http\Controllers\Auth\UpdateUserMedcenMobileController::class, 'index'])->name('update.user.media-center-mobile');
Route::POST('/update-user-media-center-mobile/store', [App\Http\Controllers\Auth\UpdateUserMedcenMobileController::class, 'store'])->name('update.user.media-center-mobile.store');

Route::prefix('pengaduan')->name('pengaduan.')->group(function () {
    Route::get('/', [PengaduanController::class, 'index'])->name('index');
    Route::post('/store', [PengaduanController::class, 'store'])->name('store');
    Route::delete('/pengaduan/{id}', [PengaduanController::class, 'destroy'])->name('destroy');
    Route::get('/check-token-medcen', [PengaduanController::class, 'checkTokenMedcen'])->name('checkTokenMedcen');
    Route::get('/list-pengaduan', [PengaduanController::class, 'listPengaduan'])->name('listPengaduan');
    Route::get('/master-kategori', [PengaduanController::class, 'masterKategori'])->name('masterKategori');
    Route::get('/master-topik', [PengaduanController::class, 'masterTopik'])->name('masterTopik');
    Route::get('/master-instansi', [PengaduanController::class, 'masterInstansi'])->name('masterInstansi');
    Route::get('/master-jenis-topik', [PengaduanController::class, 'masterJenisTopik'])->name('masterJenisTopik');
    Route::get('/master-kecamatan', [PengaduanController::class, 'masterKecamatan'])->name('masterKecamatan');
    Route::post('/master-kelurahan', [PengaduanController::class, 'masterKelurahan'])->name('masterKelurahan');
    Route::get('/detail-pengaduan/{id}', [PengaduanController::class, 'detailPengaduan'])->name('detailPengaduan');
    Route::get('/selesaikan-pengaduan/{id}', [PengaduanController::class, 'selesaikanPengaduan'])->name('selesaikanPengaduan');
    Route::get('/master-status', [PengaduanController::class, 'masterStatus'])->name('masterStatus');
    Route::get('/master-channel', [PengaduanController::class, 'masterChannel'])->name('masterChannel');
    Route::get('/list-tanggapan/{id}', [PengaduanController::class, 'listTanggapan'])->name('listTanggapan');
    Route::POST('/delete-pengaduan', [PengaduanController::class, 'deletePengaduan'])->name('deletePengaduan');
    Route::POST('/insert-tanggapan', [PengaduanController::class, 'insertTanggapan'])->name('insertTanggapan');
    Route::post('/list-tab-pengaduan', [PengaduanController::class, 'listTabPengaduan'])->name('listTabPengaduan');
    Route::post('/list-tab-tanggapan', [PengaduanController::class, 'listTabTanggapan'])->name('listTabTanggapan');
});
// ? route captcha
Route::get('/captcha-refresh', function () {
    return response()->json(['captcha' => captcha_img()]);
});

// ? route source data
Route::prefix('source')->name('source.')->group(function () {
    Route::get('/data-provinsi', [App\Http\Controllers\Source\DataWilayahController::class, 'dataProvinsi'])->name('provinsi');
    Route::get('/data-kota-kabupaten/{provinsiId}', [App\Http\Controllers\Source\DataWilayahController::class, 'dataKotaKabupaten'])->name('kota-kabupaten');
    Route::get('/data-kecamatan/{provinsiId}/{kotaKabupatenId}', [App\Http\Controllers\Source\DataWilayahController::class, 'dataKecamatan'])->name('kecamatan');
    Route::get('/data-kelurahan/{provinsiId}/{kotaKabupatenId}/{kecamatanId}', [App\Http\Controllers\Source\DataWilayahController::class, 'dataKelurahan'])->name('kelurahan');
});

// ? route auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'index'])->name('login.index');
    Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login');
    Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'index'])->name('register.index');
    Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register'])->name('register');
    // Route::get('/admin/login', [App\Http\Controllers\Auth\LoginController::class, 'adminLogin'])->name('admin.login.index');
});
Route::get('/cek-nik', [App\Http\Controllers\Auth\RegisterController::class, 'cekNIK'])->name('cekNik');
Route::get('/cek-nik-enc', [App\Http\Controllers\Auth\RegisterController::class, 'cekNIKEnc'])->name('cekNIKEnc');
Route::post('/encrypt-nik', [App\Http\Controllers\Auth\RegisterController::class, 'encryptNIK'])->name('encryptNIK');
Route::middleware('update.user.medcen')->group(function () {
    Route::get('/update-user-media-center', [App\Http\Controllers\Auth\UpdateUserMedcenController::class, 'index'])->name('update.user.media-center');
    Route::POST('/update-user-media-center/store', [App\Http\Controllers\Auth\UpdateUserMedcenController::class, 'store'])->name('update.user.media-center.store');
});
// ? verification routes
// Route::get('/email/verify/{id}/{hash}', [App\Http\Controllers\Auth\VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
Route::get('/email/verify/{id}/{hash}', [App\Http\Controllers\VerificationNoAuthController::class, 'verify'])->name('verification.verify');
Route::get('/email/verify', [App\Http\Controllers\Auth\VerificationController::class, 'notice'])->middleware(['auth', 'verified.redirect'])->name('verification.notice');
Route::get('/email/verify-input', [App\Http\Controllers\Auth\VerificationController::class, 'verifyInput'])->name('verification.verify-input');
// Route::get('/email/verify/{id}/{hash}', [App\Http\Controllers\Auth\VerificationController::class, 'verify'])->middleware(['auth', 'signed'])->name('verification.verify');
Route::post('/email/verification-notification', [App\Http\Controllers\Auth\VerificationController::class, 'sendVerificationNotification'])->middleware(['auth'])->name('verification.send');
Route::post('/email/verification-notification-input', [App\Http\Controllers\Auth\VerificationController::class, 'sendVerificationNotificationInput'])->name('verification.send-input');
// ? forgot password routes
Route::get('password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request'); //lupa password isi email
Route::post('password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email'); //untuk kirim link ke email
Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update'); //reset password link dr email


// ? logout route
Route::get('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// ? route when authenticated
Route::middleware(['auth.token', 'verified'])->group(function () {

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [App\Http\Controllers\Dashboard\Index::class, 'index'])->name('index');

        Route::get('/users/data', [App\Http\Controllers\Dashboard\Admin\UserController::class, 'getUsersData'])->name('users.data');

        Route::get('/get-applications', [App\Http\Controllers\Dashboard\Index::class, 'getApplications'])->name('get.applications');
        Route::get('/cek-gamis', [App\Http\Controllers\Dashboard\Index::class, 'cekGamis'])->name('cekGamis');
        // Route::resource('account', App\Http\Controllers\Dashboard\AccountSettingController::class)->only(['index', 'update']); // nurcahyo history, backup route
        Route::resource('account', App\Http\Controllers\Dashboard\AccountSettingController::class)->only(['index']);
        Route::post('account-update', [App\Http\Controllers\Dashboard\AccountSettingController::class, 'update_v2'])->name('account-update');
        Route::get('profile', [App\Http\Controllers\Dashboard\Admin\ProfileController::class, 'index'])->name('profile');
        Route::get('change-password', [App\Http\Controllers\Dashboard\Admin\ChangePasswordController::class, 'index'])->name('change-password');
        Route::post('/account/delete-account', [App\Http\Controllers\Dashboard\AccountSettingController::class, 'deleteAccount'])->name('account.delete-account');
        Route::post('/account/change-password', [App\Http\Controllers\Dashboard\AccountSettingController::class, 'changePassword'])->name('account.change-password');
        Route::post('/account/change-password-user', [App\Http\Controllers\Dashboard\AccountSettingController::class, 'changePasswordUser'])->name('account.change-password-user');
        Route::get('/panduan', [App\Http\Controllers\Dashboard\PanduanController::class, 'index'])->name('panduan');
        Route::get('/buku-panduan', [App\Http\Controllers\Dashboard\PanduanController::class, 'buku_panduan'])->name('buku-panduan');
        Route::get('/pengaturan', [App\Http\Controllers\Dashboard\Admin\PengaturanController::class, 'pengaturan'])->name('pengaturan');
        Route::get('/visitors', [App\Http\Controllers\VisitorController::class, 'index'])->name('visitors');
        // ? admin (for role admin & super-admin)
        Route::prefix('admin')->name('admin.')->middleware(['role:Admin|sdo|Asisten', 'auth'])->group(function () {
            Route::resource('users', App\Http\Controllers\Dashboard\Admin\UserController::class)->only(['index', 'update', 'destroy']);
            Route::resource('panduan', App\Http\Controllers\Dashboard\PanduanController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::resource('/pengaturan', App\Http\Controllers\Dashboard\Admin\PengaturanController::class)->only(['index']);
            Route::get('users/roles/{id}', [App\Http\Controllers\Dashboard\Admin\UserController::class, 'getRoles'])->name('users.roles');
            Route::post('users/{id}/reset-password', [App\Http\Controllers\Dashboard\Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
            Route::post('users/{id}/verify', [App\Http\Controllers\Dashboard\Admin\UserController::class, 'verify'])->name('users.verify');
            Route::resource('oauth', App\Http\Controllers\Dashboard\Admin\OAuthController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::resource('roles', App\Http\Controllers\Dashboard\Admin\RolesController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::resource('permissions', App\Http\Controllers\Dashboard\Admin\PermissionController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::resource('application-categories', App\Http\Controllers\Dashboard\Admin\ApplicationCategoryController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::resource('application', App\Http\Controllers\Dashboard\Admin\ApplicationController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::resource('banner', App\Http\Controllers\Dashboard\Admin\BannerController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::resource('notifications', App\Http\Controllers\Dashboard\Admin\NotificationController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::prefix('calendar')->name('calendar.')->group(function () {
                Route::get('/', [App\Http\Controllers\Dashboard\Admin\CalendarController::class, 'index'])->name('index');
                Route::get('fetch-event', [App\Http\Controllers\Dashboard\Admin\CalendarController::class, 'fetchEvent'])->name('fetch-event');
            });
            Route::prefix('api-configs')->name('api-configs.')->group(function () {
            Route::get('/', [App\Http\Controllers\Dashboard\Admin\ApiConfigAdminController::class, 'index'])
                ->name('index');
            Route::get('/create', [App\Http\Controllers\Dashboard\Admin\ApiConfigAdminController::class, 'create'])
                ->name('create');
            Route::post('/', [App\Http\Controllers\Dashboard\Admin\ApiConfigAdminController::class, 'store'])
                ->name('store');
            Route::get('/{id}/edit', [App\Http\Controllers\Dashboard\Admin\ApiConfigAdminController::class, 'edit'])
                ->name('edit');
            Route::put('/{id}', [App\Http\Controllers\Dashboard\Admin\ApiConfigAdminController::class, 'update'])
                ->name('update');
            Route::delete('/{id}', [App\Http\Controllers\Dashboard\Admin\ApiConfigAdminController::class, 'destroy'])
                ->name('destroy');
            Route::post('/{id}/test', [App\Http\Controllers\Dashboard\Admin\ApiConfigAdminController::class, 'test'])
                ->name('test');
            });

            Route::prefix('api-logs')->name('api-logs.')->group(function () {
                Route::get('/', [App\Http\Controllers\Dashboard\Admin\ApiLogAdminController::class, 'index'])
                    ->name('index');
                Route::delete('/clear/failed', [App\Http\Controllers\Dashboard\Admin\ApiLogAdminController::class, 'clearFailed'])
                    ->name('clear-failed');
                Route::delete('/clear/all', [App\Http\Controllers\Dashboard\Admin\ApiLogAdminController::class, 'clearAll'])
                    ->name('clear-all');
                Route::get('/live-data', [App\Http\Controllers\Dashboard\Admin\ApiLogAdminController::class, 'liveData'])
                    ->name('live-data');
                Route::get('/{id}', [App\Http\Controllers\Dashboard\Admin\ApiLogAdminController::class, 'show'])
                    ->name('show');
            });
            Route::prefix('cek-user')->name('cek-user.')->group(function () {
                Route::get('/', [App\Http\Controllers\Dashboard\Admin\CekUserController::class, 'index'])->name('index');
                Route::get('/datatable', [App\Http\Controllers\Dashboard\Admin\CekUserController::class, 'getUsersData'])->name('datatable');
                Route::post('/aktivasi-user/{id}', [App\Http\Controllers\Dashboard\Admin\CekUserController::class, 'aktivasiUser'])->name('aktivasi-user');
                Route::post('/verifikasi-email/{id}', [App\Http\Controllers\Dashboard\Admin\CekUserController::class, 'verifEmail'])->name('verifikasi-email');
            });
            Route::prefix('monitoring')->name('monitoring.')->group(function () {
                Route::get('/respon', [App\Http\Controllers\Dashboard\Admin\MonitoringController::class, 'indexRespon'])->name('indexRespon');
                Route::get('/pengaduan-masyarakat', [App\Http\Controllers\Dashboard\Admin\MonitoringController::class, 'indexPengaduanMasyarakat'])->name('indexPengaduanMasyarakat');
                Route::get('/tes', [App\Http\Controllers\Dashboard\Admin\MonitoringController::class, 'tes'])->name('tes');
                Route::get('/getYear', [App\Http\Controllers\Dashboard\Admin\MonitoringController::class, 'getYear'])->name('getYear');
                Route::post('/getDataDashboardPenganduan', [App\Http\Controllers\Dashboard\Admin\MonitoringController::class, 'getDataDashboardPenganduan'])->name('getDataDashboardPenganduan');
            });
            // Route::resource('profile', App\Http\Controllers\Dashboard\Admin\ProfileController::class)->only(['index', 'store', 'update', 'destroy']);
        });
    });
});

Route::get('/test-404', function () {
    return view('errors.404');
});

Route::get('/test-403', function () {
    return view('errors.403');
});
Route::get('/403', function () {
    return view('errors.403');
})->name('403');
Route::get('/test-401', function () {
    return view('errors.401');
});

Route::get('/test-405', function () {
    return view('errors.405');
});

Route::get('/test-505', function () {
    return view('errors.505');
});

// test
// Route::get('/pengaduan', function () {
//     return view('pages.dashboard.pengaduan');
// });

Route::get('/puskesmas', function () {
    return view('pages.dashboard.puskesmas');
});

// Route::get('/event', function () {
//     return view('pages.dashboard.event');
// })->name('event');

// Route::get('/detail-event', function () {
//     return view('pages.dashboard.detail-event');
// })->name('detail-event');

// Route::get('/downloads/guidebook', function () {
//     $file = public_path('downloads/Panduan_WargaKu_MC_Warga_20032021.pdf');
//     return response()->file($file);
// })->name('downloads.guidebook');


Route::get('/downloads/guidebook', [FileDownloadController::class, 'downloadGuidebook'])->name('downloads.guidebook');
Route::get('/download-guidebook/{id}', [PanduanController::class, 'download'])->name('download.guidebook');

// chatbot
Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])
    ->middleware('throttle:' . config('chatbot.throttle'))
    ->name('chatbot.ask');