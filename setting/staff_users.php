<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}


      $session = $_SESSION['objLogin'];
      $user_id = $session['user_id'];
      $role_query = mysql_query("SELECT * FROM staff LEFT JOIN roles ON staff.role_id = roles.role_id where staff_id='$user_id' ",$link);
      $role_qu = mysql_fetch_array($role_query);
      
      $all_menus = array('Dashboard', 'Property-Management', 'CRM-Rental', 'CRM-Hotel', 'Operation', 'Account-Module', 'Biller-Module', 'Rate-Plan-Module', 'User-Access-Settings', 'User-Account-Management', 'Management-Committee', 'Complaints', 'Maintenance', 'Concierge-Management', 'House-Keeping-Management', 'Laundry-Management', 'Construction-Module', 'Agency', 'Settings', 'Control-Module', 'CMS-Module', 'Report');
      $report_menus = ['Asset Report','Collection Report','Collection Summary Report','Contract Report','Contract Expiry Report','Employee Target Report','Deposit Report','Deposit Collection Report','Deposit Summary Report','Invoice Report','Invoice Detail Report','Invoice Summary Report','Occupancy Report','Occupancy History Report','Over Due Report','Monthly Revenue Report','Revenue Report','Revenue Contract Report','Revenue Contract Report History','Unit History Report','Unit Maintenance Report','Unit Status Report','Visitors Report'];


