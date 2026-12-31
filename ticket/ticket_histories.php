<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Ticket History'",$link);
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
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Ticket History'",$link);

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

  $sqlx= "DELETE FROM `ticket_history` WHERE tck_his_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 
    
  
  $delinfo = 'block';
}

/*if(isset($_GET['v_id']) && $_GET['v_id'] != '' && $_GET['v_id'] > 0){
  if($_SESSION['login_type'] != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Tickets'",$link);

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

if(isset($_GET['srh_tck_date']) && $_GET['srh_tck_date']){ } else {
  // $_GET['srh_tck_date'] = date('Y-m-d');
}
?>
<!-- Content Header (Page header) -->
<style>
    .content-header > .breadcrumb{
        right:200px;
    }
</style>
<section class="content-header gj_lead_sec">
  <h1>Tickets History List</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
    <li class="active">Ticket History List</li>
  </ol>

  <div class="topbackplusaddzzq gj_gen_invs">
    <a class="btn btn-primary gj_add_tck_but" data-toggle="tooltip" href="<?php echo WEB_URL.'ticket/add_ticket_history.php?tck_id='.$_GET['tck_id']; ?>" data-original-title="Generate History">Generate History</a>

    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "ticket/ticket_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a>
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
      Void Ticket successfully </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info input-main dt-none">
      <div class="box-header">
        <h3 class="box-title">Ticket History</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body">    
        <table class="table checklists tck_his_lists table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Ticket Code</th>
              <th>History Date</th>
              <th>User Name</th>
              <th>Action Type</th>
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

              /*if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
                $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
              }

              if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
                $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
              }

              if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
                $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
              }

              if(isset($_GET['srh_tck_status']) && $_GET['srh_tck_status']){
                $hs_sts_qry=" AND a.tck_his_status='".$_GET['srh_tck_status']."'";
              }

              if(isset($_GET['srh_tck_date']) && $_GET['srh_tck_date']){
                $s_date = date('Y-m-d', strtotime($_GET['srh_tck_date']));
                $hs_date_qry=" AND a.ticket_date <='".$s_date."' AND a.ticket_date >='".$s_date."'";
              }*/

              $result = mysql_query("SELECT a.*, tickets_table.ticket_no, staff.s_name FROM ticket_history as a LEFT JOIN staff ON staff.staff_id = a.tck_his_staff LEFT JOIN tickets_table ON tickets_table.ticket_id = a.ticket_id WHERE a.tck_his_id IS NOT NULL AND a.ticket_id=".$_GET['tck_id'].$hs_date_qry.$hs_clx_qry.$hs_flr_qry.$hs_unt_qry.$hs_sts_qry);
              
              while($row = mysql_fetch_array($result)){
                
              ?>
                <tr>
                  <td>
                    <?php echo $row['ticket_no']; ?>
                  </td>
                    
                  <td>
                    <?php if($row['tck_his_date']) {
                      echo gw_date('d-m-Y', gw_strtotime($row['tck_his_date']));
                    } else {
                      echo "-----";
                    } ?>
                  </td>

                  <td>
                    <?php echo $row['s_name']; ?>
                  </td>                     

                  <td>
                    <?php 
                    if(gw_num($row['tck_his_action_type']) == 1) {
                      echo "Fixed";
                    } else if(gw_num($row['tck_his_action_type']) == 2) {
                      echo "Not Fixed";
                    } else if(gw_num($row['tck_his_action_type']) == 3) {
                      echo "Pending";
                    } else {
                      echo "-----";
                    }
                    ?>                  
                  </td>  

                  <td>
                    <?php 
                    if(gw_num($row['tck_his_status']) == 1) {
                      echo "Open";
                    } else if(gw_num($row['tck_his_status']) == 2) {
                      echo "Closed";
                    } else {
                      echo "-----";
                    }
                    ?>                  
                  </td>  
                 
                    <td>
                        <?php if(gw_num($row['tck_his_status']) == 1) { ?>
                            <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'ticket/add_ticket_history.php?id='.$row['tck_his_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } else { ?>
                            <a class="btn btn-primary" disabled data-toggle="tooltip" href="javascript:void(0);" data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                        <?php } ?>

                        <?php if(gw_num($row['tck_his_status']) == 1) { ?>
                            <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteTicket(<?php echo $row['tck_his_id']; ?>, <?php echo $row['ticket_id']; ?>);" href="javascript:void(0);" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        <?php } else { ?>
                          <a class="btn btn-danger" data-toggle="tooltip" disabled href="javascript:void(0);" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                        <?php } ?>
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
  function deleteTicket(Id, Tck){
    var iAnswer = confirm("Are you sure you want to delete this history ?");
    if(iAnswer){
      window.location = '<?php echo WEB_URL; ?>ticket/ticket_histories.php?id=' + Id + '&tck_id=' + Tck;
    }
  }
    
  $( document ).ready(function() {
    setTimeout(function() {
        $("#me").hide(700);
        $("#you").hide(700);
        $("#me_void").hide(700);
    }, 7000);

    var tablecheck=$('.tck_his_lists').DataTable( {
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