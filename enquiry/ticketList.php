<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

include(ROOT_PATH.'language/'.$lang_code_global.'/lang_floor_list.php');
$delinfo = 'none';
$addinfo = 'none';
$msg = "";

if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0){
  $sqlx= "DELETE FROM `ticket` WHERE tid = ".$_GET['id'];
  mysql_query($sqlx, $link); 
  $delinfo = 'block';
}

if(isset($_GET['m']) && $_GET['m'] == 'add'){
  $addinfo = 'block';
  $msg = "Ticket Added Successfully";
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){
  $addinfo = 'block';
  $msg = "Ticket Updated Successfully";
}
?>

<section class="content-header">
  <h1 style="margin-left:30px;">Ticket List</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active">Tickets</li>
    <li class="active">Ticket List</li>
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>enquiry/addTicket.php" data-original-title="Add Ticket"><i class="fa fa-plus"></i></a> 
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
      Ticket deleted successfully. </div>
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> Success!</h4>
      <?php echo $msg; ?> </div>
   
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Lost & Found Ticket List</h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body bdr-0 input-main bdr-table dt-none margin-top-50">
        <table class="table sakotable table-bordered table-striped dt-responsive" style="border:0 !important;border:1px solid #cccccc2e !important;">
          <thead>
            <tr>
              <th>Ticket No</th>
              <th>Enquiry No</th>
              <th style="min-width:150px;">Date and Time</th>
              <th>Location</th>
              <th>Item Category</th>
              <th>Found By</th>
              <th  style="min-width:150px;">Date and Time Found</th>
              <th>Owner Details</th>
              <th>Owner Phone</th>
              <th>Action Taken</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
        <?php
        $result = mysql_query("SELECT t.*, e.enquiry_no, c.title as category_title FROM ticket t 
                                INNER JOIN enquiry e ON t.enquiry_id = e.eid 
                                INNER JOIN enquiry_category c ON t.item_category = c.ecid 
                                ORDER BY tid DESC", $link);
        while($row = mysql_fetch_array($result)){ ?>
            <tr>
              <td><?php echo $row['ticket_no']; ?></td>
              <td><?php echo $row['enquiry_no']; ?></td>
              <td><?php echo $row['date_time']; ?></td>
              <td><?php echo $row['location']; ?></td>
              <td><?php echo $row['category_title']; ?></td>
              <td><?php echo $row['found_by']; ?></td>
              <td><?php echo $row['date_time_found']; ?></td>
              <td><?php echo $row['owner_details']; ?></td>
              <td><?php echo $row['owner_phone']; ?></td>
              <td><?php echo $row['action_taken']; ?></td>
              <td><?php echo $row['status']; ?></td>
              <td>
                <div style="display:flex;">
                    <a class="btn btn-success" style="background :#5d7fd2 !important;" data-toggle="tooltip" href="javascript:;" onclick="$('#ticket_<?php echo $row['tid']; ?>').modal('show');" data-original-title="View"><i class="fa fa-eye"></i></a> 
                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>enquiry/addTicket.php?id=<?php echo $row['tid']; ?>" data-original-title="Edit"><i class="fa fa-pencil"></i></a> 
                <a class="btn btn-danger" data-toggle="tooltip" onclick="deleteTicket(<?php echo $row['tid']; ?>);" href="javascript:;" data-original-title="Delete"><i class="fa fa-trash-o"></i></a>
                </div>
                <div id="ticket_<?php echo $row['tid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header orange_header">
                        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                        <h3 class="modal-title">Ticket</h3>
                      </div>
                      <div class="modal-body model_view" align="center">&nbsp;
                        <div class="model_title"><?php echo $row['ticket_no']; ?></div>
                      </div>
                      <div class="modal-body">
                        <h3 style="text-decoration:underline;">Details Information</h3>
                        <div class="row">
                          <div class="col-xs-12 jaz"> 
                            <table class="table tablcss">
                              <tbody>
                                <tr>
                                  <td><b>Ticket No :</b></td>
                                  <td><?php echo $row['ticket_no']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Enquiry No :</b></td>
                                  <td><?php echo $row['enquiry_no']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Date and Time :</b></td>
                                  <td><?php echo $row['date_time']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Location :</b></td>
                                  <td><?php echo $row['location']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Item Category :</b></td>
                                  <td><?php echo $row['category_title']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Found By :</b></td>
                                  <td><?php echo $row['found_by']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Date and Time Found :</b></td>
                                  <td><?php echo $row['date_time_found']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Owner Details :</b></td>
                                  <td><?php echo $row['owner_details']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Owner Phone :</b></td>
                                  <td><?php echo $row['owner_phone']; ?></td>
                                </tr>
                                <tr>
                                  <td><b>Action Taken :</b></td>
                                  <td><?php echo $row['action_taken']; ?></td>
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
          <!--    <th>Ticket No</th>-->
          <!--    <th>Enquiry No</th>-->
          <!--    <th>Date and Time</th>-->
          <!--    <th>Location</th>-->
          <!--    <th>Item Category</th>-->
          <!--    <th>Found By</th>-->
          <!--    <th>Date and Time Found</th>-->
          <!--    <th>Owner Details</th>-->
          <!--    <th>Owner Phone</th>-->
          <!--    <th>Action Taken</th>-->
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
function deleteTicket(Id){
  var iAnswer = confirm("Are you sure you want to delete this Ticket ?");
  if(iAnswer){
    window.location = '<?php echo WEB_URL; ?>enquiry/ticketList.php?id=' + Id;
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
