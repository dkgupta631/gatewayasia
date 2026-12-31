<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
$ridd = $_GET['id'];
error_reporting(0);



if(isset($_POST['updatebook'])){
  $up ="UPDATE tbl_booking SET renter_id='".$_POST['txtrenter']."',check_in='".$_POST['txtcheckin']."', check_out='".$_POST['txtcheckout']."', price = '".$_POST['txtFPrice']."', status='".$_POST['txtstatus']."' WHERE booking_id='".$ridd."'";
        mysql_query($up,$link);
     
}

$booking = mysql_query("SELECT tbl_leads.*, tbl_add_employee.* FROM tbl_leads LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_leads.lead_employee WHERE tbl_leads.lead_id ='".$ridd."' ORDER BY tbl_leads.lead_id DESC");


$getallBuilding = mysql_query("SELECT tbl_add_building_info.* FROM tbl_add_building_info where $_g_cmplx_qry");

$allBuildings=array();
while($build=mysql_fetch_object($getallBuilding))
{
  
  $allBuildings[]=$build;
}

$checkcomplex='0';
     $checksubdivision='0';
     $checkunit='0';

      $leadhisid=$_GET['leadid'];

        $result = mysql_query("SELECT * FROM tbl_lead_history where history_id=$leadhisid",$link);
        $row = mysql_fetch_array($result);

          $checkcomplex=gw_explode(',',$row['complex_details']);
     $checksubdivision=gw_explode(',',$row['subdivision_details']);
     $checkunit=gw_explode(',',$row['floor_details']);
     // $exemployee=explode(',',$row['employee_id']);
     // $exemployee=$row['employee_id'];

?>
<?php
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
 if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
    $sqlx= "DELETE FROM `tbl_lead_history` WHERE history_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';
  }

?> 
<section class="content-header">
  <h1>Manage Deal History</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Manage Deal History</li>
    
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> 
  </div>
  
