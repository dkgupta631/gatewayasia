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
$invoicequery = mysql_query("SELECT a.*,b.* FROM payment_transactions a LEFT JOIN tbl_bills b ON b.bill_id=a.payment_bill_id where a.payment_id='".$invoiceid."'");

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
        .containerforinvo {

            width: 487px;
            margin: 0 auto;
            border: 1px solid #a29a9a;
            padding: 14px 8px;
        
        }
        .image {

            width: 141px;
            display: inline-block;
        
        }
        .image img {

            width: 100%;
        
        }
        .heading {

            width: 219px;
            display: inline-block;
            vertical-align: top;
            font-size: 22px;
            color: #555353;
        
        }
        .recieptrow {
    
        width: 228px;
        display: inline-block;
        border-left: 4px solid #bdbaba;
        margin-bottom: 9px;
        padding-left: 8px;
        }
        
    </style>

<!-- Main content -->



    <div class="containerforinvo">
        <div class='image'>
            <img src="<?php echo WEB_URL . 'img/286-x-98.png' ?>" style="max-width: 150px; max-width:300px;">
        </div>
        <div class="heading">
            Payment Reciept
        </div>
        <div class="bodyreciept">
            <div class="recieptrow">
                Date : <?= $invoicerow['payment_reciept_date'] ?>
            </div>
            <div class="recieptrow">
                Reciept No :<?= $invoicerow['payment_reference_no'] ?>
            </div>
            
            <div class="recieptrow">
                Payment From : 
                
                
          <?php         if($activerowcont['contract_type']=="rent"){
            if($ownertype=="2")
            {
              ?>
                 <!--  Owner -->
              <?php echo $ownerdetails['o_name']; ?>
               
                            
        <?php } 
        else{
          ?>
 <!-- Developer -->
           <?php echo $developerdetails['name']; ?>
            
                               
                           

          <?php

        }
?>
                           <?php
                            if($contractownertype=="4")
            {
              ?>
            
                <?php echo $renterdetails['r_full_name']; ?>
                
            
        <?php } ?>
                <?php 
        }
        else
          {
                ?>
      <!--  Owner -->
              <?php echo $ownerdetails['o_name']; ?>
               
                            
                <?php

               }
             ?>
            </div>
            
            <div class="recieptrow">
                Invoice No :<?= $invoicerow['bill_reference_no'] ?>
            </div>
            <div class="recieptrow">
                Amount :<?= $invoicerow['payment_amount_paid'] ?>
            </div>
            <div class="recieptrow">
                Payment Mode :<?= $invoicerow['payment_mode'] ?>
            </div>
            <div class="recieptrow">
                Balance Due :
                
                <?php
                
                    $invoicequerydue = mysql_query("SELECT a.* FROM payment_transactions a where a.payment_bill_id='".$invoicerow['payment_bill_id']."'");
                    $totalpaid = 0;
                  while($invoicerowdue = mysql_fetch_array($invoicequerydue)){
                        $totalpaid = gw_num($totalpaid)+gw_num($invoicerowdue['payment_amount_paid']);            
                  }
                  
                  $dueamount=gw_num($invoicerow['total_amount'])-gw_num($totalpaid);
                
                ?>
                <?php if(gw_num($dueamount)<0){ echo 0; }else{
              echo   $dueamount;  }?>
            </div>
            <div class="recieptrow">
                Recieved By :<?= $invoicerow['payment_done_by_name'] ?>
            </div>
        </div>
        <div>
            Signature :
        </div>
        
    </div>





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
