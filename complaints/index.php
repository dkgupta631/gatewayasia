<?php require_once __DIR__ . '/../php_compat.php';

include('../header.php');

if(!isset($_SESSION['objLogin'])){
    header("Location: " . WEB_URL . "logout.php");
    die();
}
$addinfo = 'none';
$msg = "";

$login_type = $_SESSION['login_type'];
$user_id = $_SESSION['objLogin']['user_id'];

if (gw_num($login_type) == 1) {
    
    if (isset($_GET['developer_id'])) {
       
        $developer_id = intval($_GET['developer_id']);

        if (!gw_eq($developer_id , $user_id)) {

            header("Location: " . WEB_URL . "logout.php");
            die();
        }
    } else if(!isset($_GET['utype'])) {

         header("Location: " . WEB_URL . "complaints/index.php?developer_id=" . $user_id);
        die();
    }
    
} else {

    if (isset($_GET['developer_id'])) {
        $developer_id = intval($_GET['developer_id']);
    }
}
if(isset($_GET['id']) && $_GET['id'] != '' && gw_num($_GET['id']) > 0 && isset($_GET['action']) && $_GET['action'] == 'close'){
    $sqlx = "UPDATE `complaints` SET `resolved_status` = 'Close', `is_closed` = 1 WHERE complaint_id = ".$_GET['id'];
    mysql_query($sqlx, $link);
    $addinfo = 'block';
    $msg = "Complaint closed successfully!";
}


$developer_filter = '';
$property_filter = '';
$type_filter = '';

if (isset($_GET['developer_id']) && $_GET['developer_id'] != '') {
    $developer_filter = intval($_GET['developer_id']);
    $filter_sql = " AND c.developer_id = $developer_filter";
} else {
    $filter_sql = '';
}

if (isset($_GET['property_id']) && $_GET['property_id'] != '') {
    $property_filter = intval($_GET['property_id']);
    $filter_sql .= " AND c.property_id = $property_filter";
}

if (isset($_GET['type']) && $_GET['type'] != '') {
    $type_filter = $_GET['type'];
    $filter_sql .= " AND c.complaint_type = '" . mysql_real_escape_string($type_filter) . "'";
}
if (isset($_GET['uid']) && $_GET['uid'] != '') {
    $type_filter = $_GET['uid'];
    $filter_sql .= " AND c.assigned_to_user = '" . mysql_real_escape_string($type_filter) . "'";
}

$developer_options = '';
$property_options = '';
$type_options = '';



    $result = mysql_query("SELECT aid, name, email FROM tbl_add_admin", $link);
    while($row = mysql_fetch_assoc($result)){
        $selected = (gw_eq($developer_filter , $row['aid'])) ? 'selected' : '';
        $developer_options .= '<option value="'.$row['aid'].'" '.$selected.'>'.$row['name'].' ('.$row['email'].')</option>';
    }
    
    $result = mysql_query("SELECT bldid, name FROM tbl_add_building_info", $link);
    while($row = mysql_fetch_assoc($result)){
        $selected = (gw_eq($property_filter , $row['bldid'])) ? 'selected' : '';
        $property_options .= '<option value="'.$row['bldid'].'" '.$selected.'>'.$row['name'].'</option>';
    }
    
    $type_options = '
        <option value="">All Types</option>
        <option value="General" '.($type_filter == 'General' ? 'selected' : '').'>General</option>
        <option value="Specific" '.($type_filter == 'Specific' ? 'selected' : '').'>Specific</option>
    ';

?>

<!-- Content Header (Page header) -->

<section class="content-header">
  <h1> Complaint List </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>/dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
    <li class="active">Complaint List</li>
  </ol>
</section>


