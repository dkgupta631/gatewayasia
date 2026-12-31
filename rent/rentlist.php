<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Renter Management'",$link);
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

?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_rented_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Renter Management'",$link);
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

  $sqlx= "DELETE FROM `tbl_add_rent` WHERE rid = ".$_GET['id'];
  mysql_query($sqlx,$link); 
    $sqly= "DELETE FROM `tbl_add_rent_img` WHERE rid = ".$_GET['id'];
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_rent_dependencies` WHERE rid = ".$_GET['id'];
  mysql_query($sqlz,$link); 
  $delinfo = 'block';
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
  <h1><?php echo $_data['renter_list'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['add_new_renter_information_breadcam'];?></li>
  <li class="active"><?php echo $_data['renter_list'];?></li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent/addrent.php" data-original-title="<?php echo $_data['add_new_rent_breadcam'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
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
              <th><?php echo $_data['add_new_form_field_text_1'];?></th>
              <th><?php echo $_data['add_new_form_field_text_4'];?></th>
              <th><?php echo 'Date Of Birth';?></th>
              <th><?php echo 'E-mail';;?></th>
              <th><?php echo $_data['add_new_form_field_text_14'];?></th>
              <th><?php echo $_data['action_text'];?></th>
            </tr>
          </thead>
          <tbody>
            <?php

        $result = mysql_query("SELECT * FROM tbl_add_rent where r_status=1");
        while($row = mysql_fetch_array($result)){
          $image = WEB_URL . 'img/no_image.jpg';  
          if(file_exists(ROOT_PATH . '/img/upload/' . $row['image']) && $row['image'] != ''){
            $image = WEB_URL . 'img/upload/' . $row['image'];
          }
        
        ?>
            <tr>
              <td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>
              <td>
        <?php 
        if(!empty($row['r_full_name'])){
          echo $row['r_full_name'];
        } else {
          echo $row['r_name'].' '.$row['rm_name'].' '.$row['rl_name'];
        }
        ?>
        </td>
              <td><?php echo $row['r_contact']; ?></td>
              <td><?php echo $row['r_date']; ?></td>
              <td><?php echo $row['r_email']; ?></h3>
              <td><?php if($row['r_status'] == '1'){echo $_data['add_new_form_field_text_16'];} else{echo $_data['add_new_form_field_text_17'];}?>
              <td><a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL;?>rent/viewrent.php?id=<?php echo $row['rid']; ?>" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>rent/addrent.php?id=<?php echo $row['rid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteRent(<?php echo $row['rid']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
<a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL;?>rent/viewdependencies.php?id=<?php echo $row['rid']; ?>" data-original-title="<?php echo 'View Dependencies';?>" style="background: #2aec93;border: #2aec93;"><i class="fa fa-eye"></i></a>


              <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>booking/booking_list_final.php?renter=<?php echo $row['rid']; ?>" data-original-title="<?php echo 'Contracts';?>">Contract</a>


                <div id="nurse_view_<?php echo $row['rid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header orange_header">
                        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-close"></i></span></button>
                        <h3 class="modal-title"><?php echo $_data['rented_details'];?></h3>
                      </div>
                      <div class="modal-body model_view" align="center">&nbsp;
                        <div><img style="width:200px;height:200px;border-radius:200px;" src="<?php echo $image;  ?>" /></div>
                        <div class="model_title"><?php echo $row['r_name']; ?></div>
                      </div>
                      <div class="modal-body">
                        <h3 style="text-decoration:underline;"><?php echo $_data['details_information'];?></h3>
                        <div class="row">
                          <div class="col-xs-12 jaz"> 

                          <span><b><?php echo $_data['add_new_form_field_text_1'];?> :</b> <?php echo $row['r_name']; ?> <?php echo $row['rm_name']; ?> <?php echo $row['rl_name']; ?></span><br/>
                           <span> <b><?php echo $_data['add_new_form_field_text_2'];?> :</b> <?php echo $row['r_email']; ?></span><br/>
                           <span> <b><?php echo $_data['add_new_form_field_text_3'];?> :</b> <?php echo $row['r_password']; ?></span><br/>
                           <span> <b><?php echo $_data['add_new_form_field_text_4'];?> :</b> <?php echo $row['r_contact']; ?></span><br/>
                           <span> <b><?php echo $_data['add_new_form_field_text_5'];?> :</b> <?php echo $row['r_address']; ?></span><br/>
                         
                           <span> <b><?php echo 'Passport No/ ID Number';?> :</b> <?php echo $row['r_nid']; ?></span><br/>
                           <span> <b>Birth Date :</b> <?php echo $row['r_date']; ?></span><br/>
                           <span> <b><?php echo $_data['add_new_form_field_text_14'];?> :</b>
                            <?php if($row['r_status'] == '1'){echo $_data['add_new_form_field_text_16'];} else{echo $_data['add_new_form_field_text_17'];}?></span>
                          </div>

<div class="col-xs-12">
 <b>Dependencies Detail:</b></br>
<?php 

$ridd = $row['rid'];
$result3 = mysql_query("SELECT * FROM tbl_add_rent_dependencies where rid=$ridd");
while($row3 = mysql_fetch_array($result3)){
    $name = $row3['d_name']; 
    $email = $row3['d_email'];     
    $contact = $row3['d_contact']; 
    $gender = $row3['d_gender']; 
    $pass = $row3['d_pass']; 
    $visa = $row3['d_visa']; 
    $blood = $row3['d_blood']; 
    $img = $row3['d_img']; 

echo '<b>Name : </b>'.$name.'</br>';
echo '<b>Email : </b>'.$email.'</br>';
echo '<b>Contact : </b>'.$contact.'</br>';
echo '<b>Gender : </b>'.$gender.'</br>';
echo '<b>Passport : </b>'.$pass.'</br>';
echo '<b>Visa : </b>'.$visa.'</br>';
echo '<b>Blood Group : </b>'.$blood.'</br>';
echo '<b>Image : </b>'.$img.'</br></br>';
}
    ?>
                   </div>  

 <div class="col-xs-12">
 <b>Images:</b></br>
<?php 

$ridd = $row['rid'];
$result2 = mysql_query("SELECT * FROM tbl_add_rent_img where rid=$ridd");
while($row2 = mysql_fetch_array($result2)){
         
echo '<img src="../uploads/'.$row2['img_up'].'" style="max-width:100px;">'.'&nbsp;';
}
    ?>
                   </div>  
                         
                        </div>
                      </div>
                    </div>
                    <!-- /.modal-content -->
                  </div>
                </div></td>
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
function deleteRent(Id){
    var iAnswer = confirm("Are you sure you want to delete this Rent ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>rent/rentlist.php?id=' + Id;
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
