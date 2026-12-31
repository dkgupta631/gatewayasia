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
    tbl_visitor.vid,
    tbl_visitor.name,
    tbl_visitor.issue_date,
    tbl_visitor.mobile,
    tbl_visitor.address,
    tbl_visitor.intime,
    tbl_visitor.outtime,
    tbl_visitor.xmonth,
    tbl_visitor.xmonth,
    tbl_visitor.visitor_description,
    tbl_visitor.visitor_type,
    tbl_visitor.lead_id,
    tbl_visitor.owner_id as deal_id,
    tbl_visitor.visitor_remarks,
    tbl_visitor.visitor_request,
    tbl_visitor.pass_no,
    tbl_visitor.closed,
    tbl_visitor.vis_photo,
    tbl_visitor.id_photo,
    tbl_visitor.pass_return,
    tbl_visitor.vis_other_inf,
    tbl_visitor.added_date,
    tbl_add_building_info.name as complex,
    tbl_add_floor.floor_no as sub_division,
    tbl_add_unit.unit_no as unit_number
    
    FROM 
        tbl_visitor
    LEFT JOIN 
        tbl_add_building_info 
    ON 
        tbl_visitor.complex_id = tbl_add_building_info.bldid
    
    LEFT JOIN 
        tbl_add_floor 
    ON 
        tbl_visitor.floor_id = tbl_add_floor.fid
    LEFT JOIN 
        tbl_add_unit 
    ON 
        tbl_visitor.unit_id = tbl_add_unit.uid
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
