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

    $data = $_POST;
    

    $required_fields = ['developer_id', 'property_id', 'complainant_name', 'complaint_title', 'complaint_details', 'priority'];
    foreach ($required_fields as $field) {
        if (empty($data[$field])) {
            echo json_encode(["message" => "$field is required."]);
            exit();
        }
    }


    $developer_id = intval($data['developer_id']);
    $property_id = intval($data['property_id']);
    $complaint_type = isset($data['complaint_type']) ? $data['complaint_type'] : 'General';
    $sub_type = isset($data['sub_type']) ? $data['sub_type'] : '';
    $other_sub_type = isset($data['other_sub_type']) ? $data['other_sub_type'] : '';
    $date_posted = $data['date_posted'];
    $created_for = $data['created_for'];
    $complainant_name = $data['complainant_name'];
    $complaint_title = $data['complaint_title'];
    $complaint_details = $data['complaint_details'];
    $priority = $data['priority'];
    $assigned_to = isset($data['assigned_to']) ? $data['assigned_to'] : '';
    $other_assigned = isset($data['other_assigned']) ? $data['other_assigned'] : '';
    $resolved_status = isset($data['resolved_status']) ? $data['resolved_status'] : 'Open';
    $closed_remarks = isset($data['closed_remarks']) ? $data['closed_remarks'] : '';
    $is_closed = isset($data['is_closed']) ? 1 : 0;
    $contract_id = isset($data['contract_id']) ? intval($data['contract_id']) : 0;
    $building_info = isset($data['building_info']) ? $data['building_info'] : '';
    $floor_info = isset($data['floor_info']) ? $data['floor_info'] : '';
    $unit_info = isset($data['unit_info']) ? $data['unit_info'] : '';


    $image_path1 = !empty($_FILES['upload_image1']['name']) ? uploadImage('upload_image1') : '';
    $image_path2 = !empty($_FILES['upload_image2']['name']) ? uploadImage('upload_image2') : '';
    $image_path3 = !empty($_FILES['upload_image3']['name']) ? uploadImage('upload_image3') : '';


    $voice_clip_path = !empty($_FILES['voice_clip']['name']) ? uploadVoiceClip('voice_clip') : '';


    $sql = "INSERT INTO complaints (
                developer_id, property_id,created_for, complaint_type, sub_type, other_sub_type, date_posted, complainant_name,
                complaint_title, complaint_details, priority, assigned_to, other_assigned, resolved_status, 
                closed_remarks, is_closed, contract_id, building_info, floor_info, unit_info, 
                upload_image1, upload_image2, upload_image3, voice_clip_path
            ) VALUES (
                '$developer_id', '$property_id',$created_for, '$complaint_type', '$sub_type', '$other_sub_type', '$date_posted', 
                '$complainant_name', '$complaint_title', '$complaint_details', '$priority', '$assigned_to', 
                '$other_assigned', '$resolved_status', '$closed_remarks', '$is_closed', '$contract_id', 
                '$building_info', '$floor_info', '$unit_info', 
                '$image_path1', '$image_path2', '$image_path3', '$voice_clip_path'
            )";

    if (mysql_query($sql, $link)) {
        http_response_code(200);
        echo json_encode(["message" => "Complaint created successfully."]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Failed to create complaint: " . mysql_error($link)]);
    }
} else {
    http_response_code(405);
    echo json_encode(["message" => "Invalid request method."]);
}

function uploadImage($input_name) {
    $uploadDir = '../uploads/complaints/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if ((!empty($_FILES[$input_name])) && (gw_num($_FILES[$input_name]['error']) == 0)) {
        $filename = basename($_FILES[$input_name]['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));  
        
        $valid_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (gw_in_array($ext, $valid_extensions)) {
            $newfilename = NewGuid() . '.' . $ext;
            $filepath = $uploadDir . $newfilename;
            if (move_uploaded_file($_FILES[$input_name]["tmp_name"], $filepath)) {
                return $newfilename;
            }
        }
    }
    return ''; 
}

function uploadVoiceClip($input_name) {
    $uploadDir = '../uploads/complaints/audio/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if ((!empty($_FILES[$input_name])) && (gw_num($_FILES[$input_name]['error']) == 0)) {
        $filename = basename($_FILES[$input_name]['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));  
        
        $valid_extensions = ['mp3', 'wav', 'ogg', 'm4a'];
        if (gw_in_array($ext, $valid_extensions)) {
            $newfilename = NewGuid() . '.' . $ext;
            $filepath = $uploadDir . $newfilename;
            if (move_uploaded_file($_FILES[$input_name]["tmp_name"], $filepath)) {
                return $newfilename;
            }
        }
    }
    return ''; 
}

function NewGuid() {
    $s = strtoupper(md5(uniqid(rand(), true)));
    return gw_substr($s, 0, 8) . '-' . gw_substr($s, 8, 4) . '-' . gw_substr($s, 12, 4) . '-' . gw_substr($s, 16, 4) . '-' . gw_substr($s, 20);
}
?>
