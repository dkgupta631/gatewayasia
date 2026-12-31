<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$p_com_per = array('1' => 'To Start', '2' => 'On Hold', '3' => 'Ongoing', '4' => 'Finished');

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Work Flow'",$link);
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

  $wrk_fw_id ='';
  $wrk_fw_code ='';
  $project_id ='';

  if(isset($_GET['proj_id']) && $_GET['proj_id']) {
    $project_id = $_GET['proj_id'];
  }

  $pro_task_id ='';
  $wrk_fw_assign_staff ='';
  $wrk_fw_managed_staff ='';
  $wrk_fw_complete_percentage =1;
  $wrk_fw_checked =2;
  $wrk_fw_start_date =gw_date('Y-m-d');
  $wrk_fw_end_date ='';
  $wrk_fw_date_complete ='';
  $wrk_fw_remarks ='';
  $wrk_fw_doc_1 ='';
  $wrk_fw_doc_2 ='';
  $wrk_fw_doc_3 ='';
  $wrk_fw_status =1;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "construction/work_flow_list.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $wrk_fw_doc_1_emp = WEB_URL . 'img/no_image.jpg';
  $wrk_fw_doc_2_emp = WEB_URL . 'img/no_image.jpg';
  $wrk_fw_doc_3_emp = WEB_URL . 'img/no_image.jpg';
  $img_track = '';
  $wrk_fw_doc_1_track = '';
  $wrk_fw_doc_2_track = '';
  $wrk_fw_doc_3_track = '';

  $last_pstg_id ='';

  $res_n_code = mysql_query("SELECT * FROM work_flow_table ORDER BY wrk_fw_id DESC LIMIT 1",$link);
  $n_code = mysql_fetch_array($res_n_code);
  
  $year = gw_date('Y');
  $max_id = "001";
  $max_st = "WKFW/";
  $max_st = $max_st.$year.'-';
  if($n_code) {
      $max = $n_code['wrk_fw_code'];
      // echo $max;
      if(($max)) {
          $max_no = gw_substr($max, 10);
          $max_y = gw_substr($max, 5);
          $max_yr = gw_explode('-', $max_y);

          if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
            $increment = (int)$max_no + 1;
            $wrk_fw_code = $max_st.sprintf("%03d", $increment);
          } else {
              $wrk_fw_code = $max_st.$max_id;
          }
      } else {
          $wrk_fw_code = $max_st.$max_id;
      }
  } else {
      $wrk_fw_code = $max_st.$max_id;
  }

  $chk_con_id_res = mysql_query("SELECT * FROM work_flow_table WHERE wrk_fw_code='$wrk_fw_code'",$link);
  if($chk_con_id_row = mysql_fetch_array($chk_con_id_res)) {
    if($n_code) {
      $clast_pstg_id = $n_code['wrk_fw_id'];

      $max = $n_code['wrk_fw_code'];
      // echo $max;
      if(($max)) {
          $max_no = gw_substr($max, 10);
          $max_y = gw_substr($max, 5);
          $max_yr = gw_explode('-', $max_y);

          if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
            $increment = (int)$clast_pstg_id + 1;
            $wrk_fw_code = $max_st.sprintf("%03d", $increment);
          } else {
            $wrk_fw_code = $max_st.$max_id;
          }
      } else {
          $wrk_fw_code = $max_st.$max_id;
      }
    }
  }