</section>
<?php while($rows = mysql_fetch_array($booking)){ 
        $bokookingstatustype= $rows['lead_status'];  
         $exemployee= $rows['lead_employee'];   
  ?>
  <link rel="stylesheet" href="<?php echo WEB_URL; ?>assets/css/slider.css">


    <!-- <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script> -->
  <script type="text/javascript" src="<?php echo WEB_URL; ?>assets/js/jquery.timepicker.js"></script>
  <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>assets/css/jquery.timepicker.css" />
  <script type="text/javascript" src="<?php echo WEB_URL; ?>assets/lib/bootstrap-datepicker.js"></script>
  <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>assets/lib/bootstrap-datepicker.css" />
  <script type="text/javascript" src="<?php echo WEB_URL; ?>assets/lib/site.js"></script>
<!--   <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>assets/lib/site.css" /> -->


<style>

</style>
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
     <div id="errohistoryleadmessage">
          </div>  
    <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>

            <h4><i class="icon fa fa-ban"></i> Deleted Sucessfully !</h4>
            <?php echo "Deleted information Sucessfully"?> </div>
          <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
            <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
            <?php echo $msg; ?> </div>
    
    <div class="box box-info">
      <div class="box-header">
      </div>
      
   
    
        <div class="box-body leadbox">
          <div class="form-group">
            <label>
              Deal Id :
            </label>
            <label>
              <?php echo $rows['lead_ref_no']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Deal Status :
            </label>
            <label>
              <?php 
                if($rows['lead_status']=='4'){
                  echo '<span class="label label-success">Tenanted</span>';
                }elseif($rows['lead_status']=='3'){
                  echo '<span class="label label-primary">Open</span>';
                }elseif($rows['lead_status']=='5'){
                  echo '<span class="label label-danger">Cancelled</span>';
                }

               ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Deal Name :
            </label>
            <label>
              <?php echo $rows['lead_name']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Contact No :
            </label>
            <label>
              <?php echo $rows['lead_mobile']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Alternate contact No :
            </label>
            <label>
              <?php echo $rows['lead_alter_mobile']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Alternate Email :
            </label>
            <label>
              <?php echo $rows['lead_alter_email']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Deal Source :
            </label>
            <label>
              <?php echo $rows['lead_source']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Deal Remark :
            </label>
            <label>
              <?php echo $rows['lead_remark']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Assigned To :
            </label>
            <label>
              <?php echo $rows['e_name']; ?>
            </label>
          </div>

          </div>
                  
                
                <!-- /.box-body -->
              </div>
              <!-- /.box -->
            </div>
          </div>
          </section>



<?php //if($rows['lead_status']!='4'){ ?>
      <section class="content">
    <div class="row">
      <div class="col-xs-12">
        <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"></h3>
      </div>
      <!-- /.box-header -->
      
     <div class="box-body"> 
     
    
         
     <form onSubmit="return validateMe();" id="leadhistoryformsubmit" action="" method="post" enctype="multipart/form-data"> 
      <input type="hidden" name="txtleadid" value="<?php echo $ridd; ?>">
    
      <div class="form-group"> 
          <label for="txtFBuilding"><span style="color:red;">*</span>Choose Deal :</label>
            <select name="historytypes">
              
                <option value="">
                           -- Choose Deal type --
                          </option>
                       <?php
 $leadtype = mysql_query("SELECT tbl_lead_type.* FROM tbl_lead_type ORDER BY tbl_lead_type.lead_type_id DESC"); 

                        while($lead = mysql_fetch_array($leadtype)){ ?>
    <option value="<?php echo $lead['lead_type_id']; ?>"<?php if(gw_eq($lead['lead_type_id'],$row['history_type'])){echo "selected=selected";} ?>>
                            <?php echo $lead['lead_name']; ?>
                          </option>
                        <?php } ?>


            </select>
        </div>
         
     <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Date :</label>
            <input type="date" name="historydate" value=<?php echo $row['history_date'];  ?>>
        
       </div> 
   
    
     
    </article>
       <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Time :</label>
           <input id="historytime" name="historytime" type="text" class="time" />
           
        
       </div> 
      
        
        
        <?php //if($_SESSION['login_type']!='3'){ 
 
                  $employees = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee ORDER BY tbl_add_employee.eid DESC"); 


                  ?>
    
    <!-- <div class="form-group">
                      <label for="txtFPrice"><span style="color:red;">*</span>Employee :</label>
                     
                        <select class="js-example-basic-multiple" name="txtempid[]" multiple="multiple" required="required">
                           <option value="">
                           -- Select Employee --
                          </option>
                       <?php /*while($emp = mysql_fetch_array($employees)){ 

                        $isSelected = in_array($emp['eid'],$exemployee) ? "selected='selected'" : "";
    echo "<option {$isSelected} value='{$emp['eid']}'>{$emp['e_name']}</option>";
              }*/ ?>
                        

                        </select>
                      </div>-->     
 <div class="form-group">
                      <label for="txtFPrice"><span style="color:red;">*</span>Employee :</label>
                     
                        <select class="js-example-basic-multiple" name="txtempid"  required="required" >
                           <option value="">
                           -- Select Employee --
                          </option>
                       <?php while($emp = mysql_fetch_array($employees)){ 
?>
<option <?php if(gw_eq($exemployee , $emp['eid'])){echo 'selected';}?>  value='<?php echo $emp['eid']; ?>'><?php echo $emp['e_name']; ?></option>
                      
  
    <?php 
              } ?>
                        

                        </select>
                      </div>
     


        <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Remarks :</label>
            <input class="leadtrhet" type="text" name="remarkhistory" value=<?php echo $row['history_remark'];  ?>>
        </div>

 
         <!----Stage starts-->
<?php 

$stageid='';

if(isset($_GET['leadid'])){ 

              $stagesdetail =   mysql_query("SELECT lead_history_stage_details.* FROM lead_history_stage_details WHERE lead_history_ids='".$_GET['leadid']."'");
              $stagerow=mysql_fetch_object($stagesdetail);
              $stageid=$stagerow->main_stage_id;
            } 


            ?>


  <div class="form-group">
          <label for="txtstage">Stage :</label>
            <select name="txtstage" onchange="stagebuild();">
              
                <option value="">
                           -- Select Stage --
                          </option>
                       <?php 
                       $Stagetype = mysql_query("SELECT tbl_main_category_lead_history.* FROM tbl_main_category_lead_history ORDER BY tbl_main_category_lead_history.his_cat_id ASC"); 

                       while($staget = mysql_fetch_array($Stagetype)){ ?>
    <option value="<?php echo $staget['his_cat_id']; ?>"<?php if(gw_eq($staget['his_cat_id'],$stageid)){echo "selected";} ?>>
                            <?php echo $staget['his_cat_code'].'-'.$staget['his_cat_name']; ?>
                          </option>
                        <?php }  ?>


            </select>
        </div>





<div class="form-group">
   <label for="txtstage">Entity Details :</label>
   
         <?php 
         
  

          ?>
 
<ul id="sidebar-left" class="ulclassforcostomize">  
  <li>
    <?php 
     
    // print_r($checkcomplex);

    $i=1; 
    foreach($allBuildings as $buildinga){ 

      ?>



    <ul class="submenu">
      <li class="submenu-ebene1 link inactive"><?php echo $buildinga->name ?><!--<input id="complex_c<?= $i?>" class="entity" name="complex" type="checkbox" value="<?php echo $buildinga->bldid ?>" onchange="CopyAdd();" style="margin-top: -25px;margin-left: 70px;" <?php  if(gw_in_array($buildinga->bldid, $checkcomplex)) { echo "checked='checked'"; } ?> />--></li>
      <li>
        <?php 

    $result_all_floor_array = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$buildinga->bldid."' GROUP BY tbl_building_floor.floor_id",$link);
$j=1;
while($build=mysql_fetch_object($result_all_floor_array))
{ ?>
        <ul class="submenu-ebene2">
          <li class="inactive-ebene2"><?php echo $build->floor_no ?><!--<input id="subdivision_f<?= $j?>" name="subdivision" type="checkbox" class="entity" value="<?php echo $build->building_floor_id ?>" onchange="CopyAdd();" style="margin-top: -25px;margin-left: 80px;" <?php  if(gw_in_array($build->building_floor_id, $checksubdivision)) { echo "checked='checked'"; } ?>/>--></li>
          <li>
            <?php 

    $result_unit = mysql_query("SELECT * FROM tbl_add_unit  WHERE building_floor_id = '".$build->building_floor_id."'",$link);


$k=1;
while($unit=mysql_fetch_object($result_unit))
{ ?>
            <ul class="submenu-ebene3">
              <li class="link inactive"><?php echo $unit->unit_no ?><input id="unit_u<?= $i?>" name="unit" class="entity" type="checkbox" value="<?php echo $unit->uid ?>" onchange="CopyAdd();" style="margin-top: -25px;margin-left: 70px;" <?php  if(gw_in_array($unit->uid, $checkunit)) { echo "checked='checked'"; } ?>/></li>
             
            </ul>
          <?php } ?>
          </li>          
         
          </ul>
        <?php } ?>
        </li>
        <?php }?>
        
      </ul>
   

    </div>
    
    
    
    

        <div id="allidinside" >
          <div id="firstcontents">

           <?php if(isset($_GET['leadid'])){  ?>

          <?php    if($stageid=='2'){ ?>
      <div class="form-group">
          <label for="txtstagelevel1">Promotion :</label>
            <select name="txtstagelevel1" >
              
                <option value="">
                           -- Select Stage --
                          </option>
                       <?php 
                       $Stagelevel1 = mysql_query("SELECT tbl_sub_category_lead_history.* FROM tbl_sub_category_lead_history WHERE tbl_sub_category_lead_history.his_main_cat_id='2'"); 

                       while($stagetl1 = mysql_fetch_array($Stagelevel1)){ ?>
    <option value="<?php echo $stagetl1['his_sub_id']; ?>" <?php if(gw_eq($stagetl1['his_sub_id'],$stagerow->s1_txtstagelevel1)){echo "selected";} ?> >
                            <?php echo $stagetl1['his_sub_code'].'-'.$stagetl1['his_sub_name']; ?>
                          </option>
                        <?php } ?>


            </select>
        </div>
  <?php }else if($stageid=='3'){ ?>

      <div class="form-group">
              <label for="showshophousesalechat">Showing Shop House Sales Chat :</label>
              <input value="<?php echo $stagerow->s2_showshophousesalechat; ?>" type="text" name="showshophousesalechat" >
          </div>
      <div class="form-group">
        <label>Showing Floor plan plot :</label>
              <input value="<?php echo $stagerow->s2_showfloorplanplot; ?>" type="text" name="showfloorplanplot"   >
          </div>
      

          <div class="form-group">
              <label for="txtFBuilding">Showing Payment Option :</label>
              <input value="<?php echo $stagerow->s2_showpaymentoption; ?>" type="text" name="showpaymentoption">
          </div>
      
          <div class="form-group">
          <label for="txtobjection">Objection :</label>
            <select name="txtobjection" >
              
                <option value="">
                           -- Select Objection --
                          </option>
                       <?php 
                       $objection = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='objection'"); 

                       while($obj11 = mysql_fetch_array($objection)){ ?>
    <option value="<?php echo $obj11['l_cat_id']; ?>" <?php if(gw_eq($obj11['l_cat_id'],$stagerow->s2_txtobjection)){echo "selected";} ?>>
                            <?php echo $obj11['l_cat_code'].'-'.$obj11['l_cat_name']; ?>
                          </option>
                        <?php } ?>


            </select>
        </div>


    <?php }else if($stageid=='4'){ ?>

      <div class="form-group">
              <label for="findbudget4">Find out Budget?</label>
              <input value="<?php echo $stagerow->s3_findbudget4; ?>" type="text" name="findbudget4" >
          </div>
      <div class="form-group">
        <label>Required loan? And how many years?</label>
              <input value="<?php echo $stagerow->s3_loan4; ?>" type="text" name="loan4"   >
          </div>
      

          <div class="form-group">
              <label for="addfavrt4">Add favorites</label>
              <input value="<?php echo $stagerow->s3_addfavrt4; ?>" type="text" name="addfavrt4">
          </div>

          <div class="form-group">
              <label for="budgetamnt4">Budget</label>
              <input value="<?php echo $stagerow->s3_budgetamnt4; ?>" type="text" name="budgetamnt4">
          </div>

          <div class="form-group">
              <label for="asset4">Asset</label>
              <input value="<?php echo $stagerow->s3_asset4; ?>" type="text" name="asset4">
          </div>
      
          <div class="form-group">
          <label for="txtrequiremnt">Requirement :</label>
            <select name="txtrequiremnt" >
              
                <option value="">
                           -- Select Requirement --
                          </option>
                       <?php 
                       $requirement = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='requirement'"); 

                       while($rqnt11 = mysql_fetch_array($requirement)){ ?>
    <option value="<?php echo $rqnt11['l_cat_id']; ?>" <?php if(gw_eq($rqnt11['l_cat_id'],$stagerow->s3_txtrequiremnt)){echo "selected";} ?> >
                            <?php echo $rqnt11['l_cat_code'].'-'.$rqnt11['l_cat_name']; ?>
                          </option>
                        <?php } ?>

<!---Value supply done till here-->
            </select>
        </div>

        <div class="form-group">
          <label for="txtcpurpose">Customer Purpose :</label>
            <select name="txtcpurpose" >
              
                <option value="">
                           -- Select Purpose --
                          </option>
                       <?php 
                       $purpose = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='customerpurpose'"); 

                       while($cpurpose11 = mysql_fetch_array($purpose)){ ?>
    <option value="<?php echo $cpurpose11['l_cat_id']; ?>"<?php //if($staget['his_cat_code']==$row['history_type']){echo "selected=selected";} ?>>
                            <?php echo $cpurpose11['l_cat_code'].'-'.$cpurpose11['l_cat_name']; ?>
                          </option>
                        <?php } ?>


            </select>
        </div>


        <div class="form-group">
          <label for="txtplocation">Preffered Location :</label>
            <select name="txtplocation" >
              
                <option value="">
                           -- Select Location --
                          </option>
                       <?php 
                       $loaction = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='locations'"); 

                       while($location11 = mysql_fetch_array($loaction)){ ?>
    <option value="<?php echo $location11['l_cat_id']; ?>"<?php //if($staget['his_cat_code']==$row['history_type']){echo "selected=selected";} ?>>
                            <?php echo $location11['l_cat_code'].'-'.$location11['l_cat_name']; ?>
                          </option>
                        <?php } ?>


            </select>
        </div>


    <?php }else if($stageid=='5'){ ?>

      <div class="form-group">
              <label for="interestreserveproperty">Interest and Reserve property? </label>
              <input type="text" name="interestreserveproperty" >
          </div>
      <div class="form-group">
        <label>Followup Confirmation</label>
              <select name="followupconfirmyesorno">
                <option value="yes">
                  Yes
                </option>
                <option value="no">
                  No
                </option>
              </select>
              <input type="text" name="followupconfirm" > 
          </div>
      
      <div class="form-group">
        <label>Release Reserved Property</label>
              <select name="releasereservedyesno">
                <option value="yes">
                  Yes
                </option>
                <option value="no">
                  No
                </option>
              </select>
                <input type="text" name="releasereserved" > 
          </div>

          <div class="form-group">
              <label for="reservedshophouse">Reserved Shop House </label>
              <input type="text" name="reservedshophouse" placeholder="Type to search for items" >
          </div>    
          


    <?php }else if($stageid=='6'){ ?>

      <div class="form-group">
              <label for="negotiatediscount">Negotiate(Discount %) </label>
              <input type="text" name="negotiatediscount" >
          </div>
      <div class="form-group">
        <label>1st Follow-up</label>
              <input type="text" name="firstfollowup" >
                
          </div>containedinstage
      
      

          <div class="form-group">
              <label for="secondfolllowup">2nd Follow-up </label>
              <input type="text" name="secondfolllowup" placeholder="" >
          </div>  

          <div class="form-group">
              <label for="txtnextcall">Next call </label>
              <input type="text" name="txtnextcall" placeholder="" >
          </div>

          <div class="form-group">
              <label for="txtnxtComment">2nd Follow-up </label>
              <textarea name="txtnxtComment">
              </textarea>
          </div>  
          


    <?php }else if($stageid=='7'){ ?>

      <div class="form-group">
              <label for="markonsaleconfirmation">Mark on sale for confirmation </label>
              <input type="text" name="markonsaleconfirmation" >
          </div>
      <div class="form-group">
        <label>Confirm payment options</label>
              <input type="text" name="confirmpaymentoptions" >
                
          </div>
      
      

          <div class="form-group">
              <label for="bringcustomerardpayment">Bring customer to meet AR down payment </label>
              <input type="text" name="bringcustomerardpayment" placeholder="" >
          </div>    
          
          <div class="form-group">
              <label for="bringcustomerardpayment">Close Details </label>
              <div>
              <input type="radio" name="closedealstatus" value="yes">Yes
              <input type="radio" name="closedealstatus" value="no">No
            </div>
          </div>

    <?php }   ?>


         <?php }   ?>

          </div>
        </div>








