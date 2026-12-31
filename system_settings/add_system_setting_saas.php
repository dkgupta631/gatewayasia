<?php require_once __DIR__ . '/../php_compat.php';
error_reporting(0);
include('../header_saas.php');
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "system_settings/add_system_setting_saas.php";

$created_user_type = 0;
$created_user = 0;

$all_menus = array('Dashboard', 'Property-Management', 'CRM-Rental', 'CRM-Hotel', 'Operation', 'Account-Module', 'Biller-Module', 'Rate-Plan-Module', 'User-Access-Settings', 'User-Account-Management', 'Management-Committee', 'Complaints', 'Maintenance', 'Concierge-Management', 'House-Keeping-Management', 'Laundry-Management', 'Construction-Module', 'Agency', 'Settings', 'Control-Module', 'CMS-Module', 'Report');
$report_menus = ['Asset Report', 'Collection Report', 'Collection Summary Report', 'Contract Report', 'Contract Expiry Report', 'Employee Target Report', 'Deposit Report', 'Deposit Collection Report', 'Deposit Summary Report', 'Invoice Report', 'Invoice Detail Report', 'Invoice Summary Report', 'Occupancy Report', 'Occupancy History Report', 'Over Due Report', 'Monthly Revenue Report', 'Revenue Report', 'Revenue Contract Report', 'Revenue Contract Report History', 'Unit History Report', 'Unit Maintenance Report', 'Unit Status Report', 'Visitors Report'];
$staff_array = ['Staff Management'];
if (isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
    $created_user = $_SESSION['objLogin']['user_id'];
}

if (isset($_SESSION['login_type']) && $_SESSION['login_type']) {
    $created_user_type = $_SESSION['login_type'];
}

$sys_set_id = '';
$sys_set_user_id = '';
$sys_set_role_id = 15;
$sys_set_tot_no_complex = '';
$sys_set_tot_no_subdivis = '';
$sys_set_tot_no_unit = '';
$sys_set_menus = '';
$updated_at = gw_date("Y-m-d");

$role_id = 15;
$s_name = '';
$s_contact = '';
$s_email = '';
$s_password = '';
$s_pre_address = '';
$s_image = '';
$s_status = 1;

$property_code = 0;

$lastRow = mysql_fetch_array(mysql_query("SELECT staff_id FROM staff ORDER BY staff_id DESC LIMIT 1", $link));
$js_property_code = (gw_num($lastRow['staff_id'] !== null ? (int)$lastRow['staff_id'] : 0)) + rand(111111, 999999);

if (isset($_POST['property_code'])) {
    $property_code = (int)$_POST['property_code'];
}
if (gw_num($property_code) == 0) {
    $property_code = $js_property_code;
}
$billing_type = isset($_POST['billing_type']) ? $_POST['billing_type'] : "";
$valid_till = isset($_POST['valid_till']) ? $_POST['valid_till'] : "";
$building_id = isset($_POST['building_id']) ? $_POST['building_id'] : "";
$created_at = isset($_POST['created_at']) ? $_POST['created_at'] : "";

if ($_GET['delete_id']) {
    //die('sd');
    $sql = "DELETE FROM prefix_settings WHERE id='" . $_GET['delete_id'] . "'";
    if (mysql_query($sql, $link)) {
        $msg = "Records were deleted successfully.";
    } else {
        $msg = "ERROR: Could not able to execute $sql. " . mysqli_error($link);
    }
}

