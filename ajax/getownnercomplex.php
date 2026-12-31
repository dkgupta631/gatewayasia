<?php require_once __DIR__ . '/../php_compat.php';
  include('../config.php');
  
        $id = $_POST['ownerId'];
        $result = mysql_query("SELECT * FROM tbl_checklist_history WHERE checklist_forin_id='".$id."'",$link);
        $htmlCom ="";
         $htmlSub ='';
         $htmlunit ='';
        while($row = mysql_fetch_array($result))
        {
            $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where bldid ='".$row['histor_building']."'",$link);
            while($row_cpomplex = mysql_fetch_array($result_complex)){
                $htmlCom .= '<option value="' . $row_cpomplex['bldid'] . '">' . $row_cpomplex['name'] . '</option>';
                
                
                $result_all_floor_array = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$row_cpomplex['bldid']."'",$link);
                $allfloors=array();
                while($rowS=mysql_fetch_object($result_all_floor_array))
                {
                  $allfloors[]=$rowS;
                }
              
                foreach($allfloors as $allfloor)
                {
                
                  	
                                    if (isset($row['history_floor']) && gw_eq($row['history_floor'] , $allfloor->building_floor_id)) {
                                        	$htmlSub .= '<option value="' . $allfloor->building_floor_id . '"';
                                        $htmlSub .= ' selected';
                                           $htmlSub .= '>' . $allfloor->floor_no . '</option>';
                                    }
                     
                  		
                  		$result_all_unit_array = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit  WHERE tbl_add_unit.building_floor_id = ".$allfloor->building_floor_id,$link);
                        $allunit=array();
                        while($rowU=mysql_fetch_object($result_all_unit_array))
                        {
                          $allunit[]=$rowU;
                        }
                      
                        foreach($allunit as $rowunit){
                        
                                                if (isset($row['history_unit'])) {
                                                    if(gw_eq($row['history_unit'],$rowunit->uid))
                                                    {
                                                       $htmlunit .= '<option value="' . $rowunit->uid . '"';
                                                         $htmlunit .= ' selected';
                                                         
                                                          $htmlunit .= '>' . $rowunit->unit_no . '</option>';
                                                    }
                                                    
                                     }
                               
                        			
                        		
                        	}
                }

            } 
        }  
        
       
         
       $response = [
                    'complex' => $htmlCom,
                    'sub_dev' => $htmlSub,
                    'unit' => $htmlunit
                ];
                
                // Return the response as JSON
                echo json_encode($response);



?>