<!---Stage Ends----->


       <input type="hidden" name="leadhisid" id="leadhisid" value="<?php echo $_GET['leadid'] ?>">

        <input type="hidden" name="entitycomplex" id="entitycomplex" value="<?php echo $row['complex_details']; ?>">
         <input type="hidden" name="entitydivision" id="entitydivision" value="<?php echo $row['subdivision_details']; ?>">
          <input type="hidden" name="entityunit" id="entityunit" value="<?php echo $row['floor_details']; ?>">

         <div class="form-group buttonrightclass">
          <?php if($_GET['leadid'])
          {
            ?>
            <input type="submit" name="submitaddhistory" class="btn btn-primary ouis ppp" value="Update"/>

            <?php

          }else{

            ?>
  <input type="submit" name="submitaddhistory" class="btn btn-primary ouis ppp" value="Add"/>
            <?php
          } ?>
         
        </div>



</div>
 



   

  
    
       
    
      </form>






<div>
       
        
      
      <!-- /.box-body -->
    <!-- /.box -->
</div>
</div>
</div>
</div>
</section>

<?php //} ?>


<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
          
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php //echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              
              <th>Date</th>
              <th>Deal Type</th>
              <th>Remarks</th>
              <th>Employee</th>
              <th>Assigned Entities</th>
              <th>Action</th>
              
            </tr>
          </thead>
          <tbody>
    <?php


      $resulthis = mysql_query("SELECT tbl_lead_history.*,tbl_lead_type.* FROM tbl_lead_history LEFT JOIN tbl_lead_type ON tbl_lead_type.lead_type_id=tbl_lead_history.history_type WHERE tbl_lead_history.history_lead_id='".$ridd."'");

       while($rowhis = mysql_fetch_array($resulthis)){
          
          $empl=gw_explode("','",$rowhis['employee_id']);


$empnme="";
          $sql = 'SELECT * FROM tbl_add_employee WHERE eid IN ('.$rowhis['employee_id'].')';
        $rowemp = mysql_query($sql);
        while($rremp = mysql_fetch_array($rowemp)){

          $empnme.=$rremp['e_name'];
          $empnme.=',';
        }

        ?>
            <tr>
              <td><?php echo $rowhis['history_date'].' ('.$rowhis['history_time'].')'; ?></td>
              <td><?php echo $rowhis['lead_name']; ?></td>
              <td><?php echo $rowhis['history_remark']; ?></td>
              <td><?php echo  $empnme; ?></td>
              <td>
                <?php
                      $entityties="";
                    if($rowhis['complex_details']!=null){
                      $sqlcomplex = 'SELECT * FROM tbl_add_building_info WHERE bldid IN ('.$rowhis['complex_details'].')';
                        $rowcmplx = mysql_query($sqlcomplex);

                        while($cmplxar = mysql_fetch_array($rowcmplx)){
                            $entityties.="<a href='".WEB_URL."building/viewbuilding.php?id=".$cmplxar['bldid']."'>".$cmplxar['name']."</a><br>";
                        }
                    }

                    if($rowhis['subdivision_details']!=null){
                      $sqlsubdiv = 'SELECT tbl_building_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id  WHERE tbl_building_floor.building_floor_id IN ('.$rowhis['subdivision_details'].')';
                        $rowsubdiv = mysql_query($sqlsubdiv);

                        while($subdivar = mysql_fetch_array($rowsubdiv)){
                            $entityties.="<a href='".WEB_URL."viewbuilding_floor.php?id=".$subdivar['building_floor_id']."'>".$subdivar['floor_no']."</a><br>";
                        }
                    }

                    if($rowhis['floor_details']!=null){
                      $sqlunit = 'SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IN ('.$rowhis['floor_details'].')';
                        $rowunit = mysql_query($sqlunit);

                        while($unitar = mysql_fetch_array($rowunit)){
                            $entityties.="<a href='".WEB_URL."unit/viewunit.php?id=".$unitar['uid']."'>".$unitar['unit_no']."</a><br>";
                        }
                    }


                    echo $entityties;

                 ?>



              </td>
              <td>
                <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteType(<?php echo $rowhis['history_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
              <?php //if($rows['lead_status']!='4'){ ?>
               <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>booking/lead_history.php?id=<?php echo $_GET['id']; ?>&leadid=<?php echo $rowhis['history_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
              <?php //} ?>
              </td>
            </tr>
            <?php } mysql_close($link); ?>
          </tbody>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->



<?php } ?>
<script type="text/javascript">
  //apply active-classes to submenu-ebene1


function stagebuild(){
  var stagevalue=$('[name=txtstage]').val();
   $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/firstcontentstage.php"; ?>',
          
          data: {stagevalue : stagevalue},
          success: function(data){
            $('#firstcontents').html(data);
           
          },
         
            });
}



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

