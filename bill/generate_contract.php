<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include('../utility/common.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_rented.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
} ?>

<!-- Content Header (Page header) -->

			<section class="content-header">
			  
			  <ol class="breadcrumb">
			    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
			    <li class="active"><?php echo 'View Bill';?></li>
			   
			  </ol>
			</section>
			<!-- Main content -->

			<div align="right" style="margin-bottom:1%;"> 
			    			<a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>bill/bill_list.php" data-original-title="<?php echo $_data['back_text'];?>">
			    				<i class="fa fa-reply"></i>
			    			</a> 
			</div>



<?php  
				if(isset($_GET['id']) && $_GET['id'] != '')
				{
					$result = mysql_query("SELECT a.*,b.* FROM tbl_bills a left join tbl_add_unit b on b.uid = a.bill_unit_no where a.bill_id='".$_GET["id"]."'",$link);


				  while($row = mysql_fetch_array($result)){ ?>


			<div class="fullbodycontainer">
				
				<section class="content contractnewclass">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title"><?php echo 'Bill Details';?>

				    		

				    		</h4>
							<div class="box box-info">
								<div class="insiderows">
									<div class="col-xs-4 form-group">
					            		<label>Invoice No :</label>
					           			<?php echo $row['bill_reference_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Unit :</label>
					           			<?php echo $row['unit_no'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Date :</label>
					           			<?php echo $row['bill_date'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Bill Status :</label>
					           			<?php if($row['bill_status']=='0'){echo '<span class="label label-danger">Not Paid</span>';}else{echo '<span class="label label-success">Paid</span>';} ?> 
					        		</div>

					        		

				        		</div>



							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title"><?php echo 'Billings';?>

				    		

				    		</h4>
							<div class="box box-info">
								<div class="insiderows">

									<table>
										<tbody>
											<tr>
												<th>
													No
												</th>
												<th>
													Item
												</th>
												<th>
													Amount
												</th>
											</tr>
										</tbody>

								</div>
							</div>
						</div>
					</div>
				</section>

					

		</div>

<?php } } ?>











<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>


<script>


	// For Adding and Deleting New Row start -----------------------------------------------------------
$(document).ready(function()
{  
    $("#createrowutil").click(function()
    {  
        var html  = "";
       html+='<div class="rowsforutilitymanagement"><div class="col-xs-3 form-group"><span class="floatinputcheck"><input type="checkbox" name="record[]"></span><select class="floatinputselect" name="utility_contract_master_id[]" required=""><option value="">     			Select</option>';						           		

		<?php 
		$utility = mysql_query("SELECT tbl_utility_master.* FROM tbl_utility_master",$link);
								           				 						           				
		while($utilitycrow=mysql_fetch_object($utility))
															{ ?>
		html+='<option value="<?php echo $utilitycrow->utility_master_id;?>"><?php echo $utilitycrow->utility_master_name;?></option>';
		<?php }  ?>


		html+='</select>	</div><div class="col-xs-3 form-group"><input type="text" name="utility_contract_index_meter_reading[]"></div><div class="col-xs-3 form-group"><input type="text" name="utility_contract_amount_per_unit[]"></div><div class="col-xs-3 form-group"><select name="utility_contract_pay_period[]"><option value="">Select</option>';

		<?php 
			$billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle",$link);
								           				 						           				
		while($billingcrow=mysql_fetch_object($billingcycle))
		{ ?>
		html+='	<option value="<?php echo $billingcrow->tbl_billing_id;?>"><?php echo $billingcrow->tbl_billing_name;?></option>';
	<?php }  ?>
		html+='</select></div></div>';
       
        $("#insiderowsinsertdiv").append(html);
    });
 
    // Find and remove selected table rows
    $("#delete-row").click(function()
    {
        var row_count         = $("#insiderowsinsertdiv").find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
            $("#insiderowsinsertdiv").find('input[name="record[]"]').each(function()
            {
                if($(this).is(":checked"))
                {
                    $(this).parents("#insiderowsinsertdiv .rowsforutilitymanagement").remove();
                }
            });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }
    }); 
}); 
// For Adding and Deleting New Row close ----------------------------------------------------------->

	$('body').on('change', '[name=customer_type]', function(){
          var customertype = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/changeownerrenterdev.php"; ?>',
          
          data: {customertype : customertype},
          success: function(data){
            $('[name=owner_or_renter]').html(data);
           
          },
         
        });
        });

	$('body').on('change', '[name=contract_type]', function(){
          var contracttype = $(this).val();
          if(contracttype==''){

          }else if(contracttype=='rent'){
          	$('.sale').show();
          	$('.inputrequired').attr('required','');
          }else if(contracttype=='sale'){
          	$('.sale').hide();
          	$('.inputrequired').removeAttr('required');
          }
        });

</script>




<script type="text/javascript">
$(document).ready(function(){
    $('#txtbuilding').on('change',function(){
        var buildID = $(this).val();
        if(buildID){
            $.ajax({
                type:'POST',
                url:'<?php echo WEB_URL; ?>rent_contract/ajaxData.php',
                data:'buildingid='+buildID,
                success:function(html){
                    $('#txtfloor').html(html);
                    $('#txtunit').html('<option value="">Select Floor first</option>'); 
                }
            }); 
        }else{
            $('#txtfloor').html('<option value="">Select Building first</option>');
            $('#txtunit').html('<option value="">Select Floor first</option>'); 
        }
    });
    
    $('#txtfloor').on('change',function(){
        var floorID = $(this).val();
        if(floorID){
            $.ajax({
                type:'POST',
                url:'<?php echo WEB_URL; ?>rent_contract/ajaxData.php',
                data:'floor_id='+floorID,
                success:function(html){
                    $('#txtunit').html(html);
                }
            }); 
        }else{
            $('#txtunit').html('<option value="">Select state Floor</option>'); 
        }
    });
});
</script>
<script>
 
function getbuilding(owner)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
                      url:'<?php echo WEB_URL; ?>rent_contract/ajaxgetbuilding.php?ownerid='+owner,
                    success: function(data){
                        //alert(data);
                        $('#txtbuilding').html(data);

                },
});
            }	
			function getfloor(building)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
					 url:'<?php echo WEB_URL; ?>rent_contract/ajaxgetfloor.php?buildid='+building,
                   //  url: 'ajaxgetfloor.php?buildid='+building,
                    success: function(data){
                        //alert(data);
                        $('#txtfloor').html(data);

                },
});
            }	
			function getunits(floorno)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
                     url: 'ajaxgetunits.php?floorid='+floorno,
                    success: function(data){
                        //alert(data);
                        $('#txtunit').html(data);

                },
});
            }	
			
$('.add_new2').click(function(){
   var row = $(this).closest('tr').clone();
   row.find('input').val('');
   if ($('.add_new2').length<10){
   $(this).closest('tr').after(row);
   $('input[type="button"]', row).removeClass('add_new').addClass('RemoveRow').val('Remove item');
}
else {
  alert('maximum limit is 10');
}
});

$('table').on('click', '.RemoveRow', function(){
  $(this).closest('tr').remove();
});
  </script>







  
<?php include('../footer.php'); ?>
