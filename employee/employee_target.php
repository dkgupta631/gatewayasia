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

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Target Overview'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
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
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Employee Target Overview'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      // print_r($accs_row);die();
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $sqlx= "DELETE FROM `tbl_add_building_info` WHERE bldid = ".$_GET['id'];
  mysql_query($sqlx,$link); 
    $sqly= "DELETE FROM `tbl_building_floor` WHERE building_id  = ".$_GET['id'];
  mysql_query($sqly,$link); 
    $sqlz= "DELETE FROM `tbl_add_unit` WHERE building_id = ".$_GET['id'];
  mysql_query($sqlz,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = $_data['added_building_successfully'];
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = $_data['update_building_successfully'];
}

  

?>
<!-- Content Header (Page header) -->

<section class="content-header">
  <h1>Lead Overview</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Lead Overview</li>
  </ol>
  <div class="topbackplusadd">
      <a class="btn btn-primary" align="right" data-toggle="tooltip" href="<?php echo WEB_URL; ?>booking/add_lead.php" data-original-title="Add Lead"><i class="fa fa-plus"></i></a>
    </div>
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
      <div class="">
         <div class="box-body bdr-0 input-main bdr-table dt-none margin-top-50" >
             
             <div class="row">
                 <div class="col-lg-4">
                      <div class=" table-form-inp">
          
          <label>
            Employee
          </label>

         <select class="form-control" id="employee" name="employee">
          <?php 
          $employees = "SELECT staff.* FROM staff"; 

if (gw_num($_SESSION['login_type']) != 5) {
    $user_id = $_SESSION['objLogin']['user_id'];
    $employees .= " where user_id = " . intval($user_id); 
}
$employees .= " ORDER BY staff_id ASC";
$result = mysql_query($employees, $link);
           ?>
          <option value="0">All Employee</option>
          <?php while($emp = mysql_fetch_array($result)){ ?>
                          <option value="<?php echo $emp['staff_id']; ?>">
                            <?php echo $emp['s_name']; ?>
                          </option>
        <?php } ?>
        </select>
         </div>
                 </div>
                 <div class="col-lg-3">
                     <div class=" table-form-inp">
          <label>
            From Date
          </label >
          <span id="">
         <input class="form-control" type="date" name="fdate" id="fdate">
        </span>
         </div>
                 </div>
                 <div class="col-lg-3">
                     <div class=" table-form-inp">
          <label>
            To Date
          </label >
          <span id="">
          <input class="form-control" type="date" name="tdate" id="tdate">
        </span>
        
         </div>
                 </div>
                 <div class="col-lg-2">
                     <div class=" table-form-inp buttonrightclass">
          <label>
           
          </label >
          <span id="">
         <button id="searchleed" class="table-form-reset-btn" style="border:none; width:100%; margin-top:15px;">Search</button>
        </span>
        
         </div>
                 </div>
                 
             </div>
        
        
         
         
         
        
         </div>

        
        <br>
        <div id="employeelist">
         
       <div class="col-md-12" style="background: white;">

 <h4 style="font-weight:600;">Employee Target Overview:</h4></br>
 
 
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
  
   $('#searchleed').on('click', function () {
    var eid = $('#employee').val();
    var fdate = $('#fdate').val();
    var tdate = $('#tdate').val();
 //  alert(fdate);
    $.ajax({
        type:'POST',
        url : '<?php echo WEB_URL."ajax_leedemployeelist.php"; ?>',
        data: {employeeid : eid,fromdate : fdate,todate : tdate},
        success : function(response) {

          $("#employeelist").html(response);
           // data = response;
           // return response;
        },
        error: function() {
            alert('Error occured');
        }
    });
    });
$('#employee').change(function() {
 // alert($(this).val());
    var eid = $(this).val();
    var fdate = $('#fdate').val();
    var tdate = $('#tdate').val();
    $.ajax({
        type:'POST',
        url : '<?php echo WEB_URL."ajax_leedemployeelist.php"; ?>',
        data: {employeeid : eid,fromdate : fdate,todate : tdate},
        success : function(response) {

          $("#employeelist").html(response);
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
