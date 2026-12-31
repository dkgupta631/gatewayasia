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
        http_response_code(401); 
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    $user_id = $decoded->user_id; 

    $pass_return = isset($_POST['return_pass']) ? $_POST['return_pass'] : 0;

    $visitor_photo = '';
    if (isset($_FILES['visitor_photo']) && $_FILES['visitor_photo']['name'] != '') {
        $visitor_photo = handleFileUpload('visitor_photo');
    }

    $id_photo = '';
    if (isset($_FILES['id_card_photo']) && $_FILES['id_card_photo']['name'] != '') {
        $id_photo = handleFileUpload('id_card_photo');
    }

    $month = gw_date('m');
    $year = gw_date('Y');

    $sql = "
    INSERT INTO `tbl_visitor` (
        user_id, 
        issue_date, 
        name, 
        mobile, 
        address, 
        floor_id, 
        unit_id, 
        indate, 
        outdate, 
        intime, 
        outtime, 
        xmonth, 
        xyear, 
        inactdate, 
        outactdate, 
        inacttime, 
        outacttime, 
        
        visitor_description, 
        visitor_type, 
        visitor_remarks, 
        visitor_request, 
        pass_no, 
        closed, 
        complex_id, 
        vis_photo, 
        id_photo, 
        pass_return, 
        vis_other_inf, 
      
        lead_id, 
        deal_id
    ) 
    VALUES (
        '" . mysql_real_escape_string($_POST['dev_id']) . "', 
        '" . mysql_real_escape_string($_POST['issue_date']) . "', 
        '" . mysql_real_escape_string($_POST['visitor_name']) . "', 
        '" . mysql_real_escape_string($_POST['mobile_number']) . "', 
        '" . mysql_real_escape_string($_POST['visitor_address']) . "', 
        '" . mysql_real_escape_string($_POST['floor_number']) . "', 
        '" . mysql_real_escape_string($_POST['unit_number']) . "', 
        '" . mysql_real_escape_string($_POST['checkin_date']) . "', 
        '" . mysql_real_escape_string($_POST['checkout_date']) . "', 
        '" . mysql_real_escape_string($_POST['checkin_time']) . "', 
        '" . mysql_real_escape_string($_POST['checkout_time']) . "', 
        $month, 
        $year, 
        '" . mysql_real_escape_string($_POST['actual_checkin_date']) . "', 
        '" . mysql_real_escape_string($_POST['actual_checkout_date']) . "', 
        '" . mysql_real_escape_string($_POST['actual_checkin_time']) . "', 
        '" . mysql_real_escape_string($_POST['actual_checkout_time']) . "', 
        
        '" . mysql_real_escape_string($_POST['visitor_description']) . "', 
        '" . mysql_real_escape_string($_POST['visitor_type']) . "', 
        '" . mysql_real_escape_string($_POST['visitor_remarks']) . "', 
        '" . mysql_real_escape_string($_POST['visitor_request']) . "', 
        '" . mysql_real_escape_string($_POST['pass_number']) . "', 
        '" . mysql_real_escape_string($_POST['closed']) . "', 
        '" . mysql_real_escape_string($_POST['complex_id']) . "', 
        '$visitor_photo', 
        '$id_photo', 
        '$pass_return', 
        '" . mysql_real_escape_string($_POST['other_info']) . "', 
        '" . mysql_real_escape_string($_POST['lead_id']) . "', 
        '" . mysql_real_escape_string($_POST['deal_id']) . "'
    )";
    
 

    if (mysql_query($sql, $link)) {
        http_response_code(200);
        echo json_encode(["message" => "Visitor created successfully."]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to create visitor."]);
    }

    mysql_close($link);
} else {
    http_response_code(405); 
    echo json_encode(["message" => "Invalid request method."]);
}

function handleFileUpload($fieldName) {
    $filename = basename($_FILES[$fieldName]['name']);
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (gw_in_array($ext, ['jpg', 'jpeg', 'png', 'gif']) && 
        gw_in_array($_FILES[$fieldName]["type"], ['image/jpeg', 'image/png', 'image/gif'])) {  
        
        $newfilename = NewGuid() . '.' . $ext;
        move_uploaded_file($_FILES[$fieldName]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        return $newfilename;
    }
    return '';
}

function NewGuid() { 
    return strtoupper(md5(uniqid(rand(), true)));
}

function convertTo24HourFormat($time) {
    return gw_date("H:i:s", gw_strtotime($time));
}
?>