$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Staff Users'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      redirectTo(WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
      redirectTo(WEB_URL . "dashboard.php?ad=acd");
  }
}


  $role_id ='';
  $s_name ='';
  $s_email = '';
  $s_contact='';
  $s_pre_address='';
  $s_status = 1;
  $s_password = '';
  $s_image = '';
  $sys_set_menus = '';
  $assign_complex = '';
  $button_text = "Save Information";
  $form_url = WEB_URL . "setting/staff_users.php";
  $image_emp = WEB_URL . 'img/no_image.jpg';
  $hval = 0;
  if(isset($_POST['s_name'])){
    if(isset($_POST['assign_complex']) && $_POST['assign_complex']) {
      $_POST['assign_complex'] = json_encode($_POST['assign_complex']);
    } else {
      $_POST['assign_complex'] = null;
    }

    if(isset($_POST['sys_set_menus']) && $_POST['sys_set_menus']) {
      $_POST['sys_set_menus'] = json_encode($_POST['sys_set_menus']);
    } else {
      $_POST['sys_set_menus'] = NULL;
    }
    
    if($_POST['hdnSpid'] == '0'){   
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Staff Users'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['add']) == 1) {      
          } else {
              redirectTo(WEB_URL . "dashboard.php?ad=acd");
          }
        } else {
            redirectTo(WEB_URL . "dashboard.php?ad=acd");
        }
      }

      $image_url = uploadImage();
   
  
    //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
      $sql="INSERT INTO `staff`(`user_id`,`asigned_role_id`,`role_id`,`s_name`,`s_email`,`s_contact`,`s_pre_address`,`s_status`,`s_password`,`assign_complex`,`s_image`,`access_menus`,`developer_property_code`) VALUES ('$user_id','$_SESSION[login_type]','$_POST[role_id]','$_POST[s_name]','$_POST[s_email]','$_POST[s_contact]','$_POST[s_pre_address]','$_POST[s_status]','$_POST[s_password]','$_POST[assign_complex]','$image_url','$_POST[sys_set_menus]','$_POST[developer_property_code]')";
     //  echo $sql;die();
      mysql_query($sql, $link);
      mysql_close($link);
        redirectTo(WEB_URL . 'setting/staff_users.php?m=add');
    } else{  
      $gw_pw_sql = (isset($_POST['s_password']) && gw_trim($_POST['s_password']) !== '') ? "s_password = '" . mysql_real_escape_string($_POST['s_password'], $link) . "'," : '';
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Staff Users'",$link);
        if($accs_row = mysql_fetch_array($accs_qry)){
          // print_r($accs_row);die();
          if(gw_num($accs_row['edit']) == 1) {      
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
      if($image_url) {
        $sql_update="UPDATE `staff` set access_menus = '".$_POST['sys_set_menus']."',  role_id = '".$_POST['role_id']."',s_name = '".$_POST['s_name']."',s_email = '".$_POST['s_email']."',s_contact = '".$_POST['s_contact']."',s_pre_address = '".$_POST['s_pre_address']."',s_status = '".$_POST['s_status']."',".$gw_pw_sql."assign_complex = '".$_POST['assign_complex']."',s_image = '".$image_url."' where staff_id= '" . (int)$_POST['hdnSpid'] . "'"; 
        mysql_query($sql_update, $link);
      } else {
        $sql_update="UPDATE `staff` set access_menus = '".$_POST['sys_set_menus']."', role_id = '".$_POST['role_id']."',s_name = '".$_POST['s_name']."',s_email = '".$_POST['s_email']."',s_contact = '".$_POST['s_contact']."',s_pre_address = '".$_POST['s_pre_address']."',s_status = '".$_POST['s_status']."',".$gw_pw_sql."assign_complex = '".$_POST['assign_complex']."' where staff_id= '" . (int)$_POST['hdnSpid'] . "'"; 
        mysql_query($sql_update, $link);
      }
        
      mysql_close($link);
        redirectTo(WEB_URL . 'setting/staff_users.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    }
  }
  
  if(isset($_GET['spid']) && $_GET['spid'] != ''){
    $result = mysql_query("SELECT * from staff a where a.staff_id= '" . (int)$_GET['spid'] . "'",$link);
    
    if($row = mysql_fetch_array($result)){
      $sys_set_menus = $row['access_menus'];
      $role_id = $row['role_id'];
      $s_name = $row['s_name'];
      $s_email = $row['s_email'];
      $s_contact = $row['s_contact'];
      $s_pre_address = $row['s_pre_address'];
      $s_status = $row['s_status'];
      $s_password = $row['s_password'];
      $assign_complex = $row['assign_complex'];
      if($assign_complex) {
        $assign_complex = json_decode($assign_complex, true);
      }
      
      if($row['s_image'] != ''){
        $image_emp = WEB_URL . 'img/upload/' . $row['s_image'];
        $img_track = $row['s_image'];
      }
      //$exbranch = explode(',',$row['bid']);
      
      
      
      //$bname = $row['branch_name'];
      $button_text = "Update Information";
      $form_url = WEB_URL . "setting/staff_users.php?spid=".$_GET['spid'];
      $hval = $row['staff_id'];
    }
      
  }
  function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        gw_substr($s,0,8) . '-' . 
        gw_substr($s,8,4) . '-' . 
        gw_substr($s,12,4). '-' . 
        gw_substr($s,16,4). '-' . 
        gw_substr($s,20); 
    return $guidText;
}
//for image upload
function uploadImage(){
  if((!empty($_FILES["uploaded_file"])) && (gw_num($_FILES['uploaded_file']['error']) == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
    if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
      $temp = gw_explode(".",$_FILES["uploaded_file"]["name"]);
      $newfilename = NewGuid() . '.' .gw_end($temp);
    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
    return $newfilename;
    }
    else{
      return '';
    }
  }
  return '';
}

/* ---- view (2026-12-17 redesign) ---- */

/* ---- list actions / messages ---- */
$delinfo = 'none';
$addinfo = 'none';
$msg = "";
if(isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0){
  if(gw_num($_SESSION['login_type']) != 5) {
    $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Staff Users'",$link);
    if($accs_row = mysql_fetch_array($accs_qry)){
      if(gw_num($accs_row['delete']) != 1) {
        header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      }
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  }
  $sqlx= "DELETE FROM staff WHERE staff_id=".(int)$_GET['delid'];
  mysql_query($sqlx,$link);
  $delinfo = 'block';
}
if(isset($_GET['m']) && $_GET['m'] == 'add'){ $addinfo = 'block'; $msg = "Staff member added successfully."; }
if(!empty($_SESSION['gw_staff_flash'])){
  $addinfo = 'block';
  $msg = gw_htmlspecialchars($_SESSION['gw_staff_flash'], ENT_QUOTES, 'UTF-8');
  unset($_SESSION['gw_staff_flash']);
}
if(isset($_GET['m']) && $_GET['m'] == 'up'){ $addinfo = 'block'; $msg = "Staff member updated successfully."; }

/* ---- staff rows ---- */
$result = mysql_query("SELECT * from staff a  order by a.staff_id DESC",$link);
if(gw_num($role_qu['role_id']) == 15){
  $result = mysql_query("SELECT * from staff a where a.user_id='$user_id' order by a.staff_id DESC",$link);
}
/* Developer / staff logins see their developer's whole team,
   including staff that were created by another staff member. */
require_once ROOT_PATH . 'gw_staff_access.php';
$gw_team_dev = gw_session_developer_id($link);
if(gw_num($_SESSION['login_type'])==1 || (gw_num($role_qu['role_id']) != 15 && gw_is_staff_session() && gw_num($gw_team_dev) > 0)){
  $gw_team_ids = gw_developer_staff_ids($link, $gw_team_dev);
  $gw_team_ids[] = 0;
  $developerProperty_code = mysql_real_escape_string(isset($_SESSION['developerProperty_code']) ? $_SESSION['developerProperty_code'] : '', $link);
  $gw_code_sql = gw_num($_SESSION['login_type'])==1 ? " AND a.developer_property_code = '$developerProperty_code'" : "";
  $result = mysql_query("SELECT * FROM staff a WHERE a.staff_id IN (" . gw_implode(',', gw_array_map('intval', $gw_team_ids)) . ")" . $gw_code_sql . " ORDER BY a.staff_id DESC",$link);
}
$gw_mod_counts = array();
$gw_mc = mysql_query("SELECT user_id, COUNT(*) c FROM staff_assign_modules GROUP BY user_id", $link);
while($gw_mc && ($gw_mr = mysql_fetch_assoc($gw_mc))) { $gw_mod_counts[(int)$gw_mr['user_id']] = (int)$gw_mr['c']; }
$gw_roles = array();
$gw_rr = mysql_query("SELECT role_id, role_name FROM roles", $link);
while($gw_rr && ($r = mysql_fetch_assoc($gw_rr))) { $gw_roles[(int)$r['role_id']] = gw_trim($r['role_name']); }

$gw_staff_rows = array();
$gw_stat_active = 0; $gw_stat_nomod = 0;
while($result && ($row = mysql_fetch_assoc($result))){
  $gw_staff_rows[] = $row;
  if((int)$row['s_status'] === 1) $gw_stat_active++;
  if(empty($gw_mod_counts[(int)$row['staff_id']])) $gw_stat_nomod++;
}
if(!function_exists('gwsu_h')){ function gwsu_h($v){ return gw_htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); } }
$gw_is_edit = (gw_num($hval) > 0);
$gw_open_modal = $gw_is_edit || isset($_GET['add']);
?>
<style type="text/css">
.gwsu *{box-sizing:border-box}
.gwsu-card{background:#fff;border:1px solid #e3e8f0;border-radius:14px;box-shadow:0 2px 10px rgba(16,38,84,.06);margin-bottom:18px}
.gwsu-head{display:flex;flex-wrap:wrap;align-items:center;gap:14px;padding:18px 20px;border-bottom:1px solid #edf1f7}
.gwsu-head h3{margin:0;font-size:18px;font-weight:700;color:#132a5c}
.gwsu-head p{margin:3px 0 0;font-size:12.5px;color:#6b7a90}
.gwsu-head .gwsu-grow{flex:1 1 260px}
.gwsu-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:18px}
.gwsu-stat{display:flex;align-items:center;gap:14px;padding:16px 18px;background:#fff;border:1px solid #e3e8f0;border-radius:14px;box-shadow:0 2px 10px rgba(16,38,84,.06)}
.gwsu-stat i{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:19px;background:#eef2fa;color:#1f3f86}
.gwsu-stat.ok i{background:#e8f7ef;color:#16794a}.gwsu-stat.warn i{background:#fff3e0;color:#b35c00}
.gwsu-stat b{display:block;font-size:24px;line-height:1.1;color:#132a5c}
.gwsu-stat span{font-size:12.5px;color:#6b7a90}
.gwsu .gwsu-btn{display:inline-flex!important;align-items:center;justify-content:center;gap:7px;height:38px;padding:0 16px!important;margin:0!important;border-radius:9px!important;border:1px solid #d6dde8!important;background:#fff!important;color:#1f3f86!important;font-size:13px!important;font-weight:600!important;line-height:1!important;cursor:pointer;text-decoration:none!important;white-space:nowrap;box-shadow:0 1px 2px rgba(16,38,84,.05)!important;transition:background-color .15s,border-color .15s,color .15s,box-shadow .15s}
.gwsu .gwsu-btn:hover,.gwsu .gwsu-btn:focus{background:#eef3ff!important;border-color:#8fa8de!important;color:#132a5c!important;outline:none}
.gwsu .gwsu-btn.primary{background:#1f3f86!important;border-color:#1f3f86!important;color:#fff!important}
.gwsu .gwsu-btn.primary:hover,.gwsu .gwsu-btn.primary:focus{background:#132a5c!important;border-color:#132a5c!important;color:#fff!important;box-shadow:0 4px 12px rgba(19,42,92,.28)!important}
.gwsu-body{padding:6px 20px 20px}
.gwsu-table{width:100%!important;border-collapse:separate!important;border-spacing:0}
.gwsu-table thead th{background:#132a5c!important;color:#fff!important;font-size:12px;text-transform:uppercase;letter-spacing:.4px;font-weight:600;padding:12px 14px!important;border:0!important;white-space:nowrap}
.gwsu-table thead th:first-child{border-radius:10px 0 0 0}.gwsu-table thead th:last-child{border-radius:0 10px 0 0}
.gwsu-table tbody td{padding:12px 14px!important;border:0!important;border-bottom:1px solid #edf1f7!important;vertical-align:middle!important;font-size:13px;color:#2b3a52;background:#fff}
.gwsu-table tbody tr:hover td{background:#f7f9fd}
.gwsu-person{display:flex;align-items:center;gap:12px;min-width:200px}
.gwsu-av{width:40px;height:40px;flex:0 0 40px;border-radius:50%;background:#1f3f86;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px;overflow:hidden}
.gwsu-av img{width:100%;height:100%;object-fit:cover}
.gwsu-person strong{display:block;color:#132a5c;font-size:14px}
.gwsu-chip{display:inline-flex;align-items:center;gap:4px;margin-top:3px;padding:2px 8px;border-radius:10px;font-size:11px;font-weight:600;text-decoration:none!important}
.gwsu-chip.ok{background:#e8f5ee;color:#16794a}
.gwsu-chip.warn{background:#fff3e0;color:#b35c00;border:1px solid #f5c98a}
.gwsu-role{display:inline-block;white-space:nowrap;padding:3px 10px;border-radius:20px;background:#eef2fa;color:#1f3f86;font-size:12px;font-weight:600}
.gwsu-status{display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600}
.gwsu-status.on{background:#e8f7ef;color:#16794a}.gwsu-status.off{background:#fdecea;color:#b23a26}
.gwsu-status:before{content:'';width:7px;height:7px;border-radius:50%;background:currentColor}
.gwsu-acts{display:flex;flex-wrap:wrap;gap:6px}
.gwsu .gwsu-act{display:inline-flex!important;align-items:center;gap:5px;height:30px;padding:0 10px!important;margin:0!important;border-radius:8px!important;border:1px solid #d6dde8!important;background:#fff!important;color:#1f3f86!important;font-size:12px!important;font-weight:600!important;text-decoration:none!important;white-space:nowrap;transition:background-color .15s,border-color .15s,color .15s}
.gwsu .gwsu-act:hover,.gwsu .gwsu-act:focus{background:#eef3ff!important;border-color:#8fa8de!important;color:#132a5c!important}
.gwsu .gwsu-act.mod{color:#16794a!important}.gwsu .gwsu-act.mod:hover{background:#e9f8f1!important;border-color:#7fd1ab!important;color:#16794a!important}
.gwsu .gwsu-act.rep{color:#b35c00!important}.gwsu .gwsu-act.rep:hover{background:#fff6e6!important;border-color:#f5c98a!important;color:#8a4700!important}
.gwsu .gwsu-act.del{color:#b23a26!important;width:30px;justify-content:center;padding:0!important}.gwsu .gwsu-act.del:hover{background:#fdf0ee!important;border-color:#eeb1a7!important;color:#b23a26!important}
.gwsu .gwsu-act.ico{width:30px;justify-content:center;padding:0!important}
.gwsu-alert{display:flex;gap:10px;align-items:flex-start;padding:12px 16px;border-radius:12px;margin-bottom:16px;font-size:13px}
.gwsu-alert.ok{background:#e9f8f1;border:1px solid #9edcbc;color:#16603d}
.gwsu-alert.del{background:#fdecea;border:1px solid #f3b4ab;color:#8a1f11}
.gwsu-alert .close{margin-left:auto;opacity:.6;background:none;border:0;font-size:16px;cursor:pointer;color:inherit}
.gwsu .dataTables_wrapper .dt-buttons{margin:14px 0 10px}
.gwsu .dataTables_wrapper .dataTables_filter{margin:14px 0 10px}
.gwsu .dataTables_wrapper .dataTables_filter input{height:36px;border:1px solid #d6dde8;border-radius:8px;padding:0 10px}
/* modal */
#gwStaffModal .modal-dialog{width:860px;max-width:calc(100% - 20px);margin:40px auto}
#gwStaffModal .modal-content{border:0;border-radius:16px;overflow:hidden;box-shadow:0 20px 60px rgba(16,38,84,.3)}
#gwStaffModal .gwsu-mhead{display:flex;align-items:center;gap:12px;padding:16px 20px;background:linear-gradient(135deg,#132a5c,#1f3f86);color:#fff}
#gwStaffModal .gwsu-mhead i.lead{width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;font-size:17px}
#gwStaffModal .gwsu-mhead h4{margin:0;font-size:17px;font-weight:700;color:#fff}
#gwStaffModal .gwsu-mhead small{display:block;font-size:12px;color:rgba(255,255,255,.8)}
#gwStaffModal .gwsu-x{margin-left:auto;width:34px;height:34px;border-radius:50%;border:0;background:rgba(255,255,255,.14);color:#fff;font-size:20px;line-height:1;cursor:pointer;transition:background .15s}
#gwStaffModal .gwsu-x:hover{background:rgba(255,255,255,.28)}
#gwStaffModal .gwsu-mbody{padding:20px;max-height:calc(100vh - 220px);overflow-y:auto}
#gwStaffModal .gwsu-sec{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#6b7a90;margin:0 0 12px;display:flex;align-items:center;gap:8px}
#gwStaffModal .gwsu-sec:after{content:'';flex:1;height:1px;background:#edf1f7}
#gwStaffModal .gwsu-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 18px;margin-bottom:20px}
#gwStaffModal .gwsu-f label{display:block;font-size:12.5px;font-weight:600;color:#33415c;margin-bottom:6px}
#gwStaffModal .gwsu-f label .req{color:#e0533d}
#gwStaffModal .gwsu-f .form-control{height:40px;border:1px solid #d6dde8;border-radius:9px;font-size:13.5px;box-shadow:none;padding:6px 12px}
#gwStaffModal .gwsu-f textarea.form-control{height:72px;resize:vertical}
#gwStaffModal .gwsu-f select[multiple].form-control{height:110px}
#gwStaffModal .gwsu-f .form-control:focus{border-color:#1f3f86;box-shadow:0 0 0 3px rgba(31,63,134,.12)}
#gwStaffModal .gwsu-f .form-control[readonly]{background:#f4f6fa}
#gwStaffModal .gwsu-hint{display:block;font-size:11.5px;color:#8a97ab;margin-top:5px}
#gwStaffModal .gwsu-full{grid-column:1/-1}
#gwStaffModal .gwsu-photo{display:flex;align-items:center;gap:16px}
#gwStaffModal .gwsu-photo img{width:76px;height:76px;border-radius:50%;object-fit:cover;border:3px solid #eef2fa;background:#f4f6fa}
#gwStaffModal .gwsu-photo input{display:none}
#gwStaffModal .gwsu-mfoot{display:flex;justify-content:flex-end;gap:10px;padding:14px 20px;border-top:1px solid #edf1f7;background:#f7f9fd}
#gwStaffModal .gwsu-err{display:none;margin-bottom:14px;padding:10px 12px;border-radius:9px;background:#fdecea;border:1px solid #f3b4ab;color:#8a1f11;font-size:13px}
@media (max-width:991px){.gwsu-stats{grid-template-columns:1fr 1fr 1fr;gap:10px}.gwsu-stat{padding:12px}.gwsu-stat i{width:36px;height:36px;font-size:16px}.gwsu-stat b{font-size:20px}}
@media (max-width:767px){
  .gwsu-stats{grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
  .gwsu-stat{flex-direction:column;align-items:flex-start;gap:6px;padding:10px 12px}
  .gwsu-stat i{width:30px;height:30px;font-size:14px;border-radius:8px}
  .gwsu-stat b{font-size:18px}.gwsu-stat span{font-size:11px;line-height:1.2;display:block}
  .gwsu .dataTables_wrapper .dt-buttons{display:flex;gap:6px;flex-wrap:nowrap}
  .gwsu .dataTables_wrapper .dt-buttons .dt-button{flex:1;margin:0!important;padding:8px 0!important;min-width:0}
  .gwsu .dataTables_wrapper .dataTables_filter,.gwsu .dataTables_wrapper .dataTables_filter label,.gwsu .dataTables_wrapper .dataTables_filter input{width:100%!important;margin-left:0!important}
  .gwsu-table thead{display:none}
  .gwsu-table,.gwsu-table tbody,.gwsu-table tr,.gwsu-table td{display:block;width:100%!important}
  .gwsu-table tbody td{width:auto!important;box-sizing:border-box!important;max-width:100%}
  .gwsu-table tbody tr{border:1px solid #e3e8f0;border-radius:12px;margin-bottom:12px;overflow:hidden;box-shadow:0 1px 6px rgba(16,38,84,.05)}
  .gwsu-table tbody td{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:9px 14px!important;text-align:right;word-break:break-word}
  .gwsu-table tbody td:before{content:attr(data-label);font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#8a97ab;text-align:left;flex:0 0 auto}
  .gwsu-table tbody td:first-child{background:#f7f9fd;text-align:left}
  .gwsu-table tbody td:first-child:before,.gwsu-table tbody td:last-child:before{display:none}
  .gwsu-table tbody td:last-child{border-bottom:0!important}
  .gwsu-acts{width:100%}.gwsu .gwsu-act{flex:1 1 auto;justify-content:center}
  .gwsu-head{padding:14px}.gwsu-head .gwsu-btn{width:100%}
  .gwsu-body{padding:4px 12px 14px}
  #gwStaffModal .modal-dialog{margin:10px auto}
  #gwStaffModal .gwsu-grid{grid-template-columns:1fr}
  #gwStaffModal .gwsu-mbody{max-height:calc(100vh - 170px);padding:16px}
  #gwStaffModal .gwsu-mfoot .gwsu-btn{flex:1}
}
</style>

<section class="content-header">
  <h1>Office Staff</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">Office Staff</li>
  </ol>
  <div class="topbackplusadd">
    <a class="btn btn-primary" title="Back" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php"><i class="fa fa-reply"></i></a>
  </div>
</section>

<section class="content gwsu">
  <?php if ($delinfo === 'block') { ?>
  <div class="gwsu-alert del"><i class="fa fa-trash-o"></i><div><b>Deleted.</b> The staff member was removed.</div><button type="button" class="close" onclick="this.parentNode.style.display='none'">&times;</button></div>
  <?php } ?>
  <?php if ($addinfo === 'block') { ?>
  <div class="gwsu-alert ok"><i class="fa fa-check-circle"></i><div><b>Success.</b> <?php echo $msg; ?></div><button type="button" class="close" onclick="this.parentNode.style.display='none'">&times;</button></div>
  <?php } ?>

  <div class="gwsu-stats">
    <div class="gwsu-stat"><i class="fa fa-users"></i><div><b><?php echo gw_count($gw_staff_rows); ?></b><span>Total staff</span></div></div>
    <div class="gwsu-stat ok"><i class="fa fa-check-circle"></i><div><b><?php echo $gw_stat_active; ?></b><span>Active</span></div></div>
    <div class="gwsu-stat warn"><i class="fa fa-exclamation-triangle"></i><div><b><?php echo $gw_stat_nomod; ?></b><span>No modules assigned</span></div></div>
  </div>

  <div class="gwsu-card">
    <div class="gwsu-head">
      <div class="gwsu-grow">
        <h3><i class="fa fa-users"></i> Staff Users</h3>
        <p>Manage office staff, their login, menus (Modules) and reports.</p>
      </div>
      <button type="button" class="gwsu-btn primary" id="gwsuAdd"><i class="fa fa-plus"></i> Add Staff</button>
    </div>
    <div class="gwsu-body">
      <table class="table gwsu-table" id="gwsuTable">
        <thead>
          <tr>
            <th>Staff</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Role</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($gw_staff_rows as $row) {
            $sid = (int)$row['staff_id'];
            $role_name = isset($gw_roles[(int)$row['role_id']]) ? $gw_roles[(int)$row['role_id']] : '';
            $mods = isset($gw_mod_counts[$sid]) ? $gw_mod_counts[$sid] : 0;
            $ini = '';
            foreach (preg_split('/\s+/', gw_trim($row['s_name'])) as $p) { if ($p !== '' && gw_strlen($ini) < 2) $ini .= strtoupper(gw_substr($p, 0, 1)); }
            $img = ($row['s_image'] != '' && file_exists(ROOT_PATH . 'img/upload/' . $row['s_image'])) ? WEB_URL . 'img/upload/' . $row['s_image'] : '';
          ?>
          <tr>
            <td data-order="<?php echo gwsu_h($row['s_name']); ?>">
              <div class="gwsu-person">
                <span class="gwsu-av"><?php if ($img) { ?><img src="<?php echo gwsu_h($img); ?>" alt=""><?php } else { echo gwsu_h($ini ? $ini : '?'); } ?></span>
                <div>
                  <strong><?php echo gwsu_h($row['s_name']); ?></strong>
                  <?php if (!$mods) { ?>
                    <a class="gwsu-chip warn" href="<?php echo WEB_URL;?>staff_assign_modules.php?spid=<?php echo $sid; ?>" title="This staff sees an empty side menu until modules are assigned"><i class="fa fa-exclamation-triangle"></i> No modules assigned</a>
                  <?php } else { ?>
                    <span class="gwsu-chip ok"><i class="fa fa-check"></i> <?php echo $mods; ?> modules</span>
                  <?php } ?>
                </div>
              </div>
            </td>
            <td data-label="Email"><?php echo gwsu_h($row['s_email']); ?></td>
            <td data-label="Contact"><?php echo gwsu_h($row['s_contact']); ?></td>
            <td data-label="Role"><?php if ($role_name !== '') { ?><span class="gwsu-role"><?php echo gwsu_h($role_name); ?></span><?php } else { echo '&mdash;'; } ?></td>
            <td data-label="Status"><?php if ((int)$row['s_status'] === 1) { ?><span class="gwsu-status on">Active</span><?php } else { ?><span class="gwsu-status off">Inactive</span><?php } ?></td>
            <td>
              <div class="gwsu-acts">
                <a class="gwsu-act ico" title="Edit" href="<?php echo WEB_URL;?>setting/staff_users.php?spid=<?php echo $sid; ?>"><i class="fa fa-pencil"></i></a>
                <a class="gwsu-act mod" href="<?php echo WEB_URL;?>staff_assign_modules.php?spid=<?php echo $sid; ?>"><i class="fa fa-th-large"></i> Modules</a>
                <a class="gwsu-act rep" href="<?php echo WEB_URL;?>staff_assign_report.php?spid=<?php echo $sid; ?>"><i class="fa fa-bar-chart-o"></i> Reports</a>
                <a class="gwsu-act" href="<?php echo WEB_URL;?>complaints/index.php?utype=staff&uid=<?php echo $sid; ?>"><i class="fa fa-comments"></i> Complaints</a>
                <a class="gwsu-act del" data-gw-own-confirm title="Delete" href="javascript:;" data-id="<?php echo $sid; ?>" data-name="<?php echo gwsu_h($row['s_name']); ?>"><i class="fa fa-trash-o"></i></a>
              </div>
            </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Add / Edit staff popup -->
<div class="modal fade gwsu" id="gwStaffModal" tabindex="-1" role="dialog" aria-labelledby="gwsuTitle">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="gwsuForm" onsubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data" novalidate>
        <div class="gwsu-mhead">
          <i class="fa <?php echo $gw_is_edit ? 'fa-pencil' : 'fa-user'; ?> lead"></i>
          <div>
            <h4 id="gwsuTitle"><?php echo $gw_is_edit ? 'Edit Staff' : 'Add New Staff'; ?></h4>
            <small><?php echo $gw_is_edit ? gwsu_h($s_name) . ' &middot; ' . gwsu_h($s_email) : 'Create a login for a new office staff member'; ?></small>
          </div>
          <button type="button" class="gwsu-x" data-dismiss="modal" aria-label="Close">&times;</button>
        </div>
        <div class="gwsu-mbody">
          <div class="gwsu-err" id="gwsuErr"></div>

          <div class="gwsu-sec">Personal details</div>
          <div class="gwsu-grid">
            <div class="gwsu-f"><label for="s_name">Full name <span class="req">*</span></label>
              <input type="text" name="s_name" id="s_name" value="<?php echo gwsu_h($s_name); ?>" class="form-control" placeholder="e.g. Sok Dara"></div>
            <div class="gwsu-f"><label for="s_contact">Contact no <span class="req">*</span></label>
              <input type="text" name="s_contact" id="s_contact" value="<?php echo gwsu_h($s_contact); ?>" class="form-control" placeholder="Phone number"></div>
            <div class="gwsu-f gwsu-full"><label for="s_pre_address">Address</label>
              <textarea name="s_pre_address" id="s_pre_address" class="form-control" placeholder="Address (optional)"><?php echo gwsu_h($s_pre_address); ?></textarea></div>
          </div>

          <div class="gwsu-sec">Login &amp; access</div>
          <div class="gwsu-grid">
            <div class="gwsu-f"><label for="s_email">Email (login) <span class="req">*</span></label>
              <input type="email" name="s_email" id="s_email" value="<?php echo gwsu_h($s_email); ?>" class="form-control" placeholder="name@company.com"></div>
            <div class="gwsu-f"><label for="s_password">Password <?php if (!$gw_is_edit) { ?><span class="req">*</span><?php } ?></label>
              <input type="password" name="s_password" id="s_password" value="" class="form-control" autocomplete="new-password" placeholder="<?php echo $gw_is_edit ? 'Leave blank to keep current password' : 'Create a password'; ?>">
              <?php if ($gw_is_edit) { ?><span class="gwsu-hint">Only fill this in to change the password.</span><?php } ?></div>
            <div class="gwsu-f"><label for="role_id">Role</label>
              <select class="form-control" name="role_id" id="role_id">
                <option value="0">Select role</option>
                <?php $not_roles = array(1,2,3,4,5);
                if(gw_num($role_qu['role_id']) == 15){ $not_roles = array(1,2,3,4,5,15); }
                $rol_result = mysql_query("SELECT * FROM roles WHERE role_id NOT IN (" . gw_implode(',', $not_roles) . ") AND role_name NOT LIKE 'Staff Permission - %' ORDER BY role_name",$link);
                while($rol_row = mysql_fetch_array($rol_result)){ ?>
                  <option value="<?php echo (int)$rol_row['role_id']; ?>"<?php echo (gw_eq($rol_row['role_id'] , $role_id)) ? ' selected' : ''; ?>><?php echo gwsu_h(gw_trim($rol_row['role_name'])); ?></option>
                <?php } ?>
              </select></div>
            <div class="gwsu-f"><label for="s_status">Status</label>
              <select class="form-control" name="s_status" id="s_status">
                <option <?php if(gw_num($s_status) == 1) { echo "selected"; } ?> value="1">Active (can log in)</option>
                <option <?php if(gw_num($s_status) == 2) { echo "selected"; } ?> value="2">Inactive (login blocked)</option>
              </select></div>
            <?php $gw_pcode = isset($_SESSION['developerProperty_code']) ? $_SESSION['developerProperty_code'] : ''; ?>
            <div class="gwsu-f"<?php echo $gw_pcode === '' ? ' style="display:none"' : ''; ?>><label for="developer_property_code">Property code</label>
              <input type="text" name="developer_property_code" id="developer_property_code" value="<?php echo gwsu_h(isset($_SESSION['developerProperty_code']) ? $_SESSION['developerProperty_code'] : ''); ?>" class="form-control" readonly></div>
            <div class="gwsu-f gj_mainten_staff_only" style="display:none;"><label for="assign_complex">Assign complex</label>
              <select class="form-control" name="assign_complex[]" id="assign_complex" multiple>
                <?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info order by bldid ASC",$link);
                while($row_cpomplex = mysql_fetch_array($result_complex)){
                  $sel = ($assign_complex && gw_in_array($row_cpomplex['bldid'], $assign_complex)) ? ' selected' : '';
                  echo '<option' . $sel . ' value="' . (int)$row_cpomplex['bldid'] . '">' . gwsu_h($row_cpomplex['name']) . '</option>';
                } ?>
              </select>
              <span class="gwsu-hint">Hold CTRL to choose more than one.</span></div>
          </div>

          <div class="gwsu-sec">Photo</div>
          <div class="gwsu-photo">
            <img src="<?php echo gwsu_h($image_emp); ?>" id="output" alt="">
            <div>
              <input type="hidden" name="img_exist" value="<?php echo gwsu_h(isset($img_track) ? $img_track : ''); ?>">
              <label class="gwsu-btn" style="margin:0!important"><i class="fa fa-upload"></i> Upload photo
                <input type="file" name="uploaded_file" accept="image/jpeg,image/png,image/gif" onchange="loadFile(event)"></label>
              <span class="gwsu-hint">JPG, PNG or GIF.</span>
            </div>
          </div>

            <?php if(gw_num($role_qu['role_id']) == 15){ ?>
         <section class="content contractnewclass gj_sys_set_mnu_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Set Privileges';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_sys_set_sec3 an_nmwcodeevg" id="gj_sys_set_sec3">
                          <div class="gj_tst_row">
                            <div class="col-md-12">
                              <div class="form-group  widh100">
                                <label for="sys_set_menus"><span style="color: red;">*</span>Menus :</label>
                                
                                <div class="anemayanz"> 
                                <?php  
                                  if(isset($all_menus) && gw_count($all_menus) != 0) {
                                    foreach ($all_menus as $key => $value) { 
                                      if ($sys_set_menus) { 
                                        $reps = json_decode($sys_set_menus, true);
                                        if(gw_in_array($value, $reps)) { ?>
                                          <span class="gj_sel_reps_span">
                                            <input type="checkbox" checked name="sys_set_menus[]" class="gj_sys_set_menus" value="<?php echo $value; ?>"> <?php echo $value; ?>
                                          </span>
                                        <?php } else { ?>
                                          <span class="gj_sel_reps_span">
                                            <input type="checkbox" name="sys_set_menus[]" class="gj_sys_set_menus" value="<?php echo $value; ?>"> <?php echo $value; ?>
                                          </span>
                                        <?php }
                                      } else { ?>
                                        <span class="gj_sel_reps_span">
                                          <input type="checkbox" name="sys_set_menus[]" class="gj_sys_set_menus" value="<?php echo $value; ?>"> <?php echo $value; ?>
                                        </span>
                                      <?php }
                                    }
                                  }
                                ?> 
                                </div>                                
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>
                
                
                
                
                
                
                
                 <?php
                $reps = json_decode($sys_set_menus, true);
                //die(json_encode($reps));
                if (gw_in_array("Report", $reps)){
                ?>
                <section class="content contractnewclass gj_sys_set_mnu_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Reports';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_sys_set_sec3 an_nmwcodeevg" id="gj_sys_set_sec3">
                          <div class="gj_tst_row">
                            <div class="col-md-12">
                              <div class="form-group  widh100">
                                <label for="sys_set_menus"><span style="color: red;">*</span>Menus :</label>
                                
                                <div class="anemayanz"> 
                                <?php  
                                  if(isset($report_menus) && gw_count($report_menus) != 0) {
                                    foreach ($report_menus as $key => $value) { 
                                      if ($sys_set_menus) { 
                                        $reps = json_decode($sys_set_menus, true);
                                        if(gw_in_array($value, $reps)) { ?>
                                          <span class="gj_sel_reps_span">
                                            <input type="checkbox" checked name="sys_set_menus[]" class="gj_sys_set_menus" value="<?php echo $value; ?>"> <?php echo $value; ?>
                                          </span>
                                        <?php } else { ?>
                                          <span class="gj_sel_reps_span">
                                            <input type="checkbox" name="sys_set_menus[]" class="gj_sys_set_menus" value="<?php echo $value; ?>"> <?php echo $value; ?>
                                          </span>
                                        <?php }
                                      } else { ?>
                                        <span class="gj_sel_reps_span">
                                          <input type="checkbox" name="sys_set_menus[]" class="gj_sys_set_menus" value="<?php echo $value; ?>"> <?php echo $value; ?>
                                        </span>
                                      <?php }
                                    }
                                  }
                                ?> 
                                </div>                                
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>
                
                <?php } ?>
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
        <?php } ?>
        </div>
        <div class="gwsu-mfoot">
          <button type="button" class="gwsu-btn" data-dismiss="modal">Cancel</button>
          <button type="submit" name="submit" value="1" class="gwsu-btn primary"><i class="fa fa-save"></i> <?php echo $gw_is_edit ? 'Update Staff' : 'Save Staff'; ?></button>
        </div>
        <input type="hidden" name="hdnSpid" value="<?php echo (int)$hval; ?>"/>
      </form>
    </div>
  </div>
</div>

<script type="text/javascript">
  var gwsuIsEdit = <?php echo $gw_is_edit ? 'true' : 'false'; ?>;
  function validateMe(){
    var err = [], f = function(id){ return $.trim($('#' + id).val() || ''); };
    if (!f('s_name')) err.push('Full name is required.');
    if (!f('s_contact')) err.push('Contact no is required.');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(f('s_email'))) err.push('Enter a valid email address.');
    if (!gwsuIsEdit && !f('s_password')) err.push('Password is required for a new staff member.');
    if (err.length) { $('#gwsuErr').html('<i class="fa fa-exclamation-circle"></i> ' + err.join('<br>')).show(); $('#gwStaffModal .gwsu-mbody').scrollTop(0); return false; }
    $('#gwsuErr').hide();
    return true;
  }
  function toggleComplex(){ if($('#role_id').val() == 12) { $('.gj_mainten_staff_only').slideDown(); } else { $('.gj_mainten_staff_only').slideUp(); } }
  $(function(){
    var $m = $('#gwStaffModal').appendTo('body');
    toggleComplex();
    $(document).on('change', '#role_id', toggleComplex);
    $('#gwsuAdd').on('click', function(){
      if (gwsuIsEdit) { window.location.href = '<?php echo WEB_URL; ?>setting/staff_users.php?add=1'; return; }
      $m.modal('show');
    });
    $m.on('hidden.bs.modal', function(){
      if (gwsuIsEdit || /[?&]add=1/.test(location.search)) { if (window.history && history.replaceState) history.replaceState(null, '', '<?php echo WEB_URL; ?>setting/staff_users.php'); }
      if (gwsuIsEdit) { window.location.href = '<?php echo WEB_URL; ?>setting/staff_users.php'; }
    });
    <?php if ($gw_open_modal) { ?>$m.modal('show');<?php } ?>

    $(document).on('click', '.gwsu-act.del', function(){
      var id = $(this).data('id'), name = $(this).data('name');
      var go = function(){ window.location = '<?php echo WEB_URL;?>setting/staff_users.php?delid=' + id; };
      if (window.gwConfirm) { gwConfirm({ title: 'Delete staff member?', subject: name, message: 'This removes the staff login. This cannot be undone.', ok: 'Delete', danger: true }, go); }
      else if (confirm('Delete ' + name + '?')) { go(); }
    });

    if ($.fn.DataTable) {
      $('#gwsuTable').DataTable({
        dom: 'Bfrtip',
        buttons: [
          { extend: 'csv',   exportOptions: { columns: [0,1,2,3,4] } },
          { extend: 'excel', exportOptions: { columns: [0,1,2,3,4] } },
          { extend: 'pdf',   exportOptions: { columns: [0,1,2,3,4] } },
          { extend: 'print', exportOptions: { columns: [0,1,2,3,4] } }
        ],
        order: [],
        columnDefs: [{ orderable: false, targets: [5] }],
        language: { search: '', searchPlaceholder: 'Search staff...' }
      });
    }
  });
</script>
<?php mysql_close($link); include('../footer.php'); ?>
