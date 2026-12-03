<?php

namespace App\Helpers;

class ResponseMobileHelper
{
    public static function sanitize(bool $status, $message, $data = [], $statusCode,$tokenMedcen = null, $verifemail = null, $statusUpdateLastLogin = null, $uid = null, $id_instansi = null, $role_id = null)
    {
        $response = [
            'status' => $status,
            'message' => $message,
            'statusCode' => $statusCode,
            'tokenMedcen' => $tokenMedcen,
            'statusUpdateLastLogin' => $statusUpdateLastLogin,
            'role_id' => $role_id
        ];

        if (!empty($data)) {
            $response['data'] = $data;
        }

        if(!empty($verifemail)){
            $response['verifemail'] = $verifemail;
        }

        if (!empty($uid)) {
            $response['uid_medcen'] = $uid;
        }

        if (!empty($id_instansi)) {
            $response['intansi_id_medcen'] = $id_instansi;
        }

        if (!empty($role_id)) {
            $response['role_id'] = $role_id;
        }

        return $response;
    }
}
