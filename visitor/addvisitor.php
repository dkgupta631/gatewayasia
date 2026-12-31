<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_visitor.php');

if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];

$success = "none";
$title = $_data['text_1'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['text_15'];
$form_url = WEB_URL . "visitor/addvisitor.php";
$hdnid = "0";

$floor_id = $unit_id = $name = $mobile = $address = $intime = $outtime = $xdate = '';
$branch_id = $issue_date = $complexid = $vis_photo = $id_photo = '';
$pass_return = 1;
$vis_other_inf = $owner_id = '';
$visitor_description = $visitor_type = $visitor_remarks = $visitor_request = $pass_no = $closed = '';

if (isset($_GET['id']) && $_GET['id'] != '') {
    $result = mysql_query("SELECT * FROM tbl_visitor WHERE vid = '" . (int)$_GET['id'] . "'", $link);
    if ($row = mysql_fetch_array($result)) {
        
        $issue_date = gw_date('d/m/Y', gw_strtotime($row['issue_date']));
        $name = $row['name'];
        $mobile = $row['mobile'];
        $address = $row['address'];
        $floor_id = $row['floor_id'];
        $unit_id = $row['unit_id'];
        $intime = $row['intime'];
        $outtime = $row['outtime'];
        $indate = $row['indate'];
        $outdate = $row['outdate'];
        $inacttime = $row['inacttime'];
        $outacttime = $row['outacttime'];
        $inactdate =  $row['inactdate'];
        $outactdate = $row['outactdate'];
        $complexid = $row['complex_id'];
        $vis_photo = $row['vis_photo'];
        $id_photo = $row['id_photo'];
        $pass_return = $row['pass_return'];
        $vis_other_inf = $row['vis_other_inf'];
        $owner_id = $row['owner_id'];
        $visitor_description = $row['visitor_description'];
        $visitor_type = $row['visitor_type'];
        $visitor_remarks = $row['visitor_remarks'];
        $visitor_request = $row['visitor_request'];
        $pass_no = $row['pass_no'];
        $closed = $row['closed'];
        if (strtolower((string)$row['check_out_status']) === 'yes') {
            redirectTo(WEB_URL . 'visitor/visitorlist.php?m=closed');
            die();
        }
        // visitor_type is now the visitor's citizenship category.  Existing
        // purpose values are left in the database and default to citizen when edited.
        if (!gw_in_array($visitor_type, array('foreigner', 'cambodian_citizen'))) {
            $visitor_type = 'cambodian_citizen';
        }
        $hdnid = $_GET['id']; 
        $title = $_data['text_16'];
        $button_text = $_data['update_button_text'];
        $successful_msg = $_data['text_17'];
        $form_url = WEB_URL . "visitor/addvisitor.php?id=" . $_GET['id'];
    }
}
//echo "<pre>"; print_r($row); die;

if (isset($_POST['txtName'])) {
    // Do not allow a crafted form request to modify a visitor after checkout.
    if ($hdnid != '0') {
        $closed_result = mysql_query("SELECT check_out_status FROM tbl_visitor WHERE vid = '" . (int)$hdnid . "'", $link);
        $closed_visitor = mysql_fetch_array($closed_result);
        if ($closed_visitor && strtolower((string)$closed_visitor['check_out_status']) === 'yes') {
            redirectTo(WEB_URL . 'visitor/visitorlist.php?m=closed');
            die();
        }
    }

    $submitted_pass_no = gw_trim($_POST['pass_no']);
    $pass_no_sql = mysql_real_escape_string($submitted_pass_no, $link);
    $duplicate_pass_sql = "SELECT vid FROM tbl_visitor WHERE pass_no = '$pass_no_sql'";
    if ($hdnid != '0') {
        $duplicate_pass_sql .= " AND vid != '" . (int)$hdnid . "'";
    }
    $duplicate_pass_result = mysql_query($duplicate_pass_sql, $link);
    if ($submitted_pass_no === '' || ($duplicate_pass_result && mysql_num_rows($duplicate_pass_result) > 0)) {
        $error = $submitted_pass_no === '' ? 'Pass No is required.' : 'Pass No already exists. Please use a unique Pass No.';
        redirectTo($form_url . (gw_strpos($form_url, '?') === false ? '?' : '&') . 'error=' . urlencode($error));
        die();
    }

    $pass_return = isset($_POST['pass_return']) ? $_POST['pass_return'] : 0;

    $add_vis_photo = handleFileUpload('vis_photo', $vis_photo);
    $add_id_photo = handleFileUpload('id_photo', $id_photo);

    $month = gw_date('m');
    $year = gw_date('Y');

    $issue_date = gw_date('Y-m-d', gw_strtotime($_POST['txtIssueDate']));

    $inactdate = !empty($_POST['txtActInDate']) ? "'" . gw_date('Y-m-d', gw_strtotime($_POST['txtActInDate'])) . "'" : "NULL";
    $outactdate = !empty($_POST['txtActOutDate']) ? "'" . gw_date('Y-m-d', gw_strtotime($_POST['txtActOutDate'])) . "'" : "NULL";

    $inacttime = !empty($_POST['txtActInTime']) ? "'" . $_POST['txtActInTime'] . "'" : "NULL";
    $outacttime = !empty($_POST['txtActOuttime']) ? "'" . $_POST['txtActOuttime'] . "'" : "NULL";

    if ($hdnid == "0") {
        $sql = "INSERT INTO `tbl_visitor` (
                    user_id, issue_date, name, mobile, address, floor_id, unit_id, indate, outdate, 
                    intime, outtime, xmonth, xyear, inactdate, outactdate, inacttime, outacttime, 
                    branch_id, visitor_description, visitor_type, visitor_remarks, visitor_request, 
                    pass_no, check_in_status, complex_id, vis_photo, id_photo, pass_return, vis_other_inf
                ) VALUES (
                    '$user_id', '$issue_date', '$_POST[txtName]', '$_POST[txtMobile]', '$_POST[txtAddress]', 
                    '$_POST[ddlFloorNo]', '$_POST[ddlUnitNo]', '$_POST[txtInDate]', '$_POST[txtOutDate]', '$_POST[txtInTime]', 
                    '$_POST[txtOutTime]', $month, $year, $inactdate, $outactdate, $inacttime, 
                    $outacttime, '" . $_SESSION['objLogin']['branch_id'] . "', '$_POST[visitor_description]', 
                    '$_POST[visitor_type]', '$_POST[visitor_remarks]', '$_POST[visitor_request]', '$pass_no_sql', 
                    '$_POST[closed]', '$_POST[complex]', '$add_vis_photo', '$add_id_photo', '$pass_return', 
                    '$_POST[vis_other_inf]'
                )";
        $query = mysql_query($sql, $link);
        $redirect_url = WEB_URL . 'visitor/visitorlist.php?m=add';
    } else {
        $sql = "UPDATE `tbl_visitor` SET 
                    issue_date = '$issue_date', name = '$_POST[txtName]', mobile = '$_POST[txtMobile]', 
                    address = '$_POST[txtAddress]', floor_id = '$_POST[ddlFloorNo]', unit_id = '$_POST[ddlUnitNo]', indate='$_POST[txtInDate]', outdate='$_POST[txtOutDate]',
                    intime = '$_POST[txtInTime]', outtime = '$_POST[txtOutTime]', visitor_description = '$_POST[visitor_description]', inactdate=$inactdate, outactdate=$outactdate, inacttime=$inacttime, outacttime=$outacttime, 
                    visitor_type = '$_POST[visitor_type]', visitor_remarks = '$_POST[visitor_remarks]', 
                    visitor_request = '$_POST[visitor_request]', pass_no = '$pass_no_sql', check_in_status = '$_POST[closed]', 
                    complex_id = '$_POST[complex]', pass_return = '$_POST[pass_return]', vis_other_inf = '$_POST[vis_other_inf]'
                WHERE vid = '$hdnid'";
        //echo $sql; die;
        $query = mysql_query($sql, $link);

        if (!gw_eq($add_vis_photo , $vis_photo) && $add_vis_photo != '') {
            $sqlupdate_1 = "UPDATE tbl_visitor SET vis_photo = '$add_vis_photo' WHERE vid = '$hdnid'";
            mysql_query($sqlupdate_1, $link);
        }
        if (!gw_eq($add_id_photo , $id_photo) && $add_id_photo != '') {
            $sqlupdate_2 = "UPDATE tbl_visitor SET id_photo = '$add_id_photo' WHERE vid = '$hdnid'";
            mysql_query($sqlupdate_2, $link);
        }
        $redirect_url = WEB_URL . 'visitor/visitorlist.php?m=up';
    }

    mysql_close($link);
    if ($query) {
        redirectTo($redirect_url);
    } else {
        redirectTo($form_url . (gw_strpos($form_url, '?') === false ? '?' : '&') . 'error=' . urlencode('Unable to save the visitor. Please try again.'));
    }
    die();
}



