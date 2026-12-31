<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$_g_cmplx_qry="1=1";
if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
	if(!empty($_SESSION['building_id'])){
		$_g_cmplx_qry = "tbl_add_building_info.bldid =".$_SESSION['building_id'];
	}else{
		$_g_cmplx_qry = "tbl_add_building_info.bldid=0";
	}
}

function get_complex_query($replace=""){
	$cmplx_qry="1=1";
	if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
		if(!empty($_SESSION['building_id'])){
			$cmplx_qry = "tbl_add_building_info.bldid =".$_SESSION['building_id'];
		}else{
			$cmplx_qry = "tbl_add_building_info.bldid=0";
		}
		if(!empty($replace)){
			return  str_replace('tbl_add_building_info',$replace,$cmplx_qry);
		}
	}
	return $cmplx_qry;
}

$result_devs = mysql_query("SELECT tbl_add_admin.* FROM tbl_add_admin  WHERE tbl_add_admin.aid = '".$_POST['developer_id']."'",$link);
$dev_dets=array();
$row=mysql_fetch_object($result_devs);

$all_complex='<option value=""> Select Complex </option>';
$developer_id = (int)$_POST['developer_id'];
$result = mysql_query("SELECT DISTINCT b.*, b.name AS complexname
                                 FROM tbl_add_building_info AS b
                                 LEFT JOIN dev_properties AS dp
                                   ON dp.developer_id = " . $developer_id . "
                                  AND dp.property_code = CONCAT('PMS_DEV', " . $developer_id . ", '_', b.bldid)
                                 WHERE (b.ownername = " . $developer_id . " OR dp.developer_id IS NOT NULL)", $link);

while($res = mysql_fetch_array($result)){
	if(isset($_POST['complex']) && gw_eq($_POST['complex'] , $res['bldid'])) {
		$all_complex.= '<option selected value="'.$res['bldid'].'"> '.$res['complexname'].' </option>';
	} else {
		$all_complex.= '<option value="'.$res['bldid'].'"> '.$res['complexname'].' </option>';
	}
}

if (!$row) { $row = new stdClass; } $row->{'complex'} = $all_complex;

echo json_encode($row);
?>