<!-- Main content -->
<section class="content">
<div class="row">
  <div class="col-xs-12">
    <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> Success!</h4>
      <?php echo $msg; ?> </div>
    <div align="right" class="topbackplusadd" style="margin-bottom:1%; position:static; margin-top:-42px"> 
      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>complaints/create.php" data-original-title="Add Complaint"><i class="fa fa-plus"></i></a> 
      <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL; ?>dashboard.php" data-original-title="Dashboard"><i class="fa fa-dashboard"></i></a> 
    </div>
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Complaint List</h3>
      </div>
      <div class="box-body input-main bdr-table dt-none">
        <form method="GET" action="" style="margin-bottom:0;">
          <div class="row" style="margin-right:0">
            
            <div class="col-md-4" <?php echo gw_num($login_type) == 1 ? 'style="display:none;"' : ''; ?>>
              <div class="form-group" style="width:100%;">
                <label for="developer_id">Developer:</label>
                <select name="developer_id" id="developer_id" class="form-control" onchange="this.form.submit()">
                  <option value="">All Developers</option>
                  <?php echo $developer_options; ?>
                </select>
              </div>
            </div>
           <?php if(!isset($_GET['uid'])){ ?>
            <div class="col-md-4">
              <div class="form-group" style="width:100%;">
                <label for="property_id">Select Property:</label>
                <select name="property_id" id="property_id" class="form-control" onchange="this.form.submit()">
                  <option value="">All Properties</option>
                  <?php echo $property_options; ?>
                </select>
              </div>
            </div>
            <?php } ?>
            <div class="col-md-4">
    <div class="form-group" style="width:100%;">
        <label for="type">Type:</label>
        <select name="type" id="type" class="form-control" onchange="this.form.submit()">
            <?php echo $type_options; ?>
        </select>
    </div>
