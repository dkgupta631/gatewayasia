<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include('../utility/common.php');

if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}
//  echo "<pre>";
//  print_r($_SESSION);die;
$session = $_SESSION['objLogin'];
$created_user_type = isset($_SESSION['login_type']) ? $_SESSION['login_type'] : 0;
$created_user = isset($_SESSION['objLogin']['user_id']) ? $_SESSION['objLogin']['user_id'] : 0;
$complaint_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$developer_id = '';
$property_id = '';
$complaint_type = 'General';
$sub_type = '';
$other_sub_type = '';
$form_url = WEB_URL . "complaints/create.php";
$date_posted = gw_date('Y-m-d'); 
$complainant_name = '';
$complaint_title = '';
$complaint_details = '';
$priority = 'Low';
$assigned_to = '';
$other_assigned = '';
$image_path1 = '';
$image_path2 = '';
$image_path3 = '';
$resolved_status = 'Open';
$closed_remarks = '';
$is_closed = 0;
$contract_id = '';
$building_info = '';
$floor_info = '';
$unit_info = '';

if (gw_num($complaint_id) > 0) {
    $query = "SELECT * FROM complaints WHERE complaint_id = '$complaint_id'";
    $result = mysql_query($query, $link);
    if ($row = mysql_fetch_assoc($result)) {
        $developer_id = $row['developer_id'];
        $property_id = $row['property_id'];
        $complaint_type = $row['complaint_type'];
        $sub_type = $row['sub_type'];
        $other_sub_type = $row['other_sub_type'];
        $date_posted = $row['date_posted'];
        $complainant_name = $row['complainant_name'];
        $complaint_title = $row['complaint_title'];
        $complaint_details = $row['complaint_details'];
        $priority = $row['priority'];
        $assigned_to = $row['assigned_to'];
        $other_assigned = $row['other_assigned'];
        $image_path1 = $row['upload_image1'];
        $image_path2 = $row['upload_image2'];
        $image_path3 = $row['upload_image3'];
        $resolved_status = $row['resolved_status'];
        $closed_remarks = $row['closed_remarks'];
        $is_closed = $row['is_closed'];
        $contract_id = $row['contract_id'];
        $building_info = $row['building_info'];
        $floor_info = $row['floor_info'];
        $unit_info = $row['unit_info'];
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $complaint_id = intval($_POST['complaint_id']);
    $developer_id = intval($_POST['developer_id']);
    $property_id = intval($_POST['property_id']);
    $complaint_type = $_POST['complaint_type'];
    $sub_type = $_POST['sub_type'];
    $other_sub_type = $_POST['other_sub_type'];
    $date_posted = gw_date('Y-m-d');
    $complainant_name = $_POST['complainant_name'];
    $complaint_title = $_POST['complaint_title'];
    $complaint_details = $_POST['complaint_details'];
    $priority = $_POST['priority'];
    $assigned_to = $_POST['assigned_to'];
    $other_assigned = $_POST['other_assigned'];
    $resolved_status = $_POST['resolved_status'];
    $closed_remarks = $_POST['closed_remarks'];
    $is_closed = isset($_POST['is_closed']) ? 1 : 0;
    $contract_id = intval($_POST['contract_id']);
    $building_info = $_POST['building_info'];
    $floor_info = $_POST['floor_info'];
    $unit_info = $_POST['unit_info'];

    if (!empty($_FILES['upload_image1']['name'])) {
        $image_path1 = uploadImage('upload_image1');
    }
    if (!empty($_FILES['upload_image2']['name'])) {
        $image_path2 = uploadImage('upload_image2');
    }
    if (!empty($_FILES['upload_image3']['name'])) {
        $image_path3 = uploadImage('upload_image3');
    }

    if (gw_num($complaint_id) > 0) {
        $sql = "UPDATE complaints SET
                    developer_id = '$developer_id',
                    property_id = '$property_id',
                    complaint_type = '$complaint_type',
                    sub_type = '$sub_type',
                    other_sub_type = '$other_sub_type',
                    date_posted = '$date_posted',
                    complainant_name = '$complainant_name',
                    complaint_title = '$complaint_title',
                    complaint_details = '$complaint_details',
                    priority = '$priority',
                    assigned_to = '$assigned_to',
                    other_assigned = '$other_assigned',
                    upload_image1 = IF('$image_path1' != '', '$image_path1', upload_image1),
                    upload_image2 = IF('$image_path2' != '', '$image_path2', upload_image2),
                    upload_image3 = IF('$image_path3' != '', '$image_path3', upload_image3),
                    resolved_status = '$resolved_status',
                    closed_remarks = '$closed_remarks',
                    is_closed = '$is_closed',
                    contract_id = '$contract_id',
                    building_info = '$building_info',
                    floor_info = '$floor_info',
                    unit_info = '$unit_info'
                WHERE complaint_id = '$complaint_id'";
    } else {
        $sql = "INSERT INTO complaints (
                    developer_id, property_id, complaint_type, sub_type, other_sub_type, date_posted, complainant_name,
                    complaint_title, complaint_details, priority, assigned_to, other_assigned,
                    upload_image1, upload_image2, upload_image3, resolved_status, closed_remarks, is_closed,
                    contract_id, building_info, floor_info, unit_info,created_by
                ) VALUES (
                    '$developer_id', '$property_id', '$complaint_type', '$sub_type', '$other_sub_type', '$date_posted', '$complainant_name',
                    '$complaint_title', '$complaint_details', '$priority', '$assigned_to', '$other_assigned',
                    '$image_path1', '$image_path2', '$image_path3', '$resolved_status', '$closed_remarks', '$is_closed',
                    '$contract_id', '$building_info', '$floor_info', '$unit_info',$created_user
                )";
    }
//echo $sql; die;
    mysql_query($sql, $link);

    header("Location: " . WEB_URL . 'complaints/index.php?m=add');
    die();
}

