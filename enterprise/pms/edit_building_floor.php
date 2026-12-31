<?php require_once __DIR__ . '/../../php_compat.php';
include('../header.php');
include_once get_lang_path('lang_add_building_floor_info.php');

$title = $_data['text_edit'];
$button_text = $_data['update_button_text'];
$form_url = EPMS_URL . "pms/edit_building_floor.php";
$id = "";
$hdnid = "0";
$image_building = WEB_URL . 'img/no_image.jpg';
$img_track = '';
$rowx_unit = array();

if (isset($_POST['txtFname'])) {
    //$sqlx = "DELETE FROM `tbl_add_building_info`";
    //mysql_query($sqlx,$link);
    $image_url = uploadImage();
    if ($image_url == '') {
        $image_url = $_POST['img_exist'];
    }

    $bookstatus = "";
    $booktype = $_POST['txtbookingtype'];
    if ($booktype == "rent") {
        $bookstatus = "available_for_rent";
    } else if ($booktype == "sale") {
        $bookstatus = "available_for_sale";
    } else if ($booktype == "both") {
        $bookstatus = "available_for_both";
    }

    if (isset($_POST['txtFPrice']) && $_POST['txtFPrice']) {
    } else {
        $_POST['txtFPrice'] = 0;
    }

    if (isset($_POST['txtFsalePrice']) && $_POST['txtFsalePrice']) {
    } else {
        $_POST['txtFsalePrice'] = 0;
    }

    $sql = "UPDATE `tbl_building_floor` SET `building_id`='" . $_POST['txtFBuilding'] . "',`floor_id`='" . $_POST['txtFname'] . "',`price`='" . $_POST['txtFPrice'] . "',`sqft`='" . $_POST['txtFSqft'] . "',`date`='" . gw_date("Y-m-d") . "',`floor_image`='" . $image_url . "',`specification`='" . $_POST['txtFSpecification'] . "',`floor_sale_price`='" . $_POST['txtFsalePrice'] . "',`floor_book_type`='" . $_POST['txtbookingtype'] . "',`youtubelink`='" . $_POST['txtyoutube'] . "',`floor_availability`='" . $bookstatus . "' WHERE building_floor_id='" . $_GET['id'] . "'";

    if (mysql_query($sql, $link)) {
        //update unit status
        if (isset($_FILES['file'])) {
            $files = $_FILES['file'];
            add_attachments($files, 'floor', $_GET['id'], '../uploads/floor/', $link, 1);
        }
        setFlashMessage("up");
        header("Location: " . EPMS_URL . 'pms/managefloorlist.php');

    } else {
        //print_r($sql);
        die(mysql_error());
    }

}


$result = mysql_query("SELECT a.* FROM tbl_building_floor a where a.building_floor_id='" . $_GET['id'] . "'", $link);
while ($row = mysql_fetch_array($result)) {

    $building_id = $row['building_id'];
    $floor_id = $row['floor_id'];
    $price = $row['price'];
    $sqft = $row['sqft'];
    $bktype = $row['floor_book_type'];
    $sprice = $row['floor_sale_price'];
    $youtube = $row['youtubelink'];

    //$floor_image = $row['floor_image'];
    $specification = $row['specification'];


    if ($row['floor_image'] != '') {
        $image_building = WEB_URL . 'img/upload/' . $row['floor_image'];
        $img_track = $row['floor_image'];
    }
}
//mysql_close($link);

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

//upload attachments
function add_attachments($files = null, $related_type = '', $related_id = 0, $desired_dir = null, $link = null, $status = 0)
{

    //$sql_d ="DELETE FROM `tbl_attachments` WHERE related_id='".$related_id."'";

    //mysql_query($sql_d,$link);

    $errors = array();
    foreach ($files['tmp_name'] as $key => $tmp_name) {
        if ($files['name'][$key] != "") {

            $file_name = $related_id . $key . $files['name'][$key];
            $file_size = $files['size'][$key];
            $file_tmp = $files['tmp_name'][$key];
            $file_type = $files['type'][$key];

            if (gw_num($file_size) > 2097152) {
                $errors[] = 'File size must be less than 2 MB';
            }

            $sql = "INSERT INTO tbl_image_uploads(img_type_id,type,imgpath,status) values('$related_id','floor','$file_name','$status')";

            mysql_query($sql, $link);

            if (empty($errors) == true) {
                if (is_dir($desired_dir) == false) {
                    mkdir("$desired_dir", 0700);    // Create directory if it does not exist
                }
                if (is_dir("$desired_dir/" . $file_name) == false) {
                    move_uploaded_file($file_tmp, "../uploads/$desired_dir/" . $file_name);
                } else {                  //rename the file if another one exist
                    $new_dir = $desired_dir . $file_name . time();
                    rename($file_tmp, $new_dir);
                }
                mysql_query($query);
            } else {
                print_r($errors);
            }
        }
    }
}

