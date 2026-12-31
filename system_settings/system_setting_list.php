<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'System Settings'",$link);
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
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'System Settings'",$link);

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

  $resulting = mysql_query("SELECT * FROM system_setting_table WHERE sys_set_id='$_GET[id]'",$link);
  if($rowcheck = mysql_fetch_array($resulting)) {
    $sqlx= "DELETE FROM `system_setting_table` WHERE sys_set_id = ".$_GET['id'];
    mysql_query($sqlx,$link); 
    $sqlxx= "DELETE FROM `staff` WHERE staff_id = ".$rowcheck['sys_set_user_id'];
    mysql_query($sqlxx,$link);
  }

    
  
  $delinfo = 'block';
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}

if(isset($_GET['m']) && $_GET['m'] == 'add_mail'){
  $addinfo = 'block';
  $msg = 'Added & Details mail send Successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}

if(isset($_GET['srh_sys_set_date']) && $_GET['srh_sys_set_date']){ } else {
  // $_GET['srh_sys_set_date'] = date('Y-m-d');
}

if($_GET['status'] AND $_GET['staff_id']){
    $status = $_GET['status'];
    $id = $_GET['staff_id'];
   // echo "sdsd";
   $sql_update_x="UPDATE `staff` set s_status = '".$status."' where staff_id= '" . (int)$id . "'"; 
   $d=   mysql_query($sql_update_x, $link);  
 //die(json_encode($d));
   //echo "Updated Successfully";
}


$form_url = WEB_URL . 'system_settings/system_setting_list.php';
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>SAAS Module</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
    <li class="active">SAAS Module</li>
  </ol>

  <div class="topbackplusaddzzq gj_gen_invs an_syuizteming">
    <a class="btn btn-primary gj_add_sys_set_but" data-toggle="tooltip" href="<?php echo WEB_URL.'system_settings/add_system_setting.php'; ?>" data-original-title="Add System Settings">Add Business Owner</a>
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
        <h3 class="box-title">System Settings</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body">    
        <div class="gj_sys_set_filter">
          <!-- <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
            <div class="box-body">
              <div class="form-group">
                <label for="srh_sys_set_date">Date :</label>

                <input type="date" id="srh_sys_set_date" name="srh_sys_set_date" value="<?php if(isset($_GET['srh_sys_set_date']) && $_GET['srh_sys_set_date']){ echo $_GET['srh_sys_set_date']; } ?>" class="gj_srh_sys_set_date form-control">
              </div>

              <div class="form-group">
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
              
              <div class="form-group">
                <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

                <label for="floorselect">Sub Division :</label>
                <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
                  <option value="">All</option>
                </select>
              </div>

              <div class="form-group">
                <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

                <label for="unitselect">Unit :</label>
                <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
                  <option value="">All</option>
                </select>
              </div>

              <div class="form-group">
                <label for="srh_sys_set_status">Status :</label>
                <select id="srh_sys_set_status" name="srh_sys_set_status" class="gj_srh_sys_set_status form-control">
                  <option value="">All</option>
                  <option <?php if(isset($_GET['srh_sys_set_status']) && gw_num($_GET['srh_sys_set_status']) == 1) { echo "selected"; } ?> value="1">Pending</option>
                  <option <?php if(isset($_GET['srh_sys_set_status']) && gw_num($_GET['srh_sys_set_status']) == 2) { echo "selected"; } ?> value="2">In Progress</option>
                  <option <?php if(isset($_GET['srh_sys_set_status']) && gw_num($_GET['srh_sys_set_status']) == 2) { echo "selected"; } ?> value="3">Returned to Customer</option>
                  <option <?php if(isset($_GET['srh_sys_set_status']) && gw_num($_GET['srh_sys_set_status']) == 2) { echo "selected"; } ?> value="4">Complete</option>
                </select>
              </div>

              <div class="form-group fars gj_sys_set_filter_button">
                <input type="submit" value="Submit" class="btn btn-success"/>
              </div> 
            </div>
          </form>   -->
        </div>

        <table class="table checklists sys_set_lists table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Contact No</th>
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

              /*if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
              }

              if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
                $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
                $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
              }

              if(isset($_GET['srh_sys_set_status']) && $_GET['srh_sys_set_status']){
                $hs_sts_qry=" AND a.sys_set_status='".$_GET['srh_sys_set_status']."'";
              }

              if(isset($_GET['srh_sys_set_date']) && $_GET['srh_sys_set_date']){
                $s_date = date('Y-m-d', strtotime($_GET['srh_sys_set_date']));
                $hs_date_qry=" AND a.sys_set_date <='".$s_date."' AND a.sys_set_date >='".$s_date."'";
              }*/

              $result = mysql_query("SELECT a.*, staff.* FROM system_setting_table as a LEFT JOIN staff ON staff.staff_id = a.sys_set_user_id WHERE a.sys_set_id IS NOT NULL".$hs_date_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sts_qry);
              
              while($row = mysql_fetch_array($result)){
                
              ?>
                <tr>
                  <td>
                    <?php echo $row['s_name']; ?>
                  </td>

                  <td>
                    <?php echo $row['s_email']; ?>
                  </td>

                  <td>
                    <?php echo $row['s_contact']; ?>
                  </td> 
                 
                    <td>
                        <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'system_settings/add_system_setting.php?id='.$row['sys_set_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteReq(<?php echo $row['sys_set_id']; ?>);" href="javascript:void(0);" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        
                            
                                <select  class="form-control"name="s_status" id="s_status" onchange="statusChange(<?php echo $row['staff_id']; ?>)">
                                  
                                  <option <?php  if(gw_num($row['s_status']) == 1 ){ echo "selected"; } ?> value='1'>Active</option>
                                  <option <?php  if(gw_num($row['s_status']) == 2 ){ echo "selected"; }?> value='2'>Deactive</option>              
                                </select>                   
                             
                            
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
  
  function statusChange(id){
     // alert(id)
    var status = $('#s_status').val();
    if(status== 1){
      window.location = '<?php echo WEB_URL; ?>system_settings/system_setting_list.php?status=' + status +'&staff_id=' + id;  
    }else{
        window.location = '<?php echo WEB_URL; ?>system_settings/system_setting_list.php?status=' + status +'&staff_id=' + id;
    }
    
    //alert(status)
  }
  
  
  
  
  
  function deleteReq(Id){
    var iAnswer = confirm("Are you sure you want to delete ?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL; ?>system_settings/system_setting_list.php?id=' + Id;
    }
  }
    
  $( document ).ready(function() {
    setTimeout(function() {
        $("#me").hide(700);
        $("#you").hide(700);
        $("#me_void").hide(700);
    }, 7000);

    var tablecheck=$('.sys_set_lists').DataTable( {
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