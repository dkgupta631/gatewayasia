<?php require_once __DIR__ . '/php_compat.php'; 
include('config.php');
session_start();
//print_r($_SESSION);die;
$_g_cmplx_qry="1=1";
$dashboard_building_ids = array();
if ((int)$_SESSION['login_type'] !== 5) {
    if (!empty($_SESSION['building_ids'])) {
        foreach ((array)$_SESSION['building_ids'] as $building_id) {
            if ((int)$building_id > 0) {
                $dashboard_building_ids[] = (int)$building_id;
            }
        }
    }

    if (empty($dashboard_building_ids)) {
        $dashboard_property_codes = isset($_SESSION['developer_property_codes']) ? (array)$_SESSION['developer_property_codes'] : array();
        if (!empty($_SESSION['developerProperty_code'])) {
            $dashboard_property_codes[] = $_SESSION['developerProperty_code'];
        }
        foreach ($dashboard_property_codes as $dashboard_property_code) {
            if (preg_match('/^PMS_DEV[0-9]+_([0-9]+)$/', $dashboard_property_code, $dashboard_property_match)) {
                $dashboard_building_ids[] = (int)$dashboard_property_match[1];
            }
        }
    }
    $dashboard_building_ids = gw_array_values(gw_array_unique($dashboard_building_ids));
}
$dashboard_building_condition = (int)$_SESSION['login_type'] === 5
    ? '1=1'
    : (!empty($dashboard_building_ids) ? 'tbl_add_building_info.bldid IN (' . gw_implode(',', $dashboard_building_ids) . ')' : '1=0');
if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
    if(!empty($_SESSION['building_id'])){
        //$_g_cmplx_qry = "tbl_add_building_info.bldid =".$_SESSION['building_id'];
        $_g_cmplx_qry = "tbl_add_building_info.ownername =".$_SESSION['objLogin']['user_id'];
    }else{
        //$_g_cmplx_qry = "tbl_add_building_info.bldid=0";
        $_g_cmplx_qry = "tbl_add_building_info.ownername =".$_SESSION['objLogin']['user_id'];
    }
}
// Staff (login_type > 5) carry no complexes in the session and their user_id is a staff_id,
// not a developer: show the complexes of the developer who owns the staff record.
if (!empty($_SESSION['login_type']) && (int)$_SESSION['login_type'] > 5) {
    require_once __DIR__ . '/gw_staff_access.php';
    $_g_cmplx_qry = gw_staff_building_scope('tbl_add_building_info.bldid');
    if (empty($dashboard_building_ids)) $dashboard_building_condition = $_g_cmplx_qry;
}
//echo $_g_cmplx_qry; die;
$minprice = isset($_POST['minprice']) ? $_POST['minprice'] : '';
$maxprice = isset($_POST['maxprice']) ? $_POST['maxprice'] : '';
$availdate = "";
$booktype = isset($_POST['booktype']) ? strtolower(gw_trim($_POST['booktype'])) : '';
$booktype = gw_in_array($booktype, array('rent', 'sale', 'both')) ? $booktype : '';
$buildingid = isset($_POST['buildingid']) ? $_POST['buildingid'] : '';
$floorid = "";
//$price = $_POST['priceid'];
$buildingval = $_POST['buildingid'];
$branchids=$_SESSION['objLogin']['branch_id'];
$availnewdate='';
$usertype = $_SESSION['login_type'];
$usercondition ='';
$picecondition='';
$htmltosend='';
 if($availdate!=null){
  $datearray=gw_explode('/',$availdate);
  $availnewdate = $datearray[2].'/'.$datearray[1].'/'.$datearray[0];
 }
$tot_tent=0;
$conditionleftdate ='';
$wheredate ='';
$bookbtn = '';
$bookbtnrent='';

/*
 * The current Unit form persists Rent/Sale/Both in unit_availability.  Older
 * deployments no longer have unit_booking_type, so this endpoint must never
 * query that removed column.
 */
function dashboard_booking_type_sql($table_alias, $booking_type)
{
    $availability = "LOWER(COALESCE(" . $table_alias . ".unit_availability, ''))";

    if ($booking_type === 'rent') {
        return $availability . " IN ('available_for_rent', 'available_for_both')";
    }
    if ($booking_type === 'sale') {
        return $availability . " IN ('available_for_sale', 'available_for_both')";
    }
    if ($booking_type === 'both') {
        return $availability . " = 'available_for_both'";
    }

    return '1=1';
}

