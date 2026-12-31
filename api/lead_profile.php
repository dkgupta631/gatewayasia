<?php require_once __DIR__ . '/../php_compat.php'; 
include("status.php");
include("../config.php");
include("middleware.php");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $decoded = verify_jwt_token();

    if (!$decoded) {
        http_response_code(400);
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"));
    $user_id = $data->lead_id;

    $result = [];

    if(empty($user_id)){
        $msg = "User ID is required";
        http_response_code(400);
        echo api_json($result, $msg);
        die();
    }

    $sql = mysql_query("SELECT * FROM tbl_call_checklist WHERE call_checklist_id = '$user_id'", $link);
    if (!$sql) {
        $msg = "Database query failed: " . mysql_error($link);
        http_response_code(400);
        echo api_json($result, $msg);
        die();
    }
    
    $row = mysql_fetch_array($sql);

    if($row){
        $result = [
            'checklist_salutation' => $row['checklist_salutation'],
            'checklist_name' => $row['checklist_name'],
            'guest_name' => $row['guest_name'],
            'agency' => $row['agency'],
            'address' => $row['address'],
            'checklist_position' => $row['checklist_position'],
            'checklist_contact_no' => $row['checklist_contact_no'],
            'checklist_alter_mobile' => $row['checklist_alter_mobile'],
            'checklist__email' => $row['checklist__email'],
            'added_date' => $row['added_date'],
            'lead_dob' => $row['lead_dob'],
            'lead_id_no' => $row['lead_id_no'],
            'lead_address' => $row['lead_address'],
            'lead_city' => $row['lead_city'],
            'lead_state' => $row['lead_state'],
            'lead_country' => $row['lead_country'],
            'lead_pincode' => $row['lead_pincode'],
            'lead_bank' => $row['lead_bank'],
            'lead_account_no' => $row['lead_account_no']
        ];
        $msg = "Fetch Profile Details Successfully";
        http_response_code(200);
        echo api_json($result, $msg);
        die();
    } else {
        $msg = "User not found";
        http_response_code(400);
        echo api_json($result, $msg);
        die();
    }
} else {
    $msg = "Invalid request method.";
    http_response_code(400);
    echo api_json($result, $msg);
    die();
}
?>
