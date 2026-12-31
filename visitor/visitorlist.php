<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
//print_r($_SESSION); die;
$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
$role_qu = mysql_fetch_array($role_query);

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Visitors Management'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    if(gw_num($accs_row['list']) != 1) {      
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_visitor_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Visitors Management'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      if(gw_num($accs_row['delete']) != 1) {      
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }
  // A visitor is final once checked out. Keep the server-side guard in
  // addition to hiding the actions in the table.
  $visitor_id = (int)$_GET['id'];
  $sqlx = "DELETE FROM `tbl_visitor` WHERE vid = $visitor_id AND (check_out_status IS NULL OR check_out_status != 'yes')";
  mysql_query($sqlx,$link);
  if (gw_num(mysql_affected_rows($link)) > 0) {
    $delinfo = 'block';
  }
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['text_15'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['text_17'];
}

$filter_conditions = [];

if (isset($_GET['from_date']) && $_GET['from_date'] != '') {
    $from_date = $_GET['from_date'];
    $filter_conditions[] = "v.indate >= '$from_date'";
}

if (isset($_GET['to_date']) && $_GET['to_date'] != '') {
    $to_date = $_GET['to_date'];
    $filter_conditions[] = "v.indate <= '$to_date'";
}
if (isset($_GET['complex_id']) && $_GET['complex_id'] != '') {
    $cid = (int)$_GET['complex_id'];
    $filter_conditions[] = "v.complex_id = '$cid'";
}
// Subdivision was shown but never applied (2026-12-25).
if (isset($_GET['subdivision_id']) && (int)$_GET['subdivision_id'] > 0) {
    $filter_conditions[] = "u.building_floor_id = " . (int)$_GET['subdivision_id'];
}

if (isset($_GET['unit_id']) && $_GET['unit_id'] != '') {
    $unit_id = mysql_real_escape_string($_GET['unit_id']);
    $filter_conditions[] = "u.uid = '$unit_id'";
}

$where_clause = '';
if (!empty($filter_conditions)) {
    $where_clause = ' AND ' . gw_implode(' AND ', $filter_conditions);
}

?>