?>
    <!-- Content Header (Page header) -->

    <h1>Edit Sub Division Information <?php //echo $title;?></h1>
    <!-- Main content -->
    <section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">
            <div class="box box-info">
                <form onSubmit="return validateMe();" action="" method="post" enctype="multipart/form-data">
                    <div class="box-body">

                        <div class="form-group">
                            <label for="txtFBuilding"><span style="color:red;">*</span><?php echo $_data['text_6']; ?> :</label>
                            <select name="txtFBuilding" id="txtFBuilding" class="form-control" required="required">
                                <option value="">--<?php echo $_data['text_6']; ?>--</option>
                                <?php
                                $rs = mysql_query("SELECT * FROM tbl_add_building_info", $link);
                                while ($rows = mysql_fetch_array($rs)) {
                                    ?>
                                    <option <?php if (gw_eq($building_id , $rows['bldid'])) {
                                        echo 'selected';
                                    } ?> value="<?php echo $rows['bldid']; ?>"><?php echo $rows['name']; ?></option>
                                <?php }//mysql_close($link); ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="txtFname"><span style="color:red;">*</span>Sub Division
                                Name <?php //echo $_data['text_5'];?> :</label>
                            <select name="txtFname" id="txtFname" class="form-control" required="required">
                                <option value="">--<?php echo $_data['text_5']; ?>--</option>
                                <?php
                                $rs = mysql_query("SELECT * FROM tbl_add_floor", $link);
                                while ($rows = mysql_fetch_array($rs)) {
                                    ?>
                                    <option <?php if (gw_eq($floor_id , $rows['fid'])) {
                                        echo 'selected';
                                    } ?> value="<?php echo $rows['fid']; ?>"><?php echo $rows['floor_no']; ?></option>
                                <?php }//mysql_close($link); ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="txtBookingtype"><span style="color:red;">*</span>Booking Type :</label>
                            <select name="txtbookingtype" id="" class="form-control" required="required">
                                <option value="">
                                    Select
                                </option>
                                <option value="rent" <?php if ($bktype == 'rent') {
                                    echo 'selected';
                                } ?> >
                                    Rent
                                </option>
                                <option value="sale" <?php if ($bktype == 'sale') {
                                    echo 'selected';
                                } ?>>
                                    Sale
                                </option>
                                <option value="both" <?php if ($bktype == 'both') {
                                    echo 'selected';
                                } ?>>
                                    Both sale or rent
                                </option>

                            </select>
                        </div>
                        <div class="form-group">
                            <label for="txtFPrice"><span style="color:red;"></span><?php echo $_data['text_7']; ?>
                                :</label>
                            <input type="text" name="txtFPrice" value="<?php echo $price; ?>" id="txtFPrice"
                                   class="form-control"/>
                        </div>
                        <div class="form-group">
                            <label for="txtFsalePrice"><span style="color:red;"></span><?php echo $_data['text_27']; ?>
                                :</label>
                            <input type="number" name="txtFsalePrice" value="<?php echo $sprice; ?>" id="txtFsalePrice"
                                   class="form-control"/>
                        </div>
                        <div class="form-group">
                            <label for="txtyoutube"><?php echo $_data['text_28']; ?> :</label>
                            <input type="text" name="txtyoutube" value="<?php echo $youtube; ?>" id="txtyoutube"
                                   class="form-control"/>
                        </div>
                        <div class="form-group">
                            <label for="txtFSqft"><span style="color:red;"></span><?php //echo $_data['text_20'];?>Total
                                Square Meter :</label>
                            <input type="text" name="txtFSqft" value="<?php echo $sqft; ?>" id="txtFSqft"
                                   class="form-control"/>
                        </div>
                        <div class="form-group">
                            <label for="txtFSpecification"><span
                                        style="color:red;"></span><?php echo $_data['text_22']; ?> :</label>
                            <textarea name="txtFSpecification" id="txtFSpecification"
                                      class="form-control"><?php echo $specification; ?></textarea>
                        </div>


                    </div>
                    <div class="box-body">

                        <div class="form-group clear">
                            <label for="Prsnttxtarea"><?php echo $_data['text_13']; ?> :</label>
                            <img class="form-control" src="<?php echo $image_building; ?>"
                                 style="height:100px;width:100px;" id="output"/>
                            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>"/>
                            <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image']; ?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)"/>
            </span></div>

                        <table width="791" class="table table-striped tablcss ">

                            <tr>
                                <?php
                                $related_id = $_GET['id'];


                                $imgresult = mysql_query("SELECT * FROM tbl_image_uploads where img_type_id=$related_id AND type='floor' AND status = 1");
                                while ($row2 = mysql_fetch_array($imgresult)) { ?>
                                    <td>

                                        <?php
                                        echo '<a class="maxi" href="../uploads/floor/' . $row2['imgpath'] . '" download><img src="../uploads/floor/' . $row2['imgpath'] . '" style="max-width:100px;"></a>';

                                        echo '<a id="' . $row2['upload_id'] . '" href="#" class="trash">Delete</a>';
                                        ?>
                                    </td>
                                <?php } ?>
                            </tr>

                        </table>


                        <div class="form-group clear">
                            <div id="filediv" class="arra"><input name="file[]" type="file" id="file"/></div>
                            <input type="button" id="add_more" class="upload" value="Add More Images"/>
                        </div>
                        <div class="form-group fars pull-right">
                            <input type="submit" name="submit" class="btn btn-primary ouis ppp"
                                   value="Update Sub Division <?php //echo $button_text; ?>"/>
                        </div>
                    </div>
                </form>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->
        </div>
    </div>
    </section>
    <!-- /.row -->
    <script type="text/javascript">

        $(function () {
            $('.trash').click(function () {
                var del_id = $(this).attr('id');

                // var ownid= $("#hdn").val()
                //  var $ele = $(this).parent().parent();
                // var el = this;
                $.ajax({
                    type: 'POST',
                    url: 'delete_building_img.php?id=' + del_id,
                    data: del_id,
                    success: function (data) {
                        location.reload();
                    }

                })
            })
        });

        function validateMe() {
            if ($("#txtBName").val() == '') {
                alert("Name is Required !!!");
                $("#txtBName").focus();
                return false;
            } else if ($("#txtBAddress").val() == '') {
                alert("Address is Required !!!");
                $("#txtBAddress").focus();
                return false;
            } else if ($("#txtBSecurityGuardMobile").val() == '') {
                alert("Security Guard Number is Required !!!");
                $("#txtBSecurityGuardMobile").focus();
                return false;
            } else if ($("#txtBSecrataryMobile").val() == '') {
                alert("Secratary Number is Required !!!");
                $("#txtBSecrataryMobile").focus();
                return false;
            } else if ($("#txtBModeratorMobile").val() == '') {
                alert("Moderator Number is Required !!!");
                $("#txtBModeratorMobile").focus();
                return false;
            } else if ($("#txtBMakeYear").val() == '') {
                alert("Year is Required !!!");
                $("#txtBMakeYear").focus();
                return false;
            } else if ($("#txtBlName").val() == '') {
                alert("Builder Name is Required !!!");
                $("#txtBlName").focus();
                return false;
            } else if ($("#txtBlAddress").val() == '') {
                alert("Builder Address is Required !!!");
                $("#txtBlAddress").focus();
                return false;
            } else if ($("#txtBlPhone").val() == '') {
                alert("Builder Phone is Required !!!");
                $("#txtBlPhone").focus();
                return false;
            } else {
                return true;
            }
        }
    </script>
<?php include('../footer.php'); ?>