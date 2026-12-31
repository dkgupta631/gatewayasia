
<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');

session_start();
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}


$_g_cmplx_qry="1=1";
if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
    if(!empty($_SESSION['building_id'])){
        $_g_cmplx_qry = "tbl_add_building_info.bldid =".$_SESSION['building_id'];
    }else{
        $_g_cmplx_qry = "tbl_add_building_info.bldid=0";
    }
}
$option="";
       $result_rent = mysql_query("SELECT * FROM tbl_add_rent order by rid ASC",$link);



$userid = $_POST['userid'];
$blockstatus = $_POST['status'];
$booktype = $_POST['types'];
if($blockstatus=='complex'){
    
    
    
        $sql = mysql_query("SELECT a.*,b.xyear,c.* FROM tbl_add_building_info AS a INNER JOIN tbl_add_year_setup AS b ON a.building_make_year  = b.y_id INNER JOIN tbl_add_admin AS c ON a.ownername  = c.aid where a.bldid=$userid");

        //$sql = "select * from employee where id=".$userid;
        while($row = mysql_fetch_array($sql)){

            $subdivisioncount = mysql_query("SELECT COUNT(tbl_building_floor.building_floor_id) AS countsub, COUNT(CASE WHEN tbl_building_floor.floor_availability = 'available_for_rent' OR tbl_building_floor.floor_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availrentcount, COUNT(CASE WHEN tbl_building_floor.floor_availability = 'available_for_sale' OR tbl_building_floor.floor_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availsalecount, COUNT(CASE WHEN tbl_building_floor.floor_availability = 'unavailable' OR tbl_building_floor.floor_availability = 'under_maintanance' OR tbl_building_floor.floor_availability = 'under_construction'  THEN 1 ELSE NULL END) AS unavailsub,tbl_add_building_info.* FROM tbl_building_floor Inner JOIN tbl_add_building_info ON tbl_building_floor.building_id=tbl_add_building_info.bldid WHERE tbl_building_floor.building_id ='".$row['bldid']."'");
            $subdivcount=mysql_fetch_object($subdivisioncount);

            if($row['building_image']!=null){
              $imgbak=$row['building_image'];
              
            }else{
              $imgbak='defaultbak.jpg';
              
            } 

               $occupingcount = mysql_query("SELECT COUNT(tbl_add_unit.uid) AS totcountsub, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'available_for_rent' OR tbl_add_unit.unit_availability = 'available_for_both' OR tbl_add_unit.unit_availability = 'available_for_sale' THEN 1 ELSE NULL END) AS availcount, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'unavailable' OR tbl_add_unit.unit_availability = 'under_maintanance' OR tbl_add_unit.unit_availability = 'under_construction' OR tbl_add_unit.unit_availability = 'booked'  THEN 1 ELSE NULL END) AS unavailcount  FROM tbl_add_unit WHERE tbl_add_unit.building_id ='".$row['bldid']."'");
            $totoccuping=mysql_fetch_array($occupingcount);

            $totrooms=$totoccuping['totcountsub'];
            $roomsunavailable=$totoccuping['totcountsub'];
            $roomsavailable=$totoccuping['availcount'];

            $occupancycount=gw_num($totrooms)-gw_num($roomsavailable);

        ?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">
       <div class="">
        <div class="col-lg-12 col-xs-12 headbname">
            <h4><?php echo $row['name']; ?><!--<button id="printpdfbtn">Download</button>--><button type="button" class="close pull-right" data-dismiss="modal">&times;</button><button id="generatepdfpop" class="pull-right">Download</button>
 </h4>
         
        </div>
<br>
<br><br>
        <div style="border-top-width: 1px;border-top-style: dotted;border-left-width: 1px;border-left-style: dotted;border-bottom-width: 1px;border-bottom-style: dotted;border-right-width: 1px;border-right-style: dotted;">
 
 
<ul id="sidebar-left-book">  
  <li>
    
    <ul class="submenu">
      <li class="submenu-ebene1 link inactive comdexx">Complex Details<i class="fa fa-arrow-down pull-right" aria-hidden="true"></i></li>
      <li>

        <ul class="submenu-ebene2">
          <li class="inactive-ebene2">
              <div class="containfullcheck">
        <div class="col-lg-4 col-xs-12 imagecontainerchhek compleximg">
          <img src='<?php echo WEB_URL."img/upload/".$imgbak; ?>'>
        </div>
        <div class="col-lg-8 col-xs-12 bodycontentfull">
        <div class="col-lg-12 col-xs-12 eachtextcontent">

          <div class="col-lg-6 col-xs-12 squarefeeet">
              Total Area
          </div>
          <div class="col-lg-6 col-xs-12 squarefeeet">
              : <?php echo $row['totalsqft']; ?> Sqr.Ft
<a href="<?php echo WEB_URL; ?>booking/notification.php" target="_blank" style="padding-top: 2px;margin-top: -25px;margin-left: 207px;"> <img src="<?php echo WEB_URL."img/notification.png"?>"width="35" height="35" title="Notification" style="" alt="Notification" ><span style="color: red">(0)</span></a>
          </div>

        </div>

        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Total Sub division 
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->countsub; ?>
            </div>
        </div>

        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Available Sub division for rent
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->availrentcount; ?>
            </div>
        </div>

        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Available Sub division for sale
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->availsalecount; ?>
            </div>
        </div>

        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Unavailable Sub division 
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->unavailsub; ?>
            </div>
        </div>

        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Secretary Name
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->secretaryname; ?>
            </div>
        </div>
        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Secretary Mobile
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->secrataty_mobile; ?>
            </div>
        </div>
        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Moderator Name 
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->moderatorname; ?>
            </div>
        </div>
        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Moderator Mobile
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->moderator_mobile; ?>
            </div>
        </div>
        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Security Guard Mobile 
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->security_guard_mobile; ?>
            </div>
        </div>


      </div>

        </div>

          </li>
          <li></li>          
         </ul>
     
    </li>
 </ul>
 </li>
 </ul>
   

    </div>
  
      
       <!-- <div class="col-lg-12 col-xs-12">
        <?php
       //$subdivisionfields=mysql_query("SELECT b.*,d.*,c.* FROM tbl_building_floor AS b INNER JOIN tbl_add_building_info AS c ON b.building_id  = c.bldid INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id where c.bldid='".$row['bldid']."'");
        ?>
         <table class="tablecheckinunit">
             <thead>
              <tr class="headtrnew"><td>Subdivision Details</td></tr>
              <tr>
                <th>No</th>
                <th>Sub Division</th>
                <th>Area(Square feet)</th>
                <th>Status</th>
                
                <th>Owner/Renter</th>
                <th>Checkout</th>
                <th>Schedule</th>
              </tr>
            </thead>
            <tbody>
              <?php
               // $i=1;
              // while($rowsubss= mysql_fetch_array($subdivisionfields)){ ?>
              <tr>
                <td><?php //echo $i; ?></td>
                <td><?php //echo $rowsubss['floor_no']; ?></td>
                <td><?php //echo $rowsubss['sqft']; ?></td>
                <td><?php // echo $rowsubss['floor_availability']; ?></td>
                
                 
                <td></td>  
                <td></td>             
                <td><button>Scehdule</button></td>
              </tr>
            <?php // $i++; } ?>
            </tbody>
          </table>
      </div>
-->
        <div class="col-lg-12 col-xs-12">
          <?php

              $unitfields = mysql_query("SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_building_info AS c ON b.building_id  = c.bldid INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id LEFT JOIN tbl_add_contract AS e ON e.unit_id = a.uid where c.bldid='".$row['bldid']."'");

              $newunitfields = mysql_query("SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_building_info AS c ON b.building_id  = c.bldid INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id LEFT JOIN tbl_add_contract AS e ON e.unit_id = a.uid where c.bldid='".$row['bldid']."'");

             // echo $row['bldid'];
              $newsubdivision = mysql_query("SELECT a.*,b.* FROM  tbl_building_floor as a INNER JOIN tbl_add_floor AS b ON a.floor_id = b.fid where a.building_id='".$row['bldid']."' group by a.floor_id");


           ?>
<div >
   <h4>Search Filter</h4>
  <div class="box box-info" style="background: white;">
   
      <!-- /.box-header -->
      <div class="box-body">

         <div class="row">
        
         <div class="col-lg-2 col-xs-7">
           <input type="hidden" name="tbuildingfloor" id="tbuildingfloor" value='0'>
 <input type="hidden" name="tbuilding" id="tbuilding" value=<?php echo $row['bldid']; ?>>
         <select id="txtunittype" name="txtunittype">
          <option value="">--Choose Availability--</option>
          <?php if($booktype=='sale'){ ?>
           <option value='Available'>Available</option>
           <option value="Blocked">Blocked</option>
          <?php }elseif($booktype=='rent'){ ?>
            <option value='Available'>Available Rent</option>
           <option value="Blocked">Blocked Rent</option>
          <?php } ?>
        <option value="Sold">Sold</option>
        
        </select>
         </div>
           <div class="col-lg-2 col-xs-7">
          <select id="txtsubdivision" name="txtsubdivision">
          <option value="">--Choose Sub Division--</option>
          <?php while($rowdiv= mysql_fetch_array($newsubdivision)){  ?>
   <option value="<?php echo $rowdiv['building_floor_id']; ?>">
                            <?php echo $rowdiv['floor_no']; ?>
                          </option>
        <?php } ?>
        </select>
         </div>
         <div class="col-lg-2 col-xs-7">
          <select id="txtunitcode" name="txtunitcode">
          <option value="">--Choose Unit--</option>
          <?php while($rowunitcode= mysql_fetch_array($newunitfields)){  ?>
   <option value="<?php echo $rowunitcode['unitcode']; ?>">
                            <?php echo $rowunitcode['unitcode']; ?>
                          </option>
        <?php } ?>
        </select>
         </div>

       <!--<div class="col-lg-2 col-xs-7 ">
         <div class="botradio">
         <input type="radio" name="rdtype" value="owner"><span>Owner</span>
       </div>
         </div>
         <div class="col-lg-2 col-xs-7">
           <div class="botradio">
         <input type="radio" name="rdtype" value="renter"><span> Renter</span> 
       </div>
         </div>-->
         <div class="col-lg-2 col-xs-7">
          <div class="occupancy">
         Occupancy : <span> ( <?php echo $occupancycount; ?> ) </span>
       </div>
         </div>
        
         </div>
       </div>
       <div id="loadunitfilter">
           
           
        <?php if($booktype=='both' || $booktype=='sale') { ?> 
           
            <table class="checknowunitbookpop">
             <thead>
             
              <tr>
             <!--    <th>Sub Division</th> -->
                <th >Image</th>
                <th id="sort_unit">Units</th>
                
                <!--<th>Unit Type</th>-->
               <!--  <th>Unit Code</th> -->
                
                <th> Actual Price Sold</th>
                <th> Listed Price</th>
                <!--<th> Unit Price for Rent</th>-->
              <!--   <th> Sold Price</th>
                <th> Rented Price</th> -->
                <!--<th> Checkout Date</th>-->
                
                
                <th> Owner</th>
                <th> Description</th>
                <!--<th> Renter</th>-->
                 <!--<th> Status Availability</th>-->
                <!--<th> Unit Status</th>-->
               <!-- <th>Sale Status</th>
                <th>Rent Status</th>
                <th>Owner</th>-->
                <th>Check CRM</th>
                <th>Check History</th>
                <th>Check Unit</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $i=1;
               while($rowsfds= mysql_fetch_array($unitfields)){  
               
                if($rowsfds['unit_booking_type']=='sale' || $rowsfds['unit_booking_type']=='both'){
               
               ?>

              <tr>
          <!--  <td><a target="_blank" href="<?php //echo WEB_URL.'building/viewbuilding_floor.php?id='.$rowsfds['building_floor_id']; ?>"><?php //echo $rowsfds['floor_no']; ?></a></td> -->
                <td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo WEB_URL.'img/upload/'.$rowsfds['pic']; ?>"></td>
                <td><a target="_blank" href="<?php echo WEB_URL.'unit/viewunit.php?id='.$rowsfds['uid']; ?>"><?php echo $rowsfds['unit_no']; ?></a></td>
                <!--<td><?php echo $rowsfds['unit_booking_type']; ?></td>-->
               <!--  <td><?php //echo $rowsfds['unitcode']; ?></td> -->
                
                <!--<td><?php echo $rowsfds['price']; ?></td>-->
                <td><?php echo $rowsfds['net_amount_for_sale']; ?></td>
                <td><?php  echo $rowsfds['unit_sale_price']; ?></td>
                <?php
                    if(gw_rel($rowsfds['net_amount_for_sale'], '>=', $rowsfds['unit_sale_price'])){
                      $salecolor="greenlargenew";
                    }else{
                      $salecolor="redlargenew";
                    }

                    if(gw_rel($rowsfds['net_amount_for_rent'], '>=', $rowsfds['price'])){
                      $rencolor="greenlargenew";
                    }else{
                      $rencolor="redlargenew";
                    }


                 ?>
               <!--  <td class="<?php //echo $salecolor; ?>"><?php //echo $rowsfds['net_amount_for_sale']; ?></td>
                <td class="<?php //echo $rencolor; ?>"><?php //echo $rowsfds['net_amount_for_rent']; ?></td> -->
                <!--<td><?php echo $rowsfds['r_contract_to']; ?></td>-->
                <td></td>
                <td>
                    <span class="opendescription">
                        <?php echo gw_substr($rowsfds['gd'], 0, 35); ?>
                        <div class="contentdescription" style="display:none">
                            <span class="closebuttondescription pull-right">X</span>
                            <?php echo $rowsfds['gd']; ?>
                            
                        </div>
                    </span>
                    
                </td>
                 <!--<td><?php  ?></td>-->
                <!--<td><?php //echo $rowsfds['price']; ?></td>-->
               
               
               <!--<td><?php if($rowsfds['status']=="0"){echo "DeActive";}else{echo "Active";} ?></td>-->
                 <td><a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/unit_crm_details.php?id='.$rowsfds['uid']; ?>" data-original-title="Check CRM" target="_blank">Check CRM</a>
                  </td>
                   <td><a class="btn btn-primary" data-toggle="tooltip" href="#" data-original-title="History">Check History</a></td>
                   <td><a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'unit/viewunit.php?id='.$rowsfds['uid']; ?>" data-original-title="Details">Check Unit</a></td>
                   
                   <td>
                  <?php 
                    $available= '<span data-search="Available" style="color:green;font-size: 15px;font-weight: bold;">Available</span>';
                    $blocked= '<span data-search="Blocked" style="color:red;font-size: 15px;font-weight: bold;">Blocked</span>';
                    $sold= '<span data-search="Sold" style="color:orange;font-size: 15px;font-weight: bold;">Sold</span>';
                    if($rowsfds['unit_availability']=='available_for_sale'){
                      echo $available;
                  }elseif($rowsfds['unit_availability']=='available_for_both'){
                    echo $available;
                  }elseif($rowsfds['unit_availability']=='unavailable'){
                    echo $blocked;
                  }elseif($rowsfds['unit_availability']=='under_maintanance'){
                    echo $blocked;
                  }elseif($rowsfds['unit_availability']=='under_construction'){
                    echo $blocked;
                  }elseif($rowsfds['unit_availability']=='booked'){
                    echo $sold;
                  }  ?>
                
              </td>
                   
                   
                   
              </tr>
              <?php } ?>
            <?php $i++; } ?>
            </tbody>
          </table>
          
          <?php }elseif($booktype=='rent') { ?> 
           
            <table class="checknowunitbookpop">
             <thead>
             
              <tr>
             <!--    <th>Sub Division</th> -->
                <th >Image</th>
                <th id="sort_unit">Units</th>
                
                <!--<th>Unit Type</th>-->
               <!--  <th>Unit Code</th> -->
                
                <th> Price Rented</th>
                <th> Listed Rent</th>
                <!--<th> Unit Price for Rent</th>-->
              <!--   <th> Sold Price</th>
                <th> Rented Price</th> -->
                <!--<th> Checkout Date</th>-->
                
                
                <th> Owner</th>
                <th> Renter</th>
                <th> Description</th>
                
                 <!--<th> Status Availability</th>-->
                <!--<th> Unit Status</th>-->
               <!-- <th>Sale Status</th>
                <th>Rent Status</th>
                <th>Owner</th>-->
                <th>Check CRM</th>
                <th>Check History</th>
                <th>Check Unit</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $i=1;
               while($rowsfds= mysql_fetch_array($unitfields)){  
                if($rowsfds['unit_booking_type']=='rent' || $rowsfds['unit_booking_type']=='both'){
                    ?>
              <tr>
          <!--  <td><a target="_blank" href="<?php //echo WEB_URL.'building/viewbuilding_floor.php?id='.$rowsfds['building_floor_id']; ?>"><?php //echo $rowsfds['floor_no']; ?></a></td> -->
                <td><img class="photo_img_round" style="width:50px;height:50px;" src="<?php echo WEB_URL.'img/upload/'.$rowsfds['pic']; ?>"></td>
                <td><a target="_blank" href="<?php echo WEB_URL.'unit/viewunit.php?id='.$rowsfds['uid']; ?>"><?php echo $rowsfds['unit_no']; ?></a></td>
                <!--<td><?php echo $rowsfds['unit_booking_type']; ?></td>-->
               <!--  <td><?php //echo $rowsfds['unitcode']; ?></td> -->
                
                <!--<td><?php echo $rowsfds['price']; ?></td>-->
                <td><?php echo $rowsfds['net_amount_for_rent']; ?></td>
                <td><?php  echo $rowsfds['price']; ?></td>
                <?php
                    if(gw_rel($rowsfds['net_amount_for_sale'], '>=', $rowsfds['unit_sale_price'])){
                      $salecolor="greenlargenew";
                    }else{
                      $salecolor="redlargenew";
                    }

                    if(gw_rel($rowsfds['net_amount_for_rent'], '>=', $rowsfds['price'])){
                      $rencolor="greenlargenew";
                    }else{
                      $rencolor="redlargenew";
                    }


                 ?>
               <!--  <td class="<?php //echo $salecolor; ?>"><?php //echo $rowsfds['net_amount_for_sale']; ?></td>
                <td class="<?php //echo $rencolor; ?>"><?php //echo $rowsfds['net_amount_for_rent']; ?></td> -->
                <!--<td><?php echo $rowsfds['r_contract_to']; ?></td>-->
                <td></td>
                <td></td>
                <td>
                    
                    <span class="opendescription">
                        <?php echo gw_substr($rowsfds['gd'], 0, 35); ?>
                        <div class="contentdescription" style="display:none">
                            <span class="closebuttondescription pull-right">X</span>
                            <?php echo $rowsfds['gd']; ?>
                            
                        </div>
                    </span>
                    
                </td>
                 <!--<td><?php  ?></td>-->
                <!--<td><?php //echo $rowsfds['price']; ?></td>-->
               
              
               <!--<td><?php if($rowsfds['status']=="0"){echo "DeActive";}else{echo "Active";} ?></td>-->
                 <td><a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/unit_crm_details.php?id='.$rowsfds['uid']; ?>" data-original-title="Check CRM" target="_blank">Check CRM</a>
                  </td>
                   <td><a class="btn btn-primary" data-toggle="tooltip" href="#" data-original-title="History">Check History</a></td>
                   <td><a class="btn btn-primary" target="_blank" data-toggle="tooltip" href="<?php echo WEB_URL.'unit/viewunit.php?id='.$rowsfds['uid']; ?>" data-original-title="Details">Check Unit</a></td>
                   
                   <td>
                  <?php 
                    $available= '<span data-search="Available" style="color:green;font-size: 15px;font-weight: bold;">Available Rent</span>';
                    $blocked= '<span data-search="Blocked" style="color:red;font-size: 15px;font-weight: bold;">Blocked Rent</span>';
                    $sold= '<span data-search="Sold" style="color:orange;font-size: 15px;font-weight: bold;">Sold</span>';
                    if($rowsfds['unit_availability']=='available_for_rent'){
                      echo $available;
                  }elseif($rowsfds['unit_availability']=='available_for_both'){
                    echo $available;
                  }elseif($rowsfds['unit_availability']=='unavailable'){
                    echo $blocked;
                  }elseif($rowsfds['unit_availability']=='under_maintanance'){
                    echo $blocked;
                  }elseif($rowsfds['unit_availability']=='under_construction'){
                    echo $blocked;
                  }elseif($rowsfds['unit_availability']=='booked'){
                    echo $sold;
                  }  
                  
                 
                  ?>
                
              </td>
                   
              </tr>
              <?php } ?>
            <?php $i++; } ?>
            </tbody>
          </table>
          
          <?php } ?> 
          
          
          
          
          
          
        </div>
        </div>
        </div>
        
        
       </div>

           <?php
        }
      
    
    
    
    
    
    
    
    
    
}elseif($blockstatus=='floor'){
          $sql = mysql_query("SELECT a.*,b.*,c.* FROM tbl_building_floor AS a INNER JOIN tbl_add_building_info AS b ON a.building_id  = b.bldid INNER JOIN tbl_add_floor AS c ON c.fid  = a.floor_id where a.building_floor_id=$userid");

        //$sql = "select * from employee where id=".$userid;
        while($row = mysql_fetch_array($sql)){
            
            $subdivisioncount = mysql_query("SELECT COUNT(tbl_add_unit.uid) AS countsub,COUNT(CASE WHEN tbl_add_unit.unit_availability = 'available_for_rent' OR tbl_add_unit.unit_availability = 'available_for_both' OR tbl_add_unit.unit_availability = 'available_for_sale' THEN 1 ELSE NULL END) AS availcount, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'available_for_rent' OR tbl_add_unit.unit_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availrentcount,COUNT(CASE WHEN tbl_add_unit.unit_availability = 'unavailable' OR tbl_add_unit.unit_availability = 'under_maintanance' OR tbl_add_unit.unit_availability = 'under_construction' OR tbl_add_unit.unit_availability = 'booked'  THEN 1 ELSE NULL END) AS unavailcount, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'available_for_sale' OR tbl_add_unit.unit_availability = 'available_for_both' THEN 1 ELSE NULL END) AS availsalecount, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'unavailable' OR tbl_add_unit.unit_availability = 'under_maintanance' OR tbl_add_unit.unit_availability = 'under_construction'  THEN 1 ELSE NULL END) AS unavailsub  FROM tbl_add_unit WHERE tbl_add_unit.building_floor_id ='".$row['building_floor_id']."'");
            $subdivcount=mysql_fetch_object($subdivisioncount);


$occupingcount = mysql_query("SELECT COUNT(tbl_add_unit.uid) AS totcountsub, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'available_for_rent' OR tbl_add_unit.unit_availability = 'available_for_both' OR tbl_add_unit.unit_availability = 'available_for_sale' THEN 1 ELSE NULL END) AS availcount, COUNT(CASE WHEN tbl_add_unit.unit_availability = 'unavailable' OR tbl_add_unit.unit_availability = 'under_maintanance' OR tbl_add_unit.unit_availability = 'under_construction' OR tbl_add_unit.unit_availability = 'booked'  THEN 1 ELSE NULL END) AS unavailcount  FROM tbl_add_unit WHERE tbl_add_unit.building_id ='".$row['bldid']."'");
            $totoccuping=mysql_fetch_array($occupingcount);

            $totrooms=$totoccuping['totcountsub'];
            //$roomsunavailable=$totoccuping['totcountsub'];
            $roomsavailable=$totoccuping['availcount'];

            $occupancycount=gw_num($totrooms)-gw_num($roomsavailable);

            if($row['floor_image']!=null){
              $imgbak=$row['floor_image'];
              
            }else{
              $imgbak='defaultbak.jpg';
              
            } 
        ?>
  
       <div class="">
        <div class="col-lg-12 col-xs-12 headbname">
            <h4><?php echo $row['floor_no']; ?><button id="generatepdfpop" class="pull-right">Download</button></h4>
        </div>
        <br>
        <br>
         <br>
              <div style="border-top-width: 1px;border-top-style: dotted;border-left-width: 1px;border-left-style: dotted;border-bottom-width: 1px;border-bottom-style: dotted;border-right-width: 1px;border-right-style: dotted;">
 
 
<ul id="sidebar-left-book">  
  <li>
    
    <ul class="submenu">
      <li class="submenu-ebene1 link inactive comdexx">Sub Division</li>
      <li>

        <ul class="submenu-ebene2">
          <li class="inactive-ebene2">
             <div class="containfullcheck">
        <div class="col-lg-4 col-xs-12 imagecontainerchhek floorimgcheck">
          <img src='<?php echo WEB_URL."img/upload/".$imgbak; ?>'>
        </div>
        <div class="col-lg-8 col-xs-12 bodycontentfull">
          <div class="col-lg-12 col-xs-12 eachtextcontent">
          <div class="col-lg-6 col-xs-12 squarefeeet">
              Complex Name
          </div>
          <div class="col-lg-6 col-xs-12">
              : <?php echo $row['name']; ?> 
          </div>
        </div>
        <div class="col-lg-12 col-xs-12 eachtextcontent">
          <div class="col-lg-6 col-xs-12 squarefeeet">
              Total Area
          </div>
          <div class="col-lg-6 col-xs-12 squarefeeet">
              : <?php echo $row['sqft']; ?> Sqr.Ft
          </div>
        </div>

        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Total Unit
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->countsub; ?>
            </div>
        </div>

        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Available Unit for rent
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->availrentcount; ?>
            </div>
        </div>

        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Available Unit for sale
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->availsalecount; ?>
            </div>
        </div>

        <div class="col-lg-12 col-xs-12 eachtextcontent">
            <div class="col-lg-6 col-xs-12">
              Unavailable Unit 
            </div>
            <div class="col-lg-6 col-xs-12">
              : <?php echo $subdivcount->unavailsub; ?>
            </div>
        </div>
      </div>

        </div>
        
          </li>
                 
         </ul>
     
    </li>
 </ul>
 </li>
 </ul>
   

    </div>
       

        <div class="col-lg-12 col-xs-12">
          <?php

              $unitfields = mysql_query("SELECT a.*,b.*,d.*,e.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id LEFT JOIN tbl_add_contract AS e ON e.unit_id = a.uid where a.building_floor_id='".$row['building_floor_id']."'");

               $newunitfields = mysql_query("SELECT a.*,b.*,d.*,e.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id LEFT JOIN tbl_add_contract AS e ON e.unit_id = a.uid where a.building_floor_id='".$row['building_floor_id']."'");


           ?>
              <h4>Search Filter</h4>
  <div class="box box-info" style="background: white;">
   
      <!-- /.box-header -->
      <div class="box-body">

         <div class="row">
        
         <div class="col-lg-2 col-xs-7">
 <input type="hidden" name="tbuilding" id="tbuilding" value=<?php echo $row['bldid']; ?>>
  <input type="hidden" name="tbuildingfloor" id="tbuildingfloor" value=<?php echo $row['building_floor_id']; ?>>
         <select id="txtunittype" name="txtunittype">
          <option value="0">--Select Unit Type--</option>
       <option value="rent">Rent</option>
        <option value="sale">Sale</option>
        <option value="both">Both sale or rent</option>
        </select>
         </div>
         <div class="col-lg-2 col-xs-7">
          <select id="txtunitcode" name="txtunitcode">
          <option value="0">--Select Unit Code--</option>
          <?php while($rowunitcode= mysql_fetch_array($newunitfields)){  ?>
   <option value="<?php echo $rowunitcode['unitcode']; ?>">
                            <?php echo $rowunitcode['unitcode']; ?>
                          </option>
        <?php } ?>
        </select>
         </div>
       <div class="col-lg-2 col-xs-7">
         <input type="radio" name="rdtype1" value="owner"><span>Owner</span>
         </div>
         <div class="col-lg-2 col-xs-7">
         <input type="radio" name="rdtype1" value="renter"> Renter
         </div>
        <div class="col-lg-2 col-xs-7">
          <div class="occupancy">
         Occupancy : <span> ( <?php echo $occupancycount; ?> ) </span>
         </div>
        </div>
         </div>
       </div>
        <div id="loadunitfilter">
          <table class="checknowunitbookpop">
             <thead>
              
             <tr>
             <!--    <th>Sub Division</th> -->
                <th id="sort_unit">Units</th>
                
                <th>Unit Type</th>
               <!--  <th>Unit Code</th> -->
                
                <th> Unit Price for Sale</th>
                <th> Unit Price for Rent</th>
              <!--   <th> Sold Price</th>
                <th> Rented Price</th> -->
                <th> Checkout Date</th>
                
                <th> Description</th>
                <th> Owner</th>
                <th> Renter</th>
                 <th> Status Availability</th>
                <th> Unit Status</th>
               <!-- <th>Sale Status</th>
                <th>Rent Status</th>
                <th>Owner</th>-->
                <th>Check CRM</th>
                <th>Unit History</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $i=1;
               while($rowsfds= mysql_fetch_array($unitfields)){ ?>
                 <tr>
          <!--  <td><a target="_blank" href="<?php //echo WEB_URL.'building/viewbuilding_floor.php?id='.$rowsfds['building_floor_id']; ?>"><?php //echo $rowsfds['floor_no']; ?></a></td> -->
                <td><a target="_blank" href="<?php echo WEB_URL.'unit/viewunit.php?id='.$rowsfds['uid']; ?>"><?php echo $rowsfds['unit_no']; ?></a></td>
                <td><?php echo $rowsfds['unit_booking_type']; ?></td>
               <!--  <td><?php //echo $rowsfds['unitcode']; ?></td> -->
                
                <td><?php echo $rowsfds['price']; ?></td>
                <td><?php  echo $rowsfds['unit_sale_price']; ?></td>
                <?php
                    if(gw_rel($rowsfds['net_amount_for_sale'], '>=', $rowsfds['unit_sale_price'])){
                      $salecolor="greenlargenew";
                    }else{
                      $salecolor="redlargenew";
                    }

                    if(gw_rel($rowsfds['net_amount_for_rent'], '>=', $rowsfds['price'])){
                      $rencolor="greenlargenew";
                    }else{
                      $rencolor="redlargenew";
                    }


                 ?>
               <!--  <td class="<?php //echo $salecolor; ?>"><?php //echo $rowsfds['net_amount_for_sale']; ?></td>
                <td class="<?php //echo $rencolor; ?>"><?php //echo $rowsfds['net_amount_for_rent']; ?></td> -->
                <td><?php echo $rowsfds['r_contract_to']; ?></td>
                <td><?php echo $rowsfds['gd']; ?></td>
                 <td><?php  ?></td>
                <td><?php //echo $rowsfds['price']; ?></td>
               
                <td>
                  <?php 
                    if($rowsfds['unit_availability']=='available_for_sale'){
                      echo 'Available for Sale';
                  }elseif($rowsfds['unit_availability']=='available_for_rent'){
                    echo 'Available for Rent';
                  }elseif($rowsfds['unit_availability']=='available_for_both'){
                    echo 'Available for Sale Sale or Rent';
                  }elseif($rowsfds['unit_availability']=='unavailable'){
                    echo 'Unavilable';
                  }elseif($rowsfds['unit_availability']=='under_maintanance'){
                    echo 'Under Maintanance';
                  }elseif($rowsfds['unit_availability']=='under_construction'){
                    echo 'Under Construction';
                  }elseif($rowsfds['unit_availability']=='booked'){
                    echo 'Tenanted';
                  }  ?>
                
              </td>
               <td><?php if($rowsfds['status']=="0"){echo "DeActive";}else{echo "Active";} ?></td>
                 <td><a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/unit_crm_details.php?id='.$rowsfds['uid']; ?>" data-original-title="Check CRM" target="_blank">Check CRM</a>
                  </td>
                   <td><a class="btn btn-primary" data-toggle="tooltip" href="#" data-original-title="History">History</a></td>
              </tr>

                <!--   <tr>
           <td><a target="_blank" href="<?php //echo WEB_URL.'building/viewbuilding_floor.php?id='.$rowsfds['building_floor_id']; ?>"><?php //echo $rowsfds['floor_no']; ?></a></td>
                <td><a target="_blank" href="<?php //echo WEB_URL.'unit/viewunit.php?id='.$rowsfds['uid']; ?>"><?php //echo $rowsfds['unit_no']; ?></a></td>
                <td><?php //echo $rowsfds['unit_booking_type']; ?></td>
                 <td><?php //echo $rowsfds['unitcode']; ?></td>
                <td><?php //echo $rowsfds['price']; ?></td>
                <td><?php  //echo $rowsfds['unit_sale_price']; ?></td>
                <?php
                  /*  if($rowsfds['net_amount_for_sale']>=$rowsfds['unit_sale_price']){
                      $salecolor="greenlargenew";
                    }else{
                      $salecolor="redlargenew";
                    }

                    if($rowsfds['net_amount_for_rent']>=$rowsfds['price']){
                      $rencolor="greenlargenew";
                    }else{
                      $rencolor="redlargenew";
                    }*/


                 ?>
                <td class="<?php //echo $salecolor; ?>"><?php //echo $rowsfds['net_amount_for_sale']; ?></td>
                <td class="<?php //echo $rencolor; ?>"><?php //echo $rowsfds['net_amount_for_rent']; ?></td>
                <td><?php //echo $rowsfds['unit_availability']; ?></td>
                <td><?php  ?></td>
                
                <td><?php //echo $rowsfds['price']; ?></td>
                <td><?php //echo $rowsfds['unit_sale_price']; ?></td>
                <td>
                  <?php 
                   /* if($rowsfds['unit_availability']=='available_for_sale'){
                      echo 'Available for Sale';
                  }elseif($rowsfds['unit_availability']=='available_for_rent'){
                    echo 'Available for Rent';
                  }elseif($rowsfds['unit_availability']=='available_for_both'){
                    echo 'Available for Sale Sale or Rent';
                  }elseif($rowsfds['unit_availability']=='unavailable'){
                    echo 'Unavilable';
                  }elseif($rowsfds['unit_availability']=='under_maintanance'){
                    echo 'Under Maintanance';
                  }elseif($rowsfds['unit_availability']=='under_construction'){
                    echo 'Under Construction';
                  }//elseif($rowsfds['unit_availability']=='booked'){
                    //echo 'Tenanted';*/
                  //}  ?>
                
              </td>
                 <td><a class="btn btn-primary" data-toggle="tooltip" href="<?php //echo WEB_URL.'booking/unit_crm_details.php?id='.$rowsfds['uid']; ?>" data-original-title="Check CRM" target="_blank">Check CRM</a></td>
                   <td><a class="btn btn-primary" data-toggle="tooltip" href="#" data-original-title="History">History</a></td>
              </tr> -->
            <?php $i++; } ?>
            </tbody>
          </table>
        </div>
        </div>
        
        
       </div>

           <?php
        } } elseif($blockstatus=='unit'){
          $sql =  mysql_query("SELECT tbl_add_unit.*,tbl_add_unit.price as unitprice, tbl_add_building_info.*,tbl_add_floor.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.uid = '".$userid."'");
          

        //$sql = "select * from employee where id=".$userid;
        while($row = mysql_fetch_array($sql)){

        ?>
        
                   

          
            <table width="593" class="table table-striped tablcss ">
            
              <tr>
                <td width="152"><b> </b></td>
                <td width="141"></td>
                <td width="54">&nbsp;</td>
                <td width="74"></td>
                <td width="148"></td>
              </tr>
            
          </table>
          </div>
          <br>
          <div style="border-top-width: 1px;border-top-style: dotted;border-left-width: 1px;border-left-style: dotted;border-bottom-width: 1px;border-bottom-style: dotted;border-right-width: 1px;border-right-style: dotted;">
        <table width="671" class="table table-striped tablcss ">
            <thead>
              <tr>
                <td width="126"><b>Complex Name </b></td>
                <td width="171"><?php echo $row['name']; ?></td>
                <td width="13">&nbsp;</td>
                <td width="197"><b>Sub division</b></td>
                <td width="140"><?php echo $row['floor_no'];?></td>
              </tr>
              <tr>
                <td><b>Unit Name</b></td>
                <td><?php echo $row['unit_no']; ?></td>
                <td>&nbsp;</td>
                <td><b>Total Sqft</b></td>
                <td><?php echo $row['ssq']; ?></td>
                
                
              </tr>
              
               
                <tr>
                <td><b>Specification</b></td>
                <td><?php echo $row['sd']; ?></td>
                <td>&nbsp;</td>
                 

          
           
              </tr>
                <tr>
                  <?php if($row['unit_booking_type']=='rent'){ ?>
                              <td><b>Rental Price</b></td>
                  <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['unitprice']; ?>"/><?php echo $row['unitprice']; ?></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                      <?php }elseif($row['unit_booking_type']=='sale'){ ?>
                              <td><b>Sale Price</b></td>
                  <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['unit_sale_price']; ?>"/><?php echo $row['unit_sale_price']; ?></td>
                  <td>&nbsp;</td>
                  <td>&nbsp;</td>
                      <?php }elseif($row['unit_booking_type']=='both'){ ?>

                              <td><b>Rental Price</b></td>
                              <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['unitprice']; ?>"/><?php echo $row['unitprice']; ?></td>
                               <td>&nbsp;</td>
                              <td><b>Sale Price</b></td>
                              <td><input type="hidden" name="txtprice" id="txtprice" value="<?php echo $row['unit_sale_price']; ?>"/><?php echo $row['unit_sale_price']; ?></td>
                      <?php } ?>
                  
                  
                  
                </tr>

                
               
              <tr>
                <td></td>
                <td> <input type="submit" name="submitschedule" class="btn btn-primary ouis ppp" value="Schedule"/></td>
                <td></td>
                <td><b></b></td>
                <td></td>
              </tr>
            </thead></table>
        </div>
          
 <?php    } } ?>

  <script type="text/javascript">
              var tablelead=$('.checknowunitbookpop').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );
    
    $('#txtunitcode').on( 'change', function () {
    tablelead
        .columns( 1 )
        .search( this.value )
        .draw();
} );
var booktypes='<?php echo $booktype; ?>';
if(booktypes=='sale'){
$('#txtunittype').on( 'change', function () {
    tablelead
        .columns( 9 )
        .search( this.value )
        .draw();
} );

}else{
    $('#txtunittype').on( 'change', function () {
    tablelead
        .columns( 10 )
        .search( this.value )
        .draw();
} );
}

