<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_visitor.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
} ?>

<!-- Content Header (Page header) -->

<section class="content-header">
  <h1> Stages </h1>
  <div class="buttoncontainerforviewleeddet">
                                              
                                              
                                        <button type="button" onclick="demoFromHTML();">Download</button>
                                        <button type="button" onclick="window.print();">Print</button> 
                                                        
                                                

    </div> 
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    <li class="active">Dashboard</li>
    <li class="active">Stages</li>
  </ol>
  
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i>
    </a> 
</div>
  
</section>


<?php
        $booking = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_agency.*,tbl_add_employee.*, tbl_add_unit.unit_no FROM tbl_checklist_history LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id  LEFT JOIN tbl_add_agency ON tbl_add_agency.fid=tbl_call_checklist.agency LEFT JOIN tbl_add_employee ON tbl_add_employee.eid=tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid WHERE tbl_checklist_history.checlist_his_id ='".$_GET['historyid']."' ORDER BY tbl_call_checklist.call_checklist_id DESC");

        $rowmainlead = mysql_fetch_array($booking); 
        $bokookingstatustype= $rowmainlead['lead_status'];  
        $exemployee= $rowmainlead['lead_employee'];   
  ?>

<div id="divforprint">
<section class="content">


    
        <div style="row">
            <div class="">


              <div class="box box-info">
                    
                    
                       
                       
                   
                    
                        <div class="" >

                                    <div class="box-body leadbox">
                                      <div class="form-group">
                                        <label>
                                          Name :
                                        </label>
                                        <label style="font-size: 16px;font-weight: bold;color: #000;">
                                          <?php echo $rowmainlead['checklist_salutation'].' '.$rowmainlead['checklist_name']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                          Status :
                                        </label>
                                        <label>
                                          <?php 
                                            if($rowmainlead['checklist_status']=='active'){
                                              echo '<span class="label label-success">Active</span>';
                                            }elseif($rowmainlead['checklist_status']=='suspended'){
                                              echo '<span class="label label-danger">suspended</span>';
                                            }else{
                                              echo '<span class="label label-danger">'.$rowmainlead['checklist_status'].'</span>';
                                            }

                                           ?>
                                        </label>
                                      </div>
                                      <div class="form-group" >
                                        <label>
                                          Address :
                                        </label>
                                        <label >
                                          <?php echo $rowmainlead['address']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                          Contact Number :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['checklist_contact_no']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                          Alternate contact No :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['checklist_alter_mobile']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                          Email :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['checklist__email']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                          Agent :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['floor_no']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                         Assigned employee :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['e_name']; ?>
                                        </label>
                                      </div>

                                      <div class="form-group">
                                        <label>
                                         Lead Plan id :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['checklist_lead_id']; ?>
                                        </label>
                                      </div>


                                      <div class="form-group">
                                        <label>
                                         Lead Plan type :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['history_type']; ?>
                                        </label>
                                      </div>
                                      <div class="form-group">
                                        <label>
                                         Lead Plan Name :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['checklisthistory_name']; ?>
                                        </label>
                                      </div>

                                      <div class="form-group">
                                        <label>
                                         Unit No :
                                        </label>
                                        <label>
                                          <?php echo $rowmainlead['unit_no']; ?>
                                        </label>
                                      </div>


                                      




                                      
                                      

                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </section>









                    <section class="content">


    
                       <div >

                        <div class="box box-info">
                               <div class="box-body leadbox">

                        <?php 
                                                    $result = mysql_query("SELECT checklist_history_stage_details.*,tbl_main_category_lead_history.* FROM checklist_history_stage_details LEFT JOIN tbl_main_category_lead_history ON checklist_history_stage_details.main_stage_id=tbl_main_category_lead_history.his_cat_id WHERE checklist_history_stage_details.lead_history_ids='".$_GET['historyid']."'",$link);

       
                                while($stagerow = mysql_fetch_object($result)){

                                     $stageid=$stagerow->main_stage_id;
                                  ?>
                              <div class="stagecxontaineach">
                                <div class="eachstagedetailcont">
                                       
                                                    <div class="stagenamehighlate">
                                                              
                                                              <?php echo $stagerow->his_cat_code.'-'.$stagerow->his_cat_name; ?>
                                                              <span class="statusclassforstage">
                                                                
                                                                <?php

                                                                    if($stagerow->status=='open'){
                                                                      echo '<span class="label label-success">Open</span>';
                                                                    }elseif($stagerow->status=='closed'){
                                                                      echo '<span class="label label-danger">Closed</span>';
                                                                    }
                                                                 ?>
                                                              </span>
                                                              <span class="dateclassforstage">(<?php echo  $stagerow->date.' '.$stagerow->time; ?>)</span>
                                                              
                                                              
                                                            </div>

                                                            

                                                               <?php    if($stageid=='2'){ ?>

                                      <div class="form-group">
                                          <label for="txtstagelevel1">Promotion :</label>
                                            
                                                       <?php 
                                                       $Stagelevel1 = mysql_query("SELECT tbl_sub_category_lead_history.* FROM tbl_sub_category_lead_history WHERE tbl_sub_category_lead_history.his_main_cat_id='2' AND tbl_sub_category_lead_history.his_sub_id='".$stagerow->s1_txtstagelevel1."'"); 
                                                       $stagetl1=mysql_fetch_array($Stagelevel1);
                                                       echo $stagetl1['his_sub_code'].'-'.$stagetl1['his_sub_name'];  ?>        
                                                       


                                            
                                        </div>
                                  <?php }else if($stageid=='3'){ ?>

                                      <div class="form-group">
                                              <label for="showshophousesalechat">Showing Shop House Sales Chat :</label>
                                              <label><?php echo $stagerow->s2_showshophousesalechat; ?></label>
                                          </div>
                                      <div class="form-group">
                                        <label>Showing Floor plan plot :</label>
                                            <label><?php echo $stagerow->s2_showfloorplanplot; ?></label>
                                          </div>
                                      

                                          <div class="form-group">
                                              <label for="txtFBuilding">Showing Payment Option :</label>
                                              <label><?php echo $stagerow->s2_showpaymentoption; ?></label>
                                          </div>
                                      
                                          <div class="form-group">
                                          <label for="txtobjection">Objection :</label>
                                           <label>
                                                       <?php 
                                                       $objection = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='objection' AND tbl_lowerlevel_lead_category.l_cat_id='".$stagerow->s2_txtobjection."'"); 

                                                       $obj11 = mysql_fetch_array($objection);
                                    
                                                            echo $obj11['l_cat_code'].'-'.$obj11['l_cat_name']; ?>
                                          </label>
                                                        


                                           
                                        </div>


                                    <?php }else if($stageid=='4'){ ?>

                                      <div class="form-group">
                                              <label for="findbudget4">Find out Budget?</label>
                                              <label><?php echo $stagerow->s3_findbudget4; ?></label>
                                          </div>
                                      <div class="form-group">
                                        <label>Required loan? And how many years?</label>

                                              <label><?php echo $stagerow->s3_loan4; ?></label>
                                          </div>
                                      

                                          <div class="form-group">
                                              <label for="addfavrt4">Add favorites</label>
                                              <label><?php echo $stagerow->s3_addfavrt4; ?></label>
                                          </div>

                                          <div class="form-group">
                                              <label for="budgetamnt4">Budget</label>
                                              <label><?php echo $stagerow->s3_budgetamnt4; ?></label>
                                          </div>

                                          <div class="form-group">
                                              <label for="asset4">Asset</label>
                                              <label><?php echo $stagerow->s3_asset4; ?></label>
                                          </div>
                                      
                                          <div class="form-group">
                                          <label for="txtrequiremnt">Requirement :</label>
                                            <label>
                                                       <?php 
                                                       $requirement = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='requirement' AND tbl_lowerlevel_lead_category.l_cat_id='".$stagerow->s3_txtrequiremnt."'"); 

                                                       $rqnt11 = mysql_fetch_array($requirement);
                                    
                                                             echo $rqnt11['l_cat_code'].'-'.$rqnt11['l_cat_name']; ?>
                                                          
                                              </label>
                                <!---Value supply done till here-->
                                            
                                        </div>

                                        <div class="form-group">
                                          <label for="txtcpurpose">Customer Purpose :</label>
                                           <label>
                                                       <?php 
                                                       $purpose = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='customerpurpose' AND tbl_lowerlevel_lead_category.l_cat_id='".$stagerow->s3_txtcpurpose."'"); 

                                                      $cpurpose11 = mysql_fetch_array($purpose);
                                   
                                                            echo $cpurpose11['l_cat_code'].'-'.$cpurpose11['l_cat_name']; ?>
                                                          
                                            </label>

                                            
                                        </div>


                                        <div class="form-group">
                                          <label for="txtplocation">Preffered Location :</label>
                                           <label>
                                                       <?php 
                                                       $loaction = mysql_query("SELECT tbl_lowerlevel_lead_category.* FROM tbl_lowerlevel_lead_category WHERE tbl_lowerlevel_lead_category.l_cat_type='locations' AND tbl_lowerlevel_lead_category.l_cat_id='".$stagerow->s3_txtplocation."'"); 

                                                       $location11 = mysql_fetch_array($loaction);
                                    
                                                             echo $location11['l_cat_code'].'-'.$location11['l_cat_name']; ?>
                                                         
                                            </label>

                                            
                                        </div>


                                    <?php }else if($stageid=='5'){ ?>

                                      <div class="form-group">
                                              <label for="interestreserveproperty">Interest and Reserve property?  </label>
                                              <label><?php echo $stagerow->s4_interestreserveproperty ?></label>
                                          </div>
                                      <div class="form-group">
                                        <label>Followup Confirmation : </label>
                                             <label><?php echo $stagerow->s4_followupconfirmyesorno.', '; ?>
                                              <?php echo $stagerow->followupconfirm; ?>
                                              </label>
                                          </div>
                                      
                                      <div class="form-group">
                                        <label>Release Reserved Property : </label>
                                              
                                             <label><?php echo $stagerow->s4_releasereservedyesno.', '; ?>
                                              <?php echo $stagerow->s4_releasereserved; ?>
                                              </label>
                                          </div>

                                          
                                          
                                          <?php } else if($stageid=='6'){ ?>

                                      <div class="form-group">
                                              <label for="interestreserveproperty">Negotiate(Discount %)  :  </label>
                                              <label><?php echo $stagerow->s5_negotiatediscount ?></label>
                                          </div>
                                      <div class="form-group">
                                        <label>1st Follow-up : </label>
                                             <label>
                                              <?php echo $stagerow->s5_firstfollowup; ?>
                                              </label>
                                          </div>
                                      
                                      <div class="form-group">
                                        <label>2nd Follow-up  : </label>
                                              
                                             <label>
                                              <?php echo $stagerow->s5_secondfolllowup; ?>
                                              </label>
                                          </div>

                                          <div class="form-group">
                                        <label>Next call  : </label>
                                              
                                             <label>
                                              <?php echo $stagerow->s5_txtnextcall; ?>
                                              </label>
                                          </div> 



                                           <div class="form-group">
                                        <label> Comment : </label>
                                              
                                             <label><?php echo $stagerow->s5_txtnxtComment; ?>
                                              
                                              </label>
                                          </div>


                                          
                                          <?php } else if($stageid=='7'){ ?>

                                      <div class="form-group">
                                              <label for="interestreserveproperty">Mark on sale for confirmation  :  </label>
                                              <label><?php echo $stagerow->s6_markonsaleconfirmation ?></label>
                                          </div>
                                      <div class="form-group">
                                        <label>Confirm payment options : </label>
                                             <label>
                                              <?php echo $stagerow->s6_confirmpaymentoptions; ?>
                                              </label>
                                          </div>
                                      
                                      <div class="form-group">
                                        <label>Bring customer to meet AR down payment   : </label>
                                              
                                             <label>
                                              <?php echo $stagerow->s6_bringcustomerardpayment; ?>
                                              </label>
                                          </div>

                                          <div class="form-group">
                                        <label>Close Details   : </label>
                                              
                                             <label>
                                              <?php echo $stagerow->s6_close_deal_flag; ?>
                                              </label>
                                          </div> 



                                          


                                          
                                          <?php }   ?>



                                   </div>





                                          <!--- Add call plan for main lead start--->

                                                                
                                                                     <div class="callplancontainer" style="float:left;width: 96%;margin-left: 2%;">
                                                                              <div class="callplanhed">
                                                                                Call Plans
                                                                                 
                                                                              </div>
                                                                                
                                                                          <?php 

                                                                              $callplan = mysql_query("SELECT tbl_call_plan.*,tbl_call_plan_type.* FROM tbl_call_plan LEFT JOIN tbl_call_plan_type ON tbl_call_plan_type.type_id=tbl_call_plan.call_plan_type WHERE tbl_call_plan.call_plan_checklist_id='".$stagerow->stage_detail_id."' AND tbl_call_plan.call_plan_flag_choose='stage'"); 
                                                                                
                                                                                 while($callplans = mysql_fetch_array($callplan)){


                                                                             ?>
                                                                             <div class="eachdivcontcoll">
                                                                              <div class="columnsforcalllpalan">
                                                                                
                                                                                  <?php echo $callplans['call_plan_date']; ?>
                                                                              </div>

                                                                              <div class="columnsforcalllpalan">
                                                                                  <?php echo $callplans['type_name']; ?>
                                                                              </div>

                                                                              <div class="columnsforcalllpalan">
                                                                                  <?php echo $callplans['call_plan_time']; ?>
                                                                              </div>

                                                                              <div class="columnsforcalllpalan">
                                                                                  <?php echo $callplans['call_plan_description']; ?>
                                                                              </div>

                                                                              <div class="columnsforcalllpalan">
                                                                                  <?php echo $callplans['call_plan_status']; ?>

                                                                              </div>
                                                                            </div>

                                                                            <?php } ?>
                                                                            
                                                                          </div>

                                                                        </div>




                                                                    




                                                        <?php } ?>

                                                  </div>
                                                </div>
                                                  </div>
                                                </section>








