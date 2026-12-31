<?php require_once __DIR__ . '/../../php_compat.php';
require "../Common.php";

// $result_all_floor_array = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$_POST['buildid']."' GROUP BY tbl_building_floor.floor_id",$link);
$result_all_floor_array = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$_POST['buildid']."'",$link);
$allfloors=array();
while($row=mysql_fetch_object($result_all_floor_array))
{
  $allfloors[]=$row;
}
$html ='<option value="">All</option>';
foreach($allfloors as $allfloor){
	if(isset($_POST['floor']) && gw_eq($_POST['floor'] , $allfloor->building_floor_id)) {
  		$html.='<option selected value="'.$allfloor->building_floor_id.'">'.$allfloor->floor_no.'</option>';
	} else {
  		$html.='<option value="'.$allfloor->building_floor_id.'">'.$allfloor->floor_no.'</option>';
	}
}

echo $html;
?>