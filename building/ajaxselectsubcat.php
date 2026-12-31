<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

                          
$result_all_subcat_array = mysql_query("SELECT * FROM tbl_complex_category WHERE category_status ='active' AND complex_main_cat ='".$_POST['maincat']."'",$link);
$allcat=array();
while($row=mysql_fetch_object($result_all_subcat_array))
{
  $allcat[]=$row;
}
$html ='<option value="">Select</option>';
foreach($allcat as $allcata){
  $html.='<option value="'.$allcata->complex_cat_id.'">'.$allcata->complex_cat_name.'</option>';
}

echo $html;
?>
