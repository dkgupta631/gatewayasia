<?php require_once __DIR__ . '/php_compat.php';
ob_start();
include('header.php');
//include('customfunctions.php');
// echo "<pre>";
// print_r($_SESSION);
// die();
error_reporting(0);

if(gw_num($_SESSION['login_type']) == 15){
   include('footer.php');
   //die(); 
}else{

/*if($_SESSION['login_type'] == '4' || $_SESSION['login_type'] == '2' ){
  header("Location: " . WEB_URL . "o_dashboard.php");
  die();
}elseif($_SESSION['login_type'] == '1' || $_SESSION['login_type'] == '3' || $_SESSION['login_type'] == '5'|| $_SESSION['login_type'] == '6'|| $_SESSION['login_type'] == '7'|| $_SESSION['login_type'] == '8'|| $_SESSION['login_type'] == '10'|| $_SESSION['login_type'] == '9'){*/


/*if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}*/
include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_admin_dashboard.php');

/* Per-request query cache for the Status / Occupancy views.
 * Those views ran the same read-only queries thousands of times per page
 * (once per day x per booking x per unit); identical SQL now runs once.
 * Rows are exactly what mysql_fetch_array() returns. Read-only use only. */
if (!function_exists('gw_dash_rows')) {
    function gw_dash_rows($sql, $link = null) {
        static $cache = array();
        // isset(), not array_key_exists(): on PHP 5.6 passing the static array
        // to a function copies it every call. Cached values are never null.
        if (!isset($cache[$sql])) {
            $result = $link ? mysql_query($sql, $link) : mysql_query($sql);
            $rows = array();
            if ($result) {
                while ($row = mysql_fetch_array($result)) $rows[] = $row;
                mysql_free_result($result);
            }
            $cache[$sql] = $rows;
        }
        return $cache[$sql];
    }
    function gw_dash_first($sql, $link = null) {
        $rows = gw_dash_rows($sql, $link);
        return $rows ? $rows[0] : false;
    }
}

if (isset($_GET['aid']) && isset($_GET['status'])) {
    $aid = intval($_GET['aid']);
    $status = intval($_GET['status']);

    $query = "UPDATE tbl_add_admin SET status = $status WHERE aid = $aid";
    $result = mysql_query($query);

    if (!$result) {
        die('Could not update data: ' . mysql_error());
    }

    // Optionally, you can redirect back to the dashboard without the parameters to avoid repeated updates on refresh
    header('Location: dashboard.php');
    exit;
}
/*count all sector for dashboard*/
if (isset($_GET['aid']) && isset($_GET['status'])) {
    $aid = intval($_GET['aid']);
    $status = intval($_GET['status']);

    $query = "UPDATE tbl_add_admin SET status = $status WHERE aid = $aid";
    $result = mysql_query($query);

    if (!$result) {
        die('Could not update data: ' . mysql_error());
    }

    // Optionally, you can redirect back to the dashboard without the parameters to avoid repeated updates on refresh
    header('Location: dashboard.php');
    exit;
}

$addinfo_accs = 'none';

if(isset($_GET['ad']) && $_GET['ad'] == 'acd'){
  $addinfo_accs = 'block';
  $msg = "Access Denied";
}

$form_url='';

$dashboard_building_ids = array();
if ((int)$_SESSION['login_type'] !== 5) {
    if (!empty($_SESSION['building_ids'])) {
        foreach ((array)$_SESSION['building_ids'] as $building_id) {
            if ((int)$building_id > 0) {
                $dashboard_building_ids[] = (int)$building_id;
            }
        }
    }

    if (empty($dashboard_building_ids)) {
        $dashboard_property_codes = isset($_SESSION['developer_property_codes']) ? (array)$_SESSION['developer_property_codes'] : array();
        if (!empty($_SESSION['developerProperty_code'])) {
            $dashboard_property_codes[] = $_SESSION['developerProperty_code'];
        }
        foreach ($dashboard_property_codes as $dashboard_property_code) {
            if (preg_match('/^PMS_DEV[0-9]+_([0-9]+)$/', $dashboard_property_code, $dashboard_property_match)) {
                $dashboard_building_ids[] = (int)$dashboard_property_match[1];
            }
        }
    }
    $dashboard_building_ids = gw_array_merge(
        $dashboard_building_ids,
        extract_building_ids_from_property_codes(extract_property_codes_from_session())
    );
    $dashboard_building_ids = gw_array_values(gw_array_unique($dashboard_building_ids));
    // Staff logins (login_type = their role id, above 5) carry no complexes in the session (2026-12-16):
    // use the staff member's assigned complexes, otherwise the complexes of the developer who created
    // them (staff.asigned_role_id 1 = created by developer staff.user_id; another role = created by the
    // staff member staff.user_id, so follow that chain up to the developer; 5 = super admin: all).
    if (empty($dashboard_building_ids) && (int)$_SESSION['login_type'] > 5 && !empty($_SESSION['objLogin']['user_id'])) {
        $staff_lookup_id = (int)$_SESSION['objLogin']['user_id'];
        $staff_seen = array();
        while (gw_num($staff_lookup_id) > 0 && !isset($staff_seen[$staff_lookup_id]) && gw_count($staff_seen) < 6) {
            $staff_seen[$staff_lookup_id] = true;
            $staff_lookup = mysql_query("SELECT user_id, asigned_role_id, assign_complex FROM staff WHERE staff_id = " . $staff_lookup_id . " LIMIT 1", $link);
            $staff_lookup_row = $staff_lookup ? mysql_fetch_assoc($staff_lookup) : false;
            if (!$staff_lookup_row) break;
            if (gw_count($staff_seen) === 1 && gw_trim((string)$staff_lookup_row['assign_complex']) !== '') {
                preg_match_all('/\d+/', $staff_lookup_row['assign_complex'], $staff_complex_ids);
                foreach ($staff_complex_ids[0] as $staff_complex_id) if ((int)$staff_complex_id > 0) $dashboard_building_ids[] = (int)$staff_complex_id;
                if ($dashboard_building_ids) break;
            }
            $staff_creator_role = (int)$staff_lookup_row['asigned_role_id'];
            $staff_creator_id = (int)$staff_lookup_row['user_id'];
            if ($staff_creator_role === 5) {
                $staff_all = mysql_query("SELECT bldid FROM tbl_add_building_info", $link);
                while ($staff_all && ($staff_all_row = mysql_fetch_row($staff_all))) $dashboard_building_ids[] = (int)$staff_all_row[0];
                break;
            }
            if ($staff_creator_role === 1) {
                $staff_dev_props = mysql_query("SELECT property_code FROM dev_properties WHERE developer_id = " . $staff_creator_id . " AND property_code REGEXP '^PMS_DEV[0-9]+_[0-9]+$'", $link);
                while ($staff_dev_props && ($staff_dev_prop = mysql_fetch_row($staff_dev_props))) {
                    if (preg_match('/^PMS_DEV' . $staff_creator_id . '_([0-9]+)$/', $staff_dev_prop[0], $staff_prop_match)) $dashboard_building_ids[] = (int)$staff_prop_match[1];
                }
                break;
            }
            $staff_lookup_id = $staff_creator_id; // created by another staff member
        }
        $dashboard_building_ids = gw_array_values(gw_array_unique($dashboard_building_ids));
    }
}
$dashboard_building_condition = (int)$_SESSION['login_type'] === 5
    ? '1=1'
    : (!empty($dashboard_building_ids) ? 'tbl_add_building_info.bldid IN (' . gw_implode(',', $dashboard_building_ids) . ')' : '1=0');
$allBuildings = array();
$dashboard_buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info WHERE " . $dashboard_building_condition . " ORDER BY name ASC", $link);
while ($dashboard_building = mysql_fetch_object($dashboard_buildings)) {
    $allBuildings[] = $dashboard_building;
}



$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'", $link);
/* Staff dashboards are not Developer Management.  Their selected modules are
   enforced by the generated individual permission role on each destination. */
$is_individual_staff_permission = !empty($_SESSION['staff_permission_role_id']);
if (gw_num($_SESSION['login_type']) != 5 && !$is_individual_staff_permission) {
    if ($accs_row = mysql_fetch_array($accs_qry)) {
        // print_r($accs_row);die();
        if (gw_num($accs_row['list']) == 1) {
        } else {
            if (!isset($_GET['ad']) || $_GET['ad'] != 'acd') {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                exit;
            }
        }
    } else {
        if (!isset($_GET['ad']) || $_GET['ad'] != 'acd') {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            exit;
        }
    }
}

if (empty($_SESSION['dashboard_developer_delete_token'])) {
    $_SESSION['dashboard_developer_delete_token'] = md5(uniqid(mt_rand(), true));
}

if (isset($_POST['action']) && $_POST['action'] === 'delete_developer') {
    $developer_id = isset($_POST['developer_id']) ? (int)$_POST['developer_id'] : 0;
    $delete_token = isset($_POST['delete_token']) ? $_POST['delete_token'] : '';

    if (gw_num($_SESSION['login_type']) != 5) {
        $delete_access_query = mysql_query("SELECT p.`delete` FROM privileges p JOIN modules m ON m.module_id = p.module WHERE p.user_type = '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'", $link);
        $delete_access = mysql_fetch_array($delete_access_query);

        if (!$delete_access || (int)$delete_access['delete'] !== 1) {
            header('Location: ' . WEB_URL . 'dashboard.php?ad=acd');
            exit;
        }
    }

    if (gw_num($developer_id) > 0 && $delete_token === $_SESSION['dashboard_developer_delete_token']) {
        $delete_query = "DELETE FROM tbl_add_admin WHERE aid = " . $developer_id;

        if (mysql_query($delete_query, $link) && mysql_affected_rows($link) === 1) {
            $_SESSION['dashboard_developer_delete_token'] = md5(uniqid(mt_rand(), true));
            $_SESSION['developer_delete_feedback'] = array(
                'type' => 'success',
                'message' => 'Developer deleted successfully.'
            );
            header('Location: ' . WEB_URL . 'dashboard.php', true, 303);
            exit;
        }
    }

    $_SESSION['developer_delete_feedback'] = array(
        'type' => 'error',
        'message' => 'The developer could not be deleted. Please try again.'
    );
    header('Location: ' . WEB_URL . 'dashboard.php', true, 303);
    exit;
}

$can_delete_developer = gw_num($_SESSION['login_type']) == 5 || (isset($accs_row['delete']) && (int)$accs_row['delete'] === 1);
$developer_delete_feedback = isset($_SESSION['developer_delete_feedback']) ? $_SESSION['developer_delete_feedback'] : null;
unset($_SESSION['developer_delete_feedback']);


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

 <!--dashboard count start-->
 <?php
        $resultDAS = mysql_query("SELECT *,a.added_date as p_addted_date from tbl_add_admin a  order by a.aid DESC", $link);
        $countrsd = 0;
        while ($rsd = mysql_fetch_array($resultDAS)) {
            $countrsd = gw_num($countrsd)+1;
        }
        
        
        $resultComplax = mysql_query("SELECT * FROM tbl_add_building_info ",$link);
        $totalRowsComplax = mysql_num_rows($resultComplax);
        
         $resultEvents =mysql_query('SELECT * FROM events WHERE status!="inactive"', $link);
         $totalRowsEvents = mysql_num_rows($resultEvents);
         
          $resultStaffs =mysql_query('SELECT * FROM staff', $link);
         $totalRowsStaffs = mysql_num_rows($resultStaffs);
         
         
      $string = isset($_SESSION['developerProperty_code']) ? $_SESSION['developerProperty_code'] : '';
      $propertyTitle='';
      $financialYearLabel = 'Not configured';
      if ((int)$_SESSION['login_type'] === 1) {
          $financial_year_result = mysql_query("SELECT year_label FROM financial_year_settings WHERE developer_id = " . (int)$_SESSION['objLogin']['user_id'] . " AND is_active = 1 ORDER BY financial_year_id DESC LIMIT 1", $link);
          if ($financial_year_result && ($financial_year_row = mysql_fetch_assoc($financial_year_result))) {
              $financialYearLabel = $financial_year_row['year_label'];
          }
      }
      $totalRowsSubDev=0;
      $totalRowsUnit=0;
      if (!empty($dashboard_building_ids)) {
          $dashboard_building_id_list = gw_implode(',', $dashboard_building_ids);
          $dashboard_property_titles = mysql_query("SELECT GROUP_CONCAT(name ORDER BY name SEPARATOR ', ') AS property_titles FROM tbl_add_building_info WHERE bldid IN (" . $dashboard_building_id_list . ")", $link);
          if ($dashboard_property_titles && ($dashboard_property_title_row = mysql_fetch_assoc($dashboard_property_titles))) {
              $propertyTitle = $dashboard_property_title_row['property_titles'];
          }
          $dashboard_subdivision_count = mysql_query("SELECT COUNT(*) AS total_subdivisions FROM tbl_building_floor WHERE building_id IN (" . $dashboard_building_id_list . ")", $link);
          if ($dashboard_subdivision_count && ($dashboard_subdivision_row = mysql_fetch_assoc($dashboard_subdivision_count))) {
              $totalRowsSubDev = (int)$dashboard_subdivision_row['total_subdivisions'];
          }
          $dashboard_unit_count = mysql_query("SELECT COUNT(*) AS total_units FROM tbl_add_unit WHERE building_id IN (" . $dashboard_building_id_list . ")", $link);
          if ($dashboard_unit_count && ($dashboard_unit_row = mysql_fetch_assoc($dashboard_unit_count))) {
              $totalRowsUnit = (int)$dashboard_unit_row['total_units'];
          }
      } else {
            $session_property_codes = extract_property_codes_from_session();
            $fallback_building_ids = extract_building_ids_from_property_codes($session_property_codes);
            if (!empty($fallback_building_ids)) {
                $fallback_building_id_list = gw_implode(',', $fallback_building_ids);
                $query = "SELECT * FROM tbl_add_building_info WHERE bldid IN (" . $fallback_building_id_list . ")";
                $resultPropertyTitleQ = mysql_query($query, $link);
                if ($resultPropertyTitleQ) {
                    $resultPropertyTitles = array();
                    $totalRowsSubDev = 0;
                    $totalRowsUnit = 0;
                    while ($resultPropertyTitle = mysql_fetch_assoc($resultPropertyTitleQ)) {
                        $resultPropertyTitles[] = $resultPropertyTitle['name'];
                    }
                    $propertyTitle = gw_implode(', ', $resultPropertyTitles);

                    $resultsubDevQ = "SELECT * FROM tbl_building_floor WHERE building_id IN (" . $fallback_building_id_list . ")";
                    $resultsubDevQResult = mysql_query($resultsubDevQ, $link);
                    if ($resultsubDevQResult) {
                        $totalRowsSubDev = mysql_num_rows($resultsubDevQResult);
                    }

                    $resultUnitQ = "SELECT * FROM tbl_add_unit WHERE building_id IN (" . $fallback_building_id_list . ")";
                    $resultUnitQResult = mysql_query($resultUnitQ, $link);
                    if ($resultUnitQResult) {
                        $totalRowsUnit = mysql_num_rows($resultUnitQResult);
                    }
                }
            }
      }


        

            // $row['branch_name'];
?>

 <!--dashboard count end-->
<!-- Content Header (Page header) -->
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
      <style type="text/css">
        .top-buffer {
            margin-top: 100px;
        }
        .bottom-buffer {
            margin-bottom: 50px;
        }

        .button {
            display: block;
            width: 85px;
            height: 20px;
            background: #4E9CAF;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            color: white;
            font-weight: bold;
        }


    .switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 18px;
    }

    .switch input { 
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      -webkit-transition: .4s;
      transition: .4s;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 15px;
      width: 15px;
      left: 4px;
      bottom: 2px;
      background-color: white;
      -webkit-transition: .4s;
      transition: .4s;
    }

    input:checked + .slider {
      background-color: #2196F3;
    }

    input:focus + .slider {
      box-shadow: 0 0 1px #2196F3;
    }

    input:checked + .slider:before {
      -webkit-transform: translateX(26px);
      -ms-transform: translateX(26px);
      transform: translateX(26px);
    }

    /* Rounded sliders */
    .slider.round {
      border-radius: 34px;
    }

    .slider.round:before {
      border-radius: 50%;
    }

    .sr_head_item{
      margin-top: 50px;
    }
    .dashboard-back-btn-bx{
    width: 70px;
    height: 40px;
    padding:2px;
    display: flex;
    justify-content: center;
    align-items: center;

}
.dashboard-back-btn-bx a{
    width: 55%;
    height: 100% !important;
    border-radius: 50%;
    background-color: #cb4d4d;
    color: #fff;
    text-decoration: none;
    display: flex;
    justify-content: center;
    align-items: center;

}
.input-main{
padding: 10px 15px;
border-radius: 5px;
background-color: #fff;
box-shadow: rgba(0, 0, 0, 0.16) 0px 1px 4px;
border-radius:10px !important;
border-color:transparent;


}
.dash-inp-bx input{
    border-radius: unset;
}
.dash-inp-bx label{
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #fff;
}
.dash-upload-img-bx{
    height: 210px;
    width: 170px;
    background: #fff;
    padding: 5px;
}
.dash-upload-img-bx img{
    width: 100%;
    height: 80%;
    object-fit: cover;
}
#file-input {
    display: none;
  }

  #file-input-label {
    background:#375d6e;
  border-radius: 6px;
  border: none;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  font-size: 100%;
  height: 37px;
  line-height: 1.15;
  margin: 8px 0 0;
  outline: none;
  overflow: hidden;
  padding: 0 25px;
  text-align: center;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 100%;
  }
  .dash-upload-btn-bx{
    /* width: 200px; */
    display: flex;
    gap: 10px;
    margin-top: 20px;
    flex-wrap: wrap;
  }
  .dash-upload-btn-bx-btn{
    border: none !important;
    outline: none !important;
    padding:8px 15px !important;
    background: rgb(62 97 140) !important;
    color: #fff !important;
    border-radius: 2px !important;
    font-weight: 600 !important;
  } 
  .tble-cstm tr th{
    background-color: rgb(62 97 140)  !important;
    color: #fff !important;
    border: 1px solid #a5a5a5;
    font-size:16px !important;
    /*min-width:200px;*/
    
  }
  .table-header{
    width: 100%;
    height: 100px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 2px solid rgb(62 97 140);
    background-color: rgb(62 97 140));
    margin-bottom: 10px;
    padding: 10px;
    border-radius: 10px;
  }
  .table-btn-grp button{
    border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #fff;
    color: rgb(50, 85, 128);
    font-weight: 600;
    border-radius: 5px;
    margin-left: 10px;
  }
  .table-search{
    display: flex;
    justify-content: center;
    align-items: center;
    
  }
  .table-search input{
    border-radius: 20px;
  }
  .table-search label{
    font-size: 13px ;
    font-weight: 700;
    margin-right:10px;
    color: #fff;
  }
  .bdr-0{
      border:none !important;
  }
  .rw-dsh-upld{
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap:wrap;
      gap:10px;
      padding:20px;
  }
  .widget-bx{
  width: 100%;
  min-height: 60px;
  /*margin: 10px;*/
  border-radius: 10px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding:10px 20px;
}
.widget-bx h3{
  font-size: 18px;
  color: #fff;
  font-weight: 600;
  letter-spacing:0.5px;
  text-transform:uppercase;
}
.widget-bx p{
  color: #fff;
  font-size: 25px;
    font-weight: 600;
    margin:0;

}
.tb-btn{
    height:30px !important;
    display:flex !important;
    justify-content:center;
    align-items:center;
}
.tfoot th{
    background-color:#364978;
    color:#fff;
    
}
.dt-none .dt-buttons{
    display:none !important;
}
.dt-none .dataTables_filter label{
   color:#222 !important;
   margin-bottom:20px;
}
.dt-none .dataTables_info{
   color:#222 !important;
}
.dt-none .dataTables_paginate .paginate_button:hover{
  background:unset !important;
  background-color:unset !important;
  
}
.dt-none .dataTables_paginate .paginate_button{
 border:1px solid #ccc !important;
 padding:0 !important;
 margin-right:13px;
}
.dt-none .pagination li a{
background: transparent !important;
 color:#222 !important;
 border-color: #222 !important;
}
.bdr-table{
    width:100%;
}
.bdr-table tr th{
  
    padding:10px !important;
}
.bdr-table tr {
    background-color:transparent !important;
    
}
.bdr-table tr td{
    background-color:transparent !important;
    color:#000 !important;
    padding:8px 10px !important;
     border:1px solid #2222221a !important;
}
.bdr-np-table tr th{
    border-right:1px solid #f4f4f4 !important;
}
.bdr-np-table tr {
    background-color:transparent !important;
    
}
.bdr-np-table tr td{
     border:1px solid #f4f4f4 !important;
}
.bdr-table tr td a,.td-dash-btn{
    padding:0px 7px !important;
    font-size:13px !important;
    margin-bottom:0 !important;
    border:0 !important;
    height:30px !important;
    
}
/*.bdr-table tr td form{*/
/*    margin:0 !important;*/
/*}*/
  
