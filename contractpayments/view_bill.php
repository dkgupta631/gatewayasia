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
include('../config.php');
session_start();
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
$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract Payments'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['view']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}
?>
<?php



function number_to_words($num)
{ 
$ones = array( 
1 => "one", 
2 => "two", 
3 => "three", 
4 => "four", 
5 => "five", 
6 => "six", 
7 => "seven", 
8 => "eight", 
9 => "nine", 
10 => "ten", 
11 => "eleven", 
12 => "twelve", 
13 => "thirteen", 
14 => "fourteen", 
15 => "fifteen", 
16 => "sixteen", 
17 => "seventeen", 
18 => "eighteen", 
19 => "nineteen" 
); 
$tens = array( 
1 => "ten",
2 => "twenty", 
3 => "thirty", 
4 => "forty", 
5 => "fifty", 
6 => "sixty", 
7 => "seventy", 
8 => "eighty", 
9 => "ninety" 
); 
$hundreds = array( 
"hundred", 
"thousand", 
"million", 
"billion", 
"trillion", 
"quadrillion" 
); //limit t quadrillion 
$num = gw_number_format($num,2,".",","); 
$num_arr = gw_explode(".",$num); 
$wholenum = $num_arr[0]; 
$decnum = $num_arr[1]; 
$whole_arr = gw_array_reverse(gw_explode(",",$wholenum)); 
krsort($whole_arr); 
$rettxt = ""; 
foreach($whole_arr as $key => $i){ 
if(gw_num($i) < 20){ 
$rettxt .= $ones[$i]; 
}elseif(gw_num($i) < 100){ 
$rettxt .= $tens[gw_substr($i,0,1)]; 
$rettxt .= " ".$ones[gw_substr($i,1,1)]; 
}else{ 
$rettxt .= $ones[gw_substr($i,0,1)]." ".$hundreds[0]; 
$rettxt .= " ".$tens[gw_substr($i,1,1)]; 
$rettxt .= " ".$ones[gw_substr($i,2,1)]; 
} 
if(gw_num($key) > 0){ 
$rettxt .= " ".$hundreds[$key]." "; 
} 
} 
if(gw_num($decnum) > 0){ 
$rettxt .= " and "; 
if(gw_num($decnum) < 20){ 
$rettxt .= $ones[$decnum]; 
}elseif(gw_num($decnum) < 100){ 
$rettxt .= $tens[gw_substr($decnum,0,1)]; 
$rettxt .= " ".$ones[gw_substr($decnum,1,1)]; 
} 
} 
return $rettxt; 
} 


$delinfo = 'none';
$addinfo = 'none';
$msg = "";

