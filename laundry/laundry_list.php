<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
 $session = $_SESSION['objLogin'];
 $user_id = $session['user_id'];
 $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
 $role_qu = mysql_fetch_array($role_query);

// $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Laundry'",$link);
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

?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$voidinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Laundry'",$link);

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

  $sqlx= "DELETE FROM `ldy_manage_table` WHERE ldy_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $sqlxx= "DELETE FROM `ldy_item_dets_table` WHERE ldy_id = ".$_GET['id'];
  mysql_query($sqlxx,$link);
    
  
  $delinfo = 'block';
}

/*if(isset($_GET['v_id']) && $_GET['v_id'] != '' && $_GET['v_id'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage Laundry'",$link);

    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if($accs_row['delete'] == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $update_void = "UPDATE `invoice` SET `is_delete`=1 WHERE invoice_id='".$_GET['v_id']."'";
  mysql_query($update_void,$link); 
    
  
  $voidinfo = 'block';
}*/
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}

if(isset($_GET['srh_ldy_date']) && $_GET['srh_ldy_date']){ } else {
  // $_GET['srh_ldy_date'] = date('Y-m-d');
}

$form_url = WEB_URL . 'laundry/laundry_list.php';
?>
<!-- Content Header (Page header) -->
<style>
    .content-header > .breadcrumb{
        right:200px;
    }
