<?php require_once __DIR__ . '/../../php_compat.php';
include('../header.php');

$user_id = $_SESSION['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ", $link);
$role_qu = mysql_fetch_array($role_query);

$all_menus = array('Dashboard', 'Property-Management', 'CRM-Rental', 'CRM-Hotel', 'Operation', 'Account-Module', 'Biller-Module', 'Rate-Plan-Module', 'User-Access-Settings', 'User-Account-Management', 'Management-Committee', 'Complaints', 'Maintenance', 'Concierge-Management', 'House-Keeping-Management', 'Laundry-Management', 'Construction-Module', 'Agency', 'Settings', 'Control-Module', 'CMS-Module', 'Report');
$report_menus = ['Asset Report', 'Collection Report', 'Collection Summary Report', 'Contract Report', 'Contract Expiry Report', 'Employee Target Report', 'Deposit Report', 'Deposit Collection Report', 'Deposit Summary Report', 'Invoice Report', 'Invoice Detail Report', 'Invoice Summary Report', 'Occupancy Report', 'Occupancy History Report', 'Over Due Report', 'Monthly Revenue Report', 'Revenue Report', 'Revenue Contract Report', 'Revenue Contract Report History', 'Unit History Report', 'Unit Maintenance Report', 'Unit Status Report', 'Visitors Report'];

$role_id = '';
$s_name = '';
$s_email = '';
$s_contact = '';
$s_pre_address = '';
$s_status = 1;
$s_password = '';
$s_image = '';
$sys_set_menus = '';
$assign_complex = '';
$button_text = "Save Information";
$form_url = EPMS_URL . "setting/staff_users.php";
$image_emp = WEB_URL . 'img/no_image.jpg';
$hval = 0;
if (isset($_POST['s_name'])) {
    if (isset($_POST['assign_complex']) && $_POST['assign_complex']) {
        $_POST['assign_complex'] = json_encode($_POST['assign_complex']);
    } else {
        $_POST['assign_complex'] = null;
    }

    if (isset($_POST['sys_set_menus']) && $_POST['sys_set_menus']) {
        $_POST['sys_set_menus'] = json_encode($_POST['sys_set_menus']);
    } else {
        $_POST['sys_set_menus'] = NULL;
    }

    if ($_POST['hdnSpid'] == '0') {
        $image_url = uploadImage();

        //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
        $sql = "INSERT INTO `staff`(`user_id`,`asigned_role_id`,`role_id`,`s_name`,`s_email`,`s_contact`,`s_pre_address`,`s_status`,`s_password`,`assign_complex`,`s_image`,`access_menus`) VALUES ('$user_id','$_SESSION[login_type]','$_POST[role_id]','$_POST[s_name]','$_POST[s_email]','$_POST[s_contact]','$_POST[s_pre_address]','$_POST[s_status]','$_POST[s_password]','$_POST[assign_complex]','$image_url','$_POST[sys_set_menus]')";
        // echo $sql;die();
        mysql_query($sql, $link);
        mysql_close($link);
        setFlashMessage("add");
        header("Location: ".EPMS_URL . 'setting/staff_users.php');
    } else {
        $image_url = uploadImage();
        if ($image_url) {
            $sql_update = "UPDATE `staff` set access_menus = '" . $_POST['sys_set_menus'] . "',  role_id = '" . $_POST['role_id'] . "',s_name = '" . $_POST['s_name'] . "',s_email = '" . $_POST['s_email'] . "',s_contact = '" . $_POST['s_contact'] . "',s_pre_address = '" . $_POST['s_pre_address'] . "',s_status = '" . $_POST['s_status'] . "',s_password = '" . $_POST['s_password'] . "',assign_complex = '" . $_POST['assign_complex'] . "',s_image = '" . $image_url . "' where staff_id= '" . (int)$_POST['hdnSpid'] . "'";
            mysql_query($sql_update, $link);
        } else {
            $sql_update = "UPDATE `staff` set access_menus = '" . $_POST['sys_set_menus'] . "', role_id = '" . $_POST['role_id'] . "',s_name = '" . $_POST['s_name'] . "',s_email = '" . $_POST['s_email'] . "',s_contact = '" . $_POST['s_contact'] . "',s_pre_address = '" . $_POST['s_pre_address'] . "',s_status = '" . $_POST['s_status'] . "',s_password = '" . $_POST['s_password'] . "',assign_complex = '" . $_POST['assign_complex'] . "' where staff_id= '" . (int)$_POST['hdnSpid'] . "'";
            mysql_query($sql_update, $link);
        }

        mysql_close($link);
        setFlashMessage("up");
        header("Location: ".EPMS_URL . 'setting/staff_users.php');
    }
}

if (isset($_GET['spid']) && $_GET['spid'] != '') {
    $result = mysql_query("SELECT * from staff a where a.staff_id= '" . (int)$_GET['spid'] . "'", $link);

    if ($row = mysql_fetch_array($result)) {
        $sys_set_menus = $row['access_menus'];
        $role_id = $row['role_id'];
        $s_name = $row['s_name'];
        $s_email = $row['s_email'];
        $s_contact = $row['s_contact'];
        $s_pre_address = $row['s_pre_address'];
        $s_status = $row['s_status'];
        $s_password = $row['s_password'];
        $assign_complex = $row['assign_complex'];
        if ($assign_complex) {
            $assign_complex = json_decode($assign_complex, true);
        }

        if ($row['s_image'] != '') {
            $image_emp = WEB_URL . 'img/upload/' . $row['s_image'];
            $img_track = $row['s_image'];
        }
        $button_text = "Update Information";
        $form_url = EPMS_URL . "setting/staff_users.php?spid=" . $_GET['spid'];
        $hval = $row['staff_id'];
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

?>


    <!-- Main content -->
    <section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <h3 class="box-title">Staff Users Form</h3>
                <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post"
                      enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="s_name"><span style="color: red;">*</span>Name :</label>
                            <input type="text" name="s_name" id="s_name" value="<?php echo $s_name; ?>"
                                   class="form-control" required/>
                        </div>

                        <div class="form-group">
                            <label for="s_email"><span style="color: red;">*</span>Email :</label>
                            <input type="email" name="s_email" id="s_email" value="<?php echo $s_email; ?>"
                                   class="form-control" required/>
                        </div>

                        <div class="form-group">
                            <label for="s_password"><span style="color: red;">*</span>Password :</label>
                            <input type="password" name="s_password" value="<?php echo $s_password; ?>" id="s_password"
                                   class="form-control" required/>
                        </div>

                        <div class="form-group">
                            <label for="s_contact"><span style="color: red;">*</span>Contact No :</label>
                            <input type="text" name="s_contact" id="s_contact" value="<?php echo $s_contact; ?>"
                                   class="form-control" required/>
                        </div>

                        <div class="form-group">
                            <label for="s_pre_address">Address :</label>
                            <textarea name="s_pre_address" id="s_pre_address"
                                      class="form-control"><?php echo $s_pre_address; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="role_id">Role :</label>
                            <select class="form-control" name="role_id" id="role_id">
                                <option value="0">Select Roles</option>
                                <?php $not_roles = [1, 2, 3, 4, 5];

                                if (gw_num($role_qu['role_id']) == 15) {
                                    $not_roles = [1, 2, 3, 4, 5, 15];
                                }

                                $not_roles = gw_implode("','", $not_roles);
                                $rol_result = mysql_query("SELECT * FROM roles WHERE role_id NOT IN ('" . $not_roles . "')", $link);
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

                        <div class="form-group" style="display: none">
                            <label for="role_id">Assign Complex :</label>
                            <select class="form-control" name="assign_complex[]" multiple>
                                <!-- <option value="0">Select Complex</option> -->
                                <?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info order by bldid ASC", $link);
                                while ($row_cpomplex = mysql_fetch_array($result_complex)) {
                                    if ($assign_complex) {
                                        if (gw_in_array($row_cpomplex['bldid'], $assign_complex)) {
                                            echo '<option selected value="' . $row_cpomplex['bldid'] . '">' . $row_cpomplex['name'] . '</option>';
                                        } else {
                                            echo '<option value="' . $row_cpomplex['bldid'] . '">' . $row_cpomplex['name'] . '</option>';
                                        }
                                    } else {
                                        echo '<option value="' . $row_cpomplex['bldid'] . '">' . $row_cpomplex['name'] . '</option>';
                                    }
                                } ?>
                            </select>

                            <p class="gj_note">Note : Press CTRL + select to Choose Multiple</p>
                        </div>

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


                        <div class="form-group">
                            <label for="Prsnttxtarea">Upload Image :</label>
                            <img class="form-control" src="<?php echo $image_emp; ?>" style="height:100px;width:100px;"
                                 id="output"/>
                            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>"/>
                            <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image']; ?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)"/>
            </span></div>

                        <?php if (gw_num($role_qu['role_id']) == 15) { ?>
                            <section class="content contractnewclass gj_sys_set_mnu_sec">
                                <div class="row">
                                    <div class="col-md-12 insidecolstyle">
                                        <h4 class="box-title">
                                            <?php echo 'Set Privileges'; ?>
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
                                                <div class="insiderows gj_sys_set_sec3 an_nmwcodeevg"
                                                     id="gj_sys_set_sec3">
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

                            <?php } ?>


                        <?php } ?>


                        <div class="form-group buttonrightclass">
                            <input type="submit" name="submit" class="btn btn-primary  ouis ppp"
                                   value="<?php echo $button_text; ?>"/>
                            &nbsp;
                            <input type="reset"
                                   onClick="javascript:window.location.href='<?php echo EPMS_URL; ?>setting/staff_users.php';"
                                   name="btnReset" id="btnReset" value="Reset" class="btn btn-primary ggis ouis ppp"/>
                        </div>
                    </div>


                    <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
                </form>

                <!-- /.box-body -->
                <?php
                if (isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0) {

                    $sqlx = "DELETE FROM staff WHERE staff_id=" . $_GET['delid'];
                    mysql_query($sqlx, $link);

                    setFlashMessage("del");
                    header("Location: ".EPMS_URL . 'setting/staff_users.php');
                }
                ?>
                <!-- Main content -->
                <section class="content">
                    <!-- Full Width boxes (Stat box) -->
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="box box-info">
                                <div class="box-header">
                                    <h3 class="box-title">Staff Users List</h3>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <table class="table sakotable table-bordered table-striped dt-responsive">
                                        <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Email</th>
                                            <th>Contact</th>
                                            <th>Role</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $result = mysql_query("SELECT * from staff a  order by a.staff_id DESC", $link);
                                        if (gw_num($role_qu['role_id']) == 15) {
                                            $result = mysql_query("SELECT * from staff a where a.user_id='$user_id' order by a.staff_id DESC", $link);
                                        }

                                        while ($row = mysql_fetch_array($result)) {
                                            $phpdate = gw_strtotime($row['created_at']);
                                            $date = gw_date('d/m/Y H:i:s', $phpdate);

                                            $role_name = '------';

                                            $rl_result = mysql_query("SELECT * FROM roles WHERE role_id =" . $row['role_id'], $link);
                                            if ($rl_row = mysql_fetch_array($rl_result)) {
                                                $role_name = $rl_row['role_name'];
                                            }
                                            ?>
                                            <tr>
                                                <td><?php echo $row['s_name']; ?></td>
                                                <td><?php echo $row['s_email']; ?></td>
                                                <td><?php echo $row['s_contact']; ?></td>
                                                <td><?php echo $role_name; ?></td>
                                                <td>
                                                    <a class="btn btn-primary" data-toggle="tooltip"
                                                       href="<?php echo EPMS_URL; ?>setting/staff_users.php?spid=<?php echo $row['staff_id']; ?>"
                                                       data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                                                    <a class="btn btn-danger" data-toggle="tooltip"
                                                       onclick="deleteAdmin(<?php echo $row['staff_id']; ?>);"
                                                       href="javascript:;" data-original-title="Delete"><i
                                                                class="fa fa-trash-o"></i></a>
                                                    <a href="<?php echo EPMS_URL; ?>setting/properties.php?sb_id=<?php echo $row['staff_id']; ?>"
                                                       class="btn btn-danger">PROPERTIES</a>
                                                </td>
                                            </tr>
                                        <?php }
                                        mysql_close($link); ?>
                                        </tbody>
                                        <tfoot>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact</th>
                                            <th>Role</th>
                                            <th>Action</th>
                                        </tr>
                                        </tfoot>
                                    </table>
                                </div>
                                <!-- /.box-body -->
                            </div>
                            <!-- /.box -->
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
            </div>
            <!-- /.box -->
        </div>
    </div>
    <!-- /.row -->
    <script type="text/javascript">
        function deleteAdmin(Id) {
            var iAnswer = confirm("Are you sure you want to delete this Developer it will affect all related entities ?");
            if (iAnswer) {
                window.location = '<?php echo EPMS_URL;?>setting/staff_users.php?delid=' + Id;
            }
        }

        if ($('#role_id').val() == 12) {
            $('.gj_mainten_staff_only').slideDown();
        } else {
            $('.gj_mainten_staff_only').slideUp();
        }

        $(document).on('change', '#role_id', function (e) {
            if ($('#role_id').val() == 12) {
                $('.gj_mainten_staff_only').slideDown();
            } else {
                $('.gj_mainten_staff_only').slideUp();
            }
        });
    </script>
<?php include('../footer.php'); ?>