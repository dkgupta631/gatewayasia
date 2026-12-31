<?php require_once __DIR__ . '/php_compat.php'; ob_start(); ?>
<style>
.gj_sys_set_link_but {
    padding: 6px 12px!important;
    position: relative;
    top: -10px;
    color: #fff!important;
    border-radius: 5px!important;
}
#data_row{
    background:white;
}
.data_row_selected{
    background:green;
}
.sr_total{
    font-size:50px;
}
</style>

<?php
error_reporting(E_ERROR  | E_PARSE);
ob_start();
session_start();
include(__DIR__ . "/config.php");
require_once __DIR__ . '/gw_return.php'; // send Edit/Update saves back to the page they were opened from
// The live host defaults to memory_limit=32M; the dashboard needs ~40MB (503 otherwise).
if ((int)ini_get('memory_limit') > 0 && (int)ini_get('memory_limit') < 256) { @ini_set('memory_limit', '256M'); }
// Users must never see raw PHP warnings; they still go to the PHP error log for debugging.
@ini_set('display_errors', '0'); @ini_set('log_errors', '1');
$page_name = '';
$lang_code_global = "English";
$global_currency = "$";
$currency_position = "left";
$currency_sep = ".";

      $session = $_SESSION['objLogin'];
      $user_id = $session['user_id'];
      $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
      $role_qu = mysql_fetch_array($role_query);
      
      
      
 $page_name = pathinfo(curPageURL(),PATHINFO_FILENAME);
 
function curPageURL() {
 $pageURL = 'http';
 if (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] == "on") {$pageURL .= "s";}
 $pageURL .= "://";
 if ($_SERVER["SERVER_PORT"] != "80") {
  $pageURL .= $_SERVER["SERVER_NAME"].":".$_SERVER["SERVER_PORT"].$_SERVER["REQUEST_URI"];
 } else {
  $pageURL .= $_SERVER["SERVER_NAME"].$_SERVER["REQUEST_URI"];
 }
 return $pageURL;
}

$created_user = 0;
if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

?>
<?php
if (!isset($_SESSION['objLogin'])) {
    // Not signed in (or the session expired): always land on the login page, never a blank page.
    $gateway_login_url = WEB_URL . 'logout.php';
    while (gw_num(ob_get_level()) > 0) { ob_end_clean(); }
    if (!headers_sent()) { header('Location: ' . $gateway_login_url, true, 302); }
    echo '<!DOCTYPE html><meta http-equiv="refresh" content="0;url=' . gw_htmlspecialchars($gateway_login_url, ENT_QUOTES) . '"><script>location.replace(' . json_encode($gateway_login_url) . ');</script>';
    exit;
}
$query_ams_settings = mysql_query("SELECT * FROM tbl_settings",$link);
if($row_query_ams_core = mysql_fetch_array($query_ams_settings)){
  $lang_code_global = $row_query_ams_core['lang_code'];
  $global_currency = $row_query_ams_core['currency'];
  $currency_position = $row_query_ams_core['currency_position'];
  $currency_sep = $row_query_ams_core['currency_seperator'];
}
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_left_menu.php');
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_common.php');
?>
<!DOCTYPE html>
<html>
<head>
<?php include __DIR__ . '/gw_time_js.php'; ?>
<meta charset="UTF-8">
<title> The BRIDGE </title>
<meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
<!-- Bootstrap 3.3.4 -->
<link href="<?php echo WEB_URL; ?>bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>dist/css/jquery.datetimepicker.min.css"/>
<!-- Font Awesome Icons -->
<link href="<?php echo WEB_URL; ?>dist/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
<!-- Ionicons -->
<link href="<?php echo WEB_URL; ?>dist/ionicons/2.0.1/css/ionicons.min.css" rel="stylesheet" type="text/css" />


<link href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css" rel="stylesheet" type="text/css">
<link href="https://cdn.datatables.net/buttons/1.5.4/css/buttons.dataTables.min.css" rel="stylesheet" type="text/css">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.css">

    