</div>










<style>
.callplanhed {
    background-color: #f6f7f9;
    color: #d77d26;
    font-weight: bold;
    border-top: 3px solid #f36f21;
    padding: 6px 15px;
    box-shadow: 3px 2px 11px 0px #595959;
    height: 34px;
    margin-bottom: 14px;
}

.eachdivcontcoll {
    background-color: #f6f7f9;
    margin: 4px 0px;
    padding: 5px 15px;
}
.columnsforcalllpalan {
    display: inline-block;
    width: 15%;
}
.statusclassforstage {

    float: right;
    font-size: 15px;

}

.dateclassforstage {

    float: right;
    font-size: 14px;
    margin-right: 12px;

}
    .widthadjuststageview {

        width: 50%;

    }
  .content {
    min-height: 0px;
    /*padding: 0px 16px;*/
    }
   .headtabnew {

    background-color: #f36f21;
    color: #fff;
    font-weight: bold;
    padding: 6px 15px;
    height: 34px;
    margin-top: 2px;
    border: 1px solid #7e7070;

}
.stagenamehighlate {
    border-bottom: 1px solid #f36f21;
    font-size: 19px;
    font-weight: bold;
    margin-bottom: 12px
}
.contentdivforstage {

    float: left;
    width: 100%;
    padding: 0px 0px;
    border-bottom: 1px solid #a59e9e;
    font-size: 15px;

}