//Complex starts
$loogedid = $_SESSION['objLogin']['user_id'];
if($buildingid==null){

 if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){
        
        //$usercondition = " AND tbl_add_building_info.branch_id IN ( ".$branchids." )";
        $usercondition = " AND tbl_add_building_info.ownername='".$loogedid."'";
      } elseif($_SESSION['login_type'] == '2'){
        $usercondition = " AND tbl_add_building_info.ownername='".$loogedid."'";
      }
  $conditionbook='';
//   if($booktype!=null){
//     $conditionbook = " AND tbl_add_building_info.building_booking_type='".$booktype."'";
    
//   } 

   if($availdate!=null){
    $conditionleftdate = " LEFT JOIN tbl_booking ON tbl_booking.booking_block_id = tbl_add_building_info.bldid";
    $wheredate =" AND (tbl_add_building_info.building_availability='available' OR (tbl_booking.block_status='complex' AND tbl_booking.status='approved' AND ('".$availnewdate."' NOT BETWEEN tbl_booking.check_in AND tbl_booking.check_out))) GROUP BY tbl_add_building_info.bldid";
   }
    $loogedid = $_SESSION['objLogin']['user_id'];  // This gets the logged-in user's ID

$picecondition = " AND ((tbl_add_building_info.unitsaleprice >= '".$minprice."' AND tbl_add_building_info.unitsale_max <= '".$maxprice."' ) OR tbl_add_building_info.unitrentprice >= '".$minprice."' AND tbl_add_building_info.unitrent_max <= '".$maxprice."')";

