<?php require_once __DIR__ . '/php_compat.php'; include('header_owner.php'); ?>
<?php
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_left_menu.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_admin_dashboard.php');
if($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3' || $_SESSION['login_type'] == '5'){
  header("Location: ".WEB_URL."dashboard.php");
}elseif($_SESSION['login_type'] == '4' ){
  header("Location: ".WEB_URL."r_dashboard.php");
}

elseif($_SESSION['login_type'] == '2'){ 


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
$loogedid = $_SESSION['objLogin']['user_id'];

$getallBuilding = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info WHERE tbl_add_building_info.ownername='".$loogedid."' and $_g_cmplx_qry");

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




  ?>
  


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
              <option value="<?php echo $buildinga->bldid ?>"  >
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
