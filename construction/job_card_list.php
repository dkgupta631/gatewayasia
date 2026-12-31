<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$p_com_per = array('1' => 'To Start', '2' => 'On Hold', '3' => 'Ongoing', '4' => 'Finished');

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Job Card'",$link);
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

  $job_cd_id ='';
  $job_cd_code ='';
  $project_id ='';
  $wrk_fw_id ='';

  if(isset($_GET['wk_fw_id']) && $_GET['wk_fw_id']) {
    $wrk_fw_id = $_GET['wk_fw_id'];

    $result_wkf = mysql_query("SELECT * FROM work_flow_table where wrk_fw_id= '" . (int)$_GET['wk_fw_id'] . "'",$link);
    if($row_wkf = mysql_fetch_array($result_wkf)){
      $project_id = $row_wkf['project_id'];
    }
  }

  $job_cd_complete_percentage =1;
  $job_cd_created_date =gw_date('Y-m-d');
  $job_cd_desc ='';
  $job_cd_doc_1 ='';
  $job_cd_doc_2 ='';
  $job_cd_doc_3 ='';
  $job_cd_status =1;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "construction/job_card_list.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $job_cd_doc_1_emp = WEB_URL . 'img/no_image.jpg';
  $job_cd_doc_2_emp = WEB_URL . 'img/no_image.jpg';
  $job_cd_doc_3_emp = WEB_URL . 'img/no_image.jpg';
  $img_track = '';
  $job_cd_doc_1_track = '';
  $job_cd_doc_2_track = '';
  $job_cd_doc_3_track = '';

  $res_n_code = mysql_query("SELECT * FROM job_card_table ORDER BY job_cd_id DESC LIMIT 1",$link);
  $n_code = mysql_fetch_array($res_n_code);
  
  $year = gw_date('Y');
  $max_id = "001";
  $max_st = "JOBC/";
  $max_st = $max_st.$year.'-';
  if($n_code) {
      $max = $n_code['job_cd_code'];
      // echo $max;
      if(($max)) {
          $max_no = gw_substr($max, 10);
          $max_y = gw_substr($max, 5);
          $max_yr = gw_explode('-', $max_y);

          if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
            $increment = (int)$max_no + 1;
            $job_cd_code = $max_st.sprintf("%03d", $increment);
          } else {
              $job_cd_code = $max_st.$max_id;
          }
      } else {
          $job_cd_code = $max_st.$max_id;
      }
  } else {
      $job_cd_code = $max_st.$max_id;
  }

  $chk_con_id_res = mysql_query("SELECT * FROM job_card_table WHERE job_cd_code='$job_cd_code'",$link);
  if($chk_con_id_row = mysql_fetch_array($chk_con_id_res)) {
    if($n_code) {
      $clast_pstg_id = $n_code['job_cd_id'];

      $max = $n_code['job_cd_code'];
      // echo $max;
      if(($max)) {
          $max_no = gw_substr($max, 10);
          $max_y = gw_substr($max, 5);
          $max_yr = gw_explode('-', $max_y);

          if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
            $increment = (int)$clast_pstg_id + 1;
            $job_cd_code = $max_st.sprintf("%03d", $increment);
          } else {
            $job_cd_code = $max_st.$max_id;
          }
      } else {
          $job_cd_code = $max_st.$max_id;
      }
    }
  }

