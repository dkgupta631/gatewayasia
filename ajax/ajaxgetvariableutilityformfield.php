<?php require_once __DIR__ . '/../php_compat.php';
	session_start();
	include("../config.php");
	if(isset($_SESSION['objLogin']) && isset($_POST['unitid'])){ ?>

		        <div class="form-group">
                            <label for="utility"><?php echo 'Invoice';?> <span style="color:red;">*</span> :</label>
                             <select name="invoiceids" class="form-control invoicesearchselect" required >
                                 <option value="">
                                     --Select Invoice--
                                 </option>
                                 <?php 
                                 
                                    $result_invoice = mysql_query("SELECT * from tbl_bills where  tbl_bills.bill_unit_no='".(int)$_POST['unitid']."' AND tbl_bills.bill_status='unpaid'",$link);
				    
					
					while($row_invo = mysql_fetch_array($result_invoice)){  ?>
                                 
                                 ?>
                              <option value="<?= $row_invo['bill_id'] ?>">
                                  <?= $row_invo['bill_reference_no'] ?>
                              </option>   
                                 
                    <?php } ?>
                                 
                             </select> 
                            
                </div>
                <div class="form-group" id="invoicedatespan">
                    
                </div>
                
		<?php		$result_utility = mysql_query("SELECT tbl_unit_utility.*,tbl_utility_master.utility_master_name from tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_unit_utility.utility_mastr_id = tbl_utility_master.utility_master_id where  utility_unit_primary_id='".(int)$_POST['unitid']."' AND unit_u_fixed_flag='0'",$link);
				    if(mysql_num_rows($result_utility)>0){
					
					while($row_emp = mysql_fetch_array($result_utility)){  ?>
					
					   <div class="utilityvseprow">
					
					    <div class="col-md-2">
                            <label for="utility"><?php echo 'Utility';?> <span style="color:red;">*</span> :</label>
                            <input type="hidden" name="utility[]" value="<?php echo $row_emp['utility_mastr_id']; ?>">
                            <input name="unit_utility_id[]" value="<?php echo $row_emp['unit_utility_id']; ?>" type="hidden" >
                            <input class="form-control" type="text" value="<?= $row_emp['utility_master_name'] ?>" readonly >  
                            
                          </div>
                
                
                          <div class="col-md-2">
                            <label for="meterno">Meter NO <span style="color:red;">*</span> :</label>
                            <input value="<?= $row_emp['unit_u_meter_no'] ?>" type="text" name="meterno[]" id="meterno" class="form-control" required="required" readonly="" />
                          </div>
                          <div class="col-md-2">
                            <label for="amountperutility"> Amount per unit <span style="color:red;">*</span> :</label>
                            <input value="<?= $row_emp['unit_u_amount_per_unit'] ?>" type="text" name="amountperutility[]"  id="" class="form-control amountperutility" required="required" readonly="" />
                          </div>
                          <div class="col-md-2">
                            <label for="startreading">Start Reading <span style="color:red;">*</span> :</label>
                            <input value="" type="text" name="startreading[]"  id="" class="form-control startreading" required="required" />
                          </div>
                          <div class="col-md-2">
                            <label for="endreading">End Reading <span style="color:red;">*</span> :</label>
                            <input value="" type="text" name="endreading[]"  id="" class="form-control endreading" required="required" />
                          </div>
                         
                         
                          <div class="col-md-2">
                            <label for="unitconsumed">Unit Consumed <span style="color:red;">*</span> :</label>
                            <input value="0" type="text" name="unitconsumed[]" id="" class="form-control unitconsumed" required="required" readonly="" />
                          </div>
                          
                          <div class="col-md-2">
                            <label for="chkRStaus">Reading Date</label>
                            
                            <input value="" type="text" name="readingdate[]"  id="readingdate" class="form-control datepicker" />
                          </div>
                          
                           <div class="col-md-2">
                            <label for="chkRStaus">From Date</label>
                            
                            <input value="" type="text" name="fromdate[]"  id="fromdate" class="form-control datepicker" />
                          </div>  
                
                          <div class="col-md-2">
                            <label for="chkRStaus">To Date</label>
                            
                            <input value="" type="text" name="todate[]" value="" id="todate" class="form-control datepicker" />
                          </div>  
                
                          <div class="col-md-2">
                            <label for="chkRStaus">Amount</label>
                            
                            <input value="0" type="text" name="amount[]" value="" id="" class="form-control amount" readonly="" />
                          </div>  
                          
                          <span class="pull-right classfordeletebtnnew">
                              <button type="button" class="btn btn-danger deletebtnevents">Delete</button>
                          </span>
                			
                	</div>		
                			
                            
                           
                          
					
					
					
						
					<?php

					}
					
					?>
					
					<div class="form-group buttonrightclass">
                            <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="Add Information"/>
                          </div>
                        
                        <input type="hidden" value="0" name="hdn"/>
                        
                        	<?php

					}else{
					
					?>
					
					    <div class="utilityvseprow">
					
					        <div class="col-md-6">
					            No variable utilities found for the unit....
					        </div>
					        
					   </div>
					
					
						<?php

					}
					
					?>
                        
<?php                
			


		}
			
?>

<script>
      
        $( ".datepicker" ).datepicker();
        $( ".invoicesearchselect" ).select2();
</script>
