<?php require_once __DIR__ . '/php_compat.php'; 
include('config.php');
session_start();

$building_id = isset($_POST['build']) ? (int)$_POST['build'] : 0;
$floor_id = isset($_POST['floorid']) ? (int)$_POST['floorid'] : 0;
$unit_type = isset($_POST['unittype']) ? strtolower(gw_trim($_POST['unittype'])) : '0';
$unit_code = isset($_POST['unitcode']) ? gw_trim($_POST['unitcode']) : '0';
$profile_type = isset($_POST['rdtype']) ? $_POST['rdtype'] : '';

$where = array('c.bldid=' . $building_id);
if (gw_num($floor_id) > 0) {
    $where[] = 'a.building_floor_id=' . $floor_id;
}
if (gw_in_array($unit_type, array('rent', 'sale', 'both'), true)) {
    if ($unit_type === 'rent') {
        $where[] = "a.unit_availability IN ('available_for_rent','available_for_both')";
    } elseif ($unit_type === 'sale') {
        $where[] = "a.unit_availability IN ('available_for_sale','available_for_both')";
    }
    // "Both sale or rent" is the unfiltered option: legacy records may have
    // no booking type, while still being valid sale or rent units.
}
if ($unit_code !== '' && $unit_code !== '0') {
    $where[] = "a.unitcode='" . mysql_real_escape_string($unit_code) . "'";
}
if ($profile_type === 'owner') {
    $where[] = "(a.unit_owner_id > 0 OR EXISTS (SELECT 1 FROM tbl_contract owner_contract WHERE owner_contract.contract_entity_id=a.uid AND owner_contract.contract_current_o_or_r_type='2'))";
} elseif ($profile_type === 'renter') {
    $where[] = "EXISTS (SELECT 1 FROM tbl_contract renter_contract WHERE renter_contract.contract_entity_id=a.uid AND renter_contract.contract_current_o_or_r_type='4')";
}

$unitfields = mysql_query("SELECT a.*, b.*, c.*, d.*, e.*
    FROM tbl_add_unit AS a
    INNER JOIN tbl_building_floor AS b ON a.building_floor_id=b.building_floor_id
    INNER JOIN tbl_add_building_info AS c ON b.building_id=c.bldid
    INNER JOIN tbl_add_floor AS d ON d.fid=b.floor_id
    LEFT JOIN tbl_contract AS e ON e.contract_id=(
        SELECT latest_contract.contract_id FROM tbl_contract AS latest_contract
        WHERE latest_contract.contract_entity_id=a.uid
        ORDER BY latest_contract.contract_id DESC LIMIT 1
    )
    WHERE " . gw_implode(' AND ', $where) . " ORDER BY a.uid DESC");

//$empresult = mysql_query("SELECT *,mt.member_type FROM tbl_add_employee e inner join tbl_add_member_type mt on mt.member_id = e.e_designation where e.eid= '" . $_POST['build'] . "'",$link);
  //$emprow = mysql_fetch_array($empresult);
?>

 <table class="checknowunitpopup">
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
               while($rowsfds= mysql_fetch_array($unitfields)){  ?>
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
             <!--  <tr>
           <td><a target="_blank" href="<?php //echo WEB_URL.'building/viewbuilding_floor.php?id='.$rowsfds['building_floor_id']; ?>"><?php //echo $rowsfds['floor_no']; ?></a></td>
                <td><a target="_blank" href="<?php //echo WEB_URL.'unit/viewunit.php?id='.$rowsfds['uid']; ?>"><?php // echo $rowsfds['unit_no']; ?></a></td>
                <td><?php //echo $rowsfds['unit_booking_type']; ?></td>
                <td><?php //echo $rowsfds['unitcode']; ?></td>
                
                <td><?php //echo $rowsfds['price']; ?></td>
                <td><?php // echo $rowsfds['unit_sale_price']; ?></td>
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
                  /*  if($rowsfds['unit_availability']=='available_for_sale'){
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
                  } */ ?>
                
              </td>
                 <td><a class="btn btn-primary" data-toggle="tooltip" href="<?php //echo WEB_URL.'booking/unit_crm_details.php?id='.$rowsfds['uid']; ?>" data-original-title="Check CRM" target="_blank">Check CRM</a>
                  </td>
                   <td><a class="btn btn-primary" data-toggle="tooltip" href="#" data-original-title="History">History</a></td>
              </tr> -->

            <?php $i++; } ?>
            </tbody>
          </table>
        <script type="text/javascript">
              var tablelead=$('.checknowunitpopup').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );
        </script>
        
