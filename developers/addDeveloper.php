<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
if(!isset($_SESSION['objLogin'])){
    header("Location: " . WEB_URL . "logout.php");
    die();
}
?>
<?php
//for image upload
function uploadImage()
{
    if ((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
        $filename = basename($_FILES['uploaded_file']['name']);
        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
        if (($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')) {
            $temp = gw_explode(".", $_FILES["uploaded_file"]["name"]);
            $newfilename = NewGuid() . '.' . gw_end($temp);
            move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
            return $newfilename;
        } else {
            return '';
        }
    }
    return '';
}


$name = '';
$email = '';
$password = '';
$applicable_unit = '';
$branch_id = '';
$bname = '';
$contact = '';
$address = '';
$button_text = "Save Information";
$form_url = WEB_URL . "/developers/addDeveloper.php";
$image_emp = WEB_URL . 'img/no_image.jpg';
$hval = 0;
if (isset($_POST['txtAdminName'])) {

    if ($_POST['hdnSpid'] == '0') {
        if (gw_num($_SESSION['login_type']) != 5) {
            $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'", $link);
            if ($accs_row = mysql_fetch_array($accs_qry)) {
                if (gw_num($accs_row['add']) == 1) {
                } else {
                    redirectTo(WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                redirectTo(WEB_URL . "dashboard.php?ad=acd");
            }
        }
        
        $image_url = uploadImage();
        $sqlcheckadmin = "SELECT * FROM tbl_add_admin WHERE dev_code IS NOT NULL ORDER BY aid DESC LIMIT 1";
        $checkadminres = mysql_query($sqlcheckadmin,$link);
        
        if ($checkadminres) {
            $row = mysql_fetch_assoc($checkadminres);
          
            $devCode = $row['dev_code'];
            $numericPart = preg_replace("/[^0-9]/", "", $devCode);

            $newNumericPart = (int)$numericPart + 1;
            $newDevCode = preg_replace("/[0-9]+/", str_pad($newNumericPart, gw_strlen($numericPart), "0", STR_PAD_LEFT), $devCode);

        }else{
            $newDevCode = "PMS_DEV#001";
        }
        
         $propert_ids =gw_implode(',', $_POST['property_ids']);
        

        $sql = "INSERT INTO `tbl_add_admin`(`name`,`email`,`password`,`applicable_unit`,`contactno`,`address`,`profileimage`,`dev_code`,`assign_complex`,`status`) VALUES ('$_POST[txtAdminName]','$_POST[txtAdminEmail]','$_POST[txtAdminPassword]','$_POST[txtapplicable_unit]','$_POST[txtcontact]','$_POST[txtaddress]','$image_url','$newDevCode','$propert_ids',true)";
        //die($sql);
        mysql_query($sql, $link);
        $insert_id = mysql_insert_id($link);
    
      $sqlc = "SELECT * FROM `tbl_add_admin` ORDER BY `aid` DESC LIMIT 1";
       $resultc = mysql_query($sqlc, $link);

        if ($resultc && mysql_num_rows($resultc) > 0) {
          $rowc = mysql_fetch_assoc($resultc);
         
          $insert_id = $rowc['aid'];
        }
       
        foreach($_POST['property_ids'] as $property_code)
        { 
          $newCode = "PMS_DEV" . $insert_id . '_' . $property_code;
          $sql_dev = "INSERT INTO `dev_properties`(`developer_id`,`property_code`) VALUES ('$insert_id','$newCode')";
          mysql_query($sql_dev, $link);
        }
        
        
       foreach ($_POST['subadmin_ids'] as $subadmin_id) {
            $sql_subadmin = "INSERT INTO `dev_subadmins`(`developer_id`, `subadmin_id`) VALUES ('$insert_id', '$subadmin_id')";
            mysql_query($sql_subadmin, $link);
        }

        mysql_close($link);
        redirectTo(WEB_URL . 'dashboard.php?m=add');
    } else {
        if (gw_num($_SESSION['login_type']) != 5) {
            $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'", $link);
            if ($accs_row = mysql_fetch_array($accs_qry)) {
                // print_r($accs_row);die();
                if (gw_num($accs_row['edit']) == 1) {
                } else {
                    redirectTo(WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                redirectTo(WEB_URL . "dashboard.php?ad=acd");
            }
        }
        $image_url = uploadImage();

        $sql_update = "UPDATE `tbl_add_admin` set name = '" . $_POST['txtAdminName'] . "',email = '" . $_POST['txtAdminEmail'] . "',password = '" . $_POST['txtAdminPassword'] . "',applicable_unit = '" . $_POST['txtapplicable_unit'] . "',contactno = '" . $_POST['txtcontact'] . "',address = '" . $_POST['txtaddress'] . "',profileimage = '" . $image_url . "' where aid= '" . (int)$_POST['hdnSpid'] . "'";
        mysql_query($sql_update, $link);
        mysql_close($link);
        redirectTo(WEB_URL . 'dashboard.php?m=up');
    }
}

if (isset($_GET['spid']) && $_GET['spid'] != '') {
    $result = mysql_query("SELECT *,a.added_date as p_added_date from tbl_add_admin a where a.aid= '" . (int)$_GET['spid'] . "'", $link);

    if ($row = mysql_fetch_array($result)) {
        $name = $row['name'];
        $email = $row['email'];
        $password = $row['password'];
        $applicable_unit = $row['applicable_unit'];
        $contact = $row['contactno'];
        $address = $row['address'];
        $assign_complex = $row['assign_complex'];
        $checkArrayValueAssign = gw_explode(',',$assign_complex);
        
        if ($row['profileimage'] != '') {
            $image_emp = WEB_URL . 'img/upload/' . $row['profileimage'];
            $img_track = $row['profileimage'];
        }
        
        $button_text = "Update Information";
        $form_url = WEB_URL . "developers.php?id=" . $_GET['spid'];
        $hval = $row['aid'];
    }

}
?>
    <!-- Content Header (Page header) -->

<style type="text/css">
    .multiselect-container > li > a > label {
        color: #000 !important; 
    }

    .multiselect-container {
        max-height: 200px; 
        overflow-y: auto;
    }

    .multiselect-container::-webkit-scrollbar {
        width: 8px;
    }

    .multiselect-container::-webkit-scrollbar-thumb {
        background-color: #ccc;
        border-radius: 4px;
    }

    .multiselect-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .multiselect-container > li > a > label {
        display: flex;
        align-items: center;
    }

    .dash-inp-bx {
        margin-bottom: 15px;
    }

    .btn {
        margin-right: 10px;
    }

    .file-upload-wrapper {
        display: flex;
        flex-direction: row;
        align-items: center;
    }

    .file-upload-wrapper img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 20px;
    }


    .dash-inp-bx input, .dash-inp-bx select {
        border-radius: unset !important;
    }


    .dash-inp-bx span {
        background: #ff !important;
    }
</style>


    <section class="content-header">
        <h1 style="margin-left:30px;"> Developer Setup </h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
            <li class="active">Add Developer</li>
        </ol>
    </section>
    <!-- Main content -->
    <section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title">Developer Setup Form</h3>
                </div>
                <form action="#" method="post" enctype="multipart/form-data" style="padding:5px 5px;">
    <div class="box-body bdr-0 input-main dash-inp-bx margin-top-50" >
        <div class="row">
            <div class="col-lg-3">
                <div class="dash-inp-bx">
                    <label for="name_caption">Name : <span style="color: red;">*</span></label>
                    <input type="text" name="txtAdminName" id="name_caption" value="" class="form-control" />
                </div>
            </div>
            <div class="col-lg-3">
                <div class="dash-inp-bx">
                    <label for="email_caption">Email : <span style="color: red;">*</span></label>
                    <input type="email" name="txtAdminEmail" id="email_caption" value="" class="form-control" />
                </div>
            </div>
            <div class="col-lg-3">
                <div class="dash-inp-bx">
                    <label for="password_caption">Password : <span style="color: red;">*</span></label>
                    <input type="password" name="txtAdminPassword" id="password_caption" value="" class="form-control" />
                </div>
            </div>
            <div class="col-lg-3">
                <div class="dash-inp-bx">
                    <label for="unit_caption">Total Units Availed : <span style="color: red;">*</span></label>
                    <input type="text" name="txtapplicable_unit" id="unit_caption" value="" class="form-control" />
                </div>
            </div>
            <div class="col-lg-3">
                <div class="dash-inp-bx">
                    <label for="contact_caption">Contact No : <span style="color: red;">*</span></label>
                    <input type="text" name="txtcontact" id="contact_caption" value="" class="form-control" />
                </div>
            </div>
            <div class="col-lg-3">
                <div class="dash-inp-bx">
                    <label for="address_caption">Address :</label>
                    <input type="text" name="txtaddress" id="address_caption" value="" class="form-control" />
                </div>
            </div>
            <div class="col-lg-3">
                <div class="dash-inp-bx">
                    <label for="property_dropdown">Property : <span style="color: red;">*</span></label>
                    <select id="property_dropdown" name="property_ids[]" class="form-control multi_dropdown" multiple>
                        <?php
                             $complax_result = mysql_query("SELECT b.*, b.name as complexname, b.bldid, b.address as b_address, o.name as develpername, o.* FROM tbl_add_building_info AS b LEFT JOIN tbl_add_admin AS o ON b.ownername = o.aid");
                                while ($crow = mysql_fetch_array($complax_result)) {
                             echo '<option value="' . gw_htmlspecialchars($crow['bldid']) . '">' . gw_htmlspecialchars($crow['complexname']) . '</option>';
                            }
                         ?>
                    </select>
                </div>
            </div>
            <div class="col-lg-3">
    <div class="dash-inp-bx">
        <label for="subadmin_dropdown">Sub-Admins : <span style="color: red;">*</span></label>
        <select id="subadmin_dropdown" name="subadmin_ids[]" class="form-control multi_dropdown" multiple>
            <?php
            $subadmin_result = mysql_query("SELECT said, name FROM tbl_sub_admin where status=1");
            while ($srow = mysql_fetch_array($subadmin_result)) {
                echo '<option value="' . gw_htmlspecialchars($srow['said']) . '">' . gw_htmlspecialchars($srow['name']) . '</option>';
            }
            ?>
        </select>
    </div>
</div>
            <div class="col-lg-4" style="display:flex; justify-content:center; align-items:center;">
                <div class="file-upload-wrapper">
                    <img id="image_preview" src="/img/no_image.jpg" alt="User Image" />
                    <div>
                        <label for="image_upload">Upload Image :</label>
                        <input type="file" name="img_exist" id="image_upload" class="form-control" />
                    </div>
                </div>
            </div>
            
            <div class="col-lg-12" style="margin-top: 30px; display:flex; justify-content:center; align-items:center;">
                <button type="reset" class="table-form-reset-btn">Reset</button>
                <button type="submit" class="table-form-save-btn" >Save Information</button>
                <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
            </div>
        </div>
    </div>
</form>

            <!-- /.box -->
        </div>
    </div>
  </div>
    <!-- /.row -->
<script>
    $(document).ready(function() {
        $('.multi_dropdown').multiselect({
            includeSelectAllOption: true,
            nonSelectedText: '---Select---',
            enableFiltering: true,
            buttonWidth: '100%',
            maxHeight: 200 
        });

        $('#image_upload').change(function() {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#image_preview').attr('src', e.target.result);
            }
            reader.readAsDataURL(this.files[0]);
        });
    });
</script>


<?php include('../footer.php'); ?>