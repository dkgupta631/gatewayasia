<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['view']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}

if($_GET['id']==null){
  header("Location: " . WEB_URL . "dashboard");
}else{
      $unitid = $_GET['id'];
    //   $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.uid='".$unitid."' AND tbl_add_unit.branch_id = '".(int)$_SESSION['objLogin']['branch_id']."'",$link);
      $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*,tbl_add_unit.status as unitstatus, tbl_add_building_info.*,tbl_add_floor.*,unit_directions.direction,unit_types.unit_type FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN unit_types ON unit_types.unit_type_id = tbl_add_unit.unit_type_id LEFT JOIN unit_directions ON unit_directions.direction_id = tbl_add_unit.direction_id WHERE tbl_add_unit.uid='".$unitid."'",$link);
      $unitsingle=mysql_fetch_object($result_all_unit_array);
    //   print_r($unitsingle);die();
$pslotno=gw_explode(',',$unitsingle->parking_slotno);
  $pslottype=gw_explode(',',$unitsingle->parking_type);

      if($unitsingle->unit_image != ''){
      $image_building = WEB_URL . 'img/upload/' . $unitsingle->unit_image;
     // $img_track = $row['unit_image'];
    }
    else
    {
       $image_building = WEB_URL . 'img/no_image.jpg';  
      // $image_building = WEB_URL . 'img/upload/' . $unitsingle->unit_image;
    }

 $related_id = $_GET['id'];
    

       $imgresult = mysql_query("SELECT * FROM tbl_image_uploads where img_type_id=$related_id AND type='unit' AND status = 1");
?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">
<style>
.mySlides {display:none;}

</style>
<div id="content">
<section class="content bakwite">
 <h4 style="font-weight:600;">Unit Details:</h4></br>
 
     <div class="row">
 
 <div class="col-xs-4">
    
</div>


 <div class="col-xs-4">
 <img  class="form-control" src="<?php echo $image_building; ?>" style="    height: 220px;
    width: 250px;
    margin: 0 auto;
    padding: 10px;
    background: white;
" id="output"/>
  
        
</div>

 <div class="col-xs-4">
 
        
</div>

</div>

<hr> 
    <!-- /.row start -->
    <div class="row">
 
       <div class="col-md-6 col-lg-6 col-xs-12">
        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Unit No 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->unit_no ?>
          </div>
        </div>
        
        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Sub Division  
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->floor_no ?>
          </div>
        </div>
        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Building 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->name ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Room Code 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->room_code ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Unit Direction
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->direction ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Unit Type
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->unit_type ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Apartment Type  
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->at ?>
          </div>
        </div>
        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Area (Square Meter) 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->ssq ?>
          </div>
        </div>
        
          <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Bedrooms No 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->bedn ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Bathrooms No 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->batn ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Balcony No 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->baln ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Store No 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->stn ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Garden 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->gyn ?>
          </div>
        </div>
        
        
            <div class="newlex">
            
           <div class="col-lg-6 col-xs-12">
            Terrace 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->tyn ?>
          </div>
        </div>
        
        
               <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Car Park  
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->cpn ?>
          </div>
        </div>
        
        
        
        
           <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Car Parking Description 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->car_parking_desc ?>
          </div>
        </div>


  
              <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Listing Type
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->lt ?>
          </div>
        </div>
        
                  
   
       
       
        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            General Description 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->gd ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Description 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->description ?>
          </div>
        </div>
        
         </div>
       
       
       
       
             <div class="col-md-6 col-lg-6 col-xs-12">
            
           
   <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Washing Machine 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->wmc ?>
          </div>
        </div>
         

       <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Furnished status 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->frn ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Oven 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->ovn ?>
          </div>
        </div>

       <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Air Conditioning 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->ac ?>
          </div>
        </div>

       <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Have Pets 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->hp ?>
          </div>
        </div>

     <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Cleaning Provided 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->cp ?>
          </div>
        </div>

          <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Wifi/Intenet
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->wyn ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Security 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->sec ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Cable
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->ct ?>
          </div>
        </div>

       <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Washing Service 
          </div>
          <div class="col-lg-6 col-xs-12">
            : 
          </div>
        </div>

         <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Maintenance
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->myn ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Rental Assets
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->ras ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Price
          </div>
          <div class="col-lg-6 col-xs-12">
            : $<?php echo $unitsingle->rra ?>
          </div>
        </div>

       <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Status 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->sta ?>
          </div>
        </div>

       <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Rented Till
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->rti ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Car Parking No
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->car_parking_no ?>
          </div>
        </div>         

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Specific Details 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->sd ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Unit Status 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php if($unitsingle->unitstatus=="1"){echo "Active";} else if($unitsingle->unitstatus=="2"){echo "OOO";}else{echo "Inactive";} ?>
          </div>
        </div>
           
     
       
       
       
       
       </div>
      </section>
      
      
         <section>
             <div class="col-md-12"> 
 
<table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <h4 class="lesthedad"> Parking Slot </h4>
                        
                    </tr>         
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <table class="table table-bordered table-striped">
                                <tbody id="slot_details">
                                    <tr>
                                        <th>Slot No</th>
                                        <th>Slot type</th> 

                                    </tr> 
                                      
  <?php
//$pslotno=explode(',',$row['parking_slotno']);
 // $pslottype=explode(',',$row['parking_type']); 

    $count=gw_count($pslotno); 

   if(gw_num($count)>=1)
   {
    for($i=0;gw_rel($i, '<', $count);$i++)
    {



   ?>
     <tr>                          
                                       
                      <td><?php echo $pslotno[$i]; ?></td>    
                                        <td>
<?php    $slot = mysql_query("SELECT tbl_parking_slot_type.* FROM tbl_parking_slot_type ORDER BY tbl_parking_slot_type.parking_slot_type_id ASC"); 

      while($slottype = mysql_fetch_array($slot))
      { 
       if(gw_eq($pslottype[$i],$slottype['parking_slot_type_id']))
            {
              echo $slottype["parking_slot_type"];
            } 
      }
?></td>
                                     
                     
                     
                                    </tr>
<?php } }?>
                                         
                             
                                </tbody>
                            </table>
                        </td>
                    </tr>         
                </tbody>
            </table>
            
            </div>
        </section>
                  
         <section>
             <div class="col-md-12"> 
             
             

 <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                       <h4 class="lesthedad">  Assets </h4>
                       
                    </tr>         
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <table class="table table-bordered table-striped">
                                <tbody id="asset_details">
                                    <tr>
                                 
                                        <th>Asset Type</th>
                                        <th>Asset Name</th>
                                        <th>Pur.Date</th>
                                        <th>Pur.Place</th>
                                        <th>Contact No</th>
                                        <th>Bill No</th>
                                        <th>Amount</th>
                                        <th>Remarks</th>

                                    </tr> 
                                      
  <?php

  $unitasset = mysql_query("SELECT a.*, b.*,a.asset_type as unitassettype FROM tbl_unit_asset a INNER JOIN tbl_asset_type b ON b.asset_type_id = a.asset_type WHERE a.unit_id ='".$_GET['id']."' ORDER BY a.unit_asset_id DESC");


      while($row = mysql_fetch_array($unitasset)){ 


   ?>
     <tr>                          
      
       <td>
<?php    $asset = mysql_query("SELECT tbl_asset_type.* FROM tbl_asset_type ORDER BY tbl_asset_type.asset_type_id ASC"); 

      while($assettype = mysql_fetch_array($asset)){ 
        if(gw_eq($row["unitassettype"],$assettype['asset_type_id']))
          {echo $assettype["asset_type"];} }
                        ?>
                                           </td> 
    
                      <td><?php echo $row["asset_name"]; ?></td> 
                      <td><?php echo $row["pur_date"]; ?></td> 
                      <td><?php echo $row["pur_place"]; ?></td>    
                      <td><?php echo $row["contact_no"]; ?></td> 
                      <td><?php echo $row["bill_no"]; ?></td> 
                      <td><?php echo $row["amount"]; ?></td> 

                <td><?php echo $row["remarks"]; ?></td>
                                     
                     
                     
                                    </tr>
<?php } //}?>
                                     
                             
                                </tbody>
                            </table>
                        </td>
                    </tr>         
                </tbody>
            </table>
            
                </div>
        </section>
                  
         <section>
             <div class="col-md-12"> 
             
             
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                       <h4 class="lesthedad">  Complaints </h4>
                       
                    </tr>         
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <table class="table table-bordered table-striped">
                                <tbody id="asset_details">
                                    <tr>
                                 
                                        <th>Date</th>
                                        <th>Title</th>
                                        <th>Status</th>
                                        <th>Description</th>
                                      
                                    </tr> 
           <?php
        $result = mysql_query("SELECT * FROM tbl_add_complain WHERE c_un ='".$_GET['id']."'");
        while($row = mysql_fetch_array($result)){?>


     <tr>                          
 
    
                       <td><?php echo $row['c_date']; ?></td>
              <td><?php echo $row['c_title']; ?></td>
              <td><?php echo $row['status']; ?></td>
              <td><?php echo $row['c_description']; ?></td>
                     
                     
                                    </tr>
<?php } ?>
                                     
                             
                                </tbody>
                            </table>
                        </td>
                    </tr>         
                </tbody>
            </table>
            
                </div>
        </section>
        
        
         <section>
             <div class="col-md-12"> 
             
             
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                       <h4 class="lesthedad"> Rental Contracts </h4>
                       
                    </tr>         
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2">
                            <table class="table table-bordered table-striped">
                                <tbody id="asset_details">
                                    <tr>
                                 
                                        <th>Contract No </th>
                                        <th>Renter</th>
                                        <th>Owner</th>
                                        <th>Check in Date</th>
                                        <th>Check Out Date</th>
                                      
                                    </tr> 
           <?php
        $result = mysql_query("SELECT * FROM tbl_contract WHERE contract_entity_id ='".$_GET['id']."' AND contract_type='rent'");
        while($row = mysql_fetch_array($result)){?>


     <tr>                          
 
    
                       <td><?php echo $row['contreact_ref_no']; ?></td>
              <td>
                  
                  <?php
                  
                    if($row['contract_current_o_or_r_type']=='4'){
                        $resultrow = mysql_query("SELECT * FROM tbl_add_rent WHERE rid ='".$row['contract_current_renter_or_owner']."'");
                        $rowowner = mysql_fetch_array($resultrow);
                        echo $rowowner['r_full_name'];
                    }
                  
                  ?>
                  
              
              
              
              </td>
              <td>
                  
                  <?php 
                  
                  if($unitsingle->unit_owner_type=='0'){
                      echo $unitsingle->name.' (Developer)';
                  }elseif($unitsingle->unit_owner_type=='2'){
                      $resultrow1 = mysql_query("SELECT * FROM tbl_add_owner WHERE ownid ='".$unitsingle->name."'");
                        $rowowners = mysql_fetch_array($resultrow1);
                        echo $rowowners['o_name'];
                  }
                  
                  ?>
                  
              </td>
              <td><?php echo $row['contract_checkin']; ?></td>
              <td><?php echo $row['contract_check_out']; ?></td>
                     
                     
                                    </tr>
<?php } ?>
                                     
                             
                                </tbody>
                            </table>
                        </td>
                    </tr>         
                </tbody>
            </table>
            
                </div>
        </section>
                  
     
             
<section class="content bakwite">
       <div class="row detailedunit">
         <div class="col-lg-12 ">

<div class="col-xs-6">
 <div class="">
 <?php  while($row2 = mysql_fetch_array($imgresult)){?> 
  <img class="mySlides" src="../uploads/unit/<?= $row2['imgpath']?>" style="width:100%">
  <?php  }?>
  <button class="w3-button w3-black w3-display-left" onclick="plusDivs(-1)">&#10094;</button>
  <button class="w3-button w3-black w3-display-right" onclick="plusDivs(1)">&#10095;</button>
</div>

</div>
<div class="col-xs-6">
 <!--<img  class="form-control" src="<?php echo $image_building; ?>" style="height:auto;width:48%;margin-bottom: 16px;" id="output"/>-->
   <iframe width="100%" height="315" src="https://www.youtube.com/embed/<?= $unitsingle->youtubelink?>" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>

</div>
 <div class="col-xs-12">
          <div class="address" style="display:none">
      <?php echo $unitsingle->address; ?>
      
    </div>
    <div class="addressmap">
    </div>
</div>
</div>
</div>

</section>



<section>




<div class="col-lg-12 col-xs-6" style="background: white;">
    <div class="col-lg-4 col-xs-4" >
    </div>
     <div class="col-lg-4 col-xs-6"> 
      <button style="float:left" onclick="myFunction()">Print this page</button></div>
      <div class="col-lg-4 col-xs-6" >
        <div id="editor"></div>
        <button id="cmd">Generate PDF</button>
      </div>
    </div>
    <div class="clearfix"></div>
</section>

</div>









<?php } ?>
<script>
function myFunction() {
    window.print();
}
</script>
   
<script>
        $(document).ready(function(){
        $(".address").each(function(){
        var embed ="<iframe width='100%' height='315' frameborder='0' scrolling='no'  marginheight='0' marginwidth='0'   src='//maps.google.com/maps?&amp;q="+ encodeURIComponent( $(this).text() ) +"&amp;output=embed'></iframe>";
        $('.addressmap').html(embed);
        }); });
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/0.9.0rc1/jspdf.min.js"></script>
    <script type="text/javascript">
     var doc = new jsPDF();
var specialElementHandlers = {
    '#pdfgen': function (element, renderer) {
        return true;
    }
};

$('#cmd').click(function () {   
    doc.fromHTML($('#pdfgen').html(), 15, 15, {
        'width': 170,
            'elementHandlers': specialElementHandlers
    });
    doc.save('unitview.pdf');
});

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
</script>



<?php include('../footer.php'); ?>