$developers = [];
$query = "SELECT aid, name, email FROM tbl_add_admin";
$result = mysql_query($query, $link);
while ($row = mysql_fetch_assoc($result)) {
    $developers[] = $row;
}

function uploadImage($input_name) {
    $uploadDir = '../uploads/complaints/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if ((!empty($_FILES[$input_name])) && (gw_num($_FILES[$input_name]['error']) == 0)) {
        $filename = basename($_FILES[$input_name]['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));  
        
        $valid_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        if (gw_in_array($ext, $valid_extensions)) {
            $newfilename = NewGuid() . '.' . $ext;
            $filepath = $uploadDir . $newfilename;
            if (move_uploaded_file($_FILES[$input_name]["tmp_name"], $filepath)) {
                return $newfilename;
            }
        }
    }
    return ''; 
}

function NewGuid() {
    $s = strtoupper(md5(uniqid(rand(), true)));
    return gw_substr($s, 0, 8) . '-' . gw_substr($s, 8, 4) . '-' . gw_substr($s, 12, 4) . '-' . gw_substr($s, 16, 4) . '-' . gw_substr($s, 20);
}
?>


<style>
    .form-group{
        width:100% !important;
        float: unset !important;
        margin: unset !important;
    }
    .mtop{
        margin-top:16px;
    }
    .mandatory-label span {
        color: red;
    }
</style>

<section class="content-header">
    <h1><?php echo gw_num($complaint_id) > 0 ? 'Edit Complaint' : 'Add New Complaint'; ?></h1>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title"><?php echo gw_num($complaint_id) > 0 ? 'Update Complaint' : 'Complaint Form'; ?></h3>
                </div>
                <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="complaint_id" value="<?php echo $complaint_id; ?>">
                    <div class="box-body input-main bdr-table dt-none">
                        <div class="row" style="display:flex; flex-wrap:wrap;">
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="complaint_type">Type:<span>*</span></label>
                                    <select name="complaint_type" id="complaint_type" class="form-control" required>
                                        <option value="General" <?php echo ($complaint_type == 'General') ? 'selected' : ''; ?>>General</option>
                                        <option value="Specific" <?php echo ($complaint_type == 'Specific') ? 'selected' : ''; ?>>Specific</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 mtop" id="sub_type_container" style="display: none;">
                                <div class="form-group mandatory-label">
                                    <label for="sub_type">Sub Type:<span>*</span></label>
                                    <select name="sub_type" id="sub_type" class="form-control">
                                        <option value="Developer" <?php echo ($sub_type == 'Developer') ? 'selected' : ''; ?>>Developer</option>
                                        <option value="Builder" <?php echo ($sub_type == 'Builder') ? 'selected' : ''; ?>>Builder</option>
                                        <option value="Other" <?php echo ($sub_type == 'Other') ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-4 mtop" id="other_sub_type_container" style="display: none;">
                                <div class="form-group mandatory-label">
                                    <label for="other_sub_type">Specify Other:<span>*</span></label>
                                    <input type="text" name="other_sub_type" id="other_sub_type" class="form-control" value="<?php echo $other_sub_type; ?>">
                                </div>
                            </div>

                           <?php

$session = $_SESSION;

if (isset($session['login_type']) && gw_num($session['login_type']) == 1) {
    $user_id = isset($session['objLogin']['user_id']) ? $session['objLogin']['user_id'] : 0;
    $is_disabled = 'disabled';
    
} else {
    $user_id = $developer_id; 
    
    $is_disabled = ''; 
    
}
?>
<div class="col-lg-4 mtop">
    <div class="form-group mandatory-label">
        <label for="developer_id">Select Developer:<span>*</span></label>
        <select name="developer_id_disabled" id="developer_id" class="form-control" disabled required>
            <option value="">Select Developer</option>
            <?php foreach ($developers as $developer): ?>
                <option value="<?php echo $developer['aid']; ?>" <?php echo (gw_eq($user_id , $developer['aid'])) ? 'selected' : ''; ?>>
                    <?php echo $developer['name'] . ' (' . $developer['email'] . ')'; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <?php foreach ($developers as $developer): ?>
            <?php if (gw_eq($user_id , $developer['aid'])): ?>
                <input type="hidden" name="developer_id" value="<?php echo $developer['aid']; ?>">
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>






                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="property_id">Choose Property:<span>*</span></label>
                                    <select name="property_id" id="property_id" class="form-control" required>
                                        <option value="">Select Property</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="complainant_name">Complaint Posted by:<span>*</span></label>
                                    <select name="complainant_name" id="complainant_name" class="form-control" onchange="checkForOwner(this.value)" required>
                                        <option value="tenant" <?php echo (gw_num(strcasecmp($complainant_name, 'tenant')) == 0) ? 'selected' : ''; ?>>Tenant</option>
                                        <option value="owner" <?php echo (gw_num(strcasecmp($complainant_name, 'owner')) == 0) ? 'selected' : ''; ?>>Owner</option>
                                        <option value="dependent" <?php echo (gw_num(strcasecmp($complainant_name, 'dependent')) == 0) ? 'selected' : ''; ?>>Dependent</option>
                                        <option value="staff" <?php echo (gw_num(strcasecmp($complainant_name, 'staff')) == 0) ? 'selected' : ''; ?>>Staff</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label" id="contract_section" style="display: <?php echo (gw_num(strcasecmp($complainant_name, 'owner')) == 0) ? 'block' : 'none'; ?>;">
                                    <label for="contract_id">Select Contract:<span>*</span></label>
                                    <select name="contract_id" id="contract_id" class="form-control" onchange="loadContractDetails(this.value)">
                                        <option value="">Select Contract</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="date">Date:<span>*</span></label>
                                    <input type="date" name="date" id="date" class="form-control" value="<?php echo gw_num($complaint_id) > 0 ? $date_posted : gw_date('Y-m-d'); ?>">
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="building_info">Building Info:<span>*</span></label>
                                    <input type="text" name="building_info" id="building_info" class="form-control" value="<?php echo $building_info; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="floor_info">Floor:<span>*</span></label>
                                    <input type="text" name="floor_info" id="floor_info" class="form-control" value="<?php echo $floor_info; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="unit_info">Unit:<span>*</span></label>
                                    <input type="text" name="unit_info" id="unit_info" class="form-control" value="<?php echo $unit_info; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="complaint_title">Complaint Title:<span>*</span></label>
                                    <input type="text" name="complaint_title" id="complaint_title" class="form-control" value="<?php echo $complaint_title; ?>" required>
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="complaint_details">Complaint Details:<span>*</span></label>
                                    <textarea name="complaint_details" id="complaint_details" class="form-control" required><?php echo $complaint_details; ?></textarea>
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="priority">Priority:<span>*</span></label>
                                    <select name="priority" id="priority" class="form-control" required>
                                        <option value="Low" <?php echo ($priority == 'Low') ? 'selected' : ''; ?>>Low</option>
                                        <option value="Medium" <?php echo ($priority == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                                        <option value="High" <?php echo ($priority == 'High') ? 'selected' : ''; ?>>High</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="assigned_to">Assigned To:<span>*</span></label>
                                    <select name="assigned_to" id="assigned_to" class="form-control" onchange="toggleOthersTextbox()" required>
                                        <option value="House Keeping" <?php echo ($assigned_to == 'House Keeping') ? 'selected' : ''; ?>>House Keeping</option>
                                        <option value="Security Desk" <?php echo ($assigned_to == 'Security Desk') ? 'selected' : ''; ?>>Security Desk</option>
                                        <option value="Maintenance" <?php echo ($assigned_to == 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                                        <option value="Developer / Builder" <?php echo ($assigned_to == 'Developer / Builder') ? 'selected' : ''; ?>>Developer / Builder</option>
                                        <option value="Others" <?php echo ($assigned_to == 'Others') ? 'selected' : ''; ?>>Others</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label" id="others_textbox_section" style="display: <?php echo ($assigned_to == 'Others') ? 'block' : 'none'; ?>;">
                                    <label for="other_assigned">If Others, Specify:<span>*</span></label>
                                    <input type="text" name="other_assigned" id="other_assigned" class="form-control" value="<?php echo $other_assigned; ?>">
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group mandatory-label">
                                    <label for="resolved_status">Resolved Status:<span>*</span></label>
                                    <select name="resolved_status" id="resolved_status" class="form-control" required>
                                        <option value="Open" <?php echo ($resolved_status == 'Open') ? 'selected' : ''; ?>>Open</option>
                                        <option value="Close" <?php echo ($resolved_status == 'Close') ? 'selected' : ''; ?>>Close</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group">
                                    <label for="closed_remarks">Closed Remarks:</label>
                                    <textarea name="closed_remarks" id="closed_remarks" class="form-control"><?php echo $closed_remarks; ?></textarea>
                                </div>
                            </div>
                            <div class="col-lg-8 mtop">
                                <div class="form-group">
                                    <label for="is_closed">Mark the complaint as Closed:</label>
                                    <input style="width:18px; height:18px;" type="checkbox" name="is_closed" id="is_closed" value="1" <?php echo ($is_closed) ? 'checked' : ''; ?>>
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group">
                                    <label for="upload_image1">Upload Image 1:</label>
                                    <input type="file" name="upload_image1" id="upload_image1" class="form-control" onchange="previewImage('image_preview1', event)">
                                    <img id="image_preview1" src="<?php echo !empty($image_path1) ? '../uploads/complaints/' . $image_path1 : ''; ?>" alt="Image Preview 1" style="display:<?php echo !empty($image_path1) ? 'block' : 'none'; ?>; width:150px; margin-top:10px;">
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group">
                                    <label for="upload_image2">Upload Image 2:</label>
                                    <input type="file" name="upload_image2" id="upload_image2" class="form-control" onchange="previewImage('image_preview2', event)">
                                    <img id="image_preview2" src="<?php echo !empty($image_path2) ? '../uploads/complaints/' . $image_path2 : ''; ?>" alt="Image Preview 2" style="display:<?php echo !empty($image_path2) ? 'block' : 'none'; ?>; width:150px; margin-top:10px;">
                                </div>
                            </div>
                            <div class="col-lg-4 mtop">
                                <div class="form-group">
                                    <label for="upload_image3">Upload Image 3:</label>
                                    <input type="file" name="upload_image3" id="upload_image3" class="form-control" onchange="previewImage('image_preview3', event)">
                                    <img id="image_preview3" src="<?php echo !empty($image_path3) ? '../uploads/complaints/' . $image_path3 : ''; ?>" alt="Image Preview 3" style="display:<?php echo !empty($image_path3) ? 'block' : 'none'; ?>; width:150px; margin-top:10px;">
                                </div>
                            </div>
                        </div>
                        <div class="box-footer mtop" style="display:flex; justify-content:center; align-items:center;">
                            <input type="submit" style="margin-left:0 !important;" class="table-form-save-btn mtop" value="<?php echo gw_num($complaint_id) > 0 ? 'Update Complaint' : 'Submit'; ?>">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
function previewImage(previewId, event) {
    var output = document.getElementById(previewId);
    output.src = URL.createObjectURL(event.target.files[0]);
    output.style.display = 'block';
    output.onload = function() {
        URL.revokeObjectURL(output.src)
    }
}

function loadProperties(developerId) {
    if (developerId) {
        developerId = <?php echo $_SESSION['building_id']; ?>;
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'get_properties.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (this.status === 200) {
                document.getElementById('property_id').innerHTML = this.responseText;
                document.getElementById('property_id').value = '<?php echo $property_id; ?>';
                
            }
        };
        xhr.send('developer_id=' + developerId);
    } else {
        document.getElementById('property_id').innerHTML = '<option value="">Select Property</option>';
    }
}

function checkForOwner(complainantType) {
    if (complainantType === 'owner') {
        document.getElementById('contract_section').style.display = 'block';
        loadContracts();
    } else {
        document.getElementById('contract_section').style.display = 'none';
        document.getElementById('contract_id').innerHTML = '<option value="">Select Contract</option>';
    }
}

function loadContracts() {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'get_contracts.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        if (this.status === 200) {
            document.getElementById('contract_id').innerHTML = this.responseText;
            document.getElementById('contract_id').value = '<?php echo $contract_id; ?>';
        }
    };
    xhr.send();
}

