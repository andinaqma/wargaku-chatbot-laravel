<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\ResponseHelper;
use App\Helpers\ResponseMobileHelper;
use App\Http\Controllers\Controller;
use App\Models\T_notification;
use App\Models\T_fcm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class NotifController extends Controller
{

    public function pushNotif(Request $request, T_notification $model)
    {
        $validator = Validator::make($request->all(), [
            'nik' => ['required', 'string', 'min:16'],
            'title' => ['required', 'string'],
            'body' => ['required', 'string'],
        ], [
            'title.regex'    => 'Title mengandung script yang dilarang.',
            'title.required'    => 'Title wajib diisi.',
            'body.regex'     => 'Body mengandung script yang dilarang.',
            'body.required'     => 'Body wajib diisi.',
        ]);

        if ($validator->fails()) return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);
        try {
            $fcm = T_fcm::where('nik', $request->nik)->get();
        
            $failed = [];
            $success = 0;
        
            if ($fcm->isNotEmpty()) {
                foreach ($fcm as $key => $value) {
                    try {
                        $factory = (new Factory)->withServiceAccount(config('services.firebase.credentials.file'));
                        $messaging = $factory->createMessaging();
        
                        $message = CloudMessage::withTarget('token', $value->fcm_token)
                            ->withNotification(Notification::create($request->title, $request->body));
        
                        $messaging->send($message);
                        $success++;
                    } catch (\Throwable $e) {
                        // Simpan token yg gagal biar tau
                        $failed[] = $value->fcm_token;
                    }
                }
            }
        
            DB::beginTransaction();
            $model->create([
                'nik'   => $request->nik,
                'title' => $request->title,
                'body'  => $request->body,
            ]);
            DB::commit();
        
            $messageResponse = "Berhasil mengirim notifikasi ke {$success} device";
            if (count($failed) > 0) {
                $messageResponse .= ", tetapi ada " . count($failed) . " gagal.";
            }
        
            return ResponseMobileHelper::sanitize(true, $messageResponse, [
                'failed' => $failed
            ], 200);
        
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseMobileHelper::sanitize(false, $th->getMessage(), [], 500);
        }
    }

    public function pushNotif_bc25092025(Request $request, T_notification $model)
    {
        $validator = Validator::make($request->all(), [
            'nik' => ['required', 'string', 'min:16'],
            'title' => ['required', 'string'],
            'body' => ['required', 'string'],
        ], [
            'title.regex'    => 'Title mengandung script yang dilarang.',
            'title.required'    => 'Title wajib diisi.',
            'body.regex'     => 'Body mengandung script yang dilarang.',
            'body.required'     => 'Body wajib diisi.',
        ]);

        if ($validator->fails()) return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);
        try {

            $fcm = T_fcm::where('nik', $request->nik)->get();

            if ($fcm->isNotEmpty()) {
                foreach ($fcm as $key => $value) {
                    $factory = (new Factory)->withServiceAccount(config('services.firebase.credentials.file'));
                    $messaging = $factory->createMessaging();
            
                    $message = CloudMessage::withTarget('token', $value->fcm_token)
                        ->withNotification(Notification::create($request->title, $request->body));
            
                    $messaging->send($message);
                }
            }

            DB::beginTransaction();

            $model->create([
                'nik' => $request->nik,
                'title' => $request->title,
                'body' => $request->body,
            ]);

            DB::commit();
            return ResponseMobileHelper::sanitize(true, 'Berhasil mengirim notifikasi ', [], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseMobileHelper::sanitize(false, $th->getMessage(), [], 500);
        }
    }


    public function insertFcm(Request $request, T_fcm $model)
    {
        $validator = Validator::make($request->all(), [
            'nik' => ['required', 'string', 'min:16'],
            'fcm_token' => ['required', 'string'],
            'device_name' => ['required', 'string'],
        ]);

        if ($validator->fails()) return ResponseMobileHelper::sanitize(false, $validator->errors(), [], 400);
        try {
            DB::beginTransaction();

            $avail = $model->where('nik', $request->nik)->where('device_name', $request->device_name)->first();
            if ($avail) {
                $avail->fcm_token = $request->fcm_token;
                $avail->device_name = $request->device_name;
                $avail->save();
            }else{
                $model->create([
                    'nik' => $request->nik,
                    'fcm_token' => $request->fcm_token,
                    'device_name' => $request->device_name,
                ]);
            }

            DB::commit();
            return ResponseMobileHelper::sanitize(true, 'Berhasil insert data ', [], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return ResponseMobileHelper::sanitize(false, $th->getMessage(), [], 500);
        }
    }
}