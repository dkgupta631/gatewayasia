<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}


$sqlcheckModuleReport = "SELECT * FROM developer_assign_modules WHERE user_id = " . $_SESSION['objLogin']['user_id'] . " ORDER BY id DESC";
    $sqlcheckDevModuleR = mysql_query($sqlcheckModuleReport, $link);
    
    if (!$sqlcheckDevModuleR) {
        die('Invalid query: ' . mysql_error());
    }

    $resultDevArray = array();
    
    while ($row = mysql_fetch_assoc($sqlcheckDevModuleR)) {
        $resultDevArray[] = $row['module_name'];
    }
    
  if (!gw_in_array("House Keeping Management", $resultDevArray)) {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
         




  $role_id =10;
  $s_code ='';
  $s_doj =gw_date('Y-m-d');
  $s_salary =0.00;
  $s_addr_proof ='';
  $s_name ='';
  $s_email = '';
  $s_contact='';
  $s_pre_address='';
  $s_status = 1;
  $s_password = '';
  $s_image = '';
  $assign_complex = '';
  $button_text = "Save Information";
  $form_url = WEB_URL . "house_keeping/house_keeping_staff.php";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $sap_image_emp = WEB_URL . 'img/no_image.jpg';
  $hval = 0;
  if(isset($_POST['s_name'])){
    if(isset($_POST['assign_complex']) && $_POST['assign_complex']) {
      $_POST['assign_complex'] = json_encode($_POST['assign_complex']);
    } else {
      $_POST['assign_complex'] = null;
    }

    if(isset($_POST['s_doj']) && $_POST['s_doj']) {
      $_POST['s_doj'] = gw_date('Y-m-d', gw_strtotime($_POST['s_doj']));
    } else {
      $_POST['s_doj'] = gw_date('Y-m-d');
    }

    if(isset($_POST['s_salary']) && $_POST['s_salary']) { } else {
      $_POST['s_salary'] = 0.00;
    }

    $res_n_code = mysql_query("SELECT * FROM staff ORDER BY staff_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);

    $year = gw_date('Y');
    $max_id = "000001";
    $m_no = 1;
    $max_st = "HKS/";
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['s_code'];
        // echo $max;
        // $max_no = substr($max, 9);
        $max_no = gw_explode('-', $max);
        if(isset($max_no[1]) && $max_no[1]) {
          $m_no = $max_no[1];
        } else {
          $m_no = $n_code['staff_id'];
        }

        if(isset($max_no['0']) && $max_no['0']) {
          $max_yr = gw_explode('/', $max_no['0']);

          if(isset($max_yr[1]) && gw_eq($year , $max_yr[1])) {
            $increment = (int)$m_no + 1;
            $s_code = $max_st.sprintf("%06d", $increment);
          } else {
            $s_code = $max_st.$max_id;
          }
        } else {
          $s_code = $max_st.$max_id;
        }
    } else {
        $s_code = $max_st.$max_id;
    }

    $res_ckn_code = mysql_query("SELECT * FROM staff WHERE s_code ='".$s_code."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['staff_id'];
            $max = $n_code['s_code'];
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
                    $s_code = $max_st.sprintf("%06d", $increment);
                  } else {
                    $s_code = $max_st.$max_id;
                  }
                } else {
                  $s_code = $max_st.$max_id;
                }
            } else {
                $s_code = $max_st.$max_id;
            }
        }
    }

    if($_POST['hdnSpid'] == '0'){   
    //   if($_SESSION['login_type'] != 5) {
    //     $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'House Keeping Staff Users'",$link);
    //     if($accs_row = mysql_fetch_array($accs_qry)){
    //       // print_r($accs_row);die();
    //       if($accs_row['add'] == 1) {      
    //       } else {
    //         redirectTo(WEB_URL . "dashboard.php?ad=acd");
    //       }
    //     } else {
    //         redirectTo(WEB_URL . "dashboard.php?ad=acd");
    //     }
    //   }

      if((!empty($_FILES["s_addr_proof"])) && (gw_num($_FILES['s_addr_proof']['error']) == 0)) {
        $filename = basename($_FILES['s_addr_proof']['name']);
        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
        if(($ext == "jpg" && $_FILES["s_addr_proof"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["s_addr_proof"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["s_addr_proof"]["type"] == 'image/gif')){   
          $temp = gw_explode(".",$_FILES["s_addr_proof"]["name"]);
          $newfilename = NewGuid() . '.' .gw_end($temp);
          move_uploaded_file($_FILES["s_addr_proof"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
          $s_addr_proof = $newfilename;
        }
      }

      $image_url = uploadImage();

      //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
      $user_id = $_SESSION['objLogin']['user_id'];
      $sql="INSERT INTO `staff`(`role_id`,`s_name`,`s_email`,`s_contact`,`s_pre_address`,`s_status`,`s_password`,`assign_complex`,`s_code`,`s_doj`,`s_salary`,`s_addr_proof`,`s_image`,`user_id`) VALUES ('10','$_POST[s_name]','$_POST[s_email]','$_POST[s_contact]','$_POST[s_pre_address]','$_POST[s_status]','$_POST[s_password]','$_POST[assign_complex]','$_POST[s_code]','$_POST[s_doj]','$_POST[s_salary]','$s_addr_proof','$image_url','$user_id')";
      // echo $sql;die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'house_keeping/house_keeping_staff.php?m=add');
    } else{  
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'House Keeping Staff Users'",$link);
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
      
      $up_s_addr_proof = '';
      if((!empty($_FILES["s_addr_proof"])) && (gw_num($_FILES['s_addr_proof']['error']) == 0)) {
        $filename = basename($_FILES['s_addr_proof']['name']);
        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
        if(($ext == "jpg" && $_FILES["s_addr_proof"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["s_addr_proof"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["s_addr_proof"]["type"] == 'image/gif')){   
          $temp = gw_explode(".",$_FILES["s_addr_proof"]["name"]);
          $newfilename = NewGuid() . '.' .gw_end($temp);
          move_uploaded_file($_FILES["s_addr_proof"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
          $up_s_addr_proof = $newfilename;
        }
      }

      $image_url = uploadImage();
        //  $branch = implode(',',$_POST['ddlBranch']);
       // '".$image_url."'

      $sql_update="UPDATE `staff` set role_id = '10',s_name = '".$_POST['s_name']."',s_email = '".$_POST['s_email']."',s_contact = '".$_POST['s_contact']."',s_pre_address = '".$_POST['s_pre_address']."',s_status = '".$_POST['s_status']."',s_password = '".$_POST['s_password']."',assign_complex = '".$_POST['assign_complex']."',s_code = '".$_POST['s_code']."',s_doj = '".$_POST['s_doj']."',s_salary = '".$_POST['s_salary']."' where staff_id= '" . (int)$_POST['hdnSpid'] . "'";
      mysql_query($sql_update, $link);

      if($image_url) {
        $sql_update_x="UPDATE `staff` set s_image = '".$image_url."' where staff_id= '" . (int)$_POST['hdnSpid'] . "'"; 
        mysql_query($sql_update_x, $link);
      }

      if($up_s_addr_proof) {
        $sql_update_y="UPDATE `staff` set s_addr_proof = '".$up_s_addr_proof."' where staff_id= '" . (int)$_POST['hdnSpid'] . "'"; 
        mysql_query($sql_update_y, $link);
      }
        
      mysql_close($link);
        redirectTo(WEB_URL . 'house_keeping/house_keeping_staff.php?m=up');
        // echo "<script>alert('Update Successfully');</script>";
    }
  }
  
  if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result = mysql_query("SELECT * from staff a where a.staff_id= '" . (int)$_GET['spid'] . "'",$link);
    
    if($row = mysql_fetch_array($result)){
      $role_id = $row['role_id'];
      $s_name = $row['s_name'];
      $s_email = $row['s_email'];
      $s_contact = $row['s_contact'];
      $s_pre_address = $row['s_pre_address'];
      $s_status = $row['s_status'];
      $s_password = $row['s_password'];
      $assign_complex = $row['assign_complex'];
      $s_code = $row['s_code'];
      $s_doj = $row['s_doj'];
      $s_salary = $row['s_salary'];
      $s_addr_proof = $row['s_addr_proof'];
      if($assign_complex) {
        $assign_complex = json_decode($assign_complex, true);
      }
      
      if($row['s_image'] != ''){
        $image_emp = WEB_URL . 'img/upload/' . $row['s_image'];
        $img_track = $row['s_image'];
      }

      if($row['s_addr_proof'] != ''){
        $sap_image_emp = WEB_URL . 'img/upload/' . $row['s_addr_proof'];
        $sap_img_track = $row['s_addr_proof'];
      }
      //$exbranch = explode(',',$row['bid']);
      
      
      
      //$bname = $row['branch_name'];
      $button_text = "Update Information";
      $form_url = WEB_URL . "house_keeping/house_keeping_staff.php?id=".$_GET['spid'];
      $hval = $row['staff_id'];
    }
      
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
//for image upload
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
?>
<!-- Content Header (Page header) -->
<style>
    .content-wrapper{
    min-height:100vh !important;
}
.content-header > .breadcrumb {
    right: 46px;
}
</style>
<section class="content-header">
  <h1> House Keeping Staff Users </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">House Keeping Staff Users</li>
  </ol>
</section>
<!-- Main content -->
<?php 
 
// if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id'] == $hval) {
if(isset($_SESSION['objLogin']['user_id'])) {

   
?>
  <section class="content">
<?php } else { ?>
  <?php if(gw_num($_SESSION['login_type']) != 5) { ?>
  <section class="content" style="display: none;">
  <?php } else { ?>
  <section class="content">
  <?php } ?>
<?php } 
 
?>

  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-md-12">
      
      <div class="box box-info" style="margin-bottom:0;">
        <div class="box-header">
          <h3 class="box-title">House Keeping Staff Users Form</h3>
        </div>
        <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
          <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50" >
           
           <div class="row">
               <div class="col-lg-3">
                   <div class=" table-form-inp">
              <label for="s_name"><span style="color: red;">*</span>Name :</label>
              <input type="text" name="s_name" id="s_name" value="<?php echo $s_name; ?>" class="form-control" required/>
            </div>
               </div>
               <div class="col-lg-3">
                   <div class=" table-form-inp">
              <label for="s_email"><span style="color: red;">*</span>Email :</label>
              <input type="email" name="s_email" id="s_email" value="<?php echo $s_email; ?>" class="form-control" required/>
            </div>
               </div>
               <div class="col-lg-3">
                   <div class=" table-form-inp">
              <label for="s_password"><span style="color: red;">*</span>Password :</label>
              <input type="password" name="s_password" value="<?php echo $s_password; ?>" id="s_password" class="form-control" required/>
            </div>
               </div>
               <div class="col-lg-3">
                     <div class=" table-form-inp">
              <label for="s_contact"><span style="color: red;">*</span>Contact No :</label>
              <input type="text" name="s_contact" id="s_contact" value="<?php echo $s_contact; ?>" class="form-control" required/>
            </div>
               </div>
               
           </div>
           <div class="row " style="margin-top:15px;">
               <div class="col-lg-3">
                   <div class=" table-form-inp">
              <label for="s_pre_address">Address :</label>
              <textarea name="s_pre_address" id="s_pre_address" class="form-control"><?php echo $s_pre_address; ?></textarea>           
            </div>
               </div>
               <div class="col-lg-3">
                      <div class=" table-form-inp">
              <label for="s_doj"><span style="color: red;">*</span>DOJ :</label>
              <input type="date" name="s_doj" id="s_doj" value="<?php echo $s_doj; ?>" class="form-control" required/>
            </div>
               </div>
               <div class="col-lg-3">
                    <div class=" table-form-inp " >
              <label for="s_salary"><span style="color: red;">*</span>Salary :</label>
              <input type="text" name="s_salary" id="s_salary" value="<?php echo $s_salary; ?>" class="form-control" required/>
            </div>
               </div>
               <div class="col-lg-3">
                  <div class=" table-form-inp" >
              <label for="s_status">Status :</label>
              <select class="form-control"name="s_status" id="s_status">
                <option <?php if(gw_num($s_status) == 1) { echo "selected"; } ?> value='1'>Active</option>
                <option <?php if(gw_num($s_status) == 2) { echo "selected"; } ?> value='2'>Deactive</option>              
              </select>          
            </div>
               </div>
               
               
           </div>
            <div class=" table-form-inp gj_mainten_staff_only" style="display: none;">
              <label for="role_id">Assign Complex :</label>
              <select class="form-control" name="assign_complex[]" id="assign_complex" multiple>
                <?php  $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
                while($row_cpomplex = mysql_fetch_array($result_complex)){
                  if($assign_complex) {
                    if(gw_in_array($row_cpomplex['bldid'], $assign_complex)) {
                      echo '<option selected value="'.$row_cpomplex['bldid'].'">'.$row_cpomplex['name'].'</option>';
                    } else {
                      echo '<option value="'.$row_cpomplex['bldid'].'">'.$row_cpomplex['name'].'</option>';
                    }
                  } else {
                    echo '<option value="'.$row_cpomplex['bldid'].'">'.$row_cpomplex['name'].'</option>';
                  } 
                } ?>
              </select>    

              <p class="gj_note">Note : Press CTRL + select to Choose Multiple</p>      
            </div>
            
            <div class="row" style="margin-top:15px;">
                <div class="col-lg-3">
                      <div class=" table-form-inp">
              <label for="Prsnttxtarea">Upload Image :</label>
              <img class="form-control" src="<?php echo $image_emp; ?>" style="height:100px;width:100px;" id="output"/>
              <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>" />
              <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
              <input type="file" name="uploaded_file" onchange="loadFile(event)" />
              </span> </div>
                </div>
                <div class="col-lg-3">
                       <div class=" table-form-inp" >
              <label for="Prsnttxtarea">Address Proof :</label>
              <img class="form-control" src="<?php echo $sap_image_emp; ?>" style="height:100px;width:100px;" id="output_sap"/>
              <input type="hidden" name="sap_img_exist" value="<?php echo $sap_img_track; ?>" />

              <span class="btn btn-file btn btn-primary">upload Proof
              <input type="file" name="s_addr_proof" onchange="loadFile_sap(event)" />
              </span> </div>

                </div>
            </div>
           
            



            
            <div class=" buttonrightclass" style="width:100%; difplay:flex; justify-content:flex-end;">
              <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              &nbsp;
              <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>house_keeping/house_keeping_staff.php';" name="btnReset" id="btnReset" value="Reset" class="table-form-reset-btn ggis ouis ppp"/>
            </div>
          </div>
          <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
        </form>
        
        <!-- /.box-body -->
        

        <!-- /.row -->
      </div>
      <!-- /.box -->
    </div>
  </div>
</section>
<!-- /.row -->

    <!-- Main content -->
      <section class="content">
        <?php
          $delinfo = 'none';
          $addinfo = 'none';
          $msg = "";
          if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
            if(gw_num($_SESSION['login_type']) != 5) {
              $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'House Keeping Staff Users'",$link);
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


            $sqlx= "DELETE FROM staff WHERE staff_id=".$_GET['delid'];
            mysql_query($sqlx,$link); 

            $delinfo = 'block';
          }

          if(isset($_GET['m']) && $_GET['m'] == 'add'){
            $addinfo = 'block';
            $msg = "Added Staff Information Successfully";
          }
          if(isset($_GET['m']) && $_GET['m'] == 'up'){
            $addinfo = 'block';
            $msg = "Updated Staff Information Successfully";
          }
        ?>
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
            Deleted Staff Information Successfully. </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">House Keeping Staff Users List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body bdr-0 input-main bdr-table dt-none  " style="margin-top:20px; ">
              <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                  <tr>
                    <th>Name</th>
                    <!-- <th>Email</th> -->
                    <th>Contact</th>
                    <th>Role</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $msf_qry = '';
                  if(gw_num($_SESSION['login_type']) == 10) {
                    if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
                      $msf_qry=" AND a.staff_id=".$_SESSION['objLogin']['user_id'];
                    }
                  }
               
                  $result = mysql_query("SELECT * from staff a Where a.role_id=10".$msf_qry." and a.user_id = ".$_SESSION['objLogin']['user_id']." order by a.staff_id DESC",$link);
                  while($row = mysql_fetch_array($result)){
                    $phpdate = gw_strtotime( $row['created_at'] );
                    $date = gw_date( 'd/m/Y H:i:s', $phpdate);

                    $role_name = '------';

                    $rl_result = mysql_query("SELECT * FROM roles WHERE role_id =".$row['role_id'],$link);
                    if($rl_row = mysql_fetch_array($rl_result)){ 
                      $role_name = $rl_row['role_name'];
                    }
                   
                  ?>
                  <tr>
                    <td><?php echo $row['s_name']; ?></td>
                    <!-- <td><?php echo $row['s_email']; ?></td> -->
                    <td><?php echo $row['s_contact']; ?></td>
                    <td><?php echo $role_name; ?></td>
                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>house_keeping/house_keeping_staff.php?spid=<?php echo $row['staff_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteAdmin(<?php echo $row['staff_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                      <a class="btn btn-warning" style="padding:top-8px;"  href="<?php echo WEB_URL;?>complaints/index.php?utype=hk&uid=<?php echo $row['staff_id']; ?>" data-original-title="Reports">Complaints</a>
                    </td>
                  </tr>
                  <?php } mysql_close($link); ?>
                </tbody>
                <!--<tfoot>-->
                <!--  <tr>-->
                <!--    <th>Name</th>-->
                    <!-- <th>Email</th> -->
                <!--    <th>Contact</th>-->
                <!--    <th>Role</th>-->
                <!--    <th>Action</th>-->
                <!--  </tr>-->
                <!--</tfoot>-->
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>

<script type="text/javascript">
  function deleteAdmin(Id){
    var iAnswer = confirm("Are you sure you want to delete this Developer it will affect all related entities ?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL;?>house_keeping/house_keeping_staff.php?delid=' + Id;
    }
  }

  var loadFile_sap = function(event) {
    var output = document.getElementById('output_sap');
    output.src = URL.createObjectURL(event.target.files[0]);
  };

  if($('#role_id').val() == 12) {
    $('.gj_mainten_staff_only').slideDown();
  } else {
    $('.gj_mainten_staff_only').slideUp();
  }

  $(document).on('change', '#role_id', function(e){
      if($('#role_id').val() == 12) {
        $('.gj_mainten_staff_only').slideDown();
      } else {
        $('.gj_mainten_staff_only').slideUp();
      }
  });
  </script>
<?php include('../footer.php'); ?>