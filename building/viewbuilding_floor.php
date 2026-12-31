<?php require_once __DIR__ . '/../php_compat.php'; 
/*session_start();
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}
else
{
  
}*/

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Sub Division'",$link);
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

?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">
<style>
.mySlides {display:none;}

</style>
<div style="padding-bottom:20px">
    <a class="btn btn-primary rightarrow" style="margin:10px 20px 10px auto" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i>
    </a> 
</div>
<div class="inner-content-cs">
    <div id="content">

   <div class="row">
   <div class="col-lg-12" style="padding:0;">
     <h4 style="font-weight:600; margin:0">Subdivision Details</h4>
  </div> 
    <div class="col-lg-2 col-xs-2 col-md-2">
      
  </div>
  
  </div>


<?php 

$ridd = $_GET['id'];

 

$result = mysql_query("SELECT a.*,b.name ,c.floor_no,b.* FROM tbl_building_floor AS a INNER JOIN tbl_add_building_info AS b ON a.building_id  = b.bldid INNER JOIN tbl_add_floor AS c ON a.floor_id  = c.fid where a.building_floor_id=$ridd");
//$result = mysql_query("SELECT a.* FROM tbl_add_building_info a where a.bldid=$ridd");
  //print_r($result);  
  
while($row = mysql_fetch_array($result)){
  
  $image_building = WEB_URL . 'img/no_image.jpg';  
    if($row['floor_image'] != ''){
      $image_floor = WEB_URL . 'img/upload/' . $row['floor_image'];
      //$img_track = $row['building_image'];
    }

 $related_id = $_GET['id'];
    

       $imgresult = mysql_query("SELECT * FROM tbl_image_uploads where img_type_id=$related_id AND type='floor' AND status = 1");
      // $num_rows = mysql_num_rows($imgresult);
     
?>

<div class="row">

 
 
 
 
 <div class="col-lg-12 ">
    <div class="col-xs-3">
      <img  class="form-control" src="<?php echo $image_building; ?>" style="height:auto;width:250px;margin-bottom: 16px;" id="output"/>
    </div>
    <div class="col-xs-9">
    <?php 
   

  

     
   echo  '<table width="593" class="table table-striped tablcss ">
    <thead>
      <tr>
        <td width="152"><b>Building Name : </b></td>
        <td width="141">'.$row['name'].'</td>
        <td width="54">&nbsp;</td>
        <td width="74"><b>Sub Division Name : </b></td>
        <td width="148">'.$row['floor_no'].'</td>
      </tr>
      <tr>
        <td><b>Rent Price : </b></td>
        <td>'.$row['price'].'</td>
        <td>&nbsp;</td>
        <td><b>Square Meter : </b></td>
        <td>'.$row['sqft'].'</td>
      </tr>
       <tr>
        <td><b>Sale Price : </b></td>
        <td>'.$row['floor_sale_price'].'</td>
        <td>&nbsp;</td>
        <td></td>
        <td></td>
      </tr>
      <tr>
        <td><b>Specification:</b></td>
        <td>'.$row['specification'].'</td>
        <td>&nbsp;</td>
        <td><b> </b></td>
        <td></td>
      </tr>
  
      
    </thead></table>';




    ?>
  </div>

</div>
</div>



<div class="row ">
  <h4>
    Units
  </h4>
  <div class="col-lg-12 col-xs-6 bottomset adjustanycustom">
      



 <?php

      $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.*, tbl_add_unit.price as rentprice, tbl_add_floor.floor_no as floornonew FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id WHERE tbl_add_unit.building_floor_id = '".$ridd."'");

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
      if($allUnit->unit_booking_type=='sale'){
        $propertype='<span class="submenusalerent pull-right">sale</span>';
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allUnit->unit_sale_price.'(S)</p>';
      }elseif($allUnit->unit_booking_type=='rent'){
        $pricedivs='<p><i class="fa fa-usd" aria-hidden="true"></i> 
'.$allUnit->rentprice.'(R)</p>';
      $propertype='<span class="submenusalerent pull-right">rent</span>';
      }elseif($allUnit->unit_booking_type=='both'){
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
      }  ?>

         <div class="col-lg-4 col-xs-6 bottomset">

              <div class="small-box bg-green removemargin">
                <?php echo $avail ?>
                <div class="col-lg-12 col-xs-12 bottomset newbakcolors">  
                    <h3><?php echo $allUnit->unit_no; ?> </h3>
                    <div class="buildingdownname"><?php echo $allUnit->floornonew ?></div>
                    <div class="buildingdownname"><?php echo $allUnit->name ?></div>
                  </div>
                <div class="col-lg-12 col-xs-12 imagecontainerblock">

                <img src="<?php echo WEB_URL.'img/upload/'.$imgbak ?>">
              </div>
                <div class="col-lg-12 col-xs-12 contentstyledash">
                  
                  
                  <div class="col-lg-12 col-xs-6 bottomset">

                    <p><span id="<?php echo $allUnit->address; ?>" data-toggle="modal" class="mapshow" data-target="#detform"><a href="#"><i class="fa fa-map-marker" aria-hidden="true" style="font-size: x-large;"></i></a></span> 
<?php echo $allUnit->city ?></p><p><?php echo $allUnit->country ?></p> <?php echo $pricedivs ?>              
                    
                 </div>
                  
                  
                </div>
                                
              </div>
              
              <div class="col-lg-12 col-xs-12 removepadding whitebg">
                <div class="col-lg-6 col-xs-6">
                  <?php echo $bookbtn; ?>                                   
                  
                                  </div>
                <div class="col-lg-6 col-xs-6">
                    <a class="detailbuttonin pull-right" href="<?php echo WEB_URL.'unit/viewunit.php?id='.$allUnit->uid ?>">Detail</a>
                </div>
              </div>
            </div>
<?php
      }
            
     ?>  
  </div>

    
      </div>
      <div class="row ">
       
