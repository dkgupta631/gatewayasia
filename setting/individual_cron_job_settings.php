<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Individual Cron Job Settings'",$link);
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

  $msg = '';
  $message='';
  $role_id ='';
  $role_user ='';
  $role_email ='';
  $reports ='';
  $is_active ='';
  $ind_setting_id=0;

  $button_text = "Save Information";
  $form_url = WEB_URL . "setting/individual_cron_job_settings.php";
  $form_url_cron = WEB_URL . "setting/individual_cron_job_settings.php?sett=1";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $hval = 0;
  if(isset($_POST['role_user'])){
    if(isset($_POST['reports']) && gw_count($_POST['reports']) != 0){ 
      $_POST['reports'] = json_encode($_POST['reports']);
    }
    
    if($_POST['hdnSpid'] == '0'){   
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Individual Cron Job Settings'",$link);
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

      $sql="INSERT INTO `individual_cron_job_settings`(`role_id`,`role_user`,`reports`,`is_active`) VALUES ('$_POST[role_id]','$_POST[role_user]','$_POST[reports]','$_POST[is_active]')"; 
      mysql_query($sql, $link);
      mysql_close($link);
      $url = WEB_URL . 'setting/individual_cron_job_settings.php?m=add';
      header("Location: $url");
    } else{  
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Individual Cron Job Settings'",$link);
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
      
      /*$image_url = '';
      if((!empty($_FILES["uploaded_file"])) && ($_FILES['uploaded_file']['error'] == 0)) {
        $image_url = uploadImage();
      } else {
        if(isset($_POST['img_exist']) && $_POST['img_exist']) {
          $image_url = $_POST['img_exist'];
        }
      }*/
       // '".$image_url."'
      $sql_update="UPDATE `individual_cron_job_settings` set role_id = '".$_POST['role_id']."', role_user = '".$_POST['role_user']."', reports = '".$_POST['reports']."', is_active = '".$_POST['is_active']."' where ind_setting_id= '" . (int)$_POST['hdnSpid'] . "'"; 
      mysql_query($sql_update, $link);
      mysql_close($link);
        $url = WEB_URL . 'setting/individual_cron_job_settings.php?m=up';
        header("Location: $url");
      /*echo "<script>alert('Update Successfully');</script>";*/
    }
  }
  
  if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result = mysql_query("SELECT * from individual_cron_job_settings a where a.ind_setting_id= '" . (int)$_GET['spid'] . "'",$link);
    
    if($row = mysql_fetch_array($result)){
      $role_id=$row['role_id'];
      $role_user=$row['role_user'];
      $role_email=$row['role_email'];
      $reports=$row['reports'];
      $is_active=$row['is_active'];
      $ind_setting_id=$row['ind_setting_id'];
      
      
      
      //$bname = $row['branch_name'];
      $button_text = "Update Information";
      $form_url = WEB_URL . "setting/individual_cron_job_settings.php?id=".$_GET['spid'];
      $hval = $row['ind_setting_id'];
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

$all_reports = array('Visitors Reports', 'Asset Reports', 'Unit Status Reports', 'Contract Expiry Reports', 'Unit History Reports', 'Unit Maintenance Reports', 'Occupancy Reports', 'Collection Reports', 'Over Due Reports', 'Revenue Reports', 'Deposit Reports', 'Employee Target Reports', 'Contract Reports', 'Revenue Contract Reports', 'Invoice Detail Reports', 'Collection Summary Reports', 'Invoice Reports', 'Deposit Collection Report', 'Occupancy History Report', 'Invoice Summary Reports', 'Deposit Summary Reports', 'Financial Reports', 'Access Reports', 'Notification Reports', 'Agency Commision Reports', 'Occupancy View');
?>
<!-- Content Header (Page header) -->
<style type="text/css">
        .top-buffer {
            margin-top: 100px;
        }
        .bottom-buffer {
            margin-bottom: 50px;
        }

        .button {
            display: block;
            width: 85px;
            height: 20px;
            background: #4E9CAF;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }


    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 18px;
    }

    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 15px;
      width: 15px;
      left: 4px;
      bottom: 2px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }

    .sr_head_item{
      margin-top: 50px;
    }
    .dashboard-back-btn-bx{
    width: 70px;
    height: 40px;
    padding:2px;
    display: flex;
    justify-content: center;
    align-items: center;

}
.dashboard-back-btn-bx a{
    width: 55%;
    height: 100% !important;
    border-radius: 50%;
    background-color: #cb4d4d;
    color: #fff;
    text-decoration: none;
    display: flex;
    justify-content: center;
    align-items: center;

}
.input-main{
padding: 20px;
border-radius: 5px;
background-color: rgb(50, 85, 128);
border: 2px solid #fff;


}
.dash-inp-bx input{
    border-radius: unset;
}
.dash-inp-bx label{
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #fff;
}
.dash-inp-bx span{
    background:#ff !important;
}
.dash-upload-img-bx{
    height: 210px;
    width: 170px;
    background: #fff;
    padding: 5px;
}
.dash-upload-img-bx img{
    width: 100%;
    height: 80%;
    object-fit: cover;
}
#file-input {
    display: none;
  }

  #file-input-label {
    background:#375d6e;
  border-radius: 6px;
  border: none;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  font-size: 100%;
  height: 37px;
  line-height: 1.15;
  margin: 8px 0 0;
  outline: none;
  overflow: hidden;
  padding: 0 25px;
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  }
  .dash-upload-btn-bx{
    /* width: 200px; */
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
  }
  .dash-upload-btn-bx-btn{
    border: none !important;
    outline: none !important;
    padding:8px 15px !important;
    background: rgb(62 97 140) !important;
    color: #fff !important;
    border-radius: 2px !important;
    font-weight: 600 !important;
  } 
 .anemayanz span.gj_sel_reps_span  {
    width: 32%;
    display: inline-block;
    padding: 12px 20px 0px 0px;
    background: #fff !important;
    margin: 0px 10px 15px 0px;
    border: 1px solid #d2d6de;
    font-size:13px ;
    color:#222;
    font-weight:500;
    border-radius:5px;
}
  .bdr-0{
      border:none !important;
  }
  .rw-dsh-upld{
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap:wrap;
      gap:10px;
      padding:20px;
  }
  .sub-btn{
       border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #cb4d4d !important;
    color: #fff !important;
    font-weight: 600;
    border-radius: 5px !important;
  }
  .tble-cstm tr th{
    background-color: rgb(62 97 140) ;
    color: #fff;
  }
  .table-header{
    width: 100%;
    height: 100px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 2px solid rgb(62 97 140);
    background-color: rgb(62 97 140));
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 10px;
  }
  .table-btn-grp button{
    border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #fff;
    color: rgb(50, 85, 128);
    font-weight: 600;
    border-radius: 5px;
    margin-left: 10px;
  }
  .table-search{
    display: flex;
    justify-content: center;
    align-items: center;
    
  }
  .table-search input{
    border-radius: 20px;
  }
  .table-search label{
    font-size: 13px ;
    font-weight: 700;
    margin-right:10px;
    color: #fff;
  }
      div.dt-buttons {
    position: relative;
    float: left;
    margin: 30px 0;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    margin: 30px 0;
}
    </style>

