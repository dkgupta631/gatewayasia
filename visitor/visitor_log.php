<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH . 'language/' . $lang_code_global . '/lang_visitor_list.php');

if (!isset($_SESSION['objLogin'])) {
    header('Location: ' . WEB_URL . 'logout.php');
    die();
}

$user_id = (int)$_SESSION['objLogin']['user_id'];
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';
$has_date_filter = false;
$log_error = '';
if (isset($_GET['search_log'])) {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to_date)) {
        $log_error = 'Please select both From Date and To Date.';
    } elseif (gw_rel($from_date , '>',  $to_date)) {
        $log_error = 'From Date cannot be later than To Date.';
    } else {
        $has_date_filter = true;
    }
}
?>

<section class="content-header">
    <h1>Visitor Log</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL; ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Visitor Log</li>
    </ol>
</section>

<section class="content">
    <div class="box box-info">
        <div class="box-header"><h3 class="box-title">Visitor Log</h3></div>
        <form method="get" action="<?php echo WEB_URL; ?>visitor/visitor_log.php">
            <div class="box-body">
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label for="from_date">From Date</label>
                        <input type="date" id="from_date" name="from_date" class="form-control" value="<?php echo gw_htmlspecialchars($from_date, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="col-md-3 form-group">
                        <label for="to_date">To Date</label>
                        <input type="date" id="to_date" name="to_date" class="form-control" value="<?php echo gw_htmlspecialchars($to_date, ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="col-md-3 form-group">
                        <label>&nbsp;</label>
                        <div>
                            <button type="submit" name="search_log" value="1" class="btn btn-primary">View Report</button>
                            <a href="<?php echo WEB_URL; ?>visitor/visitor_log.php" class="btn btn-default">Clear</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <?php if ($log_error !== '') { ?>
        <div class="alert alert-warning alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <?php echo gw_htmlspecialchars($log_error, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php } ?>

    <?php if ($has_date_filter) {
    $visitor_result = mysql_query("SELECT v.*, b.name AS complex_name, f.floor_no, u.unit_no
        FROM tbl_visitor v
        LEFT JOIN tbl_add_building_info b ON b.bldid = v.complex_id
        LEFT JOIN tbl_building_floor bf ON bf.building_floor_id = v.floor_id
        LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id
        LEFT JOIN tbl_add_unit u ON u.uid = v.unit_id
        WHERE v.user_id = '$user_id' AND v.indate >= '" . mysql_real_escape_string($from_date, $link) . "' AND v.indate <= '" . mysql_real_escape_string($to_date, $link) . "'
        ORDER BY v.vid DESC", $link);
    ?>
    <div class="modal fade" id="visitorLogModal" tabindex="-1" role="dialog" aria-labelledby="visitorLogModalLabel">
        <div class="modal-dialog modal-lg" role="document" style="width:95%;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title" id="visitorLogModalLabel">Visitor Log: <?php echo gw_htmlspecialchars(gw_date('d M Y', gw_strtotime($from_date)), ENT_QUOTES, 'UTF-8'); ?> to <?php echo gw_htmlspecialchars(gw_date('d M Y', gw_strtotime($to_date)), ENT_QUOTES, 'UTF-8'); ?></h4>
                </div>
                <div class="modal-body" style="overflow-x:auto;">
            <table class="table visitor-log-table table-bordered table-striped dt-responsive">
                <thead>
                    <tr>
                        <th>Sl. No.</th>
                        <th>Date</th>
                        <th>Visitor</th>
                        <th>Complex</th>
                        <th>Sub Division</th>
                        <th>Unit</th>
                        <th>Check In Date &amp; Time</th>
                        <th>Check Out Date &amp; Time</th>
                        <th>Pass No</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $serial = 1; while ($visitor = mysql_fetch_array($visitor_result)) { ?>
                    <tr>
                        <td><?php echo $serial++; ?></td>
                        <td><?php echo !empty($visitor['issue_date']) ? gw_date('d M Y', gw_strtotime($visitor['issue_date'])) : '-'; ?></td>
                        <td><?php echo gw_htmlspecialchars($visitor['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo gw_htmlspecialchars($visitor['complex_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo gw_htmlspecialchars($visitor['floor_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo gw_htmlspecialchars($visitor['unit_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo !empty($visitor['indate']) ? gw_date('d M Y h:i A', gw_strtotime($visitor['indate'] . ' ' . $visitor['intime'])) : '-'; ?></td>
                        <td><?php echo !empty($visitor['outdate']) ? gw_date('d M Y h:i A', gw_strtotime($visitor['outdate'] . ' ' . $visitor['outtime'])) : '-'; ?></td>
                        <td><?php echo gw_htmlspecialchars($visitor['pass_no'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo strtolower((string)$visitor['check_out_status']) === 'yes' ? 'Closed' : 'Open'; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="export-visitor-log-excel"><i class="fa fa-file-excel-o"></i> Export Excel</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
</section>

<script>
$(function () {
    <?php if ($has_date_filter) { ?>
    $('#visitorLogModal').modal('show');
    $('#visitorLogModal').on('shown.bs.modal', function () {
        if (!$.fn.DataTable.isDataTable('.visitor-log-table')) {
            $('.visitor-log-table').DataTable({
                dom: 'Bfrtip',
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                aaSorting: []
            });
        }
    });

    $('#export-visitor-log-excel').on('click', function () {
        var table = $('.visitor-log-table').first();
        var dataTable = $.fn.DataTable.isDataTable(table) ? table.DataTable() : null;

        // Use the native DataTables Excel export when its dependency is available.
        if (dataTable && dataTable.button('.buttons-excel').length) {
            dataTable.button('.buttons-excel').trigger();
            return;
        }

        // Fallback keeps Excel export available even when the Buttons CDN is unavailable.
        var excelDocument = '<html><head><meta charset="utf-8"></head><body><table>' + table.html() + '</table></body></html>';
        var blob = new Blob(['\ufeff', excelDocument], {type: 'application/vnd.ms-excel'});
        var link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'visitor-log-<?php echo gw_htmlspecialchars($from_date, ENT_QUOTES, 'UTF-8'); ?>-to-<?php echo gw_htmlspecialchars($to_date, ENT_QUOTES, 'UTF-8'); ?>.xls';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(link.href);
    });
    <?php } ?>
});
</script>

<?php include('../footer.php'); ?>
