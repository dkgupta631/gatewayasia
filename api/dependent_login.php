<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");
include(__DIR__ . "/config_secret.php"); 

error_reporting(E_ALL);
ini_set('display_errors', 1);

include(__DIR__ . "/php-jwt/Authentication/JWT.php");

use JWT;

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

$issuer = "https://gatewayasia.epenhasia.com"; 

function make_safe($variable) {
   $variable = strip_tags(mysql_real_escape_string(gw_trim($variable)));
   return $variable; 
}

function verify_password($password, $hashed_password) {
    return crypt($password, $hashed_password) === $hashed_password;
}

function login_failed() {
    $msg = "Login Failed";
    http_response_code(400);
    echo api_json([], $msg);
    die();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    $phone_number = isset($data->phone_number) ? make_safe($data->phone_number) : null;
    $password = isset($data->password) ? $data->password : null;
    $property_code = isset($data->property_code) ? make_safe($data->property_code) : null;

    if (empty($phone_number) || empty($password) || empty($property_code)) {
        $msg = "Please provide phone number, password, and property code";
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }

    $sql = mysql_query("SELECT * FROM contract_dependencies WHERE depen_ph_no = '".$phone_number."'", $link);

    if ($row = mysql_fetch_array($sql)) {
        $hashed_password = $row['password'];
        if (verify_password($password, $hashed_password)) {
            $contract_id = $row['contract_id'];
            $contract_booking_id = $row['contract_booking_id'];
            $depen_id = $row['depen_id'];  
            $depen_name = $row['depen_name']; 

            $contract_check = mysql_query("
                SELECT * FROM tbl_contract 
                WHERE contract_id = '$contract_id' 
                AND contract_booking_id = '$contract_booking_id'
            ", $link);
            
            if ($contract_row = mysql_fetch_array($contract_check)) {
                $contract_booking_id = $contract_row['contract_booking_id'];
                $contract_ref = $contract_row['contreact_ref_no'];

                $checklist_history_check = mysql_query("
                    SELECT * FROM tbl_checklist_history 
                    WHERE checlist_his_id = '$contract_booking_id'
                ", $link);

                if ($checklist_history_row = mysql_fetch_array($checklist_history_check)) {
                    $for_id = $checklist_history_row['checklist_forin_id'];

                    $call_checklist_check = mysql_query("
                        SELECT * FROM tbl_call_checklist 
                        WHERE call_checklist_id = '$for_id'
                    ", $link);

                    if ($call_checklist_row = mysql_fetch_array($call_checklist_check)) {
                        $reservation_id = $call_checklist_row['reservation_id'];
                        $user_id = $call_checklist_row['user_id'];

                        $reservation_check = mysql_query("
                            SELECT * FROM reservation 
                            WHERE reserve_id = '$reservation_id'
                        ", $link);

                        if ($reservation_row = mysql_fetch_array($reservation_check)) {
                            $complex = $reservation_row['complex'];

                            $constructed_property_code = "PMS_DEV" . $user_id . "_" . $complex;

                            if(!gw_eq($constructed_property_code , $property_code)){
                                login_failed();
                            }

                            $property_check = mysql_query("
                                SELECT * FROM dev_properties 
                                WHERE property_code = '$constructed_property_code'
                            ", $link);

                            if (mysql_num_rows($property_check) > 0) {
                                $msg = "Login Successful";
                                $data = [
                                    'lead_id' => $call_checklist_row['lead_id'],
                                    'contract_id' => $contract_id,
                                    'contract_ref_no' => $contract_ref,
                                    'developer_id' => $user_id,
                                    'property_id' => $complex,
                                    'dependent_id' => $depen_id,
                                    'dependent_name' => $depen_name,
                                    'role_id' => 21
                                ];

                                $token = [
                                    "iss" => $issuer,
                                    "aud" => $issuer,
                                    "iat" => time(),
                                    "nbf" => time(),
                                    "data" => [
                                        "depen_id" => $row['depen_id'],
                                        "phone_number" => $row['depen_ph_no']
                                    ]
                                ];

                                $jwt = JWT::encode($token, $secret_key);
                                $data['token'] = $jwt;
                                http_response_code(200);
                                echo api_json($data, $msg);
                                die();
                            } else {
                                login_failed();
                            }
                        } else {
                            login_failed();
                        }
                    } else {
                        login_failed();
                    }
                } else {
                    login_failed();
                }
            } else {
                login_failed();
            }
        } else {
            login_failed();
        }
    } else {
        login_failed();
    }
} else {
    $msg = "Invalid request method.";
    http_response_code(400);
    echo api_json([], $msg);
    die();
}
?>
