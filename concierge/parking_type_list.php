<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);
 
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Parking Types'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      redirectTo(WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
      redirectTo(WEB_URL . "dashboard.php?ad=acd");
  }
}

  $pt_code ='';
  $pt_type ='';
  $is_active =1;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "concierge/parking_type_list.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['pt_type'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Parking Types'",$link);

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

      $res_n_code = mysql_query("SELECT * FROM parking_types ORDER BY pt_id DESC LIMIT 1",$link);
      $n_code = mysql_fetch_array($res_n_code);
      
      $year = gw_date('Y');
      $max_id = "000001";
      $m_no = 1;
      $max_st = "PT/";
      $max_st = $max_st.$year.'-';
      if($n_code) {
          $max = $n_code['pt_code'];
          // echo $max;
          // $max_no = substr($max, 9);
          $max_no = gw_explode('-', $max);
          if(isset($max_no[1]) && $max_no[1]) {
            $m_no = $max_no[1];
          } else {
            $m_no = $n_code['pt_id'];
          }

          if(isset($max_no['0']) && $max_no['0']) {
            $max_yr = gw_explode('/', $max_no['0']);

            if(isset($max_yr[1]) && gw_eq($year , $max_yr[1])) {
              $increment = (int)$m_no + 1;
              $pt_code = $max_st.sprintf("%06d", $increment);
            } else {
              $pt_code = $max_st.$max_id;
            }
          } else {
            $pt_code = $max_st.$max_id;
          }

          // $max_y = substr($max, 4);
          // $max_yr = explode('-', $max_y);
      } else {
          $pt_code = $max_st.$max_id;
      }

      $res_ckn_code = mysql_query("SELECT * FROM parking_types WHERE pt_code ='".$pt_code."'",$link);
      $ckn_code = mysql_fetch_array($res_ckn_code);
      
      if($ckn_code) {
          if($n_code) {
              $max_rid = $n_code['pt_id'];
              $max = $n_code['pt_code'];
              // echo $max;
              if(($max_rid) && $max) {
                  $max_no = gw_explode('-', $max);
                  if(isset($max_no[1]) && $max_no[1]) {
                    $m_no = $max_no[1];
                  } else {
                    $m_no = 1;
                  }

                  if(isset($max_no['0']) && $max_no['0']) {
                    $max_yr = gw_explode('/', $max_no['0']);

                    if(isset($max_yr[1]) && gw_eq($year , $max_yr[1])) {
                      $increment = (int)$max_rid + 1;
                      $pt_code = $max_st.sprintf("%06d", $increment);
                    } else {
                      $pt_code = $max_st.$max_id;
                    }
                  } else {
                    $pt_code = $max_st.$max_id;
                  }
              } else {
                  $pt_code = $max_st.$max_id;
              }
          }
      }
      
      $is_allocatable = isset($_POST['is_allocatable']) ? 1 : 0;

      $sql = "INSERT INTO `parking_types`(`user_id`, `pt_type`, `pt_code`, `is_allocatable`) 
        VALUES ('$user_id', '$_POST[pt_type]', '$pt_code', '$is_allocatable')";
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);

        redirectTo( WEB_URL . 'concierge/parking_type_list.php?m=add');
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Parking Types'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['edit']) == 1) {      
          } else {
              redirectTo( WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $is_allocatable = isset($_POST['is_allocatable']) ? 1 : 0;

      $sql_update = "UPDATE `parking_types` 
               SET pt_type = '$_POST[pt_type]', is_allocatable = '$is_allocatable' 
               WHERE pt_id = '" . (int)$_POST['hdnSpid'] . "'";
      mysql_query($sql_update, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'concierge/parking_type_list.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM parking_types where pt_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $pt_code = $row['pt_code'];
      $pt_type = $row['pt_type'];
      $is_active = $row['is_allocatable'];
      $is_active = $row['is_active'];
      $button_text = "Update";
      $form_url = WEB_URL . "concierge/parking_type_list.php?id=".$_GET['spid'];
      $hval = $row['pt_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->
<style>
    .inline-group {
    display: flex;
    align-items: center;
}

.inline-group label {
    margin-right: 10px;
}

</style>
<section class="content-header">
  <h1>Parking Types</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Parking Types</li>
  </ol>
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
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" class="d_flex margin-top-50">
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="width:50%;" >
          <div class="form-group table-form-inp w_100">
            <label for="pt_type">Parking Type :</label>
            <input type="text" name="pt_type" value="<?php echo $pt_type;?>" id="pt_type" class="form-control" />
          </div>
          <div class="form-group inline-group table-form-inp w_100">
    <label for="is_allocatable">Allocatable :</label>
    <input style="margin-top:-5px; width:15px; height:15px;" type="checkbox" name="is_allocatable" id="is_allocatable" value="1" <?php echo gw_num($is_active) == 1 ? 'checked' : ''; ?> />
</div>

          <div class="form-group fars pull-right" style="margin:0;">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo empty($button_text)?'Add':$button_text; ?>"/>
              &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>concierge/parking_type_list.php';" name="btnReset" id="btnReset" value="Reset" class="table-form-reset-btn ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Parking Types'",$link);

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

    $sqlx= "DELETE FROM `parking_types` WHERE pt_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';
  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Successfully";
}
?>      
      <!-- Main content -->
      <section class="content" style="padding:0;">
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
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; ">
              <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                  <tr>
                    <th>Parking Code</th>
                    <th>Parking Type</th>
                    <th>Allocatable</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        if(gw_num($role_qu['role_id']) == 15){           
        $result = mysql_query("SELECT * FROM parking_types where user_id='$user_id' order by pt_id ASC ",$link);
        }else{
         $result = mysql_query("SELECT * FROM parking_types order by pt_id ASC ",$link);   
        }
        while($row = mysql_fetch_array($result)){?>
                  <tr>
                    <td><?php echo $row['pt_code']; ?></td>
                    <td><?php echo $row['pt_type']; ?></td>
                    <td><?php echo gw_num($row['is_allocatable']) == 1 ? 'Yes' : 'No'; ?></td>
                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>concierge/parking_type_list.php?spid=<?php echo $row['pt_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteType(<?php echo $row['pt_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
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
  function deleteType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>concierge/parking_type_list.php?delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>
