<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Session\Middleware\StartSession;
use App\Http\Controllers\Api\DynamicForwardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::group([
    'prefix' => 'v1',
], function () {
    Route::post('/register', [\App\Http\Controllers\Api\V1\AuthController::class, 'register']);
    Route::post('/verif-email', [\App\Http\Controllers\Api\V1\AuthController::class, 'verifEmail']);
    Route::post('/send-whatsapp', [\App\Http\Controllers\Api\V1\AuthController::class, 'sendWhatsAppMessage']);
    Route::get('/get-data', [\App\Http\Controllers\Api\V1\ApiController::class, 'getData']);
    Route::post('/generate-token', [\App\Http\Controllers\Api\V1\ApiController::class, 'generateToken']);
    Route::post('/update-user-v2', [\App\Http\Controllers\Api\V1\AuthController::class, 'updateUser']);

    Route::prefix('wilayah')->group(function () {
        Route::post('/provinsi', [\App\Http\Controllers\Api\V1\WilayahController::class, 'dataProvinsi']);
        Route::post('/kota-kabupaten', [\App\Http\Controllers\Api\V1\WilayahController::class, 'dataKotaKabupaten']);
        Route::post('/kecamatan', [\App\Http\Controllers\Api\V1\WilayahController::class, 'dataKecamatan']);
        Route::post('/kelurahan', [\App\Http\Controllers\Api\V1\WilayahController::class, 'dataKelurahan']);
        Route::get('/strategis', [\App\Http\Controllers\Api\V1\WilayahController::class, 'wilayahStrategis']);
    });
    Route::prefix('auth')->group(function () {
        Route::middleware([StartSession::class])->group(function () {
            Route::post('/login', [\App\Http\Controllers\Api\V1\AuthController::class, 'login']);
        });
        // Route::post('/login', [\App\Http\Controllers\Api\V1\AuthController::class, 'login']);
        Route::post('/register', [\App\Http\Controllers\Api\V1\AuthController::class, 'register']);
    });
    
    Route::post('/forgot-password', [\App\Http\Controllers\Api\V1\AuthController::class, 'forgotPassword']);
    Route::post('/app-list-public', [\App\Http\Controllers\Api\V1\AppController::class, 'appListPublic']);
    Route::get('/kebijakan-privasi', [\App\Http\Controllers\Api\V1\AppController::class, 'KebijakanPrivasi']);
    Route::post('/send-notif-internal', [\App\Http\Controllers\Api\V1\NotifController::class, 'pushNotifInternal']);
    Route::middleware('auth:api')->group(function () {
        Route::get('/user', [\App\Http\Controllers\Api\V1\UserController::class, 'index']);
        Route::post('/app-list', [\App\Http\Controllers\Api\V1\AppController::class, 'appList']);
        Route::post('/update-user', [\App\Http\Controllers\Api\V1\UserController::class, 'updateUser']);
        Route::post('/set-bookmark', [\App\Http\Controllers\Api\V1\UserController::class, 'setBookmark']);
        Route::post('/list-bookmark', [\App\Http\Controllers\Api\V1\UserController::class, 'setBookmark']);
        Route::post('/change-password', [\App\Http\Controllers\Api\V1\AuthController::class, 'changePassword']);
        Route::post('/get-event-surabaya', [\App\Http\Controllers\Api\V1\EventController::class, 'getEventSurabaya']);
        Route::post('/kalender-agenda', [\App\Http\Controllers\Api\V1\EventController::class, 'kalenderAgenda']);
        Route::get('/category-event', [\App\Http\Controllers\Api\V1\EventController::class, 'categoryEvent']);
        Route::get('/pop-up-event', [\App\Http\Controllers\Api\V1\EventController::class, 'popUpEvent']);
        Route::get('/banner', [\App\Http\Controllers\Api\V1\BannerController::class, 'getBanner']);
        Route::get('/sso-login', [\App\Http\Controllers\Api\V1\AuthController::class, 'ssoLogin']);
        Route::post('/send-notif', [\App\Http\Controllers\Api\V1\NotifController::class, 'pushNotif']);
        Route::post('/insert-fcm', [\App\Http\Controllers\Api\V1\NotifController::class, 'insertFcm']);
    });
});

 Route::match(['GET', 'POST', 'PUT', 'PATCH', 'DELETE'], '/{any}', [DynamicForwardController::class, 'handle'])
    ->where('any', '.*')
    ->middleware('restricted.endpoint');