.insertedstages {

    border: 1px solid #7e7070;
    min-height: 75px;
    padding: 4px 11px;
    vertical-align: baseline;

}
.eachstagedetailcont .form-group {

    /*background-color: #f6f7f9;
    color: #514d48;
    font-weight: bold;
    padding: 6px 15px;
    box-shadow: 3px 2px 11px 0px #595959;
    height: 34px;
    margin-bottom: 14px;
    border: 1px solid #f36f21;
*/
width: 49%;
display: inline-block;
}
.eachstagedetailcont label {
    width: 100%;
}
.checklisthistorystagesubmit .form-group {
    display: inline-block;
    width: 49%;
}

.checklisthistorystagesubmit .form-group input,.checklisthistorystagesubmit .form-group select {
    width: 100%;
}
.cutomiseformbuttons {

    width: 100% !important;

}

.cutomiseformbuttons input {

    width: 144px !important;

}
.roecontentstage {
    margin: 19px 0px;
}
.widthpopforviewstagedetails{
  width:77%;
}
.addcallplanforstages {

    border: 1px solid #f36f21;
    margin-bottom: 14px;

}
.headclanplanstyle {

    background-color: #f36f21;
    color: #fff;
    font-size: 20px;
    padding: 3px 14px;

}
.callplanhistoryformsubmit1 {

    padding: 16px;

}
.addcallplanforstages .form-group {

    width: 49%;
    display: inline-block;
    vertical-align: top;

}
.alssforaddcallplanstages{
  cursor: pointer;
}
.columnsforcalllpalan {
    display: inline-block;
    width: 19%;
    
}
.callplanhed {
    background-color: #f6f7f9;
    color: #d77d26;
    font-weight: bold;
    border-top: 3px solid #f36f21;
    padding: 6px 15px;
    box-shadow: 3px 2px 11px 0px #595959;
    height: 34px;
    margin-bottom: 14px;
}
.eachdivcontcoll {
    background-color: #f6f7f9;
    margin: 4px 0px;
    padding: 5px 15px;
}
.content {
    /*min-height: 60px;*/
    /*padding: 0px 16px;*/
    }
