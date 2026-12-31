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
 
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Security Module'",$link);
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

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$voidinfo = 'none';
$msg = "";
if(isset($_POST['quick_security_update']) && $_POST['quick_security_update'] == '1'){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Security Module'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      if(gw_num($accs_row['edit']) != 1) {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        die();
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      die();
    }
  }

  $quick_seq_module_id = isset($_POST['seq_module_id']) ? (int)$_POST['seq_module_id'] : 0;
  $quick_action_taken = (isset($_POST['seq_action_taken']) && $_POST['seq_action_taken'] === 'closed') ? 'closed' : 'open';
  $quick_status = $quick_action_taken === 'closed' ? 2 : 1;
  $quick_remarks = isset($_POST['seq_remarks']) ? mysql_real_escape_string(gw_trim($_POST['seq_remarks']), $link) : '';
  if(gw_num($quick_seq_module_id) > 0) {
    $quick_update_sql = "UPDATE seq_module_table SET seq_action_taken='$quick_action_taken', seq_remarks='$quick_remarks', seq_module_status='$quick_status', updated_at=NOW() WHERE seq_module_id='$quick_seq_module_id' AND seq_module_status != 2 AND (seq_action_taken IS NULL OR seq_action_taken != 'closed')";
    mysql_query($quick_update_sql, $link);
  }

  redirectTo(WEB_URL . "concierge/security_module.php?m=quickup");
  die();
}
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Security Module'",$link);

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

  $security_id = (int)$_GET['id'];
  // Closed incidents are retained as final records and cannot be deleted.
  $sqlx = "DELETE FROM `seq_module_table` WHERE seq_module_id = $security_id AND seq_module_status != 2 AND (seq_action_taken IS NULL OR seq_action_taken != 'closed')";
  mysql_query($sqlx,$link);
  if (gw_num(mysql_affected_rows($link)) > 0) {
    $sqlxx= "DELETE FROM `seq_module_images` WHERE seq_module_id = $security_id";
    mysql_query($sqlxx,$link);
    $sqlxxx= "DELETE FROM `seq_module_videos` WHERE seq_module_id = $security_id";
    mysql_query($sqlxxx,$link);
    $delinfo = 'block';
  }
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'quickup'){
  $addinfo = 'block';
  $msg = 'Action taken and remarks updated successfully';
}

if(isset($_GET['srh_seq_date']) && $_GET['srh_seq_date']){ } else {
  // $_GET['srh_seq_date'] = date('Y-m-d');
}
?>
<!-- Content Header (Page header) -->
<style>
  .seq_lists tbody tr.security-closed-row > td {
    background-color: #dff0d8 !important;
  }
</style>

