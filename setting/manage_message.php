<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Messages'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

  $msg_types = array(
    '1' => 'General',
    '2' => 'Information',
    '3' => 'Alert',
    '4' => 'Warning',
  );

  $contract_id ='';
  $contract_ref_no ='';
  $message_type ='';
  $msg_description ='';
  $notification ='';
  $created_user_type =0;
  $created_user =0;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "setting/manage_message.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

  if(isset($_GET['con_id']) && $_GET['con_id'] != ''){
    $contract_id = $_GET['con_id'];
    
    $result_cons = mysql_query("SELECT * FROM tbl_contract where contract_id= '" . (int)$_GET['con_id'] . "'",$link);
    if($row_cons = mysql_fetch_array($result_cons)){
      $contract_ref_no = $row_cons['contreact_ref_no'];
    }
  }

  if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
    $created_user = $_SESSION['objLogin']['user_id'];
  }

  if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
    $created_user_type = $_SESSION['login_type'];
  }

  if($contract_id) {
    $form_url = WEB_URL . "setting/manage_message.php?con_id=".$contract_id;
  }

if(isset($_POST['contract_id'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Messages'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['add']) == 1) {      
          } else {
              redirectTo( WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      }
      
      $sql="INSERT INTO `messages`(`contract_id`, `message_type`, `msg_description`, `notification`, `created_user_type`, `created_user`) VALUES ('$_POST[contract_id]', '$_POST[message_type]', '$_POST[msg_description]', '$_POST[notification]', '$created_user_type', '$created_user')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);

      if(gw_num($_POST['notification']) == 1) {
        $m_contract_ref_no = '';
        $m_result_cons = mysql_query("SELECT * FROM tbl_contract where contract_id= '" . (int)$_POST['contract_id'] . "'",$link);
        if($m_row_cons = mysql_fetch_array($m_result_cons)){
          $m_contract_ref_no = '<p>Contract ID : '.$m_row_cons['contreact_ref_no'].'</p>';
        }

        $resulting_mail = mysql_query("SELECT b.* FROM tbl_checklist_history a left join tbl_contract e on e.contract_booking_id = a.checlist_his_id left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id where e.contract_id='".$_POST['contract_id']."'",$link);
        // echo "SELECT b.* FROM tbl_checklist_history a left join tbl_contract e on e.contract_booking_id = a.checlist_his_id left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id where e.contract_id='".$_POST['contract_id']."'";
        $rowcheck = mysql_fetch_array($resulting_mail);
        if($rowcheck) {
          $subject= $_POST['message_type']." Message";
          $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
          $headers.= "MIME-Version: 1.0\r\n";
          $logo = WEB_URL."img/286-x-98.png";

          $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
              <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
              <div style="padding: 20px;background-color: #000;color: white;">
                  <h2 style="color: white;margin-top: 0px;">'.$subject.'</h2>

                  '.$m_contract_ref_no.'

                  <div>'.$_POST['msg_description'].' </div>
                  <p></p>
                  <p>Thanks & Regards,</p>
                  <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
              </div>
          </div>';

          /*if(mail('teamadsdev5@gmail.com',$subject,$txt,$headers)) { 
            $sr = 1;
            echo $txt;
          }*/

          if(isset($rowcheck['checklist__email']) && $rowcheck['checklist__email']) {
            if(mail($rowcheck['checklist__email'],$subject,$txt,$headers)) { 
              $sr = 1;

              $url = WEB_URL . 'setting/manage_message.php?m=mail&con_id='.$_POST['contract_id'];
              redirectTo($url);
              // echo $txt;
            }
          }
        }
      }

      mysql_close($link);

      // die();

      $url = WEB_URL . 'setting/manage_message.php?m=add&con_id='.$_POST['contract_id'];
      redirectTo( $url);
    } else{
      /*if($_SESSION['login_type'] != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Messages'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if($accs_row['edit'] == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $sql_update="UPDATE `messages` set manage_message_name = '$_POST[manage_message_name]', manage_message_code = '$_POST[manage_message_code]', fo_rem_flow = '$_POST[fo_rem_flow]' where msg_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);
        $url = WEB_URL . 'setting/manage_message.php?m=up';
        header("Location: $url");*/
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM messages where msg_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $contract_id = $row['contract_id'];
      $message_type = $row['message_type'];
      $msg_description = $row['msg_description'];
      $notification = $row['notification'];
      $created_user_type = $row['created_user_type'];
      $created_user = $row['created_user'];
      $button_text = "Update";
      $form_url = WEB_URL . "setting/manage_message.php?id=".$_GET['spid']."&con_id=".$contract_id;
      $hval = $row['msg_id'];

      $result_cons_res = mysql_query("SELECT * FROM tbl_contract where contract_id= '" . (int)$contract_id . "'",$link);
      if($row_cons_res = mysql_fetch_array($result_cons_res)){
        $contract_ref_no = $row_cons_res['contreact_ref_no'];
      }
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Messages</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Messages</li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info input-main dt-none">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="contract_ref_no">Contract ID :</label>
            <input type="text" name="contract_ref_no" value="<?php echo $contract_ref_no;?>" id="contract_ref_no" class="form-control" readonly/>
            <input type="hidden" name="contract_id" value="<?php echo $contract_id;?>" id="contract_id" class="form-control" readonly/>
          </div>

          <div class="form-group">
            <label for="message_type">Message Type :</label>

            <select class="form-control" name="message_type" id="message_type">
              <option value="">Select Type</option>

              <?php 
                if(isset($msg_types) && gw_count($msg_types) != 0) {
                  foreach ($msg_types as $mtkey => $mtvalue) {
                    if(gw_eq($mtvalue , $message_type)) {
                      echo '<option selected value="'.$mtvalue.'">'.$mtvalue.'</option>';
                    } else {
                      echo '<option value="'.$mtvalue.'">'.$mtvalue.'</option>';
                    }
                  }
                }
              ?>
            </select>
          </div>

          <div class="form-group">
            <label for="notification">Notification :</label>

            <select class="form-control" name="notification" id="notification">
              <option value="0">Select </option>

              <option <?php if(gw_num($notification) == 1) { echo "selected"; } ?> value="1">Yes </option>
              <option <?php if(gw_num($notification) == 2) { echo "selected"; } ?> value="2">No </option>
            </select>
          </div>

          <div class="form-group col-xs-12 gj_full_width">
            <label for="msg_description">Message Description :</label>
            <textarea class="gj_msg_desc" name="msg_description" id="msg_description"><?php echo $msg_description; ?></textarea>
          </div>
          
          <?php if(gw_num($hval) == 0) {?> 
            <div class="form-group fars pull-right">
              <input type="submit" name="submit" class=" btn-primary ouis ppp" value="<?php echo $button_text; ?>"/> &nbsp;
              <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/manage_message.php?con_id=<?php echo $contract_id; ?>';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class=" btn-primary ouis ppp ggis" style="height:38px;"/>
            </div>
          <?php } else { ?>
            <div class="form-group fars pull-right">
              <a href="<?php echo WEB_URL; ?>setting/manage_message.php?con_id=<?php echo $contract_id; ?>" class="btn btn-primary ouis ppp">Add</a>
            </div>
          <?php } ?>
        </div>
        <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
      </form>
       
      <!-- /.box-body -->
<?php
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
 if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Messages'",$link);

      if($accs_row = mysql_fetch_array($accs_qry)){
        // print_r($accs_row);die();
        if(gw_num($accs_row['delete']) == 1) {      
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    }

    $sqlx= "DELETE FROM `messages` WHERE msg_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';
  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Successfully";
}

if(isset($_GET['m']) && $_GET['m'] == 'mail'){
  $addinfo = 'block';
  $msg = "Added and Mail Send Successfully";
}

if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Successfully";
}
?>      
      <!-- Main content -->
      <section class="content">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted Sucessfully !</h4>
            <?php echo "Deleted information Sucessfully"?> </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                    <th>Contract ID</th>
                    <th>Message Type</th>
                    <th>Staff Role</th>
                    <th>Staff ID</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $result = mysql_query("SELECT * FROM messages WHERE contract_id=".$contract_id,$link);
                    while($row = mysql_fetch_array($result)){
                      $contract_refno = '';
                      $result_cons_rs = mysql_query("SELECT * FROM tbl_contract where contract_id= '" . (int)$row['contract_id'] . "'",$link);
                      if($row_cons_rs = mysql_fetch_array($result_cons_rs)){
                        $contract_refno = $row_cons_rs['contreact_ref_no'];
                      }

                      $role_id=$row['created_user_type'];
                      $role_user=$row['created_user'];

                      $role_user_name='-----';
                      $role_user_type='-----';

                      if(gw_num($role_id) == 1) {
                        $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$role_user,$link);
                        $role_user_type = 'Developer';
                      } else if(gw_num($role_id) == 2) {
                        $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$role_user,$link);
                        $role_user_type = 'Owner';
                      } else if(gw_num($role_id) == 3) {
                        $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$role_user,$link);
                        $role_user_type = 'Employee';
                      } else if(gw_num($role_id) == 4) {
                        $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$role_user,$link);
                        $role_user_type = 'Renter';
                      } else if(gw_num($role_id) == 5) {
                        $qry = mysql_query("SELECT *,tblsuper_admin.user_id as u_id,tblsuper_admin.name as u_name,tblsuper_admin.email as u_email FROM tblsuper_admin WHERE user_id=".$role_user,$link);
                        $role_user_type = 'Super Admin';
                      } else {
                        $qry = mysql_query("SELECT *,staff.staff_id as u_id,staff.s_name as u_name,staff.s_email as u_email FROM staff WHERE staff_id=".$role_user,$link);
                        $role_user_type = 'Staff';

                        $rol_result = mysql_query("SELECT * FROM roles WHERE role_id=".$role_id,$link);
                        if($rol_row = mysql_fetch_array($rol_result)){ 
                          $role_user_type = $rol_row['role_name'];
                        }
                      }

                      if($role_res = mysql_fetch_array($qry)) {
                        $role_user_name = $role_res['u_name'];
                      }
                  ?>  
                  <tr>
                    <td><?php echo $contract_refno; ?></td>
                    <td><?php echo $row['message_type']; ?></td>
                    <td><?php echo $role_user_type; ?></td>
                    <td><?php echo $role_user_name; ?></td>
                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>setting/manage_message.php?spid=<?php echo $row['msg_id']; ?>&con_id=<?php echo $contract_id; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-eye"></i></a> 
                      <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="deletestatusType(<?php echo $row['msg_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>                       -->
                    </td>
                  </tr>
                  <?php } mysql_close($link); ?>
                </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->
<script type="text/javascript">
  function deletestatusType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>setting/manage_message.php?delid=' + Id + '&con_id=<?php echo $contract_id; ?>';
  }
  }
  </script>

<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_msg_desc').summernote({
          placeholder: 'Enter Description',
          tabsize: 2,
          height: 200
        });
    });
</script>

<style>
  .gj_full_width{
    width: 100% !important;
    margin: 5px auto 10px !important;
  }
</style>