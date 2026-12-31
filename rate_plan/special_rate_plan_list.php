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

// $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Special Rate Plan'",$link);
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
if(isset($_GET['d_id']) && $_GET['d_id'] != '' && gw_num($_GET['d_id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Special Rate Plan'",$link);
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

  $sqlx= "DELETE FROM `special_rate_plan` WHERE special_rate_id = ".$_GET['d_id'];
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

$form_url = WEB_URL . "rate_plan/special_rate_plan_list.php";
?>
<!-- Content Header (Page header) -->
<style>
    .content-header > .breadcrumb {
        right:170px;
    }
</style>
<section class="content-header gj_srt_pln_sec">
  <h1>Special Rate Plan</h1>

  <ol class="breadcrumb" style="margin-right: 30px">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
    
  <li class="active">Special Rate Plan List</li>
  </ol>
  <div class="topbackplusadd">
    <a class="btn btn-primary gj_add_deal_but"  style="width:fit-content; padding:2px 10px !Important; font-size:14px !important;" data-toggle="tooltip" href="<?php echo WEB_URL.'rate_plan/add_special_rate_plan.php'; ?>" data-original-title="Generate Special Rate Plan">Generate Special Rate Plan</a>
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
        <h3 class="box-title">Special Rate Plan</h3>
      </div>
      <!-- /.box-header -->
      

      <div class="box-body bdr-0 input-main bdr-table dt-none  margin-top-50">       
        <table class="table checklists rt_pln_lists table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>Profile Name</th>
              <th>Rate Plan</th>
              <!-- <th>Rate Plan Name</th> -->
              <th>From Date</th>
              <th>To Date</th>
              <th>Base Rate</th>
              <th>Status</th>
              <th>Action</th>              
            </tr>
          </thead>
          <tbody id="searchchecklist">
            <?php
              $hs_del_qry = '';
              

            $result = mysql_query("SELECT a.* FROM special_rate_plan as a WHERE a.special_rate_id IS NOT NULL".$hs_del_qry);
            
            while($row = mysql_fetch_array($result)){
              $profile_name = '------';
              $rate_plan_name = '------';
              $up_all_qry = mysql_query("SELECT a.* FROM unit_profiles as a WHERE a.unit_profile_id='$row[unit_profile_id]'");
              if ($up_all_row = mysql_fetch_array($up_all_qry)) {
                $profile_name = $up_all_row['profile_name'];
              }

              $rp_all_qry = mysql_query("SELECT a.* FROM rate_plan as a WHERE a.rate_plan_id='$row[rate_plan_id]'");
              if ($rp_row = mysql_fetch_array($rp_all_qry)) {
                $rate_plan_name = $rp_row['rate_plan_name'];
              }
            ?>
            <tr>
              <td>
                <?php echo $profile_name; ?>
              </td>

              <td>
                <?php echo $rate_plan_name; ?>
              </td>

              <td><?php echo gw_date('d-m-Y', gw_strtotime($row['from_date'])); ?></td>

              <td><?php echo gw_date('d-m-Y', gw_strtotime($row['to_date'])); ?></td>
              
              <td>
                $ <?php echo gw_number_format((float)$row['base_rate'], 2, '.', ','); ?>
              </td>

              <td>
                <?php  
                  if(gw_num($row['status']) == 1) {
                    echo 'Active';
                  } else {
                    echo 'Deactive';                    
                  }
                ?>
              </td>  

              <td>
                  <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL.'rate_plan/add_special_rate_plan.php?id='.$row['special_rate_id']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a>

                  <!-- <a class="btn btn-success" data-toggle="tooltip" href="<?php echo WEB_URL.'rate_plan/view_rate_plan.php?id='.$row['unit_profile_id']; ?>" data-original-title="View"><i class="fa fa-eye"></i></a> -->

                  <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteRatePlan(<?php echo $row['special_rate_id']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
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
    var iAnswer = confirm("Are you sure you want to delete this special rate plan ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>rate_plan/special_rate_plan_list.php?d_id=' + Id;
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