$getcomplex = mysql_query("
    SELECT tbl_add_building_info.*, tbl_add_admin.name AS developername 
    FROM tbl_add_building_info 
    LEFT JOIN tbl_add_admin ON tbl_add_admin.aid = tbl_add_building_info.ownername 
    WHERE tbl_add_building_info.bldid IS NOT NULL
    AND " . $dashboard_building_condition . "
");



$htmlhead = '<div class="col-lg-12 col-xs-6">
                   <h3 class="newclassforblockheadgreen">Complex</h3>
                  </div>';
    
    while($buildin=mysql_fetch_object($getcomplex))
  { 
      
       $buildunitcount = mysql_query("SELECT COUNT(a.uid) AS countsub, COUNT(CASE WHEN " . dashboard_booking_type_sql('a', 'rent') . " THEN 1 ELSE NULL END) AS rentunitcouunt, COUNT(CASE WHEN " . dashboard_booking_type_sql('a', 'sale') . " THEN 1 ELSE NULL END) AS saleunitcouunt, COUNT(CASE WHEN " . dashboard_booking_type_sql('a', 'both') . " THEN 1 ELSE NULL END) AS bothunitcouunt, COUNT(CASE WHEN a.unit_availability = 'available_for_rent' OR a.unit_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availrentcount, COUNT(CASE WHEN a.unit_availability = 'available_for_sale' OR a.unit_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availsalecount, COUNT(CASE WHEN a.unit_availability = 'unavailable' OR a.unit_availability = 'under_maintanance' OR a.unit_availability = 'under_construction'  THEN 1 ELSE NULL END) AS unavailunit FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON b.building_floor_id = a.building_floor_id WHERE b.building_id ='".$buildin->bldid."'");
      $unitcount=mysql_fetch_object($buildunitcount);

      $res_arr = [];
      $result_qry = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.status <> 0 AND tbl_add_building_info.bldid=".$buildin->bldid);
      while($row_qry = mysql_fetch_array($result_qry)){
        $keyy = $row_qry['complex'];
        if(isset($res_arr[$keyy]['tots'])) {
          $res_arr[$keyy]['tots'] = gw_num($res_arr[$keyy]['tots']) + 1;
        } else {
          $res_arr[$keyy]['tots'] = 1;
        }

        if($row_qry['availability_status'] == "1") {
          if(isset($res_arr[$keyy]['avl'])) {
            $res_arr[$keyy]['avl'] = gw_num($res_arr[$keyy]['avl']) + 1;
          } else {
            $res_arr[$keyy]['avl'] = 1;
          }
        } else if($row_qry['availability_status'] == "2") {
          $tot_tent = gw_num($tot_tent) + 1;

          if(isset($res_arr[$keyy]['ten'])) {
            $res_arr[$keyy]['ten'] = gw_num($res_arr[$keyy]['ten']) + 1;
          } else {
            $res_arr[$keyy]['ten'] = 1;
          }
        } else if($row_qry['availability_status'] == "3") {
          if(isset($res_arr[$keyy]['ooo'])) {
            $res_arr[$keyy]['ooo'] = gw_num($res_arr[$keyy]['ooo']) + 1;
          } else {
            $res_arr[$keyy]['ooo'] = 1;
          }
        } else if($row_qry['availability_status'] == "4") {
          if(isset($res_arr[$keyy]['rerv'])) {
            $res_arr[$keyy]['rerv'] = gw_num($res_arr[$keyy]['rerv']) + 1;
          } else {
            $res_arr[$keyy]['rerv'] = 1;
          }
        } else if($row_qry['availability_status'] == "5") {
          if(isset($res_arr[$keyy]['inh'])) {
            $res_arr[$keyy]['inh'] = gw_num($res_arr[$keyy]['inh']) + 1;
          } else {
            $res_arr[$keyy]['inh'] = 1;
          }
        }
      }
     
      
      $typeun = '';
      if(gw_num($unitcount->saleunitcouunt)>0 && gw_num($unitcount->rentunitcouunt)>0)
        {
            $build_type="For Sale & Rent";
            $typeun = 'both';
        }
        else if(gw_num($unitcount->saleunitcouunt)>0 && gw_num($unitcount->rentunitcouunt)==0)
        {
            $build_type="For Sale";
            $typeun = 'sale';
        }
        else if(gw_num($unitcount->saleunitcouunt)==0 && gw_num($unitcount->rentunitcouunt)>0)
        {
            $build_type="For Rent";
            $typeun = 'rent';
        }
        
      if($booktype==''){
           $displaynoneclass='';
      }elseif($booktype=='rent' && ($typeun=='rent' || $typeun=='both')){
          $displaynoneclass='';
      }elseif($booktype=='sale' && ($typeun=='sale' || $typeun=='both')){
          $displaynoneclass='';
      }elseif($booktype=='both' &&  $typeun=='both'){
          $displaynoneclass='';
      }else{
          $displaynoneclass='classfordisplaynone';
      }
      
      
      
        
        
      
      if($buildin->building_availability=='available'){
        $classcolor = 'greenbac';
      }elseif($buildin->building_availability=='unavailable'){
         $classcolor = 'redbac';
          }elseif($buildin->building_availability=='under_maintanance'){ 
           $classcolor = 'orangebac'; 
          }


      if($buildin->building_image!=null){
        $imgbak=$buildin->building_image;
        
      }else{
        $imgbak='defaultbak.jpg';
        
      } 


      if($buildin->building_availability=='available_for_sale' || $buildin->building_availability=='available_for_rent' || $buildin->building_availability=='available_for_both'){
        $avail='<span class="availabilitycalss greenbac">available</span>';
      }elseif($buildin->building_availability=='unavailable'){
        $avail='<span class="availabilitycalss redbac">unavailable</span>';
      }elseif($buildin->building_availability=='under_maintanance' ){
        $avail='<span class="availabilitycalss orangebac">maintanance</span>';
      }elseif($buildin->building_availability=='under_construction' ){
        $avail='<span class="availabilitycalss orangebac">Construction</span>';
      }elseif($buildin->building_availability=='booked' ){
        $avail='<span class="availabilitycalss orangebac">Tenanted</span>';
      }


//       if($buildin->building_booking_type=='sale'){
//         $propertype='<span class="submenusalerent pull-right">sale</span>';
//         $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
// '.$buildin->unitsaleprice.'(S)</p>';
//       }elseif($buildin->building_booking_type=='rent'){
//         $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
// '.$buildin->unitrentprice.'(R)</p>';
//       $propertype='<span class="submenusalerent pull-right">rent</span>';
//       }elseif($buildin->building_booking_type=='both'){
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$buildin->unitsaleprice.' - '.$buildin->unitsale_max.'(S)</p><p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$buildin->unitrentprice.' - '.$buildin->unitrent_max.'(R)</p>';
      //  $propertype='<span class="submenusalerent pull-right">sale</span><span class="submenusalerent pull-right">rent</span>';
     // }

      $subdivisioncount = mysql_query("SELECT COUNT(tbl_building_floor.building_floor_id) AS countsub, COUNT(CASE WHEN tbl_building_floor.floor_availability = 'available_for_rent' OR tbl_building_floor.floor_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availrentcount, COUNT(CASE WHEN tbl_building_floor.floor_availability = 'available_for_sale' OR tbl_building_floor.floor_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availsalecount, COUNT(CASE WHEN tbl_building_floor.floor_availability = 'unavailable' OR tbl_building_floor.floor_availability = 'under_maintanance' OR tbl_building_floor.floor_availability = 'under_construction'  THEN 1 ELSE NULL END) AS unavailsub  FROM tbl_building_floor WHERE tbl_building_floor.building_id ='".$buildin->bldid."'");
      $subdivcount=mysql_fetch_object($subdivisioncount);
       
         
        

      if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3' || $_SESSION['login_type'] == '4' || $_SESSION['login_type'] == '5'){
          if($typeun=='sale' || $typeun=='both'){
        $bookbtn = '<a href="#" id="butinfo_'.$buildin->bldid.'_complex" data-toggle="modal" data-types="sale" role="button" class="btn btn-small btn-primary hidden-tablet hidden-phone btn btn-warning userinfo " data-target="#detform" >Check Buy</a>';
        }
        if($typeun=='rent' || $typeun=='both'){
            $bookbtnrent = '<a href="#" id="butinfo_'.$buildin->bldid.'_complex" data-toggle="modal" data-types="rent" role="button" class="btn btn-small btn-primary hidden-tablet hidden-phone btn btn-warning userinfo " data-target="#detform" >Check Rent</a>';
        }
        
        
      }elseif($_SESSION['login_type'] == '2'){
        $bookbtn = '';
        $bookbtnrent='';
      }
      

      $occus_data = '';
      if(isset($res_arr) && gw_count($res_arr) != 0) {
        foreach ($res_arr as $okey => $ovalue) { 
          if(isset($ovalue['tots']) && $ovalue['tots']){
            $occus_data.= '<p class="colorgreenclass"><i class="fa fa-home" aria-hidden="true"></i>Total Units : '.$ovalue['tots'] .'</p>';
          } else {
            $occus_data.= '<p class="colorgreenclass"><i class="fa fa-home" aria-hidden="true"></i> Total Units : 0</p>';
          }

          if(isset($ovalue['avl']) && $ovalue['avl']){
            $occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Available : '.$ovalue['avl'] .'</p>';
          } else {
            $occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Available : 0</p>';
          }

          if(isset($ovalue['ten']) && $ovalue['ten']){
            $occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Tenanted : '.$ovalue['ten'] .'</p>';
          } else {
            $occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Tenanted : 0</p>';
          }

          if(isset($ovalue['ooo']) && $ovalue['ooo']){
            $occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit OOO : '.$ovalue['ooo'] .'</p>';
          } else {
            $occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit OOO : 0</p>';
          }

          if(isset($ovalue['rerv']) && $ovalue['rerv']){
            $occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Reserved : '.$ovalue['rerv'] .'</p>';
          } else {
            $occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Reserved : 0</p>';
          }

          if(isset($ovalue['inh']) && $ovalue['inh']){
            $occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Inhouse : '.$ovalue['inh'] .'</p>';
          } else {
            $occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Inhouse : 0</p>';
          }
        }
      }
      
    
      $htmltosend .= ' <div class="col-lg-4 col-xs-6 bottomset '.$displaynoneclass.'">

              <div class="small-box bg-green removemargin"><div class="col-lg-12 col-xs-12 bottomset newbakcolors">  
                    <h3>'.$buildin->name.' </h3>
                  </div>
                <div class="col-lg-12 col-xs-12 imagecontainerblock">

                <img src="'.WEB_URL."img/upload/".$imgbak.'">
              </div>
                <div class="col-lg-12 col-xs-12 contentstyledash">
                  
                  
                  <div class="col-lg-6 col-xs-6 bottomset">

                    <p><span id="'.$buildin->address.'" data-toggle="modal" class="mapshow" data-target="#detform" "><a href="#"><i class="fa fa-map-marker" aria-hidden="true" style="font-size: x-large;"></i></a></span> 
'.$buildin->city.'</p><p>'.$buildin->country.'</p>
        
                   

                  </div>
                  <div class="col-lg-6 col-xs-5 bottomset" style="padding-right: 0px;">

                    
                    <p>'.$pricedivs 

                    .'</p>
                    <p style="font-size: 10px;"><i class="fa fa-briefcase" aria-hidden="true"></i> 
'.
                      $buildin->developername
                    .'</p>

                   
                  </div>
                  
                </div>

<div class="col-lg-12 col-xs-12 contentstyledash">
                  
                  
                  <div class="col-lg-12 col-xs-12 bottomset">

                    '.$occus_data.'

                  </div>
             
                  
                </div>
                <div class="col-lg-12 col-xs-12 bakwhitewithsalerent"></div>
                
              </div>
              
              <div class="col-lg-12 col-xs-12 removepadding whitebg">
                <div class="col-lg-4 col-xs-2">'.$bookbtn.'                                    
                  
                                  </div>
                                  
                <div class="col-lg-4 col-xs-2">'.$bookbtnrent.'                                    
                  
                                  </div>
                                  
                <div class="col-lg-4 col-xs-2">
                   <a class="detailbuttonin pull-right" href="'.WEB_URL.'building/viewbuilding.php?id='.$buildin->bldid.'" >View Complex</a>
                </div>
              </div>
            </div>';

  }


}

