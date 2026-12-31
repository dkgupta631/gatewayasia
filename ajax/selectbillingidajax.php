<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
if($_POST['billid']!=NULL){
		$billid=$_POST['billid'];
			$billinfo = mysql_query("SELECT tbl_bills.*,tbl_add_unit.* FROM tbl_bills LEFT JOIN tbl_add_unit ON tbl_bills.bill_unit_no = tbl_add_unit.uid WHERE tbl_bills.bill_id='".$billid."' ORDER BY reciept_no DESC",$link); 
			$rows = mysql_fetch_array($billinfo);
      $totalamount =$rows['total_amount'];
			$ownername= $rows['unit_owner_id'];
 			$ownertype= $rows['unit_owner_type'];
			if($ownertype=="2")
					{

					 $activeowner = mysql_query("SELECT tbl_add_owner.* FROM tbl_add_owner WHERE tbl_add_owner.ownid='".$ownername."'");
					         $ownerdetails = mysql_fetch_array($activeowner);
					}
					else
					{
					 $activedeveloper = mysql_query("SELECT tbl_add_admin.* FROM tbl_add_admin WHERE tbl_add_admin.aid='".$ownername."'");
					         $developerdetails = mysql_fetch_array($activedeveloper);
					}


			$activecontid = mysql_query("SELECT tbl_contract.* FROM tbl_contract WHERE tbl_contract.contract_entity_id='".$rows['uid']."' and tbl_contract.contract_status='1'");
			$activerowcont = mysql_fetch_array($activecontid);

			$contractrentername= $activerowcont['contract_current_renter_or_owner'];
			$contractownertype= $activerowcont['contract_current_o_or_r_type'];

			if($contractownertype=="4")
			{

			 $activerenter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$contractrentername."'");
			         $renterdetails = mysql_fetch_array($activerenter);
			}






			?>

			<div class="box-body" style="background: white;">
               <h4 style="font-weight:600;">General Details</h4>
               
               		<div class="box box-info">
        <div class="box-body">
         
          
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
              Unit Type  :
            </label>
            <label>
              <?php echo $rows['unit_booking_type']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Unit code :
            </label>
            <label>
              <?php echo $rows['unitcode']; ?>
            </label>
          </div>
          <?php if($activerowcont['contract_id']!=null){  
            ?>
            <div class="form-group">
            <label>
              Contract Ref.No :
            </label>
            <label>
              <?php echo $activerowcont['contreact_ref_no']; ?>
            </label>
          </div>
            <?php
            if($activerowcont['contract_type']=="rent"){
            if($ownertype=="2")
            {
              ?>
            
          <div class="form-group">
            <label>
              Owner Name :
            </label>
            <label>
              <?php echo $ownerdetails['o_name']; ?>
            </label>
          </div>
        <?php } 
        else{
          ?>
 <div class="form-group">
            <label>
              Owner Name :
            </label>
            <label>
              <?php echo $developerdetails['name']; ?>
            </label>
          </div>

          <?php

        }

         if($contractownertype=="4")
            {
              ?>
            
          <div class="form-group">
            <label>
              Renter Name :
            </label>
            <label>
              <?php echo $renterdetails['r_full_name']; ?>
            </label>
          </div>
           
        <?php } ?>
                
          <?php 
        }
        else
          {
                ?>
<div class="form-group">

            <label>
              Owner Name :
            </label>
            <label>
              <?php echo $ownerdetails['o_name']; ?>
            </label>
          </div>
                <?php

               }
              }?>
          </div>

              </div>


            </div>





            <div class="box-body" style="background: white;">
			          <h4 style="font-weight:600;">Invoice Details:</h4>
			    
			     
			            
			    <div class="box box-info">

			        <div class="box-body">


			         <table class="table sakotable table-bordered table-striped dt-responsive">
			          <thead>
			            <tr>
			              
			              
			              <!-- <th>Pay type</th> -->
			              <th>Bill Type</th>
			              <th>Amount</th>
			              
			            
			              
			            </tr>
			          </thead>
			          <tbody>
			            <?php
			            

			  $resultallamounts = mysql_query("SELECT tbl_bill_details.*,tbl_utility_master.* FROM tbl_bill_details LEFT JOIN tbl_utility_master ON tbl_bill_details.bill_type_id=tbl_utility_master.utility_master_id WHERE tbl_bill_details.bill_id='".$billid."'");

			$sum=0;
			       while($rowut = mysql_fetch_array($resultallamounts)){

			        
			 //echo  $no= $outrow['outstanding_fare_amount'];
			        
			       	$sum= gw_num($sum) + gw_num($rowut['fare_amount']);

			             ?>
			            
			            <tr>
			
			 <!--<td><?php //echo $rowut['lead_ref_no']; ?></td>-->
			 <tr>
			 <td><?php if($rowut['bill_type_id']=='0'){echo 'Rent';}else{ echo $rowut['utility_master_name']; }?></td>
			 <td><?php echo $rowut['fare_amount']; ?></td>
			  
			               
			            </tr>
			          <?php   
			      }  ?>
			
			    <tr>
			    	<td>
			    		Total Amount
			    	</td>
			    	<td>
			    		<?php echo $sum; ?>
			    	</td>
			    </tr>       
			            
			          </tbody>
			        </table>
			         
			      </div>
			    </div> 
			  </div>
			  
			  
			  
			  
			  
			<div class="box-body" style="background: white;">
			    <h4 style="font-weight:600;">Payment details</h4>
			    
			 	    <div class="box box-info">

			        <div class="box-body">
			            <form method="post" name="submitpaydetails" enctype="multipart/form-data">
			                 <input name="billids" type="hidden" value="<?php echo $_POST['billid']; ?>" >

                        <div class="col-lg-12 col-xs-7">
                              <label>
                                Reciept No
                              </label>
                                <input type="hidden" name="recieptid" value="<?php echo '#RC000'.$rows['bill_id']; ?>" >
                                <?php echo '#RC000'.$rows['bill_id']; ?>
                             </div>


			                <div class="col-lg-3 col-xs-7">
                              <label>
                                Date
                              </label>
                    
                              <input type="text" name="paymentdate" id="paydate" required="">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Currency
                              </label>
                    
                              <select name="amountcurrency" class="form-control" required="">
                                <option value="USD">
                                  USD
                                </option>
                              </select>
                             </div>


                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Amount Paid
                              </label>
                    
                              <input type="text" class="billamounttxppaid" name="amountpaid" required="">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Balance to Pay
                              </label>
                    
                              <input type="text" name="balancetopay" required="">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Advance Amount
                              </label>
                    
                              <input type="text" name="advanceamount" required="">
                             </div>
                             
                            
                             
                              <div class="col-lg-3 col-xs-7" >
                              <label>
                               Paid By
                              </label>
                    
                              <select name="paidbytype" class="form-control" required="">
                                <option value=""> Select </option>
                                  <option value="2">
                                      Owner
                                  </option>
                                 
                                 
                                    <option value="4">
                                      Renter
                                  </option>
                                  
                                 
                                  <option value="0">
                                      Others
                                  </option>
                              </select>
                              
                              
                             </div>
                             
                             
                             <div  class="col-lg-3 col-xs-7 ownerrenter">
                              <label>
                               Select
                              </label>
                    
                              <select  name="paidbyid" class="form-control ownerrenterinput">
                                    
                              </select>
                              
                              
                             </div>
                             
                              <div  class="col-lg-3 col-xs-7 others">
                              <label>
                                Name
                              </label>
                    
                              <input class="othersinput"  type="text" name="paidname">
                             </div>
                             
                             <div class="col-lg-3 col-xs-7 others">
                              <label>
                                Phone
                              </label>
                    
                              <input class="othersinput" type="text" name="paidphone">
                             </div>
                             
                             <div  class="col-lg-3 col-xs-7 others">
                              <label>
                                Email
                              </label>
                    
                              <input class="othersinput" type="text" name="paidemail">
                             </div>
                             
                             <div class="col-lg-12 col-xs-7">
                              <label >
                                Payment Method
                              </label>
                              <div class="radio">
                                <label style="line-height: 3;">
                                  <input value="cash" type="radio" name="paidmethod" required="">
                                cash</label>
                              </div>
                              <div class="radio">
                                <label style="line-height: 3;">
                                <input value="cheque" type="radio" name="paidmethod" required="">Cheque
                                </label>
                              </div>
                             </div>
                             <div class="chequediv">
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Cheque No
                              </label>
                    
                              <input type="text" name="chequeno" class="checknoinput">
                             </div>

                              <div class="col-lg-3 col-xs-7">
                              <label>
                                Cheque Date
                              </label>
                    
                              <input type="text" class="checknoinput" id="chequedate" name="chequedate" id="checkdates">
                             </div>

                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Bank Name
                              </label>
                    
                              <input type="text" class="checknoinput" name="bankname" id="bankname">
                             </div>

                           </div>



                             
                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Document
                              </label>
                    
                              <input id="filewidthnn" type="file" name="uploaded_file">
                             </div>

                             <div class="col-lg-3 col-xs-7">
                              <label>
                                Remark
                              </label>
                    
                              <textarea name="payremark">
                              </textarea>
                             </div>
                             
                              <div class="col-lg-3 col-xs-7">
                             <label></label>
                    
                              <input class="paybtncust" type="submit" name="paybill" value="Pay">
                             </div>
                             
                   </form>          
                             
			        </div>
			    </div>
			</div>
			  
 				

		
