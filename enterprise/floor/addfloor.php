<?php require_once __DIR__ . '/../../php_compat.php';
include('../header.php');
include_once get_lang_path('lang_add_floor.php');


$floor_no = '';
$branch_id = '';
$title = 'Add New Floor';
$button_text = $_data['save_button_text'];
$successful_msg = "Add Floor Successfully";
$form_url = EPMS_URL . "floor/addfloor.php";
$id = "";
$hdnid = "0";

if (isset($_POST['txtFloor'])) {
    if (isset($_POST['hdn']) && $_POST['hdn'] == '0') {

        $sql = "INSERT INTO `tbl_add_floor`(floor_no) values('$_POST[txtFloor]')";
        //echo $sql;
        //die();
        mysql_query($sql, $link);
        mysql_close($link);

        setFlashMessage("add");
        header("Location: " . EPMS_URL . 'floor/floorlist.php');
    } else {


        $sql = "UPDATE `tbl_add_floor` SET `floor_no`='" . $_POST['txtFloor'] . "' WHERE fid='" . $_GET['id'] . "'";
        mysql_query($sql, $link);
        setFlashMessage("up");
        header("Location: " . EPMS_URL . 'floor/floorlist.php');
    }

}

if (isset($_GET['id']) && $_GET['id'] != '') {
    $result = mysql_query("SELECT * FROM tbl_add_floor where fid = '" . $_GET['id'] . "'", $link);
    while ($row = mysql_fetch_array($result)) {
        $floor_no = $row['floor_no'];
        $hdnid = $_GET['id'];
        $title = 'Update Floor';
        $button_text = $_data['update_button_text'];
        $successful_msg = "Update Floor Successfully";
        $form_url = EPMS_URL . "floor/addfloor.php?id=" . $_GET['id'];
    }
}
if (isset($_GET['mode']) && $_GET['mode'] == 'view') {
    $title = 'View Floor Details';
}
?>
    <!-- Content Header (Page header) -->

    <section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <h3 class="box-title"><?php echo $_data['add_new_floor_entry_text']; ?></h3>
                <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post"
                      enctype="multipart/form-data">
                    <div class="box-body outercontainercustomise">
                        <div class="form-group">
                            <label for="txtFloor"><span
                                        class="errorStar">*</span> <?php echo $_data['add_new_form_field_text_1']; ?> :</label>
                            <input type="text" name="txtFloor" value="<?php echo $floor_no; ?>" id="txtFloor"
                                   class="form-control"/>
                        </div>
                        <div class="form-group buttonrightclass">
                            <input type="submit" name="submit" class="btn btn-primary ouis ppp"
                                   value="<?php echo $button_text; ?>"/>
                        </div>
                    </div>
                    <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn"/>
                </form>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->
        </div>
    </div>
    <!-- /.row -->

    <script type="text/javascript">
        function validateMe() {
            if ($("#txtFloor").val() == '') {
                alert("Floor Required !!!");
                $("#txtFloor").focus();
                return false;
            } else {
                return true;
            }
        }
    </script>
<?php include('../footer.php'); ?>