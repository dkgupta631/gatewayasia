<?php require_once __DIR__ . '/php_compat.php';
include('config.php');
$date=$_POST["val"];
    $result = mysql_query("SELECT * FROM emails WHERE created_at='$date' AND status='web'",$link);
  //  echo $result;
    if(isset($result)){
        $i=1;
        while($row = mysql_fetch_array($result)){
           
            $html.='<tr>';
            $html.='<td>'.$i++.'</td>';
            $html.='<td>'.gw_date("d-m-Y", gw_strtotime($row["created_at"])).'</td>';
            $html.='<td>'.$row["email"].'</td>';
            $html.='<td>'.$row["subject"].'</td>';
            $html.='<td>'.$row["enquiry"].'</td>';
             $html.='<td>  <a class="btn btn-danger" data-toggle="tooltip" onclick="deletemail('.$row['id'].')" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
            <a href="'.WEB_URL.'mails/view_enquiry.php?id='.$row['id'].'" class="btn btn-primary" target="_blank">View</a>
            </td>';
            $html.='</tr>';
        }
        echo $html;
    }else{
        $html.='<tr>';
        $html.='<td>No data</td>';
        $html.='</tr>';
        echo $html;
    }
   



?>
