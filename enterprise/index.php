<?php
ob_start();
session_start();
define('DIR_APPLICATION', str_replace('\'', '/', realpath(dirname(__FILE__))) . '/');
include("Common.php");
$msg = '';

if (!empty($_SESSION["id"])) {
    header("Location:dashboard.php");
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (empty($_POST['username']) || empty($_POST['password'])) {
        $msg = "Invalid Login Info";
    } else {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $result = Common::getInstance()->login($username, $password);
        if ($result) {
            $_SESSION["user_id"] = $result['user_id'];
            $_SESSION["name"] = $result['name'];
            $_SESSION["email"] = $result['email'];
            $_SESSION["login_type"] = 5;
            header("Location:dashboard.php");
        } else {
            $msg = "Invalid Login credentials";
        }
    }
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Enterprise PMS</title>
    <!-- BOOTSTRAP STYLES-->
    <link href="/assets/css/bootstrap.css" rel="stylesheet"/>
    <!-- FONTAWESOME STYLES-->
    <link href="/assets/css/font-awesome.css" rel="stylesheet"/>
    <!-- CUSTOM STYLES-->
    <link href="/assets/css/custom.css" rel="stylesheet"/>
    <!-- GOOGLE FONTS-->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css'/>
    <!-- SCRIPTS -AT THE BOTOM TO REDUCE THE LOAD TIME-->
    <!-- JQUERY SCRIPTS -->
    <script src="/assets/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS -->
<script src="<?php echo WEB_URL; ?>dist/js/gw-password-toggle.js?v=2"></script>
</head>
<body class="payboday">
<div class="container">
    <br/>
    <br/>
    <div class="row text-center ">
        <div class="col-md-12">
            <span class="anlogoz"><img src="<?php echo WEB_URL; ?>img/286-x-98.png"></span></div>
    </div>
    <br/>
    <div class="row ">

        <div class="logboxwid">

            <div class="col-md-12  col-sm-12 col-xs-12">
                <?php
                if (!empty($msg)) {
                    ?>
                    <div style="margin-bottom:8px;padding-top:2px;width:100%;height:25px;background:#E52740;color:#fff;">
                        <?php echo $msg; ?>
                    </div>
                    <?php
                } ?>
                <div class="panel panel-default" id="loginBox">

                    <div class="panel-body logbod">
                        <form onSubmit="return validationForm();" role="form" id="form" method="post">

                            <div class="form-group input-group"><span class="input-group-addon"><i
                                            class="fa fa-tag"></i></span>
                                <input type="text" name="username" id="username" class="form-control"
                                       placeholder="Your Email"/>
                            </div>
                            <div class="form-group input-group"><span class="input-group-addon"><i
                                            class="fa fa-lock"></i></span>
                                <input type="password" name="password" id="password" class="form-control"
                                       placeholder="Your Password"/>
                            </div>
                            <div align="center">
                                <button type="submit" id="login" class="btn btn-primary"><i class="fa fa-user"></i>&nbsp;Login
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


        </div>


    </div>
</div>
<script type="text/javascript">
    function validationForm() {
        if ($("#username").val() === '') {
            alert("Email Required !!!");
            $("#username").focus();
            return false;
        } else if (!validateEmail($("#username").val())) {
            alert("Valid Email Required !!!");
            $("#username").focus();
            return false;
        } else if ($("#password").val() === '') {
            alert("Password Required !!!");
            $("#password").focus();
            return false;
        }
        return true;
    }

    function validateEmail(email) {
        var re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        return re.test(email);
    }
</script>
</body>
</html>