$( document ).ready(function() {
   $( "#generatepdfpop" ).click(function() {
        demoFromHTML();
    });

});
// We'll make our own renderer to skip this editor
function demoFromHTML() {




          
const doc = new jsPDF();
doc.addHTML( document.getElementById("downloaddivpdf"),function() {
    doc.save('employee.pdf');
});

            
                


}

// $('#txtunittype').change(function() {
//  // alert($(this).val());
//     var unittype = $(this).val();
//     var unitcode = "0";
//   var building = $('#tbuilding').val();
//   var floor = $('#tbuildingfloor').val();
//     $.ajax({
//         type:'POST',
//         url : '<?php echo WEB_URL."ajax_checknow.php"; ?>',
//         data: {unittype : unittype,unitcode:unitcode,build:building,floorid:floor},
//         success : function(response) {

//           $("#loadunitfilter").html(response);
//           // data = response;
//           // return response;
//         },
//         error: function() {
//             alert('Error occured');
//         }
//     });
    // $.ajax({
    //     type:'POST',
    //     url : '<?php echo WEB_URL."ajax_loadunitcode.php"; ?>',
    //     data: {unittype : unittype,build:building},
    //     success : function(response) {

    //       $("#txtunitcode").html(response);
    //       // data = response;
    //       // return response;
    //     },
    //     error: function() {
    //         alert('Error occured');
    //     }
    // });
    // });

