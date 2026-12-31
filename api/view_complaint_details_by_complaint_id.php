<?php require_once __DIR__ . '/../php_compat.php';
include("status.php");
include("../config.php");
include(__DIR__ . "/config_secret.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

function make_safe($variable) {
    return strip_tags(mysql_real_escape_string(gw_trim($variable)));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"));

    $complaint_id = isset($data->complaint_id) ? $data->complaint_id : null;

    if (empty($complaint_id)) {
        $msg = "Please provide a valid complaint ID.";
        http_response_code(400);
        echo api_json([], $msg);
        die();
    }


    $sql = mysql_query(
        "SELECT 
            complaints.complaint_type,
            complaints.sub_type,
            complaints.date_posted,
            complaints.closed_date,
            complaints.complaint_title,
            complaints.complaint_details,
            complaints.building_info,
            complaints.floor_info,
            complaints.unit_info,
            complaints.resolved_status,
            complaints.closed_remarks,
            complaints.upload_image1,
            complaints.upload_image2,
            complaints.upload_image3,
            complaints.voice_clip_path
         FROM complaints 
         WHERE complaints.complaint_id = '".make_safe($complaint_id)."'",
        $link
    );

    if ($row = mysql_fetch_assoc($sql)) {

        $complaint_details = [
            'complaint_type' => $row['complaint_type'],
            'sub_type' => $row['sub_type'],
            'date_posted' => $row['date_posted'],
            'closed_date' => $row['closed_date'],
            'complaint_title' => $row['complaint_title'],
            'complaint_details' => $row['complaint_details'],
            'building_info' => $row['building_info'],
            'floor_info' => $row['floor_info'],
            'unit_info' => $row['unit_info'],
            'resolved_status' => $row['resolved_status'],
            'closed_remarks' => $row['closed_remarks'],
            'images' => [
                'upload_image1' => $row['upload_image1'],
                'upload_image2' => $row['upload_image2'],
                'upload_image3' => $row['upload_image3']
            ],
            'voice_clip' => $row['voice_clip_path']
        ];

        $msg = "Complaint details fetched successfully.";
        http_response_code(200);
        echo api_json($complaint_details, $msg);
    } else {
        $msg = "No complaint found with the provided ID.";
        http_response_code(404);
        echo api_json([], $msg);
    }
} else {
    $msg = "Invalid request method.";
    http_response_code(400);
    echo api_json([], $msg);
}
?>
