<?php require_once __DIR__ . '/php_compat.php';

ob_start();
session_start();
define('DIR_APPLICATION', str_replace('\'', '/', realpath(dirname(__FILE__))) . '/');
if (!file_exists("config.php")) {
    header("Location: install/index.php");
    die();
}

include(DIR_APPLICATION . "config.php");
// die("ok");
if (isset($_SESSION['objLogin'])) {
    header("Location: " . WEB_URL . "dashboard.php");
    die();
} else {
    $msg = 'none';
    $error = "Invalid Login Information";
    $sql = '';
    //echo "<pre>";print_r($_POST);die('Test');
    if (isset($_POST['username']) && $_POST['username'] != '' && isset($_POST['password']) && $_POST['password'] != '') {
        $building_id = 0;
        if (!empty($_POST['property_code'])) {
            $temp = gw_explode('_', $_POST['property_code']);
            $building_id = (int)(!empty($temp) && gw_count($temp) > 1) ? $temp[1] : 0;
        }
        if (!empty($building_id)) {
            $building_qry = mysql_query("SELECT bldid from tbl_add_building_info where bldid='$building_id'", $link);
            $building_row = mysql_fetch_array($building_qry);
            if (!empty($building_row)) {
                $building_id = $building_row['bldid'];
            }
        }

        if ($_POST['ddlLoginType'] == '1') {
            $sql = mysql_query("SELECT *,b.branch_name,aa.branch_id as adminbranch FROM tbl_add_admin aa left join tblbranch b on b.branch_id = aa.branch_id WHERE aa.email = '" . make_safe($_POST['username']) . "' and aa.password = '" . make_safe($_POST['password']) . "'", $link);
        } else if ($_POST['ddlLoginType'] == '2') {
            $sql = mysql_query("SELECT o.*  FROM tbl_add_owner o  WHERE o.o_email = '" . make_safe($_POST['username']) . "' and o.o_password = '" . make_safe($_POST['password']) . "'", $link);
        } else if ($_POST['ddlLoginType'] == '3') {
            $sql = mysql_query("SELECT e.*,f.* FROM tbl_add_employee e LEFT JOIN tbl_add_member_type f On f.member_id=e.e_designation WHERE e.e_email = '" . make_safe($_POST['username']) . "' and e.e_password = '" . make_safe($_POST['password']) . "'", $link);
        } else if ($_POST['ddlLoginType'] == '4') {
            $sql = mysql_query("SELECT ad.* FROM tbl_add_rent ad WHERE ad.r_email = '" . make_safe($_POST['username']) . "' and ad.r_password = '" . make_safe($_POST['password']) . "'", $link);
        } else if ($_POST['ddlLoginType'] == '5') {
            $sql = mysql_query("SELECT * FROM tblsuper_admin WHERE email = '" . make_safe($_POST['username']) . "' and password = '" . make_safe($_POST['password']) . "'", $link);
        } else {
            $sql = mysql_query("SELECT * FROM staff WHERE s_email = '" . make_safe($_POST['username']) . "' and s_password = '" . make_safe($_POST['password']) . "'", $link);
        }
        // if($_POST['ddlLoginType'] == '10' || $_POST['ddlLoginType'] == '6' || $_POST['ddlLoginType'] == '7'||$_POST['ddlLoginType'] == '8'||$_POST['ddlLoginType'] == '9')
        // 	{
        // 		$sql=mysql_query("SELECT * FROM tbl_other_users WHERE other_user_type='".$_POST['ddlLoginType']."' and other_user_email = '".make_safe($_POST['username'])."' and other_user_password = '".make_safe($_POST['password'])."'",$link);
        // 	}
        if (empty($building_id) && $_POST['ddlLoginType'] != '5') {
            $msg = 'block';
            $error = 'Invalid Property Code';
        } else {
            if ($row = mysql_fetch_array($sql)) {
                // print_r($row);die();
                //here success

                $_SESSION['building_id'] = 0;
                if (!empty($row['assign_complex'])) {
                    $temp = str_replace("[", "", $row['assign_complex']);
                    $temp = str_replace("]", "", $temp);
                    $temp = str_replace('"', "", $temp);
                    $assign_complex = gw_explode(',', $temp);
                    if (gw_in_array($building_id, $assign_complex)) {
                        $_SESSION['building_id'] = $building_id;
                    }
                }
                //$_SESSION['building_id'] = !empty($row['assign_complex'])?$row['assign_complex']:'0';

                $_SESSION['employeetype'] = '';
                if ($_POST['ddlLoginType'] == '5') {
                    $arr = array(
                        'user_id'        => $row['user_id'],
                        'name'            => $row['name'],
                        'email'            => $row['email'],
                        'password'        => $row['password'],
                        'branch_id'        => "0",
                        //'branch_id'		=> $_POST['ddlBranch'],
                        'branch_name'    => "no",
                        'added_date'    => $row['added_date'],
                        'employeetype'    => ''
                    );
                    $_SESSION['objLogin'] = $arr;
                } else if ($_POST['ddlLoginType'] == '1') {
                    $arr = array(
                        'user_id'        => $row['aid'],
                        'name'            => $row['name'],
                        'email'            => $row['email'],
                        'password'        => $row['password'],
                        'branch_id'        => "0",
                        'employeetype'    => '',
                        //'branch_id'		=> $_POST['ddlBranch'],
                        'branch_name'    => "no",
                        'added_date'    => $row['added_date']
                    );
                    $_SESSION['objLogin'] = $arr;
                } else if ($_POST['ddlLoginType'] == '3') {
                    $_SESSION['employeetype'] = $row['position_type'];
                    $arr = array(
                        'user_id'        => $row['eid'],
                        'name'            => $row['e_name'],
                        'email'            => $row['e_email'],
                        'password'        => $row['e_password'],
                        'branch_id'        => $row['position_type'],
                        //'employeetype'	=> '',
                        //'branch_id'		=> $_POST['ddlBranch'],
                        //'branch_name'	=> $row['branch_name'],
                        'added_date'    => $row['added_date']
                    );
                    $_SESSION['objLogin'] = $arr;
                } else if ($_POST['ddlLoginType'] == '2') {
                    $arr = array(
                        'user_id'        => $row['ownid'],
                        'name'            => $row['o_name'],
                        'email'            => $row['o_email'],
                        'password'        => $row['o_password'],
                        'employeetype'    => '',
                        'branch_id'        => "0",
                        //'branch_id'		=> $_POST['ddlBranch'],
                        'branch_name'    => "no",
                        'added_date'    => $row['created_date']
                    );
                    $_SESSION['objLogin'] = $arr;
                } else if ($_POST['ddlLoginType'] == '4') {
                    $arr = array(
                        'user_id'        => $row['rid'],
                        'name'            => $row['r_full_name'],
                        'email'            => $row['r_email'],
                        'password'        => $row['r_password'],
                        'employeetype'    => '',
                        'branch_id'        => "0",
                        //'branch_id'		=> $_POST['ddlBranch'],
                        'branch_name'    => "no"

                    );
                    $_SESSION['objLogin'] = $arr;
                } else {
                    if ($row) {
                        $arr = array(
                            'user_id'        => $row['staff_id'],
                            'name'            => $row['s_name'],
                            'email'            => $row['s_email'],
                            'password'        => $row['s_password'],
                            'branch_id'        => "0",
                            //'branch_id'		=> $_POST['ddlBranch'],
                            'branch_name'    => "no",
                            'added_date'    => $row['created_at'],
                            'employeetype'    => ''
                        );
                        $_SESSION['objLogin'] = $arr;
                    } else {
                        $_SESSION['objLogin'] = $row;
                    }
                }
                // else if($_POST['ddlLoginType'] == '10' || $_POST['ddlLoginType'] == '6' || $_POST['ddlLoginType'] == '7'||$_POST['ddlLoginType'] == '8'||$_POST['ddlLoginType'] == '9')
                // {
                // $arr = array(
                // 		'user_id'		=> $row['other_user_id'],
                // 		'name'			=> $row['other_user_name'],
                // 		'email'			=> $row['other_user_email'],
                // 		'password'		=> $row['other_user_password'],
                // 		'branch_id'		=> "0",
                // 		//'branch_id'		=> $_POST['ddlBranch'],
                // 		'branch_name'	=> "no"

                // 	);
                // 	$_SESSION['objLogin'] = $arr;
                // }


                $_SESSION['login_type'] = $_POST['ddlLoginType'];

                if ($_POST['ddlLoginType'] == '2') {
                    header("Location: o_dashboard.php");
                    die();
                } else if ($_POST['ddlLoginType'] == '4') {
                    header("Location: r_dashboard.php");
                    die();
                } else {
                    header("Location: dashboard.php");
                    die();
                }
            } else {
                $msg = 'block';
            }
        }
    }
}


