<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

include('../qr_code/qrlib.php');

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Parkings'",$link);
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

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}

if(isset($_GET['srh_park_date']) && $_GET['srh_park_date']){ } else {
  // $_GET['srh_park_date'] = date('Y-m-d');
}
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>Parking QR View</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
    <li class=""><a href="<?php echo WEB_URL?>concierge/parking_list.php"><i class="fa fa-dashboard"></i>Parking List</a></li>
    <li class="active">Parking QR View</li>
  </ol>

  <div class="topbackplusadd"> <a style="float: right;margin-right: 10px;" class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "concierge/parking_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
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
      Void Parking successfully </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">QR View</h3>
      </div>
      <!-- /.box-header -->
      
      <?php  
        $park_id = 0;
        $file = '';
        $park_qr_code_image = WEB_URL . 'img/no_image.jpg';

        if(isset($_GET['park_id']) && $_GET['park_id']){
          $park_id = $_GET['park_id'];
        }

        $resulting = mysql_query("SELECT a.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_add_unit.unit_no, parking_spots.ps_code, parking_types.pt_type FROM parkings as a LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = a.park_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN parking_types ON parking_types.pt_id = a.park_type LEFT JOIN parking_spots ON parking_spots.ps_id = a.park_spot WHERE park_id=".$park_id,$link);
        $rowcheck = mysql_fetch_array($resulting);
        if($rowcheck) {
          $PNG_WEB_DIR = ROOT_PATH . 'qr_code/temp/';
          // echo $PNG_WEB_DIR;die();

          if (!file_exists($PNG_WEB_DIR)) {
            mkdir($PNG_WEB_DIR);
          }

          // $filename = $PNG_WEB_DIR.'parking_qr.png';
          $file = 'parking_qr.png';
          $filename = $PNG_WEB_DIR.$file;

          $park_stas = "Open";
          if(gw_num($rowcheck['park_status']) == 2) {
            $park_stas = "Closed";
          }

          // we building raw data
          $codeContents  = 'BEGIN:VCARD'."\n";
          $codeContents .= 'Parking Code:'.$rowcheck['park_code']."\n";
          $codeContents .= 'Parking From Date:'.gw_date('d-m-Y h:i A', gw_strtotime($rowcheck['park_from_date_time']))."\n";
          $codeContents .= 'Parking To Date:'.gw_date('d-m-Y h:i A', gw_strtotime($rowcheck['park_to_date_time']))."\n";
          $codeContents .= 'Parking Type:'.$rowcheck['pt_type']."\n";
          $codeContents .= 'Parking Spot:'.$rowcheck['ps_code']."\n";
          $codeContents .= 'Parking Complex:'.$rowcheck['complex']."\n";
          $codeContents .= 'Parking Sub Division:'.$rowcheck['flr_no']."\n";
          $codeContents .= 'Parking Unit:'.$rowcheck['unit_no']."\n";
          $codeContents .= 'Access Card No:'.$rowcheck['park_access_card_no']."\n";
          $codeContents .= 'Total Time:'.$rowcheck['park_total_time'].' Mins'."\n";
          $codeContents .= 'Amount Pay:$ '.$rowcheck['park_amount_pay']."\n";
          $codeContents .= 'Status:'.$park_stas."\n";
          $codeContents .= 'END:VCARD';

          // $codeContents .= 'PHOTO;JPEG;ENCODING=BASE64:'.$c_photo."\n";
          // generating
          // QRcode::png($codeContents, $filename, QR_ECLEVEL_L, 3);
          QRcode::png($codeContents, $filename, 'H', 8);

          $park_qr_code_image = WEB_URL . 'qr_code/temp/' . $file;
        }
      ?>

      <div class="box-body"> 
        <div class="gj_park_qr_view_all_div">
          <div class="gj_park_qr_view_sec" id="gj_park_qr_view_sec">
            <h4 class="gj_qr_site_hd">ESMART PMS</h4>
            <h6 class="gj_qr_sec_hd">Parking Ticket</h6>

            <div class="gj_qr_img_div">
              <img src="<?php echo $park_qr_code_image; ?>" style="height:100px;width:100px;">
            </div>

            <p class="gj_qr_dets">Slot No : <?php echo $rowcheck['ps_code']; ?></p>
            <p class="gj_qr_dets">From : <?php echo gw_date('d-m-Y h:i A', gw_strtotime($rowcheck['park_from_date_time'])); ?></p>
            <p class="gj_qr_dets">To : <?php echo gw_date('d-m-Y h:i A', gw_strtotime($rowcheck['park_to_date_time'])); ?></p>
            <p class="gj_qr_dets">Duration : <?php echo $rowcheck['park_total_time']; ?> Mins</p>
            <p class="gj_qr_dets">Amount : $ <?php echo $rowcheck['park_amount_pay']; ?></p>
          </div> 

          <div class="gj_print_div">
            <button type="button" class="btn btn-primary gj_qr_print">Print</button>
          </div>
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
  $( document ).ready(function() {
    setTimeout(function() {
        $("#me").hide(700);
        $("#you").hide(700);
        $("#me_void").hide(700);
    }, 7000);

    var tablecheck=$('.park_lists').DataTable( {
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

  $('body').on('click', '.gj_qr_print', function(event){
      var printContents = document.getElementById('gj_park_qr_view_sec').innerHTML;
      var originalContents = document.body.innerHTML;

      document.body.innerHTML = printContents;

      window.print();

      document.body.innerHTML = originalContents;
  });
</script>
<?php include('../footer.php'); ?>