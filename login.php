<?php require_once __DIR__ . '/php_compat.php';
$type = isset($_GET['type']) ? gw_trim($_GET['type']) : '';

ob_start();
session_start();
define('DIR_APPLICATION', str_replace('\'', '/', realpath(dirname(__FILE__))) . '/');
if(!file_exists("config.php")){
	header("Location: install/index.php");
	die();
}

include(DIR_APPLICATION."config.php");

if(isset($_POST['developerLogintoSuperadmin']))
{ 
      
      if(isset($_POST['developerLogintoSuperadminBack']))
      {
             $_SESSION['developerLogintoSuperadmin'] = "";
          
      }else{
         
           $_SESSION['developerLogintoSuperadminEmail'] = $_SESSION['objLogin']['email'];
           $_SESSION['developerLogintoSuperadminPassword'] = $_SESSION['objLogin']['password'];
           if(isset($_POST['developerLogintoSubadmin'])){
               $_SESSION['developerLogintoSubadmin'] = "yes";
               $_SESSION['developerLogintoSuperadmin'] = "no";
           }else{
               $_SESSION['developerLogintoSubadmin'] = "no";
               $_SESSION['developerLogintoSuperadmin'] = "yes";
           }
           
           
          
          
      } 
      
        
     
     
      
}
if(isset($_SESSION['objLogin']) && !isset($_POST['developerLogintoSuperadmin'])){
    
   
        header("Location: ".WEB_URL."dashboard.php");
        	die();
  

}else{
$msg = 'none';
$error="Incorrect email or password. Please check and try again.";
$sql = '';
// echo "<pre>";print_r($_POST);die('Test');
if(isset($_POST['username']) && $_POST['username'] != '' && isset($_POST['password']) && $_POST['password'] != ''){
     $subadmin = false;
     /*
      * Staff accounts are created from the Manage Staff pages and stored in
      * the common staff table.  There is no "Staff" record in the roles
      * table (staff have their own operational roles), so the old hidden
      * role picker submitted no usable value for /login.php?type=Staff.
      */
     $is_staff_login = (strcasecmp($type, 'Staff') === 0);
     $login_type = isset($_POST['ddlLoginType']) ? $_POST['ddlLoginType'] : '';
      unset($_SESSION['developerProperty_code']);
      unset($_SESSION['developer_property_codes']);
      unset($_SESSION['building_ids']);
    $building_id=0;
    // Developers always work across their assigned complexes. This must match
    // the session created by Super Admin's View Dashboard action.
    $view_all_developer_complexes = $login_type == '1';
    if(!empty($building_id)){
        $building_qry= mysql_query("SELECT bldid from tbl_add_building_info where bldid='$building_id'",$link);
        $building_row = mysql_fetch_array($building_qry);
        if(!empty($building_row)){
            $building_id=$building_row['bldid'];
        }
    }

    
    
	if($is_staff_login){
		$sql=mysql_query("SELECT * FROM staff WHERE s_email = '".make_safe($_POST['username'])."' and s_password = '".make_safe($_POST['password'])."'",$link);
	} else if($login_type == '1'){
		$sql= mysql_query("SELECT *,b.branch_name,aa.branch_id as adminbranch FROM tbl_add_admin aa left join tblbranch b on b.branch_id = aa.branch_id WHERE aa.email = '".make_safe($_POST['username'])."' and aa.password = '".make_safe($_POST['password'])."'",$link);
	} else if($login_type == '2'){
		$sql= mysql_query("SELECT o.*  FROM tbl_add_owner o  WHERE o.o_email = '".make_safe($_POST['username'])."' and o.o_password = '".make_safe($_POST['password'])."'",$link);
	} else if($login_type == '3'){
		$sql= mysql_query("SELECT e.*,f.* FROM tbl_add_employee e LEFT JOIN tbl_add_member_type f On f.member_id=e.e_designation WHERE e.e_email = '".make_safe($_POST['username'])."' and e.e_password = '".make_safe($_POST['password'])."'",$link);
	} else if($login_type == '4'){
		$sql= mysql_query("SELECT ad.* FROM tbl_add_rent ad WHERE ad.r_email = '".make_safe($_POST['username'])."' and ad.r_password = '".make_safe($_POST['password'])."'",$link);
	} else if($login_type == '5'){
	    if(isset($_POST['chk_subadmin']) && $_POST['chk_subadmin']){
	               $subadmin = true;
	        
	        		$sql=mysql_query("SELECT * FROM  tbl_sub_admin WHERE email = '".make_safe($_POST['username'])."' and password = '".make_safe($_POST['password'])."'",$link);

	    }else{
	        
	        		$sql=mysql_query("SELECT * FROM tblsuper_admin WHERE email = '".make_safe($_POST['username'])."' and password = '".make_safe($_POST['password'])."'",$link);

	    }
	} else {
		$sql=mysql_query("SELECT * FROM staff WHERE s_email = '".make_safe($_POST['username'])."' and s_password = '".make_safe($_POST['password'])."'",$link);
	}
//var_dump(mysql_fetch_array($sql)['status']); die;
	
	// if($_POST['ddlLoginType'] == '10' || $_POST['ddlLoginType'] == '6' || $_POST['ddlLoginType'] == '7'||$_POST['ddlLoginType'] == '8'||$_POST['ddlLoginType'] == '9')
	// 	{
	// 		$sql=mysql_query("SELECT * FROM tbl_other_users WHERE other_user_type='".$_POST['ddlLoginType']."' and other_user_email = '".make_safe($_POST['username'])."' and other_user_password = '".make_safe($_POST['password'])."'",$link);
	// 	}
	$row = mysql_fetch_array($sql);
	
    if(empty($building_id) && $login_type != '5' && !$is_staff_login && !$view_all_developer_complexes){
        $msg = 'block';
        $error = 'Invalid Property Code';
    }
    
	
    else if($row && (($is_staff_login && gw_in_array((string)$row['s_status'], array("0","2"), true)) || (!$is_staff_login && $row['status'] == "0"))){
                $msg = 'block';
                $error = 'The Account is Temporarily Locked by Admin. Please contact at admin@esmartpms.com';
               
   }
    
    else{
      
        if($row){
            // print_r($row);die();
            //here success
            
            $_SESSION['building_id'] = 0;
            if ($view_all_developer_complexes && $_POST['ddlLoginType'] == '1') {
                $developer_id = (int)$row['aid'];
                $property_codes = array();
                $building_ids = array();
                $developer_properties = mysql_query("SELECT property_code FROM dev_properties WHERE developer_id = " . $developer_id . " AND property_code REGEXP '^PMS_DEV[0-9]+_[0-9]+$' ORDER BY property_code", $link);

                while ($developer_property = mysql_fetch_array($developer_properties)) {
                    if (preg_match('/^PMS_DEV' . $developer_id . '_([0-9]+)$/', $developer_property['property_code'], $property_match)) {
                        $property_codes[] = $developer_property['property_code'];
                        $building_ids[] = (int)$property_match[1];
                    }
                }

                $_SESSION['developer_property_codes'] = gw_array_values(gw_array_unique($property_codes));
                $_SESSION['building_ids'] = gw_array_values(gw_array_unique($building_ids));
            } elseif (!empty($row['assign_complex'])) {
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
            if($login_type == '5'){
               
                $arr = array(
                    'user_id'		=> (isset($_POST['chk_subadmin']) && $_POST['chk_subadmin'])?$row['said']:$row['user_id'],
                    'name'			=> $row['name'],
                    'email'			=> $row['email'],
                    'password'		=> $row['password'],
                    'branch_id'		=> "0",
                    //'branch_id'		=> $_POST['ddlBranch'],
                    'branch_name'	=> "no",
                    'added_date'	=> $row['added_date'],
                    'employeetype'	=> '',
                    'subadmin'      => $subadmin
                );
                $_SESSION['objLogin'] = $arr;
            } else if($login_type == '1') {
                $arr = array(
                    'user_id'		=> $row['aid'],
                    'name'			=> $row['name'],
                    'email'			=> $row['email'],
                    'password'		=> $row['password'],
                    'branch_id'		=> "0",
                    'employeetype'	=> '',
                    //'branch_id'		=> $_POST['ddlBranch'],
                    'branch_name'	=> "no",
                    'added_date'	=> $row['added_date']
                );
                $_SESSION['objLogin'] = $arr;
            } else if($login_type == '3') {
                $_SESSION['employeetype'] = $row['position_type'];
                $arr = array(
                    'user_id'		=> $row['eid'],
                    'name'			=> $row['e_name'],
                    'email'			=> $row['e_email'],
                    'password'		=> $row['e_password'],
                    'branch_id'		=> $row['position_type'],
                    //'employeetype'	=> '',
                    //'branch_id'		=> $_POST['ddlBranch'],
                    //'branch_name'	=> $row['branch_name'],
                    'added_date'	=> $row['added_date']
                );
                $_SESSION['objLogin'] = $arr;
            } else if($login_type == '2') {
                $arr = array(
                    'user_id'		=> $row['ownid'],
                    'name'			=> $row['o_name'],
                    'email'			=> $row['o_email'],
                    'password'		=> $row['o_password'],
                    'employeetype'	=> '',
                    'branch_id'		=> "0",
                    //'branch_id'		=> $_POST['ddlBranch'],
                    'branch_name'	=> "no",
                    'added_date'	=> $row['created_date']
                );
                $_SESSION['objLogin'] = $arr;
            } else if($login_type == '4') {
                $arr = array(
                    'user_id'		=> $row['rid'],
                    'name'			=> $row['r_full_name'],
                    'email'			=> $row['r_email'],
                    'password'		=> $row['r_password'],
                    'employeetype'	=> '',
                    'branch_id'		=> "0",
                    //'branch_id'		=> $_POST['ddlBranch'],
                    'branch_name'	=> "no"

                );
                $_SESSION['objLogin'] = $arr;
            } else {
                if($row) {
                    $arr = array(
                        'user_id'		=> $row['staff_id'],
                        'name'			=> $row['s_name'],
                        'email'			=> $row['s_email'],
                        'password'		=> $row['s_password'],
                        'branch_id'		=> "0",
                        //'branch_id'		=> $_POST['ddlBranch'],
                        'branch_name'	=> "no",
                        'added_date'	=> $row['created_at'],
                        'employeetype'	=> ''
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


            // Staff assignments create an individual permission role.  Page
            // guards use login_type, so use that role when present; otherwise
            // retain the legacy staff role until the first module save.
            $staff_permission_role_id = 0;
            if ($is_staff_login) {
                $staff_permission_role_name = mysql_real_escape_string('Staff Permission - ' . (int)$row['staff_id'], $link);
                $staff_permission_role_result = mysql_query("SELECT role_id FROM roles WHERE role_name = '" . $staff_permission_role_name . "' LIMIT 1", $link);
                if ($staff_permission_role_result && ($staff_permission_role = mysql_fetch_array($staff_permission_role_result))) {
                    $staff_permission_role_id = (int)$staff_permission_role['role_id'];
                }
            }
            $_SESSION['staff_permission_role_id'] = $staff_permission_role_id;
            $_SESSION['login_type'] = $is_staff_login
                ? (gw_num($staff_permission_role_id) > 0 ? $staff_permission_role_id : $row['role_id'])
                : $login_type;

            if($login_type == '2'){
                header("Location: o_dashboard.php");
                die();
            } else if($login_type == '4'){
                header("Location: r_dashboard.php");
                die();
            } else {
              
                header("Location: dashboard.php");
                die();
            }
        }
        else{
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

<style>
    .sub-admin-cehck[type="checkbox"] {
  width: 1.7em;
  height: 1.7rem;
  accent-color: green;
}
.gw-login-error{display:flex;align-items:flex-start;gap:8px;margin:0 0 14px;padding:10px 12px;border-radius:8px;background:#fdecea;border:1px solid #f3b4ab;color:#8a1f11;font-size:13.5px;line-height:1.4;text-align:left}
.gw-login-error .fa{font-size:16px;margin-top:1px}
.input-group input::placeholder{
    color:#000;
    font-size:14px;
}

</style>


<script src="<?php echo WEB_URL; ?>dist/js/gw-password-toggle.js?v=2"></script>
</head>
<body class="payboday gw-auth">
    <section class="auth-login-section">
        <div class="auth-left">
             <img src="<?php echo WEB_URL; ?>img/b4.jpg">
             <div class="auth-left-overlay">
                 <h2><span>Welcome to</span><br>Gateway @ Phnom Penh</h2>
             </div>
        </div>
        <div class="auth-right">
            
            <form onSubmit="return validationForm();" role="form" id="form" method="post">
                <img src="<?php echo WEB_URL; ?>img/l3.png" class="top-logo">
                <p class="gw-auth-title"><?php echo gw_in_array($type, array('Developer', 'Staff', 'Super Admin'), true) ? $type . ' login' : 'Login'; ?></p>
                <?php if ($msg === 'block') { ?>
                <div class="gw-login-error" role="alert"><i class="fa fa-exclamation-circle"></i> <span><?php echo gw_htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span></div>
                <?php } ?>
                <div class="row">
                    <div class="col-lg-12 mb-3">
                        <div class="auth-field">
                             <label for="username">Username</label>
                             <input type="text" name="username" id="username" class="form-control" placeholder="Enter Your Username" value="<?php echo isset($_POST['username']) ? gw_htmlspecialchars(gw_trim($_POST['username']), ENT_QUOTES, 'UTF-8') : ''; ?>" />
                        </div>
                    </div>
                    <div class="col-lg-12 mb-3">
                        <div class="auth-field">
                             <label  for="password">Password</label>
                            <input type="password" name="password" id="password" class="form-control"  placeholder="Enter Your Password" />
                             
                        </div>
                    </div>
                </div>
                
            <?php if($type == 'Super Admin'){ ?>
            <div class="form-group input-group" style="display:flex; justify-content:flex-start; align-items:center">
                <input type="checkbox" id="chk_subadmin" name="chk_subadmin" value="subadmin" class="sub-admin-cehck">
                    <label for="chk_subadmin" style="margin:0;margin-top:5px; font-size:16px; font-weight:400; color:#000;">Sub Admin</label>
            </div>
            <?php } ?>
              <div class="btn-group" data-toggle="buttons" style="display: flex;flex-direction: row; display:none;" >
                  <?php
                  $roles_result = mysql_query("SELECT * FROM `roles` WHERE role_name in ('Super Admin','Sub Admin','Developer','Staff')",$link);
                  while($rol_row = mysql_fetch_array($roles_result)){
                      ?>
                      <label style="display: flex;color: white;text-align: center;align-items: center;margin-left: 10px">
                          <input type="radio" name="ddlLoginType" <?php if(gw_eq($rol_row['role_name'],$type)){ echo "checked";}?>
                                 value="<?php echo $rol_row['role_id']; ?>" /> <?php echo $rol_row['role_name']; ?>
                      </label>
                      
                      

                      <?php
                  }
                  ?>
              </div>
              <?php if(strcasecmp($type, 'Staff') === 0){ ?>
              <input type="hidden" name="ddlLoginType" value="staff" />
              <?php } ?>
              
            <!-- <div id="x_branch" style="display:none;" class="form-group input-group"> <span class="input-group-addon"><i class="fa fa-plus"  ></i></span>
              <select class="form-control" name="ddlBranch" id="ddlBranch">
              <option value="">--Select Branch--</option>
              <?php 
				  	$result_branch = mysql_query("SELECT * FROM tblbranch order by branch_name ASC",$link);
					while($row_branch = mysql_fetch_array($result_branch)){?>
              <option value="<?php echo $row_branch['branch_id'];?>"><?php echo $row_branch['branch_name'];?></option>
              <?php } ?>
            </select>
            </div>-->
            
            <!--<div class="form-group">
              <label class="checkbox-inline"> </label>
              <span class="pull-right"> <a href="<?php echo WEB_URL;?>forgetpassword.php" >Forget password ? </a> </span> 
             </div>
            <hr /> -->
            <div align="center">
              <button   type="submit" id="login" class="btn--form">Login</button>
            </div>
             <div class="img-bottom-ath">
      
      <img src="<?php echo WEB_URL; ?>img/epenh.jpg">
      <!--<img src="<?php echo WEB_URL; ?>img/logo-3.png">-->
      
  </div>
          </form>
        </div>
    </section>
<!--<div class="container " >-->
<!--  <div class="row ">-->
      
<!--      <div class="logboxwid">-->
      
<!--    <div class="col-md-12  col-sm-12 col-xs-12">-->
<!--      <div style=" display:<?php echo $msg; ?>" align="center"><?php echo $error;?></div>-->
<!--      <div class="panel panel-default" id="loginBox">-->
          
       
<!--         <div class="login-logo">-->
<!--             <img src="<?php echo WEB_URL; ?>img/286-x-98.png">-->
<!--        </div>-->
         
<!--        <div class="panel-body logbod"  style="padding:10px !important">-->
          
<!--        </div>-->
<!--      </div>-->
<!--    </div>-->
    
    
    
<!--    </div>-->
    
    
    
    
<!--  </div>-->
<!--</div>-->
<script type="text/javascript">
function validationForm(){
	if($("#username").val() == ''){
		alert("Email Required !!!");
		$("#username").focus();
		return false;
	}
	else if(!validateEmail($("#username").val())){
		alert("Valid Email Required !!!");
		$("#username").focus();
		return false;
	}
	else if($("#password").val() == ''){
		alert("Password Required !!!");
		$("#password").focus();
		return false;
	}
	else if($("input[name='ddlLoginType']").val() == ''){
		alert("Select User Type !!!");
		return false;
	}
	else{
		return true;
	}
}
function validateEmail(email) {
    var re = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    return re.test(email);
}

function mewhat(val){
	if(val != ''){
		if(val == '5'){
			$("#x_branch").show();
		}
		else{
			$("#x_branch").hide();
		}
	}
	else{
		$("#x_branch").hide();
	}
}
</script>

<!-- /*Traslate Script Start*/ -->
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=gtpay143"></script>

<script type="text/javascript">
    function gtpay143() {
        new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'en,km,zh-CN,ar,th,vi', layout: google.translate.TranslateElement.InlineLayout.SIMPLE, autoDisplay: false}, 'gj_gtrans');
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
