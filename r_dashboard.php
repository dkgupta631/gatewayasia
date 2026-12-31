<?php require_once __DIR__ . '/php_compat.php'; include('header_ten.php'); ?>
<?php include('customfunctions.php'); ?>
<?php
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_left_menu.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_admin_dashboard.php');
if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3' || $_SESSION['login_type'] == '5'){
  header("Location: ".WEB_URL."dashboard.php");
}elseif($_SESSION['login_type'] == '2' ){
  header("Location: ".WEB_URL."o_dashboard.php");
}elseif($_SESSION['login_type'] == '4'){ 
  

$total_floor = 0;
$total_unit = 0;
$total_owner = 0;
$total_rented = 0;
$total_employee = 0;
$total_fair = 0;
$total_mc = 0;
$total_c = 0;
$total_owner_utility = 0;
$total_fund = 0;
$usercondition = '';

//for select drop down

$getallBuilding = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info where $_g_cmplx_qry");

$allBuildings=array();
while($build=mysql_fetch_object($getallBuilding))
{
  
  $allBuildings[]=$build;
}
$pricenewarray =array();




$maxprice = 0;
$minprice = 0;
$i=1;
foreach($pricenewarray as $au){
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

//print_r($allunits);
//floor count
$addinfo = 'none';

// if($_GET['m'] == 'booking'){
//   $addinfo = 'block';
//   $msg = $_data['bookingsucess'];
// }
if(isset($_POST["submit"]))
{
  $date = str_replace('/', '-', $_POST['txtcheckin']);
    $checkin_date = gw_date('Y-m-d', gw_strtotime($date));
    
    $date1 = str_replace('/', '-', $_POST['txtcheckout']);
    $checkout_date = gw_date('Y-m-d', gw_strtotime($date1));
    $bookingstatus="onprocess";

/*$result = mysql_query("SELECT * FROM tbl_booking ORDER BY booking_id DESC LIMIT 1",$link);
  while($row = mysql_fetch_array($result)){

  }*/ 
$sql = "INSERT INTO tbl_booking(owner_id,renter_id,booking_block_id,block_status,booking_type,appointment_date,check_in,check_out,price,notes,status,created_by,created_by_type,created_date) values('$_POST[txtownerid]','$_POST[txtRName]','$_POST[blockid]','$_POST[blockstatus]','$_POST[txtBType]','$_POST[txtappointment]','$checkin_date','$checkout_date','$_POST[txtprice]','$_POST[txt_booking_notes]','$bookingstatus','" . $_SESSION['objLogin']['user_id'] . "','" . $_SESSION['login_type'] . "','" .gw_date("Y-m-d"). "')";
  //mysql_query($sql,$link);
 // $sql = "INSERT INTO tbl_booking(renter_id) values('1')";

  //mysql_close($link);
    if(mysql_query($sql,$link)){
    //update unit status
    ////////////////////////
    //mysql_close($link);
   // $addinfo = 'block';
  //$msg = $_data['added_building_successfully'];
    header("Location: dashboard.php?m=booking");

}
}
?>
<!-- Content Header (Page header) -->
      <style type="text/css">
        .top-buffer {
            margin-top: 50px;
        }
    .bottom-buffer {
            margin-bottom: 50px;
        }
    </style>
 


    <section class="content witoutheight">
      <form  method="post" id="searchfilterform" accept-charset="utf-8">
        
     <div class="row">  
        <div class="col-lg-1" >
          <input value="" name="booktype" class="radiobtnsearch" type="radio" onclick="searchresults();"  checked=""><span class="textdisplaytype" >All</span>
        </div> 
        <div class="col-lg-1">
          <input value="rent" name="booktype" type="radio" class="radiobtnsearch" onclick="searchresults();"><span class="textdisplaytype" >Rent</span>
        </div>
        <div class="col-lg-1"  >
          <input value="sale" name="booktype" type="radio" class="radiobtnsearch" onclick="searchresults();"><span class="textdisplaytype">Sale</span>
        </div>
        <div class="col-lg-1" >
          <input value="both" name="booktype" class="radiobtnsearch" type="radio" onclick="searchresults();" ><span class="textdisplaytype" >Both</span>
        </div>
        
      </div>
      <div class="row">
        
         <div class="col-lg-2 col-xs-7">
          
          <label>
            Complex
          </label>

          <select name="buildingid" id="buildingselect" class="customclassforinput" onchange="searchresults();">
            <option value="">
              All Complex
            </option>
            <?php foreach($allBuildings as $buildinga){ ?>
              <option value="<?php echo $buildinga->bldid ?>" >
                <?php echo $buildinga->name ?>
              </option>
          <?php } ?>
          </select>
         </div>
         <div class="col-lg-2 col-xs-7">
          <label>
            Subdivision
          </label >
          <span id="">
          <select id="floorselect" name="floorid" class="customclassforinput" onchange="searchresults();">
            <option value="">
              All Subdivision
            </option>
            <?php echo $html; ?>
          </select>
        </span>
         </div>
         
         <div class="col-lg-2 col-xs-7">
          <label>
            Price
          </label>
          <select name="priceid" class="customclassforinput" onchange="searchresults();">
            <option value="">
              All Price
            </option>
            <?php
              $calculator = (gw_num($maxprice)-gw_num($minprice))/5;
              $initialamnt = $minprice;
              for($a=1;gw_num($a)<=5;$a++){ 
                $finalamount = gw_num($initialamnt)+gw_num($calculator);
                $display = '$'.$initialamnt.' - $'.$finalamount;
                $valdisp = $initialamnt.','.$finalamount;
                ?>
                    <option value="<?php echo  $valdisp; ?>" <?php if(gw_eq($valdisp , $priceval) ){ echo 'selected'; } ?>>
                      <?php 
                        
                      echo  $display?>
                    </option>
            <?php 
                $initialamnt = gw_num($initialamnt)+gw_num($calculator);
             }
             ?>
          </select>
         </div>
         
         <div class="col-lg-2 col-xs-7">
          <label>
            Availability
          </label>
          <input class="customclassforinput" id="availdate" type="text" name="availdate" onchange="searchresults();">
         </div>
         

      </div>
       </form>
    </section>

<div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i><?php echo $_data['bookingsucess'];?>!</h4>
      <?php //echo $msg; ?> </div>
    <section class="content">
    <!-- /.row start -->
    <div class="row home_dash_box">


 
   










      </div>
    </section>   
      


<?php }


?>
<!-- Content Header (Page header) -->


<!-- /.content -->
<?php include('footer.php'); ?>
