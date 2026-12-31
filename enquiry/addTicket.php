<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
if(!isset($_SESSION['objLogin'])){
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$success = "none";
$date_time = '';
$location = '';
$item_category = '';
$found_by = '';
$date_time_found = '';
$owner_details = '';
$owner_phone = '';
$action_taken = '';
$attachments = [];
$status = 'Open';
$title = 'Create Ticket';
$button_text = 'Save';
$successful_msg = "Ticket Created Successfully";
$form_url = WEB_URL . "enquiry/addTicket.php";
$id="";
$hdnid="0";
$enquiry_id="";

function generateTicketNo($link) {
    $year = gw_date('Y');
    $result = mysql_query("SELECT MAX(tid) as max_id FROM ticket", $link);
    $next_id = 1;
    if ($row = mysql_fetch_array($result)) {
        $next_id = gw_num($row['max_id']) + 1;
    }
    return "TKT_" . $year . '/' . str_pad($next_id, 4, '0', STR_PAD_LEFT);
}

$ticket_no = generateTicketNo($link);

if(isset($_POST['txtFoundBy'])){
    $upload_dir = "../uploads/enquiry/";
    $attachments = [];

    if (isset($_POST['existing_attachments'])) {
        foreach ($_POST['existing_attachments'] as $existing_attachment) {
            $attachments[] = $existing_attachment;
        }
    }

    for($i = 0; gw_num($i) < gw_count($_FILES['attachments']['name']); $i++) {
        if(isset($_FILES['attachments']['name'][$i]) && $_FILES['attachments']['name'][$i] != '') {
            $unique_name = uniqid() . '_' . basename($_FILES['attachments']['name'][$i]);
            $target_file = $upload_dir . $unique_name;
            if(move_uploaded_file($_FILES['attachments']['tmp_name'][$i], $target_file)) {
                $attachments[] = $target_file;
            }
        }
    }

    $attachments_serialized = serialize($attachments);

    if(isset($_POST['hdn']) && $_POST['hdn'] == '0'){
        $sql = "INSERT INTO `ticket`(`ticket_no`, `enquiry_id`, `date_time`, `location`, `item_category`, `found_by`, `date_time_found`, `owner_details`, `owner_phone`, `action_taken`, `attachments`, `status`) 
                VALUES('".$ticket_no."', '".$_POST['ddlEnquiry']."', '".$_POST['txtDateTime']."', '".$_POST['txtLocation']."', '".$_POST['ddlCategory']."', '".$_POST['txtFoundBy']."', '".$_POST['txtDateTimeFound']."', '".$_POST['txtOwnerDetails']."', '".$_POST['txtOwnerPhone']."', '".$_POST['txtActionTaken']."', '".$attachments_serialized."', '".$_POST['ddlStatus']."')";
        mysql_query($sql, $link);
        
        if($_POST['ddlStatus'] == 'Closed') {
            $enquiry_id = $_POST['ddlEnquiry'];
            mysql_query("UPDATE `enquiry` SET `status`='Closed' WHERE `eid`='".$enquiry_id."'", $link);
        }

        mysql_close($link);
        $url = WEB_URL . 'enquiry/ticketList.php?m=add';
        header("Location: $url");
    } else {
        $result = mysql_query("SELECT `attachments` FROM `ticket` WHERE `tid` = '".$_GET['id']."'", $link);
        $row = mysql_fetch_assoc($result);
        $old_attachments = unserialize($row['attachments']);
        
        foreach ($old_attachments as $old_attachment) {
            if (!gw_in_array($old_attachment, $attachments)) {
                unlink($old_attachment);
            }
        }

        $sql = "UPDATE `ticket` SET `enquiry_id`='".$_POST['ddlEnquiry']."', `date_time`='".$_POST['txtDateTime']."', `location`='".$_POST['txtLocation']."', `item_category`='".$_POST['ddlCategory']."', `found_by`='".$_POST['txtFoundBy']."', `date_time_found`='".$_POST['txtDateTimeFound']."', `owner_details`='".$_POST['txtOwnerDetails']."', `owner_phone`='".$_POST['txtOwnerPhone']."', `action_taken`='".$_POST['txtActionTaken']."', `attachments`='".$attachments_serialized."', `status`='".$_POST['ddlStatus']."' WHERE `tid`='".$_GET['id']."'";
        mysql_query($sql, $link);
        
        if($_POST['ddlStatus'] == 'Closed') {
            $enquiry_id = $_POST['ddlEnquiry'];
            mysql_query("UPDATE `enquiry` SET `status`='Closed' WHERE `eid`='".$enquiry_id."'", $link);
        }

        $url = WEB_URL . 'enquiry/ticketList.php?m=up';
        header("Location: $url");
    }

    $success = "block";
}

if(isset($_GET['id']) && $_GET['id'] != ''){
    $result = mysql_query("SELECT * FROM `ticket` WHERE `tid` = '" . $_GET['id'] . "'", $link);
    while($row = mysql_fetch_array($result)){
        $enquiry_id = $row['enquiry_id'];
        $date_time = $row['date_time'];
        $location = $row['location'];
        $item_category = $row['item_category'];
        $found_by = $row['found_by'];
        $date_time_found = $row['date_time_found'];
        $owner_details = $row['owner_details'];
        $owner_phone = $row['owner_phone'];
        $action_taken = $row['action_taken'];
        $attachments = unserialize($row['attachments']);
        $status = $row['status'];
        $hdnid = $_GET['id'];
        $title = 'Update Ticket';
        $button_text = 'Update';
        $successful_msg = "Ticket Updated Successfully";
        $form_url = WEB_URL . "enquiry/addTicket.php?id=".$_GET['id'];
    }
}

if(isset($_GET['mode']) && $_GET['mode'] == 'view'){
    $title = 'View Ticket Details';
}
?>
<!-- Content Header (Page header) -->
<section class="content-header">
    <h1><?php echo $title; ?></h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Tickets</li>
        <li class="active"><?php echo $title; ?></li>
    </ol>
</section>

<!-- Main content -->
<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title"><?php echo $title; ?></h3>
                </div>
                <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="ddlEnquiry">Select Enquiry:</label>
                            <select name="ddlEnquiry" id="ddlEnquiry" class="form-control" onchange="populateEnquiryDetails(this.value);">
                                <option value="">--Select Enquiry--</option>
                                <?php 
                                $result_enquiry = mysql_query("SELECT * FROM `enquiry` WHERE `status` = 'Pending' OR `eid` = '" . $enquiry_id . "'", $link);
                                while($row_enquiry = mysql_fetch_array($result_enquiry)) {
                                    echo '<option value="'.$row_enquiry['eid'].'" '.(gw_eq($row_enquiry['eid'] , $enquiry_id) ? 'selected' : '').'>'.$row_enquiry['enquiry_no'].'</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="txtDateTime">Date and Time:</label>
                            <input type="datetime-local" name="txtDateTime" value="<?php echo $date_time;?>" id="txtDateTime" class="form-control" readonly />
                        </div>
                        <div class="form-group">
                            <label for="txtLocation">Location:</label>
                            <input type="text" name="txtLocation" value="<?php echo $location;?>" id="txtLocation" class="form-control" readonly />
                        </div>
                        <div class="form-group">
                            <label for="ddlCategory">Item Category:</label>
                            <select name="ddlCategory" id="ddlCategory" class="form-control" disabled>
                                <option value="">--Select Enquiry First--</option>
                                <?php 
                                $result_category = mysql_query("SELECT * FROM `enquiry_category` WHERE `status` = 1", $link);
                                while($row_category = mysql_fetch_array($result_category)) {
                                    echo '<option value="'.$row_category['ecid'].'" '.(gw_eq($row_category['ecid'] , $item_category) ? 'selected' : '').'>'.$row_category['title'].'</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="txtFoundBy">Found By:</label>
                            <input type="text" name="txtFoundBy" value="<?php echo $found_by;?>" id="txtFoundBy" class="form-control" />
                        </div>
                        <div class="form-group">
                            <label for="txtDateTimeFound">Date and Time Found:</label>
                            <input type="datetime-local" name="txtDateTimeFound" value="<?php echo $date_time_found;?>" id="txtDateTimeFound" class="form-control" />
                        </div>
                        <div class="form-group">
                            <label for="txtOwnerDetails">Owner Details:</label>
                            <input type="text" name="txtOwnerDetails" value="<?php echo $owner_details;?>" id="txtOwnerDetails" class="form-control" />
                        </div>
                        <div class="form-group">
                            <label for="txtOwnerPhone">Owner Telephone No:</label>
                            <input type="text" name="txtOwnerPhone" value="<?php echo $owner_phone;?>" id="txtOwnerPhone" class="form-control" />
                        </div>
                        <div class="form-group">
                            <label for="txtActionTaken">Action Taken:</label>
                            <input type="text" name="txtActionTaken" value="<?php echo $action_taken;?>" id="txtActionTaken" class="form-control" />
                        </div>
<div class="form-group">
    <label for="attachments">Attach Document:</label>
    <div id="attachment-container">
        <?php
        if (!empty($attachments)) {
            foreach ($attachments as $key => $attachment) {
                echo '<div class="attachment">';
                echo '<input type="file" name="attachments[]" class="form-control" />';
                echo '<input type="hidden" name="existing_attachments[]" value="'.$attachment.'"/>';
                if (gw_num($key) > 0) {
                    echo '<a href="javascript:;" onclick="removeAttachment(this);" class="btn btn-danger"><i class="fa fa-minus"></i></a>';
                }
                echo '<a href="'.$attachment.'" class="btn btn-info" onclick="showImagePopup(event, \''.$attachment.'\');"><i class="fa fa-eye"></i></a>';
                echo '</div>';
            }
            if(gw_count($attachments) < 5) {
                echo '<div class="attachment">';
                echo '<input type="file" name="attachments[]" class="form-control" />';
                echo '<a href="javascript:;" onclick="addAttachment();" class="btn btn-success"><i class="fa fa-plus"></i></a>';
                echo '</div>';
            }
        } else {
            echo '<div class="attachment">';
            echo '<input type="file" name="attachments[]" class="form-control" />';
            echo '<a href="javascript:;" onclick="addAttachment();" class="btn btn-success"><i class="fa fa-plus"></i></a>';
            echo '</div>';
        }
        ?>
    </div>
</div>



                        <div class="form-group">
                            <label for="ddlStatus">Ticket Status:</label>
                            <select name="ddlStatus" id="ddlStatus" class="form-control">
                                <option value="Open" <?php echo $status == 'Open' ? 'selected' : '';?>>Open</option>
                                <option value="Closed" <?php echo $status == 'Closed' ? 'selected' : '';?>>Closed</option>
                            </select>
                        </div>
                    </div>
                    <div class="box-footer">
                        <input type="submit" name="submit" class="btn btn-primary" value="<?php echo $button_text; ?>"/>
                    </div>
                    <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
                </form>
            </div>
        </div>
    </div>
</section>

<script type="text/javascript">
function validateMe(){
    if($("#ddlEnquiry").val() == ''){
        alert("Enquiry Required !!!");
        $("#ddlEnquiry").focus();
        return false;
    }
    else if($("#txtFoundBy").val() == ''){
        alert("Found By Required !!!");
        $("#txtFoundBy").focus();
        return false;
    }
    else if($("#txtOwnerPhone").val() == ''){
        alert("Owner Telephone No Required !!!");
        $("#txtOwnerPhone").focus();
        return false;
    }
    else{
        return true;
    }
}

function populateEnquiryDetails(enquiryId) {
    if(enquiryId) {
        $.ajax({
            url: 'getEnquiryDetails.php',
            type: 'POST',
            data: {enquiry_id: enquiryId},
            success: function(response) {
                var data = JSON.parse(response);
                $('#txtDateTime').val(data.date_time);
                $('#txtLocation').val(data.location);
                $('#ddlCategory').val(data.category_id);
                $('#ddlCategory').prop('disabled', false);
            }
        });
    } else {
        $('#txtDateTime').val('');
        $('#txtLocation').val('');
        $('#ddlCategory').val('');
        $('#ddlCategory').prop('disabled', true);
    }
}
function addAttachment() {
    var attachmentCount = $('#attachment-container .attachment').length;
    if (attachmentCount < 5) {
        var attachmentHtml = '<div class="attachment"><input type="file" name="attachments[]" class="form-control" />';
        if (attachmentCount > 0) {
            attachmentHtml += '<a href="javascript:;" onclick="removeAttachment(this);" class="btn btn-danger"><i class="fa fa-minus"></i></a>';
        }
        attachmentHtml += '</div>';
        $('#attachment-container').append(attachmentHtml);

        if (attachmentCount === 0) {
            $('#attachment-container .attachment:last-child .btn-success').remove();
        }
    } else {
        alert('You can only add up to 5 attachments.');
    }
}

function removeAttachment(element) {
    $(element).parent().remove();
    var attachmentCount = $('#attachment-container .attachment').length;
    if (attachmentCount === 1) {
        $('#attachment-container .attachment .btn-danger').remove();
    }
}

function showImagePopup(event, imageUrl) {
    event.preventDefault();
    var img = new Image();
    img.src = imageUrl;
    var popup = window.open("", "_blank", "width=600,height=400");
    popup.document.write(img.outerHTML);
    popup.document.close();
}


</script>
