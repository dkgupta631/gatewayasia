<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Property Privileges'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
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

  $module_name ='';
  $button_text = $_data['save_button_text'];
  $form_url = WEB_URL . "setting/add_edit_property_privileges.php";

  $hval = 0;
  
  $station_logo = WEB_URL . 'img/no_image.jpg';
  $img_track = '';

  if(isset($_POST['role'])){
    // print_r($_POST);die();

    if(gw_count($_POST['complex_id']) != 0) {
      // $sqlx= "DELETE FROM `privileges` WHERE user_type = ".$_POST['role'];
      // mysql_query($sqlx,$link); 

      foreach ($_POST['complex_id'] as $key => $value) {
        $sql = "INSERT INTO `user_property_privileges` (`role`, `user_id`, `complex_id`) VALUES ('$_POST[role]', '$_POST[user_id]', '$value')";
        //echo $sql;
        //die();
        mysql_query($sql, $link);
      }

      mysql_close($link);
      redirectTo(WEB_URL . 'setting/property_privileges.php?m=add');
    }

    $success = "block";
  }  
?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>User Level Privileges - Property Specific</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/property_privileges.php">Privileges - Property Specific</a></li>
    <li class="active">Set Property Privileges</li>
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/property_privileges.php" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
  <div class="row">
    <div class="col-md-12">
      <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="box box-info">
          <div class="box-header">
            <h3 class="box-title"><?php echo $_data['text_2'];?></h3>
          </div>
          <!-- /.box-body -->
        
          <div class="box-body">                  
            <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>

            <div class="form-group">
              <label for="role"><span style="color:red;">*</span>User Role :</label>

              <select class="form-control gj_pre_ust" name="role" required="">
                <option value="">Select User Role</option>

                <?php 
                  $ust = mysql_query("SELECT * FROM roles Where role_id != '5' order by role_id ASC ",$link);
                  if($ust) {
                    while($roles = mysql_fetch_array($ust)) {
                      echo '<option value="'.$roles['role_id'].'">'.$roles['role_name'].'</option>';
                    } 
                  } ?>
              </select>
            </div>

            <div class="form-group">
              <label for="user_id"><span style="color:red;">*</span>User :</label>

              <select class="form-control gj_pre_user_id" name="user_id" required="">
                <option value="">Select User</option>
              </select>
            </div>
          
            <table class="table table-bordered table-striped dt-responsive">
              <thead>
                <tr>
                  <!-- <th>S.No</th> -->
                  <th>#</th>
                  <th>Image</th>
                  <th>Complex Name</th>
                  <th>Secrataty Contact</th>
                  <th>Square Meter</th>
                  <th>Address</th>
                </tr>
              </thead>

              <tbody id="gj_pre_tbody">
                <?php 
                  $res_complx = mysql_query("SELECT b.*,b.name as complexname,b.address as b_address FROM tbl_add_building_info AS b where ".get_complex_query('b'));
                  if($res_complx) {
                  $i = 1;
                  while($row_complx = mysql_fetch_array($res_complx)) { 
                    $image = WEB_URL . 'img/no_image.jpg';  
                    if(file_exists(ROOT_PATH . '/img/upload/' . $row_complx['building_image']) && $row_complx['building_image'] != ''){
                      $image = WEB_URL . 'img/upload/' . $row_complx['building_image'];
                    }
                    ?>
                    <tr>
                        <!-- <td><?php echo $i; ?></td> -->
                        <td>
                            <input type="checkbox" name="complex_id[]" class="rowcheck" id="rowcheck_<?php echo $i; ?>" autocomplete="off" value="<?php echo $row_complx['bldid']; ?>"/>
                        </td>

                        <td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>

                        <td><?php echo $row_complx['complexname']; ?></td>

                        <td><?php echo $row_complx['secrataty_mobile']; ?></td>

                        <td><?php echo $row_complx['totalsqft']; ?></td>

                        <td><?php echo $row_complx['b_address']; ?></td>
                    </tr>
                    <?php $i = gw_num($i)+1;
                  }
                } ?>
              </tbody>
            </table>

            <div class="pull-right gj_but_save_div"> <button type="submit" class="btn btn-primary gj_but_save">Save</button> </div>
          </div>
          <!-- /.box-body -->
        </div>
        <!-- /.box -->
      </form>
    </div>
  </div>
  <!-- /.row -->
</section>
<script type="text/javascript">
  function deletestatusType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    // window.location = '<?php echo WEB_URL;?>setting/privileges.php?delid=' + Id;
  }
  }
  </script>

  <script type="text/javascript">
    $(".gj_pre_ust").change(function () {
      var ust = $(this).val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."ajax/ajax_select_role_to_user.php"; ?>',
        

        data: {ust:ust,type:'getuser'},
        success: function(data){
          if(data){
              $('.gj_pre_user_id').html(data);
          }else{
            
          }
        },
       
      });
    });
  </script>

<?php include('../footer.php'); ?>