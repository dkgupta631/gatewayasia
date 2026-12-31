<?php require_once __DIR__ . '/../php_compat.php';
include('../config.php');
if($_POST['billid']!=NULL){
		$billid=$_POST['billid'];
			$billinfo = mysql_query("SELECT tbl_contract.*,tbl_add_unit.* FROM tbl_contract LEFT JOIN tbl_add_unit ON tbl_contract.contract_entity_id = tbl_add_unit.uid WHERE tbl_contract.contract_id='".$billid."'",$link); 
			$rows = mysql_fetch_array($billinfo);
      $totalamount =$rows['contract_deposit'];
			$ownername= $rows['contract_current_renter_or_owner'];
 			$ownertype= $rows['contract_current_o_or_r_type'];
			if($ownertype=="2")
					{

					 $activeowner = mysql_query("SELECT tbl_add_owner.* FROM tbl_add_owner WHERE tbl_add_owner.ownid='".$ownername."'");
					         $ownerdetails = mysql_fetch_array($activeowner);
					}
					elseif($ownertype=="1")
					{
					 $activedeveloper = mysql_query("SELECT tbl_add_admin.* FROM tbl_add_admin WHERE tbl_add_admin.aid='".$ownername."'");
					         $developerdetails = mysql_fetch_array($activedeveloper);
					}elseif($ownertype=="4")
			{

			 $activerenter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$ownername."'");
			         $renterdetails = mysql_fetch_array($activerenter);
			}






			?>

			<div class="box-body" style="background: white;">
               <h4 style="font-weight:600;">Contract Details</h4>
               
               		<div class="box box-info">
        <div class="box-body">
         
          <div class="form-group">
            <label>
              contract Id
            </label>
            <label>
              <?php echo $rows['contreact_ref_no']; ?>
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
              Unit code :
            </label>
            <label>
              <?php echo $rows['unitcode']; ?>
            </label>
          </div>

                     
          <div class="form-group">
            <label>
              Issued to :
            </label>
            <label>

              <?php

              if($ownertype=="2")
                {

                    echo $ownerdetails['o_name']; 

                }elseif($ownertype=="1")
                {

                     echo $developerdetails['name']; 
            

                }elseif($ownertype=="4")
                {

                     echo $renterdetails['r_full_name']; 

                }

               ?>
            </label>
          </div>

          <div class="form-group">
            <label>
              Deposit Amount :
            </label>
            <label>
              <?php echo $rows['contract_deposit']; ?>
            </label>
          </div>
        
          
        

        

         
                
          

                
          </div>

              </div>


            </div>

   
			  
			  
			  
			  
			<div class="box-body" style="background: white;">
			    <h4 style="font-weight:600;">Add New Payment</h4>
			    
			 	    <div class="box box-info">

			        <div class="box-body">
			            <form method="post" name="submitpaydetails" enctype="multipart/form-data">
			                 <input name="contractid" type="hidden" value="<?php echo $billid; ?>" >
                       <input name="issuedtype" type="hidden" value="<?php echo $ownertype; ?>" >
                       <input name="issuedid" type="hidden" value="<?php echo $ownername; ?>" >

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
			  
 			


      <div class="box-body" style="background: white;">
          <h4 style="font-weight:600;">Previous Reciepts</h4>
          
            <div class="box box-info">

              <div class="box-body">



                  <table class="table newtablefordeposit table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>Reciept No</th>
              <th>Contract No</th>
              <th>Unit</th>
              <th>Paid By</th>
              <th>Amount Paid</th>
              <th>Date</th>
               <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
        $resultb = mysql_query("SELECT contract_deposit.*,tbl_add_unit.*,tbl_contract.* FROM contract_deposit LEFT JOIN tbl_contract ON contract_deposit.deposit_bill_contract_id = tbl_contract.contract_id LEFT JOIN tbl_add_unit ON tbl_contract.contract_entity_id = tbl_add_unit.uid  ORDER BY contract_deposit.deposit_bill_reciept_no DESC",$link);
        while($rowb = mysql_fetch_array($resultb)){ ?>
            <tr>
              <td><?php echo $rowb['deposit_bill_reciept_no']; ?></td>
               <td><?php echo $rowb['contreact_ref_no']; ?></td>
              <td><a href="<?php echo WEB_URL.'/unit/viewunit.php?id='.$rowb['uid']; ?>"><?php echo $rowb['unit_no']; ?></a></td>
              <td>
                <?php if($rowb['deposit_bill_paid_by_type']=='0'){
                  $payeename = $rowb['deposit_bill_paid_by_name'];
                }elseif($rowb['deposit_bill_paid_by_type']=='2'){
                  $activeowner = mysql_query("SELECT tbl_add_owner.* FROM tbl_add_owner WHERE tbl_add_owner.ownid='".$rowb['deposit_bill_paid_by_id']."'");
                   $ownerdetails = mysql_fetch_array($activeowner);
                   $payeename = $ownerdetails['o_name'];
                }elseif($rowb['deposit_bill_paid_by_type']=='4'){
                     $activedeveloper = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$rowb['deposit_bill_paid_by_id']."'");
                   $developerdetails = mysql_fetch_array($activedeveloper);
                   $payeename = $ownerdetails['r_full_name'];
                } 

                    echo $payeename;
                ?>

              </td>
              <td><?php echo $rowb['deposit_bill_amount_paid']; ?></td>
              
              <td><?php 

              $date = $rowb['deposit_bill_paid_date'];
              $sec = gw_strtotime($date); 
  
        // convert seconds into a specific format 
                $date = gw_date("d/m/Y", $sec); 
           echo $date; ?></td>
             <td>
              <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL;?>contractdeposit/view_deposit_reciept.php?id=<?php echo $rowb['deposit_bill_id']; ?>" data-original-title="<?php echo 'View reciept'; ?>"><i class="fa fa-eye"></i>View Reciept</a> 
               
                <a class="btn btn-danger" data-toggle="tooltip" onClick="deleteBill(<?php echo $rowb['deposit_bill_id']; ?>);" href="javascript:;" data-original-title="<?php echo 'Delete';?>"><i class="fa fa-trash-o"></i></a>
               </td>
            </tr>
            <?php } mysql_close($link); ?>
          </tbody>
        </table>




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

        $('.newtablefordeposit').DataTable( {
            dom: 'Bfrtip',
            buttons: [
              'csv', 'excel', 'pdf', 'print'
            ],
            aaSorting: [[0, 'desc']],
            select: true
        } );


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


function deleteBill(Id){
    var iAnswer = confirm("Are you sure you want to delete this reciept ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>contractdeposit/deposit_payment.php?id=' + Id;
  }
  }



</script>