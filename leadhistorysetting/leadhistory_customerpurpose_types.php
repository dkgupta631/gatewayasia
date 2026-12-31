<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
$role_qu = mysql_fetch_array($role_query);
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Customer Purpose Types'",$link);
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


  $cods ='';
  $names='';
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "leadhistorysetting/leadhistory_customerpurpose_types.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['submitmainstage'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Customer Purpose Types'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['add']) == 1) {      
          } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo( WEB_URL . "dashboard.php?ad=acd");
        }
      }
  $sql="INSERT INTO `tbl_lowerlevel_lead_category`(`l_cat_name`,`l_cat_code`,`l_cat_type`) VALUES ('$_POST[txtnames]','$_POST[txtcode]','customerpurpose')";  
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo( WEB_URL . 'leadhistorysetting/leadhistory_customerpurpose_types.php?m=add');
    }
else{
    if(gw_num($_SESSION['login_type']) != 5) {
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Customer Purpose Types'",$link);

      if($accs_row = mysql_fetch_array($accs_qry)){
        // print_r($accs_row);die();
        if(gw_num($accs_row['edit']) == 1) {      
        } else {
            redirectTo( WEB_URL . "dashboard.php?ad=acd");
        }
      } else {
          redirectTo( WEB_URL . "dashboard.php?ad=acd");
      }
    }
  $sql_update="UPDATE `tbl_lowerlevel_lead_category` set l_cat_name = '$_POST[txtnames]',l_cat_code = '$_POST[txtcode]' where l_cat_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);

    redirectTo(WEB_URL . 'leadhistorysetting/leadhistory_customerpurpose_types.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM tbl_lowerlevel_lead_category where l_cat_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      
      $cods =$row['l_cat_code'];
      $names=$row['l_cat_name'];
      $button_text = $_data['update_button_text'];
      $form_url = WEB_URL . "leadhistorysetting/leadhistory_customerpurpose_types.php?id=".$_GET['spid'];
      $hval = $row['l_cat_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Customerpurpose Types</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    
    <li class="active">customerpurpose Types</li>
  </ol>
  
  <div  class="topbackplusadd"  align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>leadhistorysetting/leadhistory_customerpurpose_types.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
  
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main  dt-none outercontainercustomise" style="border-radius:10px !important; ">
   
      
          <div class="table-form-inp">
            <label for="txtcode">Code :</label>
            <input type="text" name="txtcode" value="<?php echo $cods;?>" id="txtcode" class="form-control" />
          </div>
          <div class="table-form-inp">
            <label for="txtnames">Name :</label>
            <input type="text" name="txtnames" value="<?php echo $names;?>" id="txtnames" class="form-control" />
          </div>
          <div class="flex-end fars buttonrightclass">
              <?php if(gw_num($role_qu['role_id']) == 15){
              ?>
            <input disabled type="submit" name="submitmainstage" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
            <?php }else{ ?>
             <input type="submit" name="submitmainstage" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
             <?php } ?>
      &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/member_type_setup.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
          </div>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Customer Purpose Types'",$link);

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

    $sqlx= "DELETE FROM `tbl_lowerlevel_lead_category` WHERE l_cat_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';
  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['text_5'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['text_6'];
}
?>      
      <!-- Main content -->
      <section class="">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
            <?php echo $_data['text_7'];?> </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title"><?php echo $_data['text_4'];?></h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; ">
              <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                  <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        $result = mysql_query("SELECT * FROM tbl_lowerlevel_lead_category WHERE l_cat_type='customerpurpose' order by l_cat_id ASC ",$link);
        while($row = mysql_fetch_array($result)){?>
                  <tr>
          <td><?php echo $row['l_cat_code']; ?></td>
          <td><?php echo $row['l_cat_name']; ?></td>
                     <?php if(gw_num($role_qu['role_id']) == 15){
              ?>
                    <td> <a disabled class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>leadhistorysetting/leadhistory_customerpurpose_types.php?spid=<?php echo $row['l_cat_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                    <!--<a disabled class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['l_cat_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>-->
                      </td>
                      <?php }else{ ?>
                      <td> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>leadhistorysetting/leadhistory_customerpurpose_types.php?spid=<?php echo $row['l_cat_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                      <!--<a class="btn btn-danger" data-toggle="tooltip" onclick="deleteMemberType(<?php echo $row['l_cat_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>-->
                      </td>
                      <?php } ?>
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
  function deleteMemberType(Id){
    var iAnswer = confirm("Are you sure you want to delete this Member Type ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>leadhistorysetting/leadhistory_customerpurpose_types.php?delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>
