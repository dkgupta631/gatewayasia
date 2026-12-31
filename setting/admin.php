<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'", $link);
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


$name = '';
$email = '';
$password = '';
$applicable_unit = '';
$branch_id = '';
$bname = '';
$contact = '';
$address = '';
$button_text = "Save Information";
$form_url = WEB_URL . "setting/admin.php";
$image_emp = WEB_URL . 'img/no_image.jpg';
$hval = 0;
if (isset($_POST['txtAdminName'])) {
    if ($_POST['hdnSpid'] == '0') {
        if (gw_num($_SESSION['login_type']) != 5) {
            $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'", $link);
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

        $image_url = uploadImage();

        //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
        $sql = "INSERT INTO `tbl_add_admin`(`name`,`email`,`password`,`applicable_unit`,`contactno`,`address`,`profileimage`) VALUES ('$_POST[txtAdminName]','$_POST[txtAdminEmail]','$_POST[txtAdminPassword]','$_POST[txtapplicable_unit]','$_POST[txtcontact]','$_POST[txtaddress]','$image_url')";
        //   echo $sql;die();
        mysql_query($sql, $link);
        mysql_close($link);
        redirectTo(WEB_URL . 'setting/admin.php?m=add');
    } else {
        if (gw_num($_SESSION['login_type']) != 5) {
            $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'", $link);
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
        $image_url = uploadImage();
        //  $branch = implode(',',$_POST['ddlBranch']);
        // '".$image_url."'
        $sql_update = "UPDATE `tbl_add_admin` set name = '" . $_POST['txtAdminName'] . "',email = '" . $_POST['txtAdminEmail'] . "',password = '" . $_POST['txtAdminPassword'] . "',applicable_unit = '" . $_POST['txtapplicable_unit'] . "',contactno = '" . $_POST['txtcontact'] . "',address = '" . $_POST['txtaddress'] . "',profileimage = '" . $image_url . "' where aid= '" . (int)$_POST['hdnSpid'] . "'";
        mysql_query($sql_update, $link);
        mysql_close($link);
        redirectTo(WEB_URL . 'setting/admin.php?m=up');
        /*echo "<script>alert('Update Successfully');</script>";*/
    }
}

if (isset($_GET['spid']) && $_GET['spid'] != '') {
    $result = mysql_query("SELECT *,a.added_date as p_added_date from tbl_add_admin a where a.aid= '" . (int)$_GET['spid'] . "'", $link);

    if ($row = mysql_fetch_array($result)) {
        $name = $row['name'];
        $email = $row['email'];
        $password = $row['password'];
        $applicable_unit = $row['applicable_unit'];
        $contact = $row['contactno'];
        $address = $row['address'];
        if ($row['profileimage'] != '') {
            $image_emp = WEB_URL . 'img/upload/' . $row['profileimage'];
            $img_track = $row['profileimage'];
        }
        //$exbranch = explode(',',$row['bid']);


        //$bname = $row['branch_name'];
        $button_text = "Update Information";
        $form_url = WEB_URL . "setting/admin.php?id=" . $_GET['spid'];
        $hval = $row['aid'];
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
    <!-- Content Header (Page header) -->

    <section class="content-header">
        <h1> Developer Setup </h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active"><a href="<?php echo WEB_URL ?>setting/setting.php">Settings</a></li>
            <li class="active">Developer Setup</li>
        </ol>
        <div class="topbackplusadd">
            <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php"
               data-original-title="Back"><i class="fa fa-reply"></i></a>
        </div>
    </section>
    <!-- Main content -->
    <section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title">Developer Setup Form1</h3>
                </div>
                <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post"
                      enctype="multipart/form-data">
                    <div class="box-body">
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
                            <label for="txtapplicable_unit"><span style="color: red;">*</span>Available Unit Per Complex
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

                        <!--  <div class="form-group">
            <label for="ddlBranch">Branch :</label>
      <select class="form-control" multiple="multiple" data-placeholder="Select Branch" name="ddlBranch[]" id="ddlBranch">
                    <option value='' >---Select a Branch---</option>
              <?php
                        //$selected = array('one', 'two');

                        //$result_page = mysql_query("SELECT * FROM tblbranch order by branch_name ASC" );
                        //  while($row1 = mysql_fetch_array($result_page)){

                        ///  $isSelected = in_array($row1['branch_id'],$exbranch) ? "selected='selected'" : "";
                        // echo "<option {$isSelected} ///value='{$row1['branch_id']}'>{$row1['branch_name']}</option>";
                        //   } ?>
                </select>
          
          </div>-->
                        <div class="form-group">
                            <label for="Prsnttxtarea">Upload Image :</label>
                            <img class="form-control" src="<?php echo $image_emp; ?>" style="height:100px;width:100px;"
                                 id="output"/>
                            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>"/>
                            <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image']; ?>
            <input type="file" name="uploaded_file" onchange="loadFile(event)"/>
            </span></div>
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
                    if (gw_num($_SESSION['login_type']) != 5) {
                        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'", $link);
                        if ($accs_row = mysql_fetch_array($accs_qry)) {
                            // print_r($accs_row);die();
                            if (gw_num($accs_row['delete']) == 1) {
                            } else {
                                redirectTo(WEB_URL . "dashboard.php?ad=acd");
                            }
                        } else {
                            redirectTo(WEB_URL . "dashboard.php?ad=acd");
                        }
                    }
                    //  $sqlx= "DELETE FROM `tbl_add_admin` WHERE aid = ".$_GET['delid'];
                    //  mysql_query($sqlx,$link);
                    //  $delinfo = 'block';

//   $sqlx= "DELETE t1,t2,t3,t4
// FROM tbl_add_admin t1
// INNER JOIN tbl_add_building_info t2 ON t1.aid = t2.ownername
// INNER JOIN tbl_building_floor t3 ON t2.bldid = t3.building_id
// INNER JOIN tbl_add_unit t4 ON t3.building_floor_id = t4.building_floor_id
// WHERE t1.aid=".$_GET['delid'];

                    $sqlx = "DELETE 
FROM tbl_add_admin 
WHERE aid=" . $_GET['delid'];

                    mysql_query($sqlx, $link);
                    $delinfo = 'block';

                }
                if (isset($_GET['m']) && $_GET['m'] == 'add') {
                    $addinfo = 'block';
                    $msg = "Added Admin Information Successfully";
                }
                if (isset($_GET['m']) && $_GET['m'] == 'up') {
                    $addinfo = 'block';
                    $msg = "Updated Admin Information Successfully";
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
                                <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
                                Deleted Developer Information Successfully.
                            </div>
                            <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i
                                            class="fa fa-close"></i></button>
                                <h4><i class="icon fa fa-check"></i> Success!</h4>
                                <?php echo $msg; ?> </div>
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
                                            <th>Contact</th>
                                            <th>Unit Per Complex</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $result = mysql_query("SELECT *,a.added_date as p_addted_date from tbl_add_admin a  order by a.aid DESC", $link);
                                        while ($row = mysql_fetch_array($result)) {
                                            $phpdate = gw_strtotime($row['p_addted_date']);
                                            $date = gw_date('d/m/Y H:i:s', $phpdate);
                                            $vbranch = gw_explode(',', $row['branch_id']);
                                            // $row['branch_name'];
                                            ?>
                                            <tr>
                                                <td><?php echo $row['name']; ?></td>
                                                <td><?php echo $row['email']; ?></td>
                                                <td><?php //echo $row['email'];
                                                    ?></td>
                                                <td><?php echo $row['applicable_unit']; ?></td>
                                                <td><a class="btn btn-success" data-toggle="tooltip" href="javascript:;"
                                                       onclick="$('#employee_view_<?php echo $row['aid']; ?>').modal('show');"
                                                       data-original-title="View"><i class="fa fa-eye"></i></a>
                                                    <a class="btn btn-primary" data-toggle="tooltip"
                                                       href="<?php echo WEB_URL; ?>setting/admin.php?spid=<?php echo $row['aid']; ?>"
                                                       data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                                                    <a class="btn btn-danger" data-toggle="tooltip"
                                                       onclick="deleteAdmin(<?php echo $row['aid']; ?>);"
                                                       href="javascript:;" data-original-title="Delete"><i
                                                                class="fa fa-trash-o"></i></a>

                                                    <a target="_blank" class="btn btn-primary" data-toggle="tooltip"
                                                       href="<?php echo WEB_URL; ?>setting/adddeveloperentities.php?id=<?php echo $row['aid']; ?>"
                                                       data-original-title="Add Entity"><i
                                                                class="fa fa-plus-circle"></i></a>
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
                window.location = '<?php echo WEB_URL;?>setting/admin.php?delid=' + Id;
            }
        }
    </script>
<?php include('../footer.php'); ?>