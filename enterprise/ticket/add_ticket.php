<?php require_once __DIR__ . '/../../php_compat.php';
include('../header.php');
include_once get_lang_path('lang_add_complain.php');

$user_id = $_SESSION['user_id'];

$success = "none";
$complaint_code = '';
$c_title = '';
$c_description = '';
$c_date = '';
$u_no = '';
$u_at = '';
$u_re = '';
$u_dp = '';
$u_gc = '';
$c_aid = '';
$c_month = '';
$c_year = '';
$c_userid = '';
$image_building = WEB_URL . 'img/no_image.jpg';
$branch_id = '';
$title = $_data['text_1'];
$button_text = $_data['save_button_text'];
$successful_msg = $_data['text_8'];
$form_url = EPMS_URL . "ticket/add_ticket.php";
$id = "";
$hdnid = "0";
$complain_details = $assigned_to = $solution_remark = $billing_remark = $status = $date_closed = $complexname = $floorids = '';


if (isset($_POST['txtCTitle'])) {
    if (isset($_POST['complexidsfor']) && $_POST['complexidsfor']) {
    } else {
        $_POST['complexidsfor'] = 0;
    }

    if (isset($_POST['subdivnew']) && $_POST['subdivnew']) {
    } else {
        $_POST['subdivnew'] = NULL;
    }

    if (isset($_POST['txtUN']) && $_POST['txtUN']) {
    } else {
        $_POST['txtUN'] = NULL;
    }

    if (isset($_POST['hdn']) && $_POST['hdn'] == '0') {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints'", $link);

        $res_n_code = mysql_query("SELECT * FROM tbl_ticket ORDER BY complain_id DESC LIMIT 1", $link);
        $n_code = mysql_fetch_array($res_n_code);

        $year = gw_date('Y');
        $max_id = "000001";
        $max_st = "COM/";
        $max_st = $max_st . $year . '-';
        if ($n_code) {
            $max = $n_code['complaint_code'];
            // echo $max;
            if (($max)) {
                $max_no = gw_substr($max, 9);
                $max_y = gw_substr($max, 4);
                $max_yr = gw_explode('-', $max_y);

                if (isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
                    $increment = (int)$max_no + 1;
                    $complaint_code = $max_st . sprintf("%06d", $increment);
                } else {
                    $complaint_code = $max_st . $max_id;
                }
            } else {
                $complaint_code = $max_st . $max_id;
            }
        } else {
            $complaint_code = $max_st . $max_id;
        }

        $res_ckn_code = mysql_query("SELECT * FROM tbl_ticket WHERE complaint_code ='" . $complaint_code . "'", $link);
        $ckn_code = mysql_fetch_array($res_ckn_code);
        // print_r($ckn_code);
        // echo "<br>";
        // print_r($n_code);
        // die();
        if ($ckn_code) {
            if ($n_code) {
                $max_rid = $n_code['complain_id'];
                $max = $n_code['complaint_code'];
                // echo $max;
                if (($max_rid) && $max) {
                    $max_no = gw_substr($max, 9);
                    $max_y = gw_substr($max, 4);
                    $max_yr = gw_explode('-', $max_y);

                    if (isset($max_yr[0]) && gw_eq($year , $max_yr[0])) {
                        $increment = (int)$max_rid + 1;
                        $complaint_code = $max_st . sprintf("%06d", $increment);
                    } else {
                        $complaint_code = $max_st . $max_id;
                    }
                } else {
                    $complaint_code = $max_st . $max_id;
                }
            }
        }

        // echo $complaint_code;die();


        $image_url = uploadImage();

        $txtCDate = null;
        if (isset($_POST['txtCDate']) && $_POST['txtCDate']) {
            $c_date = str_replace('/', '-', $_POST['txtCDate']);
            $txtCDate = gw_date('Y-m-d', gw_strtotime($c_date));
        }

        $date_closed = '';
        if (isset($_POST['date_closed']) && $_POST['date_closed']) {
            $c_date = str_replace('/', '-', $_POST['date_closed']);
            $date_closed = gw_date('Y-m-d', gw_strtotime($c_date));
        }

        $sql = "INSERT INTO tbl_ticket(user_id,complaint_code,c_title,c_description,c_date,c_un,c_at,c_re,c_floor_id,complain_details,assigned_to,solution_remark,status,complex_id,c_image) values('$user_id','$complaint_code','$_POST[txtCTitle]','$_POST[txtCDescription]','$txtCDate','$_POST[txtUN]','$_POST[txtat]','$_POST[txtre]','$_POST[subdivnew]','$_POST[complain_details]','$_POST[assigned_to]','$_POST[solution_remark]','$_POST[status]','$_POST[complexidsfor]','$image_url')";
        if ($date_closed) {
            $sql = "INSERT INTO tbl_ticket(user_id,complaint_code,c_title,c_description,c_date,c_un,c_at,c_re,c_floor_id,complain_details,assigned_to,solution_remark,status,date_closed,complex_id,c_image) values('$user_id','$complaint_code','$_POST[txtCTitle]','$_POST[txtCDescription]','$txtCDate','$_POST[txtUN]','$_POST[txtat]','$_POST[txtre]','$_POST[subdivnew]','$_POST[complain_details]','$_POST[assigned_to]','$_POST[solution_remark]','$_POST[status]','$date_closed','$_POST[complexidsfor]','$image_url')";
        }
        //echo $sql;
        //die();

        if (mysql_query($sql, $link)) {
            //update unit status
            $last_id = mysql_insert_id();
            $files = $_FILES['file'];
            add_attachments($files, 'complaints', $last_id, '../uploads/complaints/', $link, 1);

            setFlashMessage("add");
            header("Location: " . EPMS_URL . 'ticket/list.php');

        } else {
            die(mysql_error());
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Complaints'", $link);

        $txtCDate = null;
        if (isset($_POST['txtCDate']) && $_POST['txtCDate']) {
            $c_date = str_replace('/', '-', $_POST['txtCDate']);
            $txtCDate = gw_date('Y-m-d', gw_strtotime($c_date));
        }

        $date_closed = '';
        if (isset($_POST['date_closed']) && $_POST['date_closed']) {
            $c_date = str_replace('/', '-', $_POST['date_closed']);
            $date_closed = gw_date('Y-m-d', gw_strtotime($c_date));
        }
        $image_url = uploadImage();
        if ($image_url == '') {
            $image_url = $_POST['img_exist'];
        }

        $sql = "UPDATE `tbl_ticket` SET `c_title`='" . $_POST['txtCTitle'] . "',`c_description`='" . $_POST['txtCDescription'] . "',`c_date`='" . $txtCDate . "',`c_un`='" . $_POST['txtUN'] . "',`c_at`='" . $_POST['txtat'] . "',`c_re`='" . $_POST['txtre'] . "',`c_floor_id`='" . $_POST['subdivnew'] . "',`complain_details`='" . $_POST['complain_details'] . "',`assigned_to`='" . $_POST['assigned_to'] . "',`solution_remark`='" . $_POST['solution_remark'] . "',`status`='" . $_POST['status'] . "',`complex_id`='" . $_POST['complexidsfor'] . "',`c_image`='" . $image_url . "' WHERE complain_id='" . $_GET['id'] . "'";
        if ($date_closed) {
            $sql = "UPDATE `tbl_ticket` SET `c_title`='" . $_POST['txtCTitle'] . "',`c_description`='" . $_POST['txtCDescription'] . "',`c_date`='" . $txtCDate . "',`c_un`='" . $_POST['txtUN'] . "',`c_at`='" . $_POST['txtat'] . "',`c_re`='" . $_POST['txtre'] . "',`c_floor_id`='" . $_POST['subdivnew'] . "',`complain_details`='" . $_POST['complain_details'] . "',`assigned_to`='" . $_POST['assigned_to'] . "',`solution_remark`='" . $_POST['solution_remark'] . "',`status`='" . $_POST['status'] . "',`date_closed`='" . $date_closed . "',`complex_id`='" . $_POST['complexidsfor'] . "',`c_image`='" . $image_url . "' WHERE complain_id='" . $_GET['id'] . "'";

        }

        if (mysql_query($sql, $link)) {
            $files = $_FILES['file'];
            add_attachments($files, 'complaints', $_GET['id'], '../uploads/complaints/', $link, 1);
            setFlashMessage("up");
            header("Location: " . EPMS_URL . 'ticket/list.php');
        } else {
            //print_r($sql);
            die(mysql_error());
        }
    }
}

if (isset($_GET['id']) && $_GET['id'] != '') {
    $result = mysql_query("SELECT * FROM tbl_ticket where complain_id = '" . $_GET['id'] . "'", $link);
    while ($row = mysql_fetch_array($result)) {

        $c_title = $row['c_title'];
        $c_description = $row['c_description'];
        $c_date = $row['c_date'];
        $c_month = $row['c_month'];
        $c_year = $row['c_year'];
        $u_no = $row['c_un'];
        $u_at = $row['c_at'];
        $u_re = $row['c_re'];

        $u_dp = $row['c_dp'];
        $floorids = $row['c_floor_id'];
        $complexname = $row['complex_id'];
        $u_gc = $row['c_gc'];
        $hdnid = $_GET['id'];
        $title = $_data['text_1_1'];
        $button_text = $_data['update_button_text'];
        $successful_msg = $_data['text_9'];
        $complain_details = $row['complain_details'];
        $assigned_to = $row['assigned_to'];
        $solution_remark = $row['solution_remark'];
        $billing_remark = $row['billing_remark'];
        $status = $row['status'];
        if ($row['c_image'] != '') {

            $image_complaint = WEB_URL . 'img/upload/' . $row['c_image'];
            $img_track = $row['c_image'];
        }
        $date_closed = gw_date('d/m/Y', gw_strtotime($row['date_closed']));

        $form_url = WEB_URL . "ticket/add_ticket.php?id=" . $_GET['id'];
    }

    //mysql_close($link);

}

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

            $sql = "INSERT INTO tbl_image_uploads(img_type_id,type,imgpath,status) values('$related_id','complaints','$file_name','$status')";
            // die();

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
                //mysql_query($query);
            } else {
                print_r($errors);
            }
        }
    }
}

