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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contractor'",$link);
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

  $contractor_id ='';
  $contractor_code ='';
  $contractor_name ='';
  $contractor_company ='';
  $contractor_address ='';
  $contractor_state ='';
  $contractor_country ='';
  $contractor_tel ='';
  $contractor_mobile ='';
  $contractor_doc_1 ='';
  $contractor_doc_2 ='';
  $contractor_doc_3 ='';
  $contractor_status =1;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "construction/contractor_list.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $contractor_doc_1_emp = WEB_URL . 'img/no_image.jpg';
  $contractor_doc_2_emp = WEB_URL . 'img/no_image.jpg';
  $contractor_doc_3_emp = WEB_URL . 'img/no_image.jpg';
  $img_track = '';
  $contractor_doc_1_track = '';
  $contractor_doc_2_track = '';
  $contractor_doc_3_track = '';

  $last_pstg_id ='';

  $res_n_code = mysql_query("SELECT * FROM contractor_table ORDER BY contractor_id DESC LIMIT 1",$link);
  $n_code = mysql_fetch_array($res_n_code);
  
  $year = gw_date('Y');
  $max_id = "001";
  $max_st = "COTR/";
  $max_st = $max_st.$year.'-';
  if($n_code) {
      $max = $n_code['contractor_code'];
      // echo $max;
      if(($max)) {
          $max_no = gw_substr($max, 10);
          $max_y = gw_substr($max, 5);
          $max_yr = gw_explode('-', $max_y);

          if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
            $increment = (int)$max_no + 1;
            $contractor_code = $max_st.sprintf("%03d", $increment);
          } else {
              $contractor_code = $max_st.$max_id;
          }
      } else {
          $contractor_code = $max_st.$max_id;
      }
  } else {
      $contractor_code = $max_st.$max_id;
  }

  $chk_con_id_res = mysql_query("SELECT * FROM contractor_table WHERE contractor_code='$contractor_code'",$link);
  if($chk_con_id_row = mysql_fetch_array($chk_con_id_res)) {
    if($n_code) {
      $clast_pstg_id = $n_code['contractor_id'];

      $max = $n_code['contractor_code'];
      // echo $max;
      if(($max)) {
          $max_no = gw_substr($max, 10);
          $max_y = gw_substr($max, 5);
          $max_yr = gw_explode('-', $max_y);

          if(isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
            $increment = (int)$clast_pstg_id + 1;
            $contractor_code = $max_st.sprintf("%03d", $increment);
          } else {
            $contractor_code = $max_st.$max_id;
          }
      } else {
          $contractor_code = $max_st.$max_id;
      }
    }
  }

