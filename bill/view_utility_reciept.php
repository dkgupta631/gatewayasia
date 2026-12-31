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

$delinfo = 'none';
$addinfo = 'none';
$msg = "";

$invoiceid=$_GET['id'];
$invoicequery = mysql_query("SELECT * FROM tbl_bills where bill_id='".$invoiceid."'");

  $invoicerow = mysql_fetch_array($invoicequery);

 $invoiceno= $invoicerow['bill_unit_no'];

      $result_all_unit_array = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.*,tbl_add_floor.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id  WHERE tbl_add_unit.uid='".$invoicerow['bill_unit_no']."' and $_g_cmplx_qry",$link);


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
    .invoice-box {

    max-width: 800px;
    margin: auto;
    padding: 30px;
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
        border-bottom: 3px solid #aa912d;
    }
    
    .invoice-box table tr.information table td {
        padding-bottom: 40px;
    }
    
    .invoice-box table tr.heading td {
        background: #eee;
        border-bottom: 1px solid #ddd;
        font-weight: bold;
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

      color: #aa912d;

      border-bottom: 3px solid #aa912d;
    }

    .customsecndtdstyle {

    color: #777474;
    border-bottom: 4px solid #aa912d;
    padding-bottom: 7px !important;
    font-weight: bold;

}
    </style>

<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
 
      <div align="right" style="margin-bottom:1%;">
      <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . 'bill/bill_list.php' ?>" data-original-title="Back">
			    				<i class="fa fa-reply"></i>
			    			</a>
    </div>
    <div class="box box-info">
   
      <!-- /.box-header -->


         
       <div class="col-md-12" style="background: white;">

 
 
 <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table>
                      <tr>
                        <td class="title">
                        <img src="<?php echo WEB_URL . 'img/286-x-98.png' ?>" style="max-width: 150px; max-width:300px;">
                      </td>
                      <td class="invoiceheasd">
                        RECIEPT
                      </td>
                      </tr>
                        <tr>
                            <td class="customsecndtdstyle" >
                                Reciept No : <?php echo $invoicerow['reciept_no']; ?><br>
                            </td>
                            
                            <td class="customsecndtdstyle">
                                
                                Date: <?php echo $invoicerow['payment_date']; ?><br>
                               
                            </td>
                        </tr>

                    </table>
                </td>
            </tr>
            
            <tr class="information">
                <td colspan="2">
                    <table class="tableforissued">
                      
                       
                      
                        <tr>
                           <td>
                        Bill Issued to :
                      </td>
                           <?php
            if($activerowcont['contract_type']=="rent"){
            if($ownertype=="2")
            {
              ?>
          <td>       <!--  Owner -->
              <?php echo $ownerdetails['o_name']; ?><br>
               <?php echo $ownerdetails['o_per_address']; ?><br>
               <?php echo $ownerdetails['o_contact']; ?><br>
               <?php echo $ownerdetails['o_email']; ?>
                            </td>
        <?php } 
        else{
          ?>
 <td><!-- Developer -->
           <?php echo $developerdetails['name']; ?><br>
            <?php echo $developerdetails['address']; ?><br>
             <?php echo $developerdetails['contactno']; ?><br>
              <?php echo $developerdetails['email']; ?>
                               
                            </td>

          <?php

        }
?>
                           <?php
                            if($contractownertype=="4")
            {
              ?>
            <td>
                <?php echo $renterdetails['r_full_name']; ?><br>
                <?php echo $renterdetails['r_address']; ?><br>
                <?php echo $renterdetails['r_contact']; ?><br>
                <?php echo $renterdetails['r_email']; ?>
            </td>
        <?php } ?>
                <?php 
        }
        else
          {
                ?>
  <td>       <!--  Owner -->
              <?php echo $ownerdetails['o_name']; ?><br>
               <?php echo $ownerdetails['o_per_address']; ?><br>
               <?php echo $ownerdetails['o_contact']; ?><br>
               <?php echo $ownerdetails['o_email']; ?>
                            </td>
                <?php

               }
             ?>
                            
                           
                        </tr>
                    </table>
                </td>
            </tr>

            </table>
            <table>
            <tr class="heading">
                <td>Due Date</td>
                 <td>Bill type</td>
                 <td>Reading Start</td>
                <td>Reading End</td>
                <td>Outstanding</td>
                <td>Amount</td>
               
            </tr>
            <?php   $resultutility = mysql_query("SELECT tbl_bill_details.*,tbl_utility_master.* FROM tbl_bill_details LEFT JOIN tbl_utility_master ON tbl_bill_details.bill_type_id=tbl_utility_master.utility_master_id WHERE tbl_bill_details.bill_id='".$invoiceid."'");
