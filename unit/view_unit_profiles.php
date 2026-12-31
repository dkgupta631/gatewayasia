<?php require_once __DIR__ . '/../php_compat.php'; include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Unit Profiles'",$link);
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
      $unit_pro_id = $_GET['id'];
      $result_all_unit_array = mysql_query("SELECT * FROM unit_profiles WHERE unit_profile_id='".$unit_pro_id."'",$link);
      $unitsingle=mysql_fetch_object($result_all_unit_array);
    //   print_r($unitsingle);die();

?>
<link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">
<style>
.mySlides {display:none;}

</style>
<div id="content">
    <a class="btn btn-primary" style="float: right;margin-right: 15px;margin-bottom: 15px"
       title="" data-toggle="tooltip" href="javascript:window.history.go(-1);"
       data-original-title="Back"><i class="fa fa-reply"></i></a>
<section class="content bakwite">
 <h4 style="font-weight:600;">Unit Profile Details:</h4></br>
    <hr>
    <!-- /.row start -->
    <div class="row">
 
       <div class="col-md-6 col-lg-6 col-xs-12">
        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Profile Code 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->profile_code ?>
          </div>
        </div>
        
        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Profile Name  
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->profile_name ?>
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
            Car Parking No
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->car_parking_no ?>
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
            Specific Details 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php echo $unitsingle->sd ?>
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
            : <?php echo $unitsingle->unit_in ?>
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
            : <?php echo $unitsingle->unit_in ?>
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
            Rental Price
          </div>
          <div class="col-lg-6 col-xs-12">
            : $<?php echo $unitsingle->rra ?>
          </div>
        </div>

        <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Sale Price
          </div>
          <div class="col-lg-6 col-xs-12">
            : $<?php echo $unitsingle->unit_sale_price ?>
          </div>
        </div>

       <div class="newlex">
           <div class="col-lg-6 col-xs-12">
            Status 
          </div>
          <div class="col-lg-6 col-xs-12">
            : <?php if($unitsingle->status=="0"){echo "Deactive";}else{echo "Active";} ?>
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
       
       
       </div>
      </section>
      
      
        <section>
             <div class="col-md-12"> 
                <h4 class="lesthedad"> Profile Description </h4>
 
                <div class="gj_prof_unit_desc">
                  <?php echo $unitsingle->profile_desc ?>
                </div>
            </div>
        </section>
                  
                  
        
        
                  
     
             



      <!-- <section>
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
      </section> -->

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
