<?php require_once __DIR__ . '/../../php_compat.php';
include('../header.php');
include_once get_lang_path('lang_member_type_setup.php');

$button_text = $_data['save_button_text'];
$form_url = EPMS_URL . "setting/privileges.php";

$hval = 0;

$station_logo = WEB_URL . 'img/no_image.jpg';
$img_track = '';
?>
<!-- Content Header (Page header) -->

<!-- Main content -->
<section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title"><?php echo $_data['text_2']; ?></h3>
                </div>

                <div class="form-group fars pull-right">
                    <a href="<?php echo EPMS_URL . 'setting/add_edit_privileges.php' ?>"
                       class="btn btn-primary ouis ppp">Set Privileges</a>
                </div>
                <!-- /.box-body -->
                <?php

                if (isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0) {
                    $sqlx = "DELETE FROM `privileges` WHERE privilege_id = " . $_GET['delid'];
                    mysql_query($sqlx, $link);
                    setFlashMessage("del");
                    header("Location: " . EPMS_URL . 'setting/privileges.php');
                }
                ?>
                <!-- Main content -->
                <section class="content">
                    <!-- Full Width boxes (Stat box) -->
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="box box-info">
                                <div class="box-header">
                                    <h3 class="box-title"><?php echo $_data['text_4']; ?></h3>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <div class="gj_filt_unit">
                                        <form action="<?php echo $form_url; ?>" method="get"
                                              enctype="multipart/form-data">
                                            <select id="gj_srh_user_type" name="srh_user_type" class="gj_srh_user_type">
                                                <option value="">Select User</option>

                                                <?php
                                                $ust = mysql_query("SELECT * FROM roles Where role_id != '5' order by role_id ASC ", $link);
                                                if ($ust) {
                                                    while ($roles = mysql_fetch_array($ust)) {
                                                        if (gw_eq($_GET['srh_user_type'] , $roles['role_id'])) {
                                                            echo '<option selected value="' . $roles['role_id'] . '">' . $roles['role_name'] . '</option>';
                                                        } else {
                                                            echo '<option value="' . $roles['role_id'] . '">' . $roles['role_name'] . '</option>';
                                                        }
                                                    }
                                                }
                                                ?>
                                            </select>

                                            <!-- <button type="submit" class="btn btn-primary gj_srh_unit_but">Submit</button> -->
                                        </form>
                                    </div>

                                    <table class="table sakotable table-bordered table-striped dt-responsive">
                                        <thead>
                                        <tr>
                                            <th>Modules</th>
                                            <th>User Type</th>
                                            <th>List</th>
                                            <th>Add</th>
                                            <th>Edit</th>
                                            <th>View</th>
                                            <th>Delete</th>
                                            <th>Status</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $n_sql = "";
                                        if (isset($_GET['srh_user_type']) && $_GET['srh_user_type']) {
                                            $n_sql = " Where user_type='" . $_GET['srh_user_type'] . "'";
                                        }
                                        $result = mysql_query("SELECT * FROM privileges " . $n_sql . " order by privilege_id ASC ", $link);
                                        while ($row = mysql_fetch_array($result)) {
                                            $result_mod = mysql_query("SELECT * FROM modules where module_id= '" . (int)$row['module'] . "'", $link);
                                            $mod_name = "-----";
                                            if ($row_mod = mysql_fetch_array($result_mod)) {
                                                $mod_name = $row_mod['module_name'];
                                            }

                                            $result_role = mysql_query("SELECT * FROM roles where role_id= '" . (int)$row['user_type'] . "'", $link);
                                            $role_name = "-----";
                                            if ($row_role = mysql_fetch_array($result_role)) {
                                                $role_name = $row_role['role_name'];
                                            }
                                            ?>
                                            <tr>
                                                <td><?php echo $mod_name; ?></td>

                                                <td><?php echo $role_name; ?></td>

                                                <!-- <td>
                      <?php if (gw_num($row['user_type']) == 1) {
                                                    echo "Developer";
                                                } else if (gw_num($row['user_type']) == 2) {
                                                    echo "Owner";
                                                } else if (gw_num($row['user_type']) == 3) {
                                                    echo "Employee";
                                                } else if (gw_num($row['user_type']) == 4) {
                                                    echo "Renter";
                                                } else {
                                                    echo "-----";
                                                } ?>
                        
                      </td> -->

                                                <td>
                                                    <?php
                                                    if (gw_num($row['list']) == 1) {
                                                        echo "Enable";
                                                    } else {
                                                        echo "Disable";
                                                    }
                                                    ?>
                                                </td>

                                                <td>
                                                    <?php
                                                    if (gw_num($row['add']) == 1) {
                                                        echo "Enable";
                                                    } else {
                                                        echo "Disable";
                                                    }
                                                    ?>
                                                </td>

                                                <td>
                                                    <?php
                                                    if (gw_num($row['edit']) == 1) {
                                                        echo "Enable";
                                                    } else {
                                                        echo "Disable";
                                                    }
                                                    ?>
                                                </td>

                                                <td>
                                                    <?php
                                                    if (gw_num($row['view']) == 1) {
                                                        echo "Enable";
                                                    } else {
                                                        echo "Disable";
                                                    }
                                                    ?>
                                                </td>

                                                <td>
                                                    <?php
                                                    if (gw_num($row['delete']) == 1) {
                                                        echo "Enable";
                                                    } else {
                                                        echo "Disable";
                                                    }
                                                    ?>
                                                </td>

                                                <td>
                                                    <?php
                                                    if (gw_num($row['status']) == 1) {
                                                        echo "Enable";
                                                    } else {
                                                        echo "Disable";
                                                    }
                                                    ?>
                                                </td>

                                            </tr>
                                        <?php }
                                        mysql_close($link); ?>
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
            </div>
            <!-- /.box -->
        </div>
    </div>
    <!-- /.row -->
    <script type="text/javascript">
        function deletestatusType(Id) {
            var iAnswer = confirm("Are you sure you want to delete?");
            if (iAnswer) {
                window.location = '<?php echo EPMS_URL;?>setting/privileges.php?delid=' + Id;
            }
        }
    </script>

    <script type="text/javascript">
        $(".gj_srh_user_type").change(function () {
            $(this).closest('form').submit();
        });
    </script>

    <?php include('../footer.php'); ?>