$invoiceid=$_GET['id'];
$invoicequery = mysql_query("SELECT * FROM tbl_bills where bill_id='".$invoiceid."'");

  $invoicerow = mysql_fetch_array($invoicequery);

 $invoiceno= $invoicerow['bill_unit_no'];

      $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id  WHERE tbl_add_unit.uid='".$invoicerow['bill_unit_no']."' and $_g_cmplx_qry",$link);


  $rows = mysql_fetch_array($result_all_unit_array);

 $ownername=  $invoicerow['bill_user_type'];
 $ownertype= $ $invoicerow['bill_renter_or_owner_id'];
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

  $activecontid = mysql_query("SELECT tbl_contract.* FROM tbl_contract WHERE tbl_contract.contract_entity_id='".$invoicerow['bill_unit_no']."' and tbl_contract.contract_status='1'");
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
    body {

    width: 900px;
    margin: 0 auto;

}
    .invoice-box {

    max-width: 800px;
    margin: auto;
    padding: 0px;
    border: 1px solid #eee;
        border-top-color: rgb(238, 238, 238);
        border-top-style: solid;
        border-top-width: 1px;
        border-bottom-color: rgb(238, 238, 238);
        border-bottom-style: solid;
        border-bottom-width: 1px;
    box-shadow: 0 0 10px rgba(0, 0, 0, .15);
    font-size: 16px;
    line-height: 24px;
    font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
    color: #555;
    border-top: 4px solid #d7b638;
    border-bottom: 4px solid #d7b638;

}
    
    .invoice-box table {
        width: 100%;
        line-height: inherit;
        text-align: left;
    }
    
    .invoice-box table td {
        padding: 5px;
        vertical-align: top;
    }
    
    .invoice-box table tr td:nth-child(2) {
        text-align: right;
    }
    
    .invoice-box table tr.top table td {
        padding-bottom: 20px;
    }
    
    .invoice-box table tr.top table td.title {
        font-size: 45px;
        line-height: 45px;
        color: #333;
        border-bottom: 3px solid #fff;
    }
    
    .invoice-box table tr.information table td {
        padding-bottom: 10px;
    }
    
    .invoice-box table tr.heading td {
        background: #c5b167;

      border-bottom: 1px solid #ddd;

      font-weight: bold;

      color: #fff;
    }
    
    .invoice-box table tr.details td {
        padding-bottom: 20px;
    }
    
    .invoice-box table tr.item td{
        border-bottom: 1px solid #eee;
    }
    
    .invoice-box table tr.item.last td {
        border-bottom: none;
    }
    
    .invoice-box table tr.total td:nth-child(2) {
        border-top: 2px solid #eee;
        font-weight: bold;
    }
    
    @media only screen and (max-width: 600px) {
        .invoice-box table tr.top table td {
            width: 100%;
            display: block;
            text-align: center;
        }
        
        .invoice-box table tr.information table td {
            width: 100%;
            display: block;
            text-align: center;
        }
    }
    
    /** RTL **/
    .rtl {
        direction: rtl;
        font-family: Tahoma, 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
    }
    
    .rtl table {
        text-align: right;
    }
    
    .rtl table tr td:nth-child(2) {
        text-align: left;
    }
    .invoiceheasd{
      padding-top: 31px !important;

      font-size: 18px;

      font-weight: bold;

      color: #fff;

      border-bottom: 3px solid #fff;
    }

    .customsecndtdstyle {

    color: #fff;
    border-bottom: 4px solid #fff;
    padding-bottom: 7px !important;
    font-weight: bold;

}

.lastsubtotal tr {

    background-color: #a4a4a4;
    font-size: 19px;

}
    </style>

<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
 
      <div align="right" style="margin-bottom:1%;">
      <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>img/286-x-98.png" data-original-title="Back">
                  <i class="fa fa-reply"></i>
                </a>
    </div>
    <div class="box box-info">
   
      <!-- /.box-header -->


         
       <div class="col-md-12" style="background: white;">

 
 
 <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top" style="background-color: #c5b167;">
                <td colspan="2">
                    <table>
                      <tr>
                        <td class="title" >
                        <img src="<?php echo WEB_URL . 'assets/img/logos.png' ?>" style="max-width: 105px; ">
                      </td>
                      <td class="invoiceheasd" colspan="2">
                        INVOICE
                      </td>
                      </tr>
                        <tr>
                            <td class="customsecndtdstyle" >
                                Invoice No : <?php echo $invoicerow['bill_reference_no']; ?><br>
                            </td>

                            
                            
                            <td class="customsecndtdstyle">
                                
                                Date: <?php echo $invoicerow['bill_date']; ?><br>
                               
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            
            <tr class="information">
                <td colspan="2">
                    <table class="tableforissued">
                      
                       
                      
                        <tr>
                          <td style="border: 1px solid #c5b167;width: 267px; color: #a48207;"> 
                            <div>Customer Details</div>
                      <!--      <?php
            if($activerowcont['contract_type']=="rental"){
            if($ownertype=="2")
            {
              ?>
          <td>       
              <?php echo $ownerdetails['o_name']; ?><br>
               <?php echo $ownerdetails['o_per_address']; ?><br>
               <?php echo $ownerdetails['o_contact']; ?><br>
               <?php echo $ownerdetails['o_email']; ?>
                            </td>
        <?php } 
        else{
          ?>
 <td>
           <?php echo $developerdetails['name']; ?><br>
            <?php echo $developerdetails['address']; ?><br>
             <?php echo $developerdetails['contactno']; ?><br>
              <?php echo $developerdetails['email']; ?>
                               
                            </td>

          <?php

        }
?> -->
                           <?php
                            if($contractownertype=="4")
            {
              ?>
            
                <?php echo $renterdetails['r_full_name']; ?><br>
                <?php echo $renterdetails['r_address']; ?><br>
                <?php echo $renterdetails['r_contact']; ?><br>
                <?php echo $renterdetails['r_email']; ?>
            
        <?php } ?>
                <?php 
        }
        else
          {
                ?>
        <!--  Owner -->
              <?php echo $ownerdetails['o_name']; ?><br>
               <?php echo $ownerdetails['o_per_address']; ?><br>
               <?php echo $ownerdetails['o_contact']; ?><br>
               <?php echo $ownerdetails['o_email']; ?>
                            
                <?php

               }
             ?>