.toggle-btn[type="checkbox"] {
  position: relative;
  width: 38px;
  height: 18px;
  -webkit-appearance: none;
  appearance: none;
  background: #c8c5c5;
  outline: none;
  border-radius: 2rem;
  cursor: pointer;
  border: none;
  border:1px solid #ccc;
  margin-bottom:13px;
  margin-right:5px;
  
  /* box-shadow: inset 0 0 5px rgb(0 0 0 / 50%); */
}
.toggle-btn:focus{
  /*border: none !important;*/
  outline: none !important;
}

.toggle-btn[type="checkbox"]::before {
  content: "";
  width: 18px;
  height: 17px;
  border-radius: 50%;
  background: #fff;
  /*border: 1px solid #222;*/
  position: absolute;
  top: 0;
  left: 0;
  transition: 0.5s;
}

.toggle-btn[type="checkbox"]:checked::before {
  transform: translateX(100%);
  background: #fff;
}

.toggle-btn[type="checkbox"]:checked {
  background: #f39c12;
}
.add-dev{
     padding:7px 15px;
     background:#364978; 
     font-size:13px;
     font-weight:600;
     border-radius:5px; 
     width:210px;
     height:47px;
     display:flex;
     align-items:center;
     justify-content:center;
     transition: 0.5s;
     text-decoration:none;
     color:#fff;
}
.add-dev:hover{
    border-radius:40px;
    color:#fff;
}
.tble-c tr td{
    color:#222 !important;
    
}
  

.dt-none .dataTables_wrapper .dt-responsive{
    
}
@media screen and (max-width:991px){
    .header-time-d-none{
        display:none !important;
    }
    .m-left-0{
        margin-left:0 !important;
    }
    .dt-none .dataTables_wrapper .dataTables_filter {

    display: flex;
    justify-content: end;
}
.widget-bx{
    margin-top:10px;
}
td .btn {
  
    width: 100%;
    margin-top: 3px;
}
.margin-botom-30{
    margin-bottom:30px !important;
}
    .dataTables_wrapper .dataTables_paginate {
    
        justify-content: end;
        display: flex;
    
}
.dt-none .dataTables_info{
    text-align:end;
}
.headcom select{
    margin-bottom:0 !important;
    margin-top:10px;
}
.witoutheight #searchfilterform a{
    margin-top:10px;
}
.col-lg-6.bottomset p{
    width:100%;
    display:flex;
    align-items:center;
    justify-content:flex-start;
    gap:15px;
}
.contentstyledash p {
    margin-top: 5px;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 15px;
}
table.dataTable.dtr-inline.collapsed > tbody > tr > td:first-child:before, table.dataTable.dtr-inline.collapsed > tbody > tr > th:first-child:before {
    top: -3px;
    left: -2px;}
    
    .gj_det_sv_color.text-center.gjadjzz{
        padding:20px 5px !important;
    }
}

    </style>
 





<!--<section>-->
    
<!--        <section class="content-header">-->
      
<!--        <ol class="breadcrumb">-->
<!--            <li><a href="<?php echo WEB_URL ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>-->
<!--            <li class="active"><a href="<?php echo WEB_URL ?>setting/setting.php">Settings</a></li>-->
<!--            <li class="active">Developer Setup</li>-->
<!--        </ol>-->
       