if (isset($_POST['s_name'])) {

    // $postdata = file_get_contents("php://input");
    // die(json_encode($_POST));


    if (isset($_POST['sys_set_tot_no_complex']) && $_POST['sys_set_tot_no_complex']) {
    } else {
        $_POST['sys_set_tot_no_complex'] = 0;
    }

    if (isset($_POST['sys_set_tot_no_subdivis']) && $_POST['sys_set_tot_no_subdivis']) {
    } else {
        $_POST['sys_set_tot_no_subdivis'] = 0;
    }

    if (isset($_POST['sys_set_tot_no_unit']) && $_POST['sys_set_tot_no_unit']) {
    } else {
        $_POST['sys_set_tot_no_unit'] = 0;
    }

    if (isset($_POST['sys_set_menus']) && $_POST['sys_set_menus']) {
        $_POST['sys_set_menus'] = json_encode($_POST['sys_set_menus']);
    } else {
        $_POST['sys_set_menus'] = NULL;
    }

    if ($_POST['sys_set_id'] == '') {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'System Settings'", $link);
        if (gw_num($_SESSION['login_type']) != 5) {
            if ($accs_row = mysql_fetch_array($accs_qry)) {
                // print_r($accs_row);die();
                if (gw_num($accs_row['add']) == 1) {
                } else {
                    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $image_url = uploadImage();

        /*
         * ALTER TABLE `staff` ADD `property_code` INT NULL AFTER `s_addr_proof`, ADD `billing_type` ENUM('monthly','quarterly','yearly') NULL AFTER `property_code`, ADD `valid_till` DATE NULL DEFAULT CURRENT_TIMESTAMP AFTER `billing_type`;*/
        $sql = "INSERT INTO `staff`(`role_id`,`s_name`,`s_email`,`s_contact`,`s_pre_address`,`s_status`,`s_password`,`s_image`,`property_code`,`billing_type`,`valid_till`,`assign_complex`,`created_at`) 
VALUES ('$_POST[role_id]','$_POST[s_name]','$_POST[s_email]','$_POST[s_contact]','$_POST[s_pre_address]','$_POST[s_status]','$_POST[s_password]','$image_url','$property_code','$billing_type','$valid_till','$building_id','$created_at')";
        // echo $sql;die();
        if (mysql_query($sql, $link)) {
            $sys_set_user_id = mysql_insert_id();

            $sql = "INSERT INTO `system_setting_table`(`sys_set_user_id`,`sys_set_role_id`,`sys_set_tot_no_complex`,`sys_set_tot_no_subdivis`,`sys_set_tot_no_unit`,`sys_set_menus`) VALUES ('$sys_set_user_id','$_POST[role_id]','$_POST[sys_set_tot_no_complex]','$_POST[sys_set_tot_no_subdivis]','$_POST[sys_set_tot_no_unit]','$_POST[sys_set_menus]')";
            // echo $sql;die();
            mysql_query($sql, $link);

            $sql_prefix = "INSERT INTO `prefix_settings`(`menu_name`,`uid`,`prefix`,`scode`) VALUES ('$_POST[s_enitity]','$sys_set_user_id','$_POST[prefix]','$_POST[scode]')";
            mysql_query($sql_prefix, $link);

            $a_url = WEB_URL . 'system_settings/system_setting_list.php?m=add';
            $msg = "Added Successfully";

            if ($_POST['s_email']) {
                // die();
                $headers = "Content-Type: text/html; charset=ISO-8859-1\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "From: no-reply@pay143.com \r\n";
                $logo = WEB_URL . "img/286-x-98.png";

                $subject = "Esmart PMS - Business Account Activation ";
                $hd_ln = "Greetings from EsmartPMS!!";
                $msg = "The  Company Account activated and the details mentioned above";

                $menus = '';
                $ssm = array();

                if (isset($_POST['sys_set_menus']) && $_POST['sys_set_menus']) {
                    $ssm = json_decode($_POST['sys_set_menus'], true);
                }

                if (gw_count($ssm) != 0) {
                    foreach ($ssm as $smkey => $smvalue) {
                        if (gw_num($smkey) == 0) {
                            $menus .= $smvalue;
                        } else {
                            $menus .= ', ' . $smvalue;
                        }
                    }

                    $menus = '<p>Menu Access : ' . $menus . '</p>';
                }

                $resl_e_tmp = mysql_query("SELECT * FROM email_template WHERE e_tmp_type=1 Order By e_tmp_id Desc Limit 1", $link);
                if ($row_e_tmp = mysql_fetch_array($resl_e_tmp)) {
                    $subject = $row_e_tmp['e_tmp_sub'];
                    $hd_ln = $row_e_tmp['e_tmp_hl'];
                    $msg = strip_tags($row_e_tmp['e_tmp_msg']);
                }

                $txt = '<div class="gj_mail" style="border: 10px solid #f79219;width: 600px;margin: auto;position: relative;background-color: white;">
                  <div style="margin:10px 0px;padding: 20px;"><img src="' . $logo . '" style="width: 100%;"></div>
                  <div style="padding: 20px;background-color: #14205aeb;color: white;">
                      <h3 style="color: white;margin-top: 0px;">Hi ' . $_POST['s_name'] . ',</h3>

                      <h4 style="color: white;margin-top: 0px;">' . $hd_ln . '</h4>

                      <p>Login URL : <a href="' . WEB_URL . 'index.php" target="_blank" style="color: white;">' . WEB_URL . 'index.php</a></p>

                      <p>Username : ' . $_POST['s_email'] . '</p>
                      <p>Password : ' . $_POST['s_password'] . '</p>

                      <p></p>
                      <p>Total Complex Allowed : ' . $_POST['sys_set_tot_no_complex'] . '</p>
                      <p>Total Sub Divisions Allowed : ' . $_POST['sys_set_tot_no_subdivis'] . '</p>
                      <p>Total Units Allowed : ' . $_POST['sys_set_tot_no_unit'] . '</p>

                      <p></p>
                      ' . $menus . '
                      <p></p>

                      <div>' . $msg . '</div>

                      <p></p>

                      <p>Thanks !!</p>
                      <p>Any queries please contact the support team</p>
                      <p></p>
                      <p>Thanks & Regards,</p>
                      <p><a href="' . WEB_URL . '" style="color: white;">Tkpay Support Team</a></p>
                  </div>
              </div>';

                // echo $txt;die;

                //   $mail =  mail('shibanashiq697@gmail.com',$subject,$txt,$headers);
                //   die(json_encode($mail));
                if (mail($_POST['s_email'], $subject, $txt, $headers)) {
                    $a_url = WEB_URL . 'system_settings/system_setting_list.php?m=add_mail';
                    $msg = "Added & Details mail send Successfully";
                }
            }

            header("Location: $a_url");
        } else {
            $msg = "Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'System Settings'", $link);
        if (gw_num($_SESSION['login_type']) != 5) {
            if ($accs_row = mysql_fetch_array($accs_qry)) {
                // print_r($accs_row);die();
                if (gw_num($accs_row['edit']) == 1) {
                } else {
                    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
        }


        $image_url = uploadImage();

        $sql_update = "UPDATE `staff` set role_id = '" . $_POST['role_id'] . "',s_name = '" . $_POST['s_name'] . "',s_email = '" . $_POST['s_email'] . "',s_contact = '" . $_POST['s_contact'] . "',s_pre_address = '" . $_POST['s_pre_address'] . "',s_status = '" . $_POST['s_status'] . "',s_password = '" . $_POST['s_password'] . "',property_code = '" . $property_code . "',billing_type = '" . $billing_type . "',valid_till = '" . $valid_till . "',assign_complex = '" . $building_id . "'".",created_at = '".$created_at."'  where staff_id= '" . (int)$_POST['sys_set_user_id'] . "'";

        // echo $sqlupdate;die();
        if (mysql_query($sql_update, $link)) {
            if ($image_url) {
                $sql_update_x = "UPDATE `staff` set s_image = '" . $image_url . "' where staff_id= '" . (int)$_POST['sys_set_user_id'] . "'";
                mysql_query($sql_update_x, $link);
            }

            $sqlupdate = "UPDATE system_setting_table SET sys_set_user_id = '$_POST[sys_set_user_id]', sys_set_role_id = '$_POST[role_id]',sys_set_tot_no_complex='$_POST[sys_set_tot_no_complex]',sys_set_tot_no_subdivis='$_POST[sys_set_tot_no_subdivis]',sys_set_tot_no_unit='$_POST[sys_set_tot_no_unit]',sys_set_menus='$_POST[sys_set_menus]',updated_at='$updated_at' WHERE sys_set_id='$_POST[sys_set_id]'";
            // echo $sqlupdate;die();
            $query = mysql_query($sqlupdate, $link);


            if ($_POST['prefix_id']) {
                $sql_update_pefix = "UPDATE `prefix_settings` set menu_name = '" . $_POST['s_enitity'] . "', prefix = '" . $_POST['prefix'] . "', scode = '" . $_POST['scode'] . "' where id= '" . (int)$_POST['prefix_id'] . "'";
                mysql_query($sql_update_pefix, $link);
            } else {
                $sql_prefix = "INSERT INTO `prefix_settings`(`menu_name`,`uid`,`prefix`,`scode`) VALUES ('$_POST[s_enitity]','$_POST[sys_set_user_id]','$_POST[prefix]','$_POST[scode]')";
                mysql_query($sql_prefix, $link);
            }


            $msg = "Updated Successfully";


            $a_url = WEB_URL . 'system_settings/system_setting_list.php?m=up';
            header("Location: $a_url");
        } else {
            $msg = "Error in Update";
        }
    }
}

function NewGuid()
{
    $s = strtoupper(md5(uniqid(rand(), true)));
    $guidText =
        gw_substr($s, 0, 8) . '-' .
        gw_substr($s, 8, 4) . '-' .
        gw_substr($s, 12, 4) . '-' .
        gw_substr($s, 16, 4) . '-' .
        gw_substr($s, 20);
    return $guidText;
}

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


if (isset($_GET['id']) && $_GET['id']) {
    $resulting = mysql_query("SELECT * FROM system_setting_table WHERE sys_set_id='$_GET[id]'", $link);
    $rowcheck = mysql_fetch_array($resulting);

    $sys_set_id = $rowcheck['sys_set_id'];
    $sys_set_user_id = $rowcheck['sys_set_user_id'];
    $sys_set_role_id = $rowcheck['sys_set_role_id'];
    $sys_set_tot_no_complex = $rowcheck['sys_set_tot_no_complex'];
    $sys_set_tot_no_subdivis = $rowcheck['sys_set_tot_no_subdivis'];
    $sys_set_tot_no_unit = $rowcheck['sys_set_tot_no_unit'];
    $sys_set_menus = $rowcheck['sys_set_menus'];

    if ($sys_set_user_id) {
        $result = mysql_query("SELECT * from staff a where a.staff_id= '" . (int)$sys_set_user_id . "'", $link);

        if ($row = mysql_fetch_array($result)) {
            $staff_id = $row['staff_id'];
            $role_id = $row['role_id'];
            $s_name = $row['s_name'];
            $s_email = $row['s_email'];
            $created_at = $row['created_at'];
            $s_contact = $row['s_contact'];
            $s_pre_address = $row['s_pre_address'];
            $s_status = $row['s_status'];
            $s_password = $row['s_password'];

            $property_code = $row['property_code'];
            $billing_type = $row['billing_type'];
            $valid_till = $row['valid_till'];
            $building_id = 0;
            $assign_complex = gw_explode(",", $row['assign_complex']);
            if (!empty($assign_complex)) {
                $building_id = $assign_complex[0];
            }
            if ($row['s_image'] != '') {
                $image_emp = WEB_URL . 'img/upload/' . $row['s_image'];
                $img_track = $row['s_image'];
            }
        }
    }

    $form_url = WEB_URL . "system_settings/add_system_setting_saas.php?id=" . $_GET['id'];
}
?>

<style>
    table {
        font-family: arial, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    td, th {
        border: 1px solid #dddddd;
        text-align: left;
        padding: 8px;
    }

    tr:nth-child(even) {
        background-color: #dddddd;
    }
</style>

<section class="content-header">
    <h1>Add New Business Owner</h1>
</section>

<section class="content gj_inv_add_edit_sec gj_sys_set_add_edit_sec">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">

        <div class="col-md-12">


            <div class="box box-info">
                <div class="box-header">
                </div>

                <form id="sys_set_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
                    <input type="hidden" name="sys_set_id" value="<?php echo $sys_set_id; ?>">
                    <input type="hidden" name="sys_set_user_id" value="<?php echo $sys_set_user_id; ?>">
                    <input type="hidden" name="sys_set_role_id" value="<?php echo $sys_set_role_id; ?>">

                    <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                        <div id="errobookingmessage">
                        </div>

                        <section class="content contractnewclass gj_sys_set_base_sec">
                            <div class="row">
                                <div class="col-md-12 insidecolstyle">
                                    <h4 class="box-title">
                                        <?php echo 'Basic Information'; ?>
                                    </h4>

                                    <div class="box box-info">
                                        <div class="insiderows gj_sys_set_sec1" id="gj_sys_set_sec1">
                                            <div class="gj_tst_row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="s_name"><span style="color: red;">*</span>Name
                                                            :</label>
                                                        <input type="text" name="s_name" id="s_name"
                                                               value="<?php echo $s_name; ?>" class="form-control"
                                                               required/>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="s_email"><span style="color: red;">*</span>Email
                                                            :</label>
                                                        <input type="email" name="s_email" id="s_email"
                                                               value="<?php echo $s_email; ?>" class="form-control"
                                                               required/>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="s_password"><span style="color: red;">*</span>Password
                                                            :</label>
                                                        <input type="password" name="s_password"
                                                               value="<?php echo $s_password; ?>" id="s_password"
                                                               class="form-control" required/>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="s_contact"><span style="color: red;">*</span>Contact
                                                            No :</label>
                                                        <input type="text" name="s_contact" id="s_contact"
                                                               value="<?php echo $s_contact; ?>" class="form-control"
                                                               required/>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="s_pre_address">Billing Address :</label>
                                                        <textarea name="s_pre_address" id="s_pre_address"
                                                                  class="form-control"><?php echo $s_pre_address; ?></textarea>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="role_id">Role :</label>
                                                        <select class="form-control" name="role_id" id="role_id">
                                                            <option value="0">Select Roles</option>
                                                            <?php $only_this_roles = [15];
                                                            $only_this_roles = gw_implode("','", $only_this_roles);
                                                            $rol_result = mysql_query("SELECT * FROM roles WHERE role_id IN ('" . $only_this_roles . "')", $link);
                                                            while ($rol_row = mysql_fetch_array($rol_result)) {
                                                                if (gw_eq($rol_row['role_id'] , $role_id)) { ?>
                                                                    <option selected
                                                                            value='<?php echo $rol_row['role_id']; ?>'><?php echo $rol_row['role_name']; ?></option>
                                                                <?php } else { ?>
                                                                    <option value='<?php echo $rol_row['role_id']; ?>'><?php echo $rol_row['role_name']; ?></option>
                                                                <?php }
                                                            } ?>
                                                        </select>

                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="s_status">Status :</label>
                                                        <select class="form-control" name="s_status" id="s_status">
                                                            <option <?php if (gw_num($s_status) == 1) {
                                                                echo "selected";
                                                            } ?> value='1'>Active
                                                            </option>
                                                            <option <?php if (gw_num($s_status) == 2) {
                                                                echo "selected";
                                                            } ?> value='2'>Deactive
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="Prsnttxtarea">Upload Image :</label>
                                                        <img class="form-control" src="<?php echo $image_emp; ?>"
                                                             style="height:100px;width:100px;" id="output"/>
                                                        <input type="hidden" name="img_exist"
                                                               value="<?php echo $img_track; ?>"/>
                                                        <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image']; ?>
                                <input type="file" name="uploaded_file" onchange="loadFile(event)"/>
                                </span>
                                                    </div>
                                                </div>


                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="created_at"><span style="color: red;"></span>Account
                                                            Activated On :</label>
                                                        <input type="date" name="created_at" id="created_at"
                                                               value="<?php echo(!empty($created_at) ? $created_at : gw_date('Y-d-m')); ?>"
                                                               class="form-control"/>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="property_code"><span style="color: red;">*</span>Property
                                                            Code :</label>
                                                        <input type="text" name="property_code" id="property_code"
                                                               value="<?php echo $property_code; ?>"
                                                               class="form-control"
                                                               required/>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="billing_type"><span style="color: red;">*</span>Billing
                                                            :</label>
                                                        <select class="form-control" name="billing_type"
                                                                id="billing_type" required>
                                                            <option <?php if ($billing_type == "monthly") {
                                                                echo "selected";
                                                            } ?> value='monthly'>Monthly
                                                            </option>
                                                            <option <?php if ($billing_type == "quarterly") {
                                                                echo "selected";
                                                            } ?> value='quarterly'>Quarterly
                                                            </option>
                                                            <option <?php if ($billing_type == "yearly") {
                                                                echo "selected";
                                                            } ?> value='yearly'>Yearly
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="property_code"><span style="color: red;">*</span>Valid
                                                            till :</label>
                                                        <input type="date" name="valid_till" id="valid_till"
                                                               min="<?php echo !empty($valid_till) ? $valid_till : gw_date('Y-m-d'); ?>"
                                                               value="<?php echo $valid_till; ?>" class="form-control"
                                                               required/>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="buildings"><span style="color: red;">*</span>Complex
                                                            :</label>
                                                        <select class="form-control" name="building_id" id="building_id"
                                                                required>
                                                            <?php
                                                            $buildingList = mysql_query("SELECT bldid,name from tbl_add_building_info where $_g_cmplx_qry");
                                                            while ($row = mysql_fetch_assoc($buildingList)) {
                                                                echo '<option value="' . $row['bldid'] . '" ' . (gw_eq($row['bldid'] , $building_id) ? 'selected' : '') . '>' . $row['name'] . '</option>';
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="content contractnewclass gj_sys_set_up_sec">
                            <div class="row">
                                <div class="col-md-12 insidecolstyle">
                                    <h4 class="box-title">
                                        <?php echo 'Unit Privileges'; ?>
                                    </h4>

                                    <div class="box box-info">
                                        <div class="insiderows gj_sys_set_sec2" id="gj_sys_set_sec2">
                                            <div class="gj_tst_row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="sys_set_tot_no_complex">Total Complex Allowed
                                                            :</label>

                                                        <input type="number" name="sys_set_tot_no_complex"
                                                               id="sys_set_tot_no_complex"
                                                               value="<?php echo $sys_set_tot_no_complex; ?>"
                                                               class="form-control" required/>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="sys_set_tot_no_subdivis">Total Sub Divisions Allowed
                                                            :</label>

                                                        <input type="number" name="sys_set_tot_no_subdivis"
                                                               id="sys_set_tot_no_subdivis"
                                                               value="<?php echo $sys_set_tot_no_subdivis; ?>"
                                                               class="form-control" required/>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="sys_set_tot_no_unit">Total Units Allowed :</label>

                                                        <input type="number" name="sys_set_tot_no_unit"
                                                               id="sys_set_tot_no_unit"
                                                               value="<?php echo $sys_set_tot_no_unit; ?>"
                                                               class="form-control" required/>
                                                    </div>
                                                </div>


                                                <div class="anemayanz" style="margin-left: 20px;">
                                                    <?php
                                                    if (isset($staff_array) && gw_count($staff_array) != 0) {
                                                        foreach ($staff_array as $key => $value) {
                                                            if ($sys_set_menus) {
                                                                $reps = json_decode($sys_set_menus, true);
                                                                if (gw_in_array($value, $reps)) { ?>
                                                                    <span class="gj_sel_reps_span">
                                            <input type="checkbox" checked name="sys_set_menus[]"
                                                   class="gj_sys_set_menus" value="<?php echo $value; ?>"> <p
                                                                                style="text-align: center;">Enable Staff Management</p>
                                          </span>
                                                                <?php } else { ?>
                                                                    <span class="gj_sel_reps_span">
                                            <input type="checkbox" name="sys_set_menus[]" class="gj_sys_set_menus"
                                                   value="<?php echo $value; ?>"> <p style="text-align: center;">Enable Staff Management</p>
                                          </span>
                                                                <?php }
                                                            } else { ?>
                                                                <span class="gj_sel_reps_span">
                                          <input type="checkbox" name="sys_set_menus[]"
                                                 value="<?php echo $value; ?>"> <p style="text-align: center;">Enable Staff Management</p>
                                        </span>
                                                            <?php }
                                                        }
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <section class="content contractnewclass gj_sys_set_mnu_sec">
                            <div class="row">
                                <div class="col-md-12 insidecolstyle">
                                    <h4 class="box-title">
                                        <?php echo 'Privileges'; ?>
                                    </h4>

                                    <div class="box box-info">
                                        <div class="insiderows gj_sys_set_sec3 an_nmwcodeevg" id="gj_sys_set_sec3">
                                            <div class="gj_tst_row">
                                                <div class="col-md-12">
                                                    <div class="form-group  widh100">
                                                        <label for="sys_set_menus"><span style="color: red;">*</span>Menus
                                                            :</label>

                                                        <div class="anemayanz">
                                                            <?php
                                                            if (isset($all_menus) && gw_count($all_menus) != 0) {
                                                                foreach ($all_menus as $key => $value) {
                                                                    if ($sys_set_menus) {
                                                                        $reps = json_decode($sys_set_menus, true);
                                                                        if (gw_in_array($value, $reps)) { ?>
                                                                            <span class="gj_sel_reps_span">
                                            <input type="checkbox" checked name="sys_set_menus[]"
                                                   class="gj_sys_set_menus"
                                                   value="<?php echo $value; ?>"> <?php echo $value; ?>
                                          </span>
                                                                        <?php } else { ?>
                                                                            <span class="gj_sel_reps_span">
                                            <input type="checkbox" name="sys_set_menus[]" class="gj_sys_set_menus"
                                                   value="<?php echo $value; ?>"> <?php echo $value; ?>
                                          </span>
                                                                        <?php }
                                                                    } else { ?>
                                                                        <span class="gj_sel_reps_span">
                                          <input type="checkbox" name="sys_set_menus[]" class="gj_sys_set_menus"
                                                 value="<?php echo $value; ?>"> <?php echo $value; ?>
                                        </span>
                                                                    <?php }
                                                                }
                                                            }
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <?php
                        $reps = json_decode($sys_set_menus, true);
                        //die(json_encode($reps));
                        if (gw_in_array("Report", $reps)) {
                            ?>
                            <section class="content contractnewclass gj_sys_set_mnu_sec">
                                <div class="row">
                                    <div class="col-md-12 insidecolstyle">
                                        <h4 class="box-title">
                                            <?php echo 'Reports'; ?>
                                        </h4>

                                        <div class="box box-info">
                                            <div class="insiderows gj_sys_set_sec3 an_nmwcodeevg" id="gj_sys_set_sec3">
                                                <div class="gj_tst_row">
                                                    <div class="col-md-12">
                                                        <div class="form-group  widh100">
                                                            <label for="sys_set_menus"><span
                                                                        style="color: red;">*</span>Menus :</label>

                                                            <div class="anemayanz">
                                                                <?php
                                                                if (isset($report_menus) && gw_count($report_menus) != 0) {
                                                                    foreach ($report_menus as $key => $value) {
                                                                        if ($sys_set_menus) {
                                                                            $reps = json_decode($sys_set_menus, true);
                                                                            if (gw_in_array($value, $reps)) { ?>
                                                                                <span class="gj_sel_reps_span">
                                            <input type="checkbox" checked name="sys_set_menus[]"
                                                   class="gj_sys_set_menus"
                                                   value="<?php echo $value; ?>"> <?php echo $value; ?>
                                          </span>
                                                                            <?php } else { ?>
                                                                                <span class="gj_sel_reps_span">
                                            <input type="checkbox" name="sys_set_menus[]" class="gj_sys_set_menus"
                                                   value="<?php echo $value; ?>"> <?php echo $value; ?>
                                          </span>
                                                                            <?php }
                                                                        } else { ?>
                                                                            <span class="gj_sel_reps_span">
                                          <input type="checkbox" name="sys_set_menus[]" class="gj_sys_set_menus"
                                                 value="<?php echo $value; ?>"> <?php echo $value; ?>
                                        </span>
                                                                        <?php }
                                                                    }
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                        <?php }


                        if ($_GET['prefix_id']) {
                            $query = mysql_query("SELECT * from prefix_settings a where a.id= '" . (int)$_GET['prefix_id'] . "'", $link);
                            $p_data = mysql_fetch_array($query);
                        }

                        ?>


                        <section class="content contractnewclass gj_sys_set_mnu_sec">
                            <div class="row">
                                <div class="col-md-12 insidecolstyle">
                                    <h4 class="box-title">
                                        <?php echo 'Suffix/Prefix Settings'; ?>
                                    </h4>

                                    <div class="box box-info">
                                        <div class="insiderows gj_sys_set_sec3 an_nmwcodeevg" id="gj_sys_set_sec3">
                                            <div class="gj_tst_row">
                                                <div class="col-md-12">
                                                    <div class="form-group  widh100">


                                                        <div class="anemayanz">

                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="s_enitity"><span
                                                                                style="color: red;">*</span>Select
                                                                        Entity :</label>
                                                                    <select name="s_enitity" class="form-control">
                                                                        <option value="leads" <?php if ($_GET['prefix_id']) echo $p_data['menu_name'] == 'leads' ? 'selected' : '' ?> >
                                                                            Leads
                                                                        </option>
                                                                        <option value="contracts" <?php if ($_GET['prefix_id']) echo $p_data['menu_name'] == 'contracts' ? 'selected' : '' ?>>
                                                                            Contracts
                                                                        </option>
                                                                        <option value="invoice" <?php if ($_GET['prefix_id']) echo $p_data['menu_name'] == 'invoice' ? 'selected' : '' ?>>
                                                                            Invoice
                                                                        </option>
                                                                        <option value="reciepts" <?php if ($_GET['prefix_id']) echo $p_data['menu_name'] == 'reciepts' ? 'selected' : '' ?>>
                                                                            Reciepts
                                                                        </option>
                                                                    </select>

                                                                </div>
                                                            </div>

                                                            <input type="hidden" name="prefix_id" id="prefix"
                                                                   value="<?php if ($_GET['prefix_id']) echo $p_data['id'] ?>"
                                                                   class="form-control" required/>

                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="s_email"><span
                                                                                style="color: red;">*</span>Enter Prefix
                                                                        :</label>
                                                                    <input type="text" name="prefix" id="prefix"
                                                                           value="<?php if ($_GET['prefix_id']) echo $p_data['prefix'] ?>"
                                                                           class="form-control" required/>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <div class="form-group">
                                                                    <label for="s_email"><span
                                                                                style="color: red;">*</span>Start
                                                                        Sequence Code :</label>
                                                                    <input type="text" name="scode" id="scode"
                                                                           value="<?php if ($_GET['prefix_id']) echo $p_data['scode'] ?>"
                                                                           class="form-control" required/>
                                                                </div>
                                                            </div>


                                                            <table>
                                                                <tr>
                                                                    <th>Sl.no</th>
                                                                    <th>Entity</th>
                                                                    <th>Prefix</th>
                                                                    <th>Sequence Code</th>
                                                                    <th>Edit/Delete</th>
                                                                </tr>

                                                                <?php

                                                                $result = mysql_query("SELECT * from prefix_settings a where a.uid= '" . (int)$staff_id . "'", $link);
                                                                while ($row = mysql_fetch_array($result)) {
                                                                    ?>
                                                                    <tr>
                                                                        <td><?php echo $row[0] ?></td>
                                                                        <td><?php echo $row['menu_name'] ?></td>
                                                                        <td><?php echo $row['prefix'] ?></td>
                                                                        <td><?php echo $row['scode'] ?></td>
                                                                        <td>
                                                                            <a href="?id=<?php echo $_GET['id'] ?>&prefix_id=<?php echo $row['id'] ?>"
                                                                               class="btn btn-primary"><i
                                                                                        class="fa fa-edit"></i></a>
                                                                            <a href="?id=<?php echo $_GET['id'] ?>&delete_id=<?php echo $row['id'] ?>"
                                                                               class="btn btn-danger"><i
                                                                                        class="fa fa-trash-o"></i></a>
                                                                        </td>
                                                                    </tr>
                                                                <?php } ?>

                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>


                        <div class="row">
                            <div class="col-md-12">
                                <div class="gj_submit_but_div">
                                    <button type="submit" class="gj_sys_set_submit_but btn btn-success">Save</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.box-body -->
                </form>
            </div>
            <!-- /.box -->
        </div>
    </div>
</section>
<style>
    input, select, textarea {
        width: 100%;
    }

</style>

<script type="text/javascript">
    $(document).ready(function () {
        $('#buildings').multiselect();
    });
    $('body').on('keyup', '.gj_sys_set_itm_qty', function () {
    });
</script>


<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function () {
        $('.gj_sys_set_remarks').summernote({
            placeholder: 'Enter Description',
            tabsize: 2,
            height: 200
        });

        $('.gj_summer').summernote({
            placeholder: '',
            tabsize: 2,
            height: 200
        });
    });
</script>