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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Project Task'",$link);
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

  $pro_task_id ='';
  $pro_task_code ='';
  $pro_task_title ='';
  $pro_stg_id =0;
  $pro_task_status =1;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "construction/project_task_list.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

  $last_pstg_id ='';

  $res_n_code = mysql_query("SELECT * FROM project_task_table ORDER BY pro_task_id DESC LIMIT 1",$link);
  $n_code = mysql_fetch_array($res_n_code);
  
  $year = gw_date('Y');
  $max_id = "001";
  $max_st = "PRTK/";
  $max_st = $max_st.$year.'-';
  if($n_code) {
      $max = $n_code['pro_task_code'];
      // echo $max;
      if(($max)) {
          $max_no = gw_substr($max, 10);
          $max_y = gw_substr($max, 5);
          $max_yr = gw_explode('-', $max_y);

          if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
            $increment = (int)$max_no + 1;
            $pro_task_code = $max_st.sprintf("%03d", $increment);
          } else {
              $pro_task_code = $max_st.$max_id;
          }
      } else {
          $pro_task_code = $max_st.$max_id;
      }
  } else {
      $pro_task_code = $max_st.$max_id;
  }

  $chk_con_id_res = mysql_query("SELECT * FROM project_task_table WHERE pro_task_code='$pro_task_code'",$link);
  if($chk_con_id_row = mysql_fetch_array($chk_con_id_res)) {
    if($n_code) {
      $clast_pstg_id = $n_code['pro_task_id'];

      $max = $n_code['pro_task_code'];
      // echo $max;
      if(($max)) {
          $max_no = gw_substr($max, 10);
          $max_y = gw_substr($max, 5);
          $max_yr = gw_explode('-', $max_y);

          if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
            $increment = (int)$clast_pstg_id + 1;
            $pro_task_code = $max_st.sprintf("%03d", $increment);
          } else {
            $pro_task_code = $max_st.$max_id;
          }
      } else {
          $pro_task_code = $max_st.$max_id;
      }
    }
  }

if(isset($_POST['pro_task_title'])){
    if(isset($_POST['pro_task_status']) && $_POST['pro_task_status']) {} else {
      $_POST['pro_task_status'] = 1;
    }

    if(isset($_POST['pro_stg_id']) && $_POST['pro_stg_id']) {} else {
      $_POST['pro_stg_id'] = 0;
    }

    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Project Task'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['add']) == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      }
      
      $sql="INSERT INTO `project_task_table`(`user_id`,`pro_task_title`, `pro_task_code`, `pro_task_status`, `pro_stg_id`) VALUES ('$user_id','$_POST[pro_task_title]', '$pro_task_code', '$_POST[pro_task_status]', '$_POST[pro_stg_id]')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
      $url = WEB_URL . 'construction/project_task_list.php?m=add';
      header("Location: $url");
      echo "<script>window.location.href='".$url."';</script>";
      exit;
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Project Task'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['edit']) == 1) {      
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
          header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $sql_update="UPDATE `project_task_table` set pro_task_title = '$_POST[pro_task_title]', pro_task_status = '$_POST[pro_task_status]', pro_stg_id = '$_POST[pro_stg_id]' where pro_task_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);
      $url = WEB_URL . 'construction/project_task_list.php?m=up';
      header("Location: $url");
      /*echo "<script>alert('Update Successfully');</script>";*/
      echo "<script>window.location.href='".$url."';</script>";
      exit;
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM project_task_table where pro_task_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $pro_task_title = $row['pro_task_title'];
      $pro_task_code = $row['pro_task_code'];
      $pro_task_status = $row['pro_task_status'];
      $pro_stg_id = $row['pro_stg_id'];
      $button_text = "Update";
      $form_url = WEB_URL . "construction/project_task_list.php?id=".$_GET['spid'];
      $hval = $row['pro_task_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Project Task List</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Project Task</li>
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
      <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50" >
          <div class="form-group table-form-inp">
            <label for="pro_task_title">Title :</label>
            <input type="text" name="pro_task_title" value="<?php echo $pro_task_title;?>" id="pro_task_title" class="form-control" required/>
          </div>

          <div class="form-group table-form-inp">
            <label for="pro_stg_id">Project Stage :</label>
            <select class="form-control"name="pro_stg_id" id="pro_stg_id">
              <option value="0">Select Project Stage</option>

              <?php $prst_rsl = mysql_query("SELECT * FROM project_stage_table Where pro_stg_status=1 order by pro_stg_id ASC ",$link);
              while($prst_row = mysql_fetch_array($prst_rsl)){
                if(gw_eq($prst_row['pro_stg_id'] , $pro_stg_id)) {
                  echo '<option selected value="'.$prst_row['pro_stg_id'].'">'.$prst_row['pro_stg_code'].'</option>';
                } else {
                  echo '<option value="'.$prst_row['pro_stg_id'].'">'.$prst_row['pro_stg_code'].'</option>';
                }
              } ?>             
            </select>          
          </div>

          <div class="form-group table-form-inp">
            <label for="pro_task_status">Status :</label>
            <select class="form-control"name="pro_task_status" id="pro_task_status">
              <option <?php if(gw_num($pro_task_status) == 1) { echo "selected"; } ?> value='1'>Active</option>
              <option <?php if(gw_num($pro_task_status) == 2) { echo "selected"; } ?> value='2'>Deactive</option>              
            </select>          
          </div>

          <div class="form-group fars pull-right">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/> &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>construction/project_task_list.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Project Task'",$link);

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

    $sqlx= "DELETE FROM `project_task_table` WHERE pro_task_id = ".$_GET['delid'];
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
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
              <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                  <tr>
                    <th>Task Title</th>
                    <th>Task Code</th>
                    <th>Project Stage</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    if(gw_num($role_qu['role_id']) == 15){  
                    $result = mysql_query("SELECT project_task_table.*,project_stage_table.pro_stg_code FROM project_task_table LEFT JOIN project_stage_table ON project_task_table.pro_stg_id=project_stage_table.pro_stg_id where project_task_table.user_id='$user_id' order by project_task_table.pro_task_id ASC ",$link);
                    }else{
                  $result = mysql_query("SELECT project_task_table.*,project_stage_table.pro_stg_code FROM project_task_table LEFT JOIN project_stage_table ON project_task_table.pro_stg_id=project_stage_table.pro_stg_id  order by project_task_table.pro_task_id ASC ",$link);
                    }
                    while($row = mysql_fetch_array($result)){?>
                  <tr>
                    <td><?php echo $row['pro_task_title']; ?></td>
                    <td><?php echo $row['pro_task_code']; ?></td>
                    <td><?php echo $row['pro_stg_code']; ?></td>
                    <td>
                      <?php  
                      if(gw_num($row['pro_task_status']) == 1) {
                        echo "Active";
                      } else {
                        echo "Deactive";
                      }
                      ?>
                    </td>

                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>construction/project_task_list.php?spid=<?php echo $row['pro_task_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteModule(<?php echo $row['pro_task_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>                      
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
  function deleteModule(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>construction/project_task_list.php?delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>
