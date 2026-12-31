<?php require_once __DIR__ . '/../../php_compat.php'; include('../header.php');

$user_id = $_SESSION['user_id'];
include_once get_lang_path('lang_add_buildingfloor_list.php');

if(isset($_GET['did']) && $_GET['did'] != '' && gw_num($_GET['did']) > 0){

    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_floor_id  = ".$_GET['did'];
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_floor_id = ".$_GET['did'];
  mysql_query($sqlz,$link);
    setFlashMessage("del");
    header("Location: " . EPMS_URL . 'pms/managefloorlist.php');
}

?>
<!-- Content Header (Page header) -->
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">

      <h3 class="box-title">Sub Division List</h3>
      <div class="topbackplusadd">
          <a class="btn btn-primary" data-toggle="tooltip" href="add_building_floor.php"
             data-original-title="Add Sub Division"><i class="fa fa-plus"></i></a>
      </div>
    <div class="box box-info">
      <!-- /.box-header -->
      <div class="box-body">
        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th><?php echo $_data['add_new_form_field_text_0'];?></th>
              <th><?php echo $_data['add_new_form_field_text_2'];?></th>
              <th><?php //echo $_data['add_new_form_field_text_1'];?> Sub Division Name</th>
              <th><?php echo $_data['add_new_form_field_text_3'];?></th>
              <th><?php  //echo $_data['add_new_form_field_text_4'];?>Square Meter</th>
              <th><?php echo $_data['add_new_form_field_text_14'];?></th>
              <th><?php echo $_data['action_text'];?></th>
            </tr>
          </thead>
          <tbody>
            <?php

      if(isset($_GET['id'])) {
        $idgetcondition = " AND a.building_id='".$_GET['id']."'";
      } else{
        $idgetcondition = "";
      }

      $result = mysql_query("SELECT a.*,b.name,c.floor_no FROM tbl_building_floor AS a INNER JOIN tbl_add_building_info AS b ON a.building_id  = b.bldid INNER JOIN tbl_add_floor AS c ON a.floor_id  = c.fid WHERE a.building_floor_id IS NOT NULL".$idgetcondition);

        //$result = mysql_query("SELECT b.*,o.* FROM tbl_add_building_info AS b INNER JOIN tbl_add_owner AS o ON b.ownername = o.ownid");
        while($row = mysql_fetch_array($result)){
          $image = WEB_URL . 'img/no_image.jpg';  
          if(file_exists(ROOT_PATH . '/img/upload/' . $row['floor_image']) && $row['floor_image'] != ''){
            $image = WEB_URL . 'img/upload/' . $row['floor_image'];
          }
        
        ?>
            <tr>
              <td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo $image;  ?>" /></td>
              <td>
        <?php echo $row['name']; ?>
        </td>
              <td><?php echo $row['floor_no']; ?></td>
              <td><?php echo $row['price']; ?></td>
              <td><?php echo $row['sqft']; ?></td>
              <td><a class="" href="<?php echo EPMS_URL;?>unit/unitlist.php?id=<?php echo $row['building_floor_id']; ?>" >View Units</a></td>
              <td><a class="btn btn-success" data-toggle="tooltip" href="<?php echo EPMS_URL;?>pms/viewbuilding_floor.php?id=<?php echo $row['building_floor_id']; ?>" data-original-title="<?php echo $_data['view_text'];?>"><i class="fa fa-eye"></i></a>
        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo EPMS_URL;?>pms/edit_building_floor.php?id=<?php echo $row['building_floor_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
         <a class="btn btn-danger" data-toggle="tooltip" onClick="deletefloor(<?php echo $row['building_floor_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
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
function deletefloor(Id){
    var iAnswer = confirm("Make sure your units also deleted?");
  if(iAnswer){
    window.location = '<?php echo EPMS_URL; ?>pms/managefloorlist.php?did=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(1500);
      $("#you").hide(1500);
  }, 3000);
});
</script>
<?php include('../footer.php'); ?>