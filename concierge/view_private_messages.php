<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Private Messages'",$link);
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

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$voidinfo = 'none';
$msg = "";

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}

if(isset($_GET['srh_pm_date']) && $_GET['srh_pm_date']){ } else {
  // $_GET['srh_pm_date'] = date('Y-m-d');
}
?>
<!-- Content Header (Page header) -->
<!--gj_lead_sec-->
<section class="content-header ">
  <h1>View Message</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
    <li class="active">View Message </li>
  </ol>

  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "concierge/private_messages_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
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
      Void Private Message successfully </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info input-main">
      <div class="box-header">
        <h3 class="box-title">View Message</h3>
      </div>
      <!-- /.box-header -->
      
      <?php  
        $pm_id = 0;

        if(isset($_GET['id']) && $_GET['id']) {
          $pm_id = $_GET['id'];
          
          $result = mysql_query("SELECT a.*, tbl_add_building_info.ownername, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no, tbl_add_unit.unit_owner_type, tbl_contract.contreact_ref_no, tbl_add_owner.o_name FROM concierge_private_messages as a LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.pm_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_id = a.pm_contract LEFT JOIN tbl_add_owner ON tbl_add_owner.ownid = a.pm_owner WHERE a.pm_id = ".$pm_id);
                
          if($row = mysql_fetch_array($result)){
            if(gw_num($row['unit_owner_type']) == 0) {
              $resultdeveloper = mysql_query("SELECT * FROM tbl_add_admin WHERE aid='".$row['ownername']."'");  
              if($rowdev = mysql_fetch_array($resultdeveloper)) {
                $row['o_name'] = $rowdev['name'];
              }
            }
          } ?>

          <div class="box-body">    
            <div class="gj_pm_filter">
              <div class="box-body">
                <div class="form-group">
                  <label for="srh_pm_date">Complex : <?php echo $row['complex']; ?></label>
                </div>

                <div class="form-group">
                  <label for="srh_pm_date">Sub Division : <?php echo $row['flr_no']; ?></label>
                </div>

                <div class="form-group">
                  <label for="srh_pm_date">Unit : <?php echo $row['unit_no']; ?></label>
                </div>

                <div class="form-group">
                  <label for="srh_pm_date">Contract ID : <?php echo $row['contreact_ref_no']; ?></label>
                </div>

                <div class="form-group">
                  <label for="srh_pm_date">Priority : 
                    <?php if(gw_num($row['pm_priority']) == 1) {
                      echo 'Low';
                    } else if(gw_num($row['pm_priority']) == 2) {
                      echo 'Medium';
                    } else if(gw_num($row['pm_priority']) == 3) {
                      echo 'High';
                    } else {
                      echo '-----';
                    } ?>                      
                  </label>
                </div>

                <div class="form-group">
                  <label for="srh_pm_date">Message Type : 
                    <?php if(gw_num($row['pm_msg_type']) == 1) {
                      echo 'To Owner';
                    } else if(gw_num($row['pm_msg_type']) == 2) {
                      echo 'To Guest';
                    } else {
                      echo '-----';
                    } ?>                      
                  </label>
                </div>

                <div class="form-group">
                  <label for="srh_pm_date">Guest Name : <?php echo $row['pm_guest_name']; ?></label>
                </div>

                <div class="form-group">
                  <label for="srh_pm_date">Contact No : <?php echo $row['pm_contact_no']; ?></label>
                </div>

                <div class="form-group">
                  <label for="srh_pm_date">Email : <?php echo $row['pm_email']; ?></label>
                </div>

                <div class="form-group">
                  <label for="srh_pm_date">Date : <?php echo gw_date('d-m-Y', gw_strtotime($row['created_at'])); ?></label>
                </div>

                <div class="form-group">
                  <label for="srh_pm_date">Subject : <?php echo $row['pm_subject']; ?></label>
                </div>

                <div class="col-xs-12">
                  <label for="srh_pm_date">Message : </label>

                  <div><?php echo $row['pm_message']; ?></div>
                </div>

                <div class="col-xs-12">
                  <label for="srh_pm_date">Attchments : </label>

                  <?php 
                  $ach_image = WEB_URL . 'img/no_image.jpg';

                  $result_aimgs = mysql_query("SELECT a.* FROM concierge_pm_msg_attachments as a WHERE a.pm_id=".$pm_id);
                  while($res_acimg = mysql_fetch_array($result_aimgs)) { 
                    if($res_acimg['pm_attachment'] != ''){
                      $ach_image = WEB_URL . 'img/upload/pm_atts/' . $res_acimg['pm_attachment'];
                    } ?>

                    <div class="gj_vw_ach_emb_div">
                      <embed class="gj_vw_pm_embed_doc" src="<?php echo $ach_image; ?>" style="width: 100px;height: 100px;"></embed>
                    </div>
                  <?php } ?>
                </div> 
              </div>  
            </div>         
          </div>
        <?php } else {
          echo "Data Not Dound";
        } ?>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<script type="text/javascript">
  $( document ).ready(function() {
    setTimeout(function() {
        $("#me").hide(700);
        $("#you").hide(700);
        $("#me_void").hide(700);
    }, 7000);

    var tablecheck=$('.pm_lists').DataTable( {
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