<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_member_type_setup.php');

if(!isset($_SESSION['objLogin'])){
    header("Location: " . WEB_URL . "logout.php");
    die();
}

// Handle filters
$complex_filter = isset($_POST['complex_filter']) ? $_POST['complex_filter'] : '';
$status_filter = isset($_POST['status_filter']) ? $_POST['status_filter'] : '';
$type_filter = isset($_POST['type_filter']) ? $_POST['type_filter'] : '';
$contract_status_filter = isset($_POST['contract_status_filter']) ? $_POST['contract_status_filter'] : '';

// Base query to retrieve all slots and their details
$query = "
    SELECT 
        tbl_add_building_info.name AS complex_name, 
        parking_spots.ps_code AS slot_no,
        parking_types.pt_type AS type,
        ps_typevise.slot_series_list,
        ps_typevise.slots_series
    FROM parking_spots_typevise ps_typevise
    LEFT JOIN parking_spots ON parking_spots.ps_id = ps_typevise.ps_id
    LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = parking_spots.ps_complex
    LEFT JOIN parking_types ON ps_typevise.parking_type = parking_types.pt_id
    WHERE 1 = 1";

// Apply complex and parking type filters
if ($complex_filter != '') {
    $query .= " AND tbl_add_building_info.name = '" . mysql_real_escape_string($complex_filter) . "'";
}

if ($type_filter != '') {
    $query .= " AND parking_types.pt_type = '" . mysql_real_escape_string($type_filter) . "'";
}

$result = mysql_query($query, $link);

?>

<!-- Content Header (Page header) -->
<style>
    .box-body .form-group {
        width:100%;
    }
.box-body .form-group .btn{
    background:#5d7fd2 !important;
    color:#fff;
}
.content-wrapper{
    min-height:100vh !important;
}
</style>
<section class="content-header">
    <h1>Consolidated Parking Slot Report</h1>
</section>