<style>
    .act-btn{
        padding:4px 7px;
        font-size:12px;
        background:#b23939;
        color:#fff;
        border-radius:4px;
           display: flex;
    gap: 9px;
    justify-content: flex-start;
    width: 90px;
    align-items: center;
    }
    .act-btn:hover{
        color:#fff;
    }
    table.table-bordered.dataTable tr td:last-child{
        min-width:150px !important;
        
    }
    .top-search input{
        height:40px !important;
        border-radius:8px !important;
    }
    div#DataTables_Table_0_wrapper{
        padding-top:30px;
    }
    .td-icon-btn-a{
            margin-bottom: 0 !important;
    padding: 9px 15px;
    }
    .td-text-btn{
           height:unset;
    padding: 4px 15px !important;
    }
    .visitor-pass-card { border: 1px solid #222; max-width: 360px; margin: 0 auto; padding: 24px; }
    .visitor-pass-qr { border: 1px solid #222; min-height: 236px; display: flex; align-items: center; justify-content: center; }
    .visitor-pass-qr img { width: 210px; height: 210px; }
    .visitor-pass-details { padding-top: 12px; }
    .visitor-pass-details p { margin: 14px 0; }
    .visitor-pass-details strong, .visitor-pass-details span { display: block; }
    .visitor-pass-details strong { margin-bottom: 3px; }
</style>
<section class="content-header">
  <h1><?php echo $_data['text_1_1'];?></h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active"><?php echo $_data['text_2'];?></li>
    <li class="active"><?php echo $_data['text_1_1'];?></li>
  </ol>
  <div class="topbackplusadd" align="right" style="margin-bottom:1%;"> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>visitor/addvisitor.php" data-original-title="<?php echo $_data['text_3'];?>"><i class="fa fa-plus"></i></a> <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="<?php echo $_data['home_breadcam'];?>"><i class="fa fa-dashboard"></i></a> </div>
</section>
<section class="content">
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i> <?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['text_18'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
    <div class="box box-info margin-top-50">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['text_1_1'];?></h3>
      </div>
      <div class="row ">
          <form method="GET" action="visitorlist.php">
        <div class="col-xs-2" style="margin-top:30px;">
            <label for="from_date">From Date:</label>
            <input type="date" id="from_date" name="from_date" class="form-control" value="<?php echo isset($_GET['from_date']) ? $_GET['from_date'] : ''; ?>">
        </div>
        <div class="col-xs-2" style="margin-top:30px;">
            <label for="to_date">To Date:</label>
            <input type="date" id="to_date" name="to_date" class="form-control" value="<?php echo isset($_GET['to_date']) ? $_GET['to_date'] : ''; ?>">
        </div>
        <div class="col-xs-2" style="margin-top:30px;">
    <label for="complex_id">Complex:</label>
    <select name="complex_id" id="complex_id" class="form-control">
    <option value="">--Select--</option>
    <?php 
    if (isset($_SESSION['building_ids']) && !empty($_SESSION['building_ids'])) {

        $building_ids = $_SESSION['building_ids'];
        

        $result_complex = mysql_query("SELECT b.bldid, b.name FROM tbl_add_building_info AS b 
                                       WHERE b.bldid IN (" . gw_implode(',', gw_array_unique($building_ids)) . ") 
                                       ORDER BY b.bldid ASC", $link);
        

        while ($row_complex = mysql_fetch_array($result_complex)) { ?>
            <option <?php if (isset($_GET['complex_id']) && (int)$_GET['complex_id'] === (int)$row_complex['bldid']) { echo 'selected'; } ?> value="<?php echo $row_complex['bldid']; ?>">
                <?php echo $row_complex['name']; ?>
            </option>
        <?php }
    }
    ?>
</select>
</div>

<div class="col-xs-2" style="margin-top:30px;">
    <label for="subdivision_id">Subdivision:</label>
    <select id="subdivision_id" name="subdivision_id" class="form-control">
        <option value="">--Select Subdivision--</option>
    </select>
</div>

<div class="col-xs-2" style="margin-top:30px;">
    <label for="unit_id">Unit:</label>
    <select id="unit_id" name="unit_id" class="form-control">
        <option value="">--Select Unit--</option>
    </select>
</div>

        <div class="col-xs-2"  >
            <button type="submit" class="btn btn-success" style="margin-top:5rem; padding: 7px 15px !important; border-radius:7px;">Filter</button>
            <a style="margin-top:5rem; padding: 7px 15px !important; background-color:#b23939 !important; border-radius:7px;" href="<?php echo WEB_URL;?>visitor/visitorlist.php" class="btn btn-primary">Clear Filters</a>
        </div>
        <!--<div class="col-xs-1" style="margin-top: 24px;">-->
              
        <!--    </div>-->
    </form>
      <div class="box-body bdr-0 input-main bdr-table dt-none  " style="margin-top:20px;">
          
         
          
          
        <div class="visitorlist classforfilterserach" style="justify-content:flex-start; display:none;">
          <form method="GET" action="visitorlist.php">
            <div class="col-xs-3">
              <label for="from_date">From Date:</label>
              <input type="date" id="from_date" name="from_date" class="form-control" value="<?php echo isset($_GET['from_date']) ? $_GET['from_date'] : ''; ?>">
            </div>
            <div class="col-xs-3">
              <label for="to_date">To Date:</label>
              <input type="date" id="to_date" name="to_date" class="form-control" value="<?php echo isset($_GET['to_date']) ? $_GET['to_date'] : ''; ?>">
            </div>
            <div class="col-xs-3">
              <label for="unit_id_legacy">Unit:</label>
              <select id="unit_id_legacy" name="unit_id" class="form-control">
                <option value="">--Select Unit--</option>
                <?php
                $unit_query = mysql_query("SELECT uid, unit_no FROM tbl_add_unit  ORDER BY unit_no ASC", $link);
                while ($unit_row = mysql_fetch_array($unit_query)) {
                    $selected = (isset($_GET['unit_id']) && gw_eq($_GET['unit_id'] , $unit_row['uid'])) ? 'selected' : '';
                    echo '<option value="' . $unit_row['uid'] . '" ' . $selected . '>' . $unit_row['unit_no'] . '</option>';
                }
                ?>
              </select>
            </div>
            <div class="col-xs-3" style="margin-top: 24px;">
              <button type="submit" class="btn btn-primary">Filter</button>
            </div>
            
            
          </form>
        </div>
       
       <table class="table visitortablielist table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important; margin-top:20px;">
    <thead>
        <tr>
            <th>Sl. No</th>
            <th>Pass No</th>
            <th>Visitor Name</th>
            <!--<th><?php echo $_data['text_9'];?></th>-->
            <th>Check In Date</th>
            <th>Check Out Date</th>
            <th>Check In Status</th>
            <th>Check Out Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if(gw_num($role_qu['role_id']) == 15){
            $qry = "Select *,fr.floor_no,u.unit_no from tbl_visitor v left join tbl_add_floor fr on fr.fid = v.floor_id left join tbl_add_unit u on u.uid = v.unit_id where  v.user_id = " . $user_id . " $where_clause order by fr.fid desc";
        }else{
            $qry = "Select *,fr.floor_no,u.unit_no from tbl_visitor v left join tbl_add_floor fr on fr.fid = v.floor_id left join tbl_add_unit u on u.uid = v.unit_id where  v.user_id = " . $user_id . " $where_clause order by fr.fid desc";
        }
        $res = mysql_query($qry, $link);
        $serial_no = 1;
        while($row = mysql_fetch_array($res)){ ?>
            <tr>
                <td><?php echo $serial_no++; ?></td>
                <td><?php echo gw_htmlspecialchars($row['pass_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo gw_date('Y-m-d H:i', gw_strtotime($row['indate'] . ' ' . $row['intime'])); ?></td>
                <td><?php echo gw_date('Y-m-d H:i', gw_strtotime($row['outdate'] . ' ' . $row['outtime'])); ?></td>
                <td><?php echo ucwords($row['check_in_status']); ?></td>
                <td><?php echo ucwords($row['check_out_status']); ?></td>
                <td>
                    <?php $is_closed = strtolower((string)$row['check_out_status']) === 'yes'; ?>
                    <div style="display:flex; align-items:center;">
                        <button type="button" class="btn btn-default td-icon-btn-a print-visitor-pass"
                            data-toggle="modal" data-target="#visitorPassModal"
                            data-qr-url="<?php echo WEB_URL; ?>visitor/visitor_qr.php?id=<?php echo (int)$row['vid']; ?>"
                            data-pass="<?php echo gw_htmlspecialchars($row['pass_no'], ENT_QUOTES, 'UTF-8'); ?>"
                            data-date="<?php echo gw_htmlspecialchars(gw_date('d M Y', gw_strtotime($row['indate'])), ENT_QUOTES, 'UTF-8'); ?>"
                            data-checkin="<?php echo gw_htmlspecialchars(gw_date('h:i A', gw_strtotime($row['intime'])), ENT_QUOTES, 'UTF-8'); ?>"
                            data-checkout="<?php echo gw_htmlspecialchars(gw_date('d M Y h:i A', gw_strtotime($row['outdate'] . ' ' . $row['outtime'])), ENT_QUOTES, 'UTF-8'); ?>"
                            data-name="<?php echo gw_htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>"
                            title="Print visitor pass"><i class="fa fa-print"></i> Print</button>
                        <?php if (!$is_closed) { ?>
                        <a class="btn btn-primary td-icon-btn-a" data-toggle="tooltip" href="<?php echo WEB_URL;?>visitor/addvisitor.php?id=<?php echo $row['vid']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a> 
                        <a class="btn btn-danger td-icon-btn-a" data-toggle="tooltip" onclick="deleteFloor(<?php echo $row['vid']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
                        <button class="btn btn-info toggle-checkin-btn td-text-btn" data-id="<?php echo $row['vid']; ?>" data-status="<?php echo $row['check_in_status']; ?>" <?php echo $row['check_in_status'] == 'yes' ? 'disabled' : ''; ?>>Check In</button>
                        <button class="btn btn-info toggle-checkout-btn td-text-btn" data-id="<?php echo $row['vid']; ?>" data-status="<?php echo $row['check_out_status']; ?>" <?php echo $row['check_out_status'] == 'yes' ? 'disabled' : ''; ?>>Check Out</button>
                        <?php } else { ?>
                        <span class="label label-default" style="margin-left:8px;">Closed</span>
                        <?php } ?>
                    </div>
                </td>
            </tr>
        <?php } mysql_close($link); ?>
    </tbody>
</table>



        </table>
      </div>
    </div>
  </div>
</div>
</div>
</section>
<div class="modal fade" id="visitorPassModal" tabindex="-1" role="dialog" aria-labelledby="visitorPassModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="visitorPassModalLabel">Visitor Pass <span id="visitor-pass-number"></span></h4>
      </div>
      <div class="modal-body" id="visitor-pass-print-area">
        <div class="visitor-pass-card">
          <div class="visitor-pass-qr"><img id="visitor-pass-qr" src="" alt="Visitor QR code"></div>
          <div class="visitor-pass-details">
            <p><strong>Date</strong><span id="visitor-pass-date"></span></p>
            <p><strong>Check In Time</strong><span id="visitor-pass-checkin"></span></p>
            <p><strong>Check Out</strong><span id="visitor-pass-checkout"></span></p>
            <p><strong>Visitor Name</strong><span id="visitor-pass-name"></span></p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="print-visitor-pass"><i class="fa fa-print"></i> Print</button>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
function deleteFloor(Id){
    var iAnswer = confirm("Are you sure you want to delete this Visitor?");
    if(iAnswer){
        window.location = '<?php echo WEB_URL; ?>visitor/visitorlist.php?id=' + Id;
    }
}

$(document).ready(function() {
    $('#unit_id').select2();

    setTimeout(function() {
        $("#me").hide(300);
        $("#you").hide(300);
    }, 3000);

    var tablevisitorlist = $('.visitortablielist').DataTable({
        dom: 'Bfrtip',
        buttons: ['csv', 'excel', 'pdf', 'print'],
        aaSorting: [],
        select: true,
    });

    $('body').on('click', '.print-visitor-pass', function() {
        var button = $(this);
        $('#visitor-pass-number').text(button.data('pass'));
        $('#visitor-pass-qr').attr('src', button.data('qr-url'));
        $('#visitor-pass-date').text(button.data('date'));
        $('#visitor-pass-checkin').text(button.data('checkin'));
        $('#visitor-pass-checkout').text(button.data('checkout'));
        $('#visitor-pass-name').text(button.data('name'));
    });

    $('#print-visitor-pass').on('click', function() {
        var passWindow = window.open('', 'visitorPass', 'width=520,height=700');
        passWindow.document.write('<html><head><title>Visitor Pass</title><style>body{font-family:Arial,sans-serif;padding:24px}.visitor-pass-card{border:1px solid #222;padding:28px;max-width:360px;margin:auto}.visitor-pass-qr{text-align:center;border:1px solid #222;padding:16px}.visitor-pass-qr img{width:210px;height:210px}.visitor-pass-details{padding-top:14px}.visitor-pass-details p{margin:14px 0}.visitor-pass-details strong{display:block;margin-bottom:3px}</style></head><body>' + $('#visitor-pass-print-area').html() + '</body></html>');
        passWindow.document.close();
        passWindow.focus();
        passWindow.print();
    });

    $('#unitsearchvisitor').on('keyup', function () {
        tablevisitorlist.columns(0).search(this.value).draw();
    });

    $('body').on('click', '.toggle-checkin-btn', function(e) {
        e.preventDefault();

        var button = $(this);
        var vid = button.data('id');
        var currentStatus = button.data('status');

        if (currentStatus == 'no') {
            if (confirm('Are you sure you want to check in this visitor?')) {
                $.ajax({
                    url: '<?php echo WEB_URL; ?>visitor/toggle_checkin_status.php',
                    type: 'POST',
                    data: {vid: vid, status: 'yes'},
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            button.prop('disabled', true);
                            location.reload();
                        } else {
                            alert('Failed to update the check-in status. Please try again.');
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('An error occurred while processing your request. Please try again.');
                    }
                });
            }
        }
    });

    $('body').on('click', '.toggle-checkout-btn', function(e) {
        e.preventDefault();

        var button = $(this);
        var vid = button.data('id');
        var currentStatus = button.data('status');

        if (currentStatus == 'no') {
            if (confirm('Are you sure you want to check out this visitor?')) {
                $.ajax({
                    url: '<?php echo WEB_URL; ?>visitor/toggle_checkout_status.php',
                    type: 'POST',
                    data: {vid: vid, status: 'yes'},
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            button.prop('disabled', true);
                            location.reload();
                        } else {
                            alert('Failed to update the check-out status. Please try again.');
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('An error occurred while processing your request. Please try again.');
                    }
                });
            }
        }
    });
});
var gwVisitorFloor = <?php echo isset($_GET['subdivision_id']) ? (int)$_GET['subdivision_id'] : 0; ?>;
var gwVisitorUnit = <?php echo isset($_GET['unit_id']) ? (int)$_GET['unit_id'] : 0; ?>;
$(document).ready(function() {
    $('#complex_id').change(function() {
        var complexId = $(this).val();
        if (complexId != '') {
            $.ajax({
                url: '<?php echo WEB_URL; ?>unit/ajaxselectbuild.php',
                type: 'POST',
                data: {buildid: complexId, floor: gwVisitorFloor},
                success: function(response) {
                    $('#subdivision_id').html(response);
                    $('#unit_id').html('<option value="">--Select Unit--</option>'); 
                    // after a filter, restore the chosen subdivision and unit (2026-12-25)
                    if (gwVisitorFloor) { gwVisitorFloor = 0; $('#subdivision_id').trigger('change'); }
                }
            });
        } else {
            $('#subdivision_id').html('<option value="">--Select Subdivision--</option>');
            $('#unit_id').html('<option value="">--Select Unit--</option>');
        }
    });

    $('#subdivision_id').change(function() {
        var subdivisionId = $(this).val();
        if (subdivisionId != '') {
            $.ajax({
                url: '<?php echo WEB_URL; ?>unit/ajaxselectunit.php',
                type: 'POST',
                data: {floorid: subdivisionId, unit: gwVisitorUnit, all: 'all'},
                success: function(response) {
                    $('#unit_id').html(response);
                    gwVisitorUnit = 0;
                }
            });
        } else {
            $('#unit_id').html('<option value="">--Select Unit--</option>');
        }
    });

    <?php if (!empty($_GET['complex_id'])) { ?>
        $('#complex_id').trigger('change');
    <?php } ?>
});

</script>
<?php include('../footer.php'); ?>

 <script src="https://kit.fontawesome.com/111740f521.js" crossorigin="anonymous"></script>