if(isset($_POST['project_id'])){
    if(isset($_POST['pro_task_id']) && $_POST['pro_task_id']) {} else {
      $_POST['pro_task_id'] = 0;
    }

    if(isset($_POST['wrk_fw_assign_staff']) && $_POST['wrk_fw_assign_staff']) {} else {
      $_POST['wrk_fw_assign_staff'] = 0;
    }

    if(isset($_POST['wrk_fw_managed_staff']) && $_POST['wrk_fw_managed_staff']) {} else {
      $_POST['wrk_fw_managed_staff'] = 0;
    }

    if(isset($_POST['wrk_fw_complete_percentage']) && $_POST['wrk_fw_complete_percentage']) {} else {
      $_POST['wrk_fw_complete_percentage'] = 1;
    }

    if(isset($_POST['wrk_fw_checked']) && $_POST['wrk_fw_checked']) {} else {
      $_POST['wrk_fw_checked'] = 2;
    }

    if(isset($_POST['wrk_fw_start_date']) && $_POST['wrk_fw_start_date']) {
      $_POST['wrk_fw_start_date'] = gw_date('Y-m-d', gw_strtotime($_POST['wrk_fw_start_date']));
    } else {
      $_POST['wrk_fw_start_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['wrk_fw_end_date']) && $_POST['wrk_fw_end_date']) {
      $_POST['wrk_fw_end_date'] = gw_date('Y-m-d', gw_strtotime($_POST['wrk_fw_end_date']));
    } else {
      $_POST['wrk_fw_end_date'] = NULL;
    }

    if(isset($_POST['wrk_fw_date_complete']) && $_POST['wrk_fw_date_complete']) {
      $_POST['wrk_fw_date_complete'] = gw_date('Y-m-d', gw_strtotime($_POST['wrk_fw_date_complete']));
    } else {
      $_POST['wrk_fw_date_complete'] = NULL;
    }

    if(isset($_POST['wrk_fw_status']) && $_POST['wrk_fw_status']) {} else {
      $_POST['wrk_fw_status'] = 1;
    }

    if((!empty($_FILES["wrk_fw_doc_1"])) && (gw_num($_FILES['wrk_fw_doc_1']['error']) == 0)) {
      $filename = basename($_FILES['wrk_fw_doc_1']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["wrk_fw_doc_1"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["wrk_fw_doc_1"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $wrk_fw_doc_1 = $newfilename;
      /*if(($ext == "jpg" && $_FILES["wrk_fw_doc_1"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["wrk_fw_doc_1"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["wrk_fw_doc_1"]["type"] == 'image/gif')){   
      }*/
    }

    if((!empty($_FILES["wrk_fw_doc_2"])) && (gw_num($_FILES['wrk_fw_doc_2']['error']) == 0)) {
      $filename = basename($_FILES['wrk_fw_doc_2']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["wrk_fw_doc_2"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["wrk_fw_doc_2"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $wrk_fw_doc_2 = $newfilename;
    }

    if((!empty($_FILES["wrk_fw_doc_3"])) && (gw_num($_FILES['wrk_fw_doc_3']['error']) == 0)) {
      $filename = basename($_FILES['wrk_fw_doc_3']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["wrk_fw_doc_3"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["wrk_fw_doc_3"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $wrk_fw_doc_3 = $newfilename;
    }

    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Work Flow'",$link);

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
      
      $sql="INSERT INTO `work_flow_table`(`wrk_fw_code`, `project_id`, `pro_task_id`, `wrk_fw_assign_staff`, `wrk_fw_managed_staff`, `wrk_fw_complete_percentage`, `wrk_fw_checked`, `wrk_fw_start_date`, `wrk_fw_end_date`, `wrk_fw_date_complete`, `wrk_fw_remarks`, `wrk_fw_doc_1`, `wrk_fw_doc_2`, `wrk_fw_doc_3`, `wrk_fw_status`) VALUES ('$wrk_fw_code', '$_POST[project_id]', '$_POST[pro_task_id]', '$_POST[wrk_fw_assign_staff]', '$_POST[wrk_fw_managed_staff]', '$_POST[wrk_fw_complete_percentage]', '$_POST[wrk_fw_checked]', '$_POST[wrk_fw_start_date]', '$_POST[wrk_fw_end_date]', '$_POST[wrk_fw_date_complete]', '$_POST[wrk_fw_remarks]', '$wrk_fw_doc_1', '$wrk_fw_doc_2', '$wrk_fw_doc_3', '$_POST[wrk_fw_status]')"; 
      //echo $sql;
      //die();
      if(mysql_query($sql, $link)) {
        $last_id = mysql_insert_id();  

        $cwd_ok = 0;
        $cwd_nok = 0;
        $chk_wk_done = mysql_query("SELECT * FROM work_flow_table WHERE project_id=".$_POST['project_id']);
        while($chked_wk_done = mysql_fetch_array($chk_wk_done)){
          if(gw_num($chked_wk_done['wrk_fw_complete_percentage']) == 4) {
            $cwd_ok = 1;
          } else {
            $cwd_nok = 1;
          }
        }

        if(gw_num($cwd_ok) == 1 && gw_num($cwd_nok) == 0) {
          $sql_update_p1="UPDATE `projects_table` set project_complete_percentage = 4, project_date_complete = '".gw_date('Y-m-d')."' where project_id= '" . (int)$_POST['project_id'] . "'";  
          mysql_query($sql_update_p1, $link);
        }

        $url = WEB_URL . 'construction/work_flow_list.php?proj_id='.$_POST['project_id'].'&m=add';
        header("Location: $url");
        echo "<script>window.location.href='".$url."';</script>";
        exit;        
      } else {
        $msg = "Error in Add";
      }

      mysql_close($link);
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Work Flow'",$link);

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

      $sql_update="UPDATE `work_flow_table` set project_id = '$_POST[project_id]', pro_task_id = '$_POST[pro_task_id]', wrk_fw_assign_staff = '$_POST[wrk_fw_assign_staff]', wrk_fw_managed_staff = '$_POST[wrk_fw_managed_staff]', wrk_fw_complete_percentage = '$_POST[wrk_fw_complete_percentage]', wrk_fw_checked = '$_POST[wrk_fw_checked]', wrk_fw_start_date = '$_POST[wrk_fw_start_date]', wrk_fw_end_date = '$_POST[wrk_fw_end_date]', wrk_fw_date_complete = '$_POST[wrk_fw_date_complete]', wrk_fw_remarks = '$_POST[wrk_fw_remarks]', wrk_fw_status = '$_POST[wrk_fw_status]' where wrk_fw_id= '" . (int)$_POST['hdnSpid'] . "'";  
      if(mysql_query($sql_update, $link)) {
        if($wrk_fw_doc_1) {
          $sql_update_d1="UPDATE `work_flow_table` set wrk_fw_doc_1 = '$wrk_fw_doc_1' where wrk_fw_id= '" . (int)$_POST['hdnSpid'] . "'";  
          mysql_query($sql_update_d1, $link);
        }

        if($wrk_fw_doc_2) {
          $sql_update_d2="UPDATE `work_flow_table` set wrk_fw_doc_2 = '$wrk_fw_doc_2' where wrk_fw_id= '" . (int)$_POST['hdnSpid'] . "'";  
          mysql_query($sql_update_d2, $link);
        }

        if($wrk_fw_doc_3) {
          $sql_update_d3="UPDATE `work_flow_table` set wrk_fw_doc_3 = '$wrk_fw_doc_3' where wrk_fw_id= '" . (int)$_POST['hdnSpid'] . "'";  
          mysql_query($sql_update_d3, $link);
        }

        $cwd_ok = 0;
        $cwd_nok = 0;
        $chk_wk_done = mysql_query("SELECT * FROM work_flow_table WHERE project_id=".$_POST['project_id']);
        while($chked_wk_done = mysql_fetch_array($chk_wk_done)){
          if(gw_num($chked_wk_done['wrk_fw_complete_percentage']) == 4) {
            $cwd_ok = 1;
          } else {
            $cwd_nok = 1;
          }
        }

        if(gw_num($cwd_ok) == 1 && gw_num($cwd_nok) == 0) {
          $sql_update_p1="UPDATE `projects_table` set project_complete_percentage = 4, project_date_complete = '".gw_date('Y-m-d')."' where project_id= '" . (int)$_POST['project_id'] . "'";  
          mysql_query($sql_update_p1, $link);
        }

        mysql_close($link);
        $url = WEB_URL . 'construction/work_flow_list.php?proj_id='.$_POST['project_id'].'&m=up';
        header("Location: $url");
        /*echo "<script>alert('Update Successfully');</script>";*/
        echo "<script>window.location.href='".$url."';</script>";
        exit;        
      } else {
        $msg = "Error in update";
      }
    }

$success = "block";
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

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM work_flow_table where wrk_fw_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $wrk_fw_code = $row['wrk_fw_code'];
      $project_id = $row['project_id'];
      $pro_task_id = $row['pro_task_id'];
      $wrk_fw_assign_staff = $row['wrk_fw_assign_staff'];
      $wrk_fw_managed_staff = $row['wrk_fw_managed_staff'];
      $wrk_fw_complete_percentage = $row['wrk_fw_complete_percentage'];
      $wrk_fw_checked = $row['wrk_fw_checked'];
      $wrk_fw_start_date = $row['wrk_fw_start_date'];
      $wrk_fw_end_date = $row['wrk_fw_end_date'];
      $wrk_fw_date_complete = $row['wrk_fw_date_complete'];
      $wrk_fw_remarks = $row['wrk_fw_remarks'];
      $wrk_fw_doc_1 = $row['wrk_fw_doc_1'];
      $wrk_fw_doc_2 = $row['wrk_fw_doc_2'];
      $wrk_fw_doc_3 = $row['wrk_fw_doc_3'];
      $wrk_fw_status = $row['wrk_fw_status'];
      $button_text = "Update";
      $form_url = WEB_URL . "construction/work_flow_list.php?id=".$_GET['spid']."&proj_id=".$project_id;
      $hval = $row['wrk_fw_id'];

      if($row['wrk_fw_doc_1'] != ''){
        $wrk_fw_doc_1_emp = WEB_URL . 'img/upload/' . $row['wrk_fw_doc_1'];
        $wrk_fw_doc_1_track = $row['wrk_fw_doc_1'];
      }

      if($row['wrk_fw_doc_2'] != ''){
        $wrk_fw_doc_2_emp = WEB_URL . 'img/upload/' . $row['wrk_fw_doc_2'];
        $wrk_fw_doc_2_track = $row['wrk_fw_doc_2'];
      }

      if($row['wrk_fw_doc_3'] != ''){
        $wrk_fw_doc_3_emp = WEB_URL . 'img/upload/' . $row['wrk_fw_doc_3'];
        $wrk_fw_doc_3_track = $row['wrk_fw_doc_3'];
      }
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Work Flow List</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Work Flow</li>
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
        <h3 class="box-title">Work Flow</h3>
      </div>
      <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <input type="hidden" name="project_id" value="<?php echo $project_id;?>" id="project_id" class="form-control" />

          <div class="form-group">
            <label for="pro_task_id">Task :</label>
            <select name="pro_task_id" id="pro_task_id" required class="form-control">
                <option value="0"> Select Task</option>
                <?php $res_stype = mysql_query("SELECT * FROM project_task_table Where pro_task_status=1 ORDER BY pro_task_id DESC",$link);
                while($stype = mysql_fetch_array($res_stype)) { ?>
                    <option value="<?php echo $stype['pro_task_id'] ?>" <?php if(gw_eq($pro_task_id , $stype['pro_task_id'])){echo 'selected';}?> > <?php echo $stype['pro_task_code']; ?> </option>
                <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label for="wrk_fw_assign_staff">Assigned By :</label>

            <select name="wrk_fw_assign_staff" id="wrk_fw_assign_staff" required="" class="form-control">
                <option value="0"> Select Staff</option>
                <?php $res_stype_sf = mysql_query("SELECT * FROM project_staff_table ORDER BY pro_stf_id DESC",$link);
                while($stype_stf = mysql_fetch_array($res_stype_sf)) { ?>
                    <option value="<?php echo $stype_stf['pro_stf_id'] ?>" <?php if(gw_eq($wrk_fw_assign_staff , $stype_stf['pro_stf_id'])){echo 'selected';}?> > <?php echo $stype_stf['pro_stf_name']; ?> </option>
                <?php } ?>
            </select>                  
          </div>

          <div class="form-group">
            <label for="wrk_fw_managed_staff">Managed By :</label>

            <select name="wrk_fw_managed_staff" id="wrk_fw_managed_staff" required="" class="form-control">
                <option value="0"> Select Staff</option>
                <?php $res_stype = mysql_query("SELECT * FROM project_staff_table ORDER BY pro_stf_id DESC",$link);
                while($stype = mysql_fetch_array($res_stype)) { ?>
                    <option value="<?php echo $stype['pro_stf_id'] ?>" <?php if(gw_eq($wrk_fw_managed_staff , $stype['pro_stf_id'])){echo 'selected';}?> > <?php echo $stype['pro_stf_name']; ?> </option>
                <?php } ?>
            </select>                  
          </div>

          <div class="form-group">
            <label for="wrk_fw_complete_percentage">Complete % :</label>
            <select class="form-control" name="wrk_fw_complete_percentage" id="wrk_fw_complete_percentage" required="">
              <option value="0">Select Complete %</option>

              <?php if(isset($p_com_per) && gw_count($p_com_per) != 0) {
                foreach ($p_com_per as $cpkey => $cpvalue) {
                  if(gw_eq($cpkey , $wrk_fw_complete_percentage)) {
                    echo '<option selected value="'.$cpkey.'">'.$cpvalue.'</option>';
                  } else {
                    echo '<option value="'.$cpkey.'">'.$cpvalue.'</option>';
                  }
                }
              } ?>
            </select>          
          </div>

          <div class="form-group">
            <label for="wrk_fw_checked">Checked :</label>
            <select class="form-control"name="wrk_fw_checked" id="wrk_fw_checked">
              <option <?php if(gw_num($wrk_fw_checked) == 1) { echo "selected"; } ?> value='1'>Yes</option>
              <option <?php if(gw_num($wrk_fw_checked) == 2) { echo "selected"; } ?> value='2'>No</option>              
            </select>          
          </div>

          <div class="form-group">
            <label for="wrk_fw_start_date">Start Date :</label>
            <input type="date" name="wrk_fw_start_date" value="<?php echo $wrk_fw_start_date;?>" id="wrk_fw_start_date" class="form-control" required/>
          </div>

          <div class="form-group">
            <label for="wrk_fw_end_date">End Date</label>
            <input type="date" class="form-control" name="wrk_fw_end_date" value="<?php echo $wrk_fw_end_date; ?>" id="wrk_fw_end_date" required/>
          </div>

          <div class="form-group">
            <label for="wrk_fw_date_complete">Complete Date</label>
            <input type="date" class="form-control" name="wrk_fw_date_complete" value="<?php echo $wrk_fw_date_complete; ?>" id="wrk_fw_date_complete"/>
          </div>

          <!-- <div class="form-group">
            <label for="wrk_fw_status">Status :</label>
            <select class="form-control"name="wrk_fw_status" id="wrk_fw_status">
              <option <?php if(gw_num($wrk_fw_status) == 1) { echo "selected"; } ?> value='1'>Active</option>
              <option <?php if(gw_num($wrk_fw_status) == 2) { echo "selected"; } ?> value='2'>Deactive</option>              
            </select>          
          </div> -->

          <input type="hidden" name="wrk_fw_status" value="1">

          <div class="col-xs-12 gj_rem_full_div">
            <div class="form-group">
              <label for="wrk_fw_doc_1">Attach Document 1 :</label>
              <img class="form-control" src="<?php echo $wrk_fw_doc_1_emp; ?>" style="height:100px;width:100px;" id="wrk_fw_doc_1"/>
              <input type="hidden" name="wrk_fw_doc_1_exist" value="<?php echo $wrk_fw_doc_1_track; ?>" />
              <span class="btn btn-file btn btn-primary">Upload Document
              <input type="file" name="wrk_fw_doc_1" onchange="loadFile_doc(event, 'wrk_fw_doc_1')" />
              </span> 
            </div>

            <div class="form-group">
              <label for="wrk_fw_doc_2">Attach Document 2 :</label>
              <img class="form-control" src="<?php echo $wrk_fw_doc_2_emp; ?>" style="height:100px;width:100px;" id="wrk_fw_doc_2"/>
              <input type="hidden" name="wrk_fw_doc_2_exist" value="<?php echo $wrk_fw_doc_2_track; ?>" />

              <span class="btn btn-file btn btn-primary">Upload Document
              <input type="file" name="wrk_fw_doc_2" onchange="loadFile_doc(event, 'wrk_fw_doc_2')" />
              </span> 
            </div>

            <div class="form-group">
              <label for="wrk_fw_doc_3">Attach Document 3 :</label>
              <img class="form-control" src="<?php echo $wrk_fw_doc_3_emp; ?>" style="height:100px;width:100px;" id="wrk_fw_doc_3"/>
              <input type="hidden" name="wrk_fw_doc_3_exist" value="<?php echo $wrk_fw_doc_3_track; ?>" />

              <span class="btn btn-file btn btn-primary">Upload Document
              <input type="file" name="wrk_fw_doc_3" onchange="loadFile_doc(event, 'wrk_fw_doc_3')" />
              </span> 
            </div>
          </div>

          <div class="col-xs-12 gj_rem_full_div">
            <div class="gj_frm_grp">
              <label for="wrk_fw_remarks">Remarks :</label>
              <textarea id="wrk_fw_remarks" name="wrk_fw_remarks" class="form-control"><?php echo $wrk_fw_remarks; ?></textarea>
            </div>
          </div>

          <div class="form-group fars pull-right">
            <input type="submit" name="submit" class=" btn-primary ouis ppp" value="<?php echo $button_text; ?>"/> &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>construction/work_flow_list.php?proj_id=<?php echo $project_id; ?>';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class=" btn-primary ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Work Flow'",$link);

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

    $sqlx= "DELETE FROM `work_flow_table` WHERE wrk_fw_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 

    $sqlxxx= "DELETE FROM `job_card_table` WHERE wrk_fw_id = ".$_GET['delid'];
    mysql_query($sqlxxx,$link); 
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
                    <th>Project</th>
                    <th>Work Flow No</th>
                    <th>Task</th>
                    <th>Start Date </th>
                    <th>End Date</th>
                    <th>Complete %</th>
                    <th>Complete Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $result = mysql_query("SELECT work_flow_table.*,projects_table.project_name,project_task_table.pro_task_code FROM work_flow_table LEFT JOIN project_task_table ON work_flow_table.pro_task_id=project_task_table.pro_task_id LEFT JOIN projects_table ON work_flow_table.project_id=projects_table.project_id WHERE work_flow_table.project_id = ".$_GET['proj_id']." order by work_flow_table.wrk_fw_id ASC",$link);
                    while($row = mysql_fetch_array($result)){?>
                  <tr>
                    <td><?php echo $row['project_name']; ?></td>
                    <td><?php echo $row['wrk_fw_code']; ?></td>
                    <td><?php echo $row['pro_task_code']; ?></td>

                    <td>
                      <?php echo gw_date('d-m-Y', gw_strtotime($row['wrk_fw_start_date'])); ?>
                    </td>

                    <td>
                      <?php echo $row['wrk_fw_end_date'] ? gw_date('d-m-Y', gw_strtotime($row['wrk_fw_end_date'])) : '-----'; ?>
                    </td>

                    <td>
                      <?php 
                      if(gw_num($row['wrk_fw_complete_percentage']) == 1) {
                        echo "To Start";
                      } else if(gw_num($row['wrk_fw_complete_percentage']) == 2) {
                        echo "On Hold";
                      } else if(gw_num($row['wrk_fw_complete_percentage']) == 3) {
                        echo "Ongoing";
                      } else if(gw_num($row['wrk_fw_complete_percentage']) == 4) {
                        echo "Finished";
                      }
                      ?>
                    </td>

                    <td>
                      <?php echo $row['wrk_fw_date_complete'] ? gw_date('d-m-Y', gw_strtotime($row['wrk_fw_date_complete'])) : '-----'; ?>
                    </td>

                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>construction/work_flow_list.php?spid=<?php echo $row['wrk_fw_id']; ?>&proj_id=<?php echo $row['project_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 

                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteModule(<?php echo $row['wrk_fw_id']; ?>, <?php echo $row['project_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>     

                      <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'construction/job_card_list.php?wk_fw_id='.$row['wrk_fw_id']; ?>" data-original-title="Job Card" target="_blank">Job Card</a>                 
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
  function deleteModule(Id, proj_id){
    var iAnswer = confirm("Are you sure you want to delete?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>construction/work_flow_list.php?delid=' + Id +'&proj_id=' + proj_id;
    }
  }

  var loadFile_doc = function(event, id) {
    var output = document.getElementById(id);
    output.src = URL.createObjectURL(event.target.files[0]);
  };

  $('body').on('change', '#wrk_fw_end_date', function(event){
      if($(this).val() && $(this).val() < $('#wrk_fw_start_date').val()) {
          alert('End Date Greater than of Start Date');
          $(this).val($('#wrk_fw_start_date').val());
      }
  });
</script>

<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('#wrk_fw_remarks').summernote({
        placeholder: 'Enter Remarks',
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