//Complex Ends

//Unit Start

elseif($buildingid!=null && $floorid==null){

 
  $conditionbook='';
   if($booktype!=null){
    $conditionbook = " AND EXISTS (SELECT 1 FROM tbl_add_unit AS filter_unit WHERE filter_unit.building_floor_id = tbl_building_floor.building_floor_id AND " . dashboard_booking_type_sql('filter_unit', $booktype) . ")";
   }

   if($availdate!=null){
    $conditionleftdate = " LEFT JOIN tbl_booking ON tbl_booking.booking_block_id = tbl_building_floor.building_floor_id";
    $wheredate =" AND (tbl_building_floor.floor_availability='available' OR (tbl_booking.block_status='unit' AND tbl_booking.status='approved' AND ('".$availnewdate."' NOT BETWEEN tbl_booking.check_in AND tbl_booking.check_out))) GROUP BY tbl_add_building_info.building_floor_id";
   }

   if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){
        
        $usercondition = " AND tbl_building_floor.branch_id IN ( ".$branchids." )";
      } 
      elseif($_SESSION['login_type'] == '2'){
        $usercondition = " AND tbl_add_building_info.ownername='".$loogedid."'";
      }

      $picecondition = " AND ((tbl_add_building_info.unitsaleprice>='".$minprice."' AND tbl_add_building_info.unitsale_max<='".$maxprice."' ) OR tbl_add_building_info.unitrentprice>='".$minprice."' AND tbl_add_building_info.unitrent_max<='".$maxprice."')";


    $floorarray = mysql_query("SELECT tbl_add_building_info.*,tbl_add_floor.*,tbl_building_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_building_info ON tbl_building_floor.building_id = tbl_add_building_info.bldid LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE $_g_cmplx_qry and tbl_building_floor.building_id = '".$buildingid."'".$conditionbook);
    //.$picecondition
    $htmlhead = '<div class="col-lg-12 col-xs-6">
                   <h3 class="newclassforblockheadgreen"> Sub divisions </h3>
                  </div>';
    $htmltosend ='';

    while($allfloor=mysql_fetch_object($floorarray))
      {

        if($allfloor->floor_availability=='available'){
        $classcolor = 'greenbac';
      }elseif($allfloor->floor_availability=='unavailable'){
         $classcolor = 'redbac';
          }elseif($allfloor->floor_availability=='under_maintanance'){ 
           $classcolor = 'orangebac'; 
          }

      if($allfloor->floor_image!=null){
        $imgbak=$allfloor->floor_image;
        
      }else{
        $imgbak="defaultbakfloor.jpg";
        
      } 

        if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3' || $_SESSION['login_type'] == '4' || $_SESSION['login_type'] == '5'){
        $bookbtn = '<a href="#" id="butinfo_'.$allfloor->building_floor_id.'_floor" data-toggle="modal" role="button" class="btn btn-small btn-primary hidden-tablet hidden-phone btn btn-warning userinfo " data-target="#detform" >Check Now</a>';
      }elseif($_SESSION['login_type'] == '2'){
        $bookbtn = '';
      }