</td>

             <td style="border: 1px solid #c5b167;width: 267px; color: #a48207;">
               <div>Entity Details</div>
                <?php 
                echo $rows['unit_no'].'<br>';
                echo $rows['floor_no'].'<br>';
                echo $rows['name'].'<br>';
                echo $rows['address'];

                ?>

             </td>
                            
                           
                        </tr>
                    </table>
                </td>
            </tr>
            </table>
            <table>
            <tr>
              <td colspan="2" style="background-color: #c5b167;color: #ffff; text-align: right">
                Payments
              </td>
            </tr>
            <tr class="heading">
                
                 <td>Entity</td>
                 <td>Amount</td>
               
            </tr>
           
            <?php   $resultutility = mysql_query("SELECT tbl_bill_details.*,tbl_utility_master.* FROM tbl_bill_details LEFT JOIN tbl_utility_master ON tbl_bill_details.bill_type_id=tbl_utility_master.utility_master_id WHERE tbl_bill_details.bill_id='".$invoiceid."' AND bill_detail_type='payments'");
$sum=0;
       while($rowut = mysql_fetch_array($resultutility)){ 
          if($rowut['bill_detail_type']=="utility")
          {
            $billtype=$rowut['utility_master_name'];
          }
          elseif($rowut['bill_detail_type']=="payments")
          {
            $paymenttype=mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types WHERE tbl_payment_types.payment_type_id='".$rowut['bill_type_id']."'");
            $rowutpay = mysql_fetch_array($paymenttype);
             $billtype= $rowutpay['type_name'];
             $rowut['bill_detail_start_reading']='';
             $rowut['billdetail_end_reading']='';

          }
           $sum= gw_num($sum) + gw_num($rowut['fare_amount']);
        ?>
            <tr class="details">
              
                <td><?php echo $billtype; ?></td>
                <td><?php echo $rowut['fare_amount']; ?></td>
                
            </tr>
          <?php } ?>
          <tr class="total">
                
                
                <td>Net Amount</td>
                <td><?php echo $sum; ?></td>
            </tr>
           
                      

            </table>




               <table>
                <tr>
                  <td colspan="6" style="background-color: #c5b167;color: #ffff;  text-align: right">
                    Variable Utilities
                  </td>
                </tr>
            <tr class="heading">
                <td>Due Date</td>
                 <td>Entity</td>
                 <!-- <td>Reading Start</td>
                <td>Reading End</td> -->
                
                <td>Amount</td>
               
            </tr>
            <?php   $resultutility = mysql_query("SELECT tbl_bill_details.*,tbl_utility_master.* FROM tbl_bill_details LEFT JOIN tbl_utility_master ON tbl_bill_details.bill_type_id=tbl_utility_master.utility_master_id LEFT JOIN tbl_unit_utility ON tbl_unit_utility.utility_mastr_id=tbl_utility_master.utility_master_id WHERE tbl_bill_details.bill_id='".$invoiceid."' AND bill_detail_type='utility' AND tbl_unit_utility.unit_u_fixed_flag='0' AND tbl_unit_utility.utility_unit_primary_id='".$invoicerow['bill_unit_no']."'");