<!-- Theme style -->
<link href="<?php echo WEB_URL; ?>dist/css/AdminLTE.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>dist/css/jquery-ui.css" rel="stylesheet" type="text/css" />
<!-- AdminLTE Skins. Choose a skin from the css/skins 
 folder instead of downloading all of them to reduce the load. -->
<link href="<?php echo WEB_URL; ?>dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
<!-- iCheck for checkboxes and radio inputs -->
<link href="<?php echo WEB_URL; ?>plugins/iCheck/all.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>dist/css/dataTables.responsive.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>dist/css/dataTables.tableTools.min.css" rel="stylesheet" type="text/css" />
<link href="<?php echo WEB_URL; ?>plugins/datepicker/datepicker3.css" rel="stylesheet" type="text/css" />

<link href="<?php echo WEB_URL; ?>dist/css/table-sorter.css" rel="stylesheet" type="text/css" />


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
    <script src="asset('home_assets/js/calculator.js')"></script>

    <script type="text/javascript" src="<?php echo WEB_URL; ?>dist/js/table-sorter.js?v=134" >
        </script>
        <script type="text/javascript" src="<?php echo WEB_URL; ?>dist/js/script.js?v=134" >
        </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.2/jquery-confirm.min.js"></script>

<script src="<?php echo WEB_URL; ?>ckeditor/ckeditor.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/printThis.js"></script>
<script src="<?php echo WEB_URL; ?>script.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jqueryui121.js"></script>

<script src="<?php echo WEB_URL; ?>dist/js/jspdf/html2canvas.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.debug.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/jspdf.plugin.autotable.js"></script>
<script src="<?php echo WEB_URL; ?>dist/js/jspdf/from_html.js"></script>
<!-- jQuery 2.1.4 -->


        <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>style.css">
<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
<!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/js/bootstrap-multiselect.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.13/css/bootstrap-multiselect.css" />

    <![endif]-->
 <link rel="shortcut icon" type="image/png" href="<?php echo WEB_URL; ?>img/favicon.png"/>

    <style>
        .active_li {
            border-style: solid;
            border-color: whitesmoke;
        }
    </style>
    <script src="<?php echo WEB_URL; ?>dist/js/sidebar-active.js?v=4" data-web-url="<?php echo WEB_URL; ?>"></script>
    <link rel="stylesheet" href="<?php echo WEB_URL; ?>dist/css/gw-app-shell.css?v=21">
    <script src="<?php echo WEB_URL; ?>dist/js/gw-app-shell.js?v=11"></script>
    <script src="<?php echo WEB_URL; ?>dist/js/gw-delete-confirm.js?v=1"></script>
    <script src="<?php echo WEB_URL; ?>dist/js/gw-password-toggle.js?v=2"></script>
    <link rel="stylesheet" href="<?php echo WEB_URL; ?>dist/css/gw-lang-switcher.css?v=3">
    <script src="<?php echo WEB_URL; ?>dist/js/gw-lang-switcher.js?v=5" data-flag-base="<?php echo WEB_URL; ?>dist/img/flags/"></script>
