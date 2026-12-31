<?php require_once __DIR__ . '/php_compat.php';
include('../config.php');

$resultset = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id = tbl_add_unit.unit_profile_id WHERE tbl_add_unit.uid IS NOT NULL",$link);
$calendar = array();
while( $rows = mysql_fetch_assoc($resultset) ) {	
	// convert  date to milliseconds
	$start = gw_strtotime($rows['start_date']) * 1000;
	$end = gw_strtotime($rows['end_date']) * 1000;	
	$calendar[] = array(
        'id' =>$rows['uid'],
        'title' => $rows['unit_no'],
        'profile_name' => $rows['profile_name'],
        'url' => "#",
		"class" => 'event-important',
        'start' => "$start",
        'end' => "$end"
    );
}
$calendarData = array(
	"success" => 1,	
    "result"=>$calendar);
echo json_encode($calendarData);
exit;
?>