<?php require_once __DIR__ . '/../../php_compat.php';
require('../header.php');
require '../Mail.php';

$form_url = '';
$name = '';
$email = '';
$password = '';
$applicable_unit = '';
$branch_id = '';
$bname = '';
$contact = '';
$address = '';
$remarks = '';
$button_text = "Save Information";

$dev_code = "PMS_DEV#00";

$common = Common::getInstance();
$mail = new Mail();
$last_row = $common->getSingeRow('SELECT aid from tbl_add_admin order by aid desc limit 1');
if (!empty($last_row)) {
    $dev_code = $dev_code . ((int)$last_row['aid'] + 1);
} else {
    $dev_code = $dev_code . "1";
}

$image_emp = WEB_URL . 'img/no_image.jpg';
$hval = 0;
$id = 0;
if(!empty($_GET['spid'])){
    $id = (int)$_GET['spid'];
}elseif (!empty($_POST['hdnSpid'])){
    $id = (int)$_POST['hdnSpid'];
}


if (!empty($id)) {
    $result = mysql_query("SELECT * from tbl_add_admin where tbl_add_admin.aid= '" . $id . "'", $link);

    if ($row = mysql_fetch_array($result)) {
        $name = $row['name'];
        $email = $row['email'];
        $password = $row['password'];
        $applicable_unit = $row['applicable_unit'];
        $contact = $row['contactno'];
        $address = $row['address'];
        $remarks = $row['remarks'];
        if(!empty($row['dev_code'])){
            $dev_code = $row['dev_code'];
        }else{
            $dev_code ="PMS_DEV#00".$row['aid'];
        }
        if ($row['profileimage'] != '') {
            $image_emp = WEB_URL . 'img/upload/' . $row['profileimage'];
            $img_track = $row['profileimage'];
        }
        //$exbranch = explode(',',$row['bid']);
        //$bname = $row['branch_name'];
        $button_text = "Update Information";
        $form_url = EPMS_URL . 'developer/index.php?id=' . $_GET['spid'];
        $hval = $row['aid'];
    }
}

