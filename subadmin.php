<?php require_once __DIR__ . '/php_compat.php';
include('header.php');
//include('customfunctions.php');
/*echo "<pre>";
print_r($_SESSION);
die();*/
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
include(ROOT_PATH.'language/'.$lang_code_global.'/lang_admin_dashboard.php');
/*count all sector for dashboard*/


$addinfo_accs = 'none';

if(isset($_GET['ad']) && $_GET['ad'] == 'acd'){
  $addinfo_accs = 'block';
  $msg = "Access Denied";
}

$form_url='';



$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'", $link);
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
if (isset($_GET['said']) && isset($_GET['status'])) {
    $said = intval($_GET['said']);
    $status = intval($_GET['status']);

    $query = "UPDATE tbl_sub_admin SET status = $status WHERE said = $said";
    $result = mysql_query($query);

    if (!$result) {
        die('Could not update data: ' . mysql_error());
    }

    // Optionally, you can redirect back to the dashboard without the parameters to avoid repeated updates on refresh
    header('Location: subadmin.php');
    exit;
}


$name = '';
$email = '';
$password = '';
$applicable_unit = '';
$branch_id = '';
$bname = '';
$contact = '';
$address = '';
$button_text = "Save Information";
$form_url = WEB_URL . "subadmin.php";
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
        
        $sqlcheckadmin = "SELECT * FROM tbl_add_admin WHERE dev_code IS NOT NULL ORDER BY aid DESC LIMIT 1";
        $checkadminres = mysql_query($sqlcheckadmin,$link);
        
        if ($checkadminres) {
            $row = mysql_fetch_assoc($checkadminres);
          
            $devCode = $row['dev_code'];
            $numericPart = preg_replace("/[^0-9]/", "", $devCode);

            $newNumericPart = (int)$numericPart + 1;
            $newDevCode = preg_replace("/[0-9]+/", str_pad($newNumericPart, gw_strlen($numericPart), "0", STR_PAD_LEFT), $devCode);

        }else{
            $newDevCode = "PMS_DEV#001";
        }
        
         $propert_ids =gw_implode(',', $_POST['property_ids']);


        $sql = "INSERT INTO `tbl_sub_admin`(`name`,`email`,`password`,`contactno`,`address`) VALUES ('$_POST[txtAdminName]','$_POST[txtAdminEmail]','$_POST[txtAdminPassword]','$_POST[txtcontact]','$_POST[txtaddress]')";
        //   echo $sql;die();
        mysql_query($sql, $link);
        $insert_id = mysql_insert_id($link);
    
      $sqlc = "SELECT * FROM `tbl_sub_admin` ORDER BY `aid` DESC LIMIT 1";
       $resultc = mysql_query($sqlc, $link);

        if ($resultc && mysql_num_rows($resultc) > 0) {
          $rowc = mysql_fetch_assoc($resultc);
         
          $insert_id = $rowc['aid'];
        }
       
        // Get unique developers from the selected properties and link them to the subadmin
        $unique_developers = array();
        foreach($_POST['property_ids'] as $property_name)
        { 
          // Find the developer (owner) for this property/building
          $dev_query = mysql_query("SELECT DISTINCT ownername FROM tbl_add_building_info WHERE name = '".mysql_real_escape_string($property_name)."'", $link);
          while($dev_row = mysql_fetch_array($dev_query)) {
            $developer_id = $dev_row['ownername'];
            if($developer_id && !gw_in_array($developer_id, $unique_developers)) {
              $unique_developers[] = $developer_id;
            }
          }
        }
        
        // Insert into dev_subadmins to link this subadmin to the developers
        foreach($unique_developers as $developer_id) {
          $sql_subadmin = "INSERT INTO `dev_subadmins`(`developer_id`, `subadmin_id`) VALUES ('$developer_id', '$insert_id')";
          mysql_query($sql_subadmin, $link);
        }
        
        //   $subject= "Esmart PMS - Developer Credentials";
        //   $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
        //   $headers.= "MIME-Version: 1.0\r\n";
        //   // $headers.= "From: $admin_email" . "\r\n";
        //   $headers.= "From: info@epenh.com" . "\r\n";
          
          
        //   $logo = WEB_URL."img/286-x-98.png";

        //   $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
        //       <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
        //       <div style="padding: 20px;background-color: #000;color: white;">
        //           <h2 style="color: white;margin-top: 0px;">'.$subject.'</h2>

                 

        //           <div>"sdfsdjafsa"</div>
        //           <p></p>
        //           <p>Thanks & Regards,</p>
        //           <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
        //       </div>
        //   </div>';

        //   /*if(mail('teamadsdev5@gmail.com',$subject,$txt,$headers)) { 
        //     $sr = 1;
        //     echo $txt;
        //   }*/

       
        //     if(mail("subodhmishra3707@gmail.com",$subject,$txt,$headers)) { 

        //       $url = WEB_URL . 'mails/manage_mail.php';
        //       header("Location: $url");
        //       // echo $txt;
        //     }
       
        mysql_close($link);
        redirectTo(WEB_URL . 'subadmin.php?m=add');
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
  
        $sql_update = "UPDATE `tbl_sub_admin` set name = '" . $_POST['txtAdminName'] . "',email = '" . $_POST['txtAdminEmail'] . "',password = '" . $_POST['txtAdminPassword'] . "',contactno = '" . $_POST['txtcontact'] . "',address = '" . $_POST['txtaddress'] . "' where said= '" . (int)$_POST['hdnSpid'] . "'";
        
        mysql_query($sql_update, $link);
        
        // Update properties: Delete old assignments and add new ones
        $subadmin_id = (int)$_POST['hdnSpid'];
        
        // Delete existing dev_subadmins entries for this subadmin
        mysql_query("DELETE FROM `dev_subadmins` WHERE `subadmin_id` = '$subadmin_id'", $link);
        
        // Get unique developers from the selected properties and link them to the subadmin
        $unique_developers = array();
        foreach($_POST['property_ids'] as $property_name)
        { 
          // Find the developer (owner) for this property/building
          $dev_query = mysql_query("SELECT DISTINCT ownername FROM tbl_add_building_info WHERE name = '".mysql_real_escape_string($property_name)."'", $link);
          while($dev_row = mysql_fetch_array($dev_query)) {
            $developer_id = $dev_row['ownername'];
            if($developer_id && !gw_in_array($developer_id, $unique_developers)) {
              $unique_developers[] = $developer_id;
            }
          }
        }
        
        // Insert new dev_subadmins entries
        foreach($unique_developers as $developer_id) {
          $sql_subadmin = "INSERT INTO `dev_subadmins`(`developer_id`, `subadmin_id`) VALUES ('$developer_id', '$subadmin_id')";
          mysql_query($sql_subadmin, $link);
        }
        
        mysql_close($link);
        redirectTo(WEB_URL . 'subadmin.php?m=up');
    }
}

