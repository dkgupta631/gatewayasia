<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Tax Settings'",$link);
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


  $name ='';
  $email = '';
  $password = '';
  $applicable_unit = '';
  $branch_id = '';
  $bname = '';
  $contact='';
  $address='';
  $button_text = "Save Information";
  $form_url = WEB_URL . "setting/tax_setting.php";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $hval = 0;
  if(isset($_POST['vat'])){
    if($_POST['hdnSpid'] == '0'){   
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Tax Settings'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['add']) == 1) {      
          } else {
            redirectTo( WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      }

      // $image_url = uploadImage();

    //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
      $sql="INSERT INTO `tax_setting`(`vat`) VALUES ('$_POST[vat]')"; 
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'setting/tax_setting.php?m=add');
    } else{  
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Tax Settings'",$link);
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
        // $image_url = uploadImage();
  //  $branch = implode(',',$_POST['ddlBranch']);
       // '".$image_url."'
      $sql_update="UPDATE `tax_setting` set vat = '".$_POST['vat']."' where tax_id= '" . (int)$_POST['hdnSpid'] . "'"; 
      mysql_query($sql_update, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'setting/tax_setting.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }
  }
  
  if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result = mysql_query("SELECT * from tax_setting a where a.tax_id= '" . (int)$_GET['spid'] . "'",$link);
    
    if($row = mysql_fetch_array($result)){
      $vat = $row['vat'];
      //$exbranch = explode(',',$row['bid']);
      
      
      
      //$bname = $row['branch_name'];
      $button_text = "Update Information";
      $form_url = WEB_URL . "setting/tax_setting.php?id=".$_GET['spid'];
      $hval = $row['tax_id'];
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

$result_vat = mysql_query("SELECT * from tax_setting a  order by a.tax_id DESC",$link);
$row_vat = mysql_fetch_array($result_vat);
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1> Tax Setup </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">Tax Setup</li>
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
        <h3 class="box-title">Tax Setup Form</h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="vat">Vat % :</label>
            <input type="text" name="vat" id="vat" value="<?php echo $vat; ?>" class="form-control" />
          </div>
          <div class="form-group buttonrightclass">
            <?php if($row_vat) {
              if(isset($_GET['spid']) && $_GET['spid']) { ?>
                <input type="submit" name="submit" class="btn btn-primary  ouis ppp" value="<?php echo $button_text; ?>"/>
              <?php }
            } else { ?>
                <input type="submit" name="submit" class="btn btn-primary  ouis ppp" value="<?php echo $button_text; ?>"/>
            <?php } ?>
            &nbsp;
            <input type="reset" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/tax_setting.php';" name="btnReset" id="btnReset" value="Reset" class="btn btn-primary ggis ouis ppp"/>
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
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Tax Settings'",$link);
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
  //  $sqlx= "DELETE FROM `tax_setting` WHERE tax_id = ".$_GET['delid'];
  //  mysql_query($sqlx,$link); 
  //  $delinfo = 'block';

//   $sqlx= "DELETE t1,t2,t3,t4
// FROM tax_setting t1
// INNER JOIN tbl_add_building_info t2 ON t1.tax_id = t2.ownername
// INNER JOIN tbl_building_floor t3 ON t2.bldid = t3.building_id
// INNER JOIN tbl_add_unit t4 ON t3.building_floor_id = t4.building_floor_id
// WHERE t1.tax_id=".$_GET['delid'];

    $sqlx= "DELETE 
FROM tax_setting 
WHERE tax_id=".$_GET['delid'];

    mysql_query($sqlx,$link); 
    $delinfo = 'block';

  }
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Added VAT Information Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Updated VAT Information Successfully";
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
            Deleted VAT Information Successfully. </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            <?php echo $msg; ?> </div>
          <div class="box box-info">
            <div class="box-header">
              <h3 class="box-title">VAT List</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                  <tr>
                    <th>VAT</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
        $result = mysql_query("SELECT * from tax_setting a  order by a.tax_id DESC",$link);
        while($row = mysql_fetch_array($result)){
          ?>
                  <tr>
                    <td><?php echo $row['vat']; ?> %</td>
                    <td>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>setting/tax_setting.php?spid=<?php echo $row['tax_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                       <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteAdmin(<?php echo $row['tax_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
                    </td>
                  </tr>
                  <?php } mysql_close($link); ?>
                </tbody>
                <tfoot>
                  <tr>
                    <th>VAT</th>
                    <th>Action</th>
                  </tr>
                </tfoot>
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
  function deleteAdmin(Id){
    var iAnswer = confirm("Are you sure you want to delete this Developer it will affect all related entities ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>setting/tax_setting.php?delid=' + Id;
  }
  }
  </script>
<?php include('../footer.php'); ?>