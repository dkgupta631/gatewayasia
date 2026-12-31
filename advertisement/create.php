<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
include('../utility/common.php');
if(!isset($_SESSION['objLogin'])){
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];

$created_user_type = isset($_SESSION['login_type']) ? $_SESSION['login_type'] : 0;
$created_user = isset($_SESSION['objLogin']['user_id']) ? $_SESSION['objLogin']['user_id'] : 0;

$success = "none";
$title = "Add Advertisement";
$button_text = "Save Advertisement";
$form_url = WEB_URL . "advertisement/create.php";
$image_url = WEB_URL . 'img/no_image.jpg';
$developer_id = '';
$advertisement_title = '';
$start_date = '';
$end_date = '';
$website_url = '';
$status = 1; 
$position = 0;
$existing_image_path = '';

if (isset($_GET['id']) && $_GET['id'] != '') {
    $id = (int)$_GET['id'];
    $result = mysql_query("SELECT * FROM advertisements WHERE ad_id = '$id'", $link);
    if ($row = mysql_fetch_assoc($result)) {
        $developer_id = $row['developer_id'];
        $advertisement_title = $row['advertisement_title'];
        $start_date = $row['start_date'];
        $end_date = $row['end_date'];
        $website_url = $row['website_url'];
        $status = $row['status'];
        $position = $row['position'];
        $existing_image_path = $row['image_path'];
        $form_url = WEB_URL . "advertisement/create.php?id=" . $id;
        $button_text = "Update Advertisement";
    }
}

$developer_options = '';
if (gw_num($created_user_type) != 1) {
    $result = mysql_query("SELECT aid, name, email FROM tbl_add_admin", $link);
    while($row = mysql_fetch_assoc($result)){
        $selected = (gw_eq($developer_id , $row['aid'])) ? 'selected' : '';
        $developer_options .= '<option value="'.$row['aid'].'" '.$selected.'>'.$row['name'].' ('.$row['email'].')</option>';
    }
} else {
    $developer_id = $created_user; 
}

if(isset($_POST['advertisement_title'])){
    $image_path = $existing_image_path; 
    if (isset($_POST['cropped_image']) && $_POST['cropped_image'] != '') {
        $image_path = uploadCroppedImage($_POST['cropped_image'], '../uploads/advertisements/');
    }
    
    $status = $_POST['status'] === 'Active' ? 1 : 0;
    $position = isset($_POST['position']) ? intval($_POST['position']) : 0;
    $developer_id = intval($_POST['developer_id']);

    if (isset($_GET['id']) && $_GET['id'] != '') {
        $id = (int)$_GET['id'];
        $sql = "UPDATE advertisements SET
                    developer_id = '$developer_id',
                    advertisement_title = '" . $_POST['advertisement_title'] . "',
                    start_date = '" . $_POST['start_date'] . "',
                    end_date = '" . $_POST['end_date'] . "',
                    website_url = '" . $_POST['website_url'] . "',
                    status = '$status',
                    image_path = '$image_path',
                    position = '$position',
                    created_user = '$created_user',
                    created_user_type = '$created_user_type'
                WHERE ad_id = '$id'";
    } else {
        $sql = "INSERT INTO advertisements(
                    developer_id,
                    advertisement_title,
                    start_date,
                    end_date,
                    website_url,
                    status,
                    image_path,
                    position,
                    created_user,
                    created_user_type
                ) VALUES (
                    '$developer_id',
                    '" . $_POST['advertisement_title'] . "',
                    '" . $_POST['start_date'] . "',
                    '" . $_POST['end_date'] . "',
                    '" . $_POST['website_url'] . "',
                    '$status',
                    '$image_path',
                    '$position',
                    '$created_user',
                    '$created_user_type'
                )";
    }
    mysql_query($sql, $link);

    $url = WEB_URL . 'advertisement/index.php?m=add';
    header("Location: $url");
    die();
}

function uploadCroppedImage($dataURL, $uploadDir) {
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $dataURL = str_replace('data:image/png;base64,', '', $dataURL);
    $dataURL = str_replace(' ', '+', $dataURL);
    $data = base64_decode($dataURL);
    $fileName = uniqid() . '.png';
    $file = $uploadDir . $fileName;
    file_put_contents($file, $data);
    return $fileName; 
}

?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.css" crossorigin="anonymous" />

<section class="content-header">
    <h1><?php echo $title;?></h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><?php echo isset($_GET['id']) ? 'Update' : 'Add'; ?> Advertisement</li>
    </ol>
</section>