<?php }else{ ?>

   <div class="col-md-12" style="background: white;">
   		Please Select a Bill...
   </div>

<?php }

?>

<script>
      var pickerdateforpik = new Pikaday(
    {
        numberOfMonths: 2,
        field: document.getElementById('paydate'),
        format: 'DD/MM/YYYY',
        toString(date, format) {
            // you should do formatting based on the passed format,
            // but we will just return 'D/M/YYYY' for simplicity
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            formattedDate = [
            day < 10 ? '0' + day : day
            ,month < 10 ? '0' + month : month,
            year
           
          ].join('/');
            return formattedDate;
        },
        
    }
        //yearRange: [2000,2020]
    );

      var pickerdateforpiks = new Pikaday(
    {
        numberOfMonths: 2,
        field: document.getElementById('chequedate'),
        format: 'DD/MM/YYYY',
        toString(date, format) {
            // you should do formatting based on the passed format,
            // but we will just return 'D/M/YYYY' for simplicity
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            formattedDate = [
            day < 10 ? '0' + day : day
            ,month < 10 ? '0' + month : month,
            year
           
          ].join('/');
            return formattedDate;
        },
        
    }
        //yearRange: [2000,2020]
    );


       $(document).ready(function() {

         $('body').on('change', '[name=paidbytype]', function(event){
            var paytype=$(this).val();
            if(paytype=='0'){
              $('.ownerrenter').hide();
              $('.ownerrenterinput').removeAttr('required');
              $('.others').show();
              $('.othersinput').attrttr('required','');

            }else if(paytype=='2'){
              $('.ownerrenter').show();
              $('.ownerrenterinput').attr('required','');
              $('.others').hide();
              $('.othersinput').removeAttr('required');
            }else if(paytype=='4'){
              $('.ownerrenter').show();
              $('.ownerrenterinput').attr('required','');
              $('.others').hide();
              $('.othersinput').removeAttr('required');
            }
         });


         $('body').on('click', '[name=paidmethod]', function(event){

            if ($(this).prop("checked")) {
              var paymethod = $(this).val();
            }
            if(paymethod=='cash'){
                $('.chequediv').hide();
                $('.checknoinput').removeAttr('required');
            }else if(paymethod=='cheque'){
                $('.chequediv').show();
                $('.checknoinput').attr('required','');
            }

         });

         $('body').on('change', '[name=paidbytype]', function(){
          var customertype = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/changeownerrenterdev.php"; ?>',
          
          data: {customertype : customertype},
          success: function(data){
            $('[name=paidbyid]').html(data);
           
          },
         
        });
        });


         $('.billamounttxppaid').keyup(function () {
 
    // initialize the sum (total price) to zero
   // alert("1");
    var paidamnt = Number($(this).val());
    var billamounts=Number('<?php echo $totalamount; ?>');
    // we use jQuery each() to loop through all the textbox with 'price' class
    // and compute the sum for each loop
    
    var balancetopay = '0';
    var advnceamnt = '0';
    if(paidamnt<billamounts) {
      
      balancetopay = Number(billamounts)-Number(paidamnt);
      advnceamnt='0';
      $('[name=balancetopay]').val(balancetopay);
      $('[name=advanceamount]').val('0');
    }else{
      advnceamnt = Number(paidamnt)-Number(billamounts);
      balancetopay='0';
      $('[name=advanceamount]').val(advnceamnt);
      $('[name=balancetopay]').val('0');

    }
    // set the computed value to 'totalPrice' textbox
    
   // $('[name=balancetopay]').val(balancetopay);
    // $('[name=advanceamount]').val(advnceamnt);
});



       });
</script>