</div>

          </div>
        </form>
      </div>
      <div class="box-body input-main bdr-table dt-none" style="margin-top:20px;">
          <table class="table sakotable table-bordered table-striped dt-responsive">
          <thead>
            <tr>
              <th>SLNO</th>
              <th>Complaint Title</th>
              <th>Date of Complaint</th>
              <th>Type</th>
              <th>Complaint Posted By</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
           
            $result = mysql_query("SELECT c.*, ad.name AS developer_name, b.name AS property_name FROM complaints c 
                                   LEFT JOIN tbl_add_admin ad ON c.developer_id = ad.aid 
                                   LEFT JOIN tbl_add_building_info b ON c.property_id = b.bldid 
                                   WHERE 1=1 $filter_sql 
                                   ORDER BY c.complaint_id DESC", $link);
            $sl = 1;
            while($row = mysql_fetch_array($result)){ ?>
            <tr>
              <td><?php echo $sl++; ?></td>
              <td><?php echo $row['complaint_title']; ?></td>
              <td><?php echo $row['date_posted']; ?></td>
              <td><?php echo $row['complaint_type']; ?></td>
              <td><?php echo ucfirst($row['complainant_name']); ?></td>
              <td><?php echo $row['resolved_status'] == 'Open' ? 'Open' : 'Closed'; ?></td>
              <td>
                  <?php if(!isset($_GET['uid'])){ ?>
                <a class="btn btn-primary" data-toggle="tooltip" href="<?php echo WEB_URL;?>complaints/create.php?id=<?php echo $row['complaint_id']; ?>" data-original-title="Edit Complaint"><i class="fa fa-pencil"></i></a> 
                <?php } ?>
                <a class="btn btn-success" data-toggle="tooltip" href="javascript:;" onclick="$('#complaint_view_<?php echo $row['complaint_id']; ?>').modal('show');" data-original-title="View Complaint"><i class="fa fa-eye"></i></a> 
                <?php if(!isset($_GET['uid'])){ ?>
                <a class="btn btn-info" data-toggle="tooltip" href="javascript:;" onclick="openAssignToModal(<?php echo $row['complaint_id']; ?>);" data-original-title="Assign To"><i class="fa fa-user"></i></a> 
                <?php } ?>
                <?php if($row['resolved_status'] == 'Open') { ?>
                <a class="btn btn-warning" data-toggle="tooltip" onclick="closeComplaint(<?php echo $row['complaint_id']; ?>);" href="javascript:;" data-original-title="Close Complaint"><i class="fa fa-times"></i></a>
                <?php } ?>
                <!-- Modal to View Complaint Details -->
            <div id="complaint_view_<?php echo $row['complaint_id']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header orange_header">
                    <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                    <h3 class="modal-title">Complaint Details</h3>
                  </div>
                  <div class="modal-body model_view" align="center">
                    <div class="model_title"><?php echo $row['complaint_title']; ?></div>
                  </div>
                  <div class="modal-body">
                    <h3 style="text-decoration:underline;">Details Information</h3>
                    <div class="row">
                      <div class="col-xs-12">
                        <table class="table tablcss">
                          <tbody>
                            <tr>
                              <td><b>Developer: </b></td>
                              <td><?php echo $row['developer_name']; ?></td>
                            </tr>
                            <tr>
                              <td><b>Property: </b></td>
                              <td><?php echo $row['property_name']; ?></td>
                            </tr>
                            <tr>
                              <td><b>Complaint Title: </b></td>
                              <td><?php echo $row['complaint_title']; ?></td>
                            </tr>
                            <tr>
                              <td><b>Date of Complaint: </b></td>
                              <td><?php echo $row['date_posted']; ?></td>
                            </tr>
                            <tr>
                              <td><b>Type: </b></td>
                              <td><?php echo $row['complaint_type']; ?></td>
                            </tr>
                            <tr>
                              <td><b>Complaint Posted By: </b></td>
                              <td><?php echo ucfirst($row['complainant_name']); ?></td>
                            </tr>
                            <tr>
                              <td><b>Priority: </b></td>
                              <td><?php echo ucfirst($row['priority']); ?></td>
                            </tr>
                            <tr>
                              <td><b>Assigned To: </b></td>
                              <td><?php echo ucfirst($row['assigned_to']); ?></td>
                            </tr>
                            <tr>
                              <td><b>Status: </b></td>
                              <td><?php echo $row['resolved_status'] == 'Open' ? 'Open' : 'Closed'; ?></td>
                            </tr>
                            <tr>
                              <td><b>Details: </b></td>
                              <td><?php echo nl2br($row['complaint_details']); ?></td>
                            </tr>
                            <?php if (!empty($row['upload_image1']) || !empty($row['upload_image2']) || !empty($row['upload_image3'])): ?>
                            <tr>
                              <td><b>Uploaded Images: </b></td>
                              <td>
                                <?php if(!empty($row['upload_image1'])): ?>
                                  <img src="../uploads/complaints/<?php echo $row['upload_image1']; ?>" alt="Image 1" style="width:150px; margin-right:10px;">
                                <?php endif; ?>
                                <?php if(!empty($row['upload_image2'])): ?>
                                  <img src="../uploads/complaints/<?php echo $row['upload_image2']; ?>" alt="Image 2" style="width:150px; margin-right:10px;">
                                <?php endif; ?>
                                <?php if(!empty($row['upload_image3'])): ?>
                                  <img src="../uploads/complaints/<?php echo $row['upload_image3']; ?>" alt="Image 3" style="width:150px;">
                                <?php endif; ?>
                              </td>
                            </tr>
                            <?php endif; ?>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
                <!-- /.modal-content -->
              </div>
            </div>
            <!-- End of Modal -->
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

<!-- Modal for Assign To -->
<div id="assignToModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="assignToModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header orange_header">
        <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
        <h3 class="modal-title">Assign To</h3>
      </div>
      <form id="assignToForm" method="post">
    <div class="modal-body">
        <div class="form-group">
            <label for="assigned_to">Assign To:</label>
            <select name="assigned_to" id="assigned_to" class="form-control" onchange="toggleOtherAssigned()">
                <option value="" selected>--- Select ---</option>
                <option value="House Keeping">House Keeping</option>
                <option value="Staff">Staff</option>
                <option value="Security Desk">Security Desk</option>
                <option value="Laundry Desk">Laundry</option>
                <option value="Maintenance">Maintenance</option>
                <option value="Developer">Developer / Builder</option>
                <option value="Others">Others</option>
            </select>
        </div>

        <div class="form-group" id="staffDropdownGroup" style="display: none;">
            <label for="assigned_staff">Assign Staff:</label>
            <select name="assigned_staff" id="assigned_staff" class="form-control">
                <option value="">--- Select Staff ---</option>
            </select>
        </div>

        <div class="form-group" id="otherAssignedGroup" style="display: none;">
            <label for="other_assigned">Specify Other:</label>
            <input type="text" name="other_assigned" id="other_assigned" class="form-control">
        </div>
    </div>

    <div class="modal-footer">
        <input type="hidden" name="complaint_id" id="complaint_id">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save changes</button>
    </div>
</form>

    </div>
  </div>
</div>

<script type="text/javascript">
function closeComplaint(complaintId){
    var iAnswer = confirm("Are you sure you want to close this complaint?");
    if(iAnswer){
        window.location = 'index.php?id=' + complaintId + '&action=close';
    }
}

function openAssignToModal(complaintId) {
    $.ajax({
        url: 'get_assigned_to.php',
        method: 'GET',
        data: { complaint_id: complaintId },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#assigned_to').val(response.assigned_to);
                
                if (response.assigned_to === 'Others') {
                    $('#otherAssignedGroup').show();
                    $('#other_assigned').val(response.other_assigned);
                    $('#staffDropdownGroup').hide();
                } else {
                    $('#otherAssignedGroup').hide();
                    $('#other_assigned').val('');
                    $('#staffDropdownGroup').show();


                    $('#assigned_staff').empty();
                    $('#assigned_staff').append('<option value="" selected>--- Select Staff ---</option>');

                    if (response.assigned_to_user && response.assigned_to_user.uid) {

                        $('#assigned_staff').append('<option value="' + response.assigned_to_user.uid + '" selected>' + response.assigned_to_user.uname + '</option>');
                    }
                }
            } else {

                $('#assigned_staff').empty();
                $('#assigned_staff').append('<option value="" selected>--- Select Staff ---</option>');
            }

            $('#complaint_id').val(complaintId);
            $('#assignToModal').modal('show');
        },
        error: function() {
            alert('An error occurred while fetching complaint details.');
        }
    });
}




