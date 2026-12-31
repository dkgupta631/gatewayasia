<?php require_once __DIR__ . '/../php_compat.php'; 
/*
if($_SESSION['login_type']=="2")
{
include('../header_owner.php');
}
else if($_SESSION['login_type']=="1" || $_SESSION['login_type']=="5" )
{
include('../header.php');
}
else if($_SESSION['login_type']=="4")
{
  include('../header_ten.php');
}
else if($_SESSION['login_type']=="3")
{
  include('../header_emp.php');
}*/
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$_g_cmplx_qry="1=1";
if(!empty($_SESSION['login_type'])&&((int)$_SESSION['login_type']>5||(int)$_SESSION['login_type']==1)){
    if(!empty($_SESSION['building_id'])){
        $_g_cmplx_qry = "tbl_add_building_info.bldid =".$_SESSION['building_id'];
    }else{
        $_g_cmplx_qry = "tbl_add_building_info.bldid=0";
    }
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Bill'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['edit']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}
?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";

if(isset($_POST['updatebillinfo']))
{
      
     $count=gw_count($_POST['bill_detail_id']);
     $billingdetailid = $_POST['bill_detail_id'];
     $billtypeid=$_POST['txtbilltypeid'];
     $readingstart=$_POST['txtreadingstart'];
     $readingend=$_POST['txtreadingend'];
     $amount=$_POST['txtamount'];
     $outstanding=$_POST['txtoutstanding'];
      $billdate=$_POST['txtinvoicedate'];
      $billduedate=$_POST['txtbillduedate'];
      $billrefno= $_POST['txtbillreferno'];
      $billunitno= $_POST['txtbillunitno'];
      $billuserid= $_POST['txtbilluserid'];
      $billusertype= $_POST['txtbillusertype'];
      $billingid = $_POST['billingidnew'];

      $billtotalamt=$_POST['txtsubtotalbilltotalamt'];
      //$billtotaloustandingamt=$_POST['txttotaloutstanding'];
       $remarks=$_POST['remarks'];


//$insertbillsql = "INSERT INTO `tbl_bills`(`bill_reference_no`, `bill_date`, `bill_type`, `bill_unit_no`, `bill_renter_or_owner_id`, `bill_user_type`, `total_amount`, `bill_month`, `bill_year`, `bill_amount_paid`, `balance_to_pay`, `bill_status`,`remarks`) VALUES ('$billrefno','$billdate','','$billunitno','$billuserid','$billusertype','$billtotalamt','','','','','0','$remarks')";

 $insertbillsql = "UPDATE `tbl_bills` SET `bill_date`='".$billdate."',`total_amount`='".$billtotalamt."',`remarks`='".$remarks."' WHERE `bill_id`='".$billingid."'";
//print_r($insertbillsql);

$result=mysql_query($insertbillsql,$link); 

  for($i=0;gw_rel($i, '<', $count);$i++)
{

 //$insertbilldetailsql = "INSERT INTO `tbl_bill_details`(`bill_id`,`bill_type_id`, `bill_detail_type`, `bill_detail_start_reading`, `billdetail_end_reading`, `fare_amount`, `paid_fare_amount`, `balance_fare_amout`, `outstanding_fare_amount`, `bill_date`, `bill_due_date`) VALUES ('".$lastid."','$billtypeid[$i]','','$readingstart[$i]','$readingend[$i]','$amount[$i]','0','$amount[$i]','$outstanding[$i]','$billdate','$billduedate[$i]')";

  $insertbilldetailsql = "UPDATE `tbl_bill_details` SET `bill_detail_start_reading`='".$readingstart[$i]."',`fare_amount`='".$amount[$i]."',`bill_due_date`='".$billduedate[$i]."' WHERE `bill_detail_id`='".$billingdetailid[$i]."'";
//print_r($assetsql);
  
  $detailresult=mysql_query($insertbilldetailsql,$link); 

}
$url = WEB_URL . 'bill/bill_list.php?m=add';
  header("Location: $url");
}
  

?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Edit Bills</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Edit Bill</li>
  </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo $_data['delete_text'];?> !</h4>
      <?php echo $_data['delete_building_information'];?> </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>
      
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
         

        
        <br>
        <div id="billutilitylist">
         
<!---start--->      
        <?php 




                  $billid=$_GET['id'];

                $lastrowtoincrement = mysql_query("SELECT * FROM tbl_bills WHERE bill_id='".$billid."' LIMIT 1");

                  $rowsnew = mysql_fetch_array($lastrowtoincrement);

                 $invoiceno= $rowsnew['bill_reference_no'];

                      $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id  WHERE tbl_add_unit.uid='".$rowsnew['bill_unit_no']."' and $_g_cmplx_qry",$link);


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

  $activecontid = mysql_query("SELECT tbl_contract.* FROM tbl_contract WHERE tbl_contract.contract_entity_id='".$rowsnew['bill_unit_no']."' and tbl_contract.contract_status='1'");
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
      <input type="hidden" name="billingidnew" value="<?php echo $rowsnew['bill_id'] ;?>">
        <div class="box-body" style="background: white;">
               <h4 style="font-weight:600;">Proforma Invoice Generation:</h4>
 <label>

       <table class=" dt-responsive" width="87%">

            <tr>
              <td width="16%"><?php //echo  ?></td>
              <td width="14%">Proforma Invoice No  :</th>
              <!-- <th>Pay type</th> -->
              <td width="7%" style="color: red;"><input type="hidden" name="txtbillreferno" id="txtbillreferno" value="<?php echo $invoiceno;  ?>"><?php echo $invoiceno;  ?></td>
              <td width="5%"><?php //echo  ?></td>
              <td width="8%">Date :</td>
              <td width="38%"><input type="date" name="txtinvoicedate" id="txtinvoicedate" required="" value="<?php echo $rowsnew['bill_date'];?>"></td>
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


                  <table class="table table-bordered table-striped dt-responsive">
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
            

  $resultutility = mysql_query("SELECT tbl_bill_details.*,tbl_utility_master.* FROM tbl_bill_details LEFT JOIN tbl_utility_master ON tbl_bill_details.bill_type_id=tbl_utility_master.utility_master_id WHERE tbl_bill_details.bill_id='".$billid."'");

$sum=0;
       while($rowut = mysql_fetch_array($resultutility)){

   //$outstanding_query = mysql_query("SELECT * FROM tbl_bill_details where    bill_type_id='".$rowut['utility_master_id']."' ORDER BY bill_id DESC LIMIT 1");


 //echo  $no= $outrow['outstanding_fare_amount'];
        

             ?>
            
            <tr>
<td>
  <input type="hidden" name="bill_detail_id[]" value="<?php echo $rowut['bill_detail_id']; ?>">
  <input type="date" name="txtbillduedate[]" id="txtbillduedate" value="<?php echo $rowut['bill_due_date']; ?>" required=""></td>
 <!--<td><?php //echo $rowut['lead_ref_no']; ?></td>-->
 <td>
  <input type="hidden" name="txtbilltypeid[]" id="txtbilltypeid" value="<?php echo $rowut['utility_master_id']; ?>">
  <?php if($rowut['bill_detail_type']=='utility'){echo $rowut['utility_master_name'];}else{ echo $rowut['bill_detail_type']; } ?></td>
 <td><input type="text" name="txtreadingstart[]" id="txtreadingstart" value="<?php echo $rowut['bill_detail_start_reading']; ?>"></td>
 <td><input type="text" name="txtreadingend[]" id="txtreadingend" value="<?php echo $rowut['billdetail_end_reading']; ?>"></td>
 <td><input type="text" name="txtamount[]" id="txtamount" class="txtamount" required="" value="<?php echo $rowut['fare_amount']; ?>"></td>
  <input type="hidden" name="txtoutstanding[]" id="txtoutstanding" value="<?php echo $outrow['outstanding_fare_amount']; ?>"><?php  //echo $outrow['outstanding_fare_amount']; ?>
     <input type="hidden" value="<?php echo $outrow['bill_detail_type']; ?>" name="billdetailtype[]">          
            </tr>
          <?php   
      } 
?>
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
                         $outstanding_query = mysql_query("SELECT * FROM tbl_bills where bill_unit_no='".$rowsnew['bill_unit_no']."' AND bill_status='1' ORDER BY bill_id DESC LIMIT 1");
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

              <textarea class="form-control" name="remarks" id="remarks"><?php echo $rowsnew['remarks']; ?></textarea>

          </div>
      </div>
    </div> 
  </div>

         <input type="submit" name="updatebillinfo" class="btn btn-primary ouis ppp" value="Save Information"/>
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
  
</div>
</form>

<script>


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

<?php include('../footer.php'); ?>
