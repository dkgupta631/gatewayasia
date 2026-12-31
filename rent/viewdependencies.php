<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Renter Management'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['view']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}
?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_rented_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['del']) && $_GET['del'] != '' && gw_num($_GET['del']) > 0){ 
  $sqlz= "DELETE FROM `tbl_add_rent_dependencies` WHERE sno = ".$_GET['del'];
  mysql_query($sqlz,$link); 
  $delinfo = 'block';
  
  $url = WEB_URL . "rent/viewdependencies.php?id=".$_GET['id'];
  header("Location: $url");
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_renter_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_renter_successfully'];
}
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1><?php echo 'Dependencies List';?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_renter_information_breadcam'];?></li>
  <li class="active"><?php echo 'Dependencies List';?></li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>rent/add-dependencies.php?id=<?php echo $_GET['id']; ?>" data-original-title="<?php echo 'Add Dependencies';?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_renter_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th><?php echo $_data['add_new_form_field_text_0'];?></th>
              <th><?php echo 'Name';?></th>
              <th><?php echo 'Email';?></th>
              <th><?php echo 'Contact';?></th>
              <th><?php echo 'Gender';?></th>
              <th><?php echo 'Passport';?></th>
              <th><?php echo 'Visa';?></th>
              <th><?php echo 'Blood Group';?></th>
               <th><?php echo 'Relation';?></th>
         <th><?php echo 'Actions'; ?></th>
            </tr>
          </thead>
          <tbody>
            <?php
                $ridd = $_GET['id'];
        $result = mysql_query("SELECT * FROM tbl_add_rent_dependencies where rid=$ridd");
        while($row = mysql_fetch_array($result)){
          $image = WEB_URL . 'img/no_image.jpg';  
          if(file_exists(ROOT_PATH . '/uploads/' . $row['d_img']) && $row['d_img'] != ''){
            $image = WEB_URL . '/uploads/' . $row['d_img'];
          }
        
        ?>
            <tr>
              <td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>
              <td><?php echo $row['d_name']; ?></td>
              <td><?php echo $row['d_email']; ?></td>
              <td><?php echo $row['d_contact']; ?></td>
              <td><?php echo $row['d_gender']; ?></td>
              <td><?php echo $row['d_pass']; ?></td>
              <td><?php echo $row['d_visa']; ?></td>
              <td><?php echo $row['d_blood']; ?></td>
              <td><?php echo $row['d_relation']; ?></td>
        <td><a class="btn btn-danger" data-toggle="tooltip" onClick="deleteRent(<?php echo $row['sno']; ?>, <?php echo $ridd; ?>);" href="javascript:;" data-original-title="DELETE"><i class="fa fa-trash-o"></i></a>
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
<script type="text/javascript">
function deleteRent(del_Id, Id){
    var iAnswer = confirm("Are you sure you want to delete ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>rent/viewdependencies.php?del=' + del_Id + '&id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);
});
</script>
<?php include('../footer.php'); ?>