<div class="col-xs-6">
 <div class="">
 <?php  while($row2 = mysql_fetch_array($imgresult)){?> 
  <img class="mySlides" src="../uploads/floor/<?= $row2['imgpath']?>" style="width:100%">
  <?php  }?>
  


  <button class="w3-button w3-black w3-display-left" onclick="plusDivs(-1)">&#10094;</button>
  <button class="w3-button w3-black w3-display-right" onclick="plusDivs(1)">&#10095;</button>
</div>
</div>
<div class="col-xs-6">
  <iframe width="350" height="315" src="https://www.youtube.com/embed/<?php echo $row['youtubelink'];?>" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
 <!--<img  class="form-control" src="<?php echo $image_building; ?>" style="height:auto;width:48%;margin-bottom: 16px;" id="output"/>-->
</div>
 <div class="col-xs-12">
          <div class="address" style="display:none">
      <?php echo $row['address']; ?>
      
    </div>
    <div class="addressmap">
    </div>
</div>
</div>
</div>
</div>

<div class="clearfix"></div>
 

  
  

 

<script>
        $(document).ready(function(){
        $(".address").each(function(){
        var embed ="<iframe width='100%' height='315' frameborder='0' scrolling='no'  marginheight='0' marginwidth='0'   src='//maps.google.com/maps?&amp;q="+ encodeURIComponent( $(this).text() ) +"&amp;output=embed'></iframe>";
        $('.addressmap').html(embed);
        }); });
