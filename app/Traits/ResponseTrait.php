<?php

namespace App\Traits;

trait ResponseTrait
{
    //
    public function success($status=200,$data=null,$meta=false,$message=''){
        $response = ['status' => $status];
        if(!empty($data)){
            $response['data'] = $data;
        }
        if(!empty($meta)){
            $response['meta'] = $meta;
        }
        if(!empty($message)){
            $response['message'] = $message;
        }
        return response()->json($response,$status);
    }
    public function failure($status=400,$message='',$errors=null){
        $response = ['status' =>$status];
        if(!empty($message)){
            $response['message'] = $message;
        }
        if(!empty($errors)){
            $response['errors'] = $errors;
        }
        return response()->json($response,$status);
    }
}
