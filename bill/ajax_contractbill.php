<?php require_once __DIR__ . '/../php_compat.php'; 
include('../config.php');
session_start();

$_g_cmplx_qry="1=1";
if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
    if(!empty($_SESSION['building_id'])){
        $_g_cmplx_qry = "tbl_add_building_info.bldid =".$_SESSION['building_id'];
    }else{
        $_g_cmplx_qry = "tbl_add_building_info.bldid=0";
    }
}

if($_POST['unitid']!=''){
$billcountarr = mysql_query("SELECT COUNT(bill_id) AS billrowcount FROM tbl_bills where bill_status='0' AND bill_unit_no='".$_POST['unitid']."'");
$billcnt = mysql_fetch_array($billcountarr);




if($billcnt['billrowcount']=='0'){


$lastrowtoincrement = mysql_query("SELECT * FROM tbl_bills ORDER BY bill_id DESC LIMIT 1");

  $lastrow = mysql_fetch_array($lastrowtoincrement);

 $invoiceno= gw_num($lastrow['bill_id'])+1;

      $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id  WHERE tbl_add_unit.uid='".$_POST['unitid']."' and $_g_cmplx_qry",$link);


  $rows = mysql_fetch_array($result_all_unit_array);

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

  $activecontid = mysql_query("SELECT tbl_contract.* FROM tbl_contract WHERE tbl_contract.contract_entity_id='".$_POST['unitid']."' and tbl_contract.contract_status='1'");
         $activerowcont = mysql_fetch_array($activecontid);

$contractrentername= $activerowcont['contract_current_renter_or_owner'];
$contractownertype= $activerowcont['contract_current_o_or_r_type'];

if($contractownertype=="4")
{

 $activerenter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$contractrentername."'");
         $renterdetails = mysql_fetch_array($activerenter);
}

?>

<!-- Content Header (Page header) -->
<style>


/* Style the tab */
.tab {
  overflow: hidden;
  border: 1px solid #ccc;
  background-color: #0f1742;
}

/* Style the buttons inside the tab */
.tab button {
  background-color: inherit;
  float: left;
  border: none;
  outline: none;
  cursor: pointer;
  padding: 14px 16px;
  transition: 0.3s;
  font-size: 17px;
}

/* Change background color of buttons on hover */
.tab button:hover {
  background-color: #ddd;
}

/* Create an active/current tablink class */
.tab button.active {
  background-color: #ccc;
}

/* Style the tab content */
.tabcontent {
  display: none;
  padding: 6px 12px;
  border: 1px solid #ccc;
  border-top: none;
}
</style>

      
    <form action="" name="myform" id="myform" method="post">
    
        <div class="box-body" style="background: white;">
               <h4 style="font-weight:600;">Proforma Invoice Generation:</h4>
 <label>

       <table class=" dt-responsive" width="87%">

            <tr>
              <td width="16%"><?php //echo  ?></td>
              <td width="14%">Proforma Invoice No  :</th>
              <!-- <th>Pay type</th> -->
              <td width="7%" style="color: red;"><input type="hidden" name="txtbillreferno" id="txtbillreferno" value="<?php echo "#IN000".$invoiceno;  ?>"><?php echo "#IN000".' '.$invoiceno;  ?></td>
              <td width="5%"><?php //echo  ?></td>
              <td width="8%">Date :</td>
              <td width="38%"><input type="date" name="txtinvoicedate" id="txtinvoicedate" required=""></td>
            </tr>
</table>
         <h4 style="font-weight:600;">Unit Details:</h4>
    <div class="box box-info">
        <div class="box-body">
          <div class="form-group">
            <label>
              Complex :
            </label>
            <label>
              <?php echo $rows['name']; ?>
            </label>
          </div>
          <div class="form-group">
            <label>
              Sub Division :
            </label>
            <label>
              <?php echo $rows['floor_no']; ?>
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
           <div class="form-group">
            <label>
              Rent Price :
            </label>
            <label style="color: red;">
              <?php echo $activerowcont['contract_sale_amount_or_rent_per']; ?>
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

                  
                
                <!-- /.box-body -->
              </div>
              <br>
              <?php if($activerowcont['contract_id']!=null){  ?>

  <div class="box-body" style="background: white;">
          <h4 style="font-weight:600;">Billing Details:</h4>
    
     <input type="hidden" name="txtbillusertype" id="txtbillusertype" value="<?php echo $activerowcont['contract_current_o_or_r_type']; ?>">
<input type="hidden" name="txtbilluserid" id="txtbilluserid" value="<?php echo $activerowcont['contract_current_renter_or_owner']; ?>">       

<input type="hidden" name="txtbillunitno" id="txtbillunitno" value="<?php echo $_POST['unitid']; ?>">
<input type="hidden" name="txtbillcontractid" id="txtbillcontractid" value="<?php echo $activerowcont['contract_id']; ?>">
            
    <div class="box box-info">

        <div class="box-body">


                  <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              
              <th>Due Date</th>
              <!-- <th>Pay type</th> -->
              <th>Bill Type</th>
              <th>Reading Start</th>
              <th>Reading End</th>
              <th>Amount</th>
              
            
              
            </tr>
          </thead>
          <tbody>
            <?php
            

  $resultutility = mysql_query("SELECT tbl_utility_contract.*,tbl_utility_master.* FROM tbl_utility_contract LEFT JOIN tbl_utility_master ON tbl_utility_contract.utility_contract_master_id=tbl_utility_master.utility_master_id WHERE tbl_utility_contract.utility_contract_ids='".$activerowcont['contract_id']."'");

$sum=0;
       while($rowut = mysql_fetch_array($resultutility)){

   //$outstanding_query = mysql_query("SELECT * FROM tbl_bill_details where    bill_type_id='".$rowut['utility_master_id']."' ORDER BY bill_id DESC LIMIT 1");


 //echo  $no= $outrow['outstanding_fare_amount'];
        

             ?>
            
            <tr>
<td><input type="date" name="txtbillduedate[]" id="txtbillduedate" required=""></td>
 <!--<td><?php //echo $rowut['lead_ref_no']; ?></td>-->
 <td><input type="hidden" name="txtbilltypeid[]" id="txtbilltypeid" value="<?php echo $rowut['utility_master_id']; ?>"><?php echo $rowut['utility_master_name']; ?></td>
 <td><input type="text" name="txtreadingstart[]" id="txtreadingstart"></td>
 <td><input type="text" name="txtreadingend[]" id="txtreadingend"></td>
 <td><input type="text" name="txtamount[]" id="txtamount" class="txtamount" required=""></td>
  <input type="hidden" name="txtoutstanding[]" id="txtoutstanding" value="<?php echo $outrow['outstanding_fare_amount']; ?>"><?php  //echo $outrow['outstanding_fare_amount']; ?>
     <input type="hidden" value="utility" name="billdetailtype[]">          
            </tr>
          <?php   
      } 
$outstandingrent_query = mysql_query("SELECT * FROM tbl_bill_details where    bill_type_id='0' ORDER BY bill_id DESC LIMIT 1");
  $outrentrow = mysql_fetch_array($outstandingrent_query);

 //echo  $no= $outrow['outstanding_fare_amount'];
        //$sum+=$outrentrow['outstanding_fare_amount'];
      ?>
      <tr>
<td><input type="date" name="txtbillduedate[]" id="txtbillduedate" required=""></td>
<!--<td><?php //echo "Monthly"; ?></td>-->
<td><input type="hidden" name="txtbilltypeid[]" id="txtbilltypeid"><?php echo "Rent"; ?></td>
<td><input type="text" name="txtreadingstart[]" id="txtreadingstart"></td>
<td><input type="text" name="txtreadingend[]" id="txtreadingend"></td>
<td><input type="text" name="txtamount[]" id="txtamount" class="txtamount" required=""></td>
<input type="hidden" value="rent" name="billdetailtype[]"> 
  <?php  //echo $outrentrow['outstanding_fare_amount'];?>
               
            </tr>
               <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>Current Bill Total</td>
                <td><input type="text" name="txtbilltotalamt" id="txtbilltotalamt" readonly=""></td>
                <td >
                  </td>
               
            </tr>
            <?php 
                         $outstanding_query = mysql_query("SELECT * FROM tbl_bills where bill_unit_no='".$_POST['unitid']."' AND bill_status='1' ORDER BY bill_id DESC LIMIT 1");
                         $prebalancetopay=0;
                         $preadvanceamount=0;
            while($outrow = mysql_fetch_array($outstanding_query)){ 
              $prebalancetopay=$outrow['balance_to_pay'];
              $preadvanceamount=$outrow['amount_advance'];
            ?>
            <tr>
             <td>
             </td>
             <td>
             </td>
             <td>
             </td>
            <td>
             
                Pending amount(Previous bills)
            </td>
            <td style="color:red">
              <?php echo $outrow['balance_to_pay'] ?>
            </td>
            </tr>

            <tr>
             <td>
             </td>
             <td>
             </td>
             <td>
             </td>
            <td>
               Advance amount(Previous bills)
            </td>
            <td style="color:green">
              <?php echo $outrow['amount_advance'] ?>
            </td>
            </tr>
            <input type="hidden" name="billpreviouslinking" value="<?php echo $outrow['bill_id']; ?>">
          <?php } ?>
            <tr>

               
                  <td></td>
                  <td></td>
                  <td></td>
                  <td>Sub Total Amount</td>
                  <td><input type="text" name="txtsubtotalbilltotalamt" id="txtsubtotalbilltotalamt" readonly=""></td>
                  <td>
                    </td>
               
            </tr>
          
          </tbody>
        </table>
         <div class="form-group">
            <label>
              Remarks :
            </label>

              <textarea class="form-control" name="remarks" id="remarks"></textarea>

          </div>
      </div>
    </div> 
  </div>

         <input type="submit" name="submit" class="btn btn-primary ouis ppp" value="Save Information"/>
               <?php }
               else {
               ?>
<div class="box-body" style="background: white;">
    <h4 style="font-weight:600;">Billing Details:</h4>
              <div class="box box-info">
      <div class="box-header">
      </div>
 <span style="color: red;">No Current Active Contract</span>
          </div>

              </div>
               <?php
               } ?>
  

</form>

<script>
// we used jQuery 'keyup' to trigger the computation as the user type
$('.txtamount').keyup(function () {
 
    // initialize the sum (total price) to zero
   // alert("1");
    var sum = 0;
     
    // we use jQuery each() to loop through all the textbox with 'price' class
    // and compute the sum for each loop
    $('.txtamount').each(function() {
        sum += Number($(this).val());
    });
     
    // set the computed value to 'totalPrice' textbox
    $('#txtbilltotalamt').val(sum);
    var balancetopay='<?php echo $prebalancetopay;?>';
    var advnceamnt='<?php echo $preadvanceamount;?>';
    var subtotal = sum+Number(balancetopay)-Number(advnceamnt);
    $('#txtsubtotalbilltotalamt').val(subtotal);
     
});
</script>
        <script type="text/javascript">


     

              var tablelead=$('.laedlisttable').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );
        </script>
        <script>
$('#myform').submit(function() {
    var c = confirm("Please Confirm the invoice details ?");
    return c; //you can just return c because it will be true or false
});
</script>

<?php }else{ ?>

  <div>You have created an unpaid invoice. Please delete that to create a new one..</div>

<?php } 


}else{
  echo 'Please select a contract';
}

?>