if (isset($_POST['txtAdminName'])) {
    if ($_POST['hdnSpid'] == '0') {

        $image_url = uploadImage();

        //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
        $sql = "INSERT INTO `tbl_add_admin`(`name`,`email`,`password`,`applicable_unit`,`contactno`,`address`,`profileimage`,`remarks`,`dev_code`) VALUES ('$_POST[txtAdminName]','$_POST[txtAdminEmail]','$_POST[txtAdminPassword]','$_POST[txtapplicable_unit]','$_POST[txtcontact]','$_POST[txtaddress]','$image_url','$_POST[remarks]','$dev_code')";
        //   echo $sql;die();
        mysql_query($sql, $link);
        mysql_close($link);

        $subject="ESMART ACCESS _ DEVELOPER PANEL CREDENTIALS";
        $message = "<p>Please access the system with the below credentials.<br><br></p>URL:".WEB_URL."<br><br>Username:$_POST[txtAdminEmail]<br><br>Password:$_POST[txtAdminPassword]<br><br>";
        $mail->sendMail($subject,$message,[$_POST['txtAdminEmail']]);
        setFlashMessage("add");
        header("Location: " . EPMS_URL . 'developer/index.php');
    } else {
        $image_url = uploadImage();
        $sql_update = "UPDATE `tbl_add_admin` set name = '" . $_POST['txtAdminName'] . "',email = '" . $_POST['txtAdminEmail'] . "',password = '" . $_POST['txtAdminPassword'] . "',applicable_unit = '" . $_POST['txtapplicable_unit'] . "',contactno = '" . $_POST['txtcontact'] . "',address = '" . $_POST['txtaddress'] . "',dev_code = '" . $dev_code .  "',remarks = '" . $_POST['remarks'] . "',profileimage = '" . $image_url . "' where aid= '" . (int)$_POST['hdnSpid'] . "'";
        mysql_query($sql_update, $link);
        mysql_close($link);
        setFlashMessage("up");
        header("Location: " . EPMS_URL . 'developer/index.php');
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
    <div class="box box-info">
        <h3 class="box-title">Developer Setup Form</h3>
        <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post"
              enctype="multipart/form-data">
            <div class="box-body">
                <div class="form-group">
                    <label for="dev_code">DEV CODE :</label>
                    <input type="text" disabled readonly value="<?php echo $dev_code; ?>"
                           class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtAdminName">Name :</label>
                    <input type="text" name="txtAdminName" id="txtAdminName" value="<?php echo $name; ?>"
                           class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtAdminEmail">Email :</label>
                    <input type="text" name="txtAdminEmail" id="txtAdminEmail" value="<?php echo $email; ?>"
                           class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtAdminPassword">Password :</label>
                    <input type="password" name="txtAdminPassword" value="<?php echo $password; ?>"
                           id="txtAdminPassword" class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtapplicable_unit"><span style="color: red;">*</span>Total Active Units Allowed Per Complex
                        :</label>
                    <input type="number" min="1" name="txtapplicable_unit"
                           value="<?php echo $applicable_unit; ?>" id="txtapplicable_unit" class="form-control"
                           required/>
                </div>
                <div class="form-group">
                    <label for="txtcontact">Contact No :</label>
                    <input type="number" name="txtcontact" value="<?php echo $contact; ?>" id="txtcontact"
                           class="form-control"/>
                </div>
                <div class="form-group">
                    <label for="txtcontact">Address :</label>
                    <textarea name="txtaddress" class="form-control"><?php echo $address; ?></textarea>

                </div>
                <div class="form-group">
                    <label for="Prsnttxtarea">Upload Image :</label>
                    <img class="form-control" src="<?php echo $image_emp; ?>" style="height:100px;width:100px;"
                         id="output"/>
                    <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>"/>
                    <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image']; ?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)"/>
            </span></div>
                <div class="form-group">
                    <label for="remarks">Remarks :</label>
                    <textarea name="remarks" class="form-control"
                              style="height: 100px!important;max-height:100px!important;"><?php echo $remarks; ?></textarea>
                </div>
                <div class="form-group buttonrightclass">
                    <input type="submit" name="submit" class="btn btn-primary  ouis ppp"
                           value="<?php echo $button_text; ?>"/>
                    &nbsp;
                    <input type="reset"
                           onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/admin.php';"
                           name="btnReset" id="btnReset" value="Reset" class="btn btn-primary ggis ouis ppp"/>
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

            $sqlx = "DELETE 
FROM tbl_add_admin 
WHERE aid=" . $_GET['delid'];

            mysql_query($sqlx, $link);
            setFlashMessage("del");
            header("Location: " . EPMS_URL . 'developer/index.php');
        }
        ?>
        <!-- Main content -->
        <section class="content">
            <!-- Full Width boxes (Stat box) -->
            <div class="row">

                <div class="box box-info">
                    <div class="box-header">
                        <h3 class="box-title">Developer List</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table class="table sakotable table-bordered table-striped dt-responsive">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Developer Code</th>
                                <th>Contact</th>
                                <th>Unit Per Complex</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $result = mysql_query("SELECT * from tbl_add_admin order by aid DESC", $link);
                            while ($row = mysql_fetch_array($result)) {
                                $phpdate = gw_strtotime($row['added_date']);
                                $date = gw_date('d/m/Y H:i:s', $phpdate);
                                $vbranch = gw_explode(',', $row['branch_id']);
                                // $row['branch_name'];
                                ?>
                                <tr>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td><?php echo $row['dev_code']; ?></td>
                                    <td><?php echo $row['contactno'];
                                        ?></td>
                                    <td><?php echo $row['applicable_unit']; ?></td>
                                    <td>
                                        <a class="btn btn-primary" data-toggle="tooltip"
                                           href="<?php echo EPMS_URL; ?>developer/index.php?spid=<?php echo $row['aid']; ?>"
                                           data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                                        <a class="btn btn-danger" data-toggle="tooltip"
                                           onclick="deleteAdmin(<?php echo $row['aid']; ?>);"
                                           href="javascript:;" data-original-title="Delete"><i
                                                    class="fa fa-trash-o"></i></a>

<!--                                        <a target="_blank" class="btn btn-primary" data-toggle="tooltip"-->
<!--                                           href="--><?php //echo EPMS_URL; ?><!--developer/adddeveloperentities.php?id=--><?php //echo $row['aid']; ?><!--"-->
<!--                                           data-original-title="Add Entity"><i-->
<!--                                                    class="fa fa-plus-circle"></i></a>-->

                                        <a href="<?php echo EPMS_URL; ?>developer/properties.php?dev_id=<?php echo $row['aid']; ?>"
                                                class="btn btn-danger">PROPERTIES</a>
                                        <a class="btn btn-danger" href="<?php echo EPMS_URL; ?>developer/developer_access.php?dev_id=<?php echo $row['aid']; ?>">PRIVILEGES</a>
                                        <a class="btn btn-danger"
                                           href="<?php echo EPMS_URL; ?>developer/manage_reports.php?dev_id=<?php echo $row['aid']; ?>">Reports</a>
                                        <div id="employee_view_<?php echo $row['aid']; ?>"
                                             class="modal fade" tabindex="-1" role="dialog"
                                             aria-labelledby="myModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header orange_header">
                                                        <button aria-label="Close" data-dismiss="modal"
                                                                class="close" type="button"><span
                                                                    aria-hidden="true"><i class="fa fa-times-circle
"></i></span></button>
                                                        <h3 class="modal-title">Developer Details</h3>
                                                    </div>
                                                    <div class="modal-body model_view" align="center">&nbsp;
                                                        <div>
                                                            <!--<img class="photo_img_round" style="width:100px;height:100px;" src="<?php //echo $image;
                                                            ?>" />-->
                                                        </div>
                                                        <div class="model_title"><?php echo $row['name']; ?></div>
                                                    </div>
                                                    <div class="modal-body">
                                                        <h3 style="text-decoration:underline;">Details
                                                            Information</h3>
                                                        <div class="row">
                                                            <div class="col-xs-12 jaz">

                                                                <table class="table tablcss">
                                                                    <tbody>


                                                                    <tr>
                                                                        <td><b>Name:</b></td>
                                                                        <td>  <?php echo $row['name']; ?> </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><b>Email:</b></td>
                                                                        <td>    <?php echo $row['email']; ?> </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><b>Available Units:</b></td>
                                                                        <td>    <?php echo $row['applicable_unit']; ?> </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><b>Contact:</b></td>
                                                                        <td>    <?php echo $row['contactno']; ?> </td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td><b>Address:</b></td>
                                                                        <td>    <?php echo $row['address']; ?> </td>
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
                            <tfoot>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Contact</th>
                                <th>Unit Per Complex</th>
                                <th>Action</th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
            </div>
            <!-- /.row -->
    </div>
    <!-- /.row -->
    <script type="text/javascript">
        function deleteAdmin(Id) {
            var iAnswer = confirm("Are you sure you want to delete this Developer it will affect all related entities ?");
            if (iAnswer) {
                window.location = '<?php echo EPMS_URL;?>developer/index.php?delid=' + Id;
            }
        }
    </script>
<?php include('../footer.php'); ?>