<!--    </section>-->
    <!-- Main content -->
    
   
    <section class="content" style="padding:0; min-height:unset;">
         <a class="btn btn-primary back-primary"  title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php"
               data-original-title="Back"><i class="fa fa-reply"></i></a>
    <!-- Full Width boxes (Stat box) -->
    <div class="container-fluid " style="display: flex;flex-direction: column;justify-content: center; align-items:center; padding:0 15px">
        
     <?php


          if(gw_num($_SESSION['login_type'])==1)
          {
     ?>
     
     
         <div class="row " style="width:100%;">
             <center>
        <div class="col-12" style="padding:0 15px">
            <div class="row" >
                
                <!-- Username -->
<div class="col-lg-4" style="margin-bottom:10px;">
    <div class="dashboard-card user-card ds-card-cs">
        <div class="card-icon">
            <i class="fas fa-user"></i>
        </div>
        <div>
            <h3>UserName</h3>
            <p><?php echo $_SESSION['objLogin']['email']; ?></p>
        </div>
    </div>
</div>

<!-- Property Code -->
<div class="col-lg-4" style="margin-bottom:10px;">
    <div class="dashboard-card code-card ds-card-cs">
        <div class="card-icon">
            <i class="fas fa-barcode"></i>
        </div>
        <div>
            <h3>Property Code</h3>
            <p >
                <?php
                $developer_property_codes = isset($_SESSION['developer_property_codes']) ? (array)$_SESSION['developer_property_codes'] : array();
                if (!empty($developer_property_codes)) {
                    echo gw_htmlspecialchars(gw_implode(', ', $developer_property_codes), ENT_QUOTES, 'UTF-8');
                } elseif (!empty($_SESSION['developerProperty_code'])) {
                    echo gw_htmlspecialchars($_SESSION['developerProperty_code'], ENT_QUOTES, 'UTF-8');
                } else {
                    echo 'No property code selected';
                }
?>

            </p>
        </div>
    </div>
</div>

<!-- Financial Year -->
<div class="col-lg-4" style="margin-bottom:10px;">
    <div class="dashboard-card finance-card ds-card-cs">
        <div class="card-icon">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <div>
            <h3>Financial Year</h3>
            <p><?php echo gw_htmlspecialchars($financialYearLabel, ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </div>
</div>

<!-- Property Title -->
<div class="col-lg-4" style="margin-bottom:10px;">
    <div class="dashboard-card property-card ds-card-cs">
        <div class="card-icon">
            <i class="fas fa-building"></i>
        </div>
        <div>
            <h3>Property Title</h3>
            <p><?php echo $propertyTitle; ?></p>
        </div>
    </div>
</div>

<!-- Total Sub Division -->
<div class="col-lg-4" style="margin-bottom:10px;">
    <div class="dashboard-card subdivision-card ds-card-cs">
        <div class="card-icon">
            <i class="fas fa-layer-group"></i>
        </div>
        <div>
            <h3>Total Sub Division</h3>
            <p><?php echo $totalRowsSubDev;?></p>
        </div>
    </div>
</div>

<!-- Total Active Units -->
<div class="col-lg-4" style="margin-bottom:10px;">
    <div class="dashboard-card units-card ds-card-cs">
        <div class="card-icon">
            <i class="fas fa-home"></i>
        </div>
        <div>
            <h3>Total Active Units</h3>
            <p><?php echo $totalRowsUnit;?></p>
        </div>
    </div>
</div>
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
             
                <!--<div class="col-lg-4">-->
                <!--    <div class="widget-bx"  style="background:#364978; padding:9px;">-->
                <!--        <div style="width:100%; height:100%; border:2px solid #fff; border-radius:10px; display:flex; justify-content:center; align-items:center; flex-direction:column;">-->
                <!--            <h4 style="color:white;  font-size:20px; font-weight:600;">Password</h4>-->
                <!-- <p style="color:white; font-size:15px"><?php echo $_SESSION['objLogin']['password']; ?></p>-->
                <!--        </div>-->
           
                <!--</div>-->
                <!--</div>-->
                
               
            </div>
            
            <!--<div class="row" style="display:flex; justify-content:center; align-items:center;">-->
               
            <!--</div>-->
            
            
      
          
          
          
          
          
         
          
          
        </div>
        </center>
    
      </div>
      
        
     
     
     <?php
     
          }else if(gw_num($_SESSION['login_type'])==5){
             
        
     ?>
     <?php if(gw_num($_SESSION['objLogin']['subadmin'])==0){ ?>
      <div class="row" style="width:100%;;">
          <div class="  dt-none " style="padding:0;" >
              <div class="row">
                 <div class="col-lg-4">
    <div class="dashboard-card developers-card">
        <div class="card-icon">
            <i class="fas fa-users"></i>
            <!-- Bootstrap Icons: <i class="bi bi-people-fill"></i> -->
        </div>

       <div> <h3>Registered Developers</h3>
        <p><?php echo $countrsd; ?></p></div>
    </div>
</div>

<div class="col-lg-4">
    <div class="dashboard-card properties-card">
        <div class="card-icon">
            <i class="fas fa-building"></i>
            <!-- Bootstrap Icons: <i class="bi bi-buildings-fill"></i> -->
        </div>

       <div>
            <h3>Properties Listed</h3>
        <p><?php echo $totalRowsComplax; ?></p>
       </div>
    </div>
</div>
       
        <div class="col-lg-4">
            <div style="width:100%; display:flex; align-items:center; justify-content:flex-end; height:60px;">
                                        <a href="/developers/addDeveloper.php" class="add-dev">Add Developer</a>
                                   </div>
            
        </div>
        <!--<div class="col-lg-4">-->
        <!--  <div class="widget-bx" style="background:#364978;">-->
        <!--    <h3>Staff Registered</h3>-->
        <!--    <p><?php echo $totalRowsStaffs;?></p>-->
        <!--  </div>-->
        <!--</div>-->
        <!--<div class="col-lg-4">-->
        <!--  <div class="widget-bx" style="background:#cb4d4d;">-->
        <!--    <h3>Total Reports</h3>-->
        <!--    <p>23</p>-->
        <!--  </div>-->
        <!--</div>-->
        <!--<div class="col-lg-4">-->
        <!--  <div class="widget-bx" style="background:#364978;">-->
        <!--    <h3>Events</h3>-->
        <!--    <p><?php echo $totalRowsEvents;?></p>-->
        <!--  </div>-->
        <!--</div>-->
        <!--<div class="col-lg-4">-->
        <!--  <div class="widget-bx" style="background:#cb4d4d;">-->
        <!--    <h3>Notifications <i class="fa fa-bell"></i></h3>-->
        <!--    <p>0</p></div>-->
        <!--</div>-->
                  
              </div>
          </div>
        
      </div>
      <?php } ?>
       <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title">Developer Setup Form1</h3>
                </div>
              

               
            </div>
            <!-- /.box -->
        </div>
    </div>
      
      <div class="row" style="width:100%;">
                        <div class="col-xs-12" style="padding:0;">

                           
                            <div class=" box-info ">
                                <div class="box-header">
                                    <h3 class="box-title">Developer List</h3>
                                </div>
                                <!-- /.box-header -->
                                <?php if ($developer_delete_feedback) { ?>
                                    <div class="alert <?php echo $developer_delete_feedback['type'] === 'success' ? 'alert-success' : 'alert-danger'; ?> alert-dismissable" style="margin: 10px 15px 0;">
                                        <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
                                        <?php echo gw_htmlspecialchars($developer_delete_feedback['message'], ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                <?php } ?>
                                
                                <div class="box-body input-main dt-none" style=" border-radius:10px !important; padding-top:0;">
                                   <!--<div style="width:100%; display:flex; align-items:center; justify-content:flex-start;">-->
                                   <!--     <a href="https://epenhasia.com/developers/addDeveloper.php" style=" padding:7px 15px; background:#fff; font-size:13px; font-weight:600; border-radius:5px;">Add Developer</a>-->
                                   <!--</div>-->
                                    
                                    <table class=" sakotable table-borderless  dt-responsive  bdr-table tble-cstm" >
                                        <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact</th>
                                            <th style="display:none">Active Units  Per Complex</th>
                                            <th class="text-center">Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            
                                        <?php
                                        
                                        if(isset($_SESSION['objLogin']['subadmin']) && $_SESSION['objLogin']['subadmin']){
                                            
                                            $subadmin_id = $_SESSION['objLogin']['user_id'];
                                            
                                            $result = mysql_query("SELECT a.*, a.added_date as p_added_date FROM tbl_add_admin a JOIN dev_subadmins ds ON a.aid = ds.developer_id
                                                    WHERE ds.subadmin_id = '$subadmin_id' ORDER BY a.aid DESC",$link);
                                                  
                                            
                                        }else{ 
                                            $result = mysql_query("SELECT *,a.added_date as p_addted_date from tbl_add_admin a  order by a.aid DESC", $link);
                                        }
                                       
                                        while ($row = mysql_fetch_array($result)) {
                                            
                                            $phpdate = gw_strtotime($row['p_addted_date']);
                                            $date = gw_date('d/m/Y H:i:s', $phpdate);
                                            $vbranch = gw_explode(',', $row['branch_id']);
                                            
                                            $newStatus = gw_num($row['status']) == 1 ? 0 : 1;
                                             $aClass = gw_num($row['status']) == 1 ? 'btn-success' : 'btn-danger';
                                             $aLbl = gw_num($row['status']) == 1 ? 'Enabled' : 'Disabled';
                                            ?>
                                            
                                             
                                            <tr>
                                                <td><?php 
                                                
                                                echo $row['name']; ?></td>
                                                <td><?php echo $row['email']; ?></td>
                                                <td><?php //echo $row['email'];
                                                    ?></td>
                                                <td style="display:none"><?php echo $row['applicable_unit']; ?></td>
                                                <td > 
                                                <div class="action-btns">
                                                     <!--<input type="checkbox" data-id="<?php echo $row['aid']; ?>" class="toggle-btn" <?php echo (gw_num($row['status']) == 1) ? 'checked' : ''; ?>>-->
                                                    <a href="dashboard.php?aid=<?php echo $row['aid']; ?>&status=<?php echo $newStatus; ?>" class="btn <?php echo $aClass; ?> tb-btn" ><?php echo $aLbl; ?></a>

                                                 <a class="btn btn-success tb-btn" data-toggle="tooltip" href="javascript:;"
                                                       onclick="$('#employee_view_dashboard_<?php echo $row['aid']; ?>').modal('show');"
                                                       data-original-title="View">View</a>
                                                  <div id="employee_view_dashboard_<?php echo $row['aid']; ?>"
                                                         class="modal fade" tabindex="-1" role="dialog"
                                                         aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg  modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header orange_header">
                                                                    <button aria-label="Close" data-dismiss="modal"
                                                                            class="close" type="button"><span
                                                                                aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                                                                    <h3 class="modal-title">View</h3>
                                                                </div>
                                                              
                                                                <div class="modal-body">
                                                                    
                                                                           <table class="table sakotable_x_gj table-bordered table-striped dt-responsive tble-cstm tble-c ">
                                                                                <tbody>


                                                                                <tr>
                                                                                    <td><b>Username:</b></td>
                                                                                    <td style="text-align:right">  <?php echo $row['name']; ?> </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><b>Password:</b></td>
                                                                                    <td style="text-align:right">    <?php echo $row['password']; ?> </td>
                                                                                </tr>
                                                                               
                                                                                 <tr>
                                                                                    <td><b>Property Code:</b></td>
                                                                                    <td style="text-align:right">
                                                                                    <?php
                                                                                   $getPropertyCodeQuery = "SELECT * FROM dev_properties WHERE developer_id = '" . $row['aid'] . "'";
                                                                                    $storeCode ='';
                                                                                    $getPropertyCodeData = mysql_query($getPropertyCodeQuery,$link);
                                                                                
                                                                                    if ($getPropertyCodeData) {
                                                                                        $icode = 0;
                                                                                        while ($rowp = mysql_fetch_assoc($getPropertyCodeData)) {
                                                                                           
                                                                                             
                                                                                            if (gw_num($icode) > 0) {
                                                                                                echo ', ';
                                                                                            }
                                                                                           // echo $rowp['property_code'];
                                                                                            $storeCode = $rowp['property_code'];
                                                                                            echo $storeCode;
                                                                                            $icode++;
                                                                                        }
                                                                                    } else {
                                                                                        echo "No data found.";
                                                                                    }
                                                                                    ?>
                                                                                </td>

                                                                                </tr>
                                                                                </tbody>
                                                                            </table>
                                                      
                                                                </div>
                                                                <!-- /.modal-content -->
                                                            </div>
                                                        </div>
                            
                                                   </div>  
                                                   <a class="btn btn-primary tb-btn" data-toggle="tooltip"
                                                       href="<?php echo WEB_URL; ?>developers/editDeveloper.php?spid=<?php echo $row['aid']; ?>"
                                                       data-original-title="Edit" style="background :#5d7fd2 !important;"><i class="fa fa-pencil"></i></a>
                                                    <?php if ($can_delete_developer) { ?>
                                                        <form action="<?php echo WEB_URL; ?>dashboard.php" method="post" style="display:inline; margin:0;" onsubmit="return confirm('Delete this developer? This cannot be undone.');">
                                                            <input type="hidden" name="action" value="delete_developer" />
                                                            <input type="hidden" name="developer_id" value="<?php echo (int)$row['aid']; ?>" />
                                                            <input type="hidden" name="delete_token" value="<?php echo gw_htmlspecialchars($_SESSION['dashboard_developer_delete_token'], ENT_QUOTES, 'UTF-8'); ?>" />
                                                            <button type="submit" class="btn btn-danger tb-btn" data-toggle="tooltip" data-original-title="Delete"><i class="fa fa-trash"></i></button>
                                                        </form>
                                                    <?php } ?>
                                 
                                             
                                                                
                                                    <a target="_blank" class="btn btn-primary tb-btn" data-toggle="tooltip" style="background :#5d7fd2 !important;"
                                                       href="<?php echo WEB_URL; ?>developer_assign_report.php?id=<?php echo $row['aid']; ?>">Reports</a> 
                                                       
                                                       <form action="<?php echo  WEB_URL . "login.php"; ?>"  method="post" style="margin-bottom:0;">
                                                         <input type="hidden" name="developerLogintoSuperadmin" value="yes"/>
                                                          <?php if(gw_num($_SESSION['objLogin']['subadmin'])==1) { ?>
                                                         <input type="hidden" name="developerLogintoSubadmin" value="yes"/>
                                                         <?php } ?>
                                                         <input type="hidden" name="username" id="username" class="form-control"  value ="<?php echo $row['email']; ?>"placeholder="" />
                                                         <input type="hidden" name="password" id="password" class="form-control" value ="<?php echo $row['password']; ?>"  placeholder="Enter Your Password" />
                                                         <input type="hidden" name="ddlLoginType" value="1"/>
                                                         <input type="hidden" name="view_all_developer_complexes" value="1"/>
                                                         <button type="submit" class="btn btn-success td-dash-btn"  >View Dashboard</button>
                                                    </form>
                                                        
                                                    
                                                       
                                                     <a target="_blank"  class="btn btn-warning tb-btn"  data-toggle="tooltip" href="<?php echo WEB_URL; ?>developer_assign_modules.php?id=<?php echo $row['aid']; ?>"
                                                      
                                                       data-original-title="Modules" style="margin-bottom:0 !important;">Modules</a>
                                                     <a  class="btn btn-warning tb-btn" data-original-title="Modules" href="javascript:;" onclick="$('#view_sub_admin_<?php echo $row['aid']; ?>').modal('show');" style="margin-bottom:0 !important;">View Sub Admin</a>
                                                     <div id="view_sub_admin_<?php echo $row['aid']; ?>" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header orange_header">
                                <button aria-label="Close" data-dismiss="modal" class="close" type="button"><span aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                                <h3 class="modal-title">Sub Admin Details</h3>
                            </div>
                            <div class="modal-body">
                                <table class="table sakotable_x_gj table-bordered table-striped dt-responsive tble-cstm tble-c bdr-np-table">
                                    <tbody>
                                        <tr>
                                            <th>Sub Admin Name</th>
                                            <th>Email</th>
                                            <th>Contact No</th>
                                            <th>Address</th>
                                        </tr>
                                        <?php
                                        $getSubAdminQuery = "SELECT sa.name, sa.email, sa.contactno, sa.address FROM tbl_sub_admin sa INNER JOIN dev_subadmins ds ON sa.said = ds.subadmin_id WHERE ds.developer_id = '" . $row['aid'] . "'";
                                        $getSubAdminData = mysql_query($getSubAdminQuery, $link);

                                        if ($getSubAdminData) {
                                            while ($subadminRow = mysql_fetch_assoc($getSubAdminData)) {
                                                echo "<tr>";
                                                echo "<td>" . $subadminRow['name'] . "</td>";
                                                echo "<td>" . $subadminRow['email'] . "</td>";
                                                echo "<td>" . $subadminRow['contactno'] . "</td>";
                                                echo "<td>" . $subadminRow['address'] . "</td>";
                                                echo "</tr>";
                                            }
                                        } else {
                                            echo "<tr><td colspan='4'>No Sub Admins found.</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                                                       <div id="employee_DB_setting_<?php echo $row['aid']; ?>"
                                                         class="modal fade" tabindex="-1" role="dialog"
                                                         aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg  modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header orange_header">
                                                                    <button aria-label="Close" data-dismiss="modal"
                                                                            class="close" type="button"><span
                                                                                aria-hidden="true"><i class="fa fa-times-circle"></i></span></button>
                                                                    <h3 class="modal-title">DB Settings</h3>
                                                                </div>
                                                              
                                                                <div class="modal-body">
                                                                   <center>
                                                                    <form  action="<?php echo  WEB_URL . "developer_db_settings.php"; ?>" method="post">
                                                                              <input type="hidden" name="developer_id" value="<?php echo $row['aid']; ?>">
                                                                              <div class="row" style="padding:0 12px">
                                                                                  <div class="col-lg-6 ">
                                                                                      <div class="row-model-cstm" >
                                                                                  <label  style="color:#222; text-align:left; width:100%">Enter the Database <span style="color:red">*</span>: </label>
                                                                                  <input type="text" name="database_name" placeholder="Enter database name"  class="form-control" required style="width:100%">
                                                                                 
                                                                             </div>
                                                                                  </div>
                                                                                  <div class="col-lg-6">
                                                                                      <div class="row-model-cstm" > 
                                                                                  <label style="color:#222; text-align:left; width:100%">Enter the User Name <span style="color:red">*</span>: </label>
                                                                                  <input type="text" name="database_user_name" placeholder="Enter user name"  class="form-control" required style="width:100%">
                                
                                                                             </div>
                                                                                  </div>
                                                                                  
                                                                              </div>
                                                                             
                                                                         
                                                                             
                                                                             </br>
                                                                             
                                                                             <div class"row">
                                                                                  <div class="col-lg-12">
                                                                                      <div class="row-model-cstm">
                                                                                          <label style="color:#222; text-align:left; width:100%">Enter the Database Password <span style="color:red">*</span>: </label>
                                                                                  <input type="text" name="database_password" placeholder="password"  class="form-control" required style="width:100%;">
                                                                                          
                                                                                      </div>
                                                                                      
                                                                                  </div>
                                
                                                                             </div>
                                                                             
                                                                              <div class"row" >
                                                                                  <div class="col-lg-12" style="margin-top:20px;">
                                                                                      <div class="row-model-cstm">
                                                                                           <label style="color:#222; text-align:left; width:100%">Select the Property<span style="color:red">*</span>: </label>
                                                                                    
                                                                                   <select  name="property_code" required style="width:100%">
                                                                                        <option value="">select Property Code </option>
                                                                                        
                                                                                  <?php
                                                                                    $getPropertyCodeQuery = "SELECT * FROM dev_properties WHERE developer_id = '" . $row['aid'] . "'";
                                                                                    $getPropertyCodeData = mysql_query($getPropertyCodeQuery,$link);
                                                                                     
                                                                                    if ($getPropertyCodeData) {
                                                                                     
                                                                                        while ($rowDBp = mysql_fetch_assoc($getPropertyCodeData)) {
                                                                                          
                                                                                        ?>
                                                                                      <option value="<?php echo $rowDBp['property_code'];?>"><?php echo $rowDBp['property_code'];?></option> 
                                                                                         
                                                                                    <?php
                                                                                          
                                                                                        }
                                                                                    } 
                                                                                    ?>
                                                                                        
                                                                                   </select>
                                                                                      </div>
                                                                                  </div>
                                                                                 
                                
                                                                             </div>
                                                                            
                                                                            <div class="row">
                                                                                 <button type="submit" class="sub-btn-2" style="margin-top:20px;">Submit</button>
                                                                            </div>
                                                                     </form>
                                                                    </center>
                                                                    
                                                                
                                                                    <br>
                                                                     
                                                                    <br>
                                                                    <center>
                                                                    <table class="table sakotable_x_gj table-bordered table-striped dt-responsive tble-cstm tble-c bdr-np-table">
                                                                        <tr style="background:#364978;">
                                                                            <th style="background:transparent; color:#fff;">S.No</th>
                                                                            <th style="background:transparent; color:#fff;"> Property Code</th>     
                                                                            <th style="background:transparent; color:#fff;">Database Name</th>     
                                                                        </tr>
                                                                        
                                                                          <?php
                                                                                    $getDBPropertyCodeQuery = "SELECT * FROM tbl_developer_db_settings WHERE developer_id = '" . $row['aid'] . "'";
                                                                                    $getDBPropertyCodeData = mysql_query($getDBPropertyCodeQuery,$link);
                                                                                
                                                                                    if ($getDBPropertyCodeData) {
                                                                                       $pd=1;
                                                                                        while ($rowhp = mysql_fetch_assoc($getDBPropertyCodeData)) {
                                                                                        ?>
                                                                                     
                                                                                           <tr>
                                                                                               <td><?php echo $pd;?></td>
                                                                                                <td><?php echo $rowhp['property_code']; ?></td>     
                                                                                                <td><?php echo $rowhp['database_name'];?></td>     
                                                                                            </tr>
                                                                                    <?php
                                                                                           $pd++;
                                                                                        }
                                                                                    } 
                                                                            ?>
                                                                        
                                                                        
                                                                        
                                                                        
                                                                    </table>
                                                                    </center>
                                                    
                                                                                
                                                                </div>
                                                                <!-- /.modal-content -->
                                                            </div>
                                                        </div>
                            
                                                   </div>   
                                                   <div id="employee_view_<?php echo $row['aid']; ?>"
                                                         class="modal fade" tabindex="-1" role="dialog"
                                                         aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-lg  modal-dialog-centered">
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
                                                                    <h3 class="model-detail-title">Details
                                                                        Information</h3>
                                                                    <div class="row" style="margin-top:40px;">
                                                                        <div class=" col-xs-12 jaz" >
                                                                            <div class="row">
                                                                                <div class="col-lg-2"></div>
                                                                                <div class="col-lg-8">
                                                                                         <table class="table tablcss ">
                                                                                <tbody>


                                                                                <tr>
                                                                                    <td><b>Name:</b></td>
                                                                                    <td style="text-align:right">  <?php echo $row['name']; ?> </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><b>Email:</b></td>
                                                                                    <td style="text-align:right">    <?php echo $row['email']; ?> </td>
                                                                                </tr>
                                                                                <tr>
                                                                                <td><b>Available Units:</b></td>
                                                                                <td style="text-align:right">    <?php echo $row['applicable_unit']; ?> </td>
                                                                                </tr>
                                                                                <tr>
                                                                                <td><b>Contact:</b></td>
                                                                                <td style="text-align:right">    <?php echo $row['contactno']; ?> </td>
                                                                                </tr>
                                                                                <tr>
                                                                                    <td><b>Address:</b></td>
                                                                                    <td style="text-align:right">    <?php echo $row['address']; ?> </td>
                                                                                </tr>
                                                                                </tbody>
                                                                            </table>
                                                                                
                                                                                </div>
                                                                                <div class="col-lg-2"></div>
                                                                                
                                                                            </div>
                                                                            
                                                                           
                                                                               
                                                                            

                                                                            

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <!-- /.modal-content -->
                                                            </div>
                                                        </div>
                                                      </div>
                                                    </form>
                                                </div>
                                               
                                                </td>
                                            </tr>
                                        <?php }
                                        mysql_close($link); ?>
                                        </tbody>
                                        <!--<tfoot>-->
                                        <!--<tr class="tfoot">-->
                                        <!--    <th>Name</th>-->
                                        <!--    <th>Email</th>-->
                                        <!--    <th>Contact</th>-->
                                        <!--    <th>Unit Per Complex</th>-->
                                        <!--    <th>Action</th>-->
                                        <!--</tr>-->
                                        <!--</tfoot>-->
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
       <?php }
        else if ((int)$_SESSION['login_type'] > 5) {
            // Staff dashboard (2026-12-25): who is signed in, whose complexes they work on, and their modules.
            require_once __DIR__ . '/gw_staff_access.php';
            $sd_esc = function ($v) { return gw_htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
            $sd_staff_id = (int)$_SESSION['objLogin']['user_id'];
            $sd_staff_q = mysql_query("SELECT s.s_name, s.s_email, s.s_contact, r.role_name FROM staff s LEFT JOIN roles r ON r.role_id=s.role_id WHERE s.staff_id=" . $sd_staff_id . " LIMIT 1", $link);
            $sd_staff = $sd_staff_q ? mysql_fetch_assoc($sd_staff_q) : false;
            $sd_name = $sd_staff && gw_trim($sd_staff['s_name']) !== '' ? gw_trim($sd_staff['s_name']) : (string)$_SESSION['objLogin']['email'];
            $sd_role = $sd_staff && gw_trim((string)$sd_staff['role_name']) !== '' ? gw_trim($sd_staff['role_name']) : 'Staff';
            $sd_initials = '';
            foreach (gw_array_slice(preg_split('/\s+/', $sd_name), 0, 2) as $sd_part) $sd_initials .= strtoupper(gw_substr($sd_part, 0, 1));
            $sd_dev_id = (int)gw_staff_owner_developer($link, $sd_staff_id);
            $sd_dev_name = '';
            $sd_codes = array();
            $sd_fy = 'Not configured';
            if (gw_num($sd_dev_id) > 0) {
                $sd_q = mysql_query("SELECT name FROM tbl_add_admin WHERE aid=" . $sd_dev_id . " LIMIT 1", $link);
                if ($sd_q && ($sd_r = mysql_fetch_assoc($sd_q))) $sd_dev_name = $sd_r['name'];
                $sd_q = mysql_query("SELECT property_code FROM dev_properties WHERE developer_id=" . $sd_dev_id . " ORDER BY property_code", $link);
                while ($sd_q && ($sd_r = mysql_fetch_assoc($sd_q))) {
                    if (preg_match('/^PMS_DEV' . $sd_dev_id . '_([0-9]+)$/', $sd_r['property_code'], $sd_m) && gw_in_array((int)$sd_m[1], $dashboard_building_ids, true)) $sd_codes[] = $sd_r['property_code'];
                }
                $sd_q = mysql_query("SELECT year_label FROM financial_year_settings WHERE developer_id=" . $sd_dev_id . " AND is_active=1 ORDER BY financial_year_id DESC LIMIT 1", $link);
                if ($sd_q && ($sd_r = mysql_fetch_assoc($sd_q))) $sd_fy = $sd_r['year_label'];
            }
            $sd_modules = gw_staff_assigned_modules($link, $sd_staff_id);
            $sd_links = array(
                'PM(Property Management)' => array(array('Complexes', 'fa-building', 'building/addbuildinglist.php'), array('Units', 'fa-home', 'unit/unitlist.php')),
                'CRM - Rental'            => array(array('Leads', 'fa-user-plus', 'booking/checklist.php'), array('Reservations', 'fa-calendar-check-o', 'booking/reservation_list.php')),
                'Rental Contracts (RCON)' => array(array('Rental Contracts', 'fa-file-text-o', 'contract/contract_list.php?type=rental'), array('Rental Invoices', 'fa-file-o', 'invoice/all_invoice.php?dealtype=rental')),
                'Sales Contracts (SCON)'  => array(array('Sales Contracts', 'fa-file-text', 'contract/contract_list.php?type=deal'), array('Sales Invoices', 'fa-file-o', 'invoice/all_invoice.php?dealtype=deal')),
                'Biller Module'           => array(array('Owner Biller', 'fa-money', 'unit/biller_profiles.php?profile_type=owner'), array('Tenant Biller', 'fa-money', 'unit/biller_profiles.php?profile_type=tenant')),
                'All Templates'           => array(array('All Templates', 'fa-files-o', 'templates/all_templates.php')),
            );
            $sd_quick = array();
            foreach ($sd_links as $sd_module => $sd_items) if (gw_in_array($sd_module, $sd_modules, true)) $sd_quick = gw_array_merge($sd_quick, $sd_items);
            ?>
            <style>
              .gw-sd{width:100%;text-align:left}
              .gw-sd-hero{display:flex;align-items:center;gap:18px;flex-wrap:wrap;padding:22px 24px;margin-bottom:14px;border-radius:16px;color:#fff;background:linear-gradient(135deg,#364978 0%,#1e2a4a 100%);box-shadow:0 10px 28px -14px rgba(30,42,74,.55)}
              .gw-sd-avatar{flex:none;width:64px;height:64px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:700;letter-spacing:.03em;background:rgba(255,255,255,.14);border:2px solid rgba(255,255,255,.45)}
              .gw-sd-who{flex:1;min-width:220px}
              .gw-sd-who small{display:block;font-size:12px;letter-spacing:.06em;text-transform:uppercase;opacity:.75}
              .gw-sd-who h2{margin:2px 0 8px;font-size:24px;font-weight:700;color:#fff}
              .gw-sd-tags{display:flex;flex-wrap:wrap;gap:8px}
              .gw-sd-tags span{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;padding:4px 10px;border-radius:999px;background:rgba(255,255,255,.13)}
              .gw-sd-date{text-align:right;font-size:13px;opacity:.85}
              .gw-sd-date b{display:block;font-size:20px;opacity:1}
              .gw-sd .dashboard-card{height:100%}
              .gw-sd-stats{margin-bottom:6px}
              .gw-sd-stats>div{margin-bottom:12px}
              .gw-sd-panel{background:#fff;border:1px solid #dbe3ee;border-radius:14px;padding:16px 18px;margin-bottom:14px;box-shadow:0 1px 2px rgba(15,23,42,.04)}
              .gw-sd-panel h4{margin:0 0 12px;font-size:15px;font-weight:700;color:#1e2a4a}
              .gw-sd-panel h4 .fa{color:#364978;margin-right:6px}
              .gw-sd-quick{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:10px}
              .gw-sd-quick a{display:flex;align-items:center;gap:10px;padding:11px 12px;border:1px solid #e2e8f0;border-radius:10px;color:#1e293b;font-weight:600;font-size:13px;text-decoration:none!important;transition:border-color .15s,box-shadow .15s,transform .15s}
              .gw-sd-quick a .fa{flex:none;width:32px;height:32px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;background:#e9eff9;color:#364978;font-size:15px}
              .gw-sd-quick a:hover{border-color:#364978;box-shadow:0 4px 14px -8px rgba(54,73,120,.6);transform:translateY(-1px)}
              @media (max-width:767px){.gw-sd-date{text-align:left;width:100%}}
            </style>
            <div class="gw-sd">
              <div class="gw-sd-hero">
                <div class="gw-sd-avatar" aria-hidden="true"><?php echo $sd_esc($sd_initials !== '' ? $sd_initials : 'S'); ?></div>
                <div class="gw-sd-who">
                  <small>Welcome back</small>
                  <h2><?php echo $sd_esc($sd_name); ?></h2>
                  <div class="gw-sd-tags">
                    <span><i class="fa fa-id-badge"></i> <?php echo $sd_esc($sd_role); ?></span>
                    <span><i class="fa fa-envelope-o"></i> <?php echo $sd_esc($_SESSION['objLogin']['email']); ?></span>
                    <?php if ($sd_dev_name !== '') { ?><span><i class="fa fa-briefcase"></i> <?php echo $sd_esc($sd_dev_name); ?></span><?php } ?>
                  </div>
                </div>
                <div class="gw-sd-date"><b><?php echo gw_date('l'); ?></b><?php echo gw_date('d F Y'); ?></div>
              </div>

              <div class="row gw-sd-stats">
                <div class="col-lg-4 col-sm-6"><div class="dashboard-card code-card ds-card-cs"><div class="card-icon"><i class="fas fa-barcode"></i></div><div><h3>Property Code</h3><p><?php echo $sd_codes ? $sd_esc(gw_implode(', ', $sd_codes)) : 'No property assigned'; ?></p></div></div></div>
                <div class="col-lg-4 col-sm-6"><div class="dashboard-card finance-card ds-card-cs"><div class="card-icon"><i class="fas fa-calendar-alt"></i></div><div><h3>Financial Year</h3><p><?php echo $sd_esc($sd_fy); ?></p></div></div></div>
                <div class="col-lg-4 col-sm-6"><div class="dashboard-card property-card ds-card-cs"><div class="card-icon"><i class="fas fa-building"></i></div><div><h3>Complexes (<?php echo gw_count($dashboard_building_ids); ?>)</h3><p><?php echo $propertyTitle !== '' ? $sd_esc($propertyTitle) : 'None'; ?></p></div></div></div>
                <div class="col-lg-4 col-sm-6"><div class="dashboard-card subdivision-card ds-card-cs"><div class="card-icon"><i class="fas fa-layer-group"></i></div><div><h3>Total Sub Division</h3><p><?php echo (int)$totalRowsSubDev; ?></p></div></div></div>
                <div class="col-lg-4 col-sm-6"><div class="dashboard-card units-card ds-card-cs"><div class="card-icon"><i class="fas fa-home"></i></div><div><h3>Total Active Units</h3><p><?php echo (int)$totalRowsUnit; ?></p></div></div></div>
                <div class="col-lg-4 col-sm-6"><div class="dashboard-card user-card ds-card-cs"><div class="card-icon"><i class="fas fa-th-large"></i></div><div><h3>Modules Assigned</h3><p><?php echo gw_count($sd_modules); ?> menu<?php echo gw_count($sd_modules) === 1 ? '' : 's'; ?> enabled</p></div></div></div>
              </div>

              <?php if ($sd_quick) { ?>
              <div class="gw-sd-panel">
                <h4><i class="fa fa-bolt"></i> Quick access</h4>
                <div class="gw-sd-quick">
                  <?php foreach ($sd_quick as $sd_item) { ?>
                    <a href="<?php echo $sd_esc(WEB_URL . $sd_item[2]); ?>"><i class="fa <?php echo $sd_item[1]; ?>"></i><?php echo $sd_esc($sd_item[0]); ?></a>
                  <?php } ?>
                </div>
              </div>
              <?php } ?>
            </div>
         <?php
        }
        else{
            ?>
            
            
             <div class="row w-100">
             <center>
        <div class="col-12" style="padding:0 15px">
            <div class="row" style="display:flex; justify-content:center; align-items:center;">
                <div class="col-lg-4">
                    <div class="widget-bx"  style="background:#364978; padding:9px;">
                        <div style="width:100%; height:100%; border:2px solid #fff; border-radius:10px; display:flex; justify-content:center; align-items:center; flex-direction:column;">
                             <h4 style="color:white; font-size:20px; font-weight:600;">UserName</h4>
                               <p style="color:white; font-size:15px"><?php echo $_SESSION['objLogin']['email']; ?></p>
                        </div>
           
                    </div>
                </div>
                <!--<div class="col-lg-4">-->
                <!--    <div class="widget-bx"  style="background:#364978; padding:9px;">-->
                <!--        <div style="width:100%; height:100%; border:2px solid #fff; border-radius:10px; display:flex; justify-content:center; align-items:center; flex-direction:column;">-->
                <!--            <h4 style="color:white;  font-size:20px; font-weight:600;">Password</h4>-->
                <!-- <p style="color:white; font-size:15px"><?php echo $_SESSION['objLogin']['password']; ?></p>-->
                <!--        </div>-->
           
                <!--</div>-->
                <!--</div>-->
                 <div class="col-lg-4">
                    <div class="widget-bx" style="background:#364978; padding:9px;">
                        <div style="width:100%; height:100%; border:2px solid #fff; border-radius:10px; display:flex; justify-content:center; align-items:center; flex-direction:column;">
                            <h4 style="color:white;  font-size:20px; font-weight:600;">Property Code</h4>
            <p style="color:white; font-size:15px"><?php
                echo !empty($_SESSION['developer_property_codes'])
                    ? gw_htmlspecialchars(gw_implode(', ', (array)$_SESSION['developer_property_codes']), ENT_QUOTES, 'UTF-8')
                    : gw_htmlspecialchars(isset($_SESSION['developerProperty_code']) ? $_SESSION['developerProperty_code'] : 'No property code selected', ENT_QUOTES, 'UTF-8');
            ?></p>
                        </div>
           
          </div>
                </div>
                <div class="col-lg-4">
                    <div  class="widget-bx" style="background:#364978; padding:9px;">
                        <div style="width:100%; height:100%; border:2px solid #fff; border-radius:10px; display:flex; justify-content:center; align-items:center; flex-direction:column;">
                             <h4  style="color:white ;  font-size:20px; font-weight:600;">Financial Year</h4>
            <p style="color:white; font-size:15px"><?php echo gw_htmlspecialchars(isset($financialYearLabel) ? $financialYearLabel : 'Not configured', ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>
           
          </div>
                </div>
            </div>
            
            <!--<div class="row" style="display:flex; justify-content:center; align-items:center;">-->
               
            <!--</div>-->
            
            
      
          
          
          
          
          
         
          
          
        </div>
        </center>
    
      </div>
            
            
         <?php
         
            
        }

       ?>
    </div>
   
</section>
<section >
    <div class="row w-100" style="margin:unset;">
    <div class="col-lg-12">
            <ul class="nav nav-tabs nav-tab-class " style=" margin-top:30px;">
    <li class="active"><a data-toggle="tab" href="#complex">Complex</a></li>
    <!-- <li><a data-toggle="tab" href="#employee">Employee</a></li> -->
    <!-- <li><a data-toggle="tab" href="#Status">Status</a></li> -->
    <li id="Status_View_id"><a data-toggle="tab" href="#Status_View">Status View</a></li>
    <!--<li id="Stay_View_id"><a data-toggle="tab" href="#Stay_View">Stay View</a></li>-->
    <li id="Occupancy_View_id"><a data-toggle="tab" href="#Occupancy_View">Occupancy View</a></li>
</ul>
    </div>
        </div>
        <div class="tab-content"> 

  <!--- Complex ---- tab--->
  <div id="complex" class="tab-pane fade in active">
    <div id="you" class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-check"></i><?php echo $_data['bookingsucess'];?>!</h4>
          <?php //echo $msg; ?> </div>

        <div class="alert alert-danger alert-dismissable" style="display:<?php echo $addinfo_accs; ?>">
          <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
          <h4><i class="icon fa fa-check"></i> <?php echo $msg; ?> !</h4> 
      </div>
      
     
      <section class="content">
              <section class="content witoutheight headcom" style="position:static; width:100%">
        <form  method="post" id="searchfilterform" accept-charset="utf-8">
          
    
        <div class="row" style="dsiplay:flex; justify-content:flex-start;">
           <div class="col-lg-2">
            
            <label>
              Select Entity
            </label>

            <select name="booktype" id="booktype" class="customclassforinput" onchange="searchresults();">
              
              <option value="">
                All Type
              </option>
                <option value="rent" >
                 Rent
                </option>
                <option value="sale" >
                 Sale
                </option>
               <option value="both">
                   Both
               </option>
            </select>
           </div>
           <div class="col-lg-2">
            
            <label>
              Complex
            </label>

            <select name="buildingid" id="buildingselect" class="customclassforinput" onchange="searchresults();">
              <option value="">
                All Complex
              </option>
              <?php foreach($allBuildings as $buildinga){ ?>
                <option value="<?php echo $buildinga->bldid ?>" >
                  <?php echo $buildinga->name ?>
                </option>
            <?php } ?>
            </select>
           </div>
          <!-- <div class="col-lg-2 col-xs-12">
            <label>
              Subdivision
            </label >
            <span id="">
            <select id="floorselect" name="floorid" class="customclassforinput" onchange="searchresults();">
              <option value="">
                All Subdivision
              </option>
              <?php //echo $html; ?>
            </select>
          </span>
           </div>-->
           
         <!--   <div class="col-lg-2 col-xs-12">
            <label>
              Price
            </label>
              
              <span type="text" id="amount" readonly class="amountdisplayrange"></span>
                    <div id="slider-range"></div>
              </div>-->
                     
           
          <!-- <div class="col-lg-2 col-xs-7">
            <label>
              Availability
            </label>
            <input placeholder="Availability" class="customclassforinput cladj" id="availdate" type="text" name="availdate" onchange="searchresults();">
           </div>-->


           <div class="col-lg-2"> 
           <a href="<?php echo WEB_URL.'booking/checklist.php'; ?>" class="add-dev" role="button" style="width:100%;">Go to Lead</a>
          
           </div>
           <div class="col-lg-2"> 
           <a href="<?php echo WEB_URL.'booking/add_checklist.php'; ?>" class="add-dev" role="button" style="width:100%;">Add Lead</a>
          
           </div>
           
           

        </div>
         </form>
      </section>



      <!-- /.row start -->
      <div class="row home_dash_box" id="printtest">


        </div>
      </section>


    <?php } ?>
  </div>
  <!---complex tab ends-->

  <!-- <div id="employee" class="tab-pane fade">
        <form id="empfilterformhome">
          <section class="sectionforemp">
             <div class="col-lg-1 col-xs-7">
              
              <label>
                Employee
              </label>
            </div>
             <div class="col-lg-2 col-xs-7">
                    

              <select class="form-control" name="employeefilter" id="employeefilter" onchange="searchemployeeresult();">
                
                <option value="">
                  All Employee
                </option>

                  <?php
                   $employeenew = mysql_query("SELECT tbl_add_employee.* FROM tbl_add_employee WHERE tbl_add_employee.eid IS NOT NULL");
                  while($employeearr=mysql_fetch_object($employeenew)){ ?>
                  <option value="<?php echo $employeearr->eid ?>" >
                    <?php echo $employeearr->e_name ?>
                  </option>
                  <?php } ?>

              </select>
             </div>


             <div class="col-lg-2 col-xs-7">
                    

              <select class="form-control" name="designationfilter" id="designationfilter" onchange="searchemployeeresult();">
                
                <option value="">
                  All Type
                </option>

                  
                   
                    <option value="6">Property Manager</option>
                    <option value="7">Sales</option>
                    <option value="8">Marketing</option>
                    <option value="9">Accounting</option>
                    <option value="10">Security</option>
                    
                    
                

              </select>
             </div>

             <div class="col-lg-1 col-xs-7">
              
              <label>
                Date
              </label>
            </div>

            <div class="col-lg-2 col-xs-7">
              
               <input type="text" id="dtaeemployeefilter" class="formcontrol" name="dtaeemployeefilter">
            </div>


           

         </section>
       </form>
      <section class="employeelistingpage">
        <div class="row" id="employeeresult">

        </div>
      </section>
  </div> -->

  <!-- <div id="Status" class="tab-pane fade">
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Unit Status Report</h3>
      </div>
      <form action="<?php echo $form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body">
          <div class="form-group">
            <label for="srh_complex">Complex :</label>
            <select id="srh_complex" name="srh_complex" class="gj_srh_complex form-control">
                <option value="">Select Complex</option>
                  <?php
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                    while($buildrow = mysql_fetch_array($buildings)){ ?>
                    <option value="<?= $buildrow['name'] ?>"><?= $buildrow['name'] ?></option>
                  <?php
                    }
                    ?>
            </select>
          </div>
        </div>
      </form>
    </div>

    <?php $result_usr = mysql_query("SELECT tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no, tbl_contract.contract_check_out FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_contract ON tbl_contract.contract_entity_id = tbl_add_unit.uid WHERE tbl_add_unit.uid IS NOT NULL"); ?>
    <table class="table usr_table table-bordered table-striped dt-responsive">
        <thead>
            <tr>
              <th>Sl.No</th>
              <th>Complex</th>
              <th>Sub Division</th>
              <th>Unit</th>
              <th>Type</th>
              <th>Status</th>
              <th>Expiry Date</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; ?>
            <?php while($row_usr = mysql_fetch_array($result_usr)){ ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row_usr['complex']; ?></td>
                    <td><?php echo $row_usr['flr_no']; ?></td>
                    <td><?php echo $row_usr['unit_no']; ?></td>
                    <td><?php echo $row_usr['unit_booking_type']; ?></td>

                    <td>
                      <?php 
                        if($row_usr['availability_status'] == "1") {
                          echo '<span class="gj_usr_as_label label label-success">Available</span>';
                        } else if($row_usr['availability_status'] == "2") {
                          echo '<span class="gj_usr_as_label label label-primary">Tenanted</span>';
                        } else if($row_usr['availability_status'] == "3") {
                          echo '<span class="gj_usr_as_label label label-danger">Under Maintenance - OOO</span>';
                        } else if($row_usr['availability_status'] == "3") {
                          echo '<span class="gj_usr_as_label label label-warning">Reserved</span>';
                        } else if($row_usr['availability_status'] == "3") {
                          echo '<span class="gj_usr_as_label label label-primary">In House</span>';
                        }
                      ?>                              
                    </td>

                    <td>
                      <?php
                        if(isset($row_usr['contract_check_out']) && $row_usr['contract_check_out']) {
                          echo gw_date('d F Y', gw_strtotime($row_usr['contract_check_out']));
                        }  else {
                          echo "-----";
                        } 
                      ?>
                    </td>
                </tr>

                <?php $i = gw_num($i)+1; ?>
            <?php } ?>
        </tbody>
    </table>
  </div> -->

  <div id="Status_View" class="tab-pane fade">
    <?php 
      $sv_form_url = WEB_URL . "dashboard.php#Status_View";
      $sv_date = gw_date('Y-m-d'); 
      $sv_srh_complex = 1;
      $sv_srh_sub_divis = '';
      $sv_srh_unit = '';
      $sv_srh_type = '';
      $sv_srh_unit_profie = '';
      $sv_srh_unit_status = '';
      $week_array = [];
      $week_units = [];

      if(isset($_GET['sv_date']) && $_GET['sv_date']) {
        $sv_date = gw_date('Y-m-d', gw_strtotime($_GET['sv_date']));
      }

      if(isset($_GET['sv_srh_complex']) && $_GET['sv_srh_complex']) {
        $sv_srh_complex = $_GET['sv_srh_complex'];
      } else {
        $sv_srh_complex = '';
      }

      if(isset($_GET['sv_srh_sub_divis']) && $_GET['sv_srh_sub_divis']) {
        $sv_srh_sub_divis = $_GET['sv_srh_sub_divis'];
      } else {
        $sv_srh_sub_divis = '';
      }

      if(isset($_GET['sv_srh_unit']) && $_GET['sv_srh_unit']) {
        $sv_srh_unit = $_GET['sv_srh_unit'];
      } else {
        $sv_srh_unit = '';
      }

      if(isset($_GET['sv_srh_type']) && $_GET['sv_srh_type']) {
        $sv_srh_type = $_GET['sv_srh_type'];
      }

      if(isset($_GET['sv_srh_unit_profie']) && $_GET['sv_srh_unit_profie']) {
        $sv_srh_unit_profie = $_GET['sv_srh_unit_profie'];
      }

      if(isset($_GET['sv_srh_unit_status']) && $_GET['sv_srh_unit_status']) {
        $sv_srh_unit_status = $_GET['sv_srh_unit_status'];
      }

      $his_ststs = ['confirmed', 'reserved'];
      $his_ststs = gw_implode("','", $his_ststs);

      $ts = gw_strtotime($sv_date);
      $start = (gw_num(gw_date('w', $ts)) == 0) ? $ts : gw_strtotime('next sunday', $ts);
      // $start = $ts;
      $sv_srt_date = gw_date('Y-m-d', $start);
      $sv_end_date = gw_date('Y-m-d', gw_strtotime('next saturday', $start));
      // $week_array = array('Sun' => date('Y-m-d', $start), 'Mon' => date('Y-m-d', strtotime('next monday', $start)), 'Tue' => date('Y-m-d', strtotime('next tuesday', $start)), 'Wed' => date('Y-m-d', strtotime('next wednesday', $start)), 'Thu' => date('Y-m-d', strtotime('next thursday', $start)), 'Fri' => date('Y-m-d', strtotime('next friday', $start)), 'Sat' => date('Y-m-d', strtotime('next saturday', $start)));
      $sv_last_date = gw_date('Y-m-d');

      $period = new DatePeriod(
          new DateTime($sv_date),
          new DateInterval('P1D'),
          6
      );

      foreach ($period as $day)
      {
          $week_array[$day->format('D')] = $day->format('Y-m-d');
          $sv_last_date = $day->format('Y-m-d');
      }

      // print_r($week_array);
    ?>

    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Status View</h3>
      </div>
      <form action="<?php echo $sv_form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body" style="padding:20px;">
          <div class="form-group">
            <label for="sv_srh_complex">Complex :</label>
            <select id="sv_srh_complex" name="sv_srh_complex" class="gj_sv_srh_complex form-control">
                <option value="">All</option>
                <option value="">Select Complex</option>
                  <?php
                  $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info WHERE $dashboard_building_condition ORDER BY name ASC");
                    while($buildrow = mysql_fetch_array($buildings)){ ?>
                    <option <?php if(gw_eq($buildrow['bldid'] , $sv_srh_complex)) { echo "selected"; } ?> value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                  <?php
                    }
                    ?>
            </select>
          </div>

          <div class="form-group">
            <input type="hidden" name="sv_srh_sub_divis_hdn" value="<?php echo $sv_srh_sub_divis; ?>" class="gj_sv_srh_sub_divis_hdn">

            <label for="sv_srh_sub_divis">Sub Division :</label>
            <select id="sv_srh_sub_divis" name="sv_srh_sub_divis" class="gj_sv_srh_sub_divis form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>

          <div class="form-group">
            <input type="hidden" name="sv_srh_unit_hdn" value="<?php echo $sv_srh_unit; ?>" class="gj_sv_srh_unit_hdn">

            <label for="sv_srh_unit">Unit :</label>
            <select id="sv_srh_unit" name="sv_srh_unit" class="gj_sv_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div>

          <!-- <div class="form-group">
            <label for="sv_srh_complex">Date :</label>
            <input type="date" name="sv_date" value="<?php echo $sv_date; ?>" class="gj_sv_date form-control" min="<?php echo gw_date('Y-m-d'); ?>">

          </div> -->
          
          <input type="hidden" name="act_tab" value="Status_View">

          <div class="form-group">
            <label for="sv_srh_unit_profie">Unit Profile :</label>
            <select id="sv_srh_unit_profie" name="sv_srh_unit_profie" class="gj_sv_srh_unit_profie form-control">
                <option value="">Select Profile</option>
                  <?php $un_pf = mysql_query("SELECT * FROM unit_profiles order by profile_name asc");
                  while($u_p_row = mysql_fetch_array($un_pf)){ ?>
                    <option <?php if(gw_eq($u_p_row['unit_profile_id'] , $sv_srh_unit_profie)) { echo "selected"; } ?> value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                  <?php } ?>
            </select>
          </div>

          <div class="form-group">
            <label for="sv_srh_unit_status">Status :</label>
            <select id="sv_srh_unit_status" name="sv_srh_unit_status" class="gj_sv_srh_unit_status form-control">
                <option value="">Select Status</option>
                <option <?php if(gw_num($sv_srh_unit_status) == 1) { echo "selected"; } ?> value="1">AVAILABLE</option>
                <option <?php if(gw_num($sv_srh_unit_status) == 2) { echo "selected"; } ?> value="2">Tenanted</option>
                <option <?php if(gw_num($sv_srh_unit_status) == 3) { echo "selected"; } ?> value="3">OOO-</option>
                <option <?php if(gw_num($sv_srh_unit_status) == 4) { echo "selected"; } ?> value="4">Reserved</option>
                <option <?php if(gw_num($sv_srh_unit_status) == 5) { echo "selected"; } ?> value="5">In House Guest</option>
                
            </select>
          </div>


          <div class="form-group fars buttonrightclass" style="width:100% !important; display:flex; justify-content:center; align-items:center; margin-bottom:50px;">
            <input type="submit" value="Submit" class="table-form-save-btn ouis ppp"/>
          </div>

          <div class="gj_det_sv_color text-center gjadjzz" >
            <h4> Status Flag </h4>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_avl">AVL</span> AVAILABLE</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_ten">TEN</span> Tenanted</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_res">RES</span> Reserved</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_ooo">OOO</span> OOO-</label>
            <label class="gj_sv_detcolor"><span class="gj_sv_detcol_inh">INH</span> In House Guest</label>
            <!-- <label class="gj_sv_detcolor"><span class="gj_sv_detcol_hkn">HKN</span> House Keeping Status Now</label> -->

            <div class="gj_sv_srt_end_da"><?php echo gw_date('d M Y', gw_strtotime($sv_date)); ?></div>
            <!-- <div class="gj_sv_srt_end_da"><?php echo gw_date('d M Y', gw_strtotime($sv_date)).' - '.gw_date('d M Y', gw_strtotime($sv_last_date)); ?></div> -->
          </div> 
        </div>
      </form>

      <div class="gj_sty_vw_sec table-responsive anztablez">
        <table class="table table-striped dt-responsive">
          <thead>
            <tr>
              <th class="anzreofirromz angkorolrlm"> Rooms </th>
              <th class="anzreofirromz gj_type_th"> Type </th>

              <th class="gj_sv_hdng gj_sv_curdate_th">
                <span><?php echo gw_date('D', gw_strtotime($sv_date)); ?></span>
                <p><?php echo gw_date('d', gw_strtotime($sv_date)); ?></p>
              </th>

              <th class="anzreofirromz gj_fo_th"> FO </th>
              <th class="anzreofirromz gj_hk_th"> HK </th>

              <th class="anzreofirromz gj_rrm_th"> RRM </th>
              <th class="anzreofirromz gj_remk_th"> Remarks </th>
              <th class="anzreofirromz gj_ocrm_th"> OCRM </th>
              <th class="anzreofirromz gj_msg_th"> Message </th>

              <?php /*if(isset($week_array) && sizeof($week_array) != 0) { 
                foreach ($week_array as $wakey => $wavalue) { 
                  // $hs_date_qry=" AND DATE(tbl_add_unit.added_date)='".$wavalue."'";
              
                  // $resultset = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id = tbl_add_unit.unit_profile_id WHERE tbl_add_unit.uid IS NOT NULL".$hs_date_qry,$link);
                  // while( $rows = mysqli_fetch_assoc($resultset) ) {
                  //   $week_units[$wavalue][] = $rows;
                  // }
                  ?>

                  <?php if($sv_date == $wavalue) { ?>
                    <th class="gj_sv_hdng gj_sv_curdate_th">
                      <span><?php echo $wakey; ?></span>
                      <p><?php echo date('d', strtotime($wavalue)); ?></p>
                    </th>
                  <?php } else { ?>
                    <th class="gj_sv_hdng">
                      <span><?php echo $wakey; ?></span>
                      <p><?php echo date('d', strtotime($wavalue)); ?></p>
                    </th>
                  <?php } ?>
                <?php } 
              }*/ ?>
            </tr>
          </thead>

          <tbody>
            <?php  
              $sv_com_qry = '';
              $sv_sud_qry = '';
              $sv_unt_qry = '';
              $sv_prf_qry = '';
              $sv_sts_qry = '';
              $sv_type_qry = '';

              if(isset($_GET['sv_srh_complex']) && $_GET['sv_srh_complex']) {
                $sv_com_qry=" AND tbl_add_building_info.bldid='".$_GET['sv_srh_complex']."'";
              }

              if(isset($sv_srh_sub_divis) && $sv_srh_sub_divis) {
                $sv_sud_qry=" AND tbl_building_floor.building_floor_id='".$sv_srh_sub_divis."'";
              }

              if(isset($sv_srh_unit) && $sv_srh_unit) {
                $sv_unt_qry=" AND tbl_add_unit.uid='".$sv_srh_unit."'";
              }

              if(isset($sv_srh_type) && $sv_srh_type) {
                $sv_type_qry=" AND tbl_add_unit.unit_booking_type='".$sv_srh_type."'";
              }

              if(isset($_GET['sv_srh_unit_profie']) && $_GET['sv_srh_unit_profie']) {
                $sv_prf_qry=" AND unit_profiles.unit_profile_id='".$_GET['sv_srh_unit_profie']."'";
              }

              if(isset($_GET['sv_srh_unit_status']) && $_GET['sv_srh_unit_status']) {
                $sv_sts_qry=" AND tbl_add_unit.availability_status='".$_GET['sv_srh_unit_status']."'";
              }

              $u_result_qry = mysql_query("SELECT unit_profiles.* FROM unit_profiles WHERE unit_profiles.unit_profile_id IS NOT NULL".$sv_prf_qry);
              // $result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id = tbl_add_unit.unit_profile_id WHERE tbl_add_unit.uid IS NOT NULL");
              while($u_row_qry = mysql_fetch_array($u_result_qry)){ ?>
                <tr>
                  <td class="gj_unit_prof_td" colspan="9"><?php echo $u_row_qry['profile_name']; ?></td>
                </tr>

                <?php                  foreach (gw_dash_rows("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_add_unit.building_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.unit_profile_id=".$u_row_qry['unit_profile_id'].$sv_com_qry.$sv_sts_qry.$sv_sud_qry.$sv_unt_qry.$sv_type_qry) as $un_row_qry){ ?>
                  <tr>
                    <td class="gj_sv_unt_clr">
                      <?php echo $un_row_qry['unit_no']; ?>

                      <?php if($un_row_qry['room_code']) { ?>
                        <div class="gj_sv_room_code"><?php echo $un_row_qry['room_code']; ?></div>
                      <?php } ?>
                    </td>

                    <td class="gj_sv_typea_clr">
                      <?php echo $un_row_qry['unit_booking_type']; ?>
                    </td>

                    <?php $sv_chk_date=gw_date('Y-m-d', gw_strtotime($sv_date)); ?>

                    <?php if($un_row_qry['availability_status'] == "1") {
                      $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];
                      echo '<td class="gj_td_avl"><a href="'.$add_deal_url.'" target="_blank">Place Deal</a></td>';
                    } else if($un_row_qry['availability_status'] == "2") { ?>
                      <td class="gj_td_ten">
                        <?php  
                        $ten_val = '';
                        $exp_val = '';
                        $ngen_val = '';
                                                foreach (gw_dash_rows("SELECT tbl_contract.*,tbl_checklist_history.*,tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status IN ('".$his_ststs."')") as $con_row_qry) {
                          $con_url = WEB_URL . "booking/booking_list_final.php?checklist_id=".$con_row_qry['checklist_forin_id'];
                          $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                          $exp = 0;
                          $avl = 0;
                          $nge = 0;

                          if(isset($con_row_qry['contract_generated_status']) && gw_num($con_row_qry['contract_generated_status']) == 1) {
                            $contractDateBegin = gw_date('Y-m-d', gw_strtotime($con_row_qry['contract_checkin']));
                            $contractDateEnd = gw_date('Y-m-d', gw_strtotime($con_row_qry['contract_check_out']));
                            // echo $sv_chk_date.'----'.$contractDateEnd;
                            if(gw_rel($sv_chk_date , '>',  $contractDateEnd)) {
                              $exp = 1;
                              $exp_val= '<a href="'.$add_deal_url.'" target="_blank" class="gj_sv_pce_dl">Place Deal</a>
                                <p class="gj_not_cont">Contract Expired</p>';
                            } else {
                              if ((gw_rel($sv_chk_date , '>=',  $contractDateBegin)) && (gw_rel($sv_chk_date , '<=',  $contractDateEnd))){
                                $avl = 1;
                                if($con_row_qry['contreact_ref_no']) {
                                  $ten_val.= '<a href="'.$con_url.'" target="_blank">'.$con_row_qry['contreact_ref_no'].'</a>';

                                  if($con_row_qry['checklist_name']) {
                                    $ten_val.= '<p class="gj_cus_name fa fa-user"><span>'.$con_row_qry['checklist_salutation'].' '.$con_row_qry['checklist_name'].'</span></p>';
                                  } else if($con_row_qry['guest_name']) {
                                    $ten_val.= '<p class="gj_cus_name fa fa-user"><span>'.$con_row_qry['checklist_salutation'].' '.$con_row_qry['guest_name'].'</span></p>';
                                  }

                                  if($con_row_qry['checklist_contact_no']) {
                                    $ten_val.= '<p class="gj_cus_no fa fa-phone"><span>'.$con_row_qry['checklist_contact_no'].'</span></p>';
                                  }

                                  /*if($con_row_qry['house_keep_status'] == 1) {
                                    $ten_val.= '<p class="gj_hk_now">HK Now</p>';
                                  }*/

                                  /*if($con_row_qry['house_keep_status'] == 1) {
                                    $ten_val.= '<label class="switch">
                                      <input type="checkbox" checked>
                                      <span class="slider round"></span>
                                    </label>';
                                  } else {
                                    $ten_val.= '<label class="switch">
                                      <input type="checkbox">
                                      <span class="slider round"></span>
                                    </label>';
                                  }*/
                                } else {
                                  $ten_val= '<a href="'.$con_url.'" target="_blank">Tenanted</a>';
                                }
                              } else {
                                $exp = 1;
                                // $ten_val = '<a href="'.$add_deal_url.'" target="_blank">Place Deal</a>';
                                $exp_val= '<a href="'.$con_url.'" target="_blank">Tenanted</a>
                                <p class="gj_not_cont">Contract Expired</p>';
                              }
                            }                                  
                          } else {
                            $nge = 1;
                            $ngen_val= '<a href="javascript:void(0);" target="_blank">Tenanted</a>
                            <p class="gj_not_cont">Contract Not generated</p>';
                          }
                        }

                        if($ten_val) {
                          echo $ten_val;
                        } else if($exp_val) {
                          echo $exp_val;
                        } else {
                          if($ngen_val) {
                            echo $ngen_val;
                          } else {
                            echo '<a href="javascript:void(0);" target="_blank">Tenanted</a>
                            <p class="gj_not_cont">Contract Not generated</p>';
                          }
                        }
                        ?>
                      </td>
                    <?php } else if($un_row_qry['availability_status'] == "3") {
                      echo '<td class="gj_td_ooo">OOO-</td>';
                    } else if($un_row_qry['availability_status'] == "4") { ?>
                      <td class="gj_td_rerv">
                        <?php  
                                                foreach (gw_dash_rows("SELECT tbl_checklist_history.*, tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_checklist_history.checklist_forin_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status = 'reserved'") as $rev_row_qry) {
                          $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                          if(isset($rev_row_qry['history_to_date']) && $rev_row_qry['history_to_date'] ) {
                            $resv_exp = gw_date('Y-m-d',gw_strtotime($rev_row_qry['history_to_date']));
                            if(gw_rel($sv_chk_date , '>',  $resv_exp)) {
                              echo '<a href="'.$add_deal_url.'" target="_blank" class="gj_sv_pce_dl">Place Deal</a>
                                <p class="gj_not_rerv">Reserved Expired</p>';
                            } else {
                              $rerv_url = WEB_URL . "booking/viewdetailedchecklistlead.php?id=".$rev_row_qry['checklist_forin_id'];
                              echo '<a href="'.$rerv_url.'" target="_blank">'.$rev_row_qry['checklist_lead_id'].'</a>';

                              if($rev_row_qry['checklist_name']) {
                                echo '<p class="gj_cus_name fa fa-user"><span>'.$rev_row_qry['checklist_salutation'].' '.$rev_row_qry['checklist_name'].'</span></p>';
                              } else if($rev_row_qry['guest_name']) {
                                echo '<p class="gj_cus_name fa fa-user"><span>'.$rev_row_qry['checklist_salutation'].' '.$rev_row_qry['guest_name'].'</span></p>';
                              }

                              if($rev_row_qry['checklist_contact_no']) {
                                echo '<p class="gj_cus_no fa fa-phone"><span>'.$rev_row_qry['checklist_contact_no'].'</span></p>';
                              }
                            }
                          } else {
                            echo "Reserved";
                          }
                        }
                        ?>
                      </td>
                    <?php } else if($un_row_qry['availability_status'] == "5") {
                      echo '<td class="gj_td_inh">In House Guest</td>';
                    } else {
                      echo '<td></td>';
                    } ?>

                    <td class="gj_sv_fo_clr">
                      <?php if(gw_num($un_row_qry['fo_avilable']) == 1) { 
                                                if($fo_stz_row = gw_dash_first("SELECT * FROM front_office_status WHERE fo_sts_id =". $un_row_qry['fo_sts_id'])){
                        ?>
                          <div class="gj_sv_fo_code"><?php echo $fo_stz_row['fo_status_code']; ?></div>
                        <?php }
                      } ?>
                    </td>

                    <td class="gj_sv_hk_clr">
                      <?php if(gw_num($un_row_qry['hk_avilable']) == 1) { 
                                                if($hk_stz_row = gw_dash_first("SELECT * FROM house_keeping_status WHERE hk_sts_id =". $un_row_qry['hk_sts_id'])){
                        ?>
                          <div class="gj_sv_hk_code"><?php echo $hk_stz_row['status_code']; ?></div>
                        <?php }
                      } ?>
                    </td>

                    <td class="gj_sv_rrm_clr">
                      <?php                       if($con_row_qry = gw_dash_first("SELECT tbl_contract.*,tbl_checklist_history.*,tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status IN ('".$his_ststs."')")) {
                        $con_url = WEB_URL . "booking/booking_list_final.php?checklist_id=".$con_row_qry['checklist_forin_id'];
                        $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                        if(isset($con_row_qry['rrm_sts_id']) && $con_row_qry['rrm_sts_id']) {
                          $rrm_ids = mysql_query("SELECT room_remak_status.* FROM room_remak_status WHERE room_remak_status.rrm_sts_id=".$con_row_qry['rrm_sts_id'],$link);
                                                        
                          if($rrms=mysql_fetch_array($rrm_ids)) {
                            echo $rrms['rrm_status_code'];
                          }                              
                        }
                      } ?>
                    </td>

                    <td class="gj_sv_remk_clr">
                      <?php                       if($con_row_qry = gw_dash_first("SELECT tbl_contract.*,tbl_checklist_history.*,tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status IN ('".$his_ststs."')")) {
                        $con_url = WEB_URL . "booking/booking_list_final.php?checklist_id=".$con_row_qry['checklist_forin_id'];
                        $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                        if(isset($con_row_qry['contract_remarks']) && $con_row_qry['contract_remarks']) {
                          echo $con_row_qry['contract_remarks'];                            
                        }
                      } ?>
                    </td>

                    <td class="gj_sv_ocrm_clr">
                      <?php                       if($con_row_qry = gw_dash_first("SELECT tbl_contract.*,tbl_checklist_history.*,tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status IN ('".$his_ststs."')")) {
                        $con_url = WEB_URL . "booking/booking_list_final.php?checklist_id=".$con_row_qry['checklist_forin_id'];
                        $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                        if(isset($con_row_qry['ocrm_code']) && $con_row_qry['ocrm_code']) {
                          echo $con_row_qry['ocrm_code'];                            
                        }
                      } ?>
                    </td>

                    <td class="gj_sv_ocrm_clr">
                      <?php                       if($con_row_qry = gw_dash_first("SELECT tbl_contract.*,tbl_checklist_history.*,tbl_call_checklist.* FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = tbl_checklist_history.checlist_his_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id WHERE tbl_contract.contract_id IS NOT NULL AND tbl_checklist_history.history_unit=".$un_row_qry['uid']." AND tbl_checklist_history.history_status IN ('".$his_ststs."')")) {
                        $con_url = WEB_URL . "booking/booking_list_final.php?checklist_id=".$con_row_qry['checklist_forin_id'];
                        $add_deal_url = WEB_URL . "booking/add_deal.php?unit=".$un_row_qry['uid'];

                        if(isset($con_row_qry['contract_message']) && $con_row_qry['contract_message']) {
                          echo $con_row_qry['contract_message'];                            
                        }
                      } ?>
                    </td>
                  </tr>
                <?php } 
              }
            ?>
          </tbody>
        </table>
      </div>
      <!-- /.box-body -->
    </div>
  </div>


  <div id="Occupancy_View" class="tab-pane fade">
    <?php 
      $ov_form_url = WEB_URL . "dashboard.php#Occupancy_View";
      $ov_date = gw_date('Y-m-d'); 
      $ov_srh_complex = '';
      $ov_srh_sub_divis = '';
      $ov_srh_unit = '';
      $ov_srh_unit_profie = '';
      $ov_srh_unit_status = '';
      $ov_week_array = [];
      $week_units = [];

      $ov_cpx_val = "All";
      $ov_sud_val = "All";
      $ov_upl_val = "All";

      if(isset($_GET['ov_date']) && $_GET['ov_date']) {
        $ov_date = gw_date('Y-m-d', gw_strtotime($_GET['ov_date']));
      }

      if(isset($_GET['ov_srh_complex']) && $_GET['ov_srh_complex']) {
        $ov_srh_complex = $_GET['ov_srh_complex'];

                if($fil_buildrow = gw_dash_first("SELECT bldid, name FROM tbl_add_building_info WHERE tbl_add_building_info.bldid=".$_GET['ov_srh_complex'])){
          $ov_cpx_val = $fil_buildrow['name'];
        }
      }

      if(isset($_GET['ov_srh_sub_divis']) && $_GET['ov_srh_sub_divis']) {
        $ov_srh_sub_divis = $_GET['ov_srh_sub_divis'];

                if($fil_sd_row = gw_dash_first("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_floor_id = '".$_GET['ov_srh_sub_divis']."'")){
          $ov_sud_val = $fil_sd_row['floor_no'];
        }
      }

      if(isset($_GET['ov_srh_unit']) && $_GET['ov_srh_unit']) {
        $ov_srh_unit = $_GET['ov_srh_unit'];
      }

      if(isset($_GET['ov_srh_unit_profie']) && $_GET['ov_srh_unit_profie']) {
        $ov_srh_unit_profie = $_GET['ov_srh_unit_profie'];

                if($fil_pfl_row = gw_dash_first("SELECT * FROM unit_profiles WHERE unit_profiles.unit_profile_id=".$_GET['ov_srh_unit_profie'])){
          $ov_upl_val = $fil_pfl_row['profile_name'];
        }
      }

      if(isset($_GET['ov_srh_unit_status']) && $_GET['ov_srh_unit_status']) {
        $ov_srh_unit_status = $_GET['ov_srh_unit_status'];
      }

      $his_ststs = ['confirmed', 'reserved'];
      $his_ststs = gw_implode("','", $his_ststs);

      $avls_ststs = [0,2];
      $avls_ststs = gw_implode("','", $avls_ststs);

      $ts = gw_strtotime($ov_date);
      $start = (gw_num(gw_date('w', $ts)) == 0) ? $ts : gw_strtotime('next sunday', $ts);
      // $start = $ts;
      $ov_srt_date = gw_date('Y-m-d', $start);
      $ov_end_date = gw_date('Y-m-d', gw_strtotime('next saturday', $start));
      // $ov_week_array = array('Sun' => date('Y-m-d', $start), 'Mon' => date('Y-m-d', strtotime('next monday', $start)), 'Tue' => date('Y-m-d', strtotime('next tuesday', $start)), 'Wed' => date('Y-m-d', strtotime('next wednesday', $start)), 'Thu' => date('Y-m-d', strtotime('next thursday', $start)), 'Fri' => date('Y-m-d', strtotime('next friday', $start)), 'Sat' => date('Y-m-d', strtotime('next saturday', $start)));

      $period = new DatePeriod(
          new DateTime($ov_date),
          new DateInterval('P1D'),
          6
      );

      foreach ($period as $day)
      {
          $ov_week_array[$day->format('D')] = $day->format('Y-m-d');
      }
    ?>

    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">Occupancy View</h3>
      </div>
      <form action="<?php echo $ov_form_url; ?>" method="get" enctype="multipart/form-data">
        <div class="box-body" style="padding:20px;">
          <div class="form-group" style="width:24%;">
            <label for="ov_srh_complex">Complex :</label>
            <select id="ov_srh_complex" name="ov_srh_complex" class="gj_ov_srh_complex form-control">
                <option value="">All</option>
                <option value="">Select Complex</option>
                  <?php
                                      foreach (gw_dash_rows("SELECT bldid, name FROM tbl_add_building_info WHERE $dashboard_building_condition ORDER BY name ASC") as $buildrow){ ?>
                    <option <?php if(gw_eq($buildrow['bldid'] , $ov_srh_complex)) { echo "selected"; } ?> value="<?= $buildrow['bldid'] ?>"><?= $buildrow['name'] ?></option>
                  <?php
                    }
                    ?>
            </select>
          </div>

          <div class="form-group" style="width:24%;">
            <input type="hidden" name="ov_srh_sub_divis_hdn" value="<?php echo $ov_srh_sub_divis; ?>" class="gj_ov_srh_sub_divis_hdn">

            <label for="ov_srh_sub_divis">Sub Division :</label>
            <select id="ov_srh_sub_divis" name="ov_srh_sub_divis" class="gj_ov_srh_sub_divis form-control">
              <option value="">All</option>
              <option value="">Select Sub Division</option>
            </select>
          </div>

          <!-- <div class="form-group">
            <input type="hidden" name="ov_srh_unit_hdn" value="<?php echo $ov_srh_unit; ?>" class="gj_ov_srh_unit_hdn">

            <label for="ov_srh_unit">Unit :</label>
            <select id="ov_srh_unit" name="ov_srh_unit" class="gj_ov_srh_unit form-control">
              <option value="">All</option>
              <option value="">Select Unit</option>
            </select>
          </div> -->

          <div class="form-group" style="width:24%;">
            <label for="ov_srh_unit_profie">Unit Profile :</label>
            <select id="ov_srh_unit_profie" name="ov_srh_unit_profie" class="gj_ov_srh_unit_profie form-control">
                <option value="">Select Profile</option>
                  <?php                   foreach (gw_dash_rows("SELECT * FROM unit_profiles order by profile_name asc") as $u_p_row){ ?>
                    <option <?php if(gw_eq($u_p_row['unit_profile_id'] , $ov_srh_unit_profie)) { echo "selected"; } ?> value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                  <?php } ?>
            </select>
          </div>

          <!-- <div class="form-group">
            <label for="ov_srh_unit_status">Status :</label>
            <select id="ov_srh_unit_status" name="ov_srh_unit_status" class="gj_ov_srh_unit_status form-control">
                <option value="">Select Status</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 1) { echo "selected"; } ?> value="1">AVAILABLE</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 2) { echo "selected"; } ?> value="2">Tenanted</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 3) { echo "selected"; } ?> value="3">OOO-</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 4) { echo "selected"; } ?> value="4">Reserved</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 5) { echo "selected"; } ?> value="5">In House Guest</option>
                
            </select>
          </div> -->

          <div class="form-group" style="width:24%;">
            <label for="ov_srh_complex">Date :</label>
            <input type="date" name="ov_date" value="<?php echo $ov_date; ?>" class="gj_ov_date form-control">
          </div>
          
          <input type="hidden" name="act_tab" value="Occupancy_View">

          <div class="form-group fars buttonrightclass" style="width:100% !important; display:flex; justify-content:center; align-items:center;"> 
            <input type="submit" value="Submit" class="table-form-save-btn ouis ppp"/>
          </div>

          <!-- <div class="form-group">
            <label for="ov_srh_unit_profie">Unit Profile :</label>
            <select id="ov_srh_unit_profie" name="ov_srh_unit_profie" class="gj_ov_srh_unit_profie form-control">
                <option value="">Select Profile</option>
                  <?php                   foreach (gw_dash_rows("SELECT * FROM unit_profiles order by profile_name asc") as $u_p_row){ ?>
                    <option <?php if(gw_eq($u_p_row['unit_profile_id'] , $ov_srh_unit_profie)) { echo "selected"; } ?> value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                  <?php } ?>
            </select>
          </div> -->

          <!-- <div class="form-group">
            <label for="ov_srh_unit_status">Status :</label>
            <select id="ov_srh_unit_status" name="ov_srh_unit_status" class="gj_ov_srh_unit_status form-control">
                <option value="">Select Status</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 1) { echo "selected"; } ?> value="1">AVAILABLE</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 2) { echo "selected"; } ?> value="2">Tenanted</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 3) { echo "selected"; } ?> value="3">OOO-</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 4) { echo "selected"; } ?> value="4">Reserved</option>
                <option <?php if(gw_num($ov_srh_unit_status) == 5) { echo "selected"; } ?> value="5">In House Guest</option>
                
            </select>
          </div> -->
        </div>
      </form>

      <div class="gj_occ_vw_div text-right" style="paddingright:22px;">
        <button type="button" class="btn btn-info gj_ovw_mail margin-botom-30" style="margin-bottom: -40px;" data-toggle="modal" data-target="#gj_ov_mail_pop">Email</button>
        <button type="button" class="btn btn-primary gj_ovw_prnt margin-botom-30" style="margin-bottom: -40px;">Print</button>

        <div id="gj_ov_mail_pop" class="modal fade" role="dialog">
          <div class="modal-dialog">
              <!-- Modal content-->
              <div class="modal-content an_reson">
                  <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal">×</button>
                      <h4 class="modal-title">Send Mail on Occupancy View</h4>
                  </div>

                  <div class="modal-body gj_oosrbdy">
                      <form id="form_validation_ovm" action="" method="POST" class="form_validation_ovm" enctype="multipart/form-data">
                          <input type="email" name="ov_mail" class="gj_ov_mail" placeholder="Enter your Email">

                          <button type="button" class="btn btn-success gj_ovm_send">Send</button>
                      </form>
                  </div>

                  <div class="modal-footer">
                      <div class="row">
                          <div class="col-md-12">
                              <div class="gj_ce_but_div text-right">
                                  <button data-dismiss="modal" type="button" class="btn btn-primary">Close</button>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      </div>

      <!-- <div class="gj_det_sv_color text-right">
        <label class="gj_sv_detcolor"><span class="gj_sv_detcol_avl">AVL</span> AVAILABLE</label>
        <label class="gj_sv_detcolor"><span class="gj_sv_detcol_ten">TEN</span> Tenanted</label>
        <label class="gj_sv_detcolor"><span class="gj_sv_detcol_res">RES</span> Reserved</label>
        <label class="gj_sv_detcolor"><span class="gj_sv_detcol_ooo">OOO</span> OOO-</label>
        <label class="gj_sv_detcolor"><span class="gj_sv_detcol_inh">INH</span> In House Guest</label>
      </div> -->

      <?php  
        $ov_com_qry = '';
        $ov_sud_qry = '';
        $ov_unt_qry = '';
        $ov_prf_qry = '';
        $ov_sts_qry = '';

        $Occupancy_perc = [];

        if(isset($ov_srh_complex) && $ov_srh_complex) {
          $ov_com_qry=" AND tbl_add_unit.building_id='".$ov_srh_complex."'";
        }

        if(isset($ov_srh_sub_divis) && $ov_srh_sub_divis) {
          $ov_sud_qry=" AND tbl_building_floor.building_floor_id='".$ov_srh_sub_divis."'";
        }

        /*if(isset($ov_srh_unit) && $ov_srh_unit) {
          $ov_unt_qry=" AND tbl_add_unit.uid='".$ov_srh_unit."'";
        }*/

        if(isset($_GET['ov_srh_unit_profie']) && $_GET['ov_srh_unit_profie']) {
          $ov_prf_qry=" AND tbl_add_unit.unit_profile_id='".$_GET['ov_srh_unit_profie']."'";
        }

        /*if(isset($_GET['ov_srh_unit_status']) && $_GET['ov_srh_unit_status']) {
          $ov_sts_qry=" AND tbl_add_unit.availability_status='".$_GET['ov_srh_unit_status']."'";
        }*/
      ?>

      <div class="gj_occp_vw_sec" id="gj_occp_vw_sec">
        <div class="gj_filt_val text-center" style="margin-left:22px; display:flex; align-items:center; gap:10px">
          <span style="padding:7px 15px ;" class="gj_comx_f_val">Complex : <?php echo $ov_cpx_val; ?></span>
          <span style="padding:7px 15px ;" class="gj_sudn_f_val">Sub Division : <?php echo $ov_sud_val; ?></span>
          <span style="padding:7px 15px ;" class="gj_unpl_f_val">Unit Profile : <?php echo $ov_upl_val; ?></span>
        </div>

        <div class="gj_net_val_div1 text-center" style="float:left; margin-left:10px;">
          <?php  
            $net_tt_avl_room = 0;
            $net_act_room = 0;
            $net_act_room_zz = [];

                        foreach (gw_dash_rows("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $ov_tot_rm_row) {
                            if($ck_ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry)) {  } else {
                if(isset($net_act_room_zz[$ov_tot_rm_row['unit_id']]) && $net_act_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
                  $net_act_room_zz[$ov_tot_rm_row['unit_id']] = 1;
                  $net_act_room = gw_num($net_act_room) + 1;
                }
              }
            }

          ?>
          <div class="gj_net_act_rooms gj_net_cmn">Net Active Rooms : <?php echo $net_act_room; ?></div>

          <?php  
            $net_in_act_room = 0;
            $net_in_act_room_zz = [];

                        foreach (gw_dash_rows("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status = 0 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $ov_tot_rm_row) {
              if(isset($net_in_act_room_zz[$ov_tot_rm_row['unit_id']]) && $net_in_act_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
                $net_in_act_room_zz[$ov_tot_rm_row['unit_id']] = 1;
                $net_in_act_room = gw_num($net_in_act_room) + 1;
              }
            }

          ?>
          <div class="gj_net_in_act_rooms gj_net_cmn">Net Inactive Rooms : <?php echo $net_in_act_room; ?></div>

          <?php  
            $net_ooo_room = 0;
            $net_ooo_room_zz = [];

                        foreach (gw_dash_rows("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status = 2 AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $ov_tot_rm_row) {
              if(isset($net_ooo_room_zz[$ov_tot_rm_row['unit_id']]) && $net_ooo_room_zz[$ov_tot_rm_row['unit_id']]) { } else {
                $net_ooo_room_zz[$ov_tot_rm_row['unit_id']] = 1;
                $net_ooo_room = gw_num($net_ooo_room) + 1;
              }
            }

            $net_tt_avl_room = gw_num($net_act_room) - gw_num($net_in_act_room) - gw_num($net_ooo_room);
          ?>
          <div class="gj_net_ooo_rooms gj_net_cmn">Net OOO : <?php echo $net_ooo_room; ?></div>
        </div>

        <div class="gj_net_val_div2 text-center" style="float:left;">
          <?php  
            $net_ten_room = 0;
            $net_ten_room_zz = [];
            $now=gw_date('Y-m-d', gw_strtotime($ov_date));

            $tenan_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                            foreach (gw_dash_rows($tenan_res_qry) as $tenan_row){
                                $row_history = gw_dash_first("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$tenan_row['call_checklist_id']);

                $row_contract= array();
                if($row_history) {
                                    $row_contract = gw_dash_first("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                }

                if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
                  if(isset($row_contract['contract_check_out']) && gw_rel($now , '<=',  gw_date('Y-m-d', gw_strtotime($row_contract['contract_check_out'])))) {
                                        if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'")) {
                                            if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                        $net_ten_room = gw_num($net_ten_room) + 1;
                      }
                    }
                  }
                }
              }

            /*            foreach (gw_dash_rows("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=2") as $unt_row_qry){
                            if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry)) {
                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                  $net_ten_room = $net_ten_room + 1;
                }
              }
            }*/

          ?>
          <div class="gj_net_ten_rooms gj_net_cmn">Tenanted : <?php echo $net_ten_room; ?></div>

          <?php  
            $net_rerv_room = 0;
            $net_rerv_room_zz = [];

            if(gw_rel(gw_date('Y-m-d') , '<=',  $ov_chk_date)) {
              $resv_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                            foreach (gw_dash_rows($resv_res_qry) as $resv_row){
                                $row_history = gw_dash_first("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$resv_row['call_checklist_id']);

                if(isset($row_history['history_status']) && $row_history['history_status'] == "reserved") {
                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'")) {
                                        if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                      $net_rerv_room = gw_num($net_rerv_room) + 1;
                    }
                  }
                }
              }
            }

            /*            foreach (gw_dash_rows("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=4") as $unt_row_qry){
                            if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry)) {
                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                  $net_rerv_room = $net_rerv_room + 1;
                }
              }
            }*/

          ?>
          <div class="gj_net_rerv_rooms gj_net_cmn">Reserved : <?php echo $net_rerv_room; ?></div>

          <?php  
            $net_ooo_room = 0;
            $net_ooo_room_zz = [];

                        foreach (gw_dash_rows("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=3") as $unt_row_qry){
                            if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry)) {
                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                  $net_ooo_room = gw_num($net_ooo_room) + 1;
                }
              }
            }

          ?>
          <!-- <div class="gj_net_ooo_rooms gj_net_cmn">OOO- : <?php echo $net_ooo_room; ?></div> -->

          <?php  
            $net_inh_room = 0;
            $net_inh_room_zz = [];

            $inh_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                        foreach (gw_dash_rows($inh_res_qry) as $inh_row){
                            $row_history = gw_dash_first("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$inh_row['call_checklist_id']);

              $row_contract= array();
              if($row_history) {
                                $row_contract = gw_dash_first("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
              }

              if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
                if(isset($row_contract['inhouse_status']) && gw_num($row_contract['inhouse_status']) == 1) {
                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'")) {
                                        if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                      $net_inh_room = gw_num($net_inh_room) + 1;
                    }
                  }
                }
              }
            }

            /*            foreach (gw_dash_rows("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=5") as $unt_row_qry){
                            if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry)) {
                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                  $net_inh_room = $net_inh_room + 1;
                }
              }
            }*/

          ?>
          <div class="gj_net_inh_rooms gj_net_cmn">Inhouse : <?php echo $net_inh_room; ?></div>

          <?php  
            $net_avl_room = 0;
            $net_avl_room_zz = [];

            /*$avl_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                        foreach (gw_dash_rows($avl_res_qry) as $avl_row){
                            $row_history = gw_dash_first("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$avl_row['call_checklist_id']);

              $row_contract= array();
              if($row_history) {
                                $row_contract = gw_dash_first("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
              }

              if(($row_contract['contract_extension'] != 2) && ($row_contract['c_status'] != 3)){
                if(isset($row_contract['contract_check_out']) && $now > date('Y-m-d', strtotime($row_contract['contract_check_out']))) {
                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'")) {
                                        if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                      $net_avl_room = $net_avl_room + 1;
                    }
                  }
                }
              } else if($row_contract['contract_extension'] == 2){
                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'")) {
                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                    $net_avl_room = $net_avl_room + 1;
                  }
                }
              }
            }*/

            /*            foreach (gw_dash_rows("SELECT tbl_add_unit.* FROM tbl_add_unit WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=1") as $unt_row_qry){
                            if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry)) {
                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                  $net_avl_room = $net_avl_room + 1;
                }
              }
            }*/

            $net_avl_room = gw_num($net_tt_avl_room) - (gw_num($net_ten_room) + gw_num($net_rerv_room) + gw_num($net_inh_room));
          ?>
          <div class="gj_net_avl_rooms gj_net_cmn">Available : <?php echo $net_avl_room; ?></div>
        </div>

        <div class="gj_sty_vw_sec table-responsive anztablez ankadziepidz" style="width:100%;">
          <table class="table table-striped dt-responsive">
            <thead>
              <tr>
                <th class="gj_sv_hdng gj_ov_mon_yr">
                  <span><?php echo gw_date('M', gw_strtotime($ov_date)); ?></span>
                  <p><?php echo gw_date('Y', gw_strtotime($ov_date)); ?></p>
                </th>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $wakey => $wavalue) { 
                    /*$hs_date_qry=" AND DATE(tbl_add_unit.added_date)='".$wavalue."'";
                
                    $resultset = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN unit_profiles ON unit_profiles.unit_profile_id = tbl_add_unit.unit_profile_id WHERE tbl_add_unit.uid IS NOT NULL".$hs_date_qry,$link);
                    while( $rows = mysqli_fetch_assoc($resultset) ) {
                      $week_units[$wavalue][] = $rows;
                    }*/
                    ?>

                    <?php if(gw_eq($ov_date , $wavalue)) { ?>
                      <th class="gj_sv_hdng gj_sv_curdate_th">
                        <span><?php echo $wakey; ?></span>
                        <p><?php echo gw_date('d', gw_strtotime($wavalue)); ?></p>
                      </th>
                    <?php } else { ?>
                      <th class="gj_sv_hdng">
                        <span><?php echo $wakey; ?></span>
                        <p><?php echo gw_date('d', gw_strtotime($wavalue)); ?></p>
                      </th>
                    <?php } ?>
                  <?php } 
                } ?>
              </tr>
            </thead>

            <tbody>
              <?php  
                $total_rooms = 0; 
                                if($tot_rm_row = gw_dash_first("SELECT COUNT(*) FROM tbl_add_unit")) {
                  $total_rooms = $tot_rm_row[0];
                }
              ?>              

              <!-- <tr>
                <td class="gj_sv_unt_clr">
                  <span>Total Rooms</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_total_rooms = 0;
                    $tot_rms = []; 

                                        foreach (gw_dash_rows("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $ov_tot_rm_row) {
                      if(isset($tot_rms[$ov_tot_rm_row['unit_id']]) && $tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        $tot_rms[$ov_tot_rm_row['unit_id']] = 1;
                        $ov_total_rooms = gw_num($ov_total_rooms) + 1;
                      }
                    }

                    if(isset($Occupancy_perc[$ov_chk_date]['tots']) && $Occupancy_perc[$ov_chk_date]['tots']) {
                      $Occupancy_perc[$ov_chk_date]['tots'] = gw_num($Occupancy_perc[$ov_chk_date]['tots']) + gw_num($ov_total_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['tots'] = $ov_total_rooms; 
                    }
                    ?>
                    <td><?php echo $ov_total_rooms; ?></td>
                  <?php } 
                } ?>
              </tr> -->

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Active Units</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_tt_act_rooms = 0;
                    $tt_tot_rms = []; 

                                        foreach (gw_dash_rows("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $ov_tot_rm_row) {
                                            if($ck_ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry)) {  } else {
                        if(isset($tt_tot_rms[$ov_tot_rm_row['unit_id']]) && $tt_tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                          $tt_tot_rms[$ov_tot_rm_row['unit_id']] = 1;
                          $ov_tt_act_rooms = gw_num($ov_tt_act_rooms) + 1;
                        }
                      }
                    }

                    if(isset($Occupancy_perc[$ov_chk_date]['tt_avl']) && $Occupancy_perc[$ov_chk_date]['tt_avl']) {
                      $Occupancy_perc[$ov_chk_date]['tt_avl'] = gw_num($Occupancy_perc[$ov_chk_date]['tt_avl']) + gw_num($ov_tt_act_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['tt_avl'] = $ov_tt_act_rooms; 
                    }
                    ?>
                    <td><?php echo $ov_tt_act_rooms; ?></td>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Inactive Units</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_ina_tt_rooms = 0;
                    $ina_tlt_rms = []; 

                                        foreach (gw_dash_rows("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status = 0 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $ov_tot_rm_row) {
                      if(isset($ina_tlt_rms[$ov_tot_rm_row['unit_id']]) && $ina_tlt_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        $ina_tlt_rms[$ov_tot_rm_row['unit_id']] = 1;
                        $ov_ina_tt_rooms = gw_num($ov_ina_tt_rooms) + 1;
                      }
                    }
                    ?>
                    <td><?php echo $ov_ina_tt_rooms; ?></td>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>OOO</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_tol_ooo_rooms = 0;
                    $tt_ooo_rms = []; 

                                        foreach (gw_dash_rows("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status = 2 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $ov_tot_rm_row) {
                      if(isset($tt_ooo_rms[$ov_tot_rm_row['unit_id']]) && $tt_ooo_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        $tt_ooo_rms[$ov_tot_rm_row['unit_id']] = 1;
                        $ov_tol_ooo_rooms = gw_num($ov_tol_ooo_rooms) + 1;
                      }
                    }
                    ?>
                    <td><?php echo $ov_tol_ooo_rooms; ?></td>
                  <?php } 
                } ?>
              </tr> 

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Net Units</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_net_rooms = 0;
                    $ov_ntt_act_rooms = 0;
                    $ntt_tot_rms = []; 

                                        foreach (gw_dash_rows("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $ov_tot_rm_row) {
                                            if($ck_ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry)) {  } else {
                        if(isset($ntt_tot_rms[$ov_tot_rm_row['unit_id']]) && $ntt_tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                          $ntt_tot_rms[$ov_tot_rm_row['unit_id']] = 1;
                          $ov_ntt_act_rooms = gw_num($ov_ntt_act_rooms) + 1;
                        }
                      }
                    }

                    $ov_ina_ntt_rooms = 0;
                    $ina_ntlt_rms = []; 

                                        foreach (gw_dash_rows("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status = 0 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $ov_tot_rm_row) {
                      if(isset($ina_ntlt_rms[$ov_tot_rm_row['unit_id']]) && $ina_ntlt_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        $ina_ntlt_rms[$ov_tot_rm_row['unit_id']] = 1;
                        $ov_ina_ntt_rooms = gw_num($ov_ina_ntt_rooms) + 1;
                      }
                    }

                    $ov_ntol_ooo_rooms = 0;
                    $ntt_ooo_rms = []; 

                                        foreach (gw_dash_rows("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status = 2 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $ov_tot_rm_row) {
                      if(isset($ntt_ooo_rms[$ov_tot_rm_row['unit_id']]) && $ntt_ooo_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        $ntt_ooo_rms[$ov_tot_rm_row['unit_id']] = 1;
                        $ov_ntol_ooo_rooms = gw_num($ov_ntol_ooo_rooms) + 1;
                      }
                    }

                    $ov_net_rooms = gw_num($ov_ntt_act_rooms) - gw_num($ov_ina_ntt_rooms) - gw_num($ov_ntol_ooo_rooms);

                    if(isset($Occupancy_perc[$ov_chk_date]['net_rms']) && $Occupancy_perc[$ov_chk_date]['net_rms']) {
                      $Occupancy_perc[$ov_chk_date]['net_rms'] = gw_num($Occupancy_perc[$ov_chk_date]['net_rms']) + gw_num($ov_net_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['net_rms'] = $ov_net_rooms; 
                    }
                    ?>
                    <td><?php echo $ov_net_rooms; ?></td>
                  <?php } 
                } ?>
              </tr>              

              <tr>
                <td colspan="8"></td>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Reserved</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_resv_rooms = 0;

                    if(gw_rel(gw_date('Y-m-d') , '<=',  $ov_chk_date)) {
                      $resv_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                                            foreach (gw_dash_rows($resv_res_qry) as $resv_row){
                                                $row_history = gw_dash_first("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$resv_row['call_checklist_id']);

                        if(isset($row_history['history_status']) && $row_history['history_status'] == "reserved") {
                                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'")) {
                                                        if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                              $ov_resv_rooms = gw_num($ov_resv_rooms) + 1;
                            }
                          }
                        }
                      }
                    }

                    /*                    foreach (gw_dash_rows("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=4".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $unt_row_qry){
                                            if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'")) {
                                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                          $ov_resv_rooms = $ov_resv_rooms + 1;
                        }
                      }
                    }*/

                    if(isset($Occupancy_perc[$ov_chk_date]['resv']) && $Occupancy_perc[$ov_chk_date]['resv']) {
                      $Occupancy_perc[$ov_chk_date]['resv'] = gw_num($Occupancy_perc[$ov_chk_date]['resv']) + gw_num($ov_resv_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['resv'] = $ov_resv_rooms; 
                    }
                    ?>
                    <td>
                      <span class="gj_res_sts"><?php echo $ov_resv_rooms; ?></span>
                    </td>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Tenanted</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $now=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_tenan_rooms = 0;

                    $tenan_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                                        foreach (gw_dash_rows($tenan_res_qry) as $tenan_row){
                                            $row_history = gw_dash_first("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$tenan_row['call_checklist_id']);

                      $row_contract= array();
                      if($row_history) {
                                                $row_contract = gw_dash_first("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                      }

                      if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
                        if(isset($row_contract['contract_check_out']) && gw_rel($now , '<=',  gw_date('Y-m-d', gw_strtotime($row_contract['contract_check_out'])))) {
                                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'")) {
                                                        if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$tenan_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                              $ov_tenan_rooms = gw_num($ov_tenan_rooms) + 1;
                            }
                          }
                        }
                      }
                    }

                    /*                    foreach (gw_dash_rows("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=2".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $unt_row_qry){
                                            if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'")) {
                                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                          $ov_tenan_rooms = $ov_tenan_rooms + 1;
                        }
                      }
                    }*/

                    if(isset($Occupancy_perc[$ov_chk_date]['tenan']) && $Occupancy_perc[$ov_chk_date]['tenan']) {
                      $Occupancy_perc[$ov_chk_date]['tenan'] = gw_num($Occupancy_perc[$ov_chk_date]['tenan']) + gw_num($ov_tenan_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['tenan'] = $ov_tenan_rooms; 
                    }
                    ?>
                    <td class="gj_td_tenx">
                      <span class="gj_ten_sts"><?php echo $ov_tenan_rooms; ?></span>
                    </td>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Inhouse</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_inh_rooms = 0;

                    $inh_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                                        foreach (gw_dash_rows($inh_res_qry) as $inh_row){
                                            $row_history = gw_dash_first("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$inh_row['call_checklist_id']);

                      $row_contract= array();
                      if($row_history) {
                                                $row_contract = gw_dash_first("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                      }

                      if(($row_history['history_status'] == "confirmed") && (gw_num($row_contract['contract_extension']) != 2) && (gw_num($row_contract['c_status']) != 3)){
                        if(isset($row_contract['inhouse_status']) && gw_num($row_contract['inhouse_status']) == 1) {
                                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'")) {
                                                        if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$inh_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                              $ov_inh_rooms = gw_num($ov_inh_rooms) + 1;
                            }
                          }
                        }
                      }
                    }

                    /*                    foreach (gw_dash_rows("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=5".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $unt_row_qry){
                                            if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'")) {
                                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                          $ov_inh_rooms = $ov_inh_rooms + 1;
                        }
                      }
                    }*/

                    if(isset($Occupancy_perc[$ov_chk_date]['inh']) && $Occupancy_perc[$ov_chk_date]['inh']) {
                      $Occupancy_perc[$ov_chk_date]['inh'] = gw_num($Occupancy_perc[$ov_chk_date]['inh']) + gw_num($ov_inh_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['inh'] = $ov_inh_rooms; 
                    }
                    ?>
                    <td class="gj_td_tenx">
                      <span class="gj_inh_sts"><?php echo $ov_inh_rooms; ?></span>
                    </td>
                  <?php } 
                } ?>
              </tr>

              <!-- <tr>
                <td class="gj_sv_unt_clr">
                  <span>OOO-</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_ooo_rooms = 0;
                    $tot_rms = []; 

                                        foreach (gw_dash_rows("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=3".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $unt_row_qry){
                                            if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'")) {
                                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                          $ov_ooo_rooms = gw_num($ov_ooo_rooms) + 1;
                        }
                      }
                    }

                    if(isset($Occupancy_perc[$ov_chk_date]['ooo']) && $Occupancy_perc[$ov_chk_date]['ooo']) {
                      $Occupancy_perc[$ov_chk_date]['ooo'] = gw_num($Occupancy_perc[$ov_chk_date]['ooo']) + gw_num($ov_ooo_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['ooo'] = $ov_ooo_rooms; 
                    }
                    ?>
                    <td class="gj_td_tenx">
                      <span class="gj_ooo_sts"><?php echo $ov_ooo_rooms; ?></span>
                    </td>
                  <?php } 
                } ?>
              </tr> -->

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Available Units</span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $now=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_avl_rooms = 0;

                    /*$avl_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                                        foreach (gw_dash_rows($avl_res_qry) as $avl_row){
                                            $row_history = gw_dash_first("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$avl_row['call_checklist_id']);

                      $row_contract= array();
                      if($row_history) {
                                                $row_contract = gw_dash_first("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                      }

                      if(($row_contract['contract_extension'] != 2) && ($row_contract['c_status'] != 3)){
                        if(isset($row_contract['contract_check_out']) && $now > date('Y-m-d', strtotime($row_contract['contract_check_out']))) {
                                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'")) {
                                                        if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                              $ov_avl_rooms = $ov_avl_rooms + 1;
                            }
                          }
                        }
                      } else if($row_contract['contract_extension'] == 2){
                                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'")) {
                                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                            $ov_avl_rooms = $ov_avl_rooms + 1;
                          }
                        }
                      }
                    }*/

                    /*                    foreach (gw_dash_rows("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=1".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $unt_row_qry){
                                            if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'")) {
                                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) {
                          // if(isset($tot_rms[$ov_tot_rm_row['unit_id']]) && $tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                          //   $tot_rms[$ov_tot_rm_row['unit_id']] = 1;
                          //   $ov_avl_rooms = $ov_avl_rooms + 1;
                          // }
                        } else {
                          $ov_avl_rooms = $ov_avl_rooms + 1;
                        }

                        // if(isset($tot_rms[$ov_tot_rm_row['unit_id']]) && $tot_rms[$ov_tot_rm_row['unit_id']]) { } else {
                        //   $tot_rms[$ov_tot_rm_row['unit_id']] = 1;
                        //   $ov_avl_rooms = $ov_avl_rooms + 1;
                        // }
                      }
                    }*/

                    $ov_avl_rooms = 0;
                    $ov_avl_rooms = gw_num($Occupancy_perc[$ov_chk_date]['net_rms']) - (gw_num($Occupancy_perc[$ov_chk_date]['resv']) + gw_num($Occupancy_perc[$ov_chk_date]['tenan']) + gw_num($Occupancy_perc[$ov_chk_date]['inh']));

                    if(isset($Occupancy_perc[$ov_chk_date]['avl']) && $Occupancy_perc[$ov_chk_date]['avl']) {
                      $Occupancy_perc[$ov_chk_date]['avl'] = gw_num($Occupancy_perc[$ov_chk_date]['avl']) + gw_num($ov_avl_rooms); 
                    } else {
                      $Occupancy_perc[$ov_chk_date]['avl'] = $ov_avl_rooms; 
                    }
                    ?>
                    <td class="gj_td_tenx">
                      <span class="gj_avl_sts"><?php echo $ov_avl_rooms; ?></span>
                    </td>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span></span>
                </td>

                <?php if(isset($ov_week_array) && gw_count($ov_week_array) != 0) { 
                  foreach ($ov_week_array as $ov_wakey => $ov_wavalue) { 
                    $ov_chk_date=gw_date('Y-m-d', gw_strtotime($ov_wavalue));
                    $ov_ob_avl_rooms = 0;

                    /*$avl_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                                        foreach (gw_dash_rows($avl_res_qry) as $avl_row){
                                            $row_history = gw_dash_first("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$avl_row['call_checklist_id']);

                      $row_contract= array();
                      if($row_history) {
                                                $row_contract = gw_dash_first("SELECT c.* FROM tbl_contract as c WHERE c.contract_booking_id = ".$row_history['checlist_his_id']." order by c.contract_booking_id Desc");
                      }

                      if(($row_contract['contract_extension'] != 2) && ($row_contract['c_status'] != 3)){
                        if(isset($row_contract['contract_check_out']) && $now > date('Y-m-d', strtotime($row_contract['contract_check_out']))) {
                                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'")) {
                                                        if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                              $ov_ob_avl_rooms = $ov_ob_avl_rooms + 1;
                            }
                          }
                        }
                      } else if($row_contract['contract_extension'] == 2){
                                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'")) {
                                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$avl_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                            $ov_ob_avl_rooms = $ov_ob_avl_rooms + 1;
                          }
                        }
                      }
                    }

                    $ov_ob_resv_rooms = 0;

                    $resv_res_qry = "SELECT a.*,b.floor_no,b.fid,tbl_add_unit.*, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_call_checklist as a left join tbl_add_agency as b on b.fid=a.agency left join tbl_checklist_history as c on c.checklist_forin_id=a.call_checklist_id left join tbl_add_unit on tbl_add_unit.uid=c.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = c.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = c.histor_building LEFT JOIN tbl_contract ON tbl_contract.contract_booking_id = c.checlist_his_id WHERE a.call_checklist_id IS NOT NULL".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry." order by a.call_checklist_id DESC";
                                        foreach (gw_dash_rows($resv_res_qry) as $resv_row){
                                            $row_history = gw_dash_first("SELECT a.* FROM tbl_checklist_history as a left join tbl_add_unit on tbl_add_unit.uid=a.history_unit WHERE a.checklist_forin_id = ".$resv_row['call_checklist_id']);

                      if(isset($row_history['history_status']) && $row_history['history_status'] == "reserved") {
                                                if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'")) {
                                                    if($ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$resv_row[uid]' AND unit_status_history.unit_status IN ('".$avls_ststs."')")) { } else {
                            $ov_ob_resv_rooms = $ov_ob_resv_rooms + 1;
                          }
                        }
                      }
                    }*/

                    /*$ov_ctt_act_rooms = 0;
                    $tt_act_rms = []; 

                                        foreach (gw_dash_rows("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status = 1 AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry) as $ov_tot_rm_row) {
                                            if($ck_ov_tot_rm_row = gw_dash_first("SELECT unit_status_history.* FROM unit_status_history LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = unit_status_history.unit_id LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id  WHERE unit_status_history.unit_status IN ('$avls_ststs') AND unit_id = '$ov_tot_rm_row[unit_id]' AND unit_status_history.from_date <= '$ov_date' AND unit_status_history.to_date >= '$ov_date'".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry)) {  } else {
                        if(isset($tt_act_rms[$ov_tot_rm_row['unit_id']]) && $tt_act_rms[$ov_tot_rm_row['unit_id']]) { } else {
                          $tt_act_rms[$ov_tot_rm_row['unit_id']] = 1;
                          $ov_ctt_act_rooms = $ov_ctt_act_rooms + 1;
                        }
                      }
                    } 

                    $ov_ctenan_rooms = 0;

                    $unt_result_qry = mysql_query("SELECT tbl_add_unit.* FROM tbl_add_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_add_unit.building_floor_id LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.building_floor_id WHERE tbl_add_unit.uid IS NOT NULL AND tbl_add_unit.availability_status=2".$ov_com_qry.$ov_sud_qry.$ov_unt_qry.$ov_prf_qry.$ov_sts_qry); 
                    while($unt_row_qry = mysql_fetch_array($unt_result_qry)){
                      $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]'");
                      if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) {
                        $ov_tot_rm_result = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id = '$unt_row_qry[uid]' AND unit_status_history.from_date <= '$ov_chk_date' AND unit_status_history.to_date >= '$ov_chk_date' AND unit_status_history.unit_status IN ('".$avls_ststs."')");
                        if($ov_tot_rm_row = mysql_fetch_array($ov_tot_rm_result)) { } else {
                          $ov_ctenan_rooms = $ov_ctenan_rooms + 1;
                        }
                      }
                    }*/ ?>

                    <?php 
                      $ob_sts = 0;
                      $ob_sts = gw_num($Occupancy_perc[$ov_chk_date]['net_rms']) - (gw_num($Occupancy_perc[$ov_chk_date]['resv']) + gw_num($Occupancy_perc[$ov_chk_date]['tenan']) + gw_num($Occupancy_perc[$ov_chk_date]['inh']));
                      // $ob_sts = $ov_ob_avl_rooms - $ov_ob_resv_rooms;
                      if(gw_num($ob_sts) > 0) {
                        echo '<td class="gj_not_over_book"> </td>';
                      } else {
                        echo '<td class="gj_over_book">Over Booked ('.$ob_sts.')</td>';
                      }
                    ?>
                  <?php } 
                } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Occupancy %</span>
                </td>

                <?php 
                $chk_weeks = [];

                if(gw_count($ov_week_array) != 0) {
                  foreach ($ov_week_array as $ovc_wakey => $ovc_wavalue) { 
                    $ovc_chk_date=gw_date('Y-m-d', gw_strtotime($ovc_wavalue));
                    gw_array_push($chk_weeks, $ovc_chk_date);
                  }
                  // print_r($Occupancy_perc);
                  if(isset($Occupancy_perc) && gw_count($Occupancy_perc) != 0) {
                    foreach ($Occupancy_perc as $opkey => $opvalue) {
                      if(gw_in_array($opkey, $chk_weeks)) {
                        $resv_val = 0;
                        $tena_val = 0;
                        $inho_val = 0;
                        $oooo_val = 0;
                        $avla_val = 0;
                        $tota_val = 0;
                        $tact_val = 0;
                        $netr_val = 0;

                        if(isset($opvalue['tots']) && $opvalue['tots']) {
                          $tota_val = $opvalue['tots'];
                        }

                        if(isset($opvalue['net_rms']) && $opvalue['net_rms']) {
                          $netr_val = $opvalue['net_rms'];
                        }

                        if(isset($opvalue['tt_avl']) && $opvalue['tt_avl']) {
                          $tact_val = $opvalue['tt_avl'];
                        }

                        if(isset($opvalue['resv']) && $opvalue['resv']) {
                          $resv_val = $opvalue['resv'];
                        }

                        if(isset($opvalue['tenan']) && $opvalue['tenan']) {
                          $tena_val = $opvalue['tenan'];
                        }

                        if(isset($opvalue['inh']) && $opvalue['inh']) {
                          $inho_val = $opvalue['inh'];
                        }

                        if(isset($opvalue['ooo']) && $opvalue['ooo']) {
                          $oooo_val = $opvalue['ooo'];
                        }

                        if(isset($opvalue['avl']) && $opvalue['avl']) {
                          $avla_val = $opvalue['avl'];
                        }

                        // $tot_occ = (($tena_val + $inho_val) / ($tota_val - $oooo_val)) * 100;
                        // $tot_occ = (($tena_val) / ($tact_val - $inho_val)) * 100;
                        $tot_occ = (gw_div((gw_num($tena_val) + gw_num($inho_val)) , ($netr_val))) * 100;
                        $tot_occ = gw_number_format((float)$tot_occ, 2, '.', '') .'%'; 

                        echo '<td><span class="gj_occpan">'.$tot_occ.'</span></td>';
                      }
                    }
                  }
                } else { ?>
                  <td><span class="gj_occpan_1">0.00%</span></td>
                  <td><span class="gj_occpan_2">0.00%</span></td>
                  <td><span class="gj_occpan_3">0.00%</span></td>
                  <td><span class="gj_occpan_4">0.00%</span></td>
                  <td><span class="gj_occpan_5">0.00%</span></td>
                  <td><span class="gj_occpan_6">0.00%</span></td>
                  <td><span class="gj_occpan_7">0.00%</span></td>
                <?php } ?>
              </tr>

              <tr>
                <td class="gj_sv_unt_clr">
                  <span>Net Occupancy %</span>
                </td>

                <?php 
                $chk_weeks = [];

                if(gw_count($ov_week_array) != 0) {
                  foreach ($ov_week_array as $ovc_wakey => $ovc_wavalue) { 
                    $ovc_chk_date=gw_date('Y-m-d', gw_strtotime($ovc_wavalue));
                    gw_array_push($chk_weeks, $ovc_chk_date);
                  }
                  // print_r($Occupancy_perc);
                  if(isset($Occupancy_perc) && gw_count($Occupancy_perc) != 0) {
                    foreach ($Occupancy_perc as $opkey => $opvalue) {
                      if(gw_in_array($opkey, $chk_weeks)) {
                        $resv_val = 0;
                        $tena_val = 0;
                        $inho_val = 0;
                        $oooo_val = 0;
                        $avla_val = 0;
                        $tota_val = 0;
                        $tact_val = 0;
                        $netr_val = 0;

                        if(isset($opvalue['tots']) && $opvalue['tots']) {
                          $tota_val = $opvalue['tots'];
                        }

                        if(isset($opvalue['net_rms']) && $opvalue['net_rms']) {
                          $netr_val = $opvalue['net_rms'];
                        }

                        if(isset($opvalue['tt_avl']) && $opvalue['tt_avl']) {
                          $tact_val = $opvalue['tt_avl'];
                        }

                        if(isset($opvalue['resv']) && $opvalue['resv']) {
                          $resv_val = $opvalue['resv'];
                        }

                        if(isset($opvalue['tenan']) && $opvalue['tenan']) {
                          $tena_val = $opvalue['tenan'];
                        }

                        if(isset($opvalue['inh']) && $opvalue['inh']) {
                          $inho_val = $opvalue['inh'];
                        }

                        if(isset($opvalue['ooo']) && $opvalue['ooo']) {
                          $oooo_val = $opvalue['ooo'];
                        }

                        if(isset($opvalue['avl']) && $opvalue['avl']) {
                          $avla_val = $opvalue['avl'];
                        }

                        // $tot_occ = (($tena_val + $inho_val) / ($tota_val - $oooo_val)) * 100;
                        // $tot_occ = (($tena_val) / ($tact_val - $inho_val)) * 100;
                        // $net_occ = (($tena_val) / ($netr_val - $inho_val)) * 100;
                        $net_occ = (gw_div(($tena_val) , ($netr_val))) * 100;
                        $net_occ = gw_number_format((float)$net_occ, 2, '.', '') .'%'; 

                        echo '<td><span class="gj_occpan">'.$net_occ.'</span></td>';
                      }
                    }
                  }
                } else { ?>
                  <td><span class="gj_occpan_1">0.00%</span></td>
                  <td><span class="gj_occpan_2">0.00%</span></td>
                  <td><span class="gj_occpan_3">0.00%</span></td>
                  <td><span class="gj_occpan_4">0.00%</span></td>
                  <td><span class="gj_occpan_5">0.00%</span></td>
                  <td><span class="gj_occpan_6">0.00%</span></td>
                  <td><span class="gj_occpan_7">0.00%</span></td>
                <?php } ?>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <!-- /.box-body -->
    </div>
  </div>
</div>
</section>
<script>
//   $( "#dropdown" ).select2();
//   $( function() {
    
//     $( "#slider-range" ).slider({
//       range: true,
//       min: <?php echo $minprices ?>,
//       max: <?php echo $maxprices ?>,
//       values: [<?php echo $minprices ?>, <?php echo $maxprices ?> ],
//       slide: function( event, ui ) {
//         $( "#amount" ).html( "$" + ui.values[ 0 ] + " - $" + ui.values[ 1 ] );
//         searchresults();
//       }
//     });
//     $( "#amount" ).html( "$" + $( "#slider-range" ).slider( "values", 0 ) +
//       " - $" + $( "#slider-range" ).slider( "values", 1 ) );

//   } );


</script>

<script type="text/javascript">
    var usr_table=$('.usr_table').DataTable( {
        dom: 'Bfrtip',
        buttons: [
          'csv', 'excel', 'pdf', 'print'
        ],
        aaSorting: [[0, 'desc']],
        select: true,
        
    } );

    $('#srh_complex').on( 'change', function () {
      // alert(this.value);
        usr_table
            .columns( 1 )
            .search( this.value )
            .draw();
    } );

    /*$('.gj_sv_srh_complex').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_sv_srh_unit_profie').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_sv_srh_unit_status').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_sv_date').on( 'change', function () {
      $(this).closest('form').submit();
    } );*/


    /*$('.gj_ov_srh_complex').on( 'change', function () {
      $(this).closest('form').submit();
    } );

    $('.gj_ov_date').on( 'change', function () {
      $(this).closest('form').submit();
    } );*/
</script>

<?php if(isset($_GET['act_tab']) && $_GET['act_tab'] == 'Stay_View') { ?>
  <script>
    // $('a[href="#Stay_View"]').tab('show');
    $(".tab-pane").removeClass("active in");
    $("#Stay_View").addClass("active in");
    $(".customclsassfornav li").removeClass("active");
    $("#Stay_View_id").addClass("active");
  </script>
<?php } else if(isset($_GET['act_tab']) && $_GET['act_tab'] == 'Status_View') { ?>
  <script>
    // $('a[href="#Stay_View"]').tab('show');
    $(".tab-pane").removeClass("active in");
    $("#Status_View").addClass("active in");
    $(".customclsassfornav li").removeClass("active");
    $("#Status_View_id").addClass("active");
  </script>
<?php } else if(isset($_GET['act_tab']) && $_GET['act_tab'] == 'Occupancy_View') { ?>
  <script>
    // $('a[href="#Stay_View"]').tab('show');
    $(".tab-pane").removeClass("active in");
    $("#Occupancy_View").addClass("active in");
    $(".customclsassfornav li").removeClass("active");
    $("#Occupancy_View_id").addClass("active");
  </script>
<?php } ?>

<script>
  $('body').on('click', '.gj_ovw_prnt', function(){
    var printContents = document.getElementById('gj_occp_vw_sec').innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;

    window.print();

    document.body.innerHTML = originalContents;
  });
</script>

<script>
  $(document).ready(function(){
    $('body').on('change', '#stv_srh_complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#stv_srh_sub_divis').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#stv_srh_sub_divis', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#stv_srh_unit').html(data);
           
          },
         
        });
    });

    if($('#stv_srh_complex').val()) {
      var buildid = $('#stv_srh_complex').val();
      var floor = $('.gj_stv_srh_sub_divis_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#stv_srh_sub_divis').html(data);
          
          if($('.gj_stv_srh_sub_divis_hdn').val()) {
            var floorid = $('.gj_stv_srh_sub_divis_hdn').val();
            var unit = $('.gj_stv_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#stv_srh_unit').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>

<script>
  $(document).ready(function(){
    $('body').on('change', '#sv_srh_complex', function(){
      var buildid = $(this).val();
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#sv_srh_sub_divis').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#sv_srh_sub_divis', function(){
          var floorid = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#sv_srh_unit').html(data);
           
          },
         
        });
    });

    if($('#sv_srh_complex').val()) {
      var buildid = $('#sv_srh_complex').val();
      var floor = $('.gj_sv_srh_sub_divis_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#sv_srh_sub_divis').html(data);
          
          if($('.gj_sv_srh_sub_divis_hdn').val()) {
            var floorid = $('.gj_sv_srh_sub_divis_hdn').val();
            var unit = $('.gj_sv_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#sv_srh_unit').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>

<script>
  $(document).ready(function(){
    $('body').on('change', '#ov_srh_complex', function(){
      var buildid = $(this).val();
      $('#ov_srh_sub_divis').html('<option value="">All</option>');
      $('#ov_srh_unit').html('<option value="">All</option>');
      if (!buildid) {
        return;
      }
       $.ajax({
      type: 'POST',
      url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
      data: {buildid : buildid},
      success: function(data){
        $('#ov_srh_sub_divis').html(data);
       
      },
     
    });
    });

    $('body').on('change', '#ov_srh_sub_divis', function(){
          var floorid = $(this).val();
          $('#ov_srh_unit').html('<option value="">All</option>');
          if (!floorid) {
            return;
          }
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#ov_srh_unit').html(data);
           
          },
         
        });
    });

    if($('#ov_srh_complex').val()) {
      var buildid = $('#ov_srh_complex').val();
      var floor = $('.gj_ov_srh_sub_divis_hdn').val();
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#ov_srh_sub_divis').html(data);
          
          if($('.gj_ov_srh_sub_divis_hdn').val()) {
            var floorid = $('.gj_ov_srh_sub_divis_hdn').val();
            var unit = $('.gj_ov_srh_unit_hdn').val();
            $.ajax({
              type: 'POST',
              url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
              
              data: {floorid : floorid, unit : unit, all : 'all'},
              success: function(data){
                $('#ov_srh_unit').html(data);
               
              },
             
            });
          }
        },
       
      });
    }
  });