if(isset($_POST['contractor_name'])){
    if(isset($_POST['contractor_status']) && $_POST['contractor_status']) {} else {
      $_POST['contractor_status'] = 1;
    }

    if((!empty($_FILES["contractor_doc_1"])) && (gw_num($_FILES['contractor_doc_1']['error']) == 0)) {
      $filename = basename($_FILES['contractor_doc_1']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["contractor_doc_1"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["contractor_doc_1"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $contractor_doc_1 = $newfilename;
      /*if(($ext == "jpg" && $_FILES["contractor_doc_1"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["contractor_doc_1"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["contractor_doc_1"]["type"] == 'image/gif')){   
      }*/
    }

    if((!empty($_FILES["contractor_doc_2"])) && (gw_num($_FILES['contractor_doc_2']['error']) == 0)) {
      $filename = basename($_FILES['contractor_doc_2']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["contractor_doc_2"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["contractor_doc_2"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $contractor_doc_2 = $newfilename;
    }

    if((!empty($_FILES["contractor_doc_3"])) && (gw_num($_FILES['contractor_doc_3']['error']) == 0)) {
      $filename = basename($_FILES['contractor_doc_3']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      
      $temp = gw_explode(".",$_FILES["contractor_doc_3"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
      move_uploaded_file($_FILES["contractor_doc_3"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
      $contractor_doc_3 = $newfilename;
    }

    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contractor'",$link);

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
      
      $sql="INSERT INTO `contractor_table`(`user_id`, `contractor_code`, `contractor_name`, `contractor_company`, `contractor_address`, `contractor_state`, `contractor_country`, `contractor_tel`, `contractor_mobile`, `contractor_doc_1`, `contractor_doc_2`, `contractor_doc_3`, `contractor_status`) VALUES ('$user_id','$contractor_code', '$_POST[contractor_name]', '$_POST[contractor_company]', '$_POST[contractor_address]', '$_POST[contractor_state]', '$_POST[contractor_country]', '$_POST[contractor_tel]', '$_POST[contractor_mobile]', '$contractor_doc_1', '$contractor_doc_2', '$contractor_doc_3', '$_POST[contractor_status]')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
      $url = WEB_URL . 'construction/contractor_list.php?m=add';
      header("Location: $url");
      echo "<script>window.location.href='".$url."';</script>";
      exit;
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contractor'",$link);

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

      $sql_update="UPDATE `contractor_table` set contractor_name = '$_POST[contractor_name]', contractor_company = '$_POST[contractor_company]', contractor_address = '$_POST[contractor_address]', contractor_state = '$_POST[contractor_state]', contractor_country = '$_POST[contractor_country]', contractor_tel = '$_POST[contractor_tel]', contractor_mobile = '$_POST[contractor_mobile]', contractor_status = '$_POST[contractor_status]' where contractor_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);

      if($contractor_doc_1) {
        $sql_update_d1="UPDATE `contractor_table` set contractor_doc_1 = '$contractor_doc_1' where contractor_id= '" . (int)$_POST['hdnSpid'] . "'";  
        mysql_query($sql_update_d1, $link);
      }

      if($contractor_doc_2) {
        $sql_update_d2="UPDATE `contractor_table` set contractor_doc_2 = '$contractor_doc_2' where contractor_id= '" . (int)$_POST['hdnSpid'] . "'";  
        mysql_query($sql_update_d2, $link);
      }

      if($contractor_doc_3) {
        $sql_update_d3="UPDATE `contractor_table` set contractor_doc_3 = '$contractor_doc_3' where contractor_id= '" . (int)$_POST['hdnSpid'] . "'";  
        mysql_query($sql_update_d3, $link);
      }

      mysql_close($link);
      $url = WEB_URL . 'construction/contractor_list.php?m=up';
      header("Location: $url");
      /*echo "<script>alert('Update Successfully');</script>";*/
      echo "<script>window.location.href='".$url."';</script>";
      exit;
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
    $result_location = mysql_query("SELECT * FROM contractor_table where contractor_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $contractor_code = $row['contractor_code'];
      $contractor_name = $row['contractor_name'];
      $contractor_company = $row['contractor_company'];
      $contractor_address = $row['contractor_address'];
      $contractor_state = $row['contractor_state'];
      $contractor_country = $row['contractor_country'];
      $contractor_tel = $row['contractor_tel'];
      $contractor_mobile = $row['contractor_mobile'];
      $contractor_doc_1 = $row['contractor_doc_1'];
      $contractor_doc_2 = $row['contractor_doc_2'];
      $contractor_doc_3 = $row['contractor_doc_3'];
      $contractor_status = $row['contractor_status'];
      $button_text = "Update";
      $form_url = WEB_URL . "construction/contractor_list.php?id=".$_GET['spid'];
      $hval = $row['contractor_id'];

      if($row['contractor_doc_1'] != ''){
        $contractor_doc_1_emp = WEB_URL . 'img/upload/' . $row['contractor_doc_1'];
        $contractor_doc_1_track = $row['contractor_doc_1'];
      }

      if($row['contractor_doc_2'] != ''){
        $contractor_doc_2_emp = WEB_URL . 'img/upload/' . $row['contractor_doc_2'];
        $contractor_doc_2_track = $row['contractor_doc_2'];
      }

      if($row['contractor_doc_3'] != ''){
        $contractor_doc_3_emp = WEB_URL . 'img/upload/' . $row['contractor_doc_3'];
        $contractor_doc_3_track = $row['contractor_doc_3'];
      }
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Contractor List</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Contractor</li>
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
        <div class="box-body bdr-0 input-main bdr-table dt-none margin-top-50 " >
            
            
            <div class="row">
                <div class="col-lg-3">
                    <div class=" table-form-inp">
            <label for="contractor_name">Name :</label>
            <input type="text" name="contractor_name" value="<?php echo $contractor_name;?>" id="contractor_name" class="form-control" required/>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class=" table-form-inp">
            <label for="contractor_company">Company :</label>
            <input type="text" name="contractor_company" value="<?php echo $contractor_company;?>" id="contractor_company" class="form-control" required/>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class=" table-form-inp">
            <label for="contractor_address">Address :</label>
            <textarea id="contractor_address" name="contractor_address" class="form-control" required><?php echo $contractor_address; ?></textarea>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class=" table-form-inp">
            <label for="contractor_state">State / Provine :</label>
            <input type="text" name="contractor_state" value="<?php echo $contractor_state;?>" id="contractor_state" class="form-control" required/>
          </div>
                </div>
            </div>
            
            
            
            <div class="row" style="margin-top:15px;">
                <div class="col-lg-3">
                    <div class=" table-form-inp">
            <label for="contractor_country">Country :</label>
            <input type="text" name="contractor_country" value="<?php echo $contractor_country;?>" id="contractor_country" class="form-control" required/>
          </div>
                </div>
                <div class="col-lg-3">
                     <div class=" table-form-inp">
            <label for="contractor_tel">Telephone No :</label>
            <input type="text" name="contractor_tel" value="<?php echo $contractor_tel;?>" id="contractor_tel" class="form-control" required/>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class=" table-form-inp">
            <label for="contractor_mobile">Mobile No :</label>
            <input type="text" name="contractor_mobile" value="<?php echo $contractor_mobile;?>" id="contractor_mobile" class="form-control" required/>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class=" table-form-inp">
            <label for="contractor_status">Status :</label>
            <select class="form-control"name="contractor_status" id="contractor_status">
              <option <?php if(gw_num($contractor_status) == 1) { echo "selected"; } ?> value='1'>Active</option>
              <option <?php if(gw_num($contractor_status) == 2) { echo "selected"; } ?> value='2'>Deactive</option>              
            </select>          
          </div>
                </div>
            </div>
            <div class="row" style="margin-top:15px;">
                <div class="col-lg-2">
                    <div class=" table-form-inp">
                        <label for="contractor_doc_1">Attach Document 1 :</label>
                        <img class="form-control" src="<?php echo $contractor_doc_1_emp; ?>"
                             style="height:100px;width:130px;" id="contractor_doc_1"/>
                        <input type="hidden" name="contractor_doc_1_exist"
                               value="<?php echo $contractor_doc_1_track; ?>"/>
                        <span class="btn btn-file btn btn-primary">Upload Document
              <input type="file" name="contractor_doc_1" onchange="loadFile_doc(event, 'contractor_doc_1')"/>
              </span>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class=" table-form-inp">
                        <label for="contractor_doc_2">Attach Document 2 :</label>
                        <img class="form-control" src="<?php echo $contractor_doc_2_emp; ?>"
                             style="height:100px;width:130px;" id="contractor_doc_2"/>
                        <input type="hidden" name="contractor_doc_2_exist"
                               value="<?php echo $contractor_doc_2_track; ?>"/>

                        <span class="btn btn-file btn btn-primary" >Upload Document
              <input type="file" name="contractor_doc_2" onchange="loadFile_doc(event, 'contractor_doc_2')"/>
              </span>
                    </div>
                </div>
                <div class="col-lg-2">
                      <div class=" table-form-inp">
                        <label for="contractor_doc_3">Attach Document 3 :</label>
                        <img class="form-control" src="<?php echo $contractor_doc_3_emp; ?>"
                             style="height:100px;width:130px;" id="contractor_doc_3"/>
                        <input type="hidden" name="contractor_doc_3_exist"
                               value="<?php echo $contractor_doc_3_track; ?>"/>

                        <span class="btn btn-file btn btn-primary">Upload Document
              <input type="file" name="contractor_doc_3" onchange="loadFile_doc(event, 'contractor_doc_3')"/>
              </span>
                    </div>
                </div>
               <div class="clearfix"></div>
            </div>
            
            
            
            
          <div class="row">
              <div class=" fars " style="display:flex; justify-content:flex-start; align-items:center;">
                  <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/> &nbsp;
                  <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>construction/contractor_list.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
              </div>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contractor'",$link);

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

    $sqlx= "DELETE FROM `contractor_table` WHERE contractor_id = ".$_GET['delid'];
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
                    <th>Name</th>
                    <th>Company</th>
                    <th>Address</th>
                    <th>Telephone</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    if(gw_num($role_qu['role_id']) == 15){  
                    $result = mysql_query("SELECT contractor_table.* FROM contractor_table where contractor_table.user_id='$user_id' order by contractor_table.contractor_id ASC ",$link);
                    }else{
                    $result = mysql_query("SELECT contractor_table.* FROM contractor_table order by contractor_table.contractor_id ASC ",$link);    
                    }
                    while($row = mysql_fetch_array($result)){?>
                  <tr>
                    <td><?php echo $row['contractor_name']; ?></td>
                    <td><?php echo $row['contractor_company']; ?></td>
                    <td><?php echo $row['contractor_address']; ?></td>
                    <td><?php echo $row['contractor_tel']; ?></td>
                    <td>
                      <?php  
                      if(gw_num($row['contractor_status']) == 1) {
                        echo "Active";
                      } else {
                        echo "Deactive";
                      }
                      ?>
                    </td>

                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>construction/contractor_list.php?spid=<?php echo $row['contractor_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteModule(<?php echo $row['contractor_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>                      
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
      window.location = '<?php echo WEB_URL;?>construction/contractor_list.php?delid=' + Id;
    }
  }

  var loadFile_doc = function(event, id) {
    var output = document.getElementById(id);
    output.src = URL.createObjectURL(event.target.files[0]);
  };
  </script>

<?php include('../footer.php'); ?>
