<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}
$ridd = $_GET['id'];
$typecallplan =$_GET['type'];
error_reporting(0);






    
         
      

        $result = mysql_query("SELECT * FROM tbl_call_plan where call_plan_id='".$_GET['editcallid']."'",$link);
        $row = mysql_fetch_array($result);

         
     // $exemployee=explode(',',$row['employee_id']);
     // $exemployee=$row['employee_id'];

?>
<?php
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
 if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
    $sqlx= "DELETE FROM `tbl_call_plan` WHERE call_plan_id = ".$_GET['delid'];
    mysql_query($sqlx,$link); 
    $delinfo = 'block';
  }

?> 
<section class="content-header">
  <h1>Manage Call Plan History</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Manage Call Plan History</li>
    
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="<?php echo $_data['back_text'];?>"><i class="fa fa-reply"></i></a> 
  </div>
  
</section>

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
      
   
    

      <?php if($typecallplan=='lead_history'){ 


          $booking = mysql_query("SELECT tbl_checklist_history.*,tbl_add_unit.unit_no FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid WHERE tbl_checklist_history.checlist_his_id='".$ridd."'");

          $rows = mysql_fetch_array($booking);


        ?>



        <div class="box-body leadbox">
          <div class="form-group">
            <label>
              Lead Type :
            </label>
            <label>
              <?php echo $rows['history_type']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Status :
            </label>
            <label>
              <?php 
                if($rows['history_status']=='active'){
                  echo '<span class="label label-success">Active</span>';
                }elseif($rows['history_status']=='close'){
                  echo '<span class="label label-danger">Close</span>';
                }elseif($rows['history_status']=='suspended'){
                  echo '<span class="label label-danger">Suspended</span>';
                }

               ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Date :
            </label>
            <label>
              <?php echo $rows['history_date']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Unit :
            </label>
            <label>
                
                      <?php echo $rows['unit_no']; ?>

                
             
            </label>
          </div>
          
          <div class="form-group">
            <label>
              Remark :
            </label>
            <label>
              <?php echo $rows['history_remark']; ?>
            </label>
          </div>
          

          </div>

<?php }else if($typecallplan=='mainlead'){ ?>





<?php }else if($typecallplan=='stage'){ ?>






                <div class="box-body leadbox">

                    

                 <?php    

                 $resultsql = mysql_query("SELECT checklist_history_stage_details.*,tbl_main_category_lead_history.* FROM checklist_history_stage_details LEFT JOIN tbl_main_category_lead_history ON tbl_main_category_lead_history.his_cat_id=checklist_history_stage_details.main_stage_id where checklist_history_stage_details.stage_detail_id=$ridd ORDER BY checklist_history_stage_details.stage_detail_id DESC",$link);
        while($stagedetail = mysql_fetch_object($resultsql)){ 
                  $stageid = $stagedetail->main_stage_id; ?>

                  <div class="form-group">
                              <label for="stage">Stage :</label>
                              <label><?php echo $stagedetail->his_cat_code.'-'.$stagedetail->his_cat_name; ?></label>
                  </div>

             <?php    if($stageid=='2'){ ?>
                                      <div class="form-group">
                                          <label for="txtstagelevel1">Promotion :</label>
                                            
                                                       <?php 
                                                       $Stagelevel1 = mysql_query("SELECT tbl_sub_category_lead_history.* FROM tbl_sub_category_lead_history WHERE tbl_sub_category_lead_history.his_main_cat_id='2' AND tbl_sub_category_lead_history.his_sub_id='".$stagedetail->s1_txtstagelevel1."'"); 
                                                       $stagetl1=mysql_fetch_array($Stagelevel1);
                                                       echo $stagetl1['his_sub_code'].'-'.$stagetl1['his_sub_name'];  ?>        
                                                       


                                            
                                        </div>
                                  <?php }else if($stageid=='3'){ ?>

                                      <div class="form-group">
                                              <label for="showshophousesalechat">Showing Shop House Sales Chat :</label>
                                              <label><?php echo $stagedetail->s2_showshophousesalechat; ?></label>
                                          </div>
                                      <div class="form-group">
                                        <label>Showing Floor plan plot :</label>
                                            <label><?php echo $stagedetail->s2_showfloorplanplot; ?></label>
                                          </div>
                                      

                                          <div class="form-group">
                                              <label for="txtFBuilding">Showing Payment Option :</label>
                                              <label><?php echo $stagedetail->s2_showpaymentoption; ?></label>
                                          </div>
                                      
                                          <div class="form-group">
                                          <label for="txtobjection">Objection :</label>
                                           <label>
                                                       <?php 
                                                       $objection = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='objection' AND tbl_lowerlevel_lead_category.l_cat_id='.$stagedetail->s2_txtobjection.'"); 

                                                       $obj11 = mysql_fetch_array($objection);
                                    
                                                            echo $obj11['l_cat_code'].'-'.$obj11['l_cat_name']; ?>
                                          </label>
                                                        


                                           
                                        </div>


                                    <?php }else if($stageid=='4'){ ?>

                                      <div class="form-group">
                                              <label for="findbudget4">Find out Budget?</label>
                                              <label><?php echo $stagedetail->s3_findbudget4; ?></label>
                                          </div>
                                      <div class="form-group">
                                        <label>Required loan? And how many years?</label>

                                              <label><?php echo $stagedetail->s3_loan4; ?></label>
                                          </div>
                                      

                                          <div class="form-group">
                                              <label for="addfavrt4">Add favorites</label>
                                              <label><?php echo $stagedetail->s3_addfavrt4; ?></label>
                                          </div>

                                          <div class="form-group">
                                              <label for="budgetamnt4">Budget</label>
                                              <label><?php echo $stagedetail->s3_budgetamnt4; ?></label>
                                          </div>

                                          <div class="form-group">
                                              <label for="asset4">Asset</label>
                                              <label><?php echo $stagedetail->s3_asset4; ?></label>
                                          </div>
                                      
                                          <div class="form-group">
                                          <label for="txtrequiremnt">Requirement :</label>
                                            <label>
                                                       <?php 
                                                       $requirement = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='requirement' AND tbl_lowerlevel_lead_category.l_cat_id='".$stagedetail->s3_txtrequiremnt."'"); 

                                                       $rqnt11 = mysql_fetch_array($requirement);
                                    
                                                             echo $rqnt11['l_cat_code'].'-'.$rqnt11['l_cat_name']; ?>
                                                          
                                              </label>
                                <!---Value supply done till here-->
                                            
                                        </div>

                                        <div class="form-group">
                                          <label for="txtcpurpose">Customer Purpose :</label>
                                           <label>
                                                       <?php 
                                                       $purpose = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='customerpurpose' AND tbl_lowerlevel_lead_category.l_cat_id='".$stagedetail->s3_txtcpurpose."'"); 

                                                      $cpurpose11 = mysql_fetch_array($purpose);
                                   
                                                            echo $cpurpose11['l_cat_code'].'-'.$cpurpose11['l_cat_name']; ?>
                                                          
                                            </label>

                                            
                                        </div>


                                        <div class="form-group">
                                          <label for="txtplocation">Preffered Location :</label>
                                           <label>
                                                       <?php 
                                                       $loaction = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='locations' AND tbl_lowerlevel_lead_category.l_cat_id='".$stagedetail->s3_txtplocation."'"); 

                                                       $location11 = mysql_fetch_array($loaction);
                                    
                                                             echo $location11['l_cat_code'].'-'.$location11['l_cat_name']; ?>
                                                         
                                            </label>

                                            
                                        </div>


                                    <?php }else if($stageid=='5'){ ?>

                                      <div class="form-group">
                                              <label for="interestreserveproperty">Interest and Reserve property? </label>
                                              <label><?php $stagedetail->s4_interestreserveproperty ?></label>
                                          </div>
                                      <div class="form-group">
                                        <label>Followup Confirmation</label>
                                             <label><?php $stagedetail->s4_followupconfirmyesorno.', '; ?>
                                              <?php $stagedetail->followupconfirm.', '; ?>
                                              </label>
                                          </div>
                                      
                                      <div class="form-group">
                                        <label>Release Reserved Property</label>
                                              
                                             <label><?php $stagedetail->s4_releasereservedyesno.', '; ?>
                                              <?php $stagedetail->s4_releasereserved.', '; ?>
                                              </label>
                                          </div>

                                          
                                          
                                          <?php }   ?>


                                            </div>
                                     <?php   } ?>








<?php } ?>






                  
                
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
     
    
         
     <form onSubmit="return validateMe();" id="callplanhistoryformsubmit" action="" method="post" enctype="multipart/form-data"> 
      <input type="hidden" name="txtcallplanid" value="<?php echo $ridd ?>">
        <input type="hidden" name="leadhisid" id="leadhisid" value="<?php echo $_GET['editcallid']; ?>">
      <div class="form-group"> 
          <label for="txtFBuilding"><span style="color:red;">*</span>Call Plan Type :</label>
            <select name="historytypes" class="form-control">
              
                <option value="">
                           -- Choose Lead type --
                          </option>
                       <?php
 $leadtype = mysql_query("SELECT tbl_call_plan_type.* FROM tbl_call_plan_type ORDER BY tbl_call_plan_type.type_id DESC"); 

                        while($lead = mysql_fetch_array($leadtype)){ ?>
    <option value="<?php echo $lead['type_id']; ?>" <?php if(gw_eq($lead['type_id'],$row['call_plan_type'])){echo "selected=selected";} ?>>
                            <?php echo $lead['type_name']; ?>
                          </option>
                        <?php } ?>


            </select>
        </div>
         
     <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Date :</label>
            <input class="form-control" type="date" name="historydate" value=<?php echo $row['call_plan_date'];  ?>>
        
       </div> 
   
    
     
    </article>
       <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Time :</label>
           <input id="historytime" value="<?php echo $row['call_plan_time'];  ?>" name="historytime" type="text" class="time form-control" />
           
        
       </div> 
      
       
        <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Remarks :</label>
            <input class="form-control leadtrhet" type="text" name="remarkhistory" value=<?php echo $row['call_plan_description'];  ?>>
        </div>

         <div class="form-group">
          <label for="txtFBuilding"><span style="color:red;">*</span>Status:</label>
            <select name="historystatus" class="form-control">
                <option <?php if('active'==$row['call_plan_status']){echo "selected=selected";} ?> value="active">
                    Active
                </option>
                <option <?php if('inactive'==$row['call_plan_status']){echo "selected=selected";} ?> value="inactive">
                    Inactive
                </option>
            </select>
        </div>
      








