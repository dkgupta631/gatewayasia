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
?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";

if(isset($_POST['submit']))
{
      
     $count=gw_count($_POST['txtbillduedate']);
     $billtypeid=$_POST['txtbilltypeid'];
     $billdetailtype=$_POST['billdetailtype'];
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
      $previouslinking=$_POST['billpreviouslinking'];

      $billtotalamt=$_POST['txtsubtotalbilltotalamt'];
      //$billtotaloustandingamt=$_POST['txttotaloutstanding'];
       $remarks=$_POST['remarks'];


$insertbillsql = "INSERT INTO `tbl_bills`(`bill_reference_no`, `bill_date`, `bill_type`, `bill_unit_no`, `bill_renter_or_owner_id`, `bill_user_type`, `total_amount`, `bill_month`, `bill_year`, `bill_amount_paid`, `balance_to_pay`, `bill_status`,`remarks`,`bill_previous_linking`) VALUES ('$billrefno','$billdate','','$billunitno','$billuserid','$billusertype','$billtotalamt','','','','','0','$remarks','$previouslinking')";
//print_r($insertbillsql);

$result=mysql_query($insertbillsql,$link); 
 $lastid = mysql_insert_id();
  for($i=0;gw_rel($i, '<', $count);$i++)
{

 $insertbilldetailsql = "INSERT INTO `tbl_bill_details`(`bill_id`,`bill_type_id`, `bill_detail_type`, `bill_detail_start_reading`, `billdetail_end_reading`, `fare_amount`, `paid_fare_amount`, `balance_fare_amout`, `bill_date`, `bill_due_date`) VALUES ('".$lastid."','$billtypeid[$i]',' $billdetailtype[$i]','$readingstart[$i]','$readingend[$i]','$amount[$i]','0','$amount[$i]','$billdate','$billduedate[$i]')";
//print_r($assetsql);
  $detailresult=mysql_query($insertbilldetailsql,$link); 

}
$url = WEB_URL . 'bill/bill_list.php?m=add';
  header("Location: $url");
}
  

?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Bill Generation</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Bill Generation</li>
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
      <div align="right" style="margin-bottom:1%;">
      <a class="btn btn-primary" align="right" data-toggle="tooltip" href="<?php echo WEB_URL; ?>booking/add_lead.php" data-original-title="Add Lead"><i class="fa fa-plus"></i></a>
    </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title"><?php echo $_data['renter_list'];?></h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
         <div class="row">
        
         <div class="col-lg-2 col-xs-7">
          
          <label>
            Complex
          </label>

         <select id="buildingselect" name="building_id" class="form-control" required="required">
                  <option value="">-- Select Complex--</option>
                    <?php
                    $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info where $_g_cmplx_qry order by name asc");
                      while($buildrow = mysql_fetch_array($buildings)){ ?>
                      <option value="<?= $buildrow['bldid'] ?>" ><?= $buildrow['name'] ?></option>
                    <?php
                      }
                      ?>
          </select>
         </div>
         <div class="col-lg-2 col-xs-7">
          <label>
            Sub Division
          </label >
          <span id="">
         <select id="floorselect" name="floorselect" class="form-control" required="required">

              <option value="">
                Select
              </option>
             
            </select>
        </span>
         </div>
         <div class="col-lg-2 col-xs-7">
          <label>
            Unit
          </label >
          <span id="">
          <select id="unitselect" name="unitselect" id="unitselect" class="form-control" required="required">

              <option value="">
                Select
              </option>
             
            </select>
        </span>
        
         </div>
         <div class="col-lg-2 col-xs-7">
          <label>
           
          </label >
          <span id="">
         <button id="searchunit">Search</button>
        </span>
        
         </div>
        
         </div>

        
        <br>
        <div id="billutilitylist">
         
       <div class="col-md-12" style="background: white;">

 <h4 style="font-weight:600;">Proforma Invoice Generation:</h4></br>
 
 
 <!--

       $allemployeeleedcount = mysql_query("SELECT COUNT(a.lead_id) AS countleed, COUNT(CASE WHEN a.lead_status = 'open' THEN 1 ELSE NULL END) AS countopen, COUNT(CASE WHEN a.lead_status = 'booked'  THEN 1 ELSE NULL END) AS countbooked, COUNT(CASE WHEN a.lead_status = 'expired' THEN 1 ELSE NULL END) AS countcancel  FROM tbl_leads a ");
      $allleedcount=mysql_fetch_object($allemployeeleedcount);
   // print_r(json_decode("[{29,30},{},{}]"));
       // $empid=$_GET['id'];
        //$result = mysql_query("SELECT *,mt.member_type FROM tbl_add_employee e inner join tbl_add_member_type mt where mt.member_id = e.e_designation and e.eid=$empid",$link);
        //while($row = mysql_fetch_array($result)){
         
        
   
 echo  '<table width="593" class="table table-striped tablcss ">
   <thead>
      <tr>
        <td width="152"><b>Total Lead : </b></td>
        <td width="141">'.$allleedcount->countleed.'</td>
        <td width="54">&nbsp;</td>
        <td width="74"><b>Open Lead </b></td>
        <td width="148">'.$allleedcount->countopen.'</td>
      </tr>
      <tr>
        <td><b>Booked Lead : </b></td>
        <td>'.$allleedcount->countbooked.'</td>
        <td>&nbsp;</td>
        <td><b>Cancelled : </b></td>
        <td>'.$allleedcount->countcancel.'</td>
      </tr>
      
    </thead></table>';


//}

     ?>
       -->         
      </div>
      <div class="col-md-12" >
        <br>
      </div>

       
</div>
    </div>
      <!-- /.box-body -->




    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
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

<?php include('../footer.php'); ?>
