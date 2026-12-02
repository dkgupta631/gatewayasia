<?php
ob_start();
session_start();
session_unset();
session_destroy();

$utype = isset($_GET['utype']) ? $_GET['utype'] : '';

if ($utype == 'sa') {
    header('Location: super_admin_login.php');
} else {
    header('Location: index.php');
}
exit();
?>
