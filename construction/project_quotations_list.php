<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$p_com_per = array('1' => 'To Start', '2' => 'On Hold', '3' => 'Ongoing', '4' => 'Finished');

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Project Quotations'",$link);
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

  $pro_quot_id ='';
  $pro_quot_code ='';
  $project_id ='';

  if(isset($_GET['proj_id']) && $_GET['proj_id']) {
    $project_id = $_GET['proj_id'];
  }

  $wrk_fw_id ='';
  $job_cd_id ='';
  $contractor_id ='';
  $pro_quot_value ='';
  $pro_quot_selected =2;
  $pro_quot_remarks ='';
  $pro_quot_approved_staff ='';
  $pro_quot_approved_date =gw_date('Y-m-d');
  $pro_quot_doc_1 ='';
  $pro_quot_doc_2 ='';
  $pro_quot_doc_3 ='';
  $pro_quot_status =1;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "construction/project_quotations_list.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $pro_quot_doc_1_emp = WEB_URL . 'img/no_image.jpg';
  $pro_quot_doc_2_emp = WEB_URL . 'img/no_image.jpg';
  $pro_quot_doc_3_emp = WEB_URL . 'img/no_image.jpg';
  $img_track = '';
  $pro_quot_doc_1_track = '';
  $pro_quot_doc_2_track = '';
  $pro_quot_doc_3_track = '';

  $last_pstg_id ='';

  $res_n_code = mysql_query("SELECT * FROM project_quotations_table ORDER BY pro_quot_id DESC LIMIT 1",$link);
  $n_code = mysql_fetch_array($res_n_code);
  
  $year = gw_date('Y');
  $max_id = "001";
  $max_st = "PQUT/";
  $max_st = $max_st.$year.'-';
  if($n_code) {
      $max = $n_code['pro_quot_code'];
      // echo $max;
      if(($max)) {
          $max_no = gw_substr($max, 10);
          $max_y = gw_substr($max, 5);
          $max_yr = gw_explode('-', $max_y);

          if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
            $increment = (int)$max_no + 1;
            $pro_quot_code = $max_st.sprintf("%03d", $increment);
          } else {
              $pro_quot_code = $max_st.$max_id;
          }
      } else {
          $pro_quot_code = $max_st.$max_id;
      }
  } else {
      $pro_quot_code = $max_st.$max_id;
  }

  $chk_con_id_res = mysql_query("SELECT * FROM project_quotations_table WHERE pro_quot_code='$pro_quot_code'",$link);
  if($chk_con_id_row = mysql_fetch_array($chk_con_id_res)) {
    if($n_code) {
      $clast_pstg_id = $n_code['pro_quot_id'];

      $max = $n_code['pro_quot_code'];
      // echo $max;
      if(($max)) {
          $max_no = gw_substr($max, 10);
          $max_y = gw_substr($max, 5);
          $max_yr = gw_explode('-', $max_y);

          if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
            $increment = (int)$clast_pstg_id + 1;
            $pro_quot_code = $max_st.sprintf("%03d", $increment);
          } else {
            $pro_quot_code = $max_st.$max_id;
          }
      } else {
          $pro_quot_code = $max_st.$max_id;
      }
    }
  }

