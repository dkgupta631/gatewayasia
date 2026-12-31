<?php require_once __DIR__ . '/php_compat.php'; 
include('config.php');
session_start();

$_g_cmplx_qry="1=1";
if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
    if(!empty($_SESSION['building_id'])){
        $_g_cmplx_qry = "c.bldid =".$_SESSION['building_id'];
    }else{
        $_g_cmplx_qry = "c.bldid=0";
    }
}

$building_id = isset($_POST['build']) ? (int)$_POST['build'] : 0;
$floor_id = isset($_POST['subdivision']) ? (int)$_POST['subdivision'] : 0;
$unit_type = isset($_POST['unittype']) ? strtolower(gw_trim($_POST['unittype'])) : '0';
$where = array('c.bldid=' . $building_id, $_g_cmplx_qry);

if (gw_num($floor_id) > 0) {
    $where[] = 'a.building_floor_id=' . $floor_id;
}
if ($unit_type === 'rent') {
    $where[] = "a.unit_availability IN ('available_for_rent','available_for_both')";
} elseif ($unit_type === 'sale') {
    $where[] = "a.unit_availability IN ('available_for_sale','available_for_both')";
}
// "Both sale or rent" deliberately has no condition here. It means show all
// units, including older rows where unit_booking_type was never populated.

$unitfields = mysql_query("SELECT a.unitcode FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id=b.building_floor_id INNER JOIN tbl_add_building_info AS c ON b.building_id=c.bldid WHERE " . gw_implode(' AND ', $where) . " ORDER BY a.unitcode ASC", $link);

//$empresult = mysql_query("SELECT *,mt.member_type FROM tbl_add_employee e inner join tbl_add_member_type mt on mt.member_id = e.e_designation where e.eid= '" . $_POST['build'] . "'",$link);
  //$emprow = mysql_fetch_array($empresult);
?>


          <option value="0">--Select Unit Code--</option>
          <?php while($rowunitcode= mysql_fetch_array($unitfields)){  ?>
   <option value="<?php echo $rowunitcode['unitcode']; ?>">
                            <?php echo $rowunitcode['unitcode']; ?>
                          </option>
        <?php } ?>
