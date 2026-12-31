<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
if($_POST['leadhistoriid']==null){ ?>

				<?php echo 'Please Select a Lead Plan....'; ?>
			
			<?php

			}else{ ?>


				<?php $booking = mysql_query("SELECT tbl_checklist_history.*,tbl_add_unit.unit_no FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid WHERE tbl_checklist_history.checlist_his_id='".$_POST['leadhistoriid']."'");

			          $rows = mysql_fetch_array($booking);


			        ?>
			         
			         <div class="box-body leadbox">
			         	<div class="leadhisnamehighlate">
				         	<?php echo $rows['checklisthistory_name'].' ('.$rows['checklist_lead_id'].')'; ?>				         	
				      </div>
			         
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
			                }else{
			                	echo '<span class="label label-success">'.$rows['history_status'].'</span>';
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





			           <!--- Add call plan for main lead start--->

                                              <div class="box-body leadbox">
                                                   <div class="callplancontainer">
                                                            <div class="callplanhed">
                                                              Call Plans
                                                               
                                                            </div>
                                                              
                                                        <?php 

                                                            $callplan = mysql_query("SELECT tbl_call_plan.*,tbl_call_plan_type.* FROM tbl_call_plan LEFT JOIN tbl_call_plan_type ON tbl_call_plan_type.type_id=tbl_call_plan.call_plan_type WHERE tbl_call_plan.call_plan_checklist_id='".$_POST['leadhistoriid']."' AND tbl_call_plan.call_plan_flag_choose='lead_history'"); 
                                                              print_r($_rows);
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




                                                  <div id="containerforstagesdiv">
	                                                  <div class="divforleaddethead">
			                                              Lead Stages
			                                          </div>
			                                           <div class="box-body leadbox">

			                                           	<?php	
			                                           		$result = mysql_query("SELECT checklist_history_stage_details.*,tbl_main_category_lead_history.* FROM checklist_history_stage_details LEFT JOIN tbl_main_category_lead_history ON checklist_history_stage_details.main_stage_id=tbl_main_category_lead_history.his_cat_id WHERE checklist_history_stage_details.lead_history_ids='".$_POST['leadhistoriid']."'",$link);

       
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
	


		<?php	} ?>
<style>
  .dateclassforstage {
    float: right;
    font-size: 14px;
    margin-right: 12px;
}
.statusclassforstage {
    float: right;
    font-size: 15px;
}
<style>