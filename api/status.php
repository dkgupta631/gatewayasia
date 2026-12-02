<?php

function api_json($data=0,$message=0){
    if($data){
        return json_encode([
            'status' => 'success',
            'data' => $data,
            'message' => $message ? $message : '' ,
            'code' => 200,
            ]);
    }else{
        
       return json_encode([
            'status' => 'fail',
            'message' => $message ? $message : '' ,
            'data' => $data ? $data : [],
            'code' => 400,
            ]);
        
    }

    return json_encode([
            'status' => 'fail',
            'message' => [],
            'data' => [],
            'code' => 400,
            ]);
}




?>