function handleFileUpload($fieldName, $existingFile) {
    if (isset($_FILES[$fieldName]) && $_FILES[$fieldName]['name'] != '') {
        $filename = basename($_FILES[$fieldName]['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (gw_in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
            $newfilename = NewGuid() . '.' . $ext;
            move_uploaded_file($_FILES[$fieldName]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
            return $newfilename;
        }
    }
    return $existingFile;
}

function NewGuid() {
    return strtoupper(md5(uniqid(rand(), true)));
}
?>

<!-- Content Header (Page header) -->

<style>
    .top-bx{
        background:#f2f2f2;
        padding:15px;
        border-radius:10px;
        display:flex;
        justify-content:space-between;
       
        
        
    }
    .top-bx p{
        margin:0;
        font-size:19px;
        font-weight:600;
    }
       .top-bx p span{
           font-weight:400;
           color:red;
           margin-left:10px;
       }
       .top-bx table{
           width:100%;
           
       }
        .top-bx table tr td{
            padding:12px 2px ;
            font-size:17px;
            font-weight:600;
        }
        .top-bx table tr td span{
            margin-left:10px;
            font-weight:500;
        }
        .min-height-115{
            min-height:115px;
        }
        .form-group select,  .form-group input ,.form-group textarea  {
            height:45px !important;
           
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered{
            height:45px !important;
             border-radius:8px !important;
        }
        .custom-box-body .custom-row{
            display:flex;
            flex-wrap:wrap;
            row-gap:14px;
            border-radius:10px;
            box-shadow: rgba(0, 0, 0, 0.16) 0px 1px 4px;
            padding:20px 7px;
            margin:unset;
        }
        .custom-box-body .form-group{
                float: unset !important;
    margin:unset !important;
    width:100% !important;
        }
        .custom-box-body{
            padding:13px;
            
        }
        .box-body .form-group input{
             border-radius:8px !important;
        }
        .select2-container--default .select2-selection--single {
    background-color: #fff;
    border: 1px solid #ccc;
    border-radius: 8px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
   
    padding-top: 5px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
   
    top: 8px !important;
    right: 2px !important;
}
 .box-body .form-group label{
     font-size:15px !important;
     font-weight:600 !important;
 }
 .box-body .form-group input{
     width:100% !important
 }
 input::file-selector-button {
  font-weight: bold;
  color: #fff;
  border-radius:30px !important;
  background:#364978;
  border-radius: 3px;
  padding:7px 7px;
  font-size:13px;
  border:0;
  margin-top:1px;
}
.prv-img{
    width:120px;
    height:90px;
    border-radius:7px;
    object-fit:cover;
    margin-top:10px;

    
}
.box-body .form-group textarea {
    border-radius: 8px !important;
    font-size: 16px;
    max-height: 45px !important;
}
</style>

<section class="content-header">
  <!--<h1><?php echo $title;?></h1>-->
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['text_2'];?></li>
    <li class="active"><?php echo $_data['text_3'];?></li>
  </ol>
  
  <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>visitor/visitorlist.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
  
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
     <?php
$checkout_time = $actual_checkout_time = null;

if (!empty($outdate) && !empty($outtime)) {
    $checkout_time = new DateTime("$outdate $outtime");
  
}

if (!empty($outactdate) && !empty($outacttime) && gw_strtotime("$outactdate $outacttime") !== false) {
    
    $actual_checkout_time = new DateTime("$outactdate $outacttime");
} else {
    $actual_checkout_time = null; 
}
$extended_hours = '';
if ($actual_checkout_time && $checkout_time && gw_rel($actual_checkout_time , '>',  $checkout_time)) {
    $interval = $actual_checkout_time->diff($checkout_time);
    $extended_hours = "Extended Hours: " . $interval->format('%h hours %i minutes');
}
?>

<div class="row " style="justify-content:center; display:flex;">
    <div class="col-lg-12">
        <div style="padding: 10px; margin-top:25px;">
            <div class="top-bx">
                <p>Visitor Code : <span>VS2024/00001</span></p>
                <p>Date of Issue : <span>28th August 2024</span></p>
            </div>
            <div class="row" style="margin-top:15px;">
                <div class="col-lg-6">
                    <div class="top-bx min-height-115">
                        <table>
                            <tr>
                                <td style="width:50%">Check In Date : <span><?php echo $indate; ?></span></td>
                                <td style="width:50%">Check In Time : <span><?php echo $intime; ?></span></td>
                            </tr>
                            <tr>
                                <td>Check Out Date : <span><?php echo $outdate; ?></span></td>
                                <td>Check Out Time : <span><?php echo $outtime; ?></span></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="top-bx min-height-115">
                        <table>
                            <tr>
                                <td style="width:50%;">Actual Check In Date : <span><?php echo $inactdate; ?> <?php echo $actualIntime." ".$inacttime; ?></span></td>
                                <td>Actual Check Out Date : <span><?php echo $outactdate; ?> <?php echo $actualOuttime." ".$outacttime; ?></span></td>
                            </tr>
                            <tr>
                                <td colspan="2">
                                    <?php
                                   
                                    if (!empty($extended_hours)) { ?>
                                        <p><?php echo $extended_hours; ?></p>
                                    <?php } ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body custom-box-body">
            <?php if (isset($_GET['error']) && $_GET['error'] != '') { ?>
              <div class="alert alert-danger"><?php echo gw_htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php } ?>
            
            <div class="row custom-row">
               <div class="col-lg-3" style="display:none">
              <div class="form-group">
                <label for="owner">Owner :</label>
                <select name="owner" id="owner" class="form-control select2-example">
                  <option value="">--Select--</option>
                  <?php 
                  $user_id = $_SESSION['objLogin']['user_id'];
                  $result_Deals = mysql_query("SELECT * FROM tbl_call_checklist WHERE user_id = '$user_id' ORDER BY call_checklist_id DESC", $link);

                  while ($row_Deals = mysql_fetch_array($result_Deals)) { ?>
                    <option value="<?php echo $row_Deals['call_checklist_id'];?>" <?php if (gw_eq($owner_id , $row_Deals['call_checklist_id'])) { echo 'selected'; } ?>><?php echo $row_Deals['checklist_name'];?>_<?php echo $row_Deals['call_checklist_id'];?></option>
                  <?php } ?>
                </select>
              </div>
            </div>
            <div class="col-lg-4">
             <div class="form-group">
                <label for="complex">Complex <span style="color:red;">*</span> :</label>
                <select name="complex" id="complex" class="form-control" required>
    <option value="">--Select--</option>
    <?php 
    if (isset($_SESSION['building_ids']) && !empty($_SESSION['building_ids'])) {

        $building_ids = $_SESSION['building_ids'];
        

        $result_complex = mysql_query("SELECT b.bldid, b.name FROM tbl_add_building_info AS b 
                                       WHERE b.bldid IN (" . gw_implode(',', gw_array_unique($building_ids)) . ") 
                                       ORDER BY b.bldid ASC", $link);
        

        while ($row_complex = mysql_fetch_array($result_complex)) { ?>
            <option <?php if (gw_eq($complex , $row_complex['bldid'])) { echo 'selected'; } ?> value="<?php echo $row_complex['bldid']; ?>">
                <?php echo $row_complex['name']; ?>
            </option>
        <?php }
    }
    ?>
</select>
    </div>
</div>

            <div class="col-lg-4">
              <div class="form-group">
                <label for="ddlFloorNo">Subdivision <span style="color:red;">*</span> :</label>
                <select name="ddlFloorNo" id="ddlFloorNo" class="form-control" required>
                  <option value="">--<?php echo $_data['text_10'];?>--</option>
                  <?php 
                  if ($complexid != '') {
                      $result_floor = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE  tbl_building_floor.building_id = '".$complexid."' order by tbl_building_floor.building_floor_id ASC", $link);
                      while ($row_floor = mysql_fetch_array($result_floor)) { ?>
                        <option value="<?php echo $row_floor['building_floor_id'];?>" <?php if (gw_eq($floor_id , $row_floor['building_floor_id'])) { echo 'selected'; } ?>><?php echo $row_floor['floor_no'];?></option>
                      <?php }
                  } ?>
                </select>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label for="ddlUnitNo">Unit <span style="color:red;">*</span> :</label>
                <select name="ddlUnitNo" id="ddlUnitNo" onchange="getOwnerInfo(this.value);" class="form-control" required>
                  <option value="">--<?php echo $_data['text_12'];?>--</option>
                  <?php 
                  if ($floor_id != '') {
                      $result_unit = mysql_query("SELECT * FROM tbl_add_unit WHERE building_floor_id='$floor_id' order by uid ASC", $link);
                      while ($row_unit = mysql_fetch_array($result_unit)) { ?>
                        <option value="<?php echo $row_unit['uid'];?>" <?php if (gw_eq($unit_id , $row_unit['uid'])) { echo 'selected'; } ?>><?php echo $row_unit['unit_no'];?></option>
                      <?php }
                  } ?>
                </select>
              </div>
            </div>
                <div class="col-lg-4">
                      <div class="form-group">
            <label for="txtFloor">Name of the Visitor <span style="color:red;">*</span> :</label>
            <input type="text" name="txtName" value="<?php echo $name;?>" id="txtFloor" class="form-control" required />
          </div>
                </div>
                    <div class="col-lg-4">
                    <div class="form-group vip">
        <?php $visitor_types = array('foreigner' => 'Foreigner', 'cambodian_citizen' => 'Cambodian Citizen'); ?>
            <label for="visitor_type">Visitor Type <span style="color:red;">*</span> :</label>
            <select name="visitor_type" id="visitor_type" class="form-control" required>
        <?php if(gw_count($visitor_types) > 0): ?>
          <?php foreach($visitor_types as $type => $type_label): ?>
            <option value="<?= $type ?>" <?php if(gw_eq($visitor_type , $type)) echo 'selected'; ?>><?= $type_label ?></option>
          <?php endforeach; ?>
        <?php endif; ?>
      </select>
          </div>
                </div>
                 <div class="col-lg-4">
                    <div class="form-group vip">
            <label for="txtInDate">Check-in Date <span style="color:red;">*</span> :</label>
            <input class="form-control" type="date" name="txtInDate" value="<?php  echo $indate;?>" id="txtInDate" min="<?php echo gw_date('Y-m-d'); ?>" required />
          </div>
                </div>
                         <div class="col-lg-4">
                     <div class="form-group vip">
            <label for="txtOutDate">Check-out Date <span style="color:red;">*</span> :</label>
            <input class="form-control" type="date" name="txtOutDate" value="<?php echo $outdate;?>" id="txtOutDate" min="<?php echo gw_date('Y-m-d'); ?>" required />
          </div>
                </div>
                 
                <div class="col-lg-4">
                        <div class="form-group vip">
            <label for="txtInTime">Check-in Time <span style="color:red;">*</span> :</label>
            <input class="time" type="time" name="txtInTime" value="<?php  echo $intime;?>" id="txtInTime" class="form-control datetime" required />
          </div>
                </div>
              
                <div class="col-lg-4">
                     <div class="form-group vip">
            <label for="txtOutTime">Check-out Time <span style="color:red;">*</span> :</label>
            <input class="time" type="time" name="txtOutTime" value="<?php echo $outtime;?>" id="txtOutTime" class="form-control datetime" required />
          </div>
                </div>
                <div class="col-lg-4">
                     <div class="form-group">
            <label for="txtFloor"><?php echo $_data['text_7'];?> :</label>
            <input type="text" name="txtMobile" value="<?php echo $mobile;?>" id="txtFloor" class="form-control" />
          </div>
                </div>
                  <div class="col-lg-4">
                     <div class="form-group vip">
            <label for="visitor_description"> Description :</label>
            <textarea class="form-control" name="visitor_description"><?php echo $visitor_description;?></textarea>
          </div>
                </div>
         
                
                 <div class="col-lg-4">
                        <div class="form-group">
            <label for="txtFloor"><?php echo $_data['text_8'];?> :</label>
            <textarea name="txtAddress" class="form-control wws" id="txtAddress"><?php echo $address; ?></textarea>
          </div>
                </div>
                <div class="col-lg-4">
                      <div class="form-group vip">
            <label for="visitor_remarks">Visitor Remarks :</label>
            <textarea class="form-control" name="visitor_remarks"><?php echo $visitor_remarks;?></textarea>
          </div>
                </div>

                      <div class="col-lg-4">
    <div class="form-group vip">
        <label for="txtFloor">Actual Check-in Date :</label>
        <input class="form-control" type="date" name="txtActInDate" 
           value="<?php echo !empty($inactdate) ? gw_date('Y-m-d', gw_strtotime($inactdate)) : ''; ?>" 
           id="txtActInDate" />
    </div>
</div>
<div class="col-lg-4">
    <div class="form-group vip">
        <label for="txtFloor">Actual Check-out Date :</label>
        <input class="form-control" type="date" name="txtActOutDate" 
           value="<?php echo !empty($outactdate) ? gw_date('Y-m-d', gw_strtotime($outactdate)) : ''; ?>" 
           id="txtActOutDate" />
    </div>
</div>

                <div class="col-lg-4">
                     <div class="form-group vip">
            <label for="txtFloor">Actual Check-in Time :</label>
            <input class="time" type="time" name="txtActInTime" value="<?php  echo $inacttime;?>" id="txtActInTime" class="form-control datetime" />
          </div>
                </div>
             
                <div class="col-lg-4">
                     <div class="form-group vip">
            <label for="txtFloor">Actual Check-out Time :</label>
            <input class="time" type="time" name="txtActOuttime" value="<?php echo $outacttime;?>" id="txtActOuttime" class="form-control datetime" />
          </div>
                </div>
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                <div class="col-lg-4">
                    <div class="form-group">
            <label for="txtFloor"><?php echo $_data['text_5'];?> :</label>
            <input type="text" name="txtIssueDate" value="<?php echo $issue_date;?>" id="txtIssueDate" class="form-control datepicker" />
          </div>
                </div>
                
                
               
               
               
              
             
               
              
              
            
         
                
                <div class="col-lg-4">
                       <div class="form-group vip">
            <label for="visitor_request">Visitor Request :</label>
            <textarea class="form-control" name="visitor_request"><?php echo $visitor_request;?></textarea>
          </div>
                </div>
                <div class="col-lg-4">
                     <div class="form-group vip">
        <label for="pass_no">Pass No :</label>
        <input type="text" name="pass_no" value="<?php echo $pass_no;?>" id="pass_no" class="form-control" required />
      </div>
                </div>
                <div class="col-lg-4">
                     <div class="form-group vip">
        <?php $closed_array = array('no','yes'); ?>
        <label for="pass_no">Closed :</label>
        <select name="closed" class="form-control">
          <?php if(gw_count($closed_array) > 0): ?>
            <?php foreach($closed_array as $close): ?>
              <option value="<?= $close ?>" <?php if(gw_eq($closed , $close)) echo 'selected'; ?>><?= ucwords($close) ?></option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>
                </div>
                <div class="col-lg-4">
                       <div class="form-group">
        <?php $pass_ret_array = array('1' => 'Yes','2' => 'No'); ?>
        <label for="pass_return">Pass Return :</label>
        <select name="pass_return" id="pass_return" class="form-control">
          <?php if(gw_count($pass_ret_array) > 0): ?>
            <?php foreach($pass_ret_array as $pr => $pass_ret): ?>
              <option value="<?= $pr ?>" <?php if(gw_eq($pass_return , $pr)) echo 'selected'; ?>><?= $pass_ret ?></option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>
                </div>
                <div class="col-lg-4" id="passport-photo-group">
                       <div class="form-group">
        <label for="vis_photo">Passport Photo</label>

       

        <input type="file" name="vis_photo" class="gj_vis_photo">
         <?php 
        $ach_image = WEB_URL . 'img/no_image.jpg';

        if($vis_photo){
          $ach_image = WEB_URL . 'img/upload/' . $vis_photo;
          ?>
          <div class="gj_vis_photo_div">
            <img src="<?php echo $ach_image; ?>" class="prv-img">
          </div>
          <?php
        } ?>
      </div>
                </div>
                <div class="col-lg-4">
                     <div class="form-group">
        <label for="id_photo">ID Photo <span style="color:red !important;">*</span> </label>

        

        <input type="file" name="id_photo" class="gj_id_photo">
        <?php 
        $ach_id_image = WEB_URL . 'img/no_image.jpg';

        if($id_photo){
          $ach_id_image = WEB_URL . 'img/upload/' . $id_photo;
          ?>
          <div class="gj_id_photo_div">
            <img src="<?php echo $ach_id_image; ?>" class="prv-img">
          </div>
          <?php
        } ?>
      </div>
                </div>
                
            </div>

      


   

   

     

      <div class="row" style="margin-top:10px">
        <div class="col-md-12">
          <label for="vis_other_inf">Other Information :</label>
          
          <textarea name="vis_other_inf" class="gj_vis_other_inf"><?php echo $vis_other_inf; ?></textarea>
        </div>
      </div>
      
          <div class="form-group buttonrightclass">
            <input type="submit" name="submit" style="width:200px !important;" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>" onclick="return validateDateTime()"/>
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


<script>
$(document).ready(function(){
    $('#owner').select2();

    function togglePassportPhoto() {
        $('#passport-photo-group').toggle($('#visitor_type').val() === 'foreigner');
    }
    $('#visitor_type').on('change', togglePassportPhoto);
    togglePassportPhoto();

    $('#complex').change(function(){
        var buildid = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
            data: {buildid : buildid},
            success: function(data){
                $('#ddlFloorNo').html(data);
                $('#ddlUnitNo').html('<option value="">--Select Unit--</option>'); 
            },
        });
    });

    $('#ddlFloorNo').change(function(){
        var floorid = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
            data: {floorid : floorid},
            success: function(data){
                $('#ddlUnitNo').html(data);
            },
        });
    });

    $('.gj_vis_other_inf').summernote({
        placeholder: 'Enter Description',
        tabsize: 2,
        height: 200
    });
});

function validateDateTime() {
    var inDate = new Date(document.getElementById("txtInDate").value + "T" + document.getElementById("txtInTime").value);
    var outDate = new Date(document.getElementById("txtOutDate").value + "T" + document.getElementById("txtOutTime").value);

    if (outDate <= inDate) {
        alert("Check-out date and time must be later than check-in date and time.");
        return false; 
    }

    return true; 
}
</script>

<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
       
    $('#owner').select2();

      
      $('.gj_vis_other_inf').summernote({
          placeholder: 'Enter Description',
          tabsize: 2,
          height: 200
        });

        $('.gj_summer').summernote({
          placeholder: '',
          tabsize: 2,
          height: 200
        });
    });
   
</script>
<script>
$(document).ready(function() {
    
});

function validateDateTime() {
    var inDate = new Date(document.getElementById("txtInDate").value + "T" + document.getElementById("txtInTime").value);
    var outDate = new Date(document.getElementById("txtOutDate").value + "T" + document.getElementById("txtOutTime").value);

    if (outDate <= inDate) {
        alert("Check-out date and time must be later than check-in date and time.");
        return false; 
    }

    return true; 
}

</script>
