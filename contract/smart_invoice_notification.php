<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitors_report.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Smart Invoice Notification'",$link);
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

$v_date =  "";
$month_id = "";
$xyear = "";
$button_text=$_data['submit'];

if(isset($_GET['issue_date'])){
  $v_date = $_GET['issue_date'];
}
if(isset($_GET['mid'])){
  $month_id = $_GET['mid'];
}
if(isset($_GET['xyear'])){
  $xyear = $_GET['xyear'];
}

$form_url = WEB_URL . "contract/smart_invoice_notification.php";
?>

<section class="content-header">
  <h1>Smart Invoice Notification</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><a href="<?php echo WEB_URL?>contract/smart_invoice_notification.php">Report</a></li>
    <li class="active">Smart Invoice Notification</li>
  </ol>     
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-md-12">
 
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Smart Invoice Notification</h3>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body">
          <!-- <div class="form-group">
            <label for="srh_complex">Complex :</label>
            <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control">
                <option value="">All</option>
                <option value="">Select Complex</option>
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
          </div> -->
          
          <!-- <div class="form-group">
            <input type="hidden" name="srh_floor_hdn" value="<?php if(isset($_GET['srh_floor']) && $_GET['srh_floor']){ echo $_GET['srh_floor']; } ?>" class="gj_srh_floor_hdn">

            <label for="floorselect">Sub Division :</label>
            <select id="floorselect" name="srh_floor" class="gj_srh_floor form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>

          <div class="form-group">
            <input type="hidden" name="srh_unit_hdn" value="<?php if(isset($_GET['srh_unit']) && $_GET['srh_unit']){ echo $_GET['srh_unit']; } ?>" class="gj_srh_unit_hdn">

            <label for="unitselect">Unit :</label>
            <select id="unitselect" name="srh_unit" class="gj_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div> -->

          <div class="form-group">
            <label for="srh_not_sts">Notification Type :</label>
            <select id="srh_not_sts" name="srh_not_sts" class="gj_srh_not_sts form-control">
                <option value="">All</option>
                <option <?php if(isset($_GET['srh_not_sts']) && gw_num($_GET['srh_not_sts'])==1){ echo "selected"; } ?> value="1">Daily</option>
                <option <?php if(isset($_GET['srh_not_sts']) && gw_num($_GET['srh_not_sts'])==2){ echo "selected"; } ?> value="2">Weekly</option>
                <option <?php if(isset($_GET['srh_not_sts']) && gw_num($_GET['srh_not_sts'])==3){ echo "selected"; } ?> value="3">Monthly</option>
            </select>
          </div>


          <div class="form-group fars buttonrightclass">
            <input type="submit" value="<?php echo $button_text;?>" class="btn btn-success ouis ppp"/>
          </div> 
        </div>
      </form>
      <!-- /.box-body -->
    </div>    
    <!-- /.box -->

    <?php  
        $srh_not_sts_qry='';
        /*$hs_date_qry='';
        $hs_flr_qry='';
        $hs_unt_qry='';
        $hs_unt_pfl_qry='';

        if(isset($_GET['srh_complex']) && $_GET['srh_complex']){
          $hs_clx_qry=" AND tbl_add_building_info.bldid='".$_GET['srh_complex']."'";
        }

        if(isset($_GET['srh_floor']) && $_GET['srh_floor']){
          $hs_flr_qry=" AND tbl_building_floor.building_floor_id='".$_GET['srh_floor']."'";
        }

        if(isset($_GET['srh_unit']) && $_GET['srh_unit']){
          $hs_unt_qry=" AND tbl_add_unit.uid='".$_GET['srh_unit']."'";
        }

        if(isset($_GET['srh_unit_profile']) && $_GET['srh_unit_profile']){
          $hs_unt_pfl_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['srh_unit_profile']."'";
        }*/

        if(isset($_GET['srh_not_sts']) && $_GET['srh_not_sts']){
          $srh_not_sts_qry=" AND e.contract_notification='".$_GET['srh_not_sts']."'";
        }
        
        $result = mysql_query("SELECT b.*,e.* FROM tbl_contract e left join tbl_checklist_history a on a.checlist_his_id = e.contract_booking_id left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id WHERE e.contract_id IS NOT NULL".$srh_not_sts_qry,$link);
      ?>

      <table class="table sakotable_x_gj table-bordered table-striped dt-responsive">
          <thead>
              <tr>
                <th>Contract ID</th>
                <th>Unit No</th>
                <th>From Date</th>
                <th>To Date</th>
                <th>Customer</th>
              </tr>
          </thead>
          <tbody>
              <?php $i = 1; ?>
              <?php while($row = mysql_fetch_array($result)){ 
                $billing_unit_no = '';
                $billing_from = '';
                $billing_to = '';
                $sel_bill_cycle=mysql_query("SELECT * FROM contract_billing WHERE contract_id='".$row['contract_id']."'",$link); 
                if($row_bill_cycle = mysql_fetch_array($sel_bill_cycle)){
                  $billing_unit_no = $row_bill_cycle['billing_unit_no'];
                  $billing_from = gw_date('Y-m-d', gw_strtotime($row_bill_cycle['billing_from']));
                  $billing_to = gw_date('Y-m-d', gw_strtotime($row_bill_cycle['billing_to']));
                }
                ?>
                  <tr>
                      <td><?php echo $row['contreact_ref_no']; ?></td>
                      <td><?php echo $billing_unit_no; ?></td>
                      <td><?php echo $billing_from; ?></td>
                      <td><?php echo $billing_to; ?></td>
                      <td><?php echo $row['checklist_salutation'].' '.$row['checklist_name']; ?></td>
                  </tr>

                  <?php $i = gw_num($i)+1; ?>
              <?php } ?>
          </tbody>
      </table>
  </div>
</div>  
<!-- /.row -->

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

  $('.sakotable_x_gj').DataTable( {
      dom: 'Bfrtip',
      buttons: [
        {
          extend: 'excel',
          orientation: 'landscape',
          pageSize: 'LEGAL'
        },
        {
          extend: 'csv',
          orientation: 'landscape',
          pageSize: 'LEGAL'
        },
        {
          extend: 'print',
          orientation: 'landscape',
          pageSize: 'LEGAL'
        },
        {
          extend: 'pdf',
          orientation: 'landscape',
          pageSize: 'LEGAL'
        }
      ],
      aaSorting: [[0, 'asc']],
      select: true
  } );
</script>

<?php include('../footer.php'); ?>
