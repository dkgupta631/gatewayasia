<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
  
  
$data = json_decode(file_get_contents("php://input"));
//die(json_encode($data));


if(empty($data->interest_rate)){
$msg = "Interst Rate is required..";
    echo api_json([],$msg);
    die();    
}

if(empty($data->months_term)){
$msg = "Month Term is required..";
    echo api_json([],$msg);
    die();    
}

if(empty($data->loan_amount)){
$msg = "Total loan amount is required..";
    echo api_json([],$msg);
    die();    
}



$interest = gw_num($data->interest_rate) /100/12;//10 is the interest rate
$months = $data->months_term; //60 months_term
$loan = $data->loan_amount;// total loan_amount

$monthly_payment = gw_div(gw_num($loan) * gw_num($interest) , (1-(gw_num(pow((1+gw_num($interest)),-gw_num($months))))));
$total_payable = gw_num($monthly_payment) * gw_num($months);
$total_interest = (gw_num($total_payable) - gw_num($loan));





$data = [
    'total_payable' => $total_payable,
    'total_interest' => $total_interest,
    'monthly_pay' => $monthly_payment
    ];


echo api_json($data,"");
    die();    








