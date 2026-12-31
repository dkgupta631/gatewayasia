<?php require_once __DIR__ . '/php_compat.php'; 
  function pricelist($type, $condition=null, $priceval=''){
    $pnewarray=array();
    if($type=='building'){
      $priceBuildings = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info");
      
        while($prow=mysql_fetch_object($priceBuildings))
        {
         
          $pnewarray []= $prow->building_price;

        }
    }elseif($type=='floor'){
      $priceBuildings = mysql_query("SELECT tbl_add_building_info.*,tbl_add_floor.*,tbl_building_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_building_info ON tbl_building_floor.building_id = tbl_add_building_info.bldid LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id");
      
        while($prow=mysql_fetch_object($priceBuildings))
        {
          
          $pnewarray []= $prow->price;

        }
    }
    elseif($type=='unit'){
      $priceBuildings = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id");
      
        while($prow=mysql_fetch_object($priceBuildings))
        {
          
          $pnewarray []= $prow->price;

        }
    }

    $options='';
     $maxprice = 0;
      $minprice = 0;
      $i=1;
      foreach($pnewarray as $au){
        if(gw_num($i)==1){
          $minprice = $au;
        }
        if(gw_rel($au, '<', $minprice)){
          $minprice = $au;
        }
        if(gw_rel($au, '>', $maxprice)){
          $maxprice = $au;
        }
        $i++;
      }
      $calculator = (gw_num($maxprice)-gw_num($minprice))/5;
                    $initialamnt = $minprice;
                    for($a=1;gw_num($a)<=5;$a++){ 
                      $finalamount = gw_num($initialamnt)+gw_num($calculator);
                      $display = '$'.$initialamnt.' - $'.$finalamount;
                      $valdisp = $initialamnt.','.$finalamount;
                      if(gw_eq($valdisp , $priceval) ){ 
                        $selctedvar = 'selected'; 
                      }else{
                        $selctedvar ='';
                      }
                      $options.= '<option value="'.$valdisp.'" '.$selctedvar.'>'.$display.'</option>';
                      $initialamnt = gw_num($initialamnt)+gw_num($calculator);
                   }                            
                              
                    return $options;        
                          

  }

?>