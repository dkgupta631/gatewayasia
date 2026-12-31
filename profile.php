<?php require_once __DIR__ . '/php_compat.php';
include('header.php');

if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}
if (isset($_SESSION['objLogin']['subadmin']) && gw_num($_SESSION['objLogin']['subadmin'])==1) {
    $result = mysql_query("SELECT * FROM tbl_sub_admin WHERE said= '" . (int)$_SESSION['objLogin']['user_id'] . "'", $link);
    if ($row = mysql_fetch_array($result)) {
        $name = $row['name'];
        $email = $row['email'];
        $password = $row['password'];
        $contact = $row['contactno'];
        $address = $row['address'];
        
        $button_text = "Update Password";
        $form_url = WEB_URL . "profile.php";
        $hval = $row['said'];
        
    }
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_password = isset($_POST['txtAdminPassword']) ? $_POST['txtAdminPassword'] : '';

    if (!empty($new_password)) {
        $hashed_password = $new_password; 
        $update_query = "UPDATE tbl_sub_admin SET password = '$hashed_password' WHERE said = '" . (int)$_SESSION['objLogin']['user_id'] . "'";
        mysql_query($update_query, $link);

        echo "Password updated successfully.";
        header("Location: profile.php");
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
    .input-main {
        padding: 20px;
        border-radius: 5px;
        background-color: rgb(50, 85, 128);
        border: 2px solid #fff;
    }
    .dash-inp-bx input, .dash-inp-bx select {
        border-radius: unset !important;
        height:45px ;
    }
    .dash-inp-bx label {
        font-size: 15px !important;
        font-weight: 700 !important;
        color: #fff;
    }
    .dash-inp-bx span {
        background: #ff !important;
    }
</style>

<section class="content-header">
    <h1 style="margin-left:30px;">Profile</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
        <li class="active">Edit Developer</li>
    </ol>
</section>
<!-- Main content -->
<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">
    <div class="col-md-12">
        <div class="box box-info">
            <div class="box-header">
                <h3 class="box-title">Profie</h3>
            </div>
            <form action="profile.php" method="post" enctype="multipart/form-data" style="padding:5px 5px;">
                <div class="box-body bdr-0 input-main dash-inp-bx" style="padding-bottom:20px; border-radius:10px !important;">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="dash-inp-bx">
                                <label for="name_caption">Name : </label>
                                <input type="text" name="txtAdminName" id="name_caption" value="<?php echo gw_htmlspecialchars($name); ?>" class="form-control" />
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="dash-inp-bx">
                                <label for="email_caption">Email : </label>
                                <input type="email" name="txtAdminEmail" id="email_caption" value="<?php echo gw_htmlspecialchars($email); ?>" class="form-control" />
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="dash-inp-bx">
                                <label for="password_caption">Password : <span style="color: red; font-weight:400; font-size:13px;">(Leave empty if you dont want to update the password)</span></label>
                                <input type="password" name="txtAdminPassword" id="password_caption" value="<?php echo gw_htmlspecialchars($password); ?>" class="form-control" />
                            </div>
                        </div>
                       
                        <div class="col-lg-4">
                            <div class="dash-inp-bx">
                                <label for="contact_caption">Contact No : </label>
                                <input type="text" name="txtcontact" id="contact_caption" value="<?php echo gw_htmlspecialchars($contact); ?>" class="form-control" />
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="dash-inp-bx">
                                <label for="address_caption">Address :</label>
                                <input type="text" name="txtaddress" id="address_caption" value="<?php echo gw_htmlspecialchars($address); ?>" class="form-control" />
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="dash-inp-bx">
    <!--<label for="property_dropdown">Property : <span style="color: red;">*</span></label>-->
    
        <?php
$complax_result = mysql_query("SELECT b.*, b.name as complexname, b.address as b_address, o.name as develpername, o.* FROM tbl_add_building_info AS b LEFT JOIN tbl_add_admin AS o ON b.ownername = o.aid");

while ($crow = mysql_fetch_array($complax_result)) {
    $selected = gw_in_array($crow['bldid'], $checkArrayValueAssign) ? 'selected' : '';
    if ($selected) {
        echo '<span>' . gw_htmlspecialchars($crow['complexname']) . ',</span>';
    }
}
?>
    </select>
</div>

                        </div>
                  
                     
                        <div class="col-lg-12" style="margin-top: 30px; display:flex; justify-content:center; align-items:center;">
                            <button type="reset" class="btn btn-danger" style="width:120px; background:#d73925 !important;">Reset</button>
                            <button type="submit" class="btn btn-primary" style="background :#5d7fd2 !important; width:120px;"><?php echo $button_text; ?>Save</button>
                           
                        </div>
                    </div>
                </div>
            </form>
            <!-- /.box -->
        </div>
    </div>
</div>
<!-- /.row -->

<?php include('../footer.php'); ?>