$sum2=0;
       while($rowut = mysql_fetch_array($resultutility)){ 
          if($rowut['bill_detail_type']=="utility")
          {
            $billtype=$rowut['utility_master_name'];
          }
          elseif($rowut['bill_detail_type']=="payments")
          {
            $paymenttype=mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types WHERE tbl_payment_types.payment_type_id='".$rowut['bill_type_id']."'");
            $rowutpay = mysql_fetch_array($paymenttype);
             $billtype= $rowutpay['type_name'];
             $rowut['bill_detail_start_reading']='';
             $rowut['billdetail_end_reading']='';

          }
           $sum2= gw_num($sum2) + gw_num($rowut['fare_amount']);
        ?>
            <tr class="details">
              <td><?php echo $rowut['bill_due_date']; ?></td>
                <td><?php echo $billtype; ?></td>
                 <!-- <td><?php echo $rowut['bill_detail_start_reading']; ?></td>
                <td><?php echo $rowut['billdetail_end_reading']; ?></td> -->
                
                <td><?php echo $rowut['fare_amount']; ?></td>
                
            </tr>

            <?php } ?>
         
          <tr class="total">
                <td></td>
                
                <td>Net Amount</td>
                <td><?php echo $sum2; ?></td>
            </tr>
             
                      
            </table>

             <table>
                <tr>
                  <td colspan="6" style="background-color: #c5b167;color: #ffff;  text-align: right">
                    Fixed Utilities
                  </td>
                </tr>
            <tr class="heading">
                <td>Due Date</td>
                 <td>Entity</td>
                 <td>Reading Start</td>
                <td>Reading End</td>
                
                <td>Amount</td>
               
            </tr>
            <?php   $resultutility = mysql_query("SELECT tbl_bill_details.*,tbl_utility_master.* FROM tbl_bill_details LEFT JOIN tbl_utility_master ON tbl_bill_details.bill_type_id=tbl_utility_master.utility_master_id LEFT JOIN tbl_unit_utility ON tbl_unit_utility.utility_mastr_id=tbl_utility_master.utility_master_id WHERE tbl_bill_details.bill_id='".$invoiceid."' AND bill_detail_type='utility' AND tbl_unit_utility.unit_u_fixed_flag='1' AND tbl_unit_utility.utility_unit_primary_id='".$invoicerow['bill_unit_no']."'");