<script src="<?php echo WEB_URL; ?>dist/js/gw-back.js?v=20261216" defer></script>
</head>
<body class="skin-blue sidebar-mini">
<!-- Site wrapper -->
<div class="wrapper">
<header class="main-header" >

  <nav class="navbar navbar-static-top" role="navigation">
    <!-- Sidebar toggle button-->
    <div class="navbar-custom-menu">
      <ul class="nav navbar-nav">
        <!--  <img src="<?php /*echo WEB_URL; */?>dist/img/user2-160x160.jpg" class="img-circle" alt="User Image"/>-->
        <!-- User Account: style can be found in dropdown.less -->
        <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown"> <i class="fa fa-user fa-lg"></i> <span class="hidden-xs"> <?php echo $_SESSION['objLogin']['name']; ?> </span> </a>
          <ul class="dropdown-menu">
            <!-- User image -->
            <li class="user-header"> <img src="<?php echo WEB_URL; ?>assets/img/user.png" class="img-circle" alt="User Image" />
              <p> <?php echo $_SESSION['objLogin']['name']; ?> 
              <small>
                <?php if($_SESSION['login_type'] == '1'){echo 'Developer';} else if($_SESSION['login_type'] == '2'){echo 'Owner';} else if($_SESSION['login_type'] == '3'){
                  

                      if($_SESSION['employeetype'] == '6'){echo 'Property Manager';}else if($_SESSION['employeetype'] == '7'){echo 'Sales';}else if($_SESSION['employeetype'] == '8'){echo 'Marketing';}else if($_SESSION['employeetype'] == '9'){echo 'Accounting';}else if($_SESSION['employeetype'] == '10'){echo 'Security';}else{echo 'employee';}


                } else if($_SESSION['login_type'] == '4'){echo 'Renter';}else if($_SESSION['login_type'] == '5'){echo 'Super Admin';} else {echo 'Developer';}?>
                <br/><?php //echo $_SESSION['objLogin']['branch_name']; ?></p></small>
            </li>
            <!-- Menu Body -->
            <!-- Menu Footer-->
            <li class="user-footer">
              <div class="pull-left"><a data-target="#user_profile" data-toggle="modal" class="btn btn-success btn-flat">Profile</a></div>
              <div class="pull-right"> <a href="<?php echo WEB_URL; ?>logout.php" class="btn btn-danger btn-flat">Sign out</a> </div>
            </li>
          </ul>
        </li>

        <li class="dropdown gw-lang-li">
          <div data-gw-lang></div>
          <div id="gj_gtrans" aria-hidden="true"></div>
        </li>
      </ul>
    </div>
  </nav>
</header>

<!--==============================================================================================================-->
<!-- =============================================== -->
<!-- Left side column. contains the sidebar -->
<aside class="main-sidebar" style="background: #364978!important;">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar" style="margin-top:10px;background: #364978!important;text-align: center">
        <!-- sidebar menu: : style can be found in sidebar.less -->
        <img src="<?php echo WEB_URL; ?>assets/img/user.png" width="90" class="img-circle" style="max-width: 100px;">

        <ul class="sidebar-menu" style="margin-top: 20px">
            <!---dashbord starts--->
            <li class="<?php if($page_name != '' && ($page_name == 'system_setting_list_saas'||$page_name=='add_system_setting_saas')){echo 'active active_li';}?>">
                <a href="<?php echo WEB_URL; ?>system_settings/system_setting_list_saas.php" style="color: white!important;">
                    <span>Business Owner</span></a>
            </li>
            <li class="<?php if($page_name != '' && ($page_name == 'staff_users_saas'||$page_name=='staff_users_add_saas')){echo 'active active_li';}?>">
                <a href="<?php echo WEB_URL; ?>setting/staff_users_saas.php" style="color: white!important;">
                    <span>Sub Admin</span></a>
            </li>
            <li class="<?php if($page_name != '' && $page_name == 'ticket_view'){echo 'active active_li';}?>">
                <a href="<?php echo WEB_URL; ?>ticket/ticket_view.php" style="color: white!important;">
                    <span>Ticket</span></a>
            </li>
        </ul>
    </section>
</aside>
<!-- =============================================== -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
<!-- Add the sidebar's background. This div must be placed
 immediately after the control sidebar -->