if(isset($_POST['project_id'])){
    if(isset($_POST['wrk_fw_id']) && $_POST['wrk_fw_id']) {} else {
      $_POST['wrk_fw_id'] = 0;
    }

    if(isset($_POST['job_cd_id']) && $_POST['job_cd_id']) {} else {
      $_POST['job_cd_id'] = 0;
    }

    if(isset($_POST['contractor_id']) && $_POST['contractor_id']) {} else {
      $_POST['contractor_id'] = 0;
    }    

    if(isset($_POST['pro_quot_selected']) && $_POST['pro_quot_selected']) {} else {
      $_POST['pro_quot_selected'] = 2;
    }

    if(isset($_POST['pro_quot_approved_staff']) && $_POST['pro_quot_approved_staff']) {} else {
      $_POST['pro_quot_approved_staff'] = 0;
    }

    if(isset($_POST['pro_quot_approved_date']) && $_POST['pro_quot_approved_date']) {
      $_POST['pro_quot_approved_date'] = gw_date('Y-m-d', gw_strtotime($_POST['pro_quot_approved_date']));
    } else {
      $_POST['pro_quot_approved_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['pro_quot_status']) && $_POST['pro_quot_status']) {} else {
      $_POST['pro_quot_status'] = 1;
    }

    if((!empty($_FILES["pro_quot_doc_1"])) && (gw_num($_FILES['pro_quot_doc_1']['error']) == 0)) {
      $filename = basename($_FILES['pro_quot_doc_1']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["pro_quot_doc_1"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["pro_quot_doc_1"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $pro_quot_doc_1 = $newfilename;
      /*if(($ext == "jpg" && $_FILES["pro_quot_doc_1"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["pro_quot_doc_1"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["pro_quot_doc_1"]["type"] == 'image/gif')){   
      }*/
    }

    if((!empty($_FILES["pro_quot_doc_2"])) && (gw_num($_FILES['pro_quot_doc_2']['error']) == 0)) {
      $filename = basename($_FILES['pro_quot_doc_2']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["pro_quot_doc_2"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["pro_quot_doc_2"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $pro_quot_doc_2 = $newfilename;
    }

    if((!empty($_FILES["pro_quot_doc_3"])) && (gw_num($_FILES['pro_quot_doc_3']['error']) == 0)) {
      $filename = basename($_FILES['pro_quot_doc_3']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["pro_quot_doc_3"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["pro_quot_doc_3"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $pro_quot_doc_3 = $newfilename;
    }

    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Project Quotations'",$link);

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
      
      $sql="INSERT INTO `project_quotations_table`(`pro_quot_code`, `project_id`, `wrk_fw_id`, `job_cd_id`, `contractor_id`, `pro_quot_value`, `pro_quot_selected`, `pro_quot_remarks`, `pro_quot_approved_staff`, `pro_quot_approved_date`, `pro_quot_doc_1`, `pro_quot_doc_2`, `pro_quot_doc_3`, `pro_quot_status`) VALUES ('$pro_quot_code', '$_POST[project_id]', '$_POST[wrk_fw_id]', '$_POST[job_cd_id]', '$_POST[contractor_id]', '$_POST[pro_quot_value]', '$_POST[pro_quot_selected]', '$_POST[pro_quot_remarks]', '$_POST[pro_quot_approved_staff]', '$_POST[pro_quot_approved_date]', '$pro_quot_doc_1', '$pro_quot_doc_2', '$pro_quot_doc_3', '$_POST[pro_quot_status]')"; 
      //echo $sql;
      //die();
      if(mysql_query($sql, $link)) {
        $last_id = mysql_insert_id();  

        $url = WEB_URL . 'construction/project_quotations_list.php?proj_id='.$_POST['project_id'].'&m=add';
        header("Location: $url");
        echo "<script>window.location.href='".$url."';</script>";
        exit;        
      } else {
        $msg = "Error in Add";
      }

      mysql_close($link);
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Project Quotations'",$link);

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

      $sql_update="UPDATE `project_quotations_table` set project_id = '$_POST[project_id]', wrk_fw_id = '$_POST[wrk_fw_id]', job_cd_id = '$_POST[job_cd_id]', contractor_id = '$_POST[contractor_id]', pro_quot_value = '$_POST[pro_quot_value]', pro_quot_selected = '$_POST[pro_quot_selected]', pro_quot_remarks = '$_POST[pro_quot_remarks]', pro_quot_approved_staff = '$_POST[pro_quot_approved_staff]', pro_quot_approved_date = '$_POST[pro_quot_approved_date]', pro_quot_status = '$_POST[pro_quot_status]' where pro_quot_id= '" . (int)$_POST['hdnSpid'] . "'";  
      if(mysql_query($sql_update, $link)) {
        if($pro_quot_doc_1) {
          $sql_update_d1="UPDATE `project_quotations_table` set pro_quot_doc_1 = '$pro_quot_doc_1' where pro_quot_id= '" . (int)$_POST['hdnSpid'] . "'";  
          mysql_query($sql_update_d1, $link);
        }

        if($pro_quot_doc_2) {
          $sql_update_d2="UPDATE `project_quotations_table` set pro_quot_doc_2 = '$pro_quot_doc_2' where pro_quot_id= '" . (int)$_POST['hdnSpid'] . "'";  
          mysql_query($sql_update_d2, $link);
        }

        if($pro_quot_doc_3) {
          $sql_update_d3="UPDATE `project_quotations_table` set pro_quot_doc_3 = '$pro_quot_doc_3' where pro_quot_id= '" . (int)$_POST['hdnSpid'] . "'";  
          mysql_query($sql_update_d3, $link);
        }

        mysql_close($link);
        $url = WEB_URL . 'construction/project_quotations_list.php?proj_id='.$_POST['project_id'].'&m=up';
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
    $result_location = mysql_query("SELECT * FROM project_quotations_table where pro_quot_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $pro_quot_code = $row['pro_quot_code'];
      $project_id = $row['project_id'];
      $wrk_fw_id = $row['wrk_fw_id'];
      $job_cd_id = $row['job_cd_id'];
      $contractor_id = $row['contractor_id'];
      $pro_quot_value = $row['pro_quot_value'];
      $pro_quot_selected = $row['pro_quot_selected'];
      $pro_quot_remarks = $row['pro_quot_remarks'];
      $pro_quot_approved_staff = $row['pro_quot_approved_staff'];
      $pro_quot_approved_date = $row['pro_quot_approved_date'];
      $pro_quot_doc_1 = $row['pro_quot_doc_1'];
      $pro_quot_doc_2 = $row['pro_quot_doc_2'];
      $pro_quot_doc_3 = $row['pro_quot_doc_3'];
      $pro_quot_status = $row['pro_quot_status'];
      $button_text = "Update";
      $form_url = WEB_URL . "construction/project_quotations_list.php?id=".$_GET['spid']."&proj_id=".$project_id;
      $hval = $row['pro_quot_id'];
      $pro_quot_id = $row['pro_quot_id'];

      if($row['pro_quot_doc_1'] != ''){
        $pro_quot_doc_1_emp = WEB_URL . 'img/upload/' . $row['pro_quot_doc_1'];
        $pro_quot_doc_1_track = $row['pro_quot_doc_1'];
      }

      if($row['pro_quot_doc_2'] != ''){
        $pro_quot_doc_2_emp = WEB_URL . 'img/upload/' . $row['pro_quot_doc_2'];
        $pro_quot_doc_2_track = $row['pro_quot_doc_2'];
      }

      if($row['pro_quot_doc_3'] != ''){
        $pro_quot_doc_3_emp = WEB_URL . 'img/upload/' . $row['pro_quot_doc_3'];
        $pro_quot_doc_3_track = $row['pro_quot_doc_3'];
      }
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Project Quotations List</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Project Quotations</li>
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
        <h3 class="box-title">Project Quotations</h3>
      </div>
      <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <input type="hidden" name="project_id" value="<?php echo $project_id;?>" id="project_id" class="form-control" />

          <div class="form-group">
            <label for="wrk_fw_id">Work Flow :</label>
            <select name="wrk_fw_id" id="wrk_fw_id" required class="form-control">
                <option value="0"> Select Work Flow</option>
                <?php $res_stype = mysql_query("SELECT * FROM work_flow_table Where wrk_fw_complete_percentage != 4 ORDER BY wrk_fw_id DESC",$link);
                while($stype = mysql_fetch_array($res_stype)) { ?>
                    <option value="<?php echo $stype['wrk_fw_id'] ?>" <?php if(gw_eq($wrk_fw_id , $stype['wrk_fw_id'])){echo 'selected';}?> > <?php echo $stype['wrk_fw_code']; ?> </option>
                <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label for="job_cd_id">Job Card :</label>
            <select name="job_cd_id" id="job_cd_id" required class="form-control">
                <option value="0"> Select Task</option>
            </select>

            <input type="hidden" name="hdn_job_cd_id" value="<?php echo $job_cd_id; ?>" class="gj_hdn_job_cd_id"> 
          </div>

          <div class="form-group">
            <label for="contractor_id">Contractor :</label>
            <select name="contractor_id" id="contractor_id" required class="form-control">
                <option value="0"> Select Contractor</option>
                <?php $res_stype = mysql_query("SELECT * FROM contractor_table Where contractor_status = 1 ORDER BY contractor_id DESC",$link);
                while($stype = mysql_fetch_array($res_stype)) { ?>
                    <option value="<?php echo $stype['contractor_id'] ?>" <?php if(gw_eq($contractor_id , $stype['contractor_id'])){echo 'selected';}?> > <?php echo $stype['contractor_name']; ?> </option>
                <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label for="pro_quot_value">Value :</label>
            <input type="text" name="pro_quot_value" value="<?php echo $pro_quot_value;?>" id="pro_quot_value" class="form-control" />
          </div>

          <div class="form-group">
            <label for="pro_quot_selected">Selected :</label>
            <select class="form-control"name="pro_quot_selected" id="pro_quot_selected">
              <option <?php if(gw_num($pro_quot_selected) == 1) { echo "selected"; } ?> value='1'>Yes</option>
              <option <?php if(gw_num($pro_quot_selected) == 2) { echo "selected"; } ?> value='2'>No</option>              
            </select>          
          </div>

          <div class="form-group">
            <label for="pro_quot_approved_staff">Approved Staff :</label>

            <select name="pro_quot_approved_staff" id="pro_quot_approved_staff" required="" class="form-control">
                <option value="0"> Select Approved Staff</option>
                <?php $res_stype_sf = mysql_query("SELECT * FROM project_staff_table ORDER BY pro_stf_id DESC",$link);
                while($stype_stf = mysql_fetch_array($res_stype_sf)) { ?>
                    <option value="<?php echo $stype_stf['pro_stf_id'] ?>" <?php if(gw_eq($pro_quot_approved_staff , $stype_stf['pro_stf_id'])){echo 'selected';}?> > <?php echo $stype_stf['pro_stf_name']; ?> </option>
                <?php } ?>
            </select>                  
          </div>

          <div class="form-group">
            <label for="pro_quot_approved_date">Approved Date :</label>
            <input type="date" name="pro_quot_approved_date" value="<?php echo $pro_quot_approved_date;?>" id="pro_quot_approved_date" class="form-control" required/>
          </div>

          <!-- <div class="form-group">
            <label for="pro_quot_status">Status :</label>
            <select class="form-control"name="pro_quot_status" id="pro_quot_status">
              <option <?php if(gw_num($pro_quot_status) == 1) { echo "selected"; } ?> value='1'>Active</option>
              <option <?php if(gw_num($pro_quot_status) == 2) { echo "selected"; } ?> value='2'>Deactive</option>              
            </select>          
          </div> -->

          <input type="hidden" name="pro_quot_status" value="1">

          <div class="col-xs-12 gj_rem_full_div">
            <div class="form-group">
              <label for="pro_quot_doc_1">Attach Document 1 :</label>
              <img class="form-control" src="<?php echo $pro_quot_doc_1_emp; ?>" style="height:100px;width:100px;" id="pro_quot_doc_1"/>
              <input type="hidden" name="pro_quot_doc_1_exist" value="<?php echo $pro_quot_doc_1_track; ?>" />
              <span class="btn btn-file btn btn-primary">Upload Document
              <input type="file" name="pro_quot_doc_1" onchange="loadFile_doc(event, 'pro_quot_doc_1')" />
              </span> 
            </div>

            <div class="form-group">
              <label for="pro_quot_doc_2">Attach Document 2 :</label>
              <img class="form-control" src="<?php echo $pro_quot_doc_2_emp; ?>" style="height:100px;width:100px;" id="pro_quot_doc_2"/>
              <input type="hidden" name="pro_quot_doc_2_exist" value="<?php echo $pro_quot_doc_2_track; ?>" />

              <span class="btn btn-file btn btn-primary">Upload Document
              <input type="file" name="pro_quot_doc_2" onchange="loadFile_doc(event, 'pro_quot_doc_2')" />
              </span> 
            </div>

            <div class="form-group">
              <label for="pro_quot_doc_3">Attach Document 3 :</label>
              <img class="form-control" src="<?php echo $pro_quot_doc_3_emp; ?>" style="height:100px;width:100px;" id="pro_quot_doc_3"/>
              <input type="hidden" name="pro_quot_doc_3_exist" value="<?php echo $pro_quot_doc_3_track; ?>" />

              <span class="btn btn-file btn btn-primary">Upload Document
              <input type="file" name="pro_quot_doc_3" onchange="loadFile_doc(event, 'pro_quot_doc_3')" />
              </span> 
            </div>
          </div>

          <div class="col-xs-12 gj_rem_full_div">
            <div class="gj_frm_grp">
              <label for="pro_quot_remarks">Remarks :</label>
              <textarea id="pro_quot_remarks" name="pro_quot_remarks" class="form-control"><?php echo $pro_quot_remarks; ?></textarea>
            </div>
          </div>

          <div class="form-group fars pull-right">
            <input type="submit" name="submit" class=" btn-primary ouis ppp" value="<?php echo $button_text; ?>"/> &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>construction/project_quotations_list.php?proj_id=<?php echo $project_id; ?>';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class=" btn-primary ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Project Quotations'",$link);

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

    $sqlx= "DELETE FROM `project_quotations_table` WHERE pro_quot_id = ".$_GET['delid'];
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
                    <th>Project</th>
                    <th>Quotations No</th>
                    <th>Work Flow</th>
                    <th>Job Card </th>
                    <th>Contractor </th>
                    <th>Approved Staff </th>
                    <th>Approved Date</th>
                    <th>Selected</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $result = mysql_query("SELECT project_quotations_table.*,projects_table.project_name,work_flow_table.wrk_fw_code,contractor_table.contractor_name,project_staff_table.pro_stf_name,job_card_table.job_cd_code FROM project_quotations_table LEFT JOIN work_flow_table ON project_quotations_table.wrk_fw_id=work_flow_table.wrk_fw_id LEFT JOIN projects_table ON project_quotations_table.project_id=projects_table.project_id LEFT JOIN job_card_table ON project_quotations_table.job_cd_id=job_card_table.job_cd_id LEFT JOIN contractor_table ON project_quotations_table.contractor_id=contractor_table.contractor_id LEFT JOIN project_staff_table ON project_quotations_table.pro_quot_approved_staff=project_staff_table.pro_stf_id WHERE project_quotations_table.project_id = ".$_GET['proj_id']." order by project_quotations_table.pro_quot_id ASC",$link);
                    while($row = mysql_fetch_array($result)){?>
                   <tr <?php if(gw_num($row['quotation_status'])==1){echo "style='background-color:green; color:white'";}?>>
                    <td><?php echo $row['project_name']; ?></td>
                    <td><?php echo $row['pro_quot_code']; ?></td>
                    <td><?php echo $row['wrk_fw_code']; ?></td>
                    <td><?php echo $row['job_cd_code']; ?></td>
                    <td><?php echo $row['contractor_name']; ?></td>
                    <td><?php echo $row['pro_stf_name']; ?></td>
            
                    <td>
                      <?php echo gw_date('d-m-Y', gw_strtotime($row['pro_quot_approved_date'])); ?>
                    </td>

                    <td>
                      <?php  
                      if(gw_num($row['pro_quot_selected']) == 1) {
                        echo "Yes";
                      } else {
                        echo "No";
                      }
                      ?>
                    </td>

                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>construction/project_quotations_list.php?spid=<?php echo $row['pro_quot_id']; ?>&proj_id=<?php echo $row['project_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 

                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteModule(<?php echo $row['pro_quot_id']; ?>, <?php echo $row['project_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>    

                      <input type="checkbox" id="approve_checkbox" value="<?php echo $row['pro_quot_id']; ?>" <?php if(gw_num($row['quotation_status'])==1){echo "checked";}?> name="approval_checkbox">
                     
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
      window.location = '<?php echo WEB_URL;?>construction/project_quotations_list.php?delid=' + Id +'&proj_id=' + proj_id;
    }
  }

  var loadFile_doc = function(event, id) {
    var output = document.getElementById(id);
    output.src = URL.createObjectURL(event.target.files[0]);
  };

  $('body').on('change', '#wrk_fw_id', function(event){
    var wrk_fw_id = $(this).val();
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."construction/ajax_construction.php"; ?>',
      
      data: {wrk_fw_id : wrk_fw_id, type : "get_job_cards"},
      success: function(data){
        $('#job_cd_id').html(data);         
      },
     
    });
  });

  if($('#wrk_fw_id').val()) {
    var wrk_fw_id = $('#wrk_fw_id').val();
    var job_cd_id = $('.gj_hdn_job_cd_id').val();

    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."construction/ajax_construction.php"; ?>',
      
      data: {wrk_fw_id : wrk_fw_id, job_cd_id : job_cd_id, type : "get_job_cards"},
      success: function(data){
        $('#job_cd_id').html(data);         
      },
     
    });
  }

  $(document).on("change", "#approve_checkbox", function () {
        var id=$(this).val();
      if($(this).prop("checked")==true){
        
        if(confirm("Are you sure you to approve?")){
            $.ajax({
                type: "post",
                url: '<?php echo WEB_URL."construction/enable_quotation.php"; ?>',
                data: {id: id, "_token": "{{ csrf_token() }}"},
                dataType: "json",
                success: function (response) {
                   //console.log(response);
                   if(response=200){
                       window.location.href="projects_list.php";
                   }
                   
                }
            });
        }else{
            this.checked=false;
        };

      }else{
        if(confirm("Are you sure you to disapprove?")){
            $.ajax({
                type: "post",
                url: '<?php echo WEB_URL."construction/disable_quotation.php"; ?>',
                data: {id: id, "_token": "{{ csrf_token() }}"},
                dataType: "json",
                success: function (response) {
                   // console.log(response);
                   if(response=200){
                       window.location.href="projects_list.php";
                   }
                }
            });
        }else{
            this.checked=true;
        };
        
      }
     
  });
</script>

<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('#pro_quot_remarks').summernote({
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