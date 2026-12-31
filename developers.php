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


$name = '';
$email = '';
$password = '';
$applicable_unit = '';
$branch_id = '';
$bname = '';
$contact = '';
$address = '';
$button_text = "Save Information";
$form_url = WEB_URL . "developers.php";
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
        

        //$branch = implode(',',$_POST['ddlBranch']);'".$image_url."'
        $sql = "INSERT INTO `tbl_add_admin`(`name`,`email`,`password`,`applicable_unit`,`contactno`,`address`,`profileimage`,`dev_code`,`assign_complex`) VALUES ('$_POST[txtAdminName]','$_POST[txtAdminEmail]','$_POST[txtAdminPassword]','$_POST[txtapplicable_unit]','$_POST[txtcontact]','$_POST[txtaddress]','$image_url','$newDevCode','$propert_ids')";
        //   echo $sql;die();
        mysql_query($sql, $link);
        $insert_id = mysql_insert_id($link);
    
      $sqlc = "SELECT * FROM `tbl_add_admin` ORDER BY `aid` DESC LIMIT 1";
       $resultc = mysql_query($sqlc, $link);

        if ($resultc && mysql_num_rows($resultc) > 0) {
          $rowc = mysql_fetch_assoc($resultc);
         
          $insert_id = $rowc['aid'];
        }
       
        foreach($_POST['property_ids'] as $property_code)
        { 
          $newCode = "PMS_DEV" . $insert_id . '_' . $property_code;
          $sql_dev = "INSERT INTO `dev_properties`(`developer_id`,`property_code`) VALUES ('$insert_id','$newCode')";
          mysql_query($sql_dev, $link);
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
        redirectTo(WEB_URL . 'developers.php?m=add');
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
        redirectTo(WEB_URL . 'developers.php?m=up');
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
        $assign_complex = $row['assign_complex'];
        $checkArrayValueAssign = gw_explode(',',$assign_complex);
        
        if ($row['profileimage'] != '') {
            $image_emp = WEB_URL . 'img/upload/' . $row['profileimage'];
            $img_track = $row['profileimage'];
        }
        //$exbranch = explode(',',$row['bid']);


        //$bname = $row['branch_name'];
        $button_text = "Update Information";
        $form_url = WEB_URL . "developers.php?id=" . $_GET['spid'];
        $hval = $row['aid'];
    }

}