// $('#txtunitcode').change(function() {
//  // alert($(this).val());
//     var unitcode = $(this).val();
//   var building = $('#tbuilding').val();
//     var floor = $('#tbuildingfloor').val();
//   var unittype = $('#tbuildingfloor').val();
//   // var tdate = $('#tdate').val();
//     $.ajax({
//         type:'POST',
//         url : '<?php echo WEB_URL."ajax_checknow.php"; ?>',
//         data: {unitcode : unitcode,unittype:unittype,build:building,floorid:floor},
//         success : function(response) {

//           $("#loadunitfilter").html(response);
//           // data = response;
//           // return response;
//         },
//         error: function() {
//             alert('Error occured');
//         }
//     });

//     });
// $('#txtsubdivision').change(function() {
//   //alert($(this).val());
//     var unitcode = "0";
//   var building = $('#tbuilding').val();
//     var floor = $(this).val();
//   var unittype = $('#txtunittype').val();
//   // var tdate = $('#tdate').val();
//     $.ajax({
//         type:'POST',
//         url : '<?php echo WEB_URL."ajax_checknow.php"; ?>',
//         data: {unitcode : unitcode,unittype:unittype,build:building,floorid:floor},
//         success : function(response) {

//           $("#loadunitfilter").html(response);
//           // data = response;
//           // return response;
//         },
//         error: function() {
//             alert('Error occured');
//         }
//     });
    //  $.ajax({
    //     type:'POST',
    //     url : '<?php echo WEB_URL."ajax_loadunitcode.php"; ?>',
    //     data: {unittype : unittype,build:building,subdivision:floor},
    //     success : function(response) {

    //       $("#txtunitcode").html(response);
    //       // data = response;
    //       // return response;
    //     },
    //     error: function() {
    //         alert('Error occured');
    //     }
    // });

    // });
