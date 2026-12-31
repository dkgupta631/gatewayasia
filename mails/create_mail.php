<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
include(ROOT_PATH . 'language/' . $lang_code_global . '/lang_member_type_setup.php');
if (!isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "logout.php");
    die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Messages'", $link);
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
$msg = "";
if (isset($_POST['email'])) {
    if ($_POST['type'] == 'individual') {
        if (gw_num($_SESSION['login_type']) != 5) {
            $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Messages'", $link);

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
        $date = gw_date('Y-m-d');
        $sql = "INSERT INTO `emails`(`email`, `type`, `subject`, `message`, `priority`, `status`, `created_at`) VALUES ('$_POST[email]', '$_POST[type]', '$_POST[subject]', '$_POST[message]', '$_POST[priority]', 'active', '$date')";
        //echo $sql;
        //die();
        $result = mysql_query($sql, $link) or die(mysql_error($link));

        if ($result) {
            $subject = $_POST['subject'] . " Message";
            $headers = "Content-Type: text/html; charset=ISO-8859-1\r\n";
            $headers .= "MIME-Version: 1.0\r\n";
            // $headers.= "From: $admin_email" . "\r\n";
            $headers .= "From: info@epenh.com" . "\r\n";
            $to = $email;

            $logo = WEB_URL . "img/286-x-98.png";

            $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
              <div style="margin:10px 0px;padding: 20px;"><img src="' . $logo . '" style="width: 100%;"></div>
              <div style="padding: 20px;background-color: #000;color: white;">
                  <h2 style="color: white;margin-top: 0px;">' . $subject . '</h2>

                 

                  <div>' . $_POST['message'] . ' </div>
                  <p></p>
                  <p>Thanks & Regards,</p>
                  <p><a href="' . WEB_URL . '" style="color: white;">Tkpay Support Team</a></p>
              </div>
          </div>';

            /*if(mail('teamadsdev5@gmail.com',$subject,$txt,$headers)) {
              $sr = 1;
              echo $txt;
            }*/

            if (isset($_POST['email']) && $_POST['email']) {
                if (mail($_POST['email'], $subject, $txt, $headers)) {
                    $msg = "Mail sent successfully";
                    redirectTo(WEB_URL . 'mails/manage_mail.php?m=mail');
                    // echo $txt;
                }
            }
        }
    }

    mysql_close($link);
    redirectTo(WEB_URL . 'mails/manage_mail.php?m=mail');
} else {
    if ($_POST['type'] == 'group') {
        if (gw_num($_SESSION['login_type']) != 5) {
            $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Messages'", $link);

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

        if (isset($_POST['user_selector'])) {
            $user = $_POST['user_selector'];
            $date = gw_date('Y-m-d');
            for ($j = 0; gw_num($j) < gw_count($user); $j++) {

                $sql = "INSERT INTO `emails`(`email`, `type`, `subject`, `message`, `priority`, `status`, `created_at`) VALUES ('$user[$j]', '$_POST[type]', '$_POST[subject]', '$_POST[message]', '$_POST[priority]', 'active', '$date')";

                $result_1 = mysql_query($sql, $link) or die(mysql_error($link));

                if ($result_1) {
                    $subject = $_POST['subject'] . " Message";
                    $headers = "Content-Type: text/html; charset=ISO-8859-1\r\n";
                    $headers .= "MIME-Version: 1.0\r\n";
                    // $headers.= "From: $admin_email" . "\r\n";
                    $headers .= "From: info@epenh.com" . "\r\n";
                    $to = $result['checklist__email'];

                    $logo = WEB_URL . "img/286-x-98.png";

                    $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
                            <div style="margin:10px 0px;padding: 20px;"><img src="' . $logo . '" style="width: 100%;"></div>
                            <div style="padding: 20px;background-color: #000;color: white;">
                                <h2 style="color: white;margin-top: 0px;">' . $subject . '</h2>
            
                            
            
                                <div>' . $_POST['message'] . ' </div>
                                <p></p>
                                <p>Thanks & Regards,</p>
                                <p><a href="' . WEB_URL . '" style="color: white;">Tkpay Support Team</a></p>
                            </div>
                        </div>';

                    mail($to, $subject, $txt, $headers);
                    $msg = "Mail sent successfully";
                }
            }
            redirectTo(WEB_URL . 'mails/manage_mail.php?m=mail');
            mysql_close($link);
        } else if (($_POST['group_selector']) == 'all' && !isset($_POST['user_selector'])) {
            $data = mysql_query('SELECT * FROM tbl_call_checklist WHERE checklist__email!="" AND checklist__email IS NOT Null', $link);
            $date = gw_date('Y-m-d');
            while ($result = mysql_fetch_array($data)) {
                $sql = "INSERT INTO `emails`(`email`, `type`, `subject`, `message`, `priority`, `status`, `created_at`) VALUES ('$result[checklist__email]', '$_POST[type]', '$_POST[subject]', '$_POST[message]', '$_POST[priority]', 'active', '$date')";

                $result_1 = mysql_query($sql, $link) or die(mysql_error($link));

                if ($result_1) {
                    $subject = $_POST['subject'] . " Message";
                    $headers = "Content-Type: text/html; charset=ISO-8859-1\r\n";
                    $headers .= "MIME-Version: 1.0\r\n";
                    // $headers.= "From: $admin_email" . "\r\n";
                    $headers .= "From: info@epenh.com" . "\r\n";
                    $to = $result['checklist__email'];

                    $logo = WEB_URL . "img/286-x-98.png";

                    $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
                            <div style="margin:10px 0px;padding: 20px;"><img src="' . $logo . '" style="width: 100%;"></div>
                            <div style="padding: 20px;background-color: #000;color: white;">
                                <h2 style="color: white;margin-top: 0px;">' . $subject . '</h2>
            
                            
            
                                <div>' . $_POST['message'] . ' </div>
                                <p></p>
                                <p>Thanks & Regards,</p>
                                <p><a href="' . WEB_URL . '" style="color: white;">Tkpay Support Team</a></p>
                            </div>
                        </div>';

                    mail($to, $subject, $txt, $headers);
                    $msg = "Mail sent successfully";
                }
            }
            redirectTo(WEB_URL . 'mails/manage_mail.php?m=mail');
            mysql_close($link);
        } else if (($_POST['group_selector']) == 'staff' && !isset($_POST['user_selector'])) {
            $data = mysql_query('SELECT * FROM staff WHERE s_email!="" AND s_email IS NOT Null', $link);
            $date = gw_date('Y-m-d');
            while ($result = mysql_fetch_array($data)) {
                $sql = "INSERT INTO `emails`(`email`, `type`, `subject`, `message`, `priority`, `status`, `created_at`) VALUES ('$result[s_email]', '$_POST[type]', '$_POST[subject]', '$_POST[message]', '$_POST[priority]', 'active', '$date')";

                $result_1 = mysql_query($sql, $link) or die(mysql_error($link));

                if ($result_1) {
                    $subject = $_POST['subject'] . " Message";
                    $headers = "Content-Type: text/html; charset=ISO-8859-1\r\n";
                    $headers .= "MIME-Version: 1.0\r\n";
                    // $headers.= "From: $admin_email" . "\r\n";
                    $headers .= "From: info@epenh.com" . "\r\n";
                    $to = $result['s_email'];

                    $logo = WEB_URL . "img/286-x-98.png";

                    $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
                            <div style="margin:10px 0px;padding: 20px;"><img src="' . $logo . '" style="width: 100%;"></div>
                            <div style="padding: 20px;background-color: #000;color: white;">
                                <h2 style="color: white;margin-top: 0px;">' . $subject . '</h2>
            
                            
            
                                <div>' . $_POST['message'] . ' </div>
                                <p></p>
                                <p>Thanks & Regards,</p>
                                <p><a href="' . WEB_URL . '" style="color: white;">Tkpay Support Team</a></p>
                            </div>
                        </div>';

                    mail($to, $subject, $txt, $headers);
                    $msg = "Mail sent successfully";
                }
            }
            redirectTo(WEB_URL . 'mails/manage_mail.php?m=mail');
            mysql_close($link);
        } else if (($_POST['group_selector']) == 'rental' && !isset($_POST['user_selector'])) {
            $date = gw_date('Y-m-d');
            $data = mysql_query('SELECT * FROM tbl_call_checklist WHERE checklist__email!="" AND checklist__email IS NOT Null AND group_name IS NOT NULL ', $link);
            while ($result = mysql_fetch_array($data)) {
                $sql = "INSERT INTO `emails`(`email`, `type`, `subject`, `message`, `priority`, `status`, `created_at`) VALUES ('$result[checklist__email]', '$_POST[type]', '$_POST[subject]', '$_POST[message]', '$_POST[priority]', 'active', '$date')";

                $result_1 = mysql_query($sql, $link) or die(mysql_error($link));

                if ($result_1) {
                    $subject = $_POST['subject'] . " Message";
                    $headers = "Content-Type: text/html; charset=ISO-8859-1\r\n";
                    $headers .= "MIME-Version: 1.0\r\n";
                    // $headers.= "From: $admin_email" . "\r\n";
                    $headers .= "From: info@epenh.com" . "\r\n";
                    $to = $result['checklist__email'];

                    $logo = WEB_URL . "img/286-x-98.png";

                    $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
                            <div style="margin:10px 0px;padding: 20px;"><img src="' . $logo . '" style="width: 100%;"></div>
                            <div style="padding: 20px;background-color: #000;color: white;">
                                <h2 style="color: white;margin-top: 0px;">' . $subject . '</h2>
            
                            
            
                                <div>' . $_POST['message'] . ' </div>
                                <p></p>
                                <p>Thanks & Regards,</p>
                                <p><a href="' . WEB_URL . '" style="color: white;">Tkpay Support Team</a></p>
                            </div>
                        </div>';

                    mail($to, $subject, $txt, $headers);
                    $msg = "Mail sent successfully";
                }
            }
            redirectTo(WEB_URL . 'mails/manage_mail.php?m=mail');
            mysql_close($link);
        }


    }
}
$success = "block";
$form_url = WEB_URL . "mails/create_mail.php";
?>
<!-- Content Header (Page header) -->

<section class="content-header">
    <h1>Create Mail</h1>
    <ol class="breadcrumb">
        <li><a href="<?php echo WEB_URL ?>dashboard.php"><i
                        class="fa fa-dashboard"></i> <?php echo $_data['home_breadcam']; ?></a></li>
        <li class="active">Create Mail</li>
    </ol>
    <div class="topbackplusadd"><a class="btn btn-primary" title="" data-toggle="tooltip"
                                   href="<?php echo WEB_URL; ?>mails/manage_mail.php"
                                   data-original-title="<?php echo $_data['back_text']; ?>"><i class="fa fa-reply"></i></a>
    </div>
</section>
<!-- Main content -->
<section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">
        <span style="color: red;">
            <?php echo $msg; ?>
          </span>
            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title"><?php echo $_data['text_2']; ?></h3>
                </div>
                <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post"
                      enctype="multipart/form-data">
                    <div class="box-body">

                        <div class="form-group col-xs-12 gj_full_width">
                            <div class="row">
                                <div class="col-md-1">
                                    <label for="contract_ref_no">Type :</label>
                                </div>
                                <div class="col-md-1">
                                    <input type="radio" id="type_selector" name="type" value='individual'
                                           checked><label>Individual</label>
                                </div>
                                <div class="col-md-1">
                                    <input type="radio" id="type_selector" name="type" value="group"></label>
                                    Group</label>
                                </div>
                                <div class="col-md-3" style="display:none" id="group_select_div">
                                    <label for="group">Select A Group :</label>
                                    <select name="group_selector" id="group_item_selector" class="form-control">
                                        <option value="all">All</option>
                                        <option value="staff">Staff</option>
                                        <option value="rental">Rental</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group col-xs-12 gj_full_width" style="display:none" id="group_table">

                            <div class="sr_cl_tab table-responsive">
                                <table class="table table-bordered table-striped sr_grp_table">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                    </tr>
                                    </thead>
                                    <tbody id="user_body">
                                    <?php
                                    $data = mysql_query('SELECT * FROM tbl_call_checklist WHERE checklist__email!="" AND checklist__email IS NOT Null', $link);
                                    while ($result = mysql_fetch_array($data)) {
                                        ?>
                                        <tr>
                                            <td><input name="user_selector[]"
                                                       value="<?php echo $result['checklist__email']; ?>"
                                                       class="user_check" type="checkbox"></td>
                                            <td><?php echo $result['checklist_salutation'] . "." . " " . $result['checklist_name']; ?></td>
                                            <td><?php echo $result['checklist__email']; ?></td>
                                        </tr>
                                    <?php } ?>

                                    </tbody>
                                </table>
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="email">Enter Email :</label>
                            <input type="email" name="email" value="" id="user_email" class="form-control"/>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject :</label>
                            <input type="text" name="subject" value="" id="" class="form-control" required/>
                        </div>

                        <div class="form-group">
                            <label for="subject">Priority :</label>
                            <select name="priority" id="" class="form-control">
                                <option value="">Select A Priority</option>
                                <option value="low">Low</option>
                                <option value="md">Medium</option>
                                <option value="hg">High</option>
                            </select>
                        </div>

                        <div class="form-group col-xs-12 gj_full_width">
                            <label for="msg_description">Message :</label>
                            <textarea class="gj_msg_desc" name="message" id=""></textarea>
                        </div>

                        <div class="form-group fars pull-right">
                            <button type="submit" class="btn btn-primary ouis ppp">Send Mail</button>
                        </div>

                    </div>

                </form>
            </div>
        </div>
    </div>
</section>

<!-- /.box-body -->

<!-- /.row -->
<script type="text/javascript">
    function deletestatusType(Id) {
        var iAnswer = confirm("Are you sure you want to delete?");
        if (iAnswer) {
            window.location = '<?php echo WEB_URL;?>setting/manage_message.php?delid=' + Id + '&con_id=<?php echo $contract_id; ?>';
        }
    }
</script>

<script>
    $(document).on("change", "#type_selector", function () {
        if ($(this).val() == 'group') {
            $("#group_select_div").show();
            $("#group_table").show();
            $("#user_email").prop("disabled", true);
        } else {
            $("#group_select_div").hide();
            $("#group_table").hide();
            $("#user_email").prop("disabled", false);
        }
    });

    $("#master_check").click(function () {
        $(".user_check").prop('checked', $(this).prop('checked'));
    });

    $(document).on("change", "#group_item_selector", function () {
        var val = $(this).val();
        $.ajax({
            type: "POST",
            url: '<?php echo WEB_URL . "ajax_mail_data.php"; ?>',
            data: {val: val},
            success: function (data) {
                $("#user_body").html("");
                $("#user_body").html(data);
            }
        });

    });
</script>

<script>
    $('.sr_grp_table').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,

    });
</script>

<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function () {
        $('.gj_msg_desc').summernote({
            placeholder: 'Enter Description',
            tabsize: 2,
            height: 200
        });
    });
</script>

<style>
    .gj_full_width {
        width: 100% !important;
        margin: 5px auto 10px !important;
    }
</style>