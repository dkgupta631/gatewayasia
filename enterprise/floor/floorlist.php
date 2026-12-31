<?php require_once __DIR__ . '/../../php_compat.php'; 
include('../header.php');
include_once get_lang_path('lang_floor_list.php');

if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){

  $sqlx= "DELETE FROM `tbl_add_floor` WHERE fid = ".$_GET['id'];
  mysql_query($sqlx,$link);
    setFlashMessage("del");
    header("Location: " . EPMS_URL . 'floor/floorlist.php');
}
?>
<!-- Content Header (Page header) -->

<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div class="box box-info">
        <h3 class="box-title"><?php echo $_data['floor_list_title']; ?></h3>
      <!-- /.box-header -->
      <div class="box-body">
        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th><?php echo $_data['floor_no'];?></th>
              <th><?php echo $_data['action_text'];?></th>
            </tr>
          </thead>
          <tbody>
        <?php
        $result = mysql_query("Select * from tbl_add_floor order by fid desc",$link);
        while($row = mysql_fetch_array($result)){?>
            <tr>
      <td><?php echo $row['floor_no']; ?></td>
            <td>
                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo EPMS_URL;?>floor/addfloor.php?id=<?php echo $row['fid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteFloor(<?php echo $row['fid']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
            <div id="nurse_view_<?php echo $row['fid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header orange_header">
                    <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                    <h3 class="modal-title"><?php echo $_data['floor_details'];?></h3>
                  </div>
                  <div class="modal-body model_view" align="center">&nbsp;
                    <div><!--<img class="photo_img_round" style="width:100px;height:100px;" src="#" />--></div>
                    <div class="model_title"><?php echo $row['floor_no']; ?></div>
                  </div>
          <div class="modal-body">
                    <h3 style="text-decoration:underline;"><?php echo 'Details Information';?></h3>
                    <div class="row">
                      <div class="col-xs-12 jaz"> 
                      
                      
         <table class="table tablcss">
    <tbody>
       
     <tr><td>     <b><?php echo $_data['floor_no'];?> :</b> </td>
     <td>         <?php echo $row['floor_no']; ?> </td>
     
     
      </tr>

    </tbody>
  </table>
                      </div>
                    </div>
                  </div>
          
                </div>
                <!-- /.modal-content -->
              </div>
            </div>
            </td>
            </tr>
            <?php } mysql_close($link); ?>
          </tbody>
          <tfoot>
            <tr>
        <th><?php echo $_data['floor_no'];?></th>
              <th><?php echo $_data['action_text'];?></th>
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
<script type="text/javascript">
function deleteFloor(Id){
    var iAnswer = confirm("Are you sure you want to delete this Sub Division ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>floor/floorlist.php?id=' + Id;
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