.divforleaddethead {

    background-color: #d77d26;
    color: #fff;
    padding: 6px 15px;
    
    font-weight: bold;

}
.leadhisnamehighlate {
    float: none;
    margin-top: 70px;
    font-size: 18px;
    border-bottom: 4px solid #f36f21;
    color: #575757;
    font-weight: bold;
    color: #d77d26;
    margin-bottom: 20px;
    padding: 7px 18px;
}

.stagenamehighlate {

    background-color: #595959;
    color: #fff;
    font-weight: bold;
    padding: 2px 18px;
    width: 100%;
    float: left;
    margin-bottom: 8px;

}
.eachstagedetailcont{
  float:left;
  width:100%;
}
.stagecxontaineach {

    float: left;
    width: 100%;
    border: 1px solid #777;
    margin-bottom: 10px;

}
#divforprint{
  float: left;

  width: 100%;

  background: #ecf0f5;
}
</style>



<script>

	$(document).ready(function(){
        $('body').on('change', '#complex', function(){
          var buildid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
          
          data: {buildid : buildid},
          success: function(data){
            $('#ddlFloorNo').html(data);
           
          },
         
        });
        });


         $('body').on('change', '#ddlFloorNo', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid},
          success: function(data){
            $('#ddlUnitNo').html(data);
           
          },
         
        });
        });

         var tablelead=$('.leadstagehistorystable').DataTable( {
            dom: 'Bfrtip',
            buttons: [
              'csv', 'excel', 'pdf', 'print'
            ],
            aaSorting: [[0, 'desc']],
            select: true,
            
        } );


      });

     $('body').on('click', '.alssforaddcallplanstages', function(){
          $(this).parent().parent().parent().find('.addcallplanforstages').toggle();
     });
  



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