$('input[type="radio"]').click(function(){
    if ($(this).is(':checked'))
    {
     // alert($(this).val());
    }
  });


        </script>

<script type="text/javascript">
  //apply active-classes to submenu-ebene1
$(".link").click(function() {
  $(".active").toggleClass("inactive active");
  $(this).addClass("active").removeClass("inactive");
});

//apply active-classes to submenu-ebene2
$(".submenu-ebene2 > li.inactive-ebene2").click(function (e) {
  $(".active-ebene2").toggleClass("inactive-ebene2 active-ebene2");
  $(this).addClass("active-ebene2").removeClass("inactive-ebene2");
});

// submenu-ebene1 toggle
$(".submenu li").click(function (e) {
  $(this).next("li").children(".submenu-ebene2").slideToggle();
});

// submenu-ebene2 toggle
$(".submenu-ebene2 li").click(function () {
  $(this).next("li").children(".submenu-ebene3").slideToggle();
});




//toggle submenu-ebene1
$("submenu-ebene1").on("click", function() {
    $(this).siblings(".active").slideToggle();
});

//toggle submenu-ebene2
$("submenu-ebene2 li").on("click", function() {
    $(this).siblings(".active-ebene2").slideToggle();
});



  $(".opendescription").on("click", function() {
      $( ".contentdescription" ).hide();
        $(this).find(".contentdescription").show();
    });
$('body').on('click','.closebuttondescription',function(e){
    
     // $(this).parent().hide();
    //   $(".contentdescription").hide();
    
    
        $( ".contentdescription" ).each(function( index ) {
  $( this ).hide();
});
    });

</script>

<style>
    .contentdescription {
        background-color: white;
        position: fixed;
        width: 39%;
        margin: 0 auto;
        min-height: 100px;
        border: 1px solid black;
        padding: 10px;
}
span.closebuttondescription.pull-right {
    font-size: 20px;
    font-weight: bold;
    cursor : pointer;
}
.opendescription{
    cursor:pointer;
}
</style>