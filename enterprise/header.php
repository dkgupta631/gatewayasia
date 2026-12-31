<?php require_once __DIR__ . '/../php_compat.php';

ob_start();
session_start();
require "Common.php";
if (empty($_SESSION["user_id"])) {
    header("Location:".EPMS_URL."index.php");
    exit("");
}
require "Paginator.php";

$GLOBALS['lang'] = "English";
$page_name = pathinfo(curPageURL(), PATHINFO_FILENAME);

$row_query_ams_core = Common::getInstance()->getSettings();
if (!empty($row_query_ams_core)) {
    $GLOBALS['lang'] = $row_query_ams_core['lang_code'];
    $global_currency = $row_query_ams_core['currency'];
    $currency_position = $row_query_ams_core['currency_position'];
    $currency_sep = $row_query_ams_core['currency_seperator'];
}
include(ROOT_PATH . 'language/' . $GLOBALS['lang'] . '/lang_left_menu.php');
include(ROOT_PATH . 'language/' . $GLOBALS['lang'] . '/lang_common.php');

function get_lang_path($filename)
{
    return ROOT_PATH . 'language/' . $GLOBALS['lang'] . '/' . $filename;
}

function setFlashMessage($msg,$error=false)
{
    $_SESSION['flash'] = $msg;
    $_SESSION['flash_error'] = $error;
}

function curPageURL()
{
    $pageURL = 'http';
    if (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on") {
        $pageURL .= "s";
    }
    $pageURL .= "://";
    if ($_SERVER["SERVER_PORT"] != "80") {
        $pageURL .= $_SERVER["SERVER_NAME"] . ":" . $_SERVER["SERVER_PORT"] . $_SERVER["REQUEST_URI"];
    } else {
        $pageURL .= $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
    }
    return $pageURL;
}