$sum1=0;
       while($rowut = mysql_fetch_array($resultutility)){ 
          if($rowut['bill_detail_type']=="utility")
          {
            $billtype=$rowut['utility_master_name'];
          }
          elseif($rowut['bill_detail_type']=="payments")
          {
            $paymenttype=mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types WHERE tbl_payment_types.payment_type_id='".$rowut['bill_type_id']."'");
            $rowutpay = mysql_fetch_array($paymenttype);
             $billtype= $rowutpay['type_name'];
             $rowut['bill_detail_start_reading']='';
             $rowut['billdetail_end_reading']='';

          }
           $sum1= gw_num($sum1) + gw_num($rowut['fare_amount']);
        ?>
            <tr class="details">
              <td><?php echo $rowut['bill_due_date']; ?></td>
                <td><?php echo $billtype; ?></td>
                 <td><?php echo $rowut['bill_detail_start_reading']; ?></td>
                <td><?php echo $rowut['billdetail_end_reading']; ?></td>
                
                <td><?php echo $rowut['fare_amount']; ?></td>
                
            </tr>

            <?php } ?>
         
          <tr class="total">
                <td></td>
                <td></td>
                
                <td></td>
                <td>Net Amount</td>
                <td><?php echo $sum1; ?></td>
            </tr>
             
                      
            </table>

              <table class="lastsubtotal">
                <tbody>
                  <tr>
                    <td>
                      Bill Subtotal
                    </td>
                    <td>
                      <?php echo gw_num($sum)+gw_num($sum1)+gw_num($sum2); ?>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      Previous Outstanding Amount
                    </td>
                    <td>
                      <?php 
                      $advanceamount = 0;
                      $balancetopay=0;
                      $previousbills=mysql_query("SELECT tbl_bills.* FROM tbl_bills WHERE tbl_bills.bill_id='".$invoicerow['bill_previous_linking']."'");
                     
                      while($prevbill = mysql_fetch_array($previousbills)){
                        $balancetopay=$prevbill['balance_to_pay'];
                        $advanceamount =  $prevbill['amount_advance'];                  
                         }
                      ?>
                      <?php echo $balancetopay; ?>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      Existing Advance
                    </td>
                    <td>

                      <?php echo $advanceamount; ?>

                    </td>
                  </tr>
                  <tr>
                    <td>
                      Bill Amount
                    </td>
                    <td style="font-size: 32px;">
                      $ <?php echo gw_num($sum)+gw_num($sum1)-gw_num($advanceamount)+gw_num($balancetopay) ?>
                      <br>
                      <span style="font-size: 13px;font-weight: bold;">
                         <?php echo number_to_words(gw_num($sum)+gw_num($sum1)-gw_num($advanceamount)+gw_num($balancetopay)).' Only'; ?>
                      </span>
                    </td>
                  </tr>


                </tbody>
              </table>

            
            <table>
              <tbody>
                <tr>
                  <td >
                    Payment Remark : <?php echo $invoicerow['remarks']; ?>
                  </td>
                  <td >
                   Due Date : <?php echo $invoicerow['due_date']; ?>
                  </td>
                </tr>
                <tr>
                  <td>
                    Signature Authority
                  </td>
                  <td>
                    Signature Customer
                  </td>

                </tr>
                <tr>
                  <td>
                    ...................
                  </td>
                  <td>
                    ...................
                  </td>
                </tr>
              </tbody>
            </table>
             <br>

              <br>
               <br>
    </div>  
      </div>
     
       

    </div>
      <!-- /.box-body -->

    <!-- /.box -->
  </div>
  <!-- /.col -->
</section>

<!-- /.row -->
<script type="text/javascript">
  

$(document).ready(function(){
        $('body').on('change', '#buildingselect', function(){
          var buildid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
          
          data: {buildid : buildid},
          success: function(data){
            $('#floorselect').html(data);
           
          },
         
        });
        });
        $('body').on('change', '#floorselect', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid},
          success: function(data){
            $('#unitselect').html(data);
           
          },
         
        });
        });
      });

   $('#searchunit').on('click', function () {
    var unitid = $('#unitselect').val();
   // var fdate = $('#fdate').val();
   // var tdate = $('#tdate').val();
 //  alert(fdate);
    $.ajax({
        type:'POST',
        url : '<?php echo WEB_URL."ajax_utilitybill.php"; ?>',
        data: {unitid : unitid},
        success : function(response) {

          $("#billutilitylist").html(response);
           // data = response;
           // return response;
        },
        error: function() {
            alert('Error occured');
        }
    });
    });


function deleteBuilding(Id){
    var iAnswer = confirm("Are you sure you want to delete this Building ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>building/addbuildinglist.php?id=' + Id;
  }
  }
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);

$('body').on('change', '[name=leadstatuschange]', function(){
          var leadid = $(this).attr('data-leadid');
          var selectedstatus = $(this).val();
          $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajaxstatuschangelead.php"; ?>',
          
          data: {leadid : leadid, selectedstatus : selectedstatus},
          success: function(data){
           if(data){
            location.reload(); 
           }
           
          },
         
        });
        
        });



});
</script>

<?php //include('../footer.php'); ?>
