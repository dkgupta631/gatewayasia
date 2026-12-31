<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH . 'language/' . $lang_code_global . '/lang_member_type_setup.php');
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}
$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];
$role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ", $link);
$role_qu = mysql_fetch_array($role_query);


$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Payment Types'", $link);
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

$plot_type = '';
$show_report = 2;
$button_text = $_data['save_button_text'];
$form_url = WEB_URL . "contractpayments/paymenttypes.php";

$hval = 0;

$station_logo = WEB_URL . 'img/no_image.jpg';
$img_track = '';

if (isset($_POST['txtplottype'])) {
    if ($_POST['hdnSpid'] == '0') {
        if (gw_num($_SESSION['login_type']) != 5) {
            $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Payment Types'", $link);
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
        $sql = "INSERT INTO `tbl_payment_types`(`type_name`,`user_id`,`show_report`) VALUES ('$_POST[txtplottype]','$user_id','$_POST[show_report]')";
        //echo $sql;
        //die();
        mysql_query($sql, $link);
        mysql_close($link);
        redirectTo(WEB_URL . 'contractpayments/paymenttypes.php?m=add');
    } else {
        if (gw_num($_SESSION['login_type']) != 5) {
            $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Payment Types'", $link);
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
        $sql_update = "UPDATE `tbl_payment_types` set type_name = '$_POST[txtplottype]', show_report='$_POST[show_report]' where payment_type_id= '" . (int)$_POST['hdnSpid'] . "'";
        mysql_query($sql_update, $link);
        mysql_close($link);
        redirectTo(WEB_URL . 'contractpayments/paymenttypes.php?m=up');
        /*echo "<script>alert('Update Successfully');</script>";*/
    }

    $success = "block";
}

if (isset($_GET['spid']) && $_GET['spid'] != '') {
    $result_location = mysql_query("SELECT * FROM tbl_payment_types where payment_type_id= '" . (int)$_GET['spid'] . "'", $link);
    if ($row = mysql_fetch_array($result_location)) {
        $plot_type = $row['type_name'];
        $show_report = $row['show_report'];
        $button_text = "Update";
        $form_url = WEB_URL . "contractpayments/paymenttypes.php?id=" . $_GET['spid'];
        $hval = $row['payment_type_id'];
    }

}

?>
<!-- Content Header (Page header) -->

<section class="content-header">
    <h1>Payment Type</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL ?>dashboard.php"><i
                        class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam']; ?></a></li>
        <li class="active"><a href="<?php echo WEB_URL ?>contractpayments/paymenttypes.php">Payment Type</a></li>

    </ol>
   <!-- <div class="topbackplusadd"><a class="btn btn-primary" title="" data-toggle="tooltip"
                                   href="<?php /*echo WEB_URL; */?>contractpayments/paymenttypes.php"
                                   data-original-title="<?php /*echo $_data['back_text']; */?>"><i class="fa fa-reply"></i></a>
    </div>-->
</section>
<!-- Main content -->
<section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title"><?php echo $_data['text_2']; ?></h3>
                </div>
                <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post"
                      enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="txtplottype">Payment Type :</label>
                            <input type="text" name="txtplottype" value="<?php echo $plot_type; ?>" id="txtplottype"
                                   class="form-control"/>
                        </div>
                        <div class="form-group">
                            <label for="show_report">Status :</label>

                            <select class="form-control" name="show_report" id="show_report">
                                <option value="2">Select Status</option>
                                <option <?php if(gw_num($show_report) == 1) { echo "selected"; } ?> value="1">Active</option>
                                <option <?php if(gw_num($show_report) == 2) { echo "selected"; } ?> value="2">Deactive</option>
                            </select>
                        </div>
                        <div class="form-group fars pull-right">
                            <input type="submit" name="submit" class="btn btn-primary ouis ppp"
                                   value="<?php echo $button_text; ?>"/>
                            &nbsp;
                            <input type="reset"
                                   onClick="javascript:window.location.href='<?php echo WEB_URL; ?>contractpayments/paymenttypes.php';"
                                   name="btnReset" id="btnReset" value="<?php echo $_data['reset']; ?>"
                                   class="btn btn-primary ouis ppp ggis"/>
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
                        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Payment Types'", $link);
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

                    $sqlx = "DELETE FROM `tbl_payment_types` WHERE payment_type_id = " . $_GET['delid'];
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
                <!-- Main content -->
                <section class="content">
                    <!-- Full Width boxes (Stat box) -->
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
                                <!-- /.box-header -->
                                <div class="box-body">
                                    <table class="table sakotable table-bordered table-striped dt-responsive">
                                        <thead>
                                        <tr>
                                            <th>Payment Type</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php

                                        if (gw_num($role_qu['role_id']) == 15) {
                                            $result = mysql_query("SELECT * FROM tbl_payment_types where user_id='$user_id' order by payment_type_id ASC ", $link);
                                        } else {
                                            $result = mysql_query("SELECT * FROM tbl_payment_types order by payment_type_id ASC ", $link);
                                        }
                                        while ($row = mysql_fetch_array($result)) {
                                            ?>
                                            <tr>
                                                <td><?php echo $row['type_name']; ?></td>
                                                <td>
                                                    <a class="btn btn-primary" data-toggle="tooltip"
                                                       href="<?php echo WEB_URL; ?>contractpayments/paymenttypes.php?spid=<?php echo $row['payment_type_id']; ?>"
                                                       data-original-title="<?php echo $_data['edit_text']; ?>"><i
                                                                class="fa fa-pencil"></i></a>
                                                    <a class="btn btn-danger" data-toggle="tooltip"
                                                       onclick="deletestatusType(<?php echo $row['payment_type_id']; ?>);"
                                                       href="javascript:;"
                                                       data-original-title="<?php echo $_data['delete_text']; ?>"><i
                                                                class="fa fa-trash-o"></i></a>

                                                    <span class="gj_show_rep_span">
                        <input data-id="<?php echo $row['payment_type_id']; ?>" type="checkbox"
                               name="show_report[]" <?php if (gw_num($row['show_report']) == 1) {
                            echo "checked";
                        } ?> value="<?php echo $row['show_report']; ?>" class="gj_show_report">
                      </span>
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
                // window.location = '<?php echo WEB_URL;?>setting/parkingslot.php?delid=' + Id;
                window.location = '<?php echo WEB_URL;?>contractpayments/paymenttypes.php?delid=' + Id;
            }
        }

        $('body').on('change', '.gj_show_report', function () {
            var payment_type_id = 0;
            var show = 2;
            if ($(this).val() == 2) {
                var show = 1;
            }

            if ($(this).attr('data-id')) {
                payment_type_id = $(this).attr('data-id');

                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL . "contractpayments/ajax_pay_types.php"; ?>',

                    data: {payment_type_id: payment_type_id, show: show, type: 'set_show_report'},
                    success: function (data) {
                        if (data == 1) {
                            window.location.reload();
                        }
                    },
                });
            }
        });
    </script>

    <?php include('../footer.php'); ?>