function make_safe($variable)
{
    $variable = strip_tags(mysql_real_escape_string(gw_trim($variable)));
    return $variable;
}

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gatewayasia</title>
    <!-- BOOTSTRAP STYLES-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONTAWESOME STYLES-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLES-->
    <link href="assets/css/custom.css" rel="stylesheet" />
    <link href="assets/css/gw-auth.css?v=<?php echo filemtime(DIR_APPLICATION . 'assets/css/gw-auth.css'); ?>" rel="stylesheet" />
    <!-- GOOGLE FONTS-->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
    <!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME-->
    <!-- JQUERY SCRIPTS -->
    <script src="assets/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS -->
</head>

<body class="payboday gw-auth">


    <section class="auth-login-section">
        <div class="auth-left">
            <img src="<?php echo WEB_URL; ?>img/b4.jpg">
            <div class="auth-left-overlay">
                <h2><span>Welcome to</span><br>The Gateway @ Phnom Penh</h2>
            </div>
        </div>
        <div class="auth-right">
            <div class="enter-page-btns">
                <img src="<?php echo WEB_URL; ?>img/l3.png" class="top-logo">
                <p class="gw-auth-title">Choose how you want to sign in</p>

                <div class="login-btn-groups-cs">
                    <a href="<?php echo WEB_URL; ?>login.php?type=Developer">Developerdk</a>
                    <a href="<?php echo WEB_URL; ?>login.php?type=Staff">Staff</a>


                </div>
            </div>

            <form onSubmit="return validationForm();" role="form" id="form" method="post">

                <!--<div class="form-group input-group"> <span class="input-group-addon"><i class="fa fa-tag"  ></i></span>-->
                <!--  <input type="text" name="username" id="username" class="form-control" placeholder="Your Email" />-->
                <!--</div>-->
                <!--<div class="form-group input-group"> <span class="input-group-addon"><i class="fa fa-lock"  ></i></span>-->
                <!--  <input type="password" name="password" id="password" class="form-control"  placeholder="Your Password" />-->
                <!--</div>-->









                <!-- <div id="x_branch" style="display:none;" class="form-group input-group"> <span class="input-group-addon"><i class="fa fa-plus"  ></i></span>
              <select class="form-control" name="ddlBranch" id="ddlBranch">
              <option value="">--Select Branch--</option>
              <?php
                $result_branch = mysql_query("SELECT * FROM tblbranch order by branch_name ASC", $link);
                while ($row_branch = mysql_fetch_array($result_branch)) { ?>
              <option value="<?php echo $row_branch['branch_id']; ?>"><?php echo $row_branch['branch_name']; ?></option>
              <?php } ?>
            </select>
            </div>-->

                <!--<div class="form-group">
              <label class="checkbox-inline"> </label>
              <span class="pull-right"> <a href="<?php echo WEB_URL; ?>forgetpassword.php" >Forget password ? </a> </span> 
             </div>
            <hr /> -->
                <!--<div align="center">-->
                <!--  <button   type="submit" id="login" class="btn btn-primary"><i class="fa fa-user"  ></i>&nbsp;Login</button>-->
                <!--</div>-->
            </form>


        </div>
    </section>






















    <!--<div class="container" style="    height: 100vh;display: flex; justify-content: center; align-items: center; ">-->
    <!--  <br/>-->
    <!--  <br/>-->
    <!--  <div class="row text-center ">-->
    <!--    <div class="col-md-12"> -->
    <!--      <span class="anlogoz"><img src="<?php echo WEB_URL; ?>img/286-x-98.png"></span></div>-->
    <!--  </div>-->
    <!--  <br/>-->
    <!--  <div class="row ">-->

    <!--      <div class="logboxwid">-->

    <!--    <div class="col-md-12  col-sm-12 col-xs-12">-->
    <!--      <div style="margin-bottom:8px;padding-top:2px;width:100%;height:25px;background:#E52740;color:#fff; display:<?php echo $msg; ?>" align="center"><?php echo $error; ?></div>-->
    <!--      <div class="panel panel-default" id="loginBox">-->

    <!--        <div class="panel-heading logpagpan">-->

    <!--            <div class="comesaqmat"> -->

    <!--            <strong> Login Panel </strong>-->


    <!--       	<div class="jkcpanlplz"> -->
    <!--          		<div id="gj_gtrans"></div>-->
    <!--            </div></div>-->


    <!--        </div>-->
    <!--        <div class="login-logo">-->
    <!--             <img src="<?php echo WEB_URL; ?>img/gw-logo.png">-->
    <!--        </div>-->

    <!--        <div class="panel-body logbod">-->
    <!--            <ul class="login-btn-groups">-->

    <!--                <li class="login-btn-group-items"><a href="<?php echo WEB_URL; ?>login.php?type=Developer"><button type="button" style="background-color:#067139;">Developer </button></a></li>-->
    <!--                <li class="login-btn-group-items"><a href="<?php echo WEB_URL; ?>login.php?type=Staff"><button type="button" style="background-color:#F79219;">Staff </button></a></li>-->
    <!--            </ul>-->
    <!--             <div class="row bottom-logo m-0">-->

    <!--      <img src="<?php echo WEB_URL; ?>img/logo-3.png">-->

    <!--  </div>-->

    <!--        </div>-->
    <!--      </div>-->
    <!--    </div>-->



    <!--    </div>-->




    <!--  </div>-->
    <!--<div class="row bottom-logo ">-->

    <!--    <img src="<?php echo WEB_URL; ?>img/logo-3.png">-->

    <!--</div>-->
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $("input[name='ddlLoginType']").change(function() {
                if (parseInt($(this).val()) !== 5) {
                    $("#property_code").show();
                } else {
                    $("#property_code").hide();
                }
            });
        });

        function validationForm() {
            if ($("#username").val() == '') {
                alert("Email Required !!!");
                $("#username").focus();
                return false;
            } else if (!validateEmail($("#username").val())) {
                alert("Valid Email Required !!!");
                $("#username").focus();
                return false;
            } else if ($("#password").val() == '') {
                alert("Password Required !!!");
                $("#password").focus();
                return false;
            } else if ($("input[name='ddlLoginType']").val() == '') {
                alert("Select User Type !!!");
                return false;
            } else {
                return true;
            }
        }

        function validateEmail(email) {
            var re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            return re.test(email);
        }

        function mewhat(val) {
            if (val != '') {
                if (val == '5') {
                    $("#x_branch").show();
                } else {
                    $("#x_branch").hide();
                }
            } else {
                $("#x_branch").hide();
            }
        }
    </script>

    <!-- /*Traslate Script Start*/ -->
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=gtpay143"></script>

    <script type="text/javascript">
        function gtpay143() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                includedLanguages: 'en,km,zh-CN,ar,th,vi',
                layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                autoDisplay: false
            }, 'gj_gtrans');
        }

        // default lang chinese
        /*var url = document.location.href;
        var arr=url.split('#')[1];
        if(arr != "googtrans(zh-CN)") {
            var url = document.location.href+"#googtrans(zh-CN)";
            document.location = url;
        }*/
    </script>
    <!-- /*Traslate Script End*/ -->

    <style>
        div#gj_gtrans img.goog-te-gadget-icon {
            display: none !important;
        }
    </style>
</body>

</html>