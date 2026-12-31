<?php require_once __DIR__ . '/../php_compat.php';

include("status.php");
include("../config.php");
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

$lead_id = $_GET['lead_id'];
if(empty($lead_id)){
    $msg = "Please add lead id ";
    echo api_json([],$msg);
    die();
}

//$result = mysql_query("SELECT * FROM tbl_add_complain  where complain_id IS NOT NULL".$comp_qry.$sd_qry.$unit_qry." order by complain_id",$link);
$result = mysql_query("SELECT * FROM tbl_visitor  where owner_id = '$lead_id' order by vid DESC",$link);
        while($row = mysql_fetch_array($result)){
            $data[] = $row;
          
        
            for ($x = 0; gw_num($x) <= gw_count($data); $x++) {
                 
                  
                if($data[$x]['unit_id']!='' && $data[$x]['unit_id']!='0'){
                $result_ut = mysql_query("SELECT * FROM tbl_add_unit WHERE uid='".$data[$x]['unit_id']."'",$link);
                   $row_ut = mysql_fetch_array($result_ut);
                   $data[$x]['unit_nb'] = $row_ut['unit_no'];
              }
              
              if($data[$x]['floor_id']!='' && $data[$x]['floor_id']!='0'){
                   
                $result_sub = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_floor_id='".$data[$x]['floor_id']."'",$link);
                    $row_sub = mysql_fetch_array($result_sub);
                     $data[$x]['floor_nb'] = $row_sub['floor_no'];
              }
              if($data[$x]['complex_id']!='' && $data[$x]['complex_id']!='0'){
                     $result_unit = mysql_query("SELECT * FROM tbl_add_building_info WHERE bldid='".$data[$x]['complex_id']."'",$link);
                      $row_unit = mysql_fetch_array($result_unit);
                      $data[$x]['namec']  = $row_unit['name'];
              }
            }
        }
        
                        if($data){
                            echo api_json($data);
                                        die();
                                    }else{
                                        echo api_json("","No data found");
                                    }
        