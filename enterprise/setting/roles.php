<?php require_once __DIR__ . '/../../php_compat.php';
include('../header.php');
include_once get_lang_path('lang_member_type_setup.php');

$role_name = '';
$button_text = $_data['save_button_text'];
$form_url = EPMS_URL . "setting/roles.php";

$hval = 0;

$station_logo = WEB_URL . 'img/no_image.jpg';
$img_track = '';

if (isset($_POST['txtrole_name'])) {
    if ($_POST['hdnSpid'] == '0') {

        $sql = "INSERT INTO `roles`(`role_name`) VALUES ('$_POST[txtrole_name]')";

        mysql_query($sql, $link);
        mysql_close($link);
        setFlashMessage("add");
        header("Location: ".EPMS_URL . 'setting/roles.php');
    } else {

        $sql_update = "UPDATE `roles` set role_name = '$_POST[txtrole_name]' where role_id= '" . (int)$_POST['hdnSpid'] . "'";
        mysql_query($sql_update, $link);
        mysql_close($link);
        setFlashMessage("up");
        header("Location: ".EPMS_URL . 'setting/roles.php');
    }

    $success = "block";
}

if (isset($_GET['spid']) && $_GET['spid'] != '') {
    $result_location = mysql_query("SELECT * FROM roles where role_id= '" . (int)$_GET['spid'] . "'", $link);
    if ($row = mysql_fetch_array($result_location)) {
        $role_name = $row['role_name'];
        $button_text = "Update";
        $form_url = EPMS_URL . "setting/roles.php?id=" . $_GET['spid'];
        $hval = $row['role_id'];
    }

}

?>

<div class="box box-info">
    <h3 class="box-title"><?php echo "Roles"; ?></h3>
    <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post"
          enctype="multipart/form-data">
        <div class="box-body">
            <div class="form-group">
                <label for="txtrole_name">Role Name :</label>
                <input type="text" name="txtrole_name" value="<?php echo $role_name; ?>" id="txtrole_name"
                       class="form-control"/>
            </div>
            <div class="form-group fars pull-right">
                <input type="submit" name="submit" class="btn btn-primary ouis ppp"
                       value="<?php echo $button_text; ?>"/>
                &nbsp;
                <input type="reset"
                       onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/roles.php';"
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
        if (gw_num($_GET['delid']) > 5) {
            $sqlx = "DELETE FROM `roles` WHERE role_id = " . $_GET['delid'];
            mysql_query($sqlx, $link);
            setFlashMessage("del");
            header("Location: ".EPMS_URL . 'setting/roles.php');
        }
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
                        <table class="table sakotable table-bordered table-striped dt-responsive">
                            <thead>
                            <tr>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $result = mysql_query("SELECT * FROM roles order by role_id ASC ", $link);
                            while ($row = mysql_fetch_array($result)) {
                                ?>
                                <tr>
                                    <td><?php echo $row['role_name']; ?></td>
                                    <td>
                                        <a class="btn btn-primary" data-toggle="tooltip"
                                           href="<?php echo EPMS_URL; ?>setting/roles.php?spid=<?php echo $row['role_id']; ?>"
                                           data-original-title="<?php echo $_data['edit_text']; ?>"><i
                                                    class="fa fa-pencil"></i></a>

                                        <?php if (gw_num($row['role_id']) > 5) { ?>
                                            <a class="btn btn-danger" data-toggle="tooltip"
                                               onclick="deletestatusType(<?php echo $row['role_id']; ?>);"
                                               href="javascript:;"
                                               data-original-title="<?php echo $_data['delete_text']; ?>"><i
                                                        class="fa fa-trash-o"></i></a>
                                        <?php } ?>

                                        <div id="employee_view_<?php echo $row['role_id']; ?>"
                                             class="modal fade" tabindex="-1" role="dialog"
                                             aria-labelledby="myModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header orange_header">
                                                        <button aria-label="Close" data-dismiss="modal"
                                                                class="close" type="button"><span
                                                                    aria-hidden="true"><i class="fa fa-times-circle
"></i></span></button>
                                                        <h3 class="modal-title"><?php echo $_data['text_8']; ?></h3>
                                                    </div>
                                                    <div class="modal-body model_view" align="center">&nbsp;
                                                        <div>
                                                            <!--<img class="photo_img_round" style="width:100px;height:100px;" src="<?php //echo $station_logo;
                                                            ?>" />--></div>
                                                        <div class="model_title"><?php //echo $row['station_name'];
                                                            ?></div>
                                                    </div>
                                                    <div class="modal-body">
                                                        <h3 style="text-decoration:underline;"><?php echo 'Details Information'; ?></h3>
                                                        <div class="row">
                                                            <div class="col-xs-12 jaz">

                                                                <table class="table tablcss">
                                                                    <tbody>

                                                                    <tr>
                                                                        <td>

                                                                            <b>Roles :</b></td>
                                                                        <td><?php echo $row['role_name']; ?> </td>
                                                                    </tr>


                                                                    </tbody>
                                                                </table>


                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- /.modal-content -->
                                                </div>
                                            </div>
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

<!-- /.row -->
<script type="text/javascript">
    function deletestatusType(Id) {
        var iAnswer = confirm("Are you sure you want to delete?");
        if (iAnswer) {
            window.location = '<?php echo EPMS_URL;?>setting/roles.php?delid=' + Id;
        }
    }
</script>

<?php include('../footer.php'); ?>
