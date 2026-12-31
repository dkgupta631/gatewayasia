<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');

if (!isset($_SESSION['objLogin'])) {
    header('Location: ' . WEB_URL . 'logout.php');
    die();
}

$visitor_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = (int)$_SESSION['objLogin']['user_id'];
$visitor_query = mysql_query("SELECT v.*, b.name AS complex_name, f.floor_no, u.unit_no
    FROM tbl_visitor v
    LEFT JOIN tbl_add_building_info b ON b.bldid = v.complex_id
    LEFT JOIN tbl_building_floor bf ON bf.building_floor_id = v.floor_id
    LEFT JOIN tbl_add_floor f ON f.fid = bf.floor_id
    LEFT JOIN tbl_add_unit u ON u.uid = v.unit_id
    WHERE v.vid = '$visitor_id' AND v.user_id = '$user_id'", $link);
$visitor = mysql_fetch_array($visitor_query);

if (!$visitor) {
    header('Location: ' . WEB_URL . 'visitor/visitorlist.php');
    die();
}
?>

<section class="content-header">
    <h1>Visitor Details</h1>
    <div class="topbackplusadd" align="right" style="margin-bottom:1%;">
        <a class="btn btn-primary" href="<?php echo WEB_URL; ?>visitor/visitorlist.php"><i class="fa fa-reply"></i></a>
    </div>
</section>
<section class="content">
    <div class="box box-info">
        <div class="box-body">
            <table class="table table-bordered">
                <tr><th>Complex</th><td><?php echo gw_htmlspecialchars($visitor['complex_name'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
                <tr><th>Subdivision</th><td><?php echo gw_htmlspecialchars($visitor['floor_no'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
                <tr><th>Unit</th><td><?php echo gw_htmlspecialchars($visitor['unit_no'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
                <tr><th>Visitor Name</th><td><?php echo gw_htmlspecialchars($visitor['name'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
                <tr><th>Phone Number</th><td><?php echo gw_htmlspecialchars($visitor['mobile'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
                <tr><th>Visitor Type</th><td><?php echo $visitor['visitor_type'] === 'foreigner' ? 'Foreigner' : 'Cambodian Citizen'; ?></td></tr>
                <tr><th>Pass No</th><td><?php echo gw_htmlspecialchars($visitor['pass_no'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
                <?php if ($visitor['visitor_type'] === 'foreigner' && !empty($visitor['vis_photo'])) { ?>
                    <tr><th>Passport Photo</th><td><a target="_blank" href="<?php echo WEB_URL . 'img/upload/' . rawurlencode($visitor['vis_photo']); ?>">View Passport Photo</a></td></tr>
                <?php } ?>
            </table>
        </div>
    </div>
</section>

<?php include('../footer.php'); ?>
