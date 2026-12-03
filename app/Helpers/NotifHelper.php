<?php

namespace App\Helpers;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\T_notification;
use App\Models\T_fcm;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class NotifHelper
{
    public static function pushNotif($nik,$title,$body)
    {
        $fcm = T_fcm::where('nik', $nik)->get();

        try {
            if ($fcm->isNotEmpty()) {
                foreach ($fcm as $key => $value) {
                    $factory = (new Factory)->withServiceAccount(config('services.firebase.credentials.file'));
                    $messaging = $factory->createMessaging();
            
                    $message = CloudMessage::withTarget('token', $value->fcm_token)
                        ->withNotification(Notification::create($title, $body));
            
                    $messaging->send($message);
                }
            }
            
            DB::beginTransaction();

            T_notification::create([
                'nik' => $nik,
                'title' => $title,
                'body' => $body,
            ]);

            DB::commit();
            return ['status' => true, 'message' => 'Berhasil mengirim notifikasi'];
        } catch (\Kreait\Firebase\Exception\MessagingException $e) {

            DB::rollBack();
        
            Log::error('FCM Error', [
                'message' => $e->getMessage()
            ]);
        
            return [
                'status'  => false,
                'message' => 'Gagal mengirim notifikasi FCM'
            ];
        
        } catch (\Throwable $e) {
        
            DB::rollBack();
        
            Log::error('General Error', [
                'message' => $e->getMessage()
            ]);
        
            return [
                'status'  => false,
                'message' => 'Terjadi kesalahan sistem'
            ];
        }
    }

}