</script>

<script>
  $('body').on('click', '.gj_ovm_send', function(){
      if($('.gj_ov_mail').val()) {
        var mail = $('.gj_ov_mail').val();

        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/mail_send_occupancy_view.php"; ?>',
          
          data: {mail : mail, type : 'mail_send_occupancy_view'},
          dataType:"json",
          success: function(data){
            if(data == 1) {
              alert('Mail Send successfully!');
              $('.gj_ov_mail').val('');
            } else {
              alert('Mail Send failed!');
            }    

            $('#gj_ov_mail_pop').modal('hide');
          },     
        });
      }
  });
  
  
</script>
<script>
function myFunction() {
  alert("I am an alert box!");
}
        
    // $('.toggle-btn').on('change', function() {
    //     if ($(this).is(':checked')) {
    //     switchStatus = $(this).is(':checked');
    //     alert(switchStatus);// To verify
    // }
    // else {
    //   switchStatus = $(this).is(':checked');
    //   alert(switchStatus);// To verify
    // }
    //     // var aid = $(this).data('id');
    //     // var status = $(this).is(':checked') ? 1 : 0;
    //     // window.location.href = 'dashboard.php?aid=' + aid + '&status=' + status;
    // });
//});
</script>


<!-- /.content -->
<?php include('footer.php'); ?>

<?php //} ?>
<!-- <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>calen_asset/css/calendar.css"> -->


<!-- <script src="<?php echo WEB_URL; ?>calen_asset/js/calendar.js"></script> -->
<!-- <script src="<?php echo WEB_URL; ?>calen_asset/js/events.js"></script> -->