function toggleOtherAssigned() {
    var assignedTo = $('#assigned_to').val();
    if (assignedTo === 'Others') {
        $('#otherAssignedGroup').show();
    } else {
        $('#otherAssignedGroup').hide();
        $('#other_assigned').val('');
    }
}


$('#assignToForm').on('submit', function(event) {
    event.preventDefault();
    var formData = $(this).serialize();
    $.post('assign_to.php', formData, function(response) {
        alert('Assigned successfully');
        $('#assignToModal').modal('hide');
        //location.reload(); 
    });
});
$(document).ready(function() {
    $('#assigned_to').change(function() {
        var assignedTo = $(this).val();
        
        if (assignedTo === 'Others') {
            $('#otherAssignedGroup').show();
            $('#staffDropdownGroup').hide();
        } else {
            $('#otherAssignedGroup').hide();
            if (assignedTo !== '') {

                $.ajax({
                    url: 'get_staff_by_role.php',
                    type: 'GET',
                    data: { assigned_to: assignedTo },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $('#staffDropdownGroup').show();
                            $('#assigned_staff').empty(); 
                            $('#assigned_staff').append('<option value="">--- Select Staff ---</option>'); 
                            
                            $.each(response.users, function(index, user) {
                                $('#assigned_staff').append('<option value="' + user.uid + '">' + user.name + '</option>');
                            });
                        } else {
                            $('#staffDropdownGroup').hide(); 
                        }
                    },
                    error: function() {
                        alert('Failed to fetch staff data.');
                    }
                });
            } else {
                $('#staffDropdownGroup').hide();
            }
        }
    });
});



</script>

<?php include('../footer.php'); ?>
