<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

// $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Enquiry Settings'",$link);
// if($_SESSION['login_type'] != 5) {
//   if($accs_row = mysql_fetch_array($accs_qry)){
//     if($accs_row['list'] == 1) {      
//     } else {
//       header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//     }
//   } else {
//     header("Location: " . WEB_URL . "dashboard.php?ad=acd");
//   }
// }

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_floor_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Enquiry Settings'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      if(gw_num($accs_row['delete']) == 1) {      
      } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }

  $sqlx= "DELETE FROM `enquiry` WHERE eid = ".$_GET['id'];
  mysql_query($sqlx,$link); 
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Enquiry Added Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Enquiry Updated Successfully";
}
?>

<section class="content-header">
  <h1 style="margin-left:30px;">Enquiry List</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Enquiries</li>
    <li class="active">Enquiry List</li>
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>enquiry/addEnquiry.php" data-original-title="Add Enquiry"><i class="fa fa-plus"></i></a> 
    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="Dashboard"><i class="fa fa-dashboard"></i></a> 
  </div>
</section>

<!-- Main content -->
<section class="content">
<div class="row">
  <div class="col-xs-12">
    <div id="me" class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i> Delete!</h4>
      Enquiry deleted successfully. </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> Success!</h4>
      <?php echo $msg; ?> </div>
   
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Enquiry List</h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body bdr-0 input-main bdr-table dt-none margin-top-50" >
        <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>Enquiry No</th>
              <th style="min-width:150px;">Date and Time</th>
              <th>Made By</th>
              <th>Phone Number</th>
              <th>Location</th>
              <th>Email</th>
              <th>Details</th>
              <th>Action Taken</th>
              <th>Item Category</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
        <?php
        $result = mysql_query("SELECT e.*, c.title as category_title FROM enquiry e INNER JOIN enquiry_category c ON e.category_id = c.ecid ORDER BY eid DESC", $link);
        while($row = mysql_fetch_array($result)){ ?>
            <tr>
              <td><?php echo $row['enquiry_no']; ?></td>
              <td><?php echo $row['date_time']; ?></td>
              <td><?php echo $row['made_by']; ?></td>
              <td><?php echo $row['phone_number']; ?></td>
              <td><?php echo $row['location']; ?></td>
              <td><?php echo $row['email']; ?></td>
              <td><?php echo $row['details']; ?></td>
              <td><?php echo $row['action_taken']; ?></td>
              <td><?php echo $row['category_title']; ?></td>
              <td><?php echo $row['status']; ?></td>
              <td>
               <div style="display:flex;">
                    <a class="btn btn-success" style="background :#5d7fd2 !important;" data-toggle="tooltip" href="javascript:;" onclick="$('#enquiry_<?php echo $row['eid']; ?>').modal('show');" data-original-title="View"><i class="fa fa-eye"></i></a> 
                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>enquiry/addEnquiry.php?id=<?php echo $row['eid']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a> 
                <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteEnquiry(<?php echo $row['eid']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
               </div>
                <div id="enquiry_<?php echo $row['eid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header orange_header">
                        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                        <h3 class="modal-title">Enquiry</h3>
                      </div>
                      <div class="modal-body model_view" align="center">&nbsp;
                        <div class="model_title"><?php echo $row['made_by']; ?></div>
                      </div>
                      <div class="modal-body">
                        <h3 style="text-decoration:underline;">Details Information</h3>
                        <div class="row">
                          <div class="col-xs-12 jaz"> 
                            <table class="table tablcss">
                              <tbody>
                                <tr>
                                  <td><b>Enquiry No :</b></td>
                                  <td><?php echo $row['enquiry_no']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Date and Time :</b></td>
                                  <td><?php echo $row['date_time']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Made By :</b></td>
                                  <td><?php echo $row['made_by']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Phone Number :</b></td>
                                  <td><?php echo $row['phone_number']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Email :</b></td>
                                  <td><?php echo $row['email']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Details :</b></td>
                                  <td><?php echo $row['details']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Action Taken :</b></td>
                                  <td><?php echo $row['action_taken']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Item Category :</b></td>
                                  <td><?php echo $row['category_title']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Status :</b></td>
                                  <td><?php echo $row['status']; ?></td>
                                </tr>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                    <!-- /.modal-content -->
                  </div>
                </div>
              </td>
            </tr>
        <?php } mysql_close($link); ?>
          </tbody>
          <!--<tfoot>-->
          <!--  <tr>-->
          <!--    <th>Enquiry No</th>-->
          <!--    <th>Date and Time</th>-->
          <!--    <th>Made By</th>-->
          <!--    <th>Phone Number</th>-->
          <!--    <th>Location</th>-->
          <!--    <th>Email</th>-->
          <!--    <th>Details</th>-->
          <!--    <th>Action Taken</th>-->
          <!--    <th>Item Category</th>-->
          <!--    <th>Status</th>-->
          <!--    <th>Action</th>-->
          <!--  </tr>-->
          <!--</tfoot>-->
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
function deleteEnquiry(Id){
  var iAnswer = confirm("Are you sure you want to delete this Enquiry ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>enquiry/enquirylist.php?id=' + Id;
  }
}

$(document).ready(function() {
  setTimeout(function() {
      $("#me").hide(300);
      $("#you").hide(300);
  }, 3000);
});
</script>
<?php include('../footer.php'); ?>