<section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info input-main">
                <div class="box-header">
                    <h3 class="box-title"><?php echo $title;?></h3>
                </div>
                <form action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" onsubmit="return validateDates()">
                    <div class="box-body">
                        <?php if (gw_num($created_user_type) != 1): ?>
                        <div class="form-group">
                            <label for="developer_id">Name of the Developer:<span style="color: red;">*</span></label>
                            <select name="developer_id" id="developer_id" class="form-control" required>
                                <option value="">Select Developer</option>
                                <?php echo $developer_options; ?>
                            </select>
                        </div>
                        <?php else: ?>
                        <input type="hidden" name="developer_id" value="<?php echo $created_user; ?>">
                        <div class="form-group">
                            <label for="developer_name">Developer Name:<span style="color: red;">*</span></label>
                            <input type="text" id="developer_name" value="<?php echo $session['name']; ?>" class="form-control" readonly>
                        </div>
                        <?php endif; ?>
                        <div class="form-group">
                            <label for="advertisement_title">Advertisement Title:<span style="color: red;">*</span></label>
                            <input type="text" name="advertisement_title" value="<?php echo $advertisement_title; ?>" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="start_date">From Date:<span style="color: red;">*</span></label>
                            <input type="date" name="start_date" id="start_date" value="<?php echo $start_date; ?>" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="end_date">To Date:<span style="color: red;">*</span></label>
                            <input type="date" name="end_date" id="end_date" value="<?php echo $end_date; ?>" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="website_url">Website URL:<span style="color: red;">*</span></label>
                            <input type="url" name="website_url" id="website_url" value="<?php echo $website_url; ?>" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status:<span style="color: red;">*</span></label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="Active" <?php echo (gw_num($status) == 1) ? 'selected' : ''; ?>>Active</option>
                                <option value="Expired" <?php echo (gw_num($status) == 0) ? 'selected' : ''; ?>>Expired</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="position">Position:<span style="color: red;">*</span></label>
                            <input type="number" name="position" id="position" value="<?php echo $position; ?>" class="form-control" required>
                        </div>
                        <div class="form-group">
    <label for="main_image">Image Preview:<span style="color: red;">*</span></label>
    <input type="file" name="main_image" id="main_image" class="form-control" onchange="previewImage(event)">
    <input type="hidden" id="cropped_image" name="cropped_image">
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="modalLabel">Crop the image</h4>
                </div>
                <div class="modal-body">
                    <div style="width: 100%; height: 400px;">
                        <img id="image_preview" style="display: block; max-width: 100%;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="crop_button">Crop Image</button>
                </div>
            </div>
        </div>
    </div>
    <?php if (!empty($existing_image_path)): ?>
        <img id="existing_image" src="../uploads/advertisements/<?php echo $existing_image_path; ?>" alt="Existing Image" style="width: 150px; margin-top: 10px;">
    <?php endif; ?>
    <img id="cropped_result" src="" alt="Cropped Image" style="display:none; margin-top:10px;">
</div>

                    </div>
                    <div class="box-footer">
                        <input type="submit" class="btn btn-primary" value="<?php echo $button_text;?>">
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.12/cropper.min.js" crossorigin="anonymous"></script>
<script>
var cropper;
$('#main_image').change(function(event) {
    var files = event.target.files;
    var done = function (url) {
        $('#image_preview').attr('src', url);
        $('#imageModal').modal('show');
    };
    if (files && files.length > 0) {
        var reader = new FileReader();
        reader.onload = function(event) {
            done(reader.result);
        };
        reader.readAsDataURL(files[0]);
    }
});

$('#imageModal').on('shown.bs.modal', function () {
    cropper = new Cropper(document.getElementById('image_preview'), {
        aspectRatio: 2,
        viewMode: 1,
    });
});
function previewImage(event) {
    var output = document.getElementById('image_preview');
    var existingImage = document.getElementById('existing_image');
    var resultImage = document.getElementById('cropped_result');

    output.src = URL.createObjectURL(event.target.files[0]);
    output.onload = function() {
        URL.revokeObjectURL(output.src) 
    }
    $('#imageModal').modal('show');

    if (existingImage) {
        existingImage.style.display = 'none';
    }

    $('#imageModal').on('shown.bs.modal', function () {
        if (cropper) {
            cropper.destroy(); 
        }
        cropper = new Cropper(output, {
            aspectRatio: 2,
            viewMode: 1,
        });
    });

    $('#crop_button').click(function() {
        var canvas = cropper.getCroppedCanvas({
            width: 400,
            height: 200
        });

        canvas.toBlob(function(blob) {
            var url = URL.createObjectURL(blob);
            resultImage.src = url;
            resultImage.style.display = 'block'; 
            $('#imageModal').modal('hide');
        }, 'image/png');
    });
}

$('#crop_button').click(function() {
    var canvas = cropper.getCroppedCanvas({
        width: 400,
        height: 200
    });
    var dataURL = canvas.toDataURL('image/png');
    $('#cropped_image').val(dataURL);
    $('#cropped_result').attr('src', dataURL).show();
    $('#imageModal').modal('hide');
});

function validateDates() {
    var startDate = document.getElementById('start_date').value;
    var endDate = document.getElementById('end_date').value;
    if (startDate && endDate && new Date(startDate) >= new Date(endDate)) {
        alert("To Date must be greater than From Date.");
        return false;
    }
    return true;
}
</script>

<?php include('../footer.php'); ?>