</style>
<section class="content-header gj_lead_sec">
  <h1>Laundry Request List</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
    <li class="active">Laundry Request List</li>
  </ol>

  <div class="topbackplusaddzzq gj_gen_invs">
    <a class="btn btn-primary gj_add_ldy_but" data-toggle="tooltip" href="<?php echo WEB_URL.'laundry/add_laundry_request.php'; ?>" data-original-title="Generate Request">Generate Request</a>
  </div>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_building_information'];?> </div>

      <div id="me_void" class="alert alert-danger alert-dismissable" style="display:<?php echo $voidinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo 'Void';?> !</h4>
      Void Request successfully </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Laundry</h3>
      </div>
      <!-- /.box-header -->
      

      <div >    
        <div class="gj_ldy_filter">
          <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
            <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50 " >
              <div class="form-group table-form-inp">
                <label for="srh_ldy_date">Date :</label>

                <input type="date" id="srh_ldy_date" name="srh_ldy_date" value="<?php if(isset($_GET['srh_ldy_date']) && $_GET['srh_ldy_date']){ echo $_GET['srh_ldy_date']; } ?>" class="gj_srh_ldy_date form-control">
              </div>

              <div class="form-group table-form-inp">
                <label for="srh_complex">Complex :</label>
                <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control">
                    <option value="">All</option>
                      <?php
                      $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                        while($buildrow = mysql_fetch_array($buildings)){ 
                          if(isset($_GET['srh_complex']) && gw_eq($_GET['srh_complex'],$buildrow['bldid'])){ ?>
                            <option selected value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                          <?php } else { ?>
                            <option value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                          <?php } ?>
                      <?php
                        }
                        ?>
                </select>
              </div>
              
              <div class="form-group table-form-inp">
                <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

                <label for="floorselect">Sub Division :</label>
                <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
                  <option value="">All</option>
                </select>
              </div>

              <div class="form-group table-form-inp">
                <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

                <label for="unitselect">Unit :</label>
                <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
                  <option value="">All</option>
                </select>
              </div>

              <div class="form-group table-form-inp">
                <label for="srh_ldy_status">Status :</label>
                <select id="srh_ldy_status" name="srh_ldy_status" class="gj_srh_ldy_status form-control">
                  <option value="">All</option>
                  <option <?php if(isset($_GET['srh_ldy_status']) && gw_num($_GET['srh_ldy_status']) == 1) { echo "selected"; } ?> value="1">Pending</option>
                  <option <?php if(isset($_GET['srh_ldy_status']) && gw_num($_GET['srh_ldy_status']) == 2) { echo "selected"; } ?> value="2">In Progress</option>
                  <option <?php if(isset($_GET['srh_ldy_status']) && gw_num($_GET['srh_ldy_status']) == 3) { echo "selected"; } ?> value="3">Returned to Customer</option>
                  <option <?php if(isset($_GET['srh_ldy_status']) && gw_num($_GET['srh_ldy_status']) == 4) { echo "selected"; } ?> value="4">Complete</option>
                </select>
              </div>

              <div class="form-group fars gj_ldy_filter_button">
                <input type="submit" value="Submit" class="table-form-save-btn" style="width:120px;margin-top:7px;"/>
              </div> 
            </div>
          </form>  
        </div>

        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; ">
            <table class="table checklists ldy_lists table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>Request Code</th>
              <th>Request Date</th>
              <th>Complex</th>
              <th>Sub Division</th>
              <th>Unit</th>
              <th>Amount</th>
              <th>Status</th>
              <th>Action</th>              
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
              $hs_date_qry='';
              $hs_clx_qry='';
              $hs_flr_qry='';
              $hs_unt_qry='';
              $hs_sts_qry='';

              if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $hs_clx_qry=" AND tbl_add_building_info.bldid='".(int)$_GET['srh_complex']."'";
              }else{
                  if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
                      if(!empty($_SESSION['building_id'])){
                          $hs_clx_qry = " AND tbl_add_building_info.bldid=".$_SESSION['building_id'];
                      }else{
                          $hs_clx_qry = (int)$_SESSION['login_type'] == 1 ? " AND (" . get_complex_query('tbl_add_building_info') . ")" : " AND tbl_add_building_info.bldid=0"; // developers see all their complexes when none is chosen (2026-12-25)
                      }
                  }
              }

              if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
                $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
                $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
              }

              if(isset($_GET['srh_ldy_status']) && $_GET['srh_ldy_status']){
                $hs_sts_qry=" AND a.ldy_status='".(int)$_GET['srh_ldy_status']."'";
              }

              if(isset($_GET['srh_ldy_date']) && $_GET['srh_ldy_date']){
                $s_date = gw_date('Y-m-d', gw_strtotime($_GET['srh_ldy_date']));
                $hs_date_qry=" AND a.ldy_date <='".$s_date."' AND a.ldy_date >='".$s_date."'";
              }

              if(gw_num($role_qu['role_id']) == 15){  
              $user_qry=" AND a.user_id='".$user_id."'";
              $result = mysql_query("SELECT a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM ldy_manage_table as a LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.ldy_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE a.ldy_id IS NOT NULL".$user_qry.$hs_date_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sts_qry);
              }else{
             $result = mysql_query("SELECT a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM ldy_manage_table as a LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.ldy_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE a.ldy_id IS NOT NULL".$hs_date_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sts_qry);
              }
              while($row = mysql_fetch_array($result)){
                
              ?>
                <tr>
                  <td>
                    <?php echo $row['ldy_code']; ?>
                  </td>
                    
                  <td>
                    <?php if($row['ldy_date']) {
                      echo gw_date('d-m-Y', gw_strtotime($row['ldy_date']));
                    } else {
                      echo "-----";
                    } ?>
                  </td>

                  <td>
                    <?php echo $row['complex']; ?>
                  </td>

                  <td>
                    <?php echo $row['flr_no']; ?>
                  </td>

                  <td>
                    <?php echo $row['unit_no']; ?>
                  </td> 

                  <td>
                    $ <?php echo gw_number_format($row['ldy_net_amount'], 2, '.', ','); ?>
                  </td>                       

                   <td>
                    <?php 
                    if(gw_num($row['ldy_status']) == 1) {
                      echo "Pending";
                    } else if(gw_num($row['ldy_status']) == 2) {
                      echo "In Progress";
                    } else if(gw_num($row['ldy_status']) == 2) {
                      echo "Returned to Customer";
                    } else if(gw_num($row['ldy_status']) == 2) {
                      echo "Complete";
                    } else {
                      echo "-----";
                    }
                    ?>                  
                    </td>  
                 
                    <td>
                        <div style="display:flex;">
                            <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'laundry/add_laundry_request.php?id='.$row['ldy_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>

                        <?php if(gw_num($row['ldy_status']) == 1) { ?>
                            <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteReq(<?php echo $row['ldy_id']; ?>);" href="javascript:void(0);" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        <?php } else { ?>
                          <a class="btn btn-danger" data-toggle="tooltip" disabled href="javascript:void(0);" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        <?php } ?>

                        <?php if(gw_num($row['ldy_billable']) == 1) { 
                          $result_chk_invs = mysql_query("SELECT a.* FROM invoice as a where a.invoice_id IS NOT NULL AND a.ldy_id=".$row['ldy_id']);
            
                          if($row_chk_invs = mysql_fetch_array($result_chk_invs)){ ?>
                            <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/all_invoice.php?ldy_id='.$row['ldy_id']; ?>" data-original-title="View Invoice">View Invoice</a>
                          <?php } else { ?>
                            <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/generate_invoice.php?ldy_id='.$row['ldy_id']; ?>" data-original-title="Generate Invoice">Generate Invoice</a>
                          <?php } ?>
                        <?php } ?>
                        </div>
                    </td>  
                 
                </tr>
              <?php } mysql_close($link); ?>
          </tbody>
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
<script type="text/javascript">
  function deleteReq(Id){
    var iAnswer = confirm("Are you sure you want to delete ?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL; ?>laundry/laundry_list.php?id=' + Id;
    }
  }
    
  $( document ).ready(function() {
    setTimeout(function() {
        $("#me").hide(700);
        $("#you").hide(700);
        $("#me_void").hide(700);
    }, 7000);

    var tablecheck=$('.ldy_lists').DataTable( {
          dom: 'Bfrtip',
          buttons: [
            'csv', 'excel', 'pdf', 'print'
          ],
          aaSorting: [[0, 'desc']],
          select: true,
          
    } );

    $('#inv_no_filter').on( 'keyup', function () {
      tablecheck
          .columns( 0 )
          .search( this.value )
          .draw();
    } );

    $('#inv_date_filter').on( 'change', function () {
      var d = new Date(this.value),
      month = '' + (d.getMonth() + 1),
      day = '' + d.getDate(),
      year = d.getFullYear();

      if (month.length < 2) 
          month = '0' + month;
      if (day.length < 2) 
          day = '0' + day;

      var fd = [day, month, year].join('-');

      // alert(fd);

      tablecheck
          .columns( 1 )
          .search( fd )
          .draw();
    } );    
  });

  $('body').on('click', '.gj_inv_sndml', function(){
    
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('body').on('change', '#srh_complex', function(){
      var buildid = $(this).val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid},
        success: function(data){
          $('#floorselect').html(data);
         
        },
       
      });
    });

    $('body').on('change', '#floorselect', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#unitselect').html(data);
           
          },
         
        });
    });

    if($('#srh_complex').val()) {
      var buildid = $('#srh_complex').val();
      var floor = $('.gj_srh_floor_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#floorselect').html(data);
          
          if($('.gj_srh_floor_hdn').val()) {
            var floorid = $('.gj_srh_floor_hdn').val();
            var unit = $('.gj_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#unitselect').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>
<?php include('../footer.php'); ?>