//        if($allfloor->floor_book_type=='sale'){
//         $propertype='<span class="submenusalerent pull-right">sale</span>';
//         $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
// '.$allfloor->floor_sale_price.'(S)</p>';
//       }elseif($allfloor->floor_book_type=='rent'){
//         $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
// '.$allfloor->price.'(R)</p>';
//       $propertype='<span class="submenusalerent pull-right">rent</span>';
//       }elseif($allfloor->floor_book_type=='both'){
//         $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
// '.$allfloor->floor_sale_price.'(S)</p><p><i class="fa fa-usd" aria-hidden="true"></i> 
// '.$allfloor->price.'(R)</p>';
//         $propertype='<span class="submenusalerent pull-right">sale</span><span class="submenusalerent pull-right">rent</span>';
//       } 
     $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allfloor->unitsaleprice.' - '.$allfloor->unitsale_max.'(S)</p><p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allfloor->unitrentprice.' - '.$allfloor->unitrent_max.'(R)</p>';


      $unitdivisioncount = mysql_query("SELECT COUNT(tbl_add_unit.uid) AS countunit, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'available_for_rent' OR tbl_add_unit.unit_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availunitrentcount, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'available_for_sale' OR tbl_add_unit.unit_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availsaleunitcount, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'unavailable' OR tbl_add_unit.unit_availability = 'under_maintanance' OR tbl_add_unit.unit_availability = 'under_construction'  THEN 1 ELSE NULL END) AS unavailunit  FROM tbl_add_unit WHERE tbl_add_unit.building_floor_id ='".$allfloor->building_floor_id."'");
      $unitdivcount=mysql_fetch_object($unitdivisioncount);

      $dash_res_arr = [];
      $dash_result_qry = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.status <> 0 AND $_g_cmplx_qry and tbl_add_unit.building_floor_id=".$allfloor->building_floor_id);
      while($dash_row_qry = mysql_fetch_array($dash_result_qry)){
        $keyy = $dash_row_qry['complex'];
        if(isset($dash_res_arr[$keyy]['tots'])) {
          $dash_res_arr[$keyy]['tots'] = gw_num($dash_res_arr[$keyy]['tots']) + 1;
        } else {
          $dash_res_arr[$keyy]['tots'] = 1;
        }

        if($dash_row_qry['availability_status'] == "1") {
          if(isset($dash_res_arr[$keyy]['avl'])) {
            $dash_res_arr[$keyy]['avl'] = gw_num($dash_res_arr[$keyy]['avl']) + 1;
          } else {
            $dash_res_arr[$keyy]['avl'] = 1;
          }
        } else if($dash_row_qry['availability_status'] == "2") {
          $tot_tent = gw_num($tot_tent) + 1;

          if(isset($dash_res_arr[$keyy]['ten'])) {
            $dash_res_arr[$keyy]['ten'] = gw_num($dash_res_arr[$keyy]['ten']) + 1;
          } else {
            $dash_res_arr[$keyy]['ten'] = 1;
          }
        } else if($dash_row_qry['availability_status'] == "3") {
          if(isset($dash_res_arr[$keyy]['ooo'])) {
            $dash_res_arr[$keyy]['ooo'] = gw_num($dash_res_arr[$keyy]['ooo']) + 1;
          } else {
            $dash_res_arr[$keyy]['ooo'] = 1;
          }
        } else if($dash_row_qry['availability_status'] == "4") {
          if(isset($dash_res_arr[$keyy]['rerv'])) {
            $dash_res_arr[$keyy]['rerv'] = gw_num($dash_res_arr[$keyy]['rerv']) + 1;
          } else {
            $dash_res_arr[$keyy]['rerv'] = 1;
          }
        } else if($dash_row_qry['availability_status'] == "5") {
          if(isset($dash_res_arr[$keyy]['inh'])) {
            $dash_res_arr[$keyy]['inh'] = gw_num($dash_res_arr[$keyy]['inh']) + 1;
          } else {
            $dash_res_arr[$keyy]['inh'] = 1;
          }
        }
      }


        if($allfloor->floor_availability=='available_for_sale' || $allfloor->floor_availability=='available_for_rent' || $allfloor->floor_availability=='available_for_both'){
        $avail='<span class="availabilitycalss greenbac">available</span>';
      }elseif($allfloor->floor_availability=='unavailable'){
         $avail='<span class="availabilitycalss redbac">unavailable</span>';
      }elseif($allfloor->floor_availability=='under_maintanance' ){
        $avail='<span class="availabilitycalss orangebac">maintanance</span>';
      }elseif($allfloor->floor_availability=='under_construction' ){
        $avail='<span class="availabilitycalss orangebac">under construction</span>';
      }elseif($allfloor->floor_availability=='booked' ){
        $avail='<span class="availabilitycalss orangebac">Tenanted</span>';
      }

      $dash_occus_data = '';
      if(isset($dash_res_arr) && gw_count($dash_res_arr) != 0) {
        foreach ($dash_res_arr as $okey => $ovalue) { 
          if(isset($ovalue['tots']) && $ovalue['tots']){
            $dash_occus_data.= '<p class="colorgreenclass"><i class="fa fa-home" aria-hidden="true"></i>Total Units : '.$ovalue['tots'] .'</p>';
          } else {
            $dash_occus_data.= '<p class="colorgreenclass"><i class="fa fa-home" aria-hidden="true"></i> Total Units : 0</p>';
          }

          if(isset($ovalue['avl']) && $ovalue['avl']){
            $dash_occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Available : '.$ovalue['avl'] .'</p>';
          } else {
            $dash_occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Available : 0</p>';
          }

          if(isset($ovalue['ten']) && $ovalue['ten']){
            $dash_occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Tenanted : '.$ovalue['ten'] .'</p>';
          } else {
            $dash_occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Tenanted : 0</p>';
          }

          if(isset($ovalue['ooo']) && $ovalue['ooo']){
            $dash_occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit OOO : '.$ovalue['ooo'] .'</p>';
          } else {
            $dash_occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit OOO : 0</p>';
          }

          if(isset($ovalue['rerv']) && $ovalue['rerv']){
            $dash_occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Reserved : '.$ovalue['rerv'] .'</p>';
          } else {
            $dash_occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Reserved : 0</p>';
          }

          if(isset($ovalue['inh']) && $ovalue['inh']){
            $dash_occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Inhouse : '.$ovalue['inh'] .'</p>';
          } else {
            $dash_occus_data.= '<p ><i class="fa fa-home" aria-hidden="true"></i> Unit Inhouse : 0</p>';
          }
        }
      }


        $htmltosend .= '<div class="col-lg-4 col-xs-6 bottomset">

              <div class="small-box bg-green removemargin">
                 
                <div class="col-lg-12 col-xs-12 bottomset newbakcolors">  
                    <h3>'.$allfloor->floor_no.' </h3>
                  </div>
                <div class="col-lg-12 col-xs-12 imagecontainerblock">

                <img src="'.WEB_URL.'img/upload/'.$imgbak.'">
              </div>
                <div class="col-lg-12 col-xs-12 contentstyledash">
                  
                  
                  <div class="col-lg-6 col-xs-6 bottomset">

                    <p><span id="'.$allfloor->address.'" data-toggle="modal" class="mapshow" data-target="#detform" "><a href="#"><i class="fa fa-map-marker" aria-hidden="true" style="font-size: x-large;"></i></a></span> 
