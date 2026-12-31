<?php require_once __DIR__ . '/../../php_compat.php';
include('../header.php');
?>
    <link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">
    <style>
        .mySlides {display:none;}

    </style>
    <div id="content">
    <br>
<?php
$ridd = $_GET['id'];


// $result = mysql_query("SELECT a.*,b.xyear,c.name,d.branch_name,e.* FROM tbl_add_building_info AS a INNER JOIN tbl_add_year_setup AS b ON a.building_make_year  = b.y_id INNER JOIN tbl_add_admin AS c ON a.ownername  = c.aid LEFT JOIN tblbranch AS d ON a.branch_id  = d.branch_id LEFT JOIN tbl_complex_category AS e ON a.buildin_subcat_id  = e.complex_cat_id where a.bldid=$ridd");

$result = mysql_query("SELECT a.*,b.xyear,c.name,d.branch_name,e.* FROM tbl_add_building_info AS a LEFT JOIN tbl_add_year_setup AS b ON a.building_make_year  = b.y_id LEFT JOIN tbl_add_admin AS c ON a.ownername  = c.aid LEFT JOIN tblbranch AS d ON a.branch_id  = d.branch_id LEFT JOIN tbl_complex_category AS e ON a.buildin_subcat_id  = e.complex_cat_id where a.bldid=$ridd");

//$result = mysql_query("SELECT a.* FROM tbl_add_building_info a where a.bldid=$ridd");
//print_r($result);