<!---Stage Ends----->


          <input type="hidden" name="flag_for_identifycallplan" value="<?php echo $_GET['type']; ?>">
         <div class="form-group buttonrightclass">
          <?php if($_GET['editcallid'])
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
              
              <th>Call Plan Type</th>
              <th>Date</th>
              <th>Time</th>
              <th>Remark</th>
              <th>Status</th>
              <th>Action</th>
              
            </tr>
          </thead>
          <tbody>
    <?php


      $resulthis = mysql_query("SELECT tbl_call_plan.*,tbl_call_plan_type.* FROM tbl_call_plan LEFT JOIN tbl_call_plan_type ON tbl_call_plan_type.type_id=tbl_call_plan.call_plan_type WHERE tbl_call_plan.call_plan_checklist_id='".$ridd."' AND tbl_call_plan.call_plan_flag_choose='".$_GET['type']."'");
     

       while($rowhis = mysql_fetch_array($resulthis)){
          
          

        ?>
            <tr>
              <td><?php echo $rowhis['type_name']; ?></td>
              <td><?php echo $rowhis['call_plan_date']; ?></td>
              <td><?php echo $rowhis['call_plan_time']; ?></td>
              <td><?php echo $rowhis['call_plan_description']; ?></td>
              <td><?php echo $rowhis['call_plan_status']; ?></td>
              <td>
                <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteType(<?php echo $rowhis['call_plan_id']; ?>);" href="javascript:;" data-original-title="<?php echo $_data['delete_text'];?>"><i class="fa fa-trash-o"></i></a>
              
               <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>callplan/callplan_seperated.php?id=<?php echo $_GET['id']; ?>&type=<?php echo $_GET['type']; ?>&editcallid=<?php echo $rowhis['call_plan_id']; ?>" data-original-title="<?php echo $_data['edit_text'];?>"><i class="fa fa-pencil"></i></a>
              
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

<style>
  .content {
    min-height: 120px;

  }
</style>



<script type="text/javascript">
  function deleteType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL;?>callplan/callplan.php?id=<?=$_GET['id'] ?>&delid=' + Id;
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