<!-- Main content -->
<section class="content">
    <div class="box box-info">
        <div class="box-header">
            <h3 class="box-title">Filter Options</h3>
        </div>
        <div class="box-body">
            <form method="post" action="" class="input-main">
                <div class="row m-0">
                    <div class="col-md-3" style="padding-left:0;">
                        <div class="form-group">
                            <label for="complex_filter">Filter by Complex:</label>
                            <select name="complex_filter" id="complex_filter" class="form-control">
                                <option value="">All Complexes</option>
                                <?php
                                $complex_query = mysql_query("SELECT DISTINCT name FROM tbl_add_building_info", $link);
                                while ($row = mysql_fetch_array($complex_query)) {
                                    echo '<option value="' . $row['name'] . '"' . ($complex_filter === $row['name'] ? ' selected' : '') . '>' . $row['name'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="type_filter">Filter by Parking Type:</label>
                            <select name="type_filter" id="type_filter" class="form-control">
                                <option value="">All Types</option>
                                <?php
                                $type_query = mysql_query("SELECT DISTINCT pt_type FROM parking_types", $link);
                                while ($row = mysql_fetch_array($type_query)) {
                                    echo '<option value="' . $row['pt_type'] . '"' . ($type_filter === $row['pt_type'] ? ' selected' : '') . '>' . $row['pt_type'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="status_filter">Filter by Slot Status:</label>
                            <select name="status_filter" id="status_filter" class="form-control">
                                <option value="">All Slots</option>
                                <option value="Available" <?php echo $status_filter === 'Available' ? 'selected' : ''; ?>>Available</option>
                                <option value="Unavailable" <?php echo $status_filter === 'Unavailable' ? 'selected' : ''; ?>>Unavailable</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="contract_status_filter">Filter by Contract Status:</label>
                            <select name="contract_status_filter" id="contract_status_filter" class="form-control">
                                <option value="">All Statuses</option>
                                <option value="ACTIVE" <?php echo $contract_status_filter === 'ACTIVE' ? 'selected' : ''; ?>>Active</option>
                                <option value="EXPIRED" <?php echo $contract_status_filter === 'EXPIRED' ? 'selected' : ''; ?>>Expired</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                       <div class="form-group "  style="display:flex; justify-content:end; align-items:center;">
                    <button type="submit" class="btn btn-success" style="border-radius:8px;     background: linear-gradient(135deg, #0a2540, #1e3a8a) !important;">Apply Filters</button>
                </div>
                    </div>
                </div>
                
            </form>
        </div>
    </div>

    <div class="box box-info ">
        <div class="box-header">
            <h3 class="box-title">Parking Slot Report</h3>
        </div>
        <div class="box-body bdr-0 input-main dt-none">
            <table class="table sakotable table-bordered table-striped dt-responsive">
                <thead>
                    <tr>
                        <th>SLNO</th>
                        <th>Complex Name</th>
                        <th>Slot No</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Contract No</th>
                        <th>Contract Status</th>
                        <th>Contract Expiry Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sl_no = 1;
                    if (mysql_num_rows($result) > 0) {
                        while ($row = mysql_fetch_array($result)) {
                            $slot_series = json_decode($row['slot_series_list'], true);
                            foreach ($slot_series as $slot_code) {

                                preg_match('/^([A-Z]+)(\d+)$/', $slot_code, $matches);
                                $slot_prefix = $matches[1];
                                $slot_number = (int)$matches[2];

                                $status = "Available";
                                $contract_ref_no = "-";
                                $contract_expiry_date = "-";
                                $is_expired = false;

                                $availability_query = "
                                    SELECT pa.contractid, tc.contreact_ref_no, tc.contract_check_out, pa.from_slot, pa.to_slot
                                    FROM parking_allocations pa
                                    INNER JOIN tbl_contract tc 
                                    ON pa.contractid = tc.contract_id
                                    AND pa.fcid = tc.contract_booking_id
                                    WHERE pa.from_slot LIKE '{$slot_prefix}%' 
                                    AND pa.to_slot LIKE '{$slot_prefix}%'
                                ";

                                $availability_result = mysql_query($availability_query, $link);
                                
                                while ($availability_row = mysql_fetch_array($availability_result)) {

                                    preg_match('/^([A-Z]+)(\d+)$/', $availability_row['from_slot'], $from_matches);
                                    preg_match('/^([A-Z]+)(\d+)$/', $availability_row['to_slot'], $to_matches);
                                    
                                    $from_number = (int)$from_matches[2];
                                    $to_number = (int)$to_matches[2];

                                    if (gw_rel($slot_number , '>=',  $from_number) && gw_rel($slot_number , '<=',  $to_number)) {
                                        $status = "Unavailable";
                                        $contractid = gw_htmlspecialchars($availability_row['contractid']);
                                        $contract_ref_no = gw_htmlspecialchars($availability_row['contreact_ref_no']);
                                        $contract_expiry_date = gw_htmlspecialchars($availability_row['contract_check_out']);
                                        $is_expired = (gw_strtotime($availability_row['contract_check_out']) < time());
                                    }
                                }

                                // Background color logic based on the status and contract expiration
                                if ($status === "Unavailable") {
                                    if ($is_expired) {
                                        $bg_color = "background-color:red;";
                                        $contract_status = "EXPIRED";
                                    } else {
                                        $bg_color = "background-color:green;";
                                        $contract_status = "ACTIVE";
                                    }
                                } else {
                                    $bg_color = "";
                                    $contract_status = "-";
                                }

                                // Apply Slot Status and Contract Status Filters
                                if (
                                    ($status_filter === '' || $status_filter === $status) &&
                                    ($contract_status_filter === '' || $contract_status_filter === $contract_status)
                                ) {
                                    ?>
                                    <tr style="<?php echo $bg_color; ?>">
                                        <td><?php echo $sl_no++; ?></td>
                                        <td><?php echo gw_htmlspecialchars($row['complex_name']); ?></td>
                                        <td><?php echo gw_htmlspecialchars($slot_code); ?></td>
                                        <td><?php echo gw_htmlspecialchars($row['type']); ?></td>
                                        <td><?php echo $status; ?></td>
                                        <td><?php echo $contract_ref_no; ?></td>
                                        <td><?php echo $contract_status; ?></td>
                                        <td><?php echo $contract_expiry_date; ?></td>
                                    </tr>
                                    <?php
                                }
                            }
                        }
                    } else {
                        echo "<tr><td colspan='8'>No data found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include('../footer.php'); ?>
