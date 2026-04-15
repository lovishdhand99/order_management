<?php
namespace App\Traits;

trait ApiResponse {
    public function success($data = null, $message = 'Success', $code = 200) {
        return response()->json(['data'=>$data,'message'=>$message],$code);
    }

    public function error($message = 'Error', $code = 500) {
        return response()->json(['data'=>null,'message'=>$message],$code);
    }
}