<form id="updateprofile" action="<?php echo WEB_URL; ?>ajax/updateProfile.php" method="post">
  <div class="modal fade" role="dialog" id="user_profile" aria-labelledby="gridSystemModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="gridSystemModalLabel">Update Your Profile</h4>
        </div>
        <div class="modal-body">
          <?php 
      $image = WEB_URL . 'img/no_image.jpg';  
      if(isset($_SESSION['objLogin']['image'])){
        if(file_exists(ROOT_PATH . '/img/upload/' . $_SESSION['objLogin']['image']) && $_SESSION['objLogin']['image'] != ''){
          $image = WEB_URL . 'img/upload/' . $_SESSION['objLogin']['image'];
        }
      }
      ?>
          <div align="center"><img class="photo_img_round" style="width:100px;height:100px;" src="<?php echo $image;  ?>" /></div>
          <h4 align="center"><?php echo $_SESSION['objLogin']['name']; ?></h4>
          <h4 align="center">
              
             <?php if(gw_num($_SESSION['login_type']) == 15){?>
             <?php 
             $user_id = $_SESSION['objLogin']['user_id'];
             //echo $user_id;
             $staf_mob =  mysql_query("SELECT * FROM staff where staff_id='$user_id' ",$link);
             $role_qu = mysql_fetch_array($staf_mob);
             
             ?>
              Property Owner
             <?php }else{ ?>
            <?php if($_SESSION['login_type'] == '1'){echo 'Admin';} else if($_SESSION['login_type'] == '2'){echo 'Owner';} else if($_SESSION['login_type'] == '3'){echo 'Employee';} else if($_SESSION['login_type'] == '4'){echo 'Employee';} else {echo 'Super Admin';}?>
           <?php } ?>
           </h4>
          <div class="form-group">
            <label class="control-label">Name:&nbsp;&nbsp;</label>
            <input type="text" class="form-control" id="txtProfileName" name="txtProfileName" value="<?php echo $_SESSION['objLogin']['name']; ?>">
          </div>
          <div class="form-group">
            <label class="control-label">Email:&nbsp;&nbsp;</label>
            <input type="text" class="form-control" id="txtProfileEmail" name="txtProfileEmail" value="<?php echo $_SESSION['objLogin']['email']; ?>">
          </div>
          <div class="form-group">
            <label class="control-label">Password:&nbsp;&nbsp;</label>
            <input type="text" class="form-control" id="txtProfilePassword" name="txtProfilePassword" value="<?php echo $_SESSION['objLogin']['password']; ?>">
          </div>
          <?php  if(gw_num($_SESSION['login_type']) == 15){?>
          <div class="form-group">
            <label class="control-label">Phone no:&nbsp;&nbsp;</label>
            <input type="text" class="form-control" id="txtProfilePassword" name="txtProfilePhone" value="<?php echo $role_qu['s_contact']; ?>">
          </div>
          
          <div class="form-group">
            <label class="control-label">Account Activated ON:&nbsp;&nbsp;</label>
            <input readonly type="text" class="form-control" id="txtProfilePassword"  value="<?php echo $_SESSION['objLogin']['added_date']; ?>">
          </div>
          
          <?php } ?>
          <div style="color:orange;font-weight:bold;text-align:left;font-size:15px;">After update application will be logout automatically.</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-primary" onClick="javascript:$('#updateprofile').submit();">Update</button>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->
  <?php if($_SESSION['login_type'] == '1'){ ?>
  <input type="hidden" name="user_id" value="<?php echo $_SESSION['objLogin']['aid']; ?>" >
  <?php } else { ?>
  <input type="hidden" name="user_id" value="<?php echo $_SESSION['objLogin']['user_id']; ?>" >
  <?php } ?>
</form>
<script>
function Calculate() {
  
  // Extracting value in the amount 
  // section in the variable
  const amount = document.querySelector("#amount").value;

  // Extracting value in the interest
  // rate section in the variable
  const rate = document.querySelector("#rate").value;

  // Extracting value in the months 
  // section in the variable
  const months = document.querySelector("#months").value;
  
  var r=rate/12/100;
  // Calculating interest per month
  var duration=Math.pow((1+r),months);
  const interest = amount*r*(duration);
    
  // Calculating total payment
  const total = ((interest/((duration)-1))).toFixed(2);

  document.querySelector("#total")
      .innerHTML = "EMI : ($)" + total;
}  

</script>