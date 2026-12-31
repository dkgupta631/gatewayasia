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

// $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Rate Plan'",$link);
// if($_SESSION['login_type'] != 5) {
//   if($accs_row = mysql_fetch_array($accs_qry)){
//     // print_r($accs_row);die();
//     if($accs_row['list'] == 1) {      
//     } else {
//       header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//     }
//   } else {
//     header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//   }
// }

?>
<?php

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_add_booking_list.php');
$delinfo = 'none';
$addinfo = 'none';
$voidinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Rate Plan'",$link);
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

  $sqlx= "DELETE FROM `rate_plan` WHERE rate_plan_id = ".$_GET['id'];
  mysql_query($sqlx,$link); 

  $delinfo = 'block';
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = 'Added successfully';
}

if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = 'Updated successfully';
}

$form_url = WEB_URL . "rate_plan/rate_plan_list.php";
?>
<!-- Content Header (Page header) -->

<section class="content-header gj_rt_pln_sec">
  <h1>Rate Plan</h1>

  <ol class="breadcrumb" style="margin-right: 20px">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Rate Plan List</li>
  </ol>
  <div class="topbackplusadd">
    <a class="btn btn-primary gj_add_deal_but" style="width:fit-content; padding:2px 10px !Important; font-size:14px !important;" data-toggle="tooltip" href="<?php echo WEB_URL.'rate_plan/add_rate_plan.php'; ?>" data-original-title="Generate Rate Plan">Generate Rate Plan</a>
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

      <div id="me_void" class="alert alert-danger alert-dismissable" style="display:<?php echo $voidinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i><?php echo 'Void';?> !</h4>
      Void Rate Plan successfully </div>

    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> <?php echo $_data['success'];?> !</h4>
      <?php echo $msg; ?> </div>

    <div class="gj_filt_invoice">
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data"> 
        
      </form>
    </div>
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Rate Plan</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body bdr-0 input-main bdr-table dt-none margin-top-50 ">       
        <table class="table checklists rt_pln_lists table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>Profile Name</th>
              <th>Rate Plan Profile</th>
              <th>Offer Code</th>
              <th>Type</th>
              <th>Start Date</th>
              <th>End Date</th>
              <th>Base Rate</th>
              <th>Status</th>
              <th>Created By</th>
              <th>Action</th>              
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
              $hs_del_qry = '';
              

            $result = mysql_query("SELECT a.* FROM rate_plan as a WHERE a.rate_plan_id IS NOT NULL".$hs_del_qry);
            
            while($row = mysql_fetch_array($result)){
              $profile_name = '------';
              $up_all_qry = mysql_query("SELECT a.* FROM unit_profiles as a WHERE a.unit_profile_id='$row[unit_profile_id]'");
              if ($up_all_row = mysql_fetch_array($up_all_qry)) {
                $profile_name = $up_all_row['profile_name'];
              }

              $role_id=$row['created_user_type'];
              $role_user=$row['created_user'];

              $user_role='-----';
              $role_user_name='-----';
              if(gw_num($role_id) == 1) {
                $qry = mysql_query("SELECT *,tbl_add_admin.aid as u_id,tbl_add_admin.name as u_name,tbl_add_admin.email as u_email FROM tbl_add_admin WHERE aid=".$role_user,$link);
                $user_role = "Developer";
              } else if(gw_num($role_id) == 2) {
                $qry = mysql_query("SELECT *,tbl_add_owner.ownid as u_id,tbl_add_owner.o_name as u_name,tbl_add_owner.o_email as u_email FROM tbl_add_owner WHERE ownid=".$role_user,$link);
                $user_role = "Owner";
              } else if(gw_num($role_id) == 3) {
                $qry = mysql_query("SELECT *,tbl_add_employee.eid as u_id,tbl_add_employee.e_name as u_name,tbl_add_employee.e_email as u_email FROM tbl_add_employee WHERE eid=".$role_user,$link);
                $user_role = "Employee";
              } else if(gw_num($role_id) == 4) {
                $qry = mysql_query("SELECT *,tbl_add_rent.rid as u_id,tbl_add_rent.r_full_name as u_name,tbl_add_rent.r_email as u_email FROM tbl_add_rent WHERE rid=".$role_user,$link);
                $user_role = "Renter";
              } else if(gw_num($role_id) == 5) {
                $qry = mysql_query("SELECT *,tblsuper_admin.user_id as u_id,tblsuper_admin.name as u_name,tblsuper_admin.email as u_email FROM tblsuper_admin WHERE user_id=".$role_user,$link);
                $user_role = "Super Admin";
              } else {
                $qry = mysql_query("SELECT *,staff.staff_id as u_id,staff.s_name as u_name,staff.s_email as u_email FROM staff WHERE staff_id=".$role_user,$link);
                $user_role = "Staff";
              }

              if($role_res = mysql_fetch_array($qry)) {
                $role_user_name = $role_res['u_name'];
              }
            ?>
            <tr>
              <td>
                <?php echo $profile_name; ?>
              </td>

              <td><?php echo $row['rate_plan_name']; ?></td>
              
              <td><?php echo $row['offer_code']; ?></td>

              <td><?php echo $row['rate_plan_type']; ?></td>

              <td><?php echo gw_date('d-m-Y', gw_strtotime($row['start_date'])); ?></td>

              <td><?php echo gw_date('d-m-Y', gw_strtotime($row['end_date'])); ?></td>

              <td>
                $ <?php echo gw_number_format((float)$row['base_rate'], 2, '.', ','); ?>
              </td>

              <td>
                <?php  
                  if(gw_num($row['status']) == 1) {
                    echo 'Active';
                  } else {
                    echo 'Inactive';                    
                  }
                ?>
              </td>  

              <td><?php echo $role_user_name; ?></td>

              <td>
                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'rate_plan/add_rate_plan.php?id='.$row['rate_plan_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>

                  <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'rate_plan/view_rate_plan.php?id='.$row['unit_profile_id']; ?>" data-original-title="View"><i class="fa fa-eye"></i></a>

                  <!-- <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteRatePlan(<?php echo $row['rate_plan_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a> -->
              </td>  
             
            </tr>
            <?php } mysql_close($link); ?>
          </tbody>
        </table>
     
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
<script type="text/javascript">
function deleteRatePlan(Id){
    var iAnswer = confirm("Are you sure you want to delete this rate plan ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>rate_plan/rate_plan_list.php?id=' + Id;
  }
}

function VoidInvoice(Id){
    var iAnswer = confirm("Are you sure you want to void this invoice ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>rate_plan/rate_plan_list.php?v_id=' + Id;
  }
}
  
  $( document ).ready(function() {
  setTimeout(function() {
      $("#me").hide(700);
      $("#you").hide(700);
      $("#me_void").hide(700);
  }, 7000);

var tablecheck=$('.rt_pln_lists').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

   $('#inv_no_filter').on( 'keyup', function () {
    tablecheck
        .columns( 0 )
        .search( this.value )
        .draw();
} );

 $('#inv_date_filter').on( 'change', function () {
    var d = new Date(this.value),
    month = '' + (d.getMonth() + 1),
    day = '' + d.getDate(),
    year = d.getFullYear();

    if (month.length < 2) 
        month = '0' + month;
    if (day.length < 2) 
        day = '0' + day;

    var fd = [day, month, year].join('-');

    // alert(fd);

    tablecheck
        .columns( 1 )
        .search( fd )
        .draw();
} );

});
 
 /*$('#searchleed').on('click', function () {

          var agentid = $('#txtagent').val();
          var checklistdate =$('#datefilterforchecklist').val();
        var contact = $('#txtcontactno').val();
         // alert(agentid);
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."booking/ajax_agent_search.php"; ?>',
          
          data: {agentid : agentid,checklistdate : checklistdate,contact : contact},
          success: function(data){
            $('#searchchecklist').html(data);
           
          },
         
        });
        });*/


</script>

<script type="text/javascript">
  $(document).ready(function(){
    
  });
</script>

<?php include('../footer.php'); ?>