?>
    <!-- Content Header (Page header) -->
    <!-- Main content -->
    <section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <h3 class="box-title"><?php echo $_data['text_4']; ?></h3>
                <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post"
                      enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="txtCTitle"><?php echo $_data['text_5']; ?> <span style="color:red;">*</span>
                                :</label>
                            <input type="text" name="txtCTitle" value="<?php echo $c_title; ?>" id="txtCTitle"
                                   class="form-control"/>
                        </div>
                        <div class="form-group">
                            <label for="txtCDescription"><?php echo $_data['text_6']; ?> <span
                                        style="color:red;">*</span> :</label>
                            <textarea name="txtCDescription" id="txtCDescription"
                                      class="form-control wws"><?php echo $c_description; ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="txtCDate"><?php echo $_data['text_7']; ?> <span style="color:red;">*</span>
                                :</label>
                            <input type="date" name="txtCDate" value="<?php echo $c_date; ?>" id="txtCDate"
                                   class="form-control"/>
                            <!-- <input type="text" name="txtCDate" value="<?php echo $c_date; ?>" id="txtCDate" class="form-control datepicker"/> -->
                        </div>


                        <div class="form-group">
                            <label for="txtUN"><?php echo 'Complex'; ?> :</label>
                            <select name="complexidsfor" id="buildingselect" class="form-control">
                                <option value="">select</option>
                                <?php
                                $result_unit = mysql_query("SELECT * FROM tbl_add_building_info order by bldid ASC", $link);
                                while ($row_unit = mysql_fetch_array($result_unit)) {
                                    ?>
                                    <option <?php if (gw_eq($complexname , $row_unit['bldid'])) {
                                        echo 'selected';
                                    } ?> value="<?php echo $row_unit['bldid']; ?>"><?php echo $row_unit['name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="txtUN"><?php echo 'Subdivision'; ?> :</label>
                            <select name="subdivnew" id="floorselect" class="form-control">
                                <option value="">select</option>
                                <?php

                                if (gw_num($floorids) != 0 && $complexname != '') {
                                    $result_sub = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_building_floor.building_id='" . $complexname . "'", $link);
                                    while ($row_sub = mysql_fetch_array($result_sub)) {
                                        ?>
                                        <option <?php if (gw_eq($floorids , $row_sub['building_floor_id'])) {
                                            echo 'selected';
                                        } ?> value="<?php echo $row_sub['building_floor_id']; ?>"><?php echo $row_sub['floor_no']; ?></option>
                                    <?php }
                                }

                                ?>
                            </select>
                        </div>


                        <div class="form-group">
                            <label for="txtUN"><?php echo 'Unit No'; ?> :</label>
                            <select name="txtUN" id="unitselect" onchange="getOwnerInfo(this.value);"
                                    class="form-control">
                                <option value="">select</option>
                                <?php
                                //   $result_unit = mysql_query("SELECT * FROM tbl_add_unit order by uid ASC",$link);
                                // while($row_unit = mysql_fetch_array($result_unit)){?>
                                <!--<option <?php if (gw_eq($u_no , $row_unit['uid'])) {
                                    echo 'selected';
                                } ?> value="<?php echo $row_unit['uid']; ?>"><?php echo $row_unit['unit_no']; ?></option>-->
                                <?php  // } ?>

                                <?php

                                if (gw_num($floorids) != 0 && $u_no != '') {
                                    $result_ut = mysql_query("SELECT * FROM tbl_add_unit WHERE building_floor_id=" . $floorids . " order by uid ASC", $link);
                                    while ($row_ut = mysql_fetch_array($result_ut)) {
                                        ?>
                                        <option <?php if (gw_eq($u_no , $row_ut['uid'])) {
                                            echo 'selected';
                                        } ?> value="<?php echo $row_ut['uid']; ?>"><?php echo $row_ut['unit_no']; ?></option>
                                    <?php }
                                }

                                ?>


                            </select>
                        </div>

                        <div class="form-group">
                            <label for="txtat"><?php echo 'Action Taken'; ?> :</label>
                            <input type="text" name="txtat" value="<?php echo $u_at; ?>" id="txtat"
                                   class="form-control"/>
                        </div>

                        <div class="form-group">
                            <label for="txtre"><?php echo 'Resolved (Yes / No)'; ?> :</label>
                            <select name="txtre" id="txtre" class="form-control">
                                <option value="yes" <?php if ($u_re == 'yes') {
                                    echo 'selected';
                                } ?>>
                                    Yes
                                </option>
                                <option value="no" <?php if ($u_re == 'no') {
                                    echo 'selected';
                                } ?>>
                                    No
                                </option>
                            </select>

                        </div>


                        <div class="form-group">
                            <label for="complain_details"><?php echo 'Complain Details'; ?> :</label>
                            <textarea name="complain_details" id="complain_details"
                                      class="form-control"><?php echo $complain_details; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="assigned_to"><?php echo 'Assigned To'; ?> :</label>

                            <select name="assigned_to" id="assigned_to" class="form-control">
                                <option value="">
                                    Select
                                </option>
                                <?php
                                $result_all_members_array = mysql_query("SELECT *  FROM tbl_add_admin", $link);
                                while ($allmember = mysql_fetch_object($result_all_members_array)) { ?>
                                    <option value="<?php echo $allmember->aid; ?>" <?php if (gw_eq($assigned_to , $allmember->aid)) {
                                        echo 'selected';
                                    } ?>><?php echo $allmember->name; ?></option>
                                <?php }
                                ?>
                            </select>

                        </div>

                        <div class="form-group">
                            <label for="solution_remark"><?php echo 'Solution Remark'; ?> :</label>
                            <textarea name="solution_remark" id="solution_remark"
                                      class="form-control"><?php echo $solution_remark; ?></textarea>
                        </div>


                        <div class="form-group">
                            <?php $status_array = array('open', 'closed'); ?>
                            <label for="status"><?php echo 'Status'; ?> :</label>
                            <select name="status" id="status" class="form-control"/>
                            <?php if (gw_count($status_array) > 0): ?>
                                <?php foreach ($status_array as $stat): ?>
                                    <option value="<?= $stat ?>" <?php if (gw_eq($stat , $status)) echo 'selected'; ?>><?= ucwords($stat) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="date_closed"><?php echo 'Date Closed'; ?> :</label>
                            <input type="date" name="date_closed" value="<?php echo $date_closed; ?>" id="date_closed"
                                   class="form-control"/>
                            <!-- <input type="text" name="date_closed" value="<?php echo $date_closed; ?>" id="date_closed" class="form-control datepicker"/> -->
                        </div>

                        <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>"/>
                        <div class="form-group">
                            <label> </label>

                            <div id="filediv" class="arra"><input name="file[]" type="file" id="file"/></div>
                            <input type="button" id="add_more" class="upload" value="Add More Images"/>
                        </div>
                        <table width="791" class="table table-striped tablcss ">

                            <tr>
                                <?php
                                if (!empty($_GET['id'])) {
                                    $related_id = $_GET['id'];
                                    $imgresult = mysql_query("SELECT * FROM tbl_image_uploads where img_type_id=$related_id AND type='complaints' AND status = 1", $link);

                                    while ($row2 = mysql_fetch_array($imgresult)) { ?>
                                        <td>

                                            <?php
                                            echo '<a class="maxi" href="../uploads/complaints/' . $row2['imgpath'] . '" download><img src="../uploads/complaints/' . $row2['imgpath'] . '" style="max-width:100px;"></a>';

                                            echo '<a id="' . $row2['upload_id'] . '" href="#" class="trash">Delete</a>';
                                            ?>
                                        </td>
                                        <?php
                                    }
                                } ?>
                            </tr>

                        </table>


                        <div class="form-group">
                            <label for="txtUnit"><?php echo 'Pictures'; ?> :</label>
                            <input type="file" name="uploaded_file" onchange="loadFile(event)"/> <?php
                            //if($building_id != '0')
                            //{
                            ?>

                            <img class="form-control" src="<?php echo $image_complaint; ?>"
                                 style="height:100px;width:100px;" id="output"/>
                            <?php //} ?>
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
            if ($("#txtCTitle").val() == '') {
                alert("Title is Required !!!");
                $("#txtCTitle").focus();
                return false;
            } else if ($("#txtCDescription").val() == '') {
                alert("Description is Required !!!");
                $("#txtCDescription").focus();
                return false;
            } else if ($("#txtCDate").val() == '') {
                alert("Date is  Required !!!");
                $("#txtCDate").focus();
                return false;
            } else {
                return true;
            }
        }

        $(document).ready(function () {
            $('body').on('change', '#floorselect', function () {
                var subdiv = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL . "unit/ajaxselectunit.php"; ?>',

                    data: {floorid: subdiv, all: 'all'},
                    success: function (data) {
                        $('#unitselect').html(data);

                    },

                });
            });

            $('body').on('change', '#buildingselect', function(){
                var buildid = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',

                    data: {buildid : buildid},
                    success: function(data){
                        $('#floorselect').html(data);

                    },

                });
            });
            //$('body').on('change', '#buildingselect', function () {
            //    var buildid = $(this).val();
            //    $.ajax({
            //        type: 'POST',
            //        url: '<?php //echo WEB_URL . "ajax/getallmembersincomplex.php"; ?>//',
            //
            //        data: {buildid: buildid},
            //        success: function (data) {
            //            $('#assigned_to').html(data);
            //
            //        },
            //
            //    });
            //});


        });
        $(function () {
            $('.trash').click(function () {
                var del_id = $(this).attr('id');
                // alert(del_id);
                // var ownid= $("#hdn").val()
                //  var $ele = $(this).parent().parent();
                // var el = this;
                $.ajax({
                    type: 'POST',
                    url: 'delete_complaint_img.php?id=' + del_id,
                    data: del_id,
                    success: function (data) {
                        location.reload();
                    }

                })
            })
        });
    </script>
<?php include('../footer.php'); ?>