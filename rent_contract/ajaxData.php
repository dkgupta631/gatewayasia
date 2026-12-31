<?php require_once __DIR__ . '/../php_compat.php'; 


include("../config.php");


if(!empty($_POST["buildingid"])){
    //Fetch all state data
	
	$ors = mysql_query("SELECT * FROM tbl_building_floor a inner join tbl_add_floor b on b.fid = a.floor_id  where a.building_id='".$_POST['buildingid']."'",$link);
					
  //  $query = $db->query("SELECT * FROM states WHERE country_id = ".$_POST['country_id']." AND status = 1 ORDER BY state_name ASC");
    
    //Count total number of rows
   // $rowCount = $query->num_rows;
    $rowCount = mysql_num_rows($ors);
    //State option list
    if(gw_num($rowCount) > 0){
        echo '<option value="">---Floor Name---</option>';
       while($row = mysql_fetch_array($ors)){
            echo '<option value="'.$row['building_floor_id'].'">'.$row['floor_no'].'</option>';
        }
    }else{
        echo '<option value="">Floor not available</option>';
    }
}elseif(!empty($_POST["floor_id"])){
    //Fetch all city data
	
		$ors = mysql_query("SELECT * FROM tbl_add_unit where building_floor_id='".$_POST['floor_id']."'",$link);
					
			
   // $query = $db->query("SELECT * FROM cities WHERE state_id = ".$_POST['state_id']." AND status = 1 ORDER BY city_name ASC");
    
    //Count total number of rows
   // $rowCount = $query->num_rows;
    $rowCount = mysql_num_rows($ors);
    //City option list
    if(gw_num($rowCount) > 0){
        echo '<option value="">---Unit Number---</option>';
       while($row = mysql_fetch_array($ors)){
            echo '<option value="'.$row['uid'].'">'.$row['unit_no'].'</option>';
        }
    }else{
        echo '<option value="">Unit not available</option>';
    }
}
?>
						  
						  