if(isset($_POST['wrk_fw_id'])){
    if(isset($_POST['wrk_fw_id']) && $_POST['wrk_fw_id']) {} else {
      $_POST['wrk_fw_id'] = 0;
    }

    if(isset($_POST['project_id']) && $_POST['project_id']) {} else {
      $_POST['project_id'] = 0;
    }

    if(isset($_POST['job_cd_complete_percentage']) && $_POST['job_cd_complete_percentage']) {} else {
      $_POST['job_cd_complete_percentage'] = 1;
    }

    if(isset($_POST['job_cd_created_date']) && $_POST['job_cd_created_date']) {
      $_POST['job_cd_created_date'] = gw_date('Y-m-d', gw_strtotime($_POST['job_cd_created_date']));
    } else {
      $_POST['job_cd_created_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['job_cd_status']) && $_POST['job_cd_status']) {} else {
      $_POST['job_cd_status'] = 1;
    }

    if((!empty($_FILES["job_cd_doc_1"])) && (gw_num($_FILES['job_cd_doc_1']['error']) == 0)) {
      $filename = basename($_FILES['job_cd_doc_1']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["job_cd_doc_1"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["job_cd_doc_1"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $job_cd_doc_1 = $newfilename;
      /*if(($ext == "jpg" && $_FILES["job_cd_doc_1"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["job_cd_doc_1"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["job_cd_doc_1"]["type"] == 'image/gif')){   
      }*/
    }

    if((!empty($_FILES["job_cd_doc_2"])) && (gw_num($_FILES['job_cd_doc_2']['error']) == 0)) {
      $filename = basename($_FILES['job_cd_doc_2']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["job_cd_doc_2"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["job_cd_doc_2"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $job_cd_doc_2 = $newfilename;
    }

    if((!empty($_FILES["job_cd_doc_3"])) && (gw_num($_FILES['job_cd_doc_3']['error']) == 0)) {
      $filename = basename($_FILES['job_cd_doc_3']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["job_cd_doc_3"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["job_cd_doc_3"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $job_cd_doc_3 = $newfilename;
    }

    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Job Card'",$link);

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
      
      $sql="INSERT INTO `job_card_table`(`job_cd_code`, `project_id`, `wrk_fw_id`, `job_cd_complete_percentage`, `job_cd_created_date`, `job_cd_desc`, `job_cd_doc_1`, `job_cd_doc_2`, `job_cd_doc_3`, `job_cd_status`) VALUES ('$job_cd_code', '$_POST[project_id]', '$_POST[wrk_fw_id]', '$_POST[job_cd_complete_percentage]', '$_POST[job_cd_created_date]', '$_POST[job_cd_desc]', '$job_cd_doc_1', '$job_cd_doc_2', '$job_cd_doc_3', '$_POST[job_cd_status]')"; 
      //echo $sql;
      //die();
      if(mysql_query($sql, $link)) {
        $last_id = mysql_insert_id();  

        $cwd_ok = 0;
        $cwd_nok = 0;
        $chk_jb_done = mysql_query("SELECT * FROM job_card_table WHERE wrk_fw_id=".$_POST['wrk_fw_id']);
        while($chked_jb_done = mysql_fetch_array($chk_jb_done)){
          if(gw_num($chked_jb_done['job_cd_complete_percentage']) == 4) {
            $cwd_ok = 1;
          } else {
            $cwd_nok = 1;
          }
        }

        if(gw_num($cwd_ok) == 1 && gw_num($cwd_nok) == 0) {
          $sql_update_w1="UPDATE `work_flow_table` set wrk_fw_complete_percentage = 4, wrk_fw_date_complete = '".gw_date('Y-m-d')."' where wrk_fw_id= '" . (int)$_POST['wrk_fw_id'] . "'";  
          mysql_query($sql_update_w1, $link);
        }

        $pcwd_ok = 0;
        $pcwd_nok = 0;
        $chk_wk_done = mysql_query("SELECT * FROM work_flow_table WHERE project_id=".$_POST['project_id']);
        while($chked_wk_done = mysql_fetch_array($chk_wk_done)){
          if(gw_num($chked_wk_done['wrk_fw_complete_percentage']) == 4) {
            $pcwd_ok = 1;
          } else {
            $pcwd_nok = 1;
          }
        }

        if(gw_num($pcwd_ok) == 1 && gw_num($pcwd_nok) == 0) {
          $sql_update_p1="UPDATE `projects_table` set project_complete_percentage = 4, project_date_complete = '".gw_date('Y-m-d')."' where project_id= '" . (int)$_POST['project_id'] . "'";  
          mysql_query($sql_update_p1, $link);
        }

        $url = WEB_URL . 'construction/job_card_list.php?wk_fw_id='.$_POST['wrk_fw_id'].'&m=add';
        header("Location: $url");
        echo "<script>window.location.href='".$url."';</script>";
        exit;        
      } else {
        $msg = "Error in Add";
      }

      mysql_close($link);
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Job Card'",$link);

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

      $sql_update="UPDATE `job_card_table` set project_id = '$_POST[project_id]', wrk_fw_id = '$_POST[wrk_fw_id]', job_cd_complete_percentage = '$_POST[job_cd_complete_percentage]', job_cd_created_date = '$_POST[job_cd_created_date]', job_cd_desc = '$_POST[job_cd_desc]', job_cd_status = '$_POST[job_cd_status]' where job_cd_id= '" . (int)$_POST['hdnSpid'] . "'";  
      if(mysql_query($sql_update, $link)) {
        if($job_cd_doc_1) {
          $sql_update_d1="UPDATE `job_card_table` set job_cd_doc_1 = '$job_cd_doc_1' where job_cd_id= '" . (int)$_POST['hdnSpid'] . "'";  
          mysql_query($sql_update_d1, $link);
        }

        if($job_cd_doc_2) {
          $sql_update_d2="UPDATE `job_card_table` set job_cd_doc_2 = '$job_cd_doc_2' where job_cd_id= '" . (int)$_POST['hdnSpid'] . "'";  
          mysql_query($sql_update_d2, $link);
        }

        if($job_cd_doc_3) {
          $sql_update_d3="UPDATE `job_card_table` set job_cd_doc_3 = '$job_cd_doc_3' where job_cd_id= '" . (int)$_POST['hdnSpid'] . "'";  
          mysql_query($sql_update_d3, $link);
        }

        $cwd_ok = 0;
        $cwd_nok = 0;
        $chk_jb_done = mysql_query("SELECT * FROM job_card_table WHERE wrk_fw_id=".$_POST['wrk_fw_id']);
        while($chked_jb_done = mysql_fetch_array($chk_jb_done)){
          if(gw_num($chked_jb_done['job_cd_complete_percentage']) == 4) {
            $cwd_ok = 1;
          } else {
            $cwd_nok = 1;
          }
        }

        if(gw_num($cwd_ok) == 1 && gw_num($cwd_nok) == 0) {
          $sql_update_w1="UPDATE `work_flow_table` set wrk_fw_complete_percentage = 4, wrk_fw_date_complete = '".gw_date('Y-m-d')."' where wrk_fw_id= '" . (int)$_POST['wrk_fw_id'] . "'";  
          mysql_query($sql_update_w1, $link);
        }

        $pcwd_ok = 0;
        $pcwd_nok = 0;
        $chk_wk_done = mysql_query("SELECT * FROM work_flow_table WHERE project_id=".$_POST['project_id']);
        while($chked_wk_done = mysql_fetch_array($chk_wk_done)){
          if(gw_num($chked_wk_done['wrk_fw_complete_percentage']) == 4) {
            $pcwd_ok = 1;
          } else {
            $pcwd_nok = 1;
          }
        }

        if(gw_num($pcwd_ok) == 1 && gw_num($pcwd_nok) == 0) {
          $sql_update_p1="UPDATE `projects_table` set project_complete_percentage = 4, project_date_complete = '".gw_date('Y-m-d')."' where project_id= '" . (int)$_POST['project_id'] . "'";  
          mysql_query($sql_update_p1, $link);
        }

        mysql_close($link);
        $url = WEB_URL . 'construction/job_card_list.php?wk_fw_id='.$_POST['wrk_fw_id'].'&m=up';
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
    $result_location = mysql_query("SELECT * FROM job_card_table where job_cd_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $job_cd_code = $row['job_cd_code'];
      $project_id = $row['project_id'];
      $wrk_fw_id = $row['wrk_fw_id'];
      $job_cd_created_date = $row['job_cd_created_date'];
      $job_cd_complete_percentage = $row['job_cd_complete_percentage'];
      $job_cd_desc = $row['job_cd_desc'];
      $job_cd_doc_1 = $row['job_cd_doc_1'];
      $job_cd_doc_2 = $row['job_cd_doc_2'];
      $job_cd_doc_3 = $row['job_cd_doc_3'];
      $job_cd_status = $row['job_cd_status'];
      $button_text = "Update";
      $form_url = WEB_URL . "construction/job_card_list.php?id=".$_GET['spid']."&wk_fw_id=".$project_id;
      $hval = $row['job_cd_id'];

      if($row['job_cd_doc_1'] != ''){
        $job_cd_doc_1_emp = WEB_URL . 'img/upload/' . $row['job_cd_doc_1'];
        $job_cd_doc_1_track = $row['job_cd_doc_1'];
      }

      if($row['job_cd_doc_2'] != ''){
        $job_cd_doc_2_emp = WEB_URL . 'img/upload/' . $row['job_cd_doc_2'];
        $job_cd_doc_2_track = $row['job_cd_doc_2'];
      }

      if($row['job_cd_doc_3'] != ''){
        $job_cd_doc_3_emp = WEB_URL . 'img/upload/' . $row['job_cd_doc_3'];
        $job_cd_doc_3_track = $row['job_cd_doc_3'];
      }
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Job Card List</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Job Card</li>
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
        <h3 class="box-title">Job Card</h3>
      </div>
      <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <input type="hidden" name="project_id" value="<?php echo $project_id;?>" id="project_id" class="form-control" />
          <input type="hidden" name="wrk_fw_id" value="<?php echo $wrk_fw_id;?>" id="wrk_fw_id" class="form-control" />

          <div class="form-group">
            <label for="job_cd_created_date">Created Date :</label>
            <input type="date" name="job_cd_created_date" value="<?php echo $job_cd_created_date;?>" id="job_cd_created_date" class="form-control" required/>
          </div>

          <div class="form-group">
            <label for="job_cd_complete_percentage">Complete % :</label>
            <select class="form-control" name="job_cd_complete_percentage" id="job_cd_complete_percentage" required="">
              <option value="0">Select Complete %</option>

              <?php if(isset($p_com_per) && gw_count($p_com_per) != 0) {
                foreach ($p_com_per as $cpkey => $cpvalue) {
                  if(gw_eq($cpkey , $job_cd_complete_percentage)) {
                    echo '<option selected value="'.$cpkey.'">'.$cpvalue.'</option>';
                  } else {
                    echo '<option value="'.$cpkey.'">'.$cpvalue.'</option>';
                  }
                }
              } ?>
            </select>          
          </div>

          <!-- <div class="form-group">
            <label for="job_cd_status">Status :</label>
            <select class="form-control"name="job_cd_status" id="job_cd_status">
              <option <?php if(gw_num($job_cd_status) == 1) { echo "selected"; } ?> value='1'>Active</option>
              <option <?php if(gw_num($job_cd_status) == 2) { echo "selected"; } ?> value='2'>Deactive</option>              
            </select>          
          </div> -->

          <input type="hidden" name="job_cd_status" value="1">

          <div class="col-xs-12 gj_rem_full_div">
            <div class="form-group">
              <label for="job_cd_doc_1">Attach Document 1 :</label>
              <img class="form-control" src="<?php echo $job_cd_doc_1_emp; ?>" style="height:100px;width:100px;" id="job_cd_doc_1"/>
              <input type="hidden" name="job_cd_doc_1_exist" value="<?php echo $job_cd_doc_1_track; ?>" />
              <span class="btn btn-file btn btn-primary">Upload Document
              <input type="file" name="job_cd_doc_1" onchange="loadFile_doc(event, 'job_cd_doc_1')" />
              </span> 
            </div>

            <div class="form-group">
              <label for="job_cd_doc_2">Attach Document 2 :</label>
              <img class="form-control" src="<?php echo $job_cd_doc_2_emp; ?>" style="height:100px;width:100px;" id="job_cd_doc_2"/>
              <input type="hidden" name="job_cd_doc_2_exist" value="<?php echo $job_cd_doc_2_track; ?>" />

              <span class="btn btn-file btn btn-primary">Upload Document
              <input type="file" name="job_cd_doc_2" onchange="loadFile_doc(event, 'job_cd_doc_2')" />
              </span> 
            </div>

            <div class="form-group">
              <label for="job_cd_doc_3">Attach Document 3 :</label>
              <img class="form-control" src="<?php echo $job_cd_doc_3_emp; ?>" style="height:100px;width:100px;" id="job_cd_doc_3"/>
              <input type="hidden" name="job_cd_doc_3_exist" value="<?php echo $job_cd_doc_3_track; ?>" />

              <span class="btn btn-file btn btn-primary">Upload Document
              <input type="file" name="job_cd_doc_3" onchange="loadFile_doc(event, 'job_cd_doc_3')" />
              </span> 
            </div>
          </div>

          <div class="col-xs-12 gj_rem_full_div">
            <div class="gj_frm_grp">
              <label for="job_cd_desc">Description :</label>
              <textarea id="job_cd_desc" name="job_cd_desc" class="form-control"><?php echo $job_cd_desc; ?></textarea>
            </div>
          </div>

          <div class="form-group fars pull-right">
            <input type="submit" name="submit" class=" btn-primary ouis ppp" value="<?php echo $button_text; ?>"/> &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>construction/job_card_list.php?wk_fw_id=<?php echo $wrk_fw_id; ?>';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class=" btn-primary ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Job Card'",$link);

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

    $sqlx= "DELETE FROM `job_card_table` WHERE job_cd_id = ".$_GET['delid'];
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
                    <th>Work Flow</th>
                    <th>Job Card No</th>
                    <th>Created Date </th>
                    <th>Complete %</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $result = mysql_query("SELECT job_card_table.*,projects_table.project_name,work_flow_table.wrk_fw_code FROM job_card_table LEFT JOIN work_flow_table ON job_card_table.wrk_fw_id=work_flow_table.wrk_fw_id LEFT JOIN projects_table ON job_card_table.project_id=projects_table.project_id WHERE job_card_table.wrk_fw_id = ".$_GET['wk_fw_id']." order by job_card_table.job_cd_id ASC",$link);
                    while($row = mysql_fetch_array($result)){?>
                  <tr>
                    <!-- <td><?php echo $row['project_name']; ?></td> -->
                    <td><?php echo $row['wrk_fw_code']; ?></td>
                    <td><?php echo $row['job_cd_code']; ?></td>

                    <td>
                      <?php echo gw_date('d-m-Y', gw_strtotime($row['job_cd_created_date'])); ?>
                    </td>

                    <td>
                      <?php 
                      if(gw_num($row['job_cd_complete_percentage']) == 1) {
                        echo "To Start";
                      } else if(gw_num($row['job_cd_complete_percentage']) == 2) {
                        echo "On Hold";
                      } else if(gw_num($row['job_cd_complete_percentage']) == 3) {
                        echo "Ongoing";
                      } else if(gw_num($row['job_cd_complete_percentage']) == 4) {
                        echo "Finished";
                      }
                      ?>
                    </td>

                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>construction/job_card_list.php?spid=<?php echo $row['job_cd_id']; ?>&wk_fw_id=<?php echo $row['wrk_fw_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 

                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteModule(<?php echo $row['job_cd_id']; ?>, <?php echo $row['wrk_fw_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>                    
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
  function deleteModule(Id, wk_fw_id){
    var iAnswer = confirm("Are you sure you want to delete?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>construction/job_card_list.php?delid=' + Id +'&wk_fw_id=' + wk_fw_id;
    }
  }

  var loadFile_doc = function(event, id) {
    var output = document.getElementById(id);
    output.src = URL.createObjectURL(event.target.files[0]);
  };

  /*$('body').on('change', '#wrk_fw_end_date', function(event){
      if($(this).val() && $(this).val() < $('#job_cd_created_date').val()) {
          alert('End Date Greater than of Start Date');
          $(this).val($('#job_cd_created_date').val());
      }
  });*/
</script>

<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('#job_cd_desc').summernote({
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