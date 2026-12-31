<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

// $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Public Holidays'",$link);
// if($_SESSION['login_type'] != 5) {
//   if($accs_row = mysql_fetch_array($accs_qry)){
//     // print_r($accs_row);die();
//     if($accs_row['list'] == 1) {      
//     } else {
//       header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//     }
//   } else {
//     header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//   }
// }


  $pub_holid_id ='';
  $pub_day ='';
  $pub_date = gw_date('Y-m-d');
  $pub_title = '';
  $pub_active=1;
  $button_text = "Save Information";
  $form_url = WEB_URL . "setting/public_holidays.php";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $hval = 0;
  if(isset($_POST['pub_day'])){
    if(isset($_POST['pub_date']) && $_POST['pub_date']){ } else {
      $_POST['pub_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['pub_active']) && $_POST['pub_active']){ } else {
      $_POST['pub_active'] = 1;
    }

    if($_POST['hdnSpid'] == '0'){   
    //   if($_SESSION['login_type'] != 5) {
    //     $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Public Holidays'",$link);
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

      // $image_url = uploadImage();

      //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
      $sql="INSERT INTO `public_holidays`(`pub_day`,`pub_date`,`pub_title`,`pub_active`) VALUES ('$_POST[pub_day]','$_POST[pub_date]','$_POST[pub_title]','$_POST[pub_active]')"; 
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'setting/public_holidays.php?m=add');
    } else{  
    //   if($_SESSION['login_type'] != 5) {
    //     $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Public Holidays'",$link);
    //     if($accs_row = mysql_fetch_array($accs_qry)){
    //       // print_r($accs_row);die();
    //       if($accs_row['edit'] == 1) {      
    //       } else {
    //           redirectTo(WEB_URL . "dashboard.php?ad=acd");
    //       }
    //     } else {
    //         redirectTo(WEB_URL . "dashboard.php?ad=acd");
    //     }
    //   } 
      
      /*$image_url = '';
      if((!empty($_FILES["uploaded_file"])) && ($_FILES['uploaded_file']['error'] == 0)) {
        $image_url = uploadImage();
      } else {
        if(isset($_POST['img_exist']) && $_POST['img_exist']) {
          $image_url = $_POST['img_exist'];
        }
      }*/
      //  $branch = implode(',',$_POST['ddlBranch']);
      // '".$image_url."'
      $sql_update="UPDATE `public_holidays` set pub_day = '".$_POST['pub_day']."',pub_date = '".$_POST['pub_date']."',pub_title = '".$_POST['pub_title']."',pub_active = '".$_POST['pub_active']."' WHERE pub_holid_id= '" . (int)$_POST['hdnSpid'] . "'"; 
      mysql_query($sql_update, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'setting/public_holidays.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }
  }
  
  if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result = mysql_query("SELECT * from public_holidays a where a.pub_holid_id= '" . (int)$_GET['spid'] . "'",$link);
    
    if($row = mysql_fetch_array($result)){
      $pub_day = $row['pub_day'];
      $pub_date = $row['pub_date'];
      $pub_title = $row['pub_title'];
      $pub_active=$row['pub_active'];
      $pub_holid_id=$row['pub_holid_id'];
      
      $button_text = "Update Information";
      $form_url = WEB_URL . "setting/public_holidays.php?id=".$_GET['spid'];
      $hval = $row['pub_holid_id'];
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

<section class="content-header">
  <h1> Public Holidays Setup </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">Public Holidays Setup</li>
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
        <h3 class="box-title">Public Holidays Setup Form</h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50" >
            
            <div class="row">
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="pub_day"><span style="color: red;">*</span> Choose Day :</label>
            <select class="form-control" name="pub_day" id="pub_day" required>
                <option value=''>---Select Day---</option>
                
                <option <?php  if($pub_day == 'Sunday') { echo "selected"; } ?> value="Sunday">Sunday</option>
                <option <?php  if($pub_day == 'Monday') { echo "selected"; } ?> value="Monday">Monday</option>
                <option <?php  if($pub_day == 'Tuesday') { echo "selected"; } ?> value="Tuesday">Tuesday</option>
                <option <?php  if($pub_day == 'Wednesday') { echo "selected"; } ?> value="Wednesday">Wednesday</option>
                <option <?php  if($pub_day == 'Thursday') { echo "selected"; } ?> value="Thursday">Thursday</option>
                <option <?php  if($pub_day == 'Friday') { echo "selected"; } ?> value="Friday">Friday</option>
                <option <?php  if($pub_day == 'Saturday') { echo "selected"; } ?> value="Saturday">Saturday</option>
            </select>            
          </div>
                </div>
                <div class="col-lg-3">
                     <div class="table-form-inp">
            <label for="pub_date"><span style="color: red;">*</span>Date :</label>
            <input type="date" name="pub_date" id="pub_date" value="<?php echo $pub_date; ?>" class="form-control" required/>
          </div>
                </div>
                <div class="col-lg-3">
                    
          <div class="table-form-inp">
            <label for="pub_title"><span style="color: red;">*</span>Title :</label>
            <input type="text" name="pub_title" id="pub_title" value="<?php echo $pub_title; ?>" class="form-control" required/>
          </div>
                </div>
                <div class="col-lg-3">
                    <div class="table-form-inp">
            <label for="pub_active"><span style="color: red;">*</span>Is Active :</label>
            <select class="form-control" name="pub_active" id="pub_active" required>
              <option value="">---Select Status---</option>

              <option <?php if(gw_num($pub_active) == 1) { echo "selected"; } ?> value="1">Active</option>
              <option <?php if(gw_num($pub_active) == 2) { echo "selected"; } ?> value="2">Deactive</option>
            </select>         
          </div>
                </div>
                
            </div>
            <div clasx="row" style="margin-top:15px">
                 <div class=" buttonrightclass">
            <input type="submit" name="submit" class="table-form-save-btn  ouis ppp" value="<?php echo $button_text; ?>"/>
            &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/public_holidays.php';" name="btnReset" id="btnReset" value="Reset" class="table-form-reset-btn  ggis ouis ppp"/>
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
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Public Holidays'",$link);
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
      
  $sqlx= "DELETE FROM public_holidays WHERE pub_holid_id=".$_GET['delid'];
  mysql_query($sqlx,$link); 
  $delinfo = 'block';
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added Public Holidays Information Successfully";
}

if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated Public Holidays Information Successfully";
}
?>

<!-- Main content -->
<section class="content" style="padding:0;">
  <!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-xs-12">
      <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
        Deleted Public Holidays Information Successfully. 
      </div>
        
      <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
        <h4><i class="icon fa fa-check"></i> Success!</h4>
        <?php echo $msg; ?> 
      </div>
      
      <div class="box box-info">
        <div class="box-header">
          <h3 class="box-title">Public Holidays List</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important;  ">
          <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
            <thead>
              <tr>
                <th>Title</th>
                <th>Day</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              <?php $result = mysql_query("SELECT *,a.created_at as p_addted_date from public_holidays a  order by a.pub_holid_id DESC",$link);
              while($row = mysql_fetch_array($result)){ ?>
                <tr>
                  <td><?php echo $row['pub_title']; ?></td>
                  <td><?php echo $row['pub_day']; ?></td>
                  <td><?php echo gw_date('d-m-Y', gw_strtotime($row['pub_date'])); ?></td>

                  <td>
                    <?php if(gw_num($row['pub_active']) == 1) {
                      echo "Active";
                    } else {
                      echo "Deactive";
                    } ?>                      
                  </td>

                  <td>
                    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>setting/public_holidays.php?spid=<?php echo $row['pub_holid_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                     <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteAdmin(<?php echo $row['pub_holid_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>

                  </td>
                </tr>
              <?php } mysql_close($link); ?>
            </tbody>

            <!--<tfoot>-->
            <!--  <tr>-->
            <!--    <th>Title</th>-->
            <!--    <th>Day</th>-->
            <!--    <th>Date</th>-->
            <!--    <th>Status</th>-->
            <!--    <th>Action</th>-->
            <!--  </tr>-->
            <!--</tfoot>-->
          </table>
        </div>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>

<script type="text/javascript">
  function deleteAdmin(Id){
    var iAnswer = confirm("Are you sure you want to delete this Public Holidays it will affect all related entities ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>setting/public_holidays.php?delid=' + Id;
  }
  }
</script>

<script type="text/javascript">
  $(document).ready(function(){
    
  });
</script>
<?php include('../footer.php'); ?>