if (isset($_GET['spid']) && $_GET['spid'] != '') {
    $result = mysql_query("SELECT *,a.added_date as p_added_date from tbl_sub_admin a where a.said= '" . (int)$_GET['spid'] . "'", $link);

    if ($row = mysql_fetch_array($result)) {
        $name = $row['name'];
        $email = $row['email'];
        $password = $row['password'];
        $applicable_unit = $row['applicable_unit'];
        $contact = $row['contactno'];
        $address = $row['address'];
        $assign_complex = $row['assign_complex'];
        $checkArrayValueAssign = gw_explode(',',$assign_complex);
        
        if ($row['profileimage'] != '') {
            $image_emp = WEB_URL . 'img/upload/' . $row['profileimage'];
            $img_track = $row['profileimage'];
        }
        //$exbranch = explode(',',$row['bid']);


        //$bname = $row['branch_name'];
        $button_text = "Update Information";
        $form_url = WEB_URL . "subadmin.php?spid=" . $_GET['spid'];
        $hval = $row['said'];
        
        // Get assigned properties/buildings for this subadmin
        $assigned_buildings = array();
        $dev_query = mysql_query("SELECT developer_id FROM dev_subadmins WHERE subadmin_id = '" . (int)$_GET['spid'] . "'", $link);
        $developer_ids = array();
        while($dev_row = mysql_fetch_array($dev_query)) {
          $developer_ids[] = $dev_row['developer_id'];
        }
        
        // Get all buildings owned by these developers
        if(!empty($developer_ids)) {
          $dev_ids_str = gw_implode(',', gw_array_map('intval', $developer_ids));
          $building_query = mysql_query("SELECT name FROM tbl_add_building_info WHERE ownername IN ($dev_ids_str)", $link);
          while($building_row = mysql_fetch_array($building_query)) {
            $assigned_buildings[] = $building_row['name'];
          }
        }
    }

}




