<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
$stagevalue = $_POST['stagevalue'];
$historyplanid = $_POST['planhisid'];


if($stagevalue!=null){
	if($stagevalue=='2'){ ?>
			<div class="form-group">
          <label for="txtstagelevel1">Promotion :</label>
            <select name="txtstagelevel1" >
              
                <option value="">
                           -- Select Stage --
                          </option>
                       <?php 
                       $Stagelevel1 = mysql_query("SELECT tbl_sub_category_lead_history.* FROM tbl_sub_category_lead_history WHERE tbl_sub_category_lead_history.his_main_cat_id='2'  AND his_sub_id NOT IN(SELECT s1_txtstagelevel1 FROM checklist_history_stage_details WHERE checklist_history_stage_details.lead_history_ids='".$historyplanid."' AND  checklist_history_stage_details.main_stage_id='".$stagevalue."' )  "); 

                       while($stagetl1 = mysql_fetch_array($Stagelevel1)){ ?>
    <option value="<?php echo $stagetl1['his_sub_id']; ?>"<?php //if($staget['his_cat_code']==$row['history_type']){echo "selected=selected";} ?>>
                            <?php echo $stagetl1['his_sub_code'].'-'.$stagetl1['his_sub_name']; ?>
                          </option>
                        <?php } ?>


            </select>
        </div>
	<?php }else if($stagevalue=='3'){ ?>

			<div class="form-group">
          		<label for="showshophousesalechat">Showing Shop House Sales Chat :</label>
            	<input type="text" name="showshophousesalechat" >
        	</div>
			<div class="form-group">
				<label>Showing Floor plan plot :</label>
            	<input type="text" name="showfloorplanplot"   >
        	</div>
			

        	<div class="form-group">
          		<label for="txtFBuilding">Showing Payment Option :</label>
            	<input type="text" name="showpaymentoption">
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
    <option value="<?php echo $obj11['l_cat_id']; ?>"<?php //if($staget['his_cat_code']==$row['history_type']){echo "selected=selected";} ?>>
                            <?php echo $obj11['l_cat_code'].'-'.$obj11['l_cat_name']; ?>
                          </option>
                        <?php } ?>


            </select>
        </div>


		<?php }else if($stagevalue=='4'){ ?>

			<div class="form-group">
          		<label for="findbudget4">Find out Budget?</label>
            	<input type="text" name="findbudget4" >
        	</div>
			<div class="form-group">
				<label>Required loan? And how many years?</label>
            	<input type="text" name="loan4"   >
        	</div>
			

        	<div class="form-group">
          		<label for="addfavrt4">Add favorites</label>
            	<input type="text" name="addfavrt4">
        	</div>

        	<div class="form-group">
          		<label for="budgetamnt4">Budget</label>
            	<input type="text" name="budgetamnt4">
        	</div>

        	<div class="form-group">
          		<label for="asset4">Asset</label>
            	<input type="text" name="asset4">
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
    <option value="<?php echo $rqnt11['l_cat_id']; ?>"<?php //if($staget['his_cat_code']==$row['history_type']){echo "selected=selected";} ?>>
                            <?php echo $rqnt11['l_cat_code'].'-'.$rqnt11['l_cat_name']; ?>
                          </option>
                        <?php } ?>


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


		<?php }else if($stagevalue=='5'){ ?>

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
            	<select>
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
            	<select>
            		<input type="text" name="releasereserved" >	
        	</div>

        	<div class="form-group">
          		<label for="reservedshophouse">Reserved Shop House </label>
            	<input type="text" name="reservedshophouse" placeholder="Type to search for items" >
        	</div>		
        	


		<?php }else if($stagevalue=='6'){ ?>

			<div class="form-group">
          		<label for="negotiatediscount">Negotiate(Discount %) </label>
            	<input type="text" name="negotiatediscount" >
        	</div>
			<div class="form-group">
				<label>1st Follow-up</label>
            	<input type="text" name="firstfollowup" >
            		
        	</div>
			
			

        	<div class="form-group">
          		<label for="secondfolllowup">2nd Follow-up </label>
            	<input type="text" name="secondfolllowup" placeholder="" >
        	</div>	

          <div class="form-group">
              <label for="txtnextcall">Next call </label>
              <input type="text" name="txtnextcall" placeholder="" >
          </div>

          <div class="form-group">
              <label for="txtnxtComment">Comment </label>
              <textarea name="txtnxtComment">
              </textarea>
          </div>	
        	


		<?php }else if($stagevalue=='7'){ ?>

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

		<?php }		
		



	}else{

			}







?>