?>
<!-- Content Header (Page header) -->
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
padding: 20px;
border-radius: 5px;
background-color: rgb(62 97 140);
border: 2px solid #fff;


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
    height: 180px;
    width: 140px;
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
  .model-detail-title{
      font-weight:600;
      color:#222;
      position:relative;
      
  }
  .model-detail-title::before{
      content:'';
      width:50px;
      height:3px;
      background:#364978 ;
      position:absolute;
      left:46%;
      bottom:-13px;
      
      
  }
        div.dt-buttons {
    position: relative;
    float: left;
    margin: 30px 0;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
    margin: 30px 0;
}
.row-model-cstm{
    display:flex;
    flex-direction:column;
    justify-content:flex-start;
    align-items:flex-start;
}
.row-model-cstm input , .row-model-cstm select{
    height:38px;
}
.sub-btn-2{
    border:none;
    outline:none;
    padding:7px 25px ;
    border-radius:30px;
    background:#364978 ;
    color:#fff;
    margin-top:150px !important;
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

.complex-inp{
    padding:15px;
    margin-top:25px;
    display:flex;
    flex-direction:column;
    justify-content:flex-start;
    align-items:flex-start; 
    background: rgb(62 97 140) !important;
    border-radius:4px;
}
.complex-inp input[type="checkbox"] {
  width:14px;
  height:14px;
  background-color:transparent !important;
  border:1px solid #fff;
  
  
}
.complex-inp-bx{
    display:flex;
    justify-content:center;
    align-items:center;
    flex-wrap:wrap;
    gap:7px;
    color:#fff;
    font-size:13px;
    font-weight:600;
    text-transform:capitalize;
    letter-spacing:0.5px;
}


    </style>
 





<section>
    
        <section class="content-header">
        <h1 style="margin-left:40px;"> Developer Setup </h1>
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
                    <h3 class="box-title">Developer Setup Form1</h3>
                </div>
                <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post"
                      enctype="multipart/form-data" style='padding:5px 25px;'>
                    <div class="box-body bdr-0">
                        <div class="row input-main">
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
                            <div class="col-lg-4 " style="margin-top:10px;">
                                <div class="dash-inp-bx">
                                    <label for="txtapplicable_unit">Available Unit Per Complex
                                :</label>
                            <input type="number" min="1" name="txtapplicable_unit"
                                   value="<?php echo $applicable_unit; ?>" id="txtapplicable_unit" class="form-control"
                                   required/>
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
                            <textarea name="txtaddress" class="form-control"><?php echo $address; ?></textarea>
                                </div>
                                
                            </div>
                            
                            
                        </div>
                        
                        <!--<div class="row "  style="margin-top:10px;">-->
                            
                           
                        <!--</div>-->
                      
                      <div class=" row " style="display:flex; align-items:flex-end; gap:30px; margin-top:10px; flex-wrap:wrap;" >
                            <div class="dash-upload-img-bx">
                            <label for="Prsnttxtarea">Upload Image :</label>
                            <img class="form-control" src="<?php echo $image_emp; ?>" 
                                 id="output"/>
                            <input type="hidden" name="img_exist" value="<?php echo $img_track; ?>"/>
                            <span class="btn btn-file btn btn-primary" id="file-input-label"><?php echo $_data['upload_image']; ?>
                              <input type="file" name="uploaded_file" onchange="loadFile(event)"/>
                            </span>
                        </div>
                        <div class="complex-inp"  >
                                 <label for="txtcontact" style="color:#fff;">Property :</label>
                            <div class="complex-inp-bx" > 
                                <?php
                                  
                                   $complax_result = mysql_query("SELECT b.*,b.name as complexname,b.address as b_address,o.name as develpername,o.* FROM tbl_add_building_info AS b LEFT JOIN tbl_add_admin AS o ON b.ownername = o.aid");
                                   
                            while($crow = mysql_fetch_array($complax_result))
                            {
                            ?>
                            
                              <input style=" color:#fff !important; font-size:13px !important; " type="checkbox" name="property_ids[]" value="<?php echo $crow['bldid']?>"  <?php if(gw_in_array($crow['bldid'],$checkArrayValueAssign))   echo 'checked'; ?>><?php echo $crow['complexname']?> &nbsp; &nbsp;
                            <?php
                            }
                            ?>
                            </div>
                            </div>
                        <div class=" buttonrightclass" style="margin-top:40px;">
                            <input type="submit" name="submit" class="sub-btn  ouis ppp"
                                   value="<?php echo $button_text; ?>"/>
                            &nbsp;
                            <input type="reset"
                                   onClick="javascript:window.location.href='<?php echo WEB_URL; ?>setting/admin.php';"
                                   name="btnReset" id="btnReset" value="Reset" class="sub-btn ggis ouis ppp"/>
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
FROM tbl_add_admin 
WHERE aid=" . $_GET['delid'];

                    mysql_query($sqlx, $link);
                    $delinfo = 'block';

                }
                if (isset($_GET['m']) && $_GET['m'] == 'add') {
                    $addinfo = 'block';
                    $msg = "Added Admin Information Successfully";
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
                <section class="content">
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
                                    <h3 class="box-title">Developer List</h3>
                                </div>
                                <!-- /.box-header -->
                                <div class="box-body bdr-0">
                                    <table class="table sakotable table-bordered table-striped dt-responsive">
                                        <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Contact</th>
                                            <th>Unit Per Complex</th>
                                            <th>Action</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                       $result = mysql_query("SELECT *,a.added_date as p_addted_date from tbl_add_admin a  order by a.aid DESC", $link);
                                        while ($row = mysql_fetch_array($result)) {
                                            $phpdate = gw_strtotime($row['p_addted_date']);
                                            $date = gw_date('d/m/Y H:i:s', $phpdate);
                                            $vbranch = gw_explode(',', $row['branch_id']);
                                            // $row['branch_name'];
                                            ?>
                                            <tr>
                                                <td><?php echo $row['name']; ?></td>
                                                <td><?php echo $row['email']; ?></td>
                                                <td><?php //echo $row['email'];
                                                    ?></td>
                                                <td><?php echo $row['applicable_unit']; ?></td>
                                                <td style="display:flex; align-items:center; justify-content:center;"> 
                                                    <a class="btn btn-success" data-toggle="tooltip" href="javascript:;"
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
                                                                    
                                                                           <table class="table sakotable_x_gj table-bordered table-striped dt-responsive tble-cstm ">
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
                                                    <a class="btn btn-primary" data-toggle="tooltip"
                                                       href="<?php echo WEB_URL; ?>developers.php?spid=<?php echo $row['aid']; ?>"
                                                       data-original-title="Edit"><i class="fa fa-pencil"></i></a>
                                                    <a class="btn btn-danger" data-toggle="tooltip"
                                                       onclick="deleteAdmin(<?php echo $row['aid']; ?>);"
                                                       href="javascript:;" data-original-title="Delete"><i
                                                                class="fa fa-trash-o"></i></a>

                                                    <a target="_blank" class="btn btn-primary" data-toggle="tooltip"
                                                       href="<?php echo WEB_URL; ?>setting/adddeveloperentities.php?id=<?php echo $row['aid']; ?>"
                                                       data-original-title="Add Entity"><i
                                                                class="fa fa-plus-circle"></i></a>
                                                                
                                                    <a target="_blank" class="btn btn-primary" data-toggle="tooltip"
                                                       href="<?php echo WEB_URL; ?>developer_assign_report.php?id=<?php echo $row['aid']; ?>">Reports</a> 
                                                         
                                                    <form action="<?php echo  WEB_URL . "login.php"; ?>"  method="post">
                                                         <input type="hidden" name="developerLogintoSuperadmin" value="yes"/>
                                                         <input type="hidden" name="username" id="username" class="form-control"  value ="<?php echo $row['email']; ?>"placeholder="" />
                                                         <input type="hidden" name="password" id="password" class="form-control" value ="<?php echo $row['password']; ?>"  placeholder="Enter Your Password" />
                                                         <input type="hidden" name="ddlLoginType" value="1"/>
                                                         <input type="hidden" maxlength="20" name="property_code" id="property_code" value="<?php echo $storeCode;?>"  class="form-control" style="border-radius:15px !important;" placeholder="Property Code" />
                                                         <button type="submit" class="btn btn-success" >View Dashboard</button>
                                                    </form>
                                                       
                                                       
                                                       
                                                    <a class="btn btn-warning" data-toggle="tooltip" href="javascript:;"
                                                       onclick="$('#employee_DB_setting_<?php echo $row['aid']; ?>').modal('show');"
                                                       data-original-title="View">DB Setting</a>
                                                       
                                                     <a target="_blank"  class="btn btn-warning" data-toggle="tooltip" href="<?php echo WEB_URL; ?>developer_assign_modules.php?id=<?php echo $row['aid']; ?>"
                                                      
                                                       data-original-title="Modules">Modules</a>
                                                       
                                                    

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
                                                                                  <label >Enter the Database <span style="color:red">*</span>: </label>
                                                                                  <input type="text" name="database_name" placeholder="Enter database name"  class="form-control" required style="width:100%">
                                                                                 
                                                                             </div>
                                                                                  </div>
                                                                                  <div class="col-lg-6">
                                                                                      <div class="row-model-cstm" > 
                                                                                  <label>Enter the User Name <span style="color:red">*</span>: </label>
                                                                                  <input type="text" name="database_user_name" placeholder="Enter user name"  class="form-control" required style="width:100%">
                                
                                                                             </div>
                                                                                  </div>
                                                                                  
                                                                              </div>
                                                                             
                                                                             </br>
                                                                             
                                                                             </br>
                                                                             
                                                                             <div class"row">
                                                                                  <div class="col-lg-12">
                                                                                      <div class="row-model-cstm">
                                                                                          <label>Enter the Database Password <span style="color:red">*</span>: </label>
                                                                                  <input type="text" name="database_password" placeholder="password"  class="form-control" required style="width:100%;">
                                                                                          
                                                                                      </div>
                                                                                      
                                                                                  </div>
                                
                                                                             </div>
                                                                             
                                                                              <div class"row" >
                                                                                  <div class="col-lg-12" style="margin-top:20px;">
                                                                                      <div class="row-model-cstm">
                                                                                           <label>Select the Property<span style="color:red">*</span>: </label>
                                                                                    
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
                                                                            
                                                                            <br>
                                                                             <button type="submit" class="sub-btn-2">Submit</button>
                                                                     </form>
                                                                    </center>
                                                                    
                                                                
                                                                    <br>
                                                                     
                                                                    <br>
                                                                    <center>
                                                                    <table class="table sakotable_x_gj table-bordered table-striped dt-responsive tble-cstm">
                                                                        <tr>
                                                                            <th>S.No</th>
                                                                            <th> Property Code</th>     
                                                                            <th>Database Name</th>     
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
                                            <th>Unit Per Complex</th>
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
</script>


<!-- /.content -->
<?php include('footer.php'); ?>

<?php } ?>
<!-- <link rel="stylesheet" type="text/css" href="<?php echo WEB_URL; ?>calen_asset/css/calendar.css"> -->


<!-- <script src="<?php echo WEB_URL; ?>calen_asset/js/calendar.js"></script> -->
<!-- <script src="<?php echo WEB_URL; ?>calen_asset/js/events.js"></script> -->
