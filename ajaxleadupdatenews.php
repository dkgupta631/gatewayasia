<?php require_once __DIR__ . '/php_compat.php';


include('config.php');

session_start();

$date = '';
    $checkin_date = '';
    
    $date1 = '';
    $checkout_date = '';
    

/*$result = mysql_query("SELECT * FROM tbl_booking ORDER BY booking_id DESC LIMIT 1",$link);
  while($row = mysql_fetch_array($result)){

  }*/ 
//if($_SESSION['login_type']=='3'){
  $createdbyid=$_SESSION['objLogin']['user_id'];
  $createdemptype=$_SESSION['login_type'];
//}else{
  
  $employeeid=$_POST['txtempid'];
  $createdemptype='3';
//}
if(isset($_POST['hotflag'])){
  $hotlink=$_POST['hotflag'];
}else{
  $hotlink='';
}
if($_FILES['uploaded_file']['name']!='' && isset($_FILES['uploaded_file'])){
  $image_url = uploadImage();
}else{
   $image_url = $_POST['txtimgurl'];
}
$sql="UPDATE tbl_leads SET lead_name = '$_POST[txtpersonname]', lead_mobile='$_POST[txtmobile]',lead_alter_mobile='$_POST[txtaltermobile]',lead_alter_email='$_POST[txtemail]',lead_source='$_POST[txtsource]',lead_remark='$_POST[txt_booking_notes]',lead_status='$_POST[statustxtnew]',lead_employee='$employeeid',lead_remark2='$_POST[remark2]',lead_agent='$_POST[agenidtxt]',lead_hot_flag='$hotlink',lead_modified_date='".gw_date('Y-m-d')."',lead_salutation='$_POST[txtsalutation]',lead_contact_type='$_POST[txtleadcontacttype]',lead_type='$_POST[txtleadtype]',lead_photo='$image_url',lead_external_referal='$_POST[externalreferal]',leademployee_referal='$_POST[txtreferalemployee]',cold_remark='$_POST[cold_remark]' WHERE lead_id='$_POST[txtleadids]'";

  //mysql_query($sql,$link);
 // $sql = "INSERT INTO tbl_booking(renter_id) values('1')";
  //echo $sql;
  //mysql_close($link);
    if(mysql_query($sql,$link)){
    //update unit status
    ////////////////////////
    //mysql_close($link);
   // $addinfo = 'block';
  //$msg = $_data['added_building_successfully'];
    //header("Location: dashboard.php?m=booking");
      
     
       
        
        echo true;
      
      }else{
        echo false;
      }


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