<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

$result_all_members_array = mysql_query("SELECT tbl_main_category_lead_history.* FROM tbl_main_category_lead_history WHERE tbl_main_category_lead_history.type = '".$_POST['valuemaintype']."'",$link);
$allmembers=array();
while($row=mysql_fetch_object($result_all_members_array))
{
  $allmembers[]=$row;
}
$html ='<option value="">--Select--</option>';
foreach($allmembers as $allmember){
  $html.='<option value="'.$allmember->his_cat_id.'">'.$allmember->his_cat_code.'|'.$allmember->his_cat_name.'</option>';
}

echo $html;
?>
