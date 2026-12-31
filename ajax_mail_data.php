<?php require_once __DIR__ . '/php_compat.php';
include('config.php');
$val=$_POST["val"];
if($val=='staff'){
    $result=  mysql_query("SELECT * FROM staff WHERE s_email!='' AND s_email IS NOT NULL");
    while($row = mysql_fetch_array($result)){
        $html.='<tr>';
        $html.='<td><input name="user_selector[]" value="'.$row["s_email"].'" class="user_check" type="checkbox"> </td>';
        $html.='<td>'.$row['s_name'].'</td>';
        $html.='<td>'.$row["s_email"].'</td>';
        $html.='</tr>';
    }

    echo $html;
}else if($val=="rental"){
    $data=mysql_query('SELECT * FROM tbl_call_checklist WHERE checklist__email!="" AND checklist__email IS NOT Null AND group_name IS NOT NULL', $link);
    while($result=mysql_fetch_array($data)){
        $html.='<tr>';
        $html.='<td><input name="user_selector[]" class="user_check" value="'.$result["checklist__email"].'" type="checkbox"></td>';
        $html.='<td>'.$result["checklist_salutation"]." ". $result["checklist_name"].'</td>';
        $html.='<td>'.$result["checklist__email"].'</td>';
        $html.='</tr>';
    }
    echo $html;
}else{
    $data=mysql_query('SELECT * FROM tbl_call_checklist WHERE checklist__email!="" AND checklist__email IS NOT Null ', $link);
    while($result=mysql_fetch_array($data)){
        $html.='<tr>';
        $html.='<td><input name="user_selector[]" value="'.$result["checklist__email"].'" class="user_check" type="checkbox"></td>';
        $html.='<td>'.$result["checklist_salutation"]." ". $result["checklist_name"].'</td>';
        $html.='<td>'.$result["checklist__email"].'</td>';
        $html.='</tr>';
    }
    echo $html;
}

?>
