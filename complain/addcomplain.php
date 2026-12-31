<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_complain.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];




$success = "none";
$complaint_code = '';
$c_title = '';
$c_description = '';
$c_date = '';
$u_no = '';
$u_at = '';
$u_re = '';
$u_dp = '';
$u_gc = '';
$c_aid = '';
$c_month = '';
$c_year = '';
$c_userid = '';
$owner_id = '';
$image_building = WEB_URL . 'img/no_image.jpg';
$branch_id = '';
$title = $_data['text_1'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['text_8'];
$form_url = WEB_URL . "complain/addcomplain.php";
$id="";
$hdnid="0";
$complain_details = $assigned_to = $solution_remark = $billing_remark = $expenses_if_any = $status = $date_closed=$complexname= $floorids = '';
$asset_type_id = '';
$asset_id = '';
$contract_id = '';
$complaint_items = array();


if(isset($_POST['txtCTitle'])){
  if(isset($_POST['complexidsfor']) && $_POST['complexidsfor']) {  } else {
    $_POST['complexidsfor'] = 0;
  }

  if(isset($_POST['subdivnew']) && $_POST['subdivnew']) {  } else {
    $_POST['subdivnew'] = NULL;
  }

  if(isset($_POST['txtUN']) && $_POST['txtUN']) {  } else {
    $_POST['txtUN'] = NULL;
  }

  $asset_type_id = !empty($_POST['asset_type_id']) ? gw_implode(',', $_POST['asset_type_id']) : NULL;
  $asset_id = !empty($_POST['asset_id']) ? gw_implode(',', $_POST['asset_id']) : NULL;
  $contract_id = isset($_POST['contract_id']) ? (int)$_POST['contract_id'] : 0;
  $complaint_items = array();
  if(isset($_POST['complaint_item']) && is_array($_POST['complaint_item'])) {
    foreach($_POST['complaint_item'] as $item_index => $item_value) {
      $item_value = (int)$item_value;
      if(gw_num($item_value) > 0) {
        $complaint_items[] = array(
          'item' => $item_value,
          'issue' => isset($_POST['complaint_issue'][$item_index]) ? $_POST['complaint_issue'][$item_index] : '',
          'priority' => isset($_POST['complaint_priority'][$item_index]) ? $_POST['complaint_priority'][$item_index] : ''
        );
      }
    }
  }
  $complaint_items_json = mysql_real_escape_string(json_encode($complaint_items), $link);

  if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints'",$link);
    if(gw_num($_SESSION['login_type']) != 5) {
      if($accs_row = mysql_fetch_array($accs_qry)){
        // print_r($accs_row);die();
        if(gw_num($accs_row['add']) == 1) {      
        } else {
          redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
          redirectTo(WEB_URL . "dashboard.php?ad=acd");
      }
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

    // echo $complaint_code;die();
    

    $image_url = uploadImage();

  $txtCDate = null;
  if(isset($_POST['txtCDate']) && $_POST['txtCDate']) {
    $c_date = str_replace('/', '-', $_POST['txtCDate']);
    $txtCDate = gw_date('Y-m-d', gw_strtotime($c_date));
  }

  $date_closed = '';
  if(isset($_POST['date_closed']) && $_POST['date_closed']) {
    $c_date = str_replace('/', '-', $_POST['date_closed']);
    $date_closed = gw_date('Y-m-d', gw_strtotime($c_date));
  }
  
  $sql = "INSERT INTO tbl_add_complain(user_id,owner_id,complaint_code,c_title,c_description,c_date,c_un,c_at,c_re,c_floor_id,complain_details,assigned_to,solution_remark,expenses_if_any,contract_id,complaint_items,status,complex_id,lead_id,deal_id,c_image,asset_type_id,asset_id) values('$user_id','$_POST[owner]','$complaint_code','$_POST[txtCTitle]','$_POST[txtCDescription]','$txtCDate','$_POST[txtUN]','$_POST[txtat]','$_POST[txtre]','$_POST[subdivnew]','$_POST[complain_details]','$_POST[assigned_to]','$_POST[solution_remark]','$_POST[expenses_if_any]','$contract_id','$complaint_items_json','$_POST[status]','$_POST[complexidsfor]','$_POST[ddlLead]','$_POST[ddlDeal]','$image_url'," . ($asset_type_id ? "'$asset_type_id'" : "NULL") . "," . ($asset_id ? "'$asset_id'" : "NULL") . ")";
  if($date_closed) {
    $sql = "INSERT INTO tbl_add_complain(user_id,owner_id,complaint_code,c_title,c_description,c_date,c_un,c_at,c_re,c_floor_id,complain_details,assigned_to,solution_remark,expenses_if_any,contract_id,complaint_items,status,date_closed,complex_id,lead_id,deal_id,c_image,asset_type_id,asset_id) values('$user_id','$_POST[owner]','$complaint_code','$_POST[txtCTitle]','$_POST[txtCDescription]','$txtCDate','$_POST[txtUN]','$_POST[txtat]','$_POST[txtre]','$_POST[subdivnew]','$_POST[complain_details]','$_POST[assigned_to]','$_POST[solution_remark]','$_POST[expenses_if_any]','$contract_id','$complaint_items_json','$_POST[status]','$date_closed','$_POST[complexidsfor]','$_POST[ddlLead]','$_POST[ddlDeal]','$image_url'," . ($asset_type_id ? "'$asset_type_id'" : "NULL") . "," . ($asset_id ? "'$asset_id'" : "NULL") . ")";
  }
  //echo $sql;
  //die();

  if(mysql_query($sql,$link)){
    //update unit status
     $last_id = mysql_insert_id();
    $files  = $_FILES['file'];
    add_attachments($files, 'complaints', $last_id, '../uploads/complaints/', $link, 1);
      redirectTo(WEB_URL . 'complain/complainlist.php?m=add');

}
    else {
      //print_r($sql);
      die(mysql_error());
    }
  
  
  
}else{
  $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints'",$link);
  if(gw_num($_SESSION['login_type']) != 5) {
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['edit']) == 1) {      
      } else {
          redirectTo(WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
        redirectTo(WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $txtCDate = null;
  if(isset($_POST['txtCDate']) && $_POST['txtCDate']) {
    $c_date = str_replace('/', '-', $_POST['txtCDate']);
    $txtCDate = gw_date('Y-m-d', gw_strtotime($c_date));
  }

  $date_closed = '';
  if(isset($_POST['date_closed']) && $_POST['date_closed']) {
    $c_date = str_replace('/', '-', $_POST['date_closed']);
    $date_closed = gw_date('Y-m-d', gw_strtotime($c_date));
  }
  $image_url = uploadImage();
  if($image_url == ''){
      $image_url = $_POST['img_exist'];
    }
    
  $sql = "UPDATE `tbl_add_complain` SET `c_title`='".$_POST['txtCTitle']."',`c_description`='".$_POST['txtCDescription']."',`c_date`='".$txtCDate."',`c_un`='".$_POST['txtUN']."',`c_at`='".$_POST['txtat']."',`c_re`='".$_POST['txtre']."',`c_floor_id`='".$_POST['subdivnew']."',`complain_details`='".$_POST['complain_details']."',`assigned_to`='".$_POST['assigned_to']."',`solution_remark`='".$_POST['solution_remark']."',`expenses_if_any`='".$_POST['expenses_if_any']."',`contract_id`='$contract_id',`complaint_items`='$complaint_items_json',`status`='".$_POST['status']."',`complex_id`='".$_POST['complexidsfor']."',`c_image`='".$image_url."',`owner_id`='".$_POST['owner']."',`lead_id`='$_POST[ddlLead]',`deal_id`='$_POST[ddlDeal]',`asset_type_id`=" . ($asset_type_id ? "'$asset_type_id'" : "NULL") . ",`asset_id`=" . ($asset_id ? "'$asset_id'" : "NULL") . " WHERE complain_id='".$_GET['id']."'";
  if($date_closed) {
    $sql = "UPDATE `tbl_add_complain` SET `c_title`='".$_POST['txtCTitle']."',`c_description`='".$_POST['txtCDescription']."',`c_date`='".$txtCDate."',`c_un`='".$_POST['txtUN']."',`c_at`='".$_POST['txtat']."',`c_re`='".$_POST['txtre']."',`c_floor_id`='".$_POST['subdivnew']."',`complain_details`='".$_POST['complain_details']."',`assigned_to`='".$_POST['assigned_to']."',`solution_remark`='".$_POST['solution_remark']."',`expenses_if_any`='".$_POST['expenses_if_any']."',`contract_id`='$contract_id',`complaint_items`='$complaint_items_json',`status`='".$_POST['status']."',`date_closed`='".$date_closed."',`complex_id`='".$_POST['complexidsfor']."',`c_image`='".$image_url."',`owner_id`='".$_POST['owner']."',`lead_id`='$_POST[ddlLead]',`deal_id`='$_POST[ddlDeal]',`asset_type_id`=" . ($asset_type_id ? "'$asset_type_id'" : "NULL") . ",`asset_id`=" . ($asset_id ? "'$asset_id'" : "NULL") . " WHERE complain_id='".$_GET['id']."'";

  }

  
  //echo $sql;
  //die();

   if(mysql_query($sql,$link)){
      $files  = $_FILES['file'];
      add_attachments($files, 'complaints', $_GET['id'], '../uploads/complaints/', $link, 1);
    //update unit status
       redirectTo(WEB_URL . 'complain/complainlist.php?m=up');

}
    else {
      //print_r($sql);
      die(mysql_error());
    }


}

$success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
  $result = mysql_query("SELECT * FROM tbl_add_complain where complain_id = '" . $_GET['id'] . "'",$link);
  while($row = mysql_fetch_array($result)){
    
    $c_title = $row['c_title'];
    $c_description = $row['c_description'];
    $c_date = $row['c_date'];
     $c_month = $row['c_month'];
        $c_year = $row['c_year'];
    $u_no = $row['c_un'];
    $u_at = $row['c_at'];
    $u_re = $row['c_re'];
    $owner_id = $row['owner_id'];
    $u_dp = $row['c_dp'];
    $floorids = $row['c_floor_id'];
    $complexname = $row['complex_id'];
    $u_gc = $row['c_gc'];
    $hdnid = $_GET['id'];
    $title = $_data['text_1_1'];
    $button_text = $_data['update_button_text'];
    $successful_msg = $_data['text_9'];
    $complain_details = $row['complain_details'];
    $assigned_to = $row['assigned_to'];
    $solution_remark = $row['solution_remark'];
    $expenses_if_any = $row['expenses_if_any'];
    $contract_id = (int)$row['contract_id'];
    $complaint_items = json_decode($row['complaint_items'], true);
    if(!is_array($complaint_items)) $complaint_items = array();
    $billing_remark = $row['billing_remark'];
    $status = $row['status'];
    if($row['c_image'] != ''){

      $image_complaint = WEB_URL . 'img/upload/' . $row['c_image'];
      $img_track = $row['c_image'];
    }
    $date_closed = gw_date('d/m/Y',gw_strtotime($row['date_closed']));
    $asset_type_id = $row['asset_type_id'];
    $asset_id = $row['asset_id'];

    $form_url = WEB_URL . "complain/addcomplain.php?id=".$_GET['id'];
  }
  
  //mysql_close($link);

} 

function uploadImage(){
  if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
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

//upload attachments
function add_attachments($files = null, $related_type = '', $related_id = 0, $desired_dir = null, $link = null, $status = 0) {
  
  //$sql_d ="DELETE FROM `tbl_attachments` WHERE related_id='".$related_id."'";

  //mysql_query($sql_d,$link);
    
  $errors= array();
  foreach($files['tmp_name'] as $key => $tmp_name ){
    if($files['name'][$key]!="")
    {
    $file_name  =   $related_id.$key.$files['name'][$key];
    $file_size  = $files['size'][$key];
    $file_tmp   = $files['tmp_name'][$key];
    $file_type  = $files['type'][$key];

    if(gw_num($file_size) > 2097152){
      $errors[]='File size must be less than 2 MB';
    }   
        
    $sql = "INSERT INTO tbl_image_uploads(img_type_id,type,imgpath,status) values('$related_id','complaints','$file_name','$status')";
    // die();

    mysql_query($sql,$link);

    if(empty($errors)==true){
      if(is_dir($desired_dir)==false){
        mkdir("$desired_dir", 0700);    // Create directory if it does not exist
      }
      if(is_dir("$desired_dir/".$file_name)==false){
        move_uploaded_file($file_tmp,"../uploads/$desired_dir/".$file_name);
      }else{                  //rename the file if another one exist
        $new_dir=$desired_dir.$file_name.time();
         rename($file_tmp,$new_dir) ;       
      }
      //mysql_query($query);      
    }else{
      print_r($errors);
    }  
  }
  }
  }
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo $title;?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['text_2'];?></li>
    <li class="active"><?php echo $_data['text_3'];?></li>
  </ol>
  
  <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>complain/complainlist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
  
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
  
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
          <div class="row" style="margin-bottom:20px;padding:15px;border:1px solid #ddd;background:#f8f8f8;">
            <div class="col-lg-3"><label for="owner">Owner / Tenant :</label><select name="owner" id="owner" class="form-control" required><option value="">--Select Owner / Tenant--</option><?php $result_Deals = mysql_query("SELECT call_checklist_id, checklist_name, guest_name, deal_type FROM tbl_call_checklist WHERE direct_lead=1 AND deal_type IN ('rental','deal') ORDER BY call_checklist_id DESC", $link); while($row_Deals = mysql_fetch_array($result_Deals)){ ?><option value="<?php echo $row_Deals['call_checklist_id'];?>" <?php if(gw_eq($owner_id , $row_Deals['call_checklist_id'])) echo 'selected'; ?>><?php echo gw_htmlspecialchars($row_Deals['guest_name'] ? $row_Deals['guest_name'] : $row_Deals['checklist_name']); ?> [<?php echo strtoupper($row_Deals['deal_type']); ?>]</option><?php } ?></select></div>
            <div class="col-lg-3"><label>Complex :</label><input id="context_complex" class="form-control" readonly></div>
            <div class="col-lg-2"><label>Subdivision :</label><input id="context_subdivision" class="form-control" readonly></div>
            <div class="col-lg-2"><label>Unit :</label><input id="context_unit" class="form-control" readonly></div>
            <div class="col-lg-3"><label for="contract_id">Contract :</label><select name="contract_id" id="contract_id" class="form-control"><option value="">Select Contract</option><?php if(gw_num($contract_id) > 0){ $edit_contracts = mysql_query("SELECT contract_id, contreact_ref_no FROM tbl_contract WHERE contract_id='".$contract_id."'", $link); while($edit_contract = mysql_fetch_array($edit_contracts)){ $edit_contract_ref = gw_trim((string)$edit_contract['contreact_ref_no']); if($edit_contract_ref === '') $edit_contract_ref = 'CON/' . gw_date('Y') . '/' . str_pad((int)$edit_contract['contract_id'], 3, '0', STR_PAD_LEFT); ?><option value="<?php echo (int)$edit_contract['contract_id']; ?>" selected><?php echo gw_htmlspecialchars($edit_contract_ref, ENT_QUOTES, 'UTF-8'); ?></option><?php } } ?></select></div>
            <div class="col-lg-2"><label>Lead :</label><input id="context_lead" class="form-control" readonly><input type="hidden" name="ddlLead" id="ddlLead"></div>
            <div class="col-lg-3" style="margin-top:10px;"><label>Deal :</label><input id="context_deal" class="form-control" readonly><input type="hidden" name="ddlDeal" id="ddlDeal"></div>
          </div>
           
          <div class="row" >
               <div class="col-lg-12">
                 <label>Complaint Items</label>
                 <table class="table table-bordered" id="complaint-items-grid"><thead><tr><th>Select Item</th><th>Issue</th><th>Priority</th><th>+/-</th></tr></thead><tbody>
                 <?php if(empty($complaint_items)) $complaint_items = array(array('item'=>'','issue'=>'','priority'=>'')); foreach($complaint_items as $item_row){ ?><tr><td><select name="complaint_item[]" class="form-control complaint-item-select"><option value="">Select Item</option><?php $asset_options = mysql_query("SELECT asset_id,type_name FROM bmms_asset_types WHERE status=1 ORDER BY type_name", $link); while($asset_option = mysql_fetch_array($asset_options)){ ?><option value="<?php echo (int)$asset_option['asset_id']; ?>" <?php echo ((string)$item_row['item'] === (string)$asset_option['asset_id']) ? 'selected' : ''; ?>><?php echo gw_htmlspecialchars($asset_option['type_name'], ENT_QUOTES, 'UTF-8'); ?></option><?php } ?></select></td><td><input type="text" name="complaint_issue[]" class="form-control" value="<?php echo gw_htmlspecialchars($item_row['issue'], ENT_QUOTES, 'UTF-8'); ?>"></td><td><select name="complaint_priority[]" class="form-control"><option value="Low" <?php echo $item_row['priority'] === 'Low' ? 'selected' : ''; ?>>Low</option><option value="Medium" <?php echo $item_row['priority'] === 'Medium' ? 'selected' : ''; ?>>Medium</option><option value="High" <?php echo $item_row['priority'] === 'High' ? 'selected' : ''; ?>>High</option></select></td><td><button type="button" class="btn btn-success complaint-add-row">+</button> <button type="button" class="btn btn-danger complaint-remove-row">-</button></td></tr><?php } ?>
                 </tbody></table>
               </div>
               <div class="col-lg-3 complaint-context-legacy">
                    <div class="table-form-inp">
            <label for="ddlbuilding">Owner / Tenant :</label>
            <select id="owner_legacy" class="form-control" disabled>
              <option value="">--Select--</option>
              <?php 
            $result_Deals = mysql_query("SELECT * FROM tbl_call_checklist  order by call_checklist_id DESC",$link);
          while($row_Deals = mysql_fetch_array($result_Deals)){?>
              <option value="<?php echo $row_Deals['call_checklist_id'];?>"  <?php if(gw_eq($owner_id , $row_Deals['call_checklist_id'])){echo 'selected';}?> ><?php echo $row_Deals['checklist_name'];?>_<?php echo $row_Deals['call_checklist_id'];?></option>
              <?php } ?>
            </select>
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="txtCTitle"><?php echo $_data['text_5'];?> <span style="color:red;">*</span> :</label>
            <input type="text" name="txtCTitle" value="<?php echo $c_title;?>" id="txtCTitle" class="form-control" />
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="txtCDescription"><?php echo $_data['text_6'];?> <span style="color:red;">*</span> :</label>
            <textarea name="txtCDescription" id="txtCDescription" class="form-control wws"><?php echo $c_description;?></textarea>
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="txtCDate"><?php echo $_data['text_7'];?> <span style="color:red;">*</span> :</label>
            <input type="date" name="txtCDate" value="<?php echo $c_date;?>" id="txtCDate" class="form-control"/>
            <!-- <input type="text" name="txtCDate" value="<?php echo $c_date;?>" id="txtCDate" class="form-control datepicker"/> -->
          </div>
               </div>
               
           </div>
           <div class="row" style="margin-top:15px;">
               <div class="col-lg-3 complaint-context-legacy">
                   <div class="table-form-inp">
            <label for="txtUN"><?php echo 'Complex';?> :</label>
      <select name="complexidsfor" id="buildingselect"  class="form-control">
              <option value="">select</option>
              <?php 
            $result_unit = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
          while($row_unit = mysql_fetch_array($result_unit)){?>
              <option <?php if(gw_eq($complexname , $row_unit['bldid'])){echo 'selected';}?> value="<?php echo $row_unit['bldid'];?>"><?php echo $row_unit['name'];?></option>
              <?php } ?>
            </select>
          </div>
               </div>
               <div class="col-lg-3 complaint-context-legacy">
                   <div class="table-form-inp">
            <label for="txtUN"><?php echo 'Subdivision';?> :</label>
      <select name="subdivnew" id="floorselect"  class="form-control">
              <option value="">select</option>
              <?php 

                  if(gw_num($floorids)!=0 && $complexname!=''){
                    $result_sub = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='".$complexname."'",$link);
                    while($row_sub = mysql_fetch_array($result_sub)){?>
                        <option <?php if(gw_eq($floorids , $row_sub['building_floor_id'])){echo 'selected';}?> value="<?php echo $row_sub['building_floor_id'];?>"><?php echo $row_sub['floor_no'];?></option>
                      <?php  }
                  }

                         ?>
            </select>
          </div>
               </div>
               <div class="col-lg-3 complaint-context-legacy">
                   <div class="table-form-inp">
            <label for="txtUN"><?php echo 'Unit No';?> :</label>
      <select name="txtUN" id="unitselect" onchange="getOwnerInfo(this.value);" class="form-control">
              <option value="">select</option>
              <?php 
         //   $result_unit = mysql_query("SELECT * FROM tbl_add_unit order by uid ASC",$link);
          // while($row_unit = mysql_fetch_array($result_unit)){?>
               <!--<option <?php if(gw_eq($u_no , $row_unit['uid'])){echo 'selected';}?> value="<?php echo $row_unit['uid'];?>"><?php echo $row_unit['unit_no'];?></option>-->
             <?php // } ?>

             <?php

             if(gw_num($floorids)!=0 && $u_no!=''){
                    $result_ut = mysql_query("SELECT * FROM tbl_add_unit WHERE building_floor_id=".$floorids." order by uid ASC",$link);
                    while($row_ut = mysql_fetch_array($result_ut)){
                      ?>
                        <option <?php if(gw_eq($u_no , $row_ut['uid'])){echo 'selected';}?> value="<?php echo $row_ut['uid'];?>"><?php echo $row_ut['unit_no'];?></option>
                      <?php  }
                            }

                         ?>




            </select>
          </div>
               </div>
               <div class="col-lg-3 complaint-context-legacy">
    <label for="ddlLead">Lead:</label>
    <select id="ddlLead_legacy" class="form-control select2" disabled>
        <option value="">--Select Lead--</option>
        <?php
       
        $lead_result = mysql_query("
            SELECT call_checklist_id, checklist_name, added_date 
            FROM tbl_call_checklist WHERE direct_deal=2 order by call_checklist_id DESC", 
              $link);
        while ($lead_row = mysql_fetch_array($lead_result)) {
            $year = gw_date('Y', gw_strtotime($lead_row['added_date']));
            $formatted_lead_id = 'LD'.$year.'/'.$lead_row['call_checklist_id'];
            echo '<option value="'.$lead_row['call_checklist_id'].'">'.$lead_row['checklist_name'].' ('.$formatted_lead_id.')</option>';
        }
        ?>
    </select>
</div>

<div class="col-lg-3 complaint-context-legacy">
    <label for="ddlDeal">Deal:</label>
    <select id="ddlDeal_legacy" class="form-control" disabled>
        <option value="">--Select Deal--</option>
    </select>
</div>
               <div class="col-lg-3">
                     <div class="table-form-inp">
            <label for="txtat"><?php echo 'Action Taken';?>  :</label>
            <input type="text" name="txtat" value="<?php echo $u_at;?>" id="txtat" class="form-control"/>
          </div>
               </div>
                   <div class="col-lg-3">
                      <div class="table-form-inp">
      <?php $status_array = array('open','closed'); ?>
            <label for="status"><?php echo 'Status';?>  :</label>
            <select name="status" id="status" class="form-control"/>
        <?php if(gw_count($status_array) > 0): ?>
          <?php foreach($status_array as $stat): ?>
            <option value="<?= $stat ?>" <?php if(gw_eq($stat , $status)) echo 'selected'; ?>><?= ucwords($stat) ?></option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
          </div>
               </div>
               <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="date_closed"><?php echo 'Date Closed';?>  :</label>
            <input type="date" name="date_closed" value="<?php echo $date_closed;?>" id="date_closed" class="form-control"/>
            <!-- <input type="text" name="date_closed" value="<?php echo $date_closed;?>" id="date_closed" class="form-control datepicker"/> -->
          </div>
               </div>
               
           </div>
           
           <div class="row" style="margin-top:15px;">
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="txtre"><?php echo 'Resolved (Yes / No)';?> :</label>
            <select name="txtre" id="txtre" class="form-control">
              <option value="yes" <?php if($u_re=='yes'){echo 'selected';} ?>>
                Yes
              </option>
              <option value="no" <?php if($u_re=='no'){echo 'selected';} ?>>
                No
              </option>
            </select>
            
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="complain_details"><?php echo 'Complain Details';?>  :</label>
            <textarea name="complain_details" id="complain_details" class="form-control"><?php echo $complain_details;?></textarea>
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="assigned_to"><?php echo 'Assigned To';?>  :</label>

            <select name="assigned_to" id="assigned_to" class="form-control">
              <option value="">
                Select
              </option>
              <?php  if($assigned_to!='' && $assigned_to!='0'){

                $result_all_members_array = mysql_query("SELECT tbl_add_management_committee.* FROM tbl_add_management_committee",$link);
                while($allmember=mysql_fetch_object($result_all_members_array)){ ?>
                      <option value="<?php echo $allmember->mc_id; ?>" <?php if(gw_eq($assigned_to,$allmember->mc_id)){ echo 'selected'; } ?>><?php echo $allmember->mc_name; ?></option>
              <?php   }
              } ?>
            </select>
            
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="solution_remark"><?php echo 'Solution Remark';?>  :</label>
            <textarea name="solution_remark" id="solution_remark" class="form-control"><?php echo $solution_remark;?></textarea>
          </div>
               </div>
               <div class="col-lg-3">
                   <div class="table-form-inp">
            <label for="expenses_if_any">Expenses if Any :</label>
            <textarea name="expenses_if_any" id="expenses_if_any" class="form-control"><?php echo gw_htmlspecialchars($expenses_if_any, ENT_QUOTES, 'UTF-8');?></textarea>
          </div>
               </div>
           </div>

           <div class="row" style="margin-top:15px;">
               <div class="col-lg-4">
                   <div class="table-form-inp">
                       <label for="asset_type_id">Asset Type :</label>
                       <select name="asset_type_id[]" id="asset_type_id" class="form-control" multiple>
                           <?php
                           $result_asset_types = mysql_query("SELECT asset_id, type_name FROM bmms_asset_types WHERE status = 1 ORDER BY type_name ASC", $link);
                           if ($result_asset_types) {
                               $selected_asset_types = $asset_type_id ? gw_explode(',', $asset_type_id) : [];
                               while ($row_asset_type = mysql_fetch_array($result_asset_types)) {
                                   $selected = gw_in_array($row_asset_type['asset_id'], $selected_asset_types) ? 'selected' : '';
                                   echo '<option value="' . $row_asset_type['asset_id'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_asset_type['type_name']) . '</option>';
                               }
                               mysql_free_result($result_asset_types);
                           }
                           ?>
                       </select>
                   </div>
               </div>
               <div class="col-lg-4">
                   <div class="table-form-inp">
                       <label for="asset_id">Asset :</label>
                       <select name="asset_id[]" id="asset_id" class="form-control" multiple>
                           <?php
                           $result_assets = mysql_query("SELECT asset_type_id, asset_type FROM tbl_asset_type ORDER BY asset_type ASC", $link);
                           if ($result_assets) {
                               $selected_assets = $asset_id ? gw_explode(',', $asset_id) : [];
                               while ($row_asset = mysql_fetch_array($result_assets)) {
                                   $selected = gw_in_array($row_asset['asset_type_id'], $selected_assets) ? 'selected' : '';
                                   echo '<option value="' . $row_asset['asset_type_id'] . '" ' . $selected . '>' . gw_htmlspecialchars($row_asset['asset_type']) . '</option>';
                               }
                               mysql_free_result($result_assets);
                           }
                           ?>
                       </select>
                   </div>
               </div>
           </div>
           
           
           
           <div class="row" style="margin-top:15px;">
               <div class="col-lg-4">
                    <div class="table-form-inp">
            <label for="txtUnit"><?php echo 'Pictures';?> :</label>
        <input type="file" name="uploaded_file" onchange="loadFile(event)"   style="width:100%; background:#fff;"/>   <?php 
  //if($building_id != '0')
  //{
   ?>

             <img class="form-control" src="<?php echo $image_complaint; ?>" style="height:100px;width:100px; margin-top:15px;" id="output"/>
           <?php  //} ?>
          </div>
                   
               </div>
               <div class="col-lg-5">
                   <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
          <div class="table-form-inp" style="margin-top:20px;">
                <label>  </label>
                
            <div id="filediv" class="arra" ><input name="file[]" type="file" id="file"/></div>
              <input type="button" id="add_more" class="upload" value="Add More Images"/>
            </div>
               </div>
               
               
           </div>
          
            
          
    
      
   
      
     


             <table width="791" class="table table-striped tablcss ">
   
      <tr>
           <?php
       $related_id = $_GET['id'];
    

       $imgresult = mysql_query("SELECT * FROM tbl_image_uploads where img_type_id=$related_id AND type='complaints' AND status = 1");
      while($row2 = mysql_fetch_array($imgresult)){ ?>
        <td>
          
           <?php   
        echo '<a class="maxi" href="../uploads/complaints/'.$row2['imgpath'].'" download><img src="../uploads/complaints/'.$row2['imgpath'].'" style="max-width:100px;"></a>';

          echo '<a id="'.$row2['upload_id'].'" href="#" class="trash">Delete</a>';
            ?>
        </td>
        <?php  }  ?>
      </tr>
    
  </table>
  
  

          
           
          <div class=" buttonrightclass" style="margin-top:15px; display:flex; justify-content:flex-start; align-items:center;">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
          </div>
        </div>
        <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
      </form>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<script type="text/javascript">
function validateMe(){
  if($("#txtCTitle").val() == ''){
    alert("Title is Required !!!");
    $("#txtCTitle").focus();
    return false;
  }
  else if($("#txtCDescription").val() == ''){
    alert("Description is Required !!!");
    $("#txtCDescription").focus();
    return false;
  }
  else if($("#txtCDate").val() == ''){
    alert("Date is  Required !!!");
    $("#txtCDate").focus();
    return false;
  }
  else{
    return true;
  }
}

$(document).ready(function(){
    function loadComplaintContracts(unitId){
      var contractSelect = $('#contract_id');
      contractSelect.html('<option value="">Select Contract</option>');
      if(!unitId) return;
      $.post('<?php echo WEB_URL; ?>complain/fetch_unit_contracts.php', {unit_id: unitId}, function(contracts){
        $.each(contracts, function(index, contract){
          contractSelect.append($('<option>', {value: contract.id, text: contract.reference}));
        });
        <?php if(gw_num($contract_id) > 0){ ?> contractSelect.val('<?php echo (int)$contract_id; ?>'); <?php } ?>
        contractSelect.trigger('change');
      }, 'json');
    }
    
    $('body').on('change','#owner',function(){
             var ownerId = $(this).val();
             $.ajax({
                       type:'POST',
                       url:'<?php echo WEB_URL."complain/fetch_owner_tenant_context.php"?>',
                        data: {contact_id : ownerId},
                         dataType: 'json',
                          success: function(response){
                                 if (!response.ok) return;
                                 $('#context_complex').val(response.complex_name);
                                 $('#context_subdivision').val(response.subdivision_name);
                                 $('#context_unit').val(response.unit_name);
                                 $('#context_lead').val(response.lead_name);
                                 $('#context_deal').val(response.deal_name);
                                 $('#ddlLead').val(response.lead_id);
                                 $('#ddlDeal').val(response.deal_id);
                                 $('#buildingselect').html('<option value="' + response.complex_id + '" selected>' + response.complex_name + '</option>');
                                 $('#floorselect').html('<option value="' + response.subdivision_id + '" selected>' + response.subdivision_name + '</option>');
                                 $('#unitselect').html('<option value="' + response.unit_id + '" selected>' + response.unit_name + '</option>');
                                 loadComplaintContracts(response.unit_id);
                           
                          },
                   });
        });

    $('body').on('change', '#unitselect', function(){ loadComplaintContracts($(this).val()); });

    $('body').on('click', '.complaint-add-row', function(){
      var row = $('#complaint-items-grid tbody tr:first').clone();
      row.find('input').val('');
      row.find('select').each(function(){ $(this).val($(this).find('option:first').val()); });
      $('#complaint-items-grid tbody').append(row);
      row.find('.complaint-item-select').select2({width:'100%'});
    });
    $('body').on('click', '.complaint-remove-row', function(){
      if($('#complaint-items-grid tbody tr').length > 1) $(this).closest('tr').remove();
    });
 $('body').on('change', '#floorselect', function(){
          var subdiv = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : subdiv, all : 'all'},
          success: function(data){
            $('#unitselect').html(data);
           
          },
         
        });
        });


        $('body').on('change', '#buildingselect', function(){
          var buildid = $(this).val();
           $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."ajax/getallmembersincomplex.php"; ?>',
            
            data: {buildid : buildid},
            success: function(data){
              $('#assigned_to').html(data);
             
            },
           
          });
        });


});
  $(function(){
        $('.trash').click(function(){
            var del_id= $(this).attr('id');
           // alert(del_id);
          // var ownid= $("#hdn").val()
          //  var $ele = $(this).parent().parent();
           // var el = this;
            $.ajax({
                type:'POST',
                url:'delete_complaint_img.php?id='+del_id,
                data:del_id,
                success: function(data){
                    location.reload();
                    }

                })
            })
    });
</script>
<script>
$(document).ready(function() {
    
    $('#ddlLead').change(function() {
        var lead_id = $(this).val();
        if (lead_id != '') {
            $.ajax({
                url: "fetch_deals.php",
                method: "POST",
                data: {lead_id: lead_id},
                success: function(data) {
                    $('#ddlDeal').html(data);

                }
            });
        } else {
            $('#ddlDeal').html('<option value="">--Select Deal--</option>');
           
        }
    });
});

// Initialize Select2 for multi-select dropdowns
$(document).ready(function() {
    $('#asset_type_id').select2({
        placeholder: "Select Asset Types",
        allowClear: true
    });
    $('#asset_id').select2({
        placeholder: "Select Assets",
        allowClear: true
    });
});
</script>

<!-- Include Select2 CSS and JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
.select2-container {
    width: 100% !important;
}
.complaint-context-legacy {
    display: none;
}
</style>

<?php include('../footer.php'); ?>
