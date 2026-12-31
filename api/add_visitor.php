<?php require_once __DIR__ . '/../php_compat.php';

include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(), true))); 
    $guidText = gw_substr($s, 0, 8) . '-' . gw_substr($s, 8, 4) . '-' . gw_substr($s, 12, 4) . '-' . gw_substr($s, 16, 4) . '-' . gw_substr($s, 20); 
    return $guidText;
} 

function uploadImage(){
  if (!empty($_FILES["uploaded_file"]) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);

    if (($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || 
        ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || 
        ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')) {   
      
      $temp = gw_explode(".", $_FILES["uploaded_file"]["name"]);
      $newfilename = NewGuid() . '.' . gw_end($temp);
      move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      
      return $newfilename;
    } else {
      return '';
    }
  }
  return '';
}

$image_url = uploadImage();


$requiredFields = [
    'txtIssueDate' => 'Please Enter Date',
    'txtName' => 'Please Enter Name',
    'txtMobile' => 'Please Enter Mobile',
    'txtAddress' => 'Please Enter Address',
    'complex' => 'Please Select Complex',
    'ddlFloorNo' => 'Please Select Floor',
    'ddlUnitNo' => 'Please Select Unit',
    'txtInTime' => 'Please Select In Time',
    'txtOutTime' => 'Please Select Out Time',
    'visitor_description' => 'Please Enter Visitor Description',
    'visitor_type' => 'Please Enter Visitor Type',
    'visitor_remarks' => 'Please Enter Visitor Remarks',
    'visitor_request' => 'Please Enter Visitor Request',
    'pass_no' => 'Please Enter Pass No',
    'closed' => 'Please Select Closed Status',
    'pass_return' => 'Please Enter Pass Return',
    'vis_other_inf' => 'Please Enter Other Information',
];

$errors = [];
foreach ($requiredFields as $field => $errorMessage) {
    if (empty($_POST[$field])) {
        $errors[] = $errorMessage;
    }
}

if (!empty($errors)) {
    $msg = gw_implode(', ', $errors);
    echo api_json([], "Error: " . $msg);
    die();
}

$add_vis_photo = '';
$add_id_photo = '';

$month = gw_date('m');
$year = gw_date('Y');

$sql = "INSERT INTO `tbl_visitor` (issue_date, name, mobile, address, floor_id, unit_id, intime, outtime, xmonth, xyear, branch_id, visitor_description, visitor_type, visitor_remarks, visitor_request, pass_no, closed, complex_id, vis_photo, id_photo, pass_return, vis_other_inf) 
        VALUES ('{$_POST['txtIssueDate']}', '{$_POST['txtName']}', '{$_POST['txtMobile']}', '{$_POST['txtAddress']}', '{$_POST['ddlFloorNo']}', '{$_POST['ddlUnitNo']}', '{$_POST['txtInTime']}', '{$_POST['txtOutTime']}', $month, $year, 0, '{$_POST['visitor_description']}', '{$_POST['visitor_type']}', '{$_POST['visitor_remarks']}', '{$_POST['visitor_request']}', '{$_POST['pass_no']}', '{$_POST['closed']}', '{$_POST['complex']}', '$add_vis_photo', '$add_id_photo', '{$_POST['pass_return']}', '{$_POST['vis_other_inf']}')";

if (mysql_query($sql, $link)) {
    echo api_json("Data Added Successfully", "");
    die();
} else {
    echo api_json([], "Database Error: " . mysql_error($link));
    die();
}
