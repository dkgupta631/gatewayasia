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
?>
<?php


$delinfo = 'none';
$addinfo = 'none';
$msg = "";

$invoiceid=$_GET['id'];
$invoicequery = mysql_query("SELECT contract_deposit.*,tbl_add_unit.*,tbl_contract.* FROM contract_deposit LEFT JOIN tbl_contract ON contract_deposit.deposit_bill_contract_id = tbl_contract.contract_id LEFT JOIN tbl_add_unit ON tbl_contract.contract_entity_id = tbl_add_unit.uid WHERE deposit_bill_id='".$invoiceid."'");

  $rows = mysql_fetch_array($invoicequery);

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
                                Reciept No : <?php echo $rows['deposit_bill_reciept_no']; ?><br>
                            </td>
                            
                            <td class="customsecndtdstyle">
                                
                                Date: <?php echo $rows['deposit_bill_paid_date']; ?><br>
                               
                            </td>
                        </tr>



                    </table>
                </td>
            </tr>
            
            <tr>
              <td>
                Contrct No : <?php echo $rows['contreact_ref_no']; ?>
              </td>
            </tr>
            <tr class="information">
                      
                       
                           <td>
                        Bill Issued to :
                      </td>
                           <?php
            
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
        elseif($ownertype=="1"){
          ?>
 <td><!-- Developer -->
           <?php echo $developerdetails['name']; ?><br>
            <?php echo $developerdetails['address']; ?><br>
             <?php echo $developerdetails['contactno']; ?><br>
              <?php echo $developerdetails['email']; ?>
                               
                            </td>

          <?php

        }elseif($ownertype=="4"){ ?>
          <td>
            <?php echo $renterdetails['r_full_name']; ?><br>
                <?php echo $renterdetails['r_address']; ?><br>
                <?php echo $renterdetails['r_contact']; ?><br>
                <?php echo $renterdetails['r_email']; ?>
          </td>

    <?php    }
?>
                        
       
                            
                           
                        
                    
                
            </tr>

            </table>
            <table>
            <tr class="heading">
                
                 <td>Deposit Amount</td>
                 <td>Amount Paid</td>
                               
            </tr>
            
            <tr class="details">
              <td><?php echo $rows['contract_deposit']; ?></td>
                <td><?php echo $rows['deposit_bill_amount_paid'] ?></td>
                 
                
            </tr>
                   
           
           
            </table>
            <br>
            <table>
              <tbody>
                <tr>
                  <td>
                    Paid By :
                    <?php 

if($rows['deposit_bill_paid_by_type']=="2")
{

 $paidbyowner = mysql_query("SELECT tbl_add_owner.* FROM tbl_add_owner WHERE tbl_add_owner.ownid='".$rows['deposit_bill_paid_by_id']."'");
         $paidbyownerarray = mysql_fetch_array($paidbyowner);
         echo $paidbyownerarray['o_name'].'<br>'.$paidbyownerarray['o_email'].'<br>'.$paidbyownerarray['o_contact'];
}
elseif($rows['deposit_bill_paid_by_type']=="4")
{
 $paidbyrenter = mysql_query("SELECT tbl_add_rent.* FROM tbl_add_rent WHERE tbl_add_rent.rid='".$rows['deposit_bill_paid_by_id']."'");
         $paidbyrenterarray = mysql_fetch_array($paidbyrenter);
         echo $paidbyrenterarray['r_full_name'].'<br>'.$paidbyrenterarray['r_email'].'<br>'.$paidbyrenterarray['r_contact'];
}elseif($rows['deposit_bill_paid_by_type']=="0")
{
  echo $rows['deposit_bill_paid_by_name'].'<br>'.$rows['deposit_bill_paid_by_phone'].'<br>'.$rows['deposit_bill_paid_by_email'];
}

                    ?>
                  </td>
                  <td>
                    Payment Mode : <?php echo $rows['deposit_bill_paymant_method']; ?>
                    <br>
                    <?php
                      if($rows['deposit_bill_paymant_method']=='cheque'){
                        echo 'Cheque No:'.$rows['deposit_bill_cheque_no'].'<br>Cheque Date:'.$rows['deposit_bill_cheque_date'].'<br>Bank Name'.$rows['deposit_bill_bank_name'];
                      }

                     ?>
                  </td>
                </tr>
                <tr>
                  <td>
                    Remark : <?php echo $rows['deposit_bill_paid_description']; ?>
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
