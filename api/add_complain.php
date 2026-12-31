<?php require_once __DIR__ . '/../php_compat.php';

include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $guidText;
} 

function uploadImage(){
  if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
   //   echo "sdsd";
    $filename = basename($_FILES['uploaded_file']['name']);
    //echo $filename;
    $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
    //echo $ext;
    if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
      $temp = gw_explode(".",$_FILES["uploaded_file"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
    return $newfilename;
    }
    else{
      return '';
    }
  }
  return '';
}

$image_url = uploadImage();
//die(json_encode($image_url));

$lead_id = $_POST['lead_id'];
$title= $_POST['title'];
$description = $_POST['description'];
$date = $_POST['date'];
$owner_id = $_POST['owner_id'];

$complex = $_POST['complex'];
$unit = $_POST['unit'];
$floor = $_POST['floor'];

$images =  $_POST['images'];




if(empty($lead_id)){
    $msg = "Please Enter Lead id ";
    echo api_json([],$msg);
    die(); 
}



if(empty($title)){
    $msg = "Please enter Title ";
    echo api_json([],$msg);
    die();
}


if(empty($description)){
    $msg = "Please enter Description ";
    echo api_json([],$msg);
    die(); 
}



if(empty($date)){
    $msg = "Please enter Date ";
    echo api_json([],$msg);
    die(); 
}


if(empty($complex)){
    $msg = "Please select complex ";
    echo api_json([],$msg);
    die(); 
}


if(empty($floor)){
    $msg = "Please select floor ";
    echo api_json([],$msg);
    die(); 
}


if(empty($unit)){
    $msg = "Please select unit ";
    echo api_json([],$msg);
    die(); 
}

$res_n_code = mysql_query("SELECT * FROM tbl_add_complain ORDER BY complain_id DESC LIMIT 1",$link);
$n_code = mysql_fetch_array($res_n_code);

 $year = gw_date('Y');
    $max_id = "000001";
    $max_st = "COM/";
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['complaint_code'];
        // echo $max;
        if(($max)) {
            $max_no = gw_substr($max, 9);
            $max_y = gw_substr($max, 4);
            $max_yr = gw_explode('-', $max_y);

            if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
              $increment = (int)$max_no + 1;
              $complaint_code = $max_st.sprintf("%06d", $increment);
            } else {
                $complaint_code = $max_st.$max_id;
            }
        } else {
            $complaint_code = $max_st.$max_id;
        }
    } else {
        $complaint_code = $max_st.$max_id;
    }
    
    
    $res_ckn_code = mysql_query("SELECT * FROM tbl_add_complain WHERE complaint_code ='".$complaint_code."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    // print_r($ckn_code);
    // echo "<br>";
    // print_r($n_code);
    // die();
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['complain_id'];
            $max = $n_code['complaint_code'];
            // echo $max;
            if(($max_rid) && $max) {
                $max_no = gw_substr($max, 9);
                $max_y = gw_substr($max, 4);
                $max_yr = gw_explode('-', $max_y);

                if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
                  $increment = (int)$max_rid + 1;
                  $complaint_code = $max_st.sprintf("%06d", $increment);
                } else {
                    $complaint_code = $max_st.$max_id;
                }
            } else {
                $complaint_code = $max_st.$max_id;
            }
        }
    }







$sql = "INSERT INTO tbl_add_complain(c_userid,owner_id,complaint_code,c_title,c_description,c_date,c_un,c_at,c_re,c_floor_id,complain_details,assigned_to,solution_remark,status,complex_id,c_image) values('$lead_id',$owner_id,'$complaint_code','$title','$description','$date','$unit','$_POST[txtat]','$_POST[txtre]','$floor','$_POST[complain_details]','$_POST[assigned_to]','$_POST[solution_remark]','$_POST[status]','$complex','$image_url')";
 
  if(mysql_query($sql,$link)){
    
    echo api_json("Data Addedd successfully","");
    die();
    }
    else {
      //print_r($sql);
      die(mysql_error());
    }








