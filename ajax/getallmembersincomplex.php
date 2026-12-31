<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$result_all_members_array = mysql_query("SELECT tbl_add_management_committee.* FROM tbl_add_management_committee WHERE tbl_add_management_committee.complex_id = '".$_POST['buildid']."'",$link);
$allmembers=array();
while($row=mysql_fetch_object($result_all_members_array))
{
  $allmembers[]=$row;
}
$html ='<option value="">Select</option>';
foreach($allmembers as $allmember){
  $html.='<option value="'.$allmember->mc_id.'">'.$allmember->mc_name.'</option>';
}

echo $html;
?>