<section class="content-header gj_lead_sec">
  <h1>Security Module List</h1>

  <ol class="breadcrumb" style="margin-right: 25px">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
    <li class="active">Security Module List</li>
  </ol>

  <div class="topbackplusaddzzq gj_gen_invs">
    <a class="btn btn-primary gj_add_seq_but" data-toggle="tooltip" href="<?php echo WEB_URL.'concierge/add_security_module.php'; ?>" data-original-title="Generate Security Module">Generate Security Module</a>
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
      Void Security Module successfully </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Security Module</h3>
      </div>
      <!-- /.box-header -->
      

      <div >    
        <div class="gj_seq_filter">
          <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
            <div class="box-body bdr-0 input-main bdr-table dt-none margin-top-50 " >
              <div class="form-group table-form-inp">
                <label for="srh_seq_date">Date :</label>

                <input type="date" id="srh_seq_date" name="srh_seq_date" value="<?php if(isset($_GET['srh_seq_date']) && $_GET['srh_seq_date']){ echo $_GET['srh_seq_date']; } ?>" class="gj_srh_seq_date form-control">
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
                <label for="srh_seq_status">Status :</label>
                <select id="srh_seq_status" name="srh_seq_status" class="gj_srh_seq_status form-control">
                  <option value="">All</option>
                  <option <?php if(isset($_GET['srh_seq_status']) && gw_num($_GET['srh_seq_status']) == 1) { echo "selected"; } ?> value="1">Open</option>
                  <option <?php if(isset($_GET['srh_seq_status']) && gw_num($_GET['srh_seq_status']) == 2) { echo "selected"; } ?> value="2">Closed</option>
                </select>
              </div>

              <div class="form-group fars gj_seq_filter_button">
                <input type="submit" value="Submit" class="table-form-save-btn" style="width:120px; margin-top:7px;"/>
              </div> 
            </div>
          </form>  
        </div>
        <div class="box-body bdr-0 input-main bdr-table dt-none  " style="border-radius:10px !important; ">
            
            <table class="table checklists seq_lists table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>Incident Code</th>
              <th>Incident Date</th>
              <th>Complex</th>
              <th>Sub Division</th>
              <th>Unit</th>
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

              if((int)$_SESSION['login_type'] == 1) {
                // Developers can view security records for every complex assigned to them.
                $developer_building_ids = !empty($_SESSION['building_ids']) ? gw_array_map('intval', $_SESSION['building_ids']) : array();
                if(!empty($developer_building_ids)) {
                  $hs_clx_qry = " AND tbl_add_building_info.bldid IN (".gw_implode(',', $developer_building_ids).")";
                  if(isset($_GET['srh_complex']) && $_GET['srh_complex'] && gw_in_array((int)$_GET['srh_complex'], $developer_building_ids)) {
                    $hs_clx_qry = " AND tbl_add_building_info.bldid='".(int)$_GET['srh_complex']."'";
                  }
                } else {
                  $hs_clx_qry = " AND tbl_add_building_info.bldid=0";
                }
              } else if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
              }else if(!empty($_SESSION['login_type']) && (int)$_SESSION['login_type'] > 5){
                if(!empty($_SESSION['building_id'])){
                  $hs_clx_qry = " AND tbl_add_building_info.bldid=".$_SESSION['building_id'];
                }else{
                  $hs_clx_qry = " AND tbl_add_building_info.bldid=0";
                }
              }

              if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
                $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
                $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
              }

              if(isset($_GET['srh_seq_status']) && $_GET['srh_seq_status']){
                $hs_sts_qry=" AND a.seq_module_status='".$_GET['srh_seq_status']."'";
              }

              if(isset($_GET['srh_seq_date']) && $_GET['srh_seq_date']){
                $s_date = gw_date('Y-m-d', gw_strtotime($_GET['srh_seq_date']));
                $hs_date_qry=" AND a.seq_module_date <='".$s_date."' AND a.seq_module_date >='".$s_date."'";
              }
              $result = mysql_query("SELECT a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no FROM seq_module_table as a LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.seq_module_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE a.seq_module_id IS NOT NULL".$hs_date_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sts_qry);
              while($row = mysql_fetch_array($result)){
                
              ?>
                <tr<?php echo (gw_num($row['seq_module_status']) == 2 || $row['seq_action_taken'] === 'closed') ? ' class="security-closed-row"' : ''; ?>>
                  <td>
                    <?php echo $row['seq_module_code']; ?>
                  </td>
                    
                  <td>
                    <?php if($row['seq_module_time']) {
                      echo gw_date('d-m-Y h:i A', gw_strtotime($row['seq_module_time']));
                    } else if($row['seq_module_date']) {
                      echo gw_date('d-m-Y', gw_strtotime($row['seq_module_date']));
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
                    <?php 
                    if(gw_num($row['seq_module_status']) == 1) {
                      echo "Open";
                    } else if(gw_num($row['seq_module_status']) == 2) {
                      echo "Closed";
                    } else {
                      echo "-----";
                    }
                    ?>                  
                    </td>  
                 
                    <td>
                        <div style="display:flex;">
                              <?php if(gw_num($row['seq_module_status']) == 1) { ?>
                            <a class="btn btn-primary"  style="padding-top:8px;" data-toggle="tooltip" href="<?php echo WEB_URL.'concierge/add_security_module.php?id='.$row['seq_module_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>

                            <a class="btn btn-danger"  style="padding-top:8px;" data-toggle="tooltip" onclick="deleteTicket(<?php echo $row['seq_module_id']; ?>);" href="javascript:void(0);" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        <?php } ?>
                        <?php if(gw_num($row['seq_module_status']) == 1 && $row['seq_action_taken'] !== 'closed') { ?>
                        <button type="button" class="btn btn-warning quick-security-update" style="padding-top:8px;" data-id="<?php echo (int)$row['seq_module_id']; ?>" data-action="<?php echo $row['seq_action_taken'] === 'closed' ? 'closed' : 'open'; ?>" data-remarks="<?php echo gw_htmlspecialchars($row['seq_remarks'], ENT_QUOTES, 'UTF-8'); ?>" data-toggle="tooltip" title="Quick Update"><i class="fa fa-check"></i></button>
                        <?php } else { ?>
                        <span class="label label-default" style="margin:8px 0 0 8px;">Closed</span>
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

<div class="modal fade" id="quickSecurityUpdateModal" tabindex="-1" role="dialog" aria-labelledby="quickSecurityUpdateModalLabel">
  <div class="modal-dialog" role="document">
    <form method="post" action="<?php echo WEB_URL; ?>concierge/security_module.php">
      <input type="hidden" name="quick_security_update" value="1">
      <input type="hidden" name="seq_module_id" id="quick_seq_module_id" value="">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="quickSecurityUpdateModalLabel">Quick Status Update</h4>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="quick_seq_action_taken">Action Taken :</label>
            <select class="form-control" name="seq_action_taken" id="quick_seq_action_taken">
              <option value="open">Open</option>
              <option value="closed">Closed</option>
            </select>
          </div>
          <div class="form-group">
            <label for="quick_seq_remarks">Remarks :</label>
            <textarea class="form-control" name="seq_remarks" id="quick_seq_remarks" rows="4"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script type="text/javascript">
  function deleteTicket(Id){
    var iAnswer = confirm("Are you sure you want to delete this incident ?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL; ?>concierge/security_module.php?id=' + Id;
    }
  }
    
  $( document ).ready(function() {
    setTimeout(function() {
        $("#me").hide(700);
        $("#you").hide(700);
        $("#me_void").hide(700);
    }, 7000);

    var tablecheck=$('.seq_lists').DataTable( {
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

    $('body').on('click', '.quick-security-update', function(){
      $('#quick_seq_module_id').val($(this).data('id'));
      $('#quick_seq_action_taken').val($(this).data('action'));
      $('#quick_seq_remarks').val($(this).data('remarks') || '');
      $('#quickSecurityUpdateModal').modal('show');
    });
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