function getstageinputfields(idforhtml,id){
  var stagevalue=id;
  
   $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/firstcontentstage.php"; ?>',
          
          data: {stagevalue : stagevalue},
          success: function(data){
            $(idforhtml).html(data);
           
          },
         
            });
}


function getstageinputforadd(id){
  var stagevalue=id;
  
   $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/firstcontentstage.php"; ?>',
          
          data: {stagevalue : stagevalue},
          success: function(data){
            $('#contentforaddstagemodal').html(data);
           
          },
         
            });
}


 function deletestage(id){
    var iAnswer = confirm("Are you sure you want to delete this Stage ?");
    if(iAnswer){
      $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/deletestage.php"; ?>',
          
          data: {id : id},
          success: function(data){
            location. reload(true);
           
          },
         
            });
      
    }
  }
  function nextstageonlickevent(){
    $('[name=txtstage]').val('').change();
  }

  $(function() {
        $('.historytime').timepicker();
      });


   $('body').on('submit', '.callplanhistoryformsubmit1', function(event){


            event.preventDefault();
            $('[name=submitaddhistory]').attr('disabled','');
           var dataform = $(this).serialize();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."callplan/ajaxcallplanhistoryubmit.php"; ?>',
          
          data: dataform,
          success: function(data){
            if(data){
              message = '<div class="alert alert-success">Successfully added your Callplan History</div>';
            }else{
              message = '<div class="alert alert-danger">Call plan cannot be added.</div>';
            }
           $('.errohistoryleadmessage').html(message);
           
           setTimeout(function() {location.reload();}, 2000);
          },
         
        });




        });
   $('body').on('click', '.editstagehistorynew', function(event){
    var stageid = $(this).attr('data-stageid');
    $('.editstageclass'+stageid).toggle();


   });

   function deleteType(Id){
    var iAnswer = confirm("Are you sure you want to delete?");
      if(iAnswer){

        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."callplan/ajaxdeletecallplan.php"; ?>',
          
          data: {callid:Id},
          success: function(data){
            
           setTimeout(function() {location.reload();}, 2000);
          },
         
        });
      }
    }

    
  
    function demoFromHTML() {




          
const doc = new jsPDF();
doc.addHTML( document.getElementById("divforprint"),function() {
    doc.save('Leaddetails.pdf');
});
            
                

}


</script>

<?php include('../footer.php'); ?>