while($row = mysql_fetch_array($result)){

    $image_building = WEB_URL . 'img/no_image.jpg';
    if($row['building_image'] != ''){
        $image_building = WEB_URL . 'img/upload/' . $row['building_image'];
        //$img_track = $row['building_image'];
    }

    $related_id = $_GET['id'];


    $imgresult = mysql_query("SELECT * FROM tbl_image_uploads where img_type_id=$related_id AND type='complex' AND status = 1");
    // $num_rows = mysql_num_rows($imgresult);

    ?>

    <div class="col-lg-12" style="background: white;">

        <h4 style="font-weight:600;">Complex Details:</h4>



        <div class="col-lg-12 ">
            <div class="col-xs-4">
                <img  class="form-control" src="<?php echo $image_building; ?>" style="height:auto;width:350;margin-bottom: 16px;" id="output"/>
            </div>
            <div class="col-xs-8">
                <?php
                if (isset($row['complex_main_cat']) && $row['complex_main_cat']) { } else {
                    $row['complex_main_cat'] = "-----";
                }

                if (isset($row['complex_cat_name']) && $row['complex_cat_name']) { } else {
                    $row['complex_cat_name'] = "-----";
                }

                if (isset($row['name']) && $row['name']) { } else {
                    $row['name'] = "-----";
                }

                if (isset($row['address']) && $row['address']) { } else {
                    $row['address'] = "-----";
                }

                if (isset($row['landmark']) && $row['landmark']) { } else {
                    $row['landmark'] = "-----";
                }

                if (isset($row['xyear']) && $row['xyear']) { } else {
                    $row['xyear'] = "-----";
                }

                if (isset($row['city']) && $row['city']) { } else {
                    $row['city'] = "-----";
                }

                if (isset($row['totalsqft']) && $row['totalsqft']) { } else {
                    $row['totalsqft'] = "-----";
                }

                if (isset($row['state']) && $row['state']) { } else {
                    $row['state'] = "-----";
                }

                if (isset($row['totalfloor']) && $row['totalfloor']) { } else {
                    $row['totalfloor'] = "-----";
                }

                if (isset($row['country']) && $row['country']) { } else {
                    $row['country'] = "-----";
                }

                if (isset($row['pincode']) && $row['pincode']) { } else {
                    $row['pincode'] = "-----";
                }

                if (isset($row['building_booking_type']) && $row['building_booking_type']) { } else {
                    $row['building_booking_type'] = "-----";
                }

                if (isset($row['unitsaleprice']) && $row['unitsaleprice']) { } else {
                    $row['unitsaleprice'] = "0";
                }

                if (isset($row['unitsale_max']) && $row['unitsale_max']) { } else {
                    $row['unitsale_max'] = "0";
                }

                if (isset($row['unitrentprice']) && $row['unitrentprice']) { } else {
                    $row['unitrentprice'] = "0";
                }

                if (isset($row['unitrent_max']) && $row['unitrent_max']) { } else {
                    $row['unitrent_max'] = "0";
                }

                if (isset($row['note']) && $row['note']) { } else {
                    $row['note'] = "-----";
                }


                echo  '<table width="593" class="table table-striped tablcss ">
    <thead>
      <tr>
        <td><b>Main category : </b></td>
        <td>'.$row['complex_main_cat'].'</td>
        <td>&nbsp;</td>
        <td><b>Sub Category : </b></td>
        <td>'.$row['complex_cat_name'].'</td>
      </tr>
      <tr>
        <td width="152"><b>Complex Name : </b></td>
        <td width="141">'.$row['name'].'</td>
        <td width="54">&nbsp;</td>
        <td width="74"><b>Address : </b></td>
        <td width="148">'.$row['address'].'</td>
      </tr>

      <tr>
        <td></td>
        <td></td>
        <td width="54">&nbsp;</td>
        <td width="74"><b>Landmark : </b></td>
        <td width="148">'.$row['landmark'].'</td>
      </tr>

      <tr>
        <td><b>Make Year : </b></td>
        <td>'.$row['xyear'].'</td>
        <td>&nbsp;</td>
        <td><b>City : </b></td>
        <td>'.$row['city'].'</td>
      </tr>
      <tr>
        <td><b>Total Square Meter:</b></td>
        <td>'.$row['totalsqft'].'</td>
        <td>&nbsp;</td>
        <td><b>State : </b></td>
        <td>'.$row['state'].'</td>
      </tr>
       <tr>
        <td><b> Total Subdivision:</b></td>
        <td>'.$row['totalfloor'].'</td>
        <td>&nbsp;</td>
        <td><b>Country : </b></td>
        <td>'.$row['country'].'</td>
      </tr>
        <tr>
        <td><b>Specification</b></td>
        <td>'.$row['specification'].'</td>
        <td>&nbsp;</td>
        <td><b>Pincode : </b></td>
        <td>'.$row['pincode'].'</td>
      </tr>
      <tr>
        <td><b>Booking Type :</b></td>
        <td>'.$row['building_booking_type'].'</td>
        <td>&nbsp;</td>
        <td><b>Price Range for Sale :</b></td>
        <td>$'.$row['unitsaleprice'].'-$'.$row['unitsale_max'].'</td>
      </tr>
      <tr>
      <td><b>Price Range for Rent :</b></td>
        <td>$'.$row['unitrentprice'].'-$'.$row['unitrent_max'].'</td>
        <td>&nbsp;</td>
        <td><b>Note :</b></td>
        <td>'.$row['note'].'</td>
        
        
      </tr>
       
    </thead></table>';




                ?>
            </div>

        </div>
    </div>

    <div class="col-md-12" style="background: white;">
        <h4 style="font-weight:600;">Owner/developer Details:</h4>

        <?php
        if (isset($row['name']) && $row['name']) { } else {
            $row['name'] = "-----";
        }

        if (isset($row['security_guard_mobile']) && $row['security_guard_mobile']) { } else {
            $row['security_guard_mobile'] = "-----";
        }

        if (isset($row['secretaryname']) && $row['secretaryname']) { } else {
            $row['secretaryname'] = "-----";
        }

        if (isset($row['secrataty_mobile']) && $row['secrataty_mobile']) { } else {
            $row['secrataty_mobile'] = "-----";
        }

        if (isset($row['moderatorname']) && $row['moderatorname']) { } else {
            $row['moderatorname'] = "-----";
        }

        if (isset($row['moderator_mobile']) && $row['moderator_mobile']) { } else {
            $row['moderator_mobile'] = "-----";
        }

        echo  '<table width="791" class="table table-striped tablcss ">
          <thead>
            <tr>
              <td width="171"><b>Developer Name : </b></td>
              <td width="162">'.$row['name'].'</td>
              <td width="34">&nbsp;</td>
              <td width="202"><b>Security Guard : </b></td>
              <td width="198">'.$row['security_guard_mobile'].'</td>
            </tr>
            <tr>
              <td><b>Secretary Name : </b></td>
              <td>'.$row['secretaryname'].'</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
            <tr>
              <td><b>Secretary Contact No :</b></td>
              <td>'.$row['secrataty_mobile'].'</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
            <tr>
              <td><b> Moderator Name :</b></td>
              <td>'.$row['moderatorname'].'</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
            <tr>
              <td><b>Moderator Contact : </b></td>
              <td>'.$row['moderator_mobile'].'</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
              <td>&nbsp;</td>
            </tr>
          </thead>
        </table>';




        ?>
    </div>
    <?php

    $floorarraycnsql = mysql_query("SELECT COUNT(tbl_building_floor.building_floor_id) AS subcnt FROM tbl_building_floor LEFT JOIN tbl_add_building_info ON tbl_building_floor.building_id = tbl_add_building_info.bldid LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$ridd."'",$link);
    $allfloorcnt=mysql_fetch_object($floorarraycnsql);


    ?>
    <div class="col-lg-12 col-xs-6 bottomset adjustanycustom">
        <h4>
            Subdivision (<?php echo $allfloorcnt->subcnt; ?>)
        </h4>





        <?php
        $floorarray = mysql_query("SELECT tbl_add_building_info.*,tbl_add_floor.*,tbl_building_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_building_info ON tbl_building_floor.building_id = tbl_add_building_info.bldid LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$ridd."'",$link);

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




            ?>



            <div class="col-lg-4 col-xs-6 bottomset">

                <div class="small-box bg-green removemargin">
                    <?php //echo $avail; ?>
                    <div class="col-lg-12 col-xs-12 bottomset newbakcolors">
                        <h3><?php echo $allfloor->floor_no; ?> </h3>
                    </div>
                    <div class="col-lg-12 col-xs-12 imagecontainerblock">

                        <img src="<?php echo WEB_URL."img/upload/".$imgbak; ?>">
                    </div>
                    <div class="col-lg-12 col-xs-12 contentstyledash">


                        <div class="col-lg-6 col-xs-6 bottomset">

                            <p><span id="<?php echo $allfloor->address; ?>" data-toggle="modal" class="mapshow" data-target="#detform" "><a href="#"><i class="fa fa-map-marker" aria-hidden="true" style="font-size: x-large;"></i></a></i></span>
                                <?php echo $allfloor->city; ?></p><p><?php echo $allfloor->country; ?></p>



                        </div>
                        <div class="col-lg-6 col-xs-5 bottomset" style="padding-right: 0px;">


                            <p> <?php echo $pricedivs; ?> </p>


                        </div>

                    </div>

                    <div class="col-lg-12 col-xs-12 contentstyledash">


                        <div class="col-lg-12 col-xs-12 bottomset">


                            <p class="colorgreenclass"><i class="fa fa-home" aria-hidden="true"></i>
                                Total Units : <?php echo $unitdivcount->countunit ?>

                            </p>
                            <p ><i class="fa fa-home" aria-hidden="true"></i>
                                Unit available for Sale : <?php echo $unitdivcount->availsaleunitcount ?>

                            </p>
                            <p class="colorredclass"><i class="fa fa-home" aria-hidden="true"></i>
                                Unit available for Rent : <?php echo $unitdivcount->availunitrentcount ?>

                            </p>


                        </div>


                    </div>
                    <div class="col-lg-12 col-xs-12 bakwhitewithsalerent"></div>

                </div>

                <div class="col-lg-12 col-xs-12 removepadding whitebg">
                    <div class="col-lg-6 col-xs-6"> <?php echo $bookbtn ?>

                    </div>
                    <div class="col-lg-6 col-xs-6">
                        <a class="detailbuttonin pull-right" href="<?php echo 'viewbuilding_floor.php?id='.$allfloor->building_floor_id ?>" >Detail</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>



    <div class="col-md-12 adjustancustomnew" style="background: white;">
    <div class="">
    <div class="col-xs-6">
        <div class="">
            <?php  while($row2 = mysql_fetch_array($imgresult)){?>
                <img class="mySlides" src="../uploads/complex/<?= $row2['imgpath']?>" style="width:100%">
            <?php  }?>
            <button class="w3-button w3-black w3-display-left" onclick="plusDivs(-1)">&#10094;</button>
            <button class="w3-button w3-black w3-display-right" onclick="plusDivs(1)">&#10095;</button>
        </div>
    </div>
    <div class="col-xs-6">
        <!--<img  class="form-control" src="<?php echo $image_building; ?>" style="height:auto;width:48%;margin-bottom: 16px;" id="output"/>-->
        <iframe width="350" height="315" src="https://www.youtube.com/embed/<?php echo $row['youtubelink'];?>" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>

    </div>
    <div class="col-xs-12">
        <div class="address" style="display:none">
            <?php echo $row['address']; ?>

        </div>
        <div class="addressmap">
        </div>
    </div>

    <script>
        $(document).ready(function(){
            $(".address").each(function(){
                var embed ="<iframe width='100%' height='315' frameborder='0' scrolling='no'  marginheight='0' marginwidth='0'   src='//maps.google.com/maps?&amp;q="+ encodeURIComponent( $(this).text() ) +"&amp;output=embed'></iframe>";
                $('.addressmap').html(embed);
            }); });
    </script>
    <?php



    $unitfields = mysql_query("SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_building_info AS c ON b.building_id  = c.bldid INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id LEFT JOIN tbl_add_contract AS e ON e.unit_id = a.uid where c.bldid='".$row['bldid']."'");
    $newunitfields = mysql_query("SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_add_unit AS a INNER JOIN tbl_building_floor AS b ON a.building_floor_id = b.building_floor_id INNER JOIN tbl_add_building_info AS c ON b.building_id  = c.bldid INNER JOIN tbl_add_floor AS d ON d.fid = b.floor_id LEFT JOIN tbl_add_contract AS e ON e.unit_id = a.uid where c.bldid='".$row['bldid']."'");


    ?>
    <div >
    <div class="clearfix"></div>

    <h4>Search Filter</h4>
    <div class="box box-info" style="background: white;">

    <!-- /.box-header -->
    <div class="box-body">

        <div class="row">

            <div class="col-lg-2 col-xs-7">
                <input type="hidden" name="tbuilding1" id="tbuilding1" value=<?php echo $row['bldid']; ?>>
                <select id="txtunittype1" name="txtunittype1">
                    <option value="0">--Select Unit Type--</option>
                    <option value="rent">Rent</option>
                    <option value="sale">Sale</option>
                    <option value="both">Both sale or rent</option>
                </select>
            </div>
            <div class="col-lg-2 col-xs-7">
                <select id="txtunitcode1" name="txtunitcode1">
                    <option value="0">--Select Unit Code--</option>
                    <?php while($rowunitcode= mysql_fetch_array($newunitfields)){  ?>
                        <option value="<?php echo $rowunitcode['unitcode']; ?>">
                            <?php echo $rowunitcode['unitcode']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-lg-2 col-xs-7">
                <div class="botradio">
                    <input type="radio" name="rdtype" value="owner"> <span> Owner </span>
                </div>
            </div>
            <div class="col-lg-2 col-xs-7">
                <div class="botradio">
                    <input type="radio" name="rdtype" value="renter">  <span> Renter </span>
                </div>
            </div>


        </div>
    </div>
    <div id="loadunitfilter1">
        <table class="checknowunitpop">
            <thead>

            <tr>
                <th>Sub Division</th>
                <th id="sort_unit">Units</th>

                <th>Unit Type</th>
                <th>Unit Code</th>
                <th> Actual Price of Unit(Sale)</th>
                <th> Actual price of Unit(Rent)</th>
                <th> Sold Price</th>
                <th> Rented Price</th>
                <th> Checkout</th>

                <th> Description</th>
                <th> Owner</th>
                <th> Renter</th>
                <th> Status</th>
                <th>Check CRM</th>
                <th>Unit History</th>
                <!-- <th>Sale Status</th>
                 <th>Rent Status</th>
                 <th>Owner</th>-->

            </tr>
            </thead>
            <tbody>
            <?php
            $i=1;
            while($rowsfds= mysql_fetch_array($unitfields)){  ?>

                <tr>
                    <td><a target="_blank" href="<?php echo WEB_URL.'building/viewbuilding_floor.php?id='.$rowsfds['building_floor_id']; ?>"><?php echo $rowsfds['floor_no']; ?></a></td>
                    <td><a target="_blank" href="<?php echo WEB_URL.'unit/viewunit.php?id='.$rowsfds['uid']; ?>"><?php echo $rowsfds['unit_no']; ?></a></td>
                    <td><?php echo $rowsfds['unit_booking_type']; ?></td>
                    <td><?php echo $rowsfds['unitcode']; ?></td>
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
                    <td class="<?php echo $salecolor; ?>"><?php echo $rowsfds['net_amount_for_sale']; ?></td>
                    <td class="<?php echo $rencolor; ?>"><?php echo $rowsfds['net_amount_for_rent']; ?></td>
                    <td><?php //echo $rowsfds['unit_availability']; ?></td>
                    <td><?php  ?></td>

                    <td><?php //echo $rowsfds['price']; ?></td>
                    <td><?php //echo $rowsfds['unit_sale_price']; ?></td>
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
                    <td><a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'booking/unit_crm_details.php?id='.$rowsfds['uid']; ?>" data-original-title="Check CRM" target="_blank">Check CRM</a></td>
                    <td><a class="btn btn-primary" data-toggle="tooltip" href="#" data-original-title="History">History</a></td>

                </tr>
                <?php $i++; } ?>
            </tbody>
        </table>
    </div>

    <!--<div class="col-xs-12 thew" style="background: white;">
   <h4 style="font-weight:600;">Download Documents:</h4></br>


    </div>  -->
<?php } ?>


    <div class="col-sm-12 " style="background: white;">
        <div class="col-sm-6" style="background: white;margin-bottom:15px;margin-top:10px"> <button onclick="myFunction()">Print this page</button></div>
        <div class="col-sm-6" style="background: white;margin-bottom:15px;margin-top:10px">
            <div id="editor"></div>
            <button id="cmd">Generate PDF</button>
        </div>
    </div>

    </div>
    </div></div>
    <div class="clearfix"></div>
    <script>
        function myFunction() {
            window.print();
        }
    </script>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/0.9.0rc1/jspdf.min.js"></script>
    <script type="text/javascript">
        var doc = new jsPDF();
        var specialElementHandlers = {
            '#editor': function (element, renderer) {
                return true;
            }
        };

        $('#cmd').click(function () {
            doc.fromHTML($('#content').html(), 15, 15, {
                'width': 170,
                'elementHandlers': specialElementHandlers
            });
            doc.save('sample-file.pdf');
        });


        $(function(){
            var x = document.getElementById("imgdiv");
            x.style.display = "none";
        })
        function showimages() {
            var x = document.getElementById("imgdiv");
            if (x.style.display === "none") {
                x.style.display = "block";
            } else {
                x.style.display = "none";
            }
        }
        // This code is collected but useful, click below to jsfiddle link.

    </script>
    <script>
        var slideIndex = 1;
        showDivs(slideIndex);

        function plusDivs(n) {
            showDivs(slideIndex += n);
        }

        function showDivs(n) {
            var i;
            var x = document.getElementsByClassName("mySlides");
            if (n > x.length) {slideIndex = 1}
            if (n < 1) {slideIndex = x.length}
            for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";
            }
            x[slideIndex-1].style.display = "block";
        }


        $('#txtunittype1').change(function() {
            // alert($(this).val());
            var unittype = $(this).val();
            var unitcode = "0";
            var building = $('#tbuilding1').val();
            var floor = "0";
            // var tdate = $('#tdate').val();
            $.ajax({
                type:'POST',
                url : '<?php echo WEB_URL."ajax_checknow.php"; ?>',
                data: {unittype : unittype,unitcode:unitcode,build:building,floorid:floor},
                success : function(response) {

                    $("#loadunitfilter1").html(response);
                    // data = response;
                    // return response;
                },
                error: function() {
                    alert('Error occured');
                }
            });
            $.ajax({
                type:'POST',
                url : '<?php echo WEB_URL."ajax_loadunitcode.php"; ?>',
                data: {unittype : unittype,build:building},
                success : function(response) {

                    $("#txtunitcode1").html(response);
                    // data = response;
                    // return response;
                },
                error: function() {
                    alert('Error occured');
                }
            });
        });

        $('#txtunitcode1').change(function() {
            // alert($(this).val());
            var unitcode = $(this).val();
            var building = $('#tbuilding1').val();
            var unittype = "0";
            var floor = "0";
            // var tdate = $('#tdate').val();
            $.ajax({
                type:'POST',
                url : '<?php echo WEB_URL."ajax_checknow.php"; ?>',
                data: {unitcode : unitcode,unittype:unittype,build:building,floorid:floor},
                success : function(response) {

                    $("#loadunitfilter1").html(response);
                    // data = response;
                    // return response;
                },
                error: function() {
                    alert('Error occured');
                }
            });

        });
        $('input[type="radio"]').click(function(){
            if ($(this).is(':checked'))
            {
                // alert($(this).val());
            }
        });

    </script>
    <script type="text/javascript">
        var tablelead=$('.checknowunitpop').DataTable( {
            dom: 'Bfrtip',
            buttons: [
                'csv', 'excel', 'pdf', 'print'
            ],
            aaSorting: [[0, 'desc']],
            select: true,

        } );
    </script>

<?php include('../footer.php'); ?>