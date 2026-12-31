<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH . 'language/' . $lang_code_global . '/lang_member_type_setup.php');
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Source'", $link);
if (gw_num($_SESSION['login_type']) != 5) {
    if ($accs_row = mysql_fetch_array($accs_qry)) {
        // print_r($accs_row);die();
        if (gw_num($accs_row['list']) == 1) {
        } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
        }
    } else {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
}

$lead_source = '';
$button_text = $_data['save_button_text'];
$form_url = WEB_URL . "setting/leadsource.php";

$hval = 0;

$station_logo = WEB_URL . 'img/no_image.jpg';
$img_track = '';

if (isset($_POST['txtleadsource'])) {
    if ($_POST['hdnSpid'] == '0') {
        if (gw_num($_SESSION['login_type']) != 5) {
            $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Source'", $link);
            if ($accs_row = mysql_fetch_array($accs_qry)) {
                // print_r($accs_row);die();
                if (gw_num($accs_row['add']) == 1) {
                } else {
                    redirectTo(WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                redirectTo(WEB_URL . "dashboard.php?ad=acd");
            }
        }
        $sql = "INSERT INTO `tbl_lead_source`(`lead_source_name`) VALUES ('$_POST[txtleadsource]')";
        //echo $sql;
        //die();
        mysql_query($sql, $link);
        mysql_close($link);
        redirectTo(WEB_URL . 'setting/leadsource.php?m=add');
    } else {
        if (gw_num($_SESSION['login_type']) != 5) {
            $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Source'", $link);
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
        $sql_update = "UPDATE `tbl_lead_source` set lead_source_name = '$_POST[txtleadsource]' where  lead_source_id= '" . (int)$_POST['hdnSpid'] . "'";
        mysql_query($sql_update, $link);
        mysql_close($link);
        redirectTo(WEB_URL . 'setting/leadsource.php?m=up');
        /*echo "<script>alert('Update Successfully');</script>";*/
    }

    $success = "block";
}

if (isset($_GET['spid']) && $_GET['spid'] != '') {
    $result_location = mysql_query("SELECT * FROM tbl_lead_source where lead_source_id= '" . (int)$_GET['spid'] . "'", $link);
    if ($row = mysql_fetch_array($result_location)) {
        $lead_source = $row['lead_source_name'];
        $button_text = "Update";
        $form_url = WEB_URL . "setting/leadsource.php?id=" . $_GET['spid'];
        $hval = $row['lead_source_id'];
    }

}

?>

<?php

// if($_GET['edit']){
if (isset($_POST['update'])) {
    $id = $_GET['edit'];
    $meter_no = $_POST['meterno'];
    $meter_type = $_POST['meter_type'];
    $meter_reading_type = $_POST['meter_reading_type'];
    $complex = $_POST['complex'];
    $division = $_POST['division'];
    $unit = $_POST['unit'];
    $status = $_POST['status'];

    $sql = "UPDATE meter_setting SET meter_no='$meter_no', meter_type='$meter_type', meter_reading_type = '$meter_reading_type', complex='$complex', sub_divsion='$division', unit_number='$unit', status='$status' WHERE id= $id";

    $result = mysql_query($sql) or die(mysql_error());

}


if (isset($_POST['submit'])) {

    $meter_no = $_POST['meterno'];
    $meter_type = $_POST['meter_type'];
    $meter_reading_type = $_POST['meter_reading_type'];
//print_r($meter_reading_type);
    $complex = $_POST['complex'];
    $division = $_POST['division'];
    $unit = $_POST['unit'];
    $status = $_POST['status'];

    $sql = "INSERT INTO meter_setting (meter_no, meter_type, meter_reading_type, complex,sub_divsion,unit_number,status)
VALUES ('$meter_no', '$meter_type', '$meter_reading_type', '$complex','$division','$unit','$status')";

    $result = mysql_query($sql) or die(mysql_error());
//die(json_encode($result));
}


?>
<!-- Content Header (Page header) -->

<section class="content-header">
    <h1>Manage Meter </h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL ?>dashboard.php"><i
                        class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam']; ?></a></li>
        <li class="active"><a href="<?php echo WEB_URL ?>setting/setting.php"><?php echo $_data['setting']; ?></a></li>
        <li class="active">Manage Meter</li>
    </ol>
</section>
<!-- Main content -->
<section class="content">
    <!-- Full Width boxes (Stat box) -->
    <section class="row">
        <section class="col-md-12">

            <section class="box box-info">
                <div class="box-header">
                    <h3 class="box-title"><?php echo $_data['text_2']; ?></h3>
                </div>
                <!--<form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">-->
                <?php if ($_GET['edit']) {
                    $id = $_GET['edit'];
                    //echo $id;
                    $query = mysql_query("SELECT * FROM meter_setting WHERE id = '$id'");
                    while ($row = mysql_fetch_array($query)) {
                        //echo $row['id'];
                        $meter_no_get = $row['meter_no'];
                        $meter_type_get = $row['meter_type'];
                        $meter_reading_type_get = $row['meter_reading_type'];
                        $complex_get = $row['complex'];
                        $division_get = $row['sub_divsion'];
                        // echo base64_encode($division_get);
                        // die();
                        $unit_get = $row['unit_number'];
                        $status_get = $row['status'];
                    }

                }
                ?>
                <form method="post" action="">
                    <div class="col">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="txtleadsource">Enter Meter no:</label>
                                    <input type="text" name="meterno" value="<?php if ($_GET['edit']) {
                                        echo $meter_no_get;
                                    } ?>" class="form-control" required/>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="txtleadsource"> Meter Type:</label>
                                    <select class="form-control" name="meter_type" required>
                                        <option value="">Select</option>
                                        <option value="electricity" <?php if ($_GET['edit']) {
                                            if ($meter_type_get == 'electricity') echo 'selected';
                                        } ?> >Electricity
                                        </option>
                                        <option value="hydro" <?php if ($_GET['edit']) {
                                            if ($meter_type_get == 'hydro') echo 'selected';
                                        } ?>>Hydro/Water
                                        </option>
                                        <option value="gas" <?php if ($_GET['edit']) {
                                            if ($meter_type_get == 'gas') echo 'selected';
                                        } ?>>Gas
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="txtleadsource"> Meter Reading Type:</label>
                                    <select class="form-control" name="meter_reading_type" required>
                                        <option value="">Select</option>
                                        <option value="auto" <?php if ($_GET['edit']) {
                                            if ($meter_reading_type_get == 'auto') echo 'selected';
                                        } ?> >Auto
                                        </option>
                                        <option value="manual" <?php if ($_GET['edit']) {
                                            if ($meter_reading_type_get == 'manual') echo 'selected';
                                        } ?>>Manual
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="txtleadsource">Select Complex:</label>
                                    <select class="form-control" name="complex" required>
                                        <option value="">Select</option>
                                        <?php
                                        $result = '';
                                        if (gw_num($_SESSION['login_type']) != 5) {
                                            $clx_ids = [];
                                            if (isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
                                                $result_ppc = mysql_query("SELECT * FROM user_property_privileges WHERE role=" . $_SESSION['login_type'] . " AND user_id=" . $_SESSION['objLogin']['user_id']);
                                                while ($row_ppc = mysql_fetch_array($result_ppc)) {
                                                    gw_array_push($clx_ids, $row_ppc['complex_id']);
                                                }
                                            }

                                            if (gw_count($clx_ids) != 0) {
                                                $result = mysql_query("SELECT b.*,b.name as complexname,b.address as b_address,o.name as develpername,o.* FROM tbl_add_building_info AS b LEFT JOIN tbl_add_admin AS o ON b.ownername = o.aid WHERE b.bldid IN (" . gw_implode(',', $clx_ids) . ")");
                                            }
                                        } else {
                                            $result = mysql_query("SELECT b.*,b.name as complexname,b.address as b_address,o.name as develpername,o.* FROM tbl_add_building_info AS b LEFT JOIN tbl_add_admin AS o ON b.ownername = o.aid and ".get_complex_query('b'));
                                        }
                                        //  $result = mysql_query("SELECT b.*,o.* FROM tbl_add_building_info AS b INNER JOIN tbl_add_owner AS o ON b.ownername = o.ownid");
                                        while ($row = mysql_fetch_array($result)) {

                                            ?>
                                            <option value="<?php echo $row['complexname']; ?>" <?php if ($_GET['edit']) {
                                                if (gw_eq($complex_get , $row['complexname'])) echo 'selected';
                                            } ?>><?php echo $row['complexname']; ?></option>


                                            <?php
                                        }
                                        ?>
                                    </select>

                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="txtleadsource">Select Sub division:</label>
                                    <select class="form-control" name="division" required>
                                        <option value="">Select</option>
                                        <?php
                                        $branchids = $_SESSION['objLogin']['branch_id'];
                                        $usercondition = '';
                                        if ($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3') {

                                            $usercondition = " AND tbl_building_floor.branch_id IN ( " . $branchids . " )";
                                        }

                                        if (isset($_GET['id'])) {
                                            $idgetcondition = " AND a.building_id='" . $_GET['id'] . "'";
                                        } else {
                                            $idgetcondition = "";
                                        }


                                        $result = mysql_query("SELECT a.*,b.name,c.floor_no FROM tbl_building_floor AS a INNER JOIN tbl_add_building_info AS b ON a.building_id  = b.bldid INNER JOIN tbl_add_floor AS c ON a.floor_id  = c.fid WHERE a.building_floor_id IS NOT NULL" . $usercondition . $idgetcondition);

                                        //$result = mysql_query("SELECT a.*,b.name,c.floor_no FROM tbl_building_floor AS a INNER JOIN tbl_add_building_info AS b ON a.building_id  = b.bldid INNER JOIN tbl_add_floor AS c ON a.floor_id  = c.fid WHERE a.building_id='".$_GET['id']."' and a.branch_id = " . (int)$_SESSION['objLogin']['branch_id'] . "");

                                        //$result = mysql_query("SELECT b.*,o.* FROM tbl_add_building_info AS b INNER JOIN tbl_add_owner AS o ON b.ownername = o.ownid");
                                        while ($row = mysql_fetch_array($result)) {


                                            ?>
                                            <option value="<?php echo $row['floor_no']; ?>" <?php if ($_GET['edit']) {
                                                if (gw_eq(base64_encode($division_get) , base64_encode($row['floor_no']))) echo 'selected';
                                            } ?>> <?php echo $row['floor_no']; ?>
                                                - <?php echo $row['name']; ?> </option>
                                        <?php } ?>
                                    </select>
                                </div>

                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="txtleadsource">Select unit no:</label>

                                    <select class="form-control" name="unit" required>
                                        <option value="">Select</option>
                                        <?php
                                        $result = mysql_query("Select b.name,g.floor_no,u.unit_no,u.uid,gd,sd,at,lt,u.building_floor_id,u.status as unitstatus,u.availability_status as availability_status from tbl_add_unit u inner join tbl_building_floor f on f.building_floor_id = u.building_floor_id inner join tbl_add_floor g on g.fid = f.floor_id inner join tbl_add_building_info b on b.bldid = f.building_id  where u.uid IS NOT NULL" . $idgetcondition . $srh_qry . $unit_status_qry . " order by u.uid ASC", $link);
                                        // echo "Select b.name,g.floor_no,u.unit_no,u.uid,gd,sd,at,lt,u.building_floor_id,u.status as unitstatus,u.availability_status as availability_status from tbl_add_unit u inner join tbl_building_floor f on f.building_floor_id = u.building_floor_id inner join tbl_add_floor g on g.fid = f.floor_id inner join tbl_add_building_info b on b.bldid = f.building_id  where u.uid IS NOT NULL".$idgetcondition.$srh_qry.$unit_status_qry. " order by u.uid ASC";die();
                                        while ($row = mysql_fetch_array($result)) {
                                            ?>
                                            <option value="<?php echo $row['unit_no']; ?>" <?php if ($_GET['edit']) {
                                                if (gw_eq($unit_get , $row['unit_no'])) echo 'selected';
                                            } ?>><?php echo $row['unit_no']; ?>
                                                - <?php echo $row['floor_no']; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="txtleadsource">Status:</label>
                                    <select class="form-control" name="status" required>
                                        <option value="">Select</option>
                                        <option value="active" <?php if ($_GET['edit']) {
                                            if ($status_get == 'active') echo 'selected';
                                        } ?>>Active
                                        </option>
                                        <option value="inactive" <?php if ($_GET['edit']) {
                                            if ($status_get == 'inactive') echo 'selected';
                                        } ?>>InActive
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 m-auto">
                                <div class="form-group fars buttonrightclass">

                                    <?php if ($_GET['edit']) {
                                        echo ' <input type="submit" name="update" class="btn btn-primary ouis ppp" value="Update"/>
                  <a onclick="back()" class="btn btn-primary" style="height: 33; margin-top: 15;;"> Back </a> ';
                                    } else {
                                        echo '<input type="submit" name="submit" class="btn btn-primary ouis ppp" value="Create"/>';
                                    }
                                    ?>

                                    &nbsp;

                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
                </form>

                <!-- /.box-body -->

                <?php
                $delinfo = 'none';
                $addinfo = 'none';
                $msg = "";
                if (isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0) {
                    if (gw_num($_SESSION['login_type']) != 5) {
                        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Lead Source'", $link);
                        if ($accs_row = mysql_fetch_array($accs_qry)) {
                            // print_r($accs_row);die();
                            if (gw_num($accs_row['delete']) == 1) {
                            } else {
                                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                            }
                        } else {
                            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                        }
                    }
                    $sqlx = "DELETE FROM `meter_setting` WHERE id = " . $_GET['delid'];
                    mysql_query($sqlx, $link);
                    $delinfo = 'block';
                }
                if (isset($_GET['m']) && $_GET['m'] == 'add') {
                    $addinfo = 'block';
                    $msg = "Added Successfully";
                }
                if (isset($_GET['m']) && $_GET['m'] == 'up') {
                    $addinfo = 'block';
                    $msg = "Updated Successfully";
                }
                ?>
                <!--Main content -->
                <section class="content">
                    <!--Full Width boxes (Stat box) -->
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i
                                            class="fa fa-close"></i></button>
                                <h4><i class="icon fa fa-ban"></i> Deleted Sucessfully !</h4>
                                <?php echo "Deleted information Sucessfully" ?> </div>
                            <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i
                                            class="fa fa-close"></i></button>
                                <h4><i class="icon fa fa-check"></i> <?php echo $_data['success']; ?> !</h4>
                                <?php echo $msg; ?> </div>
                            <div class="box box-info">
                                <div class="box-header">
                                    <h3 class="box-title"><?php echo $_data['text_4']; ?></h3>
                                </div>
                                <div class="box-body ">
                                    <table class="table sakotable table-bordered table-striped dt-responsive">
                                        <thead>
                                        <tr>
                                            <th>Sl no</th>
                                            <th>Meter No</th>
                                            <th>Meter Type</th>
                                            <th>Meter Reading Type</th>
                                            <th>Unit no</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        //$sql = "SELECT id, firstname, lastname FROM MyGuests";
                                        $result = mysql_query("SELECT * FROM meter_setting");
                                        //die(json_encode($result));
                                        while ($row = mysql_fetch_array($result)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $row['id'] ?></td>
                                                <td><?php echo $row['meter_no'] ?></td>
                                                <td><?php echo $row['meter_type'] ?></td>
                                                <td><?php echo $row['meter_reading_type'] ?></td>
                                                <td><?php echo $row['unit_number'] ?></td>
                                                <td><?php echo $row['status'] ?></td>
                                                <td>
                                                    <a class="btn btn-primary" data-toggle="tooltip"
                                                       href="<?php echo WEB_URL; ?>setting/meter-settings.php?edit=<?php echo $row['id']; ?>"
                                                       data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                                                    <a class="btn btn-danger" data-toggle="tooltip"
                                                       onclick="deteleMeter(<?php echo $row['id']; ?>);"
                                                       href="javascript:void(0);" data-original-title="Delete"><i
                                                                class="fa fa-trash-o"></i></a></td>
                                            </tr>


                                        <?php }
                                        mysql_close($link); ?>
                                        </tbody>
                                    </table>


                                </div>


                            </div>
                        </div>
                        <!-- /.modal-content -->
                    </div>
                </section>
            </section>
        </section>
    </section>
    <!-- /.box-body -->
</section>
<!-- /.row -->
<script type="text/javascript">

    function back() {
        //alert('spotedf');
        window.location = '<?php echo WEB_URL;?>setting/meter-settings.php';
    }

    function deteleMeter(Id) {
        var iAnswer = confirm("Are you sure you want to delete?");
        if (iAnswer) {
            window.location = '<?php echo WEB_URL;?>setting/meter-settings.php?delid=' + Id;
        }
    }
</script>

<?php include('../footer.php'); ?>