</script>
 <?php

               $unitfields = mysql_query("SELECT
                 a.uid, a.unit_no, a.unit_availability, a.unit_owner_id,
                 c.contract_id, c.contreact_ref_no, c.contract_checkin, c.contract_check_out, c.c_status,
                 unit_owner.o_name AS unit_owner_profile,
                 contract_owner.o_name AS contract_owner_profile,
                 renter.r_full_name AS tenant_profile,
                 owner_biller.company_name AS owner_biller_profile,
                 tenant_biller.company_name AS tenant_biller_profile
                 FROM tbl_add_unit AS a
                 LEFT JOIN tbl_contract AS c ON c.contract_id = (
                   SELECT c2.contract_id FROM tbl_contract AS c2
                   WHERE c2.contract_entity_id = a.uid
                   ORDER BY c2.contract_checkin DESC, c2.contract_id DESC LIMIT 1
                 )
                 LEFT JOIN tbl_add_owner AS unit_owner ON unit_owner.ownid = a.unit_owner_id
                 LEFT JOIN tbl_add_owner AS contract_owner ON c.contract_current_o_or_r_type = '2' AND contract_owner.ownid = c.contract_current_renter_or_owner
                 LEFT JOIN tbl_add_rent AS renter ON c.contract_current_o_or_r_type = '4' AND renter.rid = c.contract_current_renter_or_owner
                 LEFT JOIN biller_profiles AS owner_biller ON owner_biller.biller_profile_id = a.owner_biller_profile_id
                 LEFT JOIN biller_profiles AS tenant_biller ON tenant_biller.biller_profile_id = a.tenant_biller_profile_id
                 WHERE a.building_floor_id='".(int)$row['building_floor_id']."'");


           ?>
           <div class="inner-content-cs dt-none" style="padding-top:0;">
               <div class="input-main">
          <table class="laedlisttable">
             <thead>
              
              <tr>
                <th>SL No</th>
                <th id="sort_unit">Unit No</th>
                <th>Owner Profile</th>
                <th>Tenant Profile</th>
                <th>Contract No</th>
                <th> Status</th>
                
              </tr>
            </thead>
            <tbody>
              <?php
                $i=1;
               while($rowsfds= mysql_fetch_array($unitfields)){ ?>
                  <tr>
                <td><?php echo $i; ?></td>
                <td><a target="_blank" href="<?php echo WEB_URL.'unit/viewunit.php?id='.(int)$rowsfds['uid']; ?>"><?php echo gw_htmlspecialchars($rowsfds['unit_no']); ?></a></td>
                <td><?php echo gw_htmlspecialchars($rowsfds['owner_biller_profile'] ? $rowsfds['owner_biller_profile'] : ($rowsfds['contract_owner_profile'] ? $rowsfds['contract_owner_profile'] : ($rowsfds['unit_owner_profile'] ? $rowsfds['unit_owner_profile'] : '-'))); ?></td>
                <td><?php echo gw_htmlspecialchars($rowsfds['tenant_biller_profile'] ? $rowsfds['tenant_biller_profile'] : ($rowsfds['tenant_profile'] ? $rowsfds['tenant_profile'] : '-')); ?></td>
                <td><?php if($rowsfds['contract_id']) { ?><a target="_blank" href="<?php echo WEB_URL.'contract/view_contract.php?eid='.(int)$rowsfds['contract_id']; ?>"><?php echo gw_htmlspecialchars($rowsfds['contreact_ref_no']); ?></a><?php } else { echo '-'; } ?></td>
                <td>
                  <?php 
                    $is_current_contract = $rowsfds['contract_id'] && $rowsfds['c_status'] != '3' && gw_rel($rowsfds['contract_checkin'] , '<=',  gw_date('Y-m-d')) && gw_rel($rowsfds['contract_check_out'] , '>=',  gw_date('Y-m-d'));
                    if($is_current_contract){
                      echo 'Tenanted';
                    } elseif($rowsfds['unit_availability']=='available_for_sale'){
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
                 
              </tr>
            <?php $i++; } ?>
            </tbody>
          </table>
        </div>
           </div>
           
  <!--<div class="col-xs-12 thew" style="background: white;">
 <h4 style="font-weight:600;">Download Documents:</h4></br>


  </div>  -->
       <?php } ?>   

         
  <div class="col-sm-12 " style="padding-bottom:5px; display:flex; justify-content:center; align-items:center;">
      <button onclick="myFunction()">Print this page</button>
      <div id="editor"></div>
        <button id="cmd">Generate PDF</button>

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
</script>


<?php include('../footer.php'); ?>
