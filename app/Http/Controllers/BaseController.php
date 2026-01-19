<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BaseController extends Controller
{
    //
    public function sendResponse($result,$message){
            $response=[
                'status'=>true,
                'data'=>$result,
                'message'=>$message
            ];

            return response()->json( $response,200);
    }

    public function sendErrorResponse($error,$errormessage=[],$code=404){

            $response=[
                'status'=>false,
                'message'=>$error
            ];

            if(!empty($errormessage)){
                $response['data']=$errormessage;
            }
            return response()->json( $response,$code);
    }
}
