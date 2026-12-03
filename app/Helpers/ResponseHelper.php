<?php 
namespace App\Helpers;

class ResponseHelper
{
    public static function sanitize($statusCode, $message, $data = [])
    {
        $response = ['message' => $message];

        if (!empty($data)) {
            $response['data'] = $data;
        }

        if ($statusCode) {
            $response['status'] = $statusCode;
        }

        return response()->json($response, $statusCode);
    }
}
?>