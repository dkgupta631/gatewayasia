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


// $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Laundry Item Pricing'",$link);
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

  $ldy_itm_id ='';
  $ldy_itm_unit_price ='';
  $ldy_st_status =1;
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "laundry/laundry_item_pricing_list.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

if(isset($_POST['ldy_itm_unit_price'])){
    if($_POST['hdnSpid'] == '0'){
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Laundry Item Pricing'",$link);

        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['add']) == 1) {      
          } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $sql="INSERT INTO `ldy_item_price_table`(`user_id`,`ldy_itm_id`, `ldy_itm_unit_price`) VALUES ('$user_id','$_POST[ldy_itm_id]', '$_POST[ldy_itm_unit_price]')"; 
      //echo $sql;
      //die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'laundry/laundry_item_pricing_list.php?m=add');
    } else{
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Laundry Item Pricing'",$link);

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

      $sql_update="UPDATE `ldy_item_price_table` set ldy_itm_id = '$_POST[ldy_itm_id]', ldy_itm_unit_price = '$_POST[ldy_itm_unit_price]' where ldy_itm_price_id= '" . (int)$_POST['hdnSpid'] . "'";  
      mysql_query($sql_update, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'laundry/laundry_item_pricing_list.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }

$success = "block";
}

if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result_location = mysql_query("SELECT * FROM ldy_item_price_table where ldy_itm_price_id= '" . (int)$_GET['spid'] . "'",$link);
    if($row = mysql_fetch_array($result_location)){
      $ldy_itm_id = $row['ldy_itm_id'];
      $ldy_itm_unit_price = $row['ldy_itm_unit_price'];
      $button_text = "Update";
      $form_url = WEB_URL . "laundry/laundry_item_pricing_list.php?id=".$_GET['spid'];
      $hval = $row['ldy_itm_price_id'];
    }
      
  }
  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Laundry Item Pricing List</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php"><?php echo $_data['setting'];?></a></li>
    <li class="active">Laundry Item Pricing</li>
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
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" class="d_flex margin-top-50">
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="width:50%; ">
          <div class="form-group table-form-inp w_100">
            <label for="ldy_itm_id">Unit Price :</label>

            <select name="ldy_itm_id" class="gj_ldy_itm_id form-control" id="ldy_itm_id">
              <option value="0">Select Item</option>

              <?php 
              $itm_result = mysql_query("SELECT * FROM ldy_items_table",$link);
              while($itm_row = mysql_fetch_array($itm_result)){ 
                if(gw_eq($itm_row['ldy_itm_id'] , $ldy_itm_id)) { ?>
                  <option selected value='<?php echo $itm_row['ldy_itm_id']; ?>'><?php echo $itm_row['ldy_itm_name']; ?></option>
                <?php } else { ?>
                  <option value='<?php echo $itm_row['ldy_itm_id']; ?>'><?php echo $itm_row['ldy_itm_name']; ?></option>              
                <?php } 
              } ?>
            </select>
          </div>

          <div class="form-group table-form-inp w_100">
            <label for="ldy_itm_unit_price">Unit Price :</label>
            <input type="text" name="ldy_itm_unit_price" value="<?php echo $ldy_itm_unit_price;?>" id="ldy_itm_unit_price" class="form-control" />
          </div>
          <div class="form-group fars pull-right" style="margin:0;">
            <input type="submit" name="submit" class="table-form-save-btn ouis ppp" value="<?php echo $button_text; ?>"/>
              &nbsp;
            <input type="reset" style="height:38px;" onClick="javascript:window.location.href='<?php echo WEB_URL; ?>laundry/laundry_item_pricing_list.php';" name="btnReset" id="btnReset" value="<?php echo $_data['reset'];?>" class="table-form-reset-btn ouis ppp ggis"/>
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
      $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Laundry Item Pricing'",$link);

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

    $sqlx= "DELETE FROM `ldy_item_price_table` WHERE ldy_itm_price_id = ".$_GET['delid'];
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
            <div class="box-body bdr-0 input-main bdr-table dt-none  " >
              <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
                <thead>
                  <tr>
                    <th>Item Name</th>
                    <th>Unit Price</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if(gw_num($role_qu['role_id']) == 15){  
                  $result = mysql_query("SELECT * FROM ldy_item_price_table LEFT JOIN ldy_items_table ON ldy_items_table.ldy_itm_id = ldy_item_price_table.ldy_itm_id where ldy_item_price_table.user_id='$user_id' order by ldy_itm_price_id ASC ",$link);
                  }else{
                   $result = mysql_query("SELECT * FROM ldy_item_price_table LEFT JOIN ldy_items_table ON ldy_items_table.ldy_itm_id = ldy_item_price_table.ldy_itm_id order by ldy_itm_price_id ASC ",$link);   
                  }
                  while($row = mysql_fetch_array($result)){ ?>
                  <tr>
                    <td><?php echo $row['ldy_itm_name']; ?></td>
                    <td>$ <?php echo gw_number_format($row['ldy_itm_unit_price'], 2, '.', ','); ?></td>
                    <td> 
                      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>laundry/laundry_item_pricing_list.php?spid=<?php echo $row['ldy_itm_price_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                      <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteType(<?php echo $row['ldy_itm_price_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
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
  function deleteType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>laundry/laundry_item_pricing_list.php?delid=' + Id;
  }
  }
  </script>

<?php include('../footer.php'); ?>
