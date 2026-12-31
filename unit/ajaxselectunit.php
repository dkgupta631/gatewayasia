<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
//die("SELECT tbl_add_unit.* FROM tbl_add_unit  WHERE tbl_add_unit.building_floor_id = ".$_POST['floorid']);
$result_all_unit_array = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit  WHERE tbl_add_unit.building_floor_id = ".(isset($_POST['floorid']) ? (int)$_POST['floorid'] : 0),$link);
$allunit=array();
while($row=mysql_fetch_object($result_all_unit_array))
{
  $allunit[]=$row;
}
$html ='<option value="">All</option>';
foreach($allunit as $rowunit){
	if(isset($_POST['unit']) && gw_eq($_POST['unit'] , $rowunit->uid)) {
  		$html.='<option selected value="'.$rowunit->uid.'">'.$rowunit->unit_no.'</option>';
	} else {
		if(isset($_POST['all']) && $_POST['all'] == 'all') {
	  		$html.='<option value="'.$rowunit->uid.'">'.$rowunit->unit_no.'</option>';
		} else {
			if(gw_num($rowunit->availability_status) == 1) {
	  			$html.='<option value="'.$rowunit->uid.'">'.$rowunit->unit_no.'</option>';
			}			
		}
	}
}

echo $html;
?>