$('.entity').click(function() {
    var checked = $(this).is(':checked');

 var complex = [];
            $.each($("input[name='complex']:checked"), function(){            
                complex.push($(this).val());
            });
var subdivision = [];
            $.each($("input[name='subdivision']:checked"), function(){            
                subdivision.push($(this).val());
            }); 
 var unit = [];
            $.each($("input[name='unit']:checked"), function(){            
                unit.push($(this).val());
            });  


            var joincomplex = complex.join(", ");
            var joinfloor = subdivision.join(", ");
             var joinunit = unit.join(", ");


$("#entitycomplex").val(joincomplex);
$("#entitydivision").val(joinfloor);
$("#entityunit").val(joinunit);
        //   var entitydata=joincomplex+"|"+joinfloor+"|"+joinunit;
  /// alert(entitydata);
            //var myJsonString = JSON.stringify(complex);
           // alert(myJsonString)
           /* var leadhisid=$("#leadhisid").val();
        $.ajax({
                type:'POST',
                url:'ajax_employeelead_entity.php?id='+leadhisid,
                data:{'entitycomplex': joincomplex,
                      'entitydivision': joinfloor,
                      'entityunit': joinunit},
                      success: function(data){
                          //location.reload();
                          }

                })*/

           //alert(myJsonString);    
           // alert("My favourite sports are: " + complex.join(", "));
           //  alert("My sub sports are: " + subdivision.join(", "));
            //  alert("unit " + unit.join(", "));

  /*  $.ajax({
        type: "POST",
        url: myUrl,
        data: { checked : checked },
        success: function(data) {
            alert('it worked');
        },
        error: function() {
            alert('it broke');
        },
        complete: function() {
            alert('it completed');
        }
    });*/
});
</script>
<script type="text/javascript">
  function deleteType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>booking/lead_history.php?id=<?=$_GET['id'] ?>&delid=' + Id;
  }
  }
  $(document).ready(function() {
    $('.js-example-basic-multiple').select2();
});
  
  </script>
  <style>
      .select2-container {

    background: -webkit-gradient(linear, left top, left 25, from(#ecf0f5), color-stop(4%, #dbddde), to(#f6f7f9));
    

}
  </style>
  <script>
      $(function() {
        $('#historytime').timepicker();
      });
      </script>
<?php include('../footer.php'); ?>