$_message = "";
$_is_error =false;
if (!empty($_SESSION['flash'])) {
    if ($_SESSION['flash'] == 'add') {
        $_message = "Data Saved Successfully";
    } elseif ($_SESSION['flash'] == 'up') {
        $_message = "Data Updated Successfully";
    } else if ($_SESSION['flash'] == 'del') {
        $_message = "Data Deleted Successfully";
    }else if($_SESSION['flash_error']){
        $_message = $_SESSION['flash'];
        $_is_error = true;
    }
    unset($_SESSION['flash']);
    unset($_SESSION['flash_error']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title> Enterprise Panel </title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.4 -->
    <link href="<?php echo WEB_URL; ?>bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>dist/css/jquery.datetimepicker.min.css"/>
    <!-- Font Awesome Icons -->
    <link href="<?php echo WEB_URL; ?>dist/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <!-- Ionicons -->
    <link href="<?php echo WEB_URL; ?>dist/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css"/>


    <link href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
    <link href="https://cdn.datatables.net/buttons/1.5.4/css/buttons.dataTables.min.css" rel="stylesheet"
          type="text/css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">


    <!-- Theme style -->
    <link href="<?php echo WEB_URL; ?>dist/css/AdminLTE.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo WEB_URL; ?>dist/css/jquery-ui.css" rel="stylesheet" type="text/css"/>
    <!-- AdminLTE Skins. Choose a skin from the css/skins
 folder instead of downloading all of them to reduce the load. -->
    <link href="<?php echo WEB_URL; ?>dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css"/>
    <!-- iCheck for checkboxes and radio inputs -->
    <link href="<?php echo WEB_URL; ?>plugins/iCheck/all.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo WEB_URL; ?>plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo WEB_URL; ?>dist/css/dataTables.responsive.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo WEB_URL; ?>dist/css/dataTables.tableTools.min.css" rel="stylesheet" type="text/css"/>
    <link href="<?php echo WEB_URL; ?>plugins/datepicker/datepicker3.css" rel="stylesheet" type="text/css"/>

    <link href="<?php echo WEB_URL; ?>dist/css/table-sorter.css" rel="stylesheet" type="text/css"/>


    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--<script src="<?php echo WEB_URL; ?>plugins/jQuery/jQuery-2.1.4.min.js"></script>-->
    <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.36/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.4/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/select/1.2.7/js/dataTables.select.min.js"></script>
    <script src="/home_assets/js/calculator.js"></script>

    <script type="text/javascript" src="<?php echo WEB_URL; ?>dist/js/table-sorter.js?v=134">
    </script>
    <script type="text/javascript" src="<?php echo WEB_URL; ?>dist/js/script.js?v=134">
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>

    <script src="<?php echo WEB_URL; ?>ckeditor/ckeditor.js"></script>
    <script src="<?php echo WEB_URL; ?>dist/js/printThis.js"></script>
    <script src="<?php echo WEB_URL; ?>script.js"></script>
    <script src="<?php echo WEB_URL; ?>dist/js/gw-delete-confirm.js?v=1"></script>
    <script src="<?php echo WEB_URL; ?>dist/js/jqueryui121.js"></script>

    <script src="<?php echo WEB_URL; ?>dist/js/jspdf/html2canvas.js"></script>
    <script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.debug.js"></script>
    <script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.plugin.autotable.js"></script>
    <script src="<?php echo WEB_URL; ?>dist/js/jspdf/from_html.js"></script>
    <!-- jQuery 2.1.4 -->
    <script src="/assets/js/bootstrap.min.js"></script>

    <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>style.css">
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <link rel="shortcut icon" type="image/png" href="<?php echo WEB_URL; ?>img/favicon.png"/>
    <style>
        .float-right {
            float: right;
        }

        .dataTables_wrapper {
            overflow-x: hidden !important;
        }
    </style>
</head>
<body class="skin-blue sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">
    <header>
        <!-- Header Navbar: style can be found in header.less -->
        <nav class="navbar navbar-static-top" role="navigation">
            <div style="display: flex;justify-content: space-between;margin: 10px">
                <div class="col">
                    <span class="logo-lg"><img src="<?php echo WEB_URL; ?>img/286-x-98.png"
                                               style="max-width: 150px;"></span>
                </div>
                <div class="col">
                    <h1>Enterprise Setup Panel</h1>
                </div>
                <div class="col">
                    <a href="<?php echo WEB_URL; ?>/enterprise/logout.php" onclick="return confirm('Are you sure?')"
                       class="btn btn-danger btn-flat"
                       style="float: right">Sign out</a>
                </div>
            </div>
            <!-- Sidebar toggle button-->
        </nav>
    </header>
    <?php
    if (!empty($_message)) {
        ?>
        <div id="alert_msg" class="alert <?php echo((!empty($_is_error)?" alert-danger ":" alert-success "));?>alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i>
            </button>
            <h4><i class="icon fa fa-check"></i> <?php echo $_message; ?> !</h4>
        </div>
        <?php
    }
    ?>
    <div class="container-fluid">
        <?php
        if ((gw_strpos($page_name, "roles") !== false) ||
            (gw_strpos($page_name, "property_privileges") !== false) ||
            (gw_strpos($page_name, "privileges") !== false)) {
            ?>
            <a href="<?php echo EPMS_URL; ?>setting/roles.php" class="btn btn-primary">Roles</a>
            <a href="<?php echo EPMS_URL; ?>setting/property_privileges.php" class="btn btn-primary">Property Privileges</a>
            <a href="<?php echo EPMS_URL; ?>setting/privileges.php" class="btn btn-primary">Privileges</a>
            <?php
        }
        if (!(gw_strpos($page_name, "dashboard") !== false)) {
            ?>
            <a class="btn btn-primary float-right" title="" data-toggle="tooltip" href="<?php echo EPMS_URL; ?>dashboard.php"
               style="margin-bottom: 5px;margin-left: 5px"
               data-original-title="<?php echo $_data['back_text']; ?>">
                <i class="fa fa-home"></i></a>

            <a class="btn btn-primary float-right" title=""
               data-toggle="tooltip" href="javascript:window.history.go(-1);"
               data-original-title="<?php echo $_data['back_text']; ?>"><i class="fa fa-reply"></i></a>
            <?php
        }
        ?>
        <script>
            $(document).ready(function () {
                setTimeout(function () {
                    $("#alert_msg").hide(300);
                }, 3000);
            });
        </script>