?>
<!-- Content Header (Page header) -->
      <style type="text/css">
      .multiselect-container > li > a > label {
        color: #000 !important; 
    }

    .multiselect-container {
        max-height: 200px; 
        overflow-y: auto;
    }

    .multiselect-container::-webkit-scrollbar {
        width: 8px;
    }

    .multiselect-container::-webkit-scrollbar-thumb {
        background-color: #ccc;
        border-radius: 4px;
    }

    .multiselect-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .multiselect-container > li > a > label {
        display: flex;
        align-items: center;
    }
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

.dash-inp-bx input{
    border-radius: unset !important;
}
/*.dash-inp-bx label{*/
/*    font-size: 13px !important;*/
/*    font-weight: 700 !important;*/
/*    color: #222;*/
/*}*/
.dash-inp-bx span{
    background:#ff !important;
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
 .anemayanz span.gj_sel_reps_span  {
    width: 32%;
    display: inline-block;
    padding: 12px 20px 0px 0px;
    background: #fff !important;
    margin: 0px 10px 15px 0px;
    border: 1px solid #d2d6de;
    font-size:13px ;
    color:#222;
    font-weight:500;
    border-radius:5px;
}

  .rw-dsh-upld{
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap:wrap;
      gap:10px;
      padding:20px;
  }
  .sub-btn{
       border: none;
    outline: none;
    padding: 7px 15px;
    background-color: #cb4d4d !important;
    color: #fff !important;
    font-weight: 600;
    border-radius: 5px !important;
  }
  .tble-cstm tr th{
    background-color: rgb(62 97 140) ;
    color: #fff;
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
  .gj_str_ins_para{
      color:#ccc !important;
      
  }
  .dwnld-btn{
      padding:7px 20px;
      border-radius:10px;
      color:blue;
      background:#fff;
      text-decoration:none;
  }
  div.dt-buttons {
    position: relative;
    float: left;
    /*margin: 20px 0;*/
    margin-top:20px;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    margin: 30px 0;
    margin-top:50px;
}
.dt-none button.dt-button{
    background:#cb4d4d ;
}

.dt-none .dataTables_wrapper .dataTables_filter {
    margin:10px 0 !important;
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
 border-color: #2222226b !important;
}
.dt-none .dataTables_wrapper{
    overflow: unset !important;
    overflow-x: unset !important;
}

    </style>
 





<section>
    
        <section class="content-header">
        <h1 style="margin-left:40px;"> SubAdmin Setup </h1>
        <ol class="breadcrumb">
            <li><a href="<?php echo WEB_URL ?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
            <li class="active"><a href="<?php echo WEB_URL ?>setting/setting.php">Settings</a></li>
            <li class="active">Developer Setup</li>
        </ol>
        <div class="topbackplusadd">
            <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php"
               data-original-title="Back"><i class="fa fa-reply"></i></a>
        </div>
    </section>
    <!-- Main content -->
    <section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <div class="box-header">
                    <h3 class="box-title">SubAdmin Setup Form</h3>
                </div>
                <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post"
                      enctype="multipart/form-data" >
                    <div class="box-body bdr-0 input-main margin-top-50">
                        <div class="row ">
                            <div class="col-lg-4">
                                <div class="dash-inp-bx">
                                     <label for="txtAdminName">Name :</label>
                                      <input type="text" name="txtAdminName" id="txtAdminName" value="<?php echo $name; ?>"
                                         class="form-control"/>
                                </div>
                                
                            </div>
                            <div class="col-lg-4">
                                <div class="dash-inp-bx">
                                      <label for="txtAdminEmail">Email :</label>
                            <input type="text" name="txtAdminEmail" id="txtAdminEmail" value="<?php echo $email; ?>"
                                   class="form-control"/>
                                </div>
                                
                            </div>
                            <div class="col-lg-4">
                                <div class="dash-inp-bx">
                                    <label for="txtAdminPassword">Password :</label>
                            <input type="password" name="txtAdminPassword" value="<?php echo $password; ?>"
                                   id="txtAdminPassword" class="form-control"/>
                                </div>
                                
                            </div>
                            
                            <div class="col-lg-4"  style="margin-top:10px;">
                                <div class="dash-inp-bx">
                                      <label for="txtcontact">Contact No :</label>
                            <input type="number" name="txtcontact" value="<?php echo $contact; ?>" id="txtcontact"
                                   class="form-control"/>
                                </div>
                                
                            </div>
                            <div class="col-lg-4 "  style="margin-top:10px;">
                                <div class="dash-inp-bx">
                                      <label for="txtcontact">Address :</label>
                            <textarea name="txtaddress" class="form-control" style="max-height:40px !important;"><?php echo $address; ?></textarea>
                                </div>
                                
                            </div>
                            
                            <div class="col-lg-4 "  style="margin-top:10px;">
                                <div class="dash-inp-bx">
                                      <label for="property_dropdown">Property :</label>
                                      <select id="property_dropdown" name="property_ids[]" class="form-control" multiple>
                        <?php
                        $complax_result = mysql_query("SELECT b.*, b.name as complexname, b.address as b_address, o.name as develpername, o.* FROM tbl_add_building_info AS b LEFT JOIN tbl_add_admin AS o ON b.ownername = o.aid");
                        while ($crow = mysql_fetch_array($complax_result)) {
                            $selected = (isset($assigned_buildings) && gw_in_array($crow['complexname'], $assigned_buildings)) ? 'selected' : '';
                            echo '<option value="' . gw_htmlspecialchars($crow['complexname']) . '" ' . $selected . '>' . gw_htmlspecialchars($crow['complexname']) . '</option>';
                        }
                        ?>
                    </select>
                                </div>
                                
                            </div>
                        </div>
                        
                        <!--<div class="row "  style="margin-top:10px;">-->
                            
                           
                        <!--</div>-->
                      
                      <div class=" row " style="display:flex; align-items:flex-end;  flex-wrap:wrap;" >
                           
                        
                        <div class=" buttonrightclass" style="margin-top:20px;">
                            <input type="submit" name="submit" class="table-form-save-btn  ouis ppp"
                                   value="<?php echo $button_text; ?>"/>
                            &nbsp;
                            <input type="reset"
                                   onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/admin.php';"
                                   name="btnReset" id="btnReset" value="Reset" class="table-form-reset-btn ggis ouis ppp"/>
                        </div>
                      </div>
                    </div>
                    <input type="hidden" name="hdnSpid" value="<?php echo $hval; ?>"/>
                </form>

                <!-- /.box-body -->
                <?php
                $delinfo = 'none';
                $addinfo = 'none';
                $msg = "";
                if (isset($_GET['delid']) && $_GET['delid'] != '' && gw_num($_GET['delid']) > 0) {
                    if (gw_num($_SESSION['login_type']) != 5) {
                        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Developer Management'", $link);
                        if ($accs_row = mysql_fetch_array($accs_qry)) {
                            // print_r($accs_row);die();
                            if (gw_num($accs_row['delete']) == 1) {
                            } else {
                                redirectTo(WEB_URL . "dashboard.php?ad=acd");
                            }
                        } else {
                            redirectTo(WEB_URL . "dashboard.php?ad=acd");
                        }
                    }
                    //  $sqlx= "DELETE FROM `tbl_add_admin` WHERE aid = ".$_GET['delid'];
                    //  mysql_query($sqlx,$link);
                    //  $delinfo = 'block';

//   $sqlx= "DELETE t1,t2,t3,t4
// FROM tbl_add_admin t1
// INNER JOIN tbl_add_building_info t2 ON t1.aid = t2.ownername
// INNER JOIN tbl_building_floor t3 ON t2.bldid = t3.building_id
// INNER JOIN tbl_add_unit t4 ON t3.building_floor_id = t4.building_floor_id
// WHERE t1.aid=".$_GET['delid'];

                    $sqlx = "DELETE 
FROM tbl_sub_admin 
WHERE said=" . $_GET['delid'];

                    mysql_query($sqlx, $link);
                    $delinfo = 'block';

                }
                if (isset($_GET['m']) && $_GET['m'] == 'add') {
                    $addinfo = 'block';
                    $msg = "Sub admin added Successfully";
                }
                if (isset($_GET['m']) && $_GET['m'] == 'up') {
                    $addinfo = 'block';
                    $msg = "Updated Admin Information Successfully";
                }
               
                $recordExit =   $_SESSION['recordExit'];
               if($recordExit=="yes")
               {
                  $recordinfo = 'block';
                  $msg = "Property Database already connected";
                  unset($_SESSION['recordExit']);
               }else{
                   $recordinfo= 'none';
               }
                
                ?>
                <!-- Main content -->
                <section class="content" style="padding:15px 0">
                    <!-- Full Width boxes (Stat box) -->
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i
                                            class="fa fa-close"></i></button>
                                <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
                                Deleted Developer Information Successfully.
                            </div>
                            
                             <div class="alert alert-danger alert-dismissable" style="display:<?php echo $recordinfo; ?>">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i
                                            class="fa fa-close"></i></button>
                               <?php echo $msg; ?>
                            </div>
                            <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
                                <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i
                                            class="fa fa-close"></i></button>
                                <h4><i class="icon fa fa-check"></i> Success!</h4>
                                <?php echo $msg; ?> </div>
                            <div class="box box-info ">
                                <div class="box-header">
                                    <h3 class="box-title">SubAdmin List</h3>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body bdr-0 input-main bdr-table dt-none  " >
                                    <table class="table sakotable table-bordered table-striped dt-responsive">
                                        <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact</th>
                                            <th style="display:none;">Active Units Per Complex</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                       $result = mysql_query("SELECT *,a.added_date as p_addted_date from tbl_sub_admin a  order by a.said DESC", $link);
                                        while ($row = mysql_fetch_array($result)) {
                                            $phpdate = gw_strtotime($row['p_addted_date']);
                                            $date = gw_date('d/m/Y H:i:s', $phpdate);
                                            $vbranch = gw_explode(',', $row['branch_id']);
                                            
                                            $newStatus = gw_num($row['status']) == 1 ? 0 : 1;
                                             $aClass = gw_num($row['status']) == 1 ? 'btn-success' : 'btn-danger';
                                             $aLbl = gw_num($row['status']) == 1 ? 'Enabled' : 'Disabled';
                                            ?>
                                            <tr>
                                                <td><?php echo $row['name']; ?></td>
                                                <td><?php echo $row['email']; ?></td>
                                                <td><?php echo $row['contactno'];
                                                    ?></td>
                                                <td style="display:none;"><?php echo $row['applicable_unit']; ?></td>
                                                <td style="display:flex; align-items:center; justify-content:center;"> 
                                                   <a href="subadmin.php?said=<?php echo $row['said']; ?>&status=<?php echo $newStatus; ?>" class="btn <?php echo $aClass; ?> tb-btn" ><?php echo $aLbl; ?></a>

                                                    <a class="btn btn-primary" data-toggle="tooltip" style="background :#5d7fd2 !important;"
                                                       href="<?php echo WEB_URL; ?>subadmin.php?spid=<?php echo $row['said']; ?>"
                                                       data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                                                
                                                </td>
                                            </tr>
                                        <?php }
                                        mysql_close($link); ?>
                                        </tbody>
                                        <tfoot>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact</th>
                                            <th style="display:none;">Active Units Per Complex</th>
                                            <th>Action</th>
                                        </tr>
                                        </tfoot>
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
</section>

<script>
  $( "#dropdown" ).select2();
  $( function() {
    
    $( "#slider-range" ).slider({
      range: true,
      min: <?php echo $minprices ?>,
      max: <?php echo $maxprices ?>,
      values: [<?php echo $minprices ?>, <?php echo $maxprices ?> ],
      slide: function( event, ui ) {
        $( "#amount" ).html( "$" + ui.values[ 0 ] + " - $" + ui.values[ 1 ] );
        searchresults();
      }
    });
    $( "#amount" ).html( "$" + $( "#slider-range" ).slider( "values", 0 ) +
      " - $" + $( "#slider-range" ).slider( "values", 1 ) );

  } );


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

    $(document).ready(function() {
        $('#property_dropdown').multiselect({
            includeSelectAllOption: true,
            nonSelectedText: 'Select Properties',
            enableFiltering: true,
            buttonWidth: '100%',
            maxHeight: 200 
        });
    });

</script>


<!-- /.content -->
<?php include('footer.php'); ?>

<?php } ?>
<!-- <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>calen_asset/css/calendar.css"> -->


<!-- <script src="<?php echo WEB_URL; ?>calen_asset/js/calendar.js"></script> -->
<!-- <script src="<?php echo WEB_URL; ?>calen_asset/js/events.js"></script> -->
