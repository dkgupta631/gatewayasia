<?php require_once __DIR__ . '/php_compat.php';


include('config.php');

session_start();

$last_chk_list = '';
$date = '';
    $checkin_date = ''; 
    
    $date1 = '';
    $checkout_date = '';
    

/*$result = mysql_query("SELECT * FROM tbl_booking ORDER BY booking_id DESC LIMIT 1",$link);
  while($row = mysql_fetch_array($result)){

  }*/ 
//if($_SESSION['login_type']=='3'){
  $createdbyid=$_SESSION['objLogin']['user_id'];
  //$createdemptype=$_SESSION['login_type'];
//}else{
  
  $employeeid=$_POST['txtempid'];
  $createdemptype='3';
//}
if(isset($_POST['hotflag'])){
  $hotlink=$_POST['hotflag'];
}else{
  $hotlink='';
}

$last_chk_list_res = mysql_query("SELECT * FROM tbl_checklist_history Order By checlist_his_id DESC LIMIT 1",$link);
if($last_chk_list_row = mysql_fetch_array($last_chk_list_res)) {
  $last_chk_list = $last_chk_list_row['checklist_lead_id'];
}

$year = gw_date('Y');
$max_id = "000001";
$max_st = "LEAD/";
$max_st = $max_st.$year.'-';
$new_checklist_lead_id = $max_st.$max_id;
if($last_chk_list) {
  $max = $last_chk_list;
  // echo $max;
  if(($max)) {
      $max_no = gw_substr($max, 10);
      $max_y = gw_substr($max, 5);
      $max_yr = gw_explode('-', $max_y);

      if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
        $increment = (int)$max_no + 1;
        $new_checklist_lead_id = $max_st.sprintf("%06d", $increment);
      }
  }
}

$image_url = uploadImage();
$sql = "INSERT INTO tbl_leads(lead_name,lead_mobile,lead_alter_mobile,lead_alter_email,lead_source,lead_remark,lead_status,lead_employee,laed_created_by_type, lead_employee_type,lead_created_by,lead_created_date,lead_remark2,lead_agent,lead_hot_flag,lead_salutation,lead_contact_type,lead_type,lead_photo,lead_external_referal,leademployee_referal,checklist_id,cold_remark) values('$_POST[txtpersonname]','$_POST[txtmobile]','$_POST[txtaltermobile]','$_POST[txtemail]','$_POST[txtsource]','$_POST[txt_booking_notes]','$_POST[statustxtnew]','".$employeeid."','".$_SESSION['login_type']."','".$createdemptype."','".$_SESSION['objLogin']['user_id']."','".gw_date('Y-m-d')."','$_POST[remark2]','$_POST[agenidtxt]','".$hotlink."','$_POST[txtsalutation]','$_POST[txtleadcontacttype]','$_POST[txtleadtype]','$image_url','$_POST[externalreferal]','$_POST[txtreferalemployee]','$_POST[customerselect]','$_POST[cold_remark]')";
  //mysql_query($sql,$link);
 // $sql = "INSERT INTO tbl_booking(renter_id) values('1')";

  //mysql_close($link);
    if(mysql_query($sql,$link)){
    //update unit status
    ////////////////////////
    //mysql_close($link);
   // $addinfo = 'block';
  //$msg = $_data['added_building_successfully'];
    //header("Location: dashboard.php?m=booking");
      $last_id = mysql_insert_id();
      if($last_id!='0'){
        $up ="UPDATE tbl_leads SET lead_ref_no='LD000".$last_id."' WHERE lead_id=".$last_id;
        mysql_query($up,$link);
        echo true;
      }
      }else{
        echo false;
      }

//for image upload
function uploadImage(){
  if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
    if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
      $temp = gw_explode(".",$_FILES["uploaded_file"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/uploads/leads/' . $newfilename);
    return $newfilename;
    }
    else{
      return '';
    }
  }
  return '';
}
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


?>