'.$allfloor->city.'</p><p>'.$allfloor->country.'</p>
        
                   

                  </div>
                  <div class="col-lg-6 col-xs-5 bottomset" style="padding-right: 0px;">

                    
                    <p>'.$pricedivs.'</p>

                   
                  </div>
                  
                </div>

<div class="col-lg-12 col-xs-12 contentstyledash">
                  
                  
                  <div class="col-lg-12 col-xs-12 bottomset">
                    
          '.$dash_occus_data.'
                     
                    

                  </div>
                  
                  
                </div>
                <div class="col-lg-12 col-xs-12 bakwhitewithsalerent"></div>
                
              </div>
              
              <div class="col-lg-12 col-xs-12 removepadding whitebg">
                <div class="col-lg-6 col-xs-6"> '. $bookbtn .'                                    
                  
                                  </div>
                <div class="col-lg-6 col-xs-6">
                   <a class="detailbuttonin pull-right" href="'.WEB_URL.'building/viewbuilding_floor.php?id='.$allfloor->building_floor_id.'" >Detail</a>
                </div>
              </div>
            </div>';
        
        
      }
    }elseif($buildingid!=null && $floorid!=null){


        $conditionbook='';
       if($booktype!=null){
        $conditionbook = " AND " . dashboard_booking_type_sql('tbl_add_unit', $booktype);
       } 

        if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3'){
        
        $usercondition = " AND tbl_add_unit.branch_id IN ( ".$branchids." )";
      }
      elseif($_SESSION['login_type'] == '2'){
        $usercondition = " AND tbl_add_building_info.ownername='".$loogedid."'";
      }

      $picecondition = " AND ((tbl_add_unit.price BETWEEN '".$minprice."' AND '".$maxprice."') OR (tbl_add_unit.unit_sale_price BETWEEN '".$minprice."' AND '".$maxprice."'))";

        $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.*, tbl_add_unit.price as rentprice, tbl_add_floor.floor_no as floornonew FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE $_g_cmplx_qry and tbl_add_unit.building_floor_id = '".$floorid."'".$conditionbook.$usercondition);
        //.$picecondition
      $htmltosend='';
      $htmlhead = '<div class="col-lg-12 col-xs-6">
                       <h3 class="newclassforblockheadgreen"> Units </h3>
                      </div>';
      while($allUnit=mysql_fetch_object($result_all_unit_array))
      {
        

          if($allUnit->unit_image!=null){
             $imgbak=$allUnit->unit_image;
        
      }else{
        $imgbak="defaultbakunit.jpg";
        
      } 



        if($allUnit->unit_availability=='available'){
        $classcolor = 'greenbac';
      }elseif($allUnit->unit_availability=='unavailable'){
         $classcolor = 'redbac';
          }elseif($allUnit->unit_availability=='under_maintanance'){ 
           $classcolor = 'orangebac'; 
          }

          if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3' || $_SESSION['login_type'] == '4' || $_SESSION['login_type'] == '5'){
        $bookbtn = '<a href="#" id="butinfo_'.$allUnit->uid.'_unit" data-toggle="modal" role="button" class="btn btn-small btn-warning hidden-tablet hidden-phone btn btn-success userinfo " data-target="#detform" >Check Now</a>';
      }elseif($_SESSION['login_type'] == '2'){
        $bookbtn = '';
      }
      if($allUnit->unit_availability=='available_for_sale'){
        $propertype='<span class="submenusalerent pull-right">sale</span>';
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allUnit->unit_sale_price.'(S)</p>';
      }elseif($allUnit->unit_availability=='available_for_rent'){
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allUnit->rentprice.'(R)</p>';
      $propertype='<span class="submenusalerent pull-right">rent</span>';
      }elseif($allUnit->unit_availability=='available_for_both'){
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allUnit->unit_sale_price.'(S)</p><p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allUnit->price.'(R)</p>';
        $propertype='<span class="submenusalerent pull-right">sale</span><span class="submenusalerent pull-right">rent</span>';
      } 

       if($allUnit->unit_availability=='available_for_sale' || $allUnit->unit_availability=='available_for_rent' || $allUnit->unit_availability=='available_for_both'){
         $avail='<span class="availabilitycalss greenbac">available</span>';
      }elseif($allUnit->unit_availability=='unavailable'){
        $avail='<span class="availabilitycalss redbac">unavailable</span>';
      }elseif($allUnit->unit_availability=='under_maintanance' ){
        $avail='<span class="availabilitycalss orangebac">maintanance</span>';
      }elseif($allUnit->unit_availability=='under_construction' ){
        $avail='<span class="availabilitycalss orangebac">Construction</span>';
      }elseif($allUnit->unit_availability=='booked' ){
        $avail='<span class="availabilitycalss orangebac">Tenanted</span>';
      }

        $htmltosend .= ' <div class="col-lg-4 col-xs-6 bottomset">

              <div class="small-box bg-green removemargin">'.
                $avail
                .'<div class="col-lg-12 col-xs-12 bottomset newbakcolors">  
                    <h3>'.$allUnit->unit_no.' </h3>
                    <div class="buildingdownname">'.$allUnit->floornonew.'</div>
                    <div class="buildingdownname">'.$allUnit->name.'</div>
                  </div>
                <div class="col-lg-12 col-xs-12 imagecontainerblock">

                <img src="'.WEB_URL."img/upload/".$imgbak.'">
              </div>
                <div class="col-lg-12 col-xs-12 contentstyledash">
                  
                  
                  <div class="col-lg-12 col-xs-6 bottomset">

                    <p><span id="'.$allUnit->address.'" data-toggle="modal" class="mapshow" data-target="#detform" "><a href="#"><i class="fa fa-map-marker" aria-hidden="true" style="font-size: x-large;"></i></a></span> 
'.$allUnit->city.'</p><p>'.$allUnit->country.'</p>'. $pricedivs              
                    
                  .'</div>
                  
                  
                </div>
                                
              </div>
              
              <div class="col-lg-12 col-xs-12 removepadding whitebg">
                <div class="col-lg-6 col-xs-6">'.$bookbtn.'                                    
                  
                                  </div>
                <div class="col-lg-6 col-xs-6">
                    <a class="detailbuttonin pull-right" href="'.WEB_URL.'unit/viewunit.php?id='.$allUnit->uid.'"'.'>Detail</a>
                </div>
              </div>
            </div>';

      }


      }


      $sendhtml= $htmlhead.$htmltosend;
      
      echo $sendhtml;

  


//Unit Ends


?>