<section class="content-header">
  <h1 style="margin-left:40px;"> Individual Cron Job Settings </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">Individual Cron Job Settings</li>
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php" data-original-title="Back"><i class="fa fa-reply"></i></a> 
  </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title" >Individual Cron Job Settings</h3>
      </div>

      <span style="color: red;">
        <?php echo $msg; ?>
      </span>

      <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" style="padding:5px 25px;">
        <div class="box-body bdr-0 input-main dash-inp-bx ">
          <div class="form-group">
            <label for="role_id"><span style="color: red;">*</span>Select Role :</label>
            <select class="form-control gj_role_id" name="role_id" id="role_id" required style="box-shadow:none !important; border-radius:2px !important ;">
                <option value=''>---Select Role---</option>
                <?php 
                  $role_result_page = mysql_query("SELECT * FROM roles WHERE role_id<>5 order by role_id ASC" );
                    while($row_role = mysql_fetch_array($role_result_page)){
                      if(gw_eq($row_role['role_id'] , $role_id)) {
                        echo '<option selected value="'.$row_role['role_id'].'">'.$row_role['role_name'].'</option>';
                      } else {
                        echo '<option value="'.$row_role['role_id'].'">'.$row_role['role_name'].'</option>';
                      }
                    } 
                ?>
            </select>          
          </div>

          <div class="form-group">
            <label for="role_user"><span style="color: red;">*</span>Select User :</label>
            <select class="form-control gj_role_user" name="role_user" id="role_user" required style="box-shadow:none !important; border-radius:2px !important ;">
                <option value=''>---Select User---</option>
                
            </select> 

            <input type="hidden" name="hdn_role_user" value="<?php echo $role_user; ?>" class="gj_hdn_role_user">

            <input type="hidden" name="role_email" value="<?php echo $role_email; ?>" id="role_email" class="form-control" placeholder="Enter Email" required/>           
          </div>

          <div class="form-group">
            <label for="is_active"><span style="color: red;">*</span>Status :</label>
            
            <select class="form-control gj_is_active" name="is_active" id="is_active" required style="box-shadow:none !important; border-radius:2px !important ;">
                <option <?php if(gw_num($is_active) == 1) { echo "selected"; } ?> value="1">Active</option>
                <option <?php if(gw_num($is_active) == 2) { echo "selected"; } ?> value="2">Deactive</option>
            </select>      
          </div>

          <div class="form-group  widh100">
            <label for="reports"><span style="color: red;">*</span>Reports :</label>
            
            <div class="anemayanz"> 
            <?php  
              if(isset($all_reports) && gw_count($all_reports) != 0) {
                foreach ($all_reports as $key => $value) { 
                  if ($reports) { 
                    $reps = json_decode($reports, true);
                    if(gw_in_array($value, $reps)) { ?>
                      <span class="gj_sel_reps_span">
                        <input type="checkbox" checked name="reports[]" class="gj_reports" value="<?php echo $value; ?>"> <?php echo $value; ?>
                      </span>
                    <?php } else { ?>
                      <span class="gj_sel_reps_span">
                        <input type="checkbox" name="reports[]" class="gj_reports" value="<?php echo $value; ?>"> <?php echo $value; ?>
                      </span>
                    <?php }
                  } else { ?>
                    <span class="gj_sel_reps_span">
                      <input type="checkbox" name="reports[]" class="gj_reports" value="<?php echo $value; ?>"> <?php echo $value; ?>
                    </span>
                  <?php }
                }
              }
            ?>  
            
            </div>
            
          </div>

          <div class=" buttonrightclass">
            <input type="submit" name="submit" class="sub-btn  ouis ppp" value="Submit"/>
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
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Individual Cron Job Settings'",$link);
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
       $sqlx= "DELETE FROM `individual_cron_job_settings` WHERE ind_setting_id = ".$_GET['delid'];
       mysql_query($sqlx,$link); 
       $delinfo = 'block';

    //   $sqlx= "DELETE t1,t2,t3,t4
    // FROM tbl_add_admin t1
    // INNER JOIN tbl_add_building_info t2 ON t1.biller_id = t2.ownername
    // INNER JOIN tbl_building_floor t3 ON t2.bldid = t3.building_id
    // INNER JOIN tbl_add_unit t4 ON t3.building_floor_id = t4.building_floor_id
    // WHERE t1.biller_id=".$_GET['delid'];

    // $sqlx= "DELETE FROM biller WHERE biller_id=".$_GET['delid'];

    // mysql_query($sqlx,$link); 
    $delinfo = 'block';

  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Cron Job Information Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Cron Job Information Successfully";
}
?>
      <!-- Main content -->
      <section class="content">
      <!-- Full Width boxes (Stat box) -->
      <div class="row">
        <div class="col-xs-12">
          <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
            Deleted Report Mails Information Successfully. </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">Mailer List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body bdr-0 " >
              <table class="table sakotable table-bordered table-striped dt-responsive tble-cstm" >
                <thead>
                  <tr>
                    <th>Sl.no</th>
                    <th>Role</th>
                    <th>Employee</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    $ii = 1;
                    $result = mysql_query("SELECT * from individual_cron_job_settings a  order by a.ind_setting_id DESC",$link);
                    while($row = mysql_fetch_array($result)){
                        $role_name = '------';
                        $employee = '------';

                        $roles_qry = mysql_query("SELECT * from roles a WHERE a.role_id=".$row['role_id'],$link);
                        $roles_qry =  mysql_fetch_array($roles_qry);

                        if($roles_qry && $roles_qry['role_name']) {
                          $role_name = $roles_qry['role_name'];
                        }

                        if(gw_num($row['role_id']) == 1) {
                          $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name FROM tbl_add_admin WHERE aid=".$row['role_user'],$link);
                        } else if(gw_num($row['role_id']) == 2) {
                          $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name FROM tbl_add_owner WHERE ownid=".$row['role_user'],$link);
                        } else if(gw_num($row['role_id']) == 3) {
                          $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name FROM tbl_add_employee WHERE eid=".$row['role_user'],$link);
                        } else if(gw_num($row['role_id']) == 4) {
                          $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name FROM tbl_add_rent WHERE rid=".$row['role_user'],$link);
                        }

                        if($res = mysql_fetch_array($qry)) {
                          $employee = $res['u_name'];
                        }
                        ?>
                  <tr>
                    <td><?php echo $ii; ?></td>
                    <td><?php echo $role_name; ?></td>
                    <td><?php echo $employee; ?></td>
                    <td>
                      <?php  
                        if(gw_num($row['is_active']) == 1) {
                          echo "Active";
                        } else {
                          echo "Deactive";
                        }
                      ?>                        
                    </td>

                    <td>
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>setting/individual_cron_job_settings.php?spid=<?php echo $row['ind_setting_id']; ?>" data-original-title="View"><i class="fa fa-eye"></i></a>
                       <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteIndCronJob(<?php echo $row['ind_setting_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                    </td>
                  </tr>
                  <?php 
                  $ii = gw_num($ii) + 1;
                } mysql_close($link); ?>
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
  function deleteIndCronJob(Id){
    var iAnswer = confirm("Are you sure you want to delete this setting it will affect all related entities ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>setting/individual_cron_job_settings.php?delid=' + Id;
  }
  }
  </script>

  <script type="text/javascript">
  $(document).ready(function(){
    /*$('body').on('change', '.gj_role_user', function(){
      if($("option:selected", this).text()) {
        $('.gj_role_email').val($("option:selected", this).text());
      }
    });*/
  });
</script>
<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_summer').summernote({
          placeholder: 'Enter Message',
          tabsize: 2,
          height: 200
        });
    });
</script>

 <script type="text/javascript">
  $(".gj_role_id").change(function () {
    var ust = $(this).val();
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."ajax/ajax_select_role_to_user.php"; ?>',
      

      data: {ust:ust,type:'getuser'},
      success: function(data){
        if(data){
            $('.gj_role_user').html(data);
        }else{
          
        }
      },
     
    });
  });

  if($('.gj_role_id').val() && $('.gj_hdn_role_user').val()) {
    var ust = $('.gj_role_id').val();
    var role = $('.gj_hdn_role_user').val();
    $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."ajax/ajax_select_role_to_user.php"; ?>',
      

      data: {ust:ust,role:role,type:'getuser'},
      success: function(data){
        if(data){
            $('.gj_role_user').html(data);
        }else{
            $('.gj_role_user').html('');
        }
      },
     
    });
  }
</script>