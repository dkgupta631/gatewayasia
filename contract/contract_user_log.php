<?php require_once __DIR__ . '/../php_compat.php'; 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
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

$form_url = WEB_URL . "contract/contract_user_log.php";

require_once __DIR__ . '/contract_activity_log.php';
$log_contract = isset($_GET['con_id']) ? (int)$_GET['con_id'] : 0;
$log_head = $log_contract ? gateway_contract_activity_snapshot($log_contract, $link) : array('fields' => array());
$log_value = function ($label) use ($log_head) {
  return isset($log_head['fields'][$label]) ? $log_head['fields'][$label][0] : '';
};
$log_ref = $log_value('Contract No');
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_lead_sec">
  <h1>User Log</h1>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">User Log List</li>
  </ol>
  <div class="topbackplusadd">
    <!-- <a class="btn btn-primary gj_add_deal_but" data-toggle="tooltip" href="<?php echo WEB_URL.'invoice/generate_invoice.php'; ?>" data-original-title="Generate Invoice">Generate Invoice</a> -->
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
      Void Invoice successfully </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>

    <!-- <div class="gj_filt_invoice">
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data"> 
        <div class="gj_srh_complex_sec">
          <select id="buildingselect" name="srh_complex" class="gj_srh_complex">
              <option value="">Select Complex</option>
                <?php
                $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                  while($buildrow = mysql_fetch_array($buildings)){ ?>
                  <option value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                <?php
                  }
                  ?>
          </select>

          <select id="floorselect" name="srh_section" class="srh_section">
            <option value="">Select Sub Division</option>
          </select>
          
          <select id="unitselect" name="srh_unit" class="gj_srh_unit">
            <option value="">Select Unit</option>
          </select>
        </div>

        <select name="srh_sale_type" id="srh_sale_type" class="gj_srh_sale_type">
          <option value=""> Select Type</option>
          <option value="Rent"> Rent </option>
          <option value="Sale"> Sale </option>
          <option value="Both"> Both </option>
        </select>

        <select name="srh_inv_status" id="srh_inv_status" class="gj_srh_inv_status">
            <option value=""> Select Invoice Type</option>
            <option value="1"> Unpaid</option>
            <option value="2"> Paid</option>
            <option value="3"> Partial</option>
            <option value="4"> Bad Dept</option>
            <option value="5"> Void</option>
        </select> 

        <input type="text" name="srh_cust_no" id="srh_cust_no" class="gj_srh_cust_no" placeholder="Contact No">

        <input type="hidden" name="rec_id" id="rec_id" class="gj_rec_id" value="<?php if(isset($_GET['rec_id']) && $_GET['rec_id']) { echo $_GET['rec_id']; } ?>" placeholder="Rec Id">

        <input type="hidden" name="inv_type" id="inv_type" class="gj_inv_type" value="<?php if(isset($_GET['inv_type']) && $_GET['inv_type']) { echo $_GET['inv_type']; } ?>" placeholder="Inv Type Id">

        <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button>
      </form>
    </div> -->
    
    <?php if ($log_ref !== '') {
      $log_period = gw_trim($log_value('Start date') . ' – ' . $log_value('End date'), ' –');
      $log_info = array('Type' => $log_value('Contract type'), 'Complex' => $log_value('Complex'), 'Unit' => $log_value('Unit'), 'Period' => $log_period);
      $log_stage = $log_value('Contract stage');
    ?>
    <style>
      .gw-loghead{display:flex;flex-wrap:wrap;align-items:center;gap:14px 36px;background:#fff;border:1px solid #dfe5ef;border-left:5px solid #364978;border-radius:10px;box-shadow:0 2px 8px rgba(31,45,77,.07);padding:16px 22px;margin-bottom:18px}
      .gw-loghead-main{display:flex;align-items:center;gap:14px}
      .gw-loghead-icon{flex:0 0 44px;height:44px;border-radius:10px;background:#364978;color:#fff;display:flex;align-items:center;justify-content:center;font-size:20px}
      .gw-loghead-label{font-size:12px;color:#6b7488;line-height:1.4}
      .gw-loghead-no{font-size:20px;font-weight:700;color:#1f2d4d;line-height:1.25}
      .gw-loghead-value{font-size:14px;font-weight:600;color:#1f2d4d}
      .gw-loghead-stage{margin-left:auto;padding:4px 16px;border-radius:14px;font-size:13px;font-weight:600;background:#eceff5;color:#4a5368}
      .gw-loghead-open{background:#e0f5e7;color:#1a7f3c}
      .gw-loghead-closed{background:#fde5e5;color:#c62828}
    </style>
    <div class="gw-loghead">
      <div class="gw-loghead-main">
        <span class="gw-loghead-icon"><i class="fa fa-file-text-o"></i></span>
        <div>
          <div class="gw-loghead-label">Contract No.</div>
          <div class="gw-loghead-no"><?php echo gw_htmlspecialchars($log_ref, ENT_QUOTES, 'UTF-8'); ?></div>
        </div>
      </div>
      <?php foreach ($log_info as $label => $value) { if ($value === '') { continue; } ?>
      <div>
        <div class="gw-loghead-label"><?php echo $label; ?></div>
        <div class="gw-loghead-value"><?php echo gw_htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?></div>
      </div>
      <?php } ?>
      <?php if ($log_stage !== '') { ?><span class="gw-loghead-stage gw-loghead-<?php echo gw_htmlspecialchars(strtolower($log_stage), ENT_QUOTES, 'UTF-8'); ?>"><?php echo gw_htmlspecialchars($log_stage, ENT_QUOTES, 'UTF-8'); ?></span><?php } ?>
    </div>
    <?php } ?>

    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">User Log</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body">           
        <style>
          .gw-act td{vertical-align:top!important}
          .gw-act .gw-act-user{font-weight:600;color:#1f2d4d}
          .gw-act .gw-act-sub{color:#6b7488;font-size:13px}
          .gw-act .gw-act-badge{display:inline-block;padding:2px 12px;border-radius:12px;font-size:12px;font-weight:600;margin-bottom:4px}
          .gw-act .gw-act-update{background:#e3edff;color:#1d5fd1}
          .gw-act .gw-act-create{background:#e0f5e7;color:#1a7f3c}
          .gw-act .gw-act-delete{background:#fde5e5;color:#c62828}
          .gw-act .gw-act-title{font-weight:600;color:#1f2d4d}
          .gw-act .gw-act-line{color:#4a5368;font-size:13px;overflow-wrap:anywhere}
        </style>
        <table class="table checklists inv_lists gw-act table-bordered table-striped dt-responsive" style="width:100%">
          <thead>
            <tr>
              <th style="width:32%">User / Date</th>
              <th>Activity Details</th>
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
            require_once __DIR__ . '/contract_template_choice.php';
            $activities = array();

            $stamps = gateway_activity_rows("SELECT a.*, c.contreact_ref_no FROM contract_user_stamp a
              LEFT JOIN tbl_contract c ON c.contract_id = a.contract_id" . ($log_contract ? " WHERE a.contract_id=$log_contract" : ''), $link);
            foreach ($stamps as $row) {
              $module = gw_trim($row['module']);
              $action = 'Update';
              if ($module === 'Add') {
                $action = 'Create';
                $lines = array('Created a new contract');
              } else if (gw_stripos($module, 'Imported') === 0) {
                $action = 'Create';
                $lines = array($module);
              } else if ($module === 'Edit') {
                $lines = isset($row['details']) && $row['details'] !== ''
                  ? gw_explode("\n", $row['details']) : array('Edited the contract (changed fields were not recorded)');
              } else {
                if (gw_stripos($module, 'Delete') === 0) { $action = 'Delete'; }
                $lines = array($module);
              }
              $who = gateway_contract_activity_user($row['created_user_type'], $row['created_user'], $link);
              $activities[] = array('at' => (int)gw_strtotime($row['created_at']), 'id' => (int)$row['con_user_stamp_id'], 'user' => $who[0], 'role' => $who[1],
                'action' => $action, 'ref' => $row['contreact_ref_no'], 'lines' => $lines);
            }

            // Contract template changes are saved in their own log (contract_template_choice.php).
            $documents = gateway_template_contract_documents();
            $choices = gateway_activity_rows("SELECT l.*, c.contreact_ref_no FROM tbl_contract_template_choice_log l
              LEFT JOIN tbl_contract c ON c.contract_id = l.contract_id" . ($log_contract ? " WHERE l.contract_id=$log_contract" : ''), $link);
            foreach ($choices as $row) {
              $old = $row['old_template_key']; $new = $row['template_key'];
              $old = $old == '' ? '(empty)' : (isset($documents[$old]) ? $documents[$old]['name'] : $old);
              $new = isset($documents[$new]) ? $documents[$new]['name'] : $new;
              $who = gateway_contract_activity_user($row['changed_by_type'], $row['changed_by'], $link);
              $activities[] = array('at' => (int)gw_strtotime($row['changed_at']), 'id' => (int)$row['log_id'], 'user' => $row['changed_by_name'] != '' ? $row['changed_by_name'] : $who[0],
                'role' => $who[1], 'action' => 'Update', 'ref' => $row['contreact_ref_no'], 'lines' => array('Contract template: ' . $old . ' → ' . $new));
            }

            usort($activities, function ($a, $b) {
              if ($a['at'] !== $b['at']) { return gw_rel($a['at'] , '<',  $b['at']) ? 1 : -1; }
              return gw_num($b['id']) - gw_num($a['id']);
            });
            $esc = function ($value) { return gw_htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); };
            foreach ($activities as $activity) { ?>
            <tr>
              <td data-order="<?php echo $activity['at']; ?>">
                <div class="gw-act-user"><?php echo $esc($activity['user']); ?></div>
                <?php if ($activity['role'] !== '') { ?><div class="gw-act-sub"><?php echo $esc($activity['role']); ?></div><?php } ?>

                <div class="gw-act-sub"><?php echo $activity['at'] ? gw_date('d M Y · h:i A', $activity['at']) : '-----'; ?></div>
              </td>
              <td>
                <span class="gw-act-badge gw-act-<?php echo strtolower($activity['action']); ?>"><?php echo $activity['action']; ?></span>
                <?php if ($log_ref === '') { // all contracts listed together: each row needs its number ?>
                <div class="gw-act-title">Contract · <?php echo $esc($activity['ref']); ?></div>
                <?php } ?>
                <?php foreach ($activity['lines'] as $line) { ?>
                <div class="gw-act-line"><?php echo $esc($line); ?></div>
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
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(700);
      $("#you").hide(700);
      $("#me_void").hide(700);
  }, 7000);

var logTitle = <?php echo json_encode('User Log' . ($log_ref !== '' ? ' - ' . $log_ref : ''), JSON_HEX_TAG); ?>;
var tablecheck=$('.inv_lists').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          { extend: 'csv', title: logTitle }, { extend: 'excel', title: logTitle }, { extend: 'pdf', title: logTitle }, { extend: 'print', title: logTitle }
        ],
        aaSorting: [], // rows arrive newest first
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
 
 /*$('#searchleed').on('click', function () {

          var agentid = $('#txtagent').val();
          var checklistdate =$('#datefilterforchecklist').val();
        var contact = $('#txtcontactno').val();
         // alert(agentid);
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."booking/ajax_agent_search.php"; ?>',
          
          data: {agentid : agentid,checklistdate : checklistdate,contact : contact},
          success: function(data){
            $('#searchchecklist').html(data);
           
          },
         
        });
        });*/


</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('body').on('change', '#buildingselect', function(){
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
  });
</script>

<?php include('../footer.php'); ?>