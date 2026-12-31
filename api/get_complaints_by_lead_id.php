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
        echo json_encode(["message" => "Token verification failed."]);
        exit();
    }

    $data = json_decode(file_get_contents("php://input"));
    $lead_id = $data->lead_id;

    $result = [];

    if (empty($lead_id)) {
        $msg = "Lead ID is required";
        echo api_json($result, $msg);
        die();
    }

    $query = mysql_query("SELECT 
    tbl_add_complain.complain_id,
    tbl_add_complain.complaint_code,
    tbl_add_complain.c_title,
    tbl_add_complain.c_description,
    tbl_add_complain.c_image,
    tbl_add_complain.c_date,
    tbl_add_complain.c_at,
    tbl_add_complain.c_re,
    tbl_add_complain.c_month,
    tbl_add_complain.c_year,
    tbl_add_complain.complain_details,
    tbl_add_complain.solution_remark,
    tbl_add_complain.billing_remark,
    tbl_add_complain.status,
    tbl_add_complain.date_closed,
    tbl_add_complain.added_date,
    tbl_add_building_info.name as complex,
    tbl_add_floor.floor_no as sub_division,
    tbl_add_unit.unit_no as unit_number
    
    
    FROM 
        tbl_add_complain
    LEFT JOIN 
        tbl_add_building_info 
    ON 
        tbl_add_complain.complex_id = tbl_add_building_info.bldid
    
    LEFT JOIN 
        tbl_add_floor 
    ON 
        tbl_add_complain.c_floor_id = tbl_add_floor.fid
    LEFT JOIN 
        tbl_add_unit 
    ON 
        tbl_add_complain.c_un = tbl_add_unit.uid
    WHERE 
        lead_id = '$lead_id'
", $link);


    if (!$query) {
        $msg = "Database query failed: " . mysql_error($link);
        echo api_json($result, $msg);
        die();
    }

    while ($row = mysql_fetch_assoc($query)) {
        $result[] = $row;
    }

    if (!empty($result)) {
        $msg = "Records fetched successfully";
        echo api_json($result, $msg);
        die();
    } else {
        $msg = "No records found";
        echo api_json($result, $msg);
        die();
    }
} else {
    $msg = "Invalid request method.";
    echo api_json($result, $msg);
    die();
}
?>