$sum=0;
       while($rowut = mysql_fetch_array($resultutility)){ 
          if($rowut['bill_type_id']=="0")
          {
            $billtype="Rent";
          }
          else
          {
            $billtype=$rowut['utility_master_name'];
          }
           $sum= gw_num($sum) + gw_num($rowut['fare_amount']);
        ?>
            <tr class="details">
              <td><?php echo $rowut['bill_due_date']; ?></td>
                <td><?php echo $billtype; ?></td>
                 <td><?php echo $rowut['bill_detail_start_reading']; ?></td>
                <td><?php echo $rowut['billdetail_end_reading']; ?></td>
                <td><?php echo $rowut['outstanding_fare_amount']; ?></td>
                <td><?php echo $rowut['fare_amount']; ?></td>
                
            </tr>
          <?php } ?>
          <tr class="total">
                <td></td>
                <td></td>
                 <td></td>
                <td></td>
                <td>Bill Total</td>
                <td><?php echo $sum; ?></td>
            </tr>
            <?php if($invoicerow['bill_previous_linking']=='0'){ 

                $balancetopay="0";
                $advancetopay='0';

               }else{

                  $outstandingprevious = mysql_query("SELECT * FROM tbl_bills where bill_previous_linking='".$invoicerow['bill_previous_linking']."'");

                  $outprevious = mysql_fetch_array($outstandingprevious);

                  $balancetopay=$outprevious['balance_to_pay'];
                  $advancetopay=$outprevious['amount_advance'];


               } ?>
            <tr >
                <td></td>
                <td></td>
                 <td></td>
                <td></td>
                <td>Previous Outstanding Amount</td>
                <td><?php echo $balancetopay; ?></td>
            </tr>
            <tr >
                <td></td>
                <td></td>
                 <td></td>
                <td></td>
                <td>Previous Advance Amount</td>
                <td><?php echo $advancetopay; ?></td>
            </tr>

            <tr >
                <td></td>
                <td></td>
                 <td></td>
                <td></td>
                <td>Sub Total</td>
                <td><?php echo $invoicerow['total_amount']; ?></td>
            </tr>
            <tr >
                <td></td>
                <td></td>
                 <td></td>
                <td></td>
                <td>Amount Paid</td>
                <td><?php echo $invoicerow['bill_amount_paid']; ?></td>
            </tr>
            <tr >
                <td></td>
                <td></td>
                 <td></td>
                <td></td>
                <td>Balance to Pay</td>
                <td><?php echo $invoicerow['balance_to_pay']; ?></td>
            </tr>
            <tr >
                <td></td>
                <td></td>
                 <td></td>
                <td></td>
                <td>Advance Amount</td>
                <td><?php echo $invoicerow['amount_advance']; ?></td>
            </tr>
            </table>
            <br>
            <table>
              <tbody>
                <tr>
                  <td>
                    Paid By :
                    <?php 

if($invoicerow['Paid_by_type']=="2")
{

 $paidbyowner = mysql_query("SELECT tbl_add_owner.* FROM tbl_add_owner WHERE tbl_add_owner.ownid='".$invoicerow['paid_by_id']."'");
         $paidbyownerarray = mysql_fetch_array($paidbyowner);
         echo $paidbyownerarray['o_name'].'<br>'.$paidbyownerarray['o_email'].'<br>'.$paidbyownerarray['o_contact'];
}
elseif($invoicerow['Paid_by_type']=="4")
{
 $paidbyrenter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$invoicerow['paid_by_id']."'");
         $paidbyrenterarray = mysql_fetch_array($paidbyrenter);
         echo $paidbyrenterarray['r_full_name'].'<br>'.$paidbyrenterarray['r_email'].'<br>'.$paidbyrenterarray['r_contact'];
}elseif($invoicerow['Paid_by_type']=="0")
{
  echo $invoicerow['paid_by_name'].'<br>'.$invoicerow['paid_by_email'].'<br>'.$invoicerow['paid_by_phone'];
}

                    ?>
                  </td>
                  <td>
                    Payment Mode : <?php echo $invoicerow['payment_method']; ?>
                    <br>
                    <?php
                      if($invoicerow['payment_method']=='cheque'){
                        echo 'Cheque No:'.$invoicerow['check_no'].'<br>Cheque Date:'.$invoicerow['cheque_date'].'<br>Bank Name'.$invoicerow['bank_name'];
                      }

                     ?>
                  </td>
                </tr>
                <tr>
                  <td>
                    Remark : <?php echo $invoicerow['payment_remark']; ?>
                  </td>
                </tr>
              </tbody>
            </table>
            <br>
            <table>
              <tbody>
                <tr>
                  <td>
                    Signature Authority
                  </td>
                  <td>
                    Customer Signature
                  </td>
                </tr>
                <tr>
                  <td>
                    .......................
                  </td>
                  <td>
                    .......................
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