function loadContractDetails(contractId) {
    if (contractId) {
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'get_contract_details.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (this.status === 200) {
                const response = JSON.parse(this.responseText);
                document.getElementById('building_info').value = response.building_info || '';
                document.getElementById('floor_info').value = response.floor_info || '';
                document.getElementById('unit_info').value = response.unit_info || '';
            }
        };
        xhr.send('contract_id=' + contractId);
    } else {
        document.getElementById('building_info').value = '';
        document.getElementById('floor_info').value = '';
        document.getElementById('unit_info').value = '';
    }
}

function toggleOthersTextbox() {
    var assignedTo = document.getElementById('assigned_to').value;
    var othersTextboxSection = document.getElementById('others_textbox_section');
    
    if (assignedTo === 'Others') {
        othersTextboxSection.style.display = 'block';
    } else {
        othersTextboxSection.style.display = 'none';
        document.getElementById('other_assigned').value = ''; 
    }
}

document.getElementById('complaint_type').addEventListener('change', function() {
    var complaintType = this.value;
    var subTypeContainer = document.getElementById('sub_type_container');
    var otherSubTypeContainer = document.getElementById('other_sub_type_container');

    if (complaintType === 'General') {
        subTypeContainer.style.display = 'block';
        subTypeContainer.innerHTML = `
            <label for="sub_type">Sub Type:<span>*</span></label>
            <select name="sub_type" id="sub_type" class="form-control">
                <option value="Developer">Developer</option>
                <option value="Builder">Builder</option>
                <option value="Other">Other</option>
            </select>`;
        document.getElementById('sub_type').value = '<?php echo $sub_type; ?>';
    } else if (complaintType === 'Specific') {
        subTypeContainer.style.display = 'block';
        subTypeContainer.innerHTML = `
            <label for="sub_type">Sub Type:<span>*</span></label>
            <select name="sub_type" id="sub_type" class="form-control">
                <option value="House Keeping">House Keeping</option>
                <option value="Concierge">Concierge</option>
                <option value="Security">Security</option>
                <option value="Maintenance">Maintenance</option>
            </select>`;
        document.getElementById('sub_type').value = '<?php echo $sub_type; ?>';
    } else {
        subTypeContainer.style.display = 'none';
        otherSubTypeContainer.style.display = 'none';
    }

    document.getElementById('sub_type').addEventListener('change', function() {
        var subType = this.value;
        if (subType === 'Other') {
            otherSubTypeContainer.style.display = 'block';
            document.getElementById('other_sub_type').value = '<?php echo $other_sub_type; ?>';
        } else {
            otherSubTypeContainer.style.display = 'none';
        }
    });
});

window.onload = function() {
    loadProperties('<?php echo $developer_id; ?>');
    loadContracts();

    document.getElementById('property_id').value = '<?php echo $property_id; ?>';
    document.getElementById('contract_id').value = '<?php echo $contract_id; ?>';
    document.getElementById('sub_type').value = '<?php echo $sub_type; ?>';

    var complaintType = document.getElementById('complaint_type').value;
    if (complaintType === 'General') {
        document.getElementById('sub_type_container').style.display = 'block';
        if (document.getElementById('sub_type').value === 'Other') {
            document.getElementById('other_sub_type_container').style.display = 'block';
        }
    } else if (complaintType === 'Specific') {
        document.getElementById('sub_type_container').style.display = 'block';
    }
};
document.getElementById("property_id").addEventListener("focus", function() {
        var developerDropdown = document.getElementById("developer_id");
        if (developerDropdown.value !== "") {
            loadProperties(developerDropdown.value);
        }
    });
</script>
<?php include('../footer.php'); ?>
