<?php require_once __DIR__ . '/php_compat.php';
include('config.php');
$id=$_POST["val"];
if($id=='all'){
    $result = mysql_query("SELECT * FROM tbl_call_checklist WHERE group_name IS NOT NULL",$link);
$allfloors=array();
gw_num($i)==1;
while($row = mysql_fetch_array($result)){
   
    $html.='<tr>';
    $html.='<td><input type="checkbox" class="group_checkbox" name="checked_items[]"></td>';
    $html.='<td>'.$row["checklist_name"].'</td>';
    $html.='<td>'.$row["checklist__email"].'</td>';
    $html.='<td>'.$row["group_name"].'</td>';
    $html.='</tr>';
}
echo $html;
}else{
$result = mysql_query("SELECT * FROM tbl_call_checklist WHERE group_name='$id'",$link);
$allfloors=array();
gw_num($i)==1;
while($row = mysql_fetch_array($result)){
   
    $html.='<tr>';
    $html.='<td><input type="checkbox" class="group_checkbox" name="checked_items[]"></td>';
    $html.='<td>'.$row["checklist_name"].'</td>';
    $html.='<td>'.$row["checklist__email"].'</td>';
    $html.='<td>'.$row["group_name"].'</td>';
    $html.='</tr>';
}
echo $html;

}
?>
