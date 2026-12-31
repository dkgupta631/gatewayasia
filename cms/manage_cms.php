<?php require_once __DIR__ . '/../php_compat.php'; 
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage CMS'",$link);
if(gw_num($_SESSION['login_type']) != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if(gw_num($accs_row['list']) == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
  }
}
  
  $cms_id = '';
  $header_logo = '';
  $header_logo_link = '';
  $prop_manage_soft_img = '';
  $prop_manage_soft_content = '';
  $lead_manage_content = '';
  $lead_manage_img = '';
  $tenancy_manage_img = '';
  $tenancy_manage_content = '';
  $facility_manage_content = '';
  $facility_manage_img = '';
  $video_title = '';
  $video_url = '';
  $supp_img1 = '';
  $supp_title1 = '';
  $supp_content1 = '';
  $supp_img2 = '';
  $supp_title2 = '';
  $supp_content2 = '';
  $supp_img3 = '';
  $supp_title3 = '';
  $supp_content3 = '';
  $contact_title = '';
  $contact_email = '';
  $contact_phone = '';
  $contact_location = '';
  $footer_logo = '';
  $footer_content = '';
  $copy_right = '';
  $fb_url = '';
  $tt_url = '';
  $lk_url = '';
  $yt_url = '';
  $updated_at = gw_date('Y-m-d H:i:s');

  $head_id = '';
  $link_name = '';
  $link_url = '';

  $result = mysql_query("SELECT * from cms_contents",$link);
  if($row = mysql_fetch_array($result)){
    $cms_id = $row['cms_id'];
    $header_logo = $row['header_logo'];
    $header_logo_link = $row['header_logo_link'];
    $prop_manage_soft_img = $row['prop_manage_soft_img'];
    $prop_manage_soft_content = $row['prop_manage_soft_content'];
    $lead_manage_content = $row['lead_manage_content'];
    $lead_manage_img = $row['lead_manage_img'];
    $tenancy_manage_img = $row['tenancy_manage_img'];
    $tenancy_manage_content = $row['tenancy_manage_content'];
    $facility_manage_content = $row['facility_manage_content'];
    $facility_manage_img = $row['facility_manage_img'];
    $video_title = $row['video_title'];
    $video_url = $row['video_url'];
    $supp_img1 = $row['supp_img1'];
    $supp_title1 = $row['supp_title1'];
    $supp_content1 = $row['supp_content1'];
    $supp_img2 = $row['supp_img2'];
    $supp_title2 = $row['supp_title2'];
    $supp_content2 = $row['supp_content2'];
    $supp_img3 = $row['supp_img3'];
    $supp_title3 = $row['supp_title3'];
    $supp_content3 = $row['supp_content3'];
    $contact_title = $row['contact_title'];
    $contact_email = $row['contact_email'];
    $contact_phone = $row['contact_phone'];
    $contact_location = $row['contact_location'];
    $footer_logo = $row['footer_logo'];
    $footer_content = $row['footer_content'];
    $copy_right = $row['copy_right'];
    $fb_url = $row['fb_url'];
    $tt_url = $row['tt_url'];
    $lk_url = $row['lk_url'];
    $yt_url = $row['yt_url'];

    /*$head_id = $row['head_id'];
    $link_name = $row['link_name'];
    $link_url = $row['link_url'];*/
  }

  if(isset($_POST['prop_manage_soft_content'])){
    $footer_logo_save = '';
    $supp_img3_save = '';
    $supp_img2_save = '';
    $supp_img1_save = '';
    $facility_manage_img_save = '';
    $tenancy_manage_img_save = '';
    $lead_manage_img_save = '';
    $prop_manage_soft_img_save = '';
    $header_logo_save = '';

    if((!empty($_FILES["footer_logo"])) && (gw_num($_FILES['footer_logo']['error']) == 0)) {
      $filename = basename($_FILES['footer_logo']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      if(($ext == "jpg" && $_FILES["footer_logo"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["footer_logo"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["footer_logo"]["type"] == 'image/gif')){   
        $temp = gw_explode(".",$_FILES["footer_logo"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["footer_logo"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        $footer_logo_save = 'img/upload/' .$newfilename;
      } 
    } else if(isset($_POST['hdn_footer_logo']) && $_POST['hdn_footer_logo']) {
      $footer_logo_save = $_POST['hdn_footer_logo'];
    }

    if((!empty($_FILES["supp_img3"])) && (gw_num($_FILES['supp_img3']['error']) == 0)) {
      $filename = basename($_FILES['supp_img3']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      if(($ext == "jpg" && $_FILES["supp_img3"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["supp_img3"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["supp_img3"]["type"] == 'image/gif')){   
        $temp = gw_explode(".",$_FILES["supp_img3"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["supp_img3"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        $supp_img3_save = 'img/upload/' .$newfilename;
      } 
    } else if(isset($_POST['hdn_supp_img3']) && $_POST['hdn_supp_img3']) {
      $supp_img3_save = $_POST['hdn_supp_img3'];
    }

    if((!empty($_FILES["supp_img2"])) && (gw_num($_FILES['supp_img2']['error']) == 0)) {
      $filename = basename($_FILES['supp_img2']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      if(($ext == "jpg" && $_FILES["supp_img2"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["supp_img2"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["supp_img2"]["type"] == 'image/gif')){   
        $temp = gw_explode(".",$_FILES["supp_img2"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["supp_img2"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        $supp_img2_save = 'img/upload/' .$newfilename;
      } 
    } else if(isset($_POST['hdn_supp_img2']) && $_POST['hdn_supp_img2']) {
      $supp_img2_save = $_POST['hdn_supp_img2'];
    }

    if((!empty($_FILES["supp_img1"])) && (gw_num($_FILES['supp_img1']['error']) == 0)) {
      $filename = basename($_FILES['supp_img1']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      if(($ext == "jpg" && $_FILES["supp_img1"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["supp_img1"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["supp_img1"]["type"] == 'image/gif')){   
        $temp = gw_explode(".",$_FILES["supp_img1"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["supp_img1"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        $supp_img1_save = 'img/upload/' .$newfilename;
      } 
    } else if(isset($_POST['hdn_supp_img1']) && $_POST['hdn_supp_img1']) {
      $supp_img1_save = $_POST['hdn_supp_img1'];
    }

    if((!empty($_FILES["facility_manage_img"])) && (gw_num($_FILES['facility_manage_img']['error']) == 0)) {
      $filename = basename($_FILES['facility_manage_img']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      if(($ext == "jpg" && $_FILES["facility_manage_img"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["facility_manage_img"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["facility_manage_img"]["type"] == 'image/gif')){   
        $temp = gw_explode(".",$_FILES["facility_manage_img"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["facility_manage_img"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        $facility_manage_img_save = 'img/upload/' .$newfilename;
      } 
    } else if(isset($_POST['hdn_facility_manage_img']) && $_POST['hdn_facility_manage_img']) {
      $facility_manage_img_save = $_POST['hdn_facility_manage_img'];
    }

    if((!empty($_FILES["tenancy_manage_img"])) && (gw_num($_FILES['tenancy_manage_img']['error']) == 0)) {
      $filename = basename($_FILES['tenancy_manage_img']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      if(($ext == "jpg" && $_FILES["tenancy_manage_img"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["tenancy_manage_img"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["tenancy_manage_img"]["type"] == 'image/gif')){   
        $temp = gw_explode(".",$_FILES["tenancy_manage_img"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["tenancy_manage_img"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        $tenancy_manage_img_save = 'img/upload/' .$newfilename;
      } 
    } else if(isset($_POST['hdn_tenancy_manage_img']) && $_POST['hdn_tenancy_manage_img']) {
      $tenancy_manage_img_save = $_POST['hdn_tenancy_manage_img'];
    }

    if((!empty($_FILES["lead_manage_img"])) && (gw_num($_FILES['lead_manage_img']['error']) == 0)) {
      $filename = basename($_FILES['lead_manage_img']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      if(($ext == "jpg" && $_FILES["lead_manage_img"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["lead_manage_img"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["lead_manage_img"]["type"] == 'image/gif')){   
        $temp = gw_explode(".",$_FILES["lead_manage_img"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["lead_manage_img"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        $lead_manage_img_save = 'img/upload/' .$newfilename;
      } 
    } else if(isset($_POST['hdn_lead_manage_img']) && $_POST['hdn_lead_manage_img']) {
      $lead_manage_img_save = $_POST['hdn_lead_manage_img'];
    }

    if((!empty($_FILES["prop_manage_soft_img"])) && (gw_num($_FILES['prop_manage_soft_img']['error']) == 0)) {
      $filename = basename($_FILES['prop_manage_soft_img']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      if(($ext == "jpg" && $_FILES["prop_manage_soft_img"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["prop_manage_soft_img"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["prop_manage_soft_img"]["type"] == 'image/gif')){   
        $temp = gw_explode(".",$_FILES["prop_manage_soft_img"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["prop_manage_soft_img"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        $prop_manage_soft_img_save = 'img/upload/' .$newfilename;
      } 
    } else if(isset($_POST['hdn_prop_manage_soft_img']) && $_POST['hdn_prop_manage_soft_img']) {
      $prop_manage_soft_img_save = $_POST['hdn_prop_manage_soft_img'];
    }

    if((!empty($_FILES["header_logo"])) && (gw_num($_FILES['header_logo']['error']) == 0)) {
      $filename = basename($_FILES['header_logo']['name']);
      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
      if(($ext == "jpg" && $_FILES["header_logo"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["header_logo"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["header_logo"]["type"] == 'image/gif')){   
        $temp = gw_explode(".",$_FILES["header_logo"]["name"]);
        $newfilename = NewGuid() . '.' .gw_end($temp);
        move_uploaded_file($_FILES["header_logo"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
        $header_logo_save = 'img/upload/' .$newfilename;
      } 
    } else if(isset($_POST['hdn_header_logo']) && $_POST['hdn_header_logo']) {
      $header_logo_save = $_POST['hdn_header_logo'];
    }

    if($_POST['cms_id']){   
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage CMS'",$link);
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
        
      // $image_url = uploadImage();

      $sql_update="UPDATE `cms_contents` set header_logo = '".$header_logo_save."',header_logo_link = '".$_POST['header_logo_link']."',prop_manage_soft_img = '".$prop_manage_soft_img_save."',prop_manage_soft_content = '".$_POST['prop_manage_soft_content']."',lead_manage_content = '".$_POST['lead_manage_content']."',lead_manage_img = '".$lead_manage_img_save."',tenancy_manage_img = '".$tenancy_manage_img_save."',tenancy_manage_content = '".$_POST['tenancy_manage_content']."',facility_manage_content = '".$_POST['facility_manage_content']."',facility_manage_img = '".$facility_manage_img_save."',video_title = '".$_POST['video_title']."',video_url = '".$_POST['video_url']."',supp_img1 = '".$supp_img1_save."',supp_title1 = '".$_POST['supp_title1']."',supp_content1 = '".$_POST['supp_content1']."',supp_img2 = '".$supp_img2_save."',supp_title2 = '".$_POST['supp_title2']."',supp_content2 = '".$_POST['supp_content2']."',supp_img3 = '".$supp_img3_save."',supp_title3 = '".$_POST['supp_title3']."',supp_content3 = '".$_POST['supp_content3']."',contact_title = '".$_POST['contact_title']."',contact_email = '".$_POST['contact_email']."',contact_phone = '".$_POST['contact_phone']."',contact_location = '".$_POST['contact_location']."',footer_logo = '".$footer_logo_save."',footer_content = '".$_POST['footer_content']."',copy_right = '".$_POST['copy_right']."',fb_url = '".$_POST['fb_url']."',tt_url = '".$_POST['tt_url']."',lk_url = '".$_POST['lk_url']."',yt_url = '".$_POST['yt_url']."',updated_at = '".$_POST['updated_at']."' where cms_id= '" . (int)$_POST['cms_id'] . "'"; 

      // echo '--->'.$sql_update;die();
      mysql_query($sql_update, $link);

      $count_link_name = gw_count($_POST['link_name']);
      if(gw_count($count_link_name) != 0) {
        $sql_hm_d ="DELETE FROM `header_menus`";
        mysql_query($sql_hm_d,$link);


        for($i=0;gw_rel($i, '<', $count_link_name);$i++){     
          $link_name = $_POST['link_name'][$i];
          $link_url = $_POST['link_url'][$i];
          $head_id = $_POST['head_id'][$i];
          
          $sqlnew_hm = "INSERT INTO header_menus(link_name,link_url) values ('$link_name','$link_url')";
          // echo $sqlnew_hm;die();
          mysql_query($sqlnew_hm,$link);
        }
      }

      mysql_close($link);
      redirectTo(WEB_URL . 'cms/manage_cms.php?m=up');
      /*echo "<script>alert('Update Successfully');</script>";*/
    } else{  
      if(gw_num($_SESSION['login_type']) != 5) {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Manage CMS'",$link);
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

      $sql="INSERT INTO `cms_contents`(`header_logo`,`header_logo_link`,`prop_manage_soft_img`,`prop_manage_soft_content`,`lead_manage_content`,`lead_manage_img`,`tenancy_manage_img`,`tenancy_manage_content`,`facility_manage_content`,`facility_manage_img`,`video_title`,`video_url`,`supp_img1`,`supp_title1`,`supp_content1`,`supp_img2`,`supp_title2`,`supp_content2`,`supp_img3`,`supp_title3`,`supp_content3`,`contact_title`,`contact_email`,`contact_phone`,`contact_location`,`footer_logo`,`footer_content`,`copy_right`,`fb_url`,`tt_url`,`lk_url`,`yt_url`,`updated_at`) VALUES ('$header_logo_save','$_POST[header_logo_link]','$prop_manage_soft_img_save','$_POST[prop_manage_soft_content]','$_POST[lead_manage_content]','$lead_manage_img_save','$tenancy_manage_img_save','$_POST[tenancy_manage_content]','$_POST[facility_manage_content]','$facility_manage_img_save','$_POST[video_title]','$_POST[video_url]','$supp_img1_save','$_POST[supp_title1]','$_POST[supp_content1]','$supp_img2_save','$_POST[supp_title2]','$_POST[supp_content2]','$supp_img3_save','$_POST[supp_title3]','$_POST[supp_content3]','$_POST[contact_title]','$_POST[contact_email]','$_POST[contact_phone]','$_POST[contact_location]','$footer_logo_save','$_POST[footer_content]','$_POST[copy_right]','$_POST[fb_url]','$_POST[tt_url]','$_POST[lk_url]','$_POST[yt_url]','$_POST[updated_at]')";
      mysql_query($sql, $link);

      // echo $sql;die();

      $count_link_name = gw_count($_POST['link_name']);
      if(gw_count($count_link_name) != 0) {
        $sql_hm_d ="DELETE FROM `header_menus`";
        mysql_query($sql_hm_d,$link);


        for($i=0;gw_rel($i, '<', $count_link_name);$i++){     
          $link_name = $_POST['link_name'][$i];
          $link_url = $_POST['link_url'][$i];
          $head_id = $_POST['head_id'][$i];
          
          $sqlnew_hm = "INSERT INTO header_menus(link_name,link_url) values ('$link_name','$link_url')";
          // echo $sqlnew_hm;die();
          mysql_query($sqlnew_hm,$link);
        }
      }

      mysql_close($link);
        redirectTo(WEB_URL . 'cms/manage_cms.php?m=add');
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
background-color: rgb(50, 85, 128);
border: 2px solid #fff;


}
.dash-inp-bx input{
    border-radius: unset !important;
}
.dash-inp-bx label{
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #fff;
}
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
    margin: 10px 0 30px 0 ;
}
.dataTables_wrapper .dataTables_filter {
    /* z-index: 99999; */
    position: relative;
     margin: 10px 0 30px 0 ;
}
.gj_filt_unit{
    left:10px;
}
    </style>
<section class="content-header">
  <h1 style="margin-left:40px;"> CMS Setup </h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
    <li class="active"><a href="<?php echo WEB_URL?>setting/setting.php">Settings</a></li>
    <li class="active">CMS Setup</li>
  </ol>
  <div class="topbackplusadd"> 
    <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>setting/setting.php" data-original-title="Back"><i class="fa fa-reply"></i></a> 
  </div>
</section>
<!-- Main content -->
<section class="content">
    <?php
      $delinfo = 'none';
      $addinfo = 'none';
      $msg = "";
      
      if(isset($_GET['m']) && $_GET['m'] == 'add'){
        $addinfo = 'block';
        $msg = "Added CMS Information Successfully";
      }
      
      if(isset($_GET['m']) && $_GET['m'] == 'up'){
        $addinfo = 'block';
        $msg = "Updated CMS Information Successfully";
      }
    ?>
<!-- Full Width boxes (Stat box) -->
<div class="row">
  <div class="col-xs-12">
    <div class="alert alert-danger alert-dismissable" style="display:<?php echo $delinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-ban"></i> Deleted!</h4>
      Deleted Banner Information Successfully. </div>
    <div class="alert alert-success alert-dismissable" style="display:<?php echo $addinfo; ?>">
      <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="fa fa-close"></i></button>
      <h4><i class="icon fa fa-check"></i> Success!</h4>
      <?php echo $msg; ?> </div>
  </div>
  <!-- /.col -->
</div>

<div class="row">
  <div class="col-md-12">
    
    <div class="box box-info">
      <div class="box-header">
        <h3 class="box-title">CMS Setup Form</h3>
      </div>
      <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
        <div class="gj_boxbody">
          <section class="content contractnewclass" style="float:none;">
            <div class="row">
              <div class="col-md-12 insidecolstyle">                  
                <h4 class="box-title"> Header CMS </h4>

                <div class="box box-info">
                  <div class="col-xs-4 form-group">
                    <label for="header_logo">Upload Header Logo :</label>
                    <?php if($header_logo) { ?>
                      <img class="form-control" src="<?php echo WEB_URL.$header_logo; ?>" style="height:150px;width:150px; object-fit:contain;"/>
                      <input type="hidden" value="<?php echo $header_logo; ?>" name="hdn_header_logo">
                    <?php } else { ?>
                      <input type="hidden" value="" name="hdn_header_logo" >
                    <?php } ?>
                    
                    <input type="file" name="header_logo" id="header_logo" style="width:39%;" />
                    

                    <p class="gj_note" style="font-size:12px; margin-top:10px;"><i class="fa fa-info-circle"></i> Note : image size must be 480 x 133 pixels</p>
                  </div>

                  <div class="col-xs-4 form-group">
                    <label for="header_logo_link">Header Logo Link :</label>
                    <input type="text" name="header_logo_link" id="header_logo_link" value="<?php echo $header_logo_link; ?>" class="form-control" required/>
                  </div>

                  <div class="row"  >
                    <div class="col-md-12" style="margin-top:20px; padding:20px 15px; ">
                      <div class="gj_con_hm_sec" >
                        <h4 class="box-title insidecolstyle" style="padding:15px 10px;">
                          Header Menus   
                          
                          <button type="button" class="sub-btn pull-right createrowutil" id="gj_createrow_hm" >ADD</button>
                        </h4>
                        <?php $sel_cuh=mysql_query("SELECT * FROM header_menus",$link); 

                            while($row_scuh = mysql_fetch_array($sel_cuh)){ ?>
                              <div class="gj_cuh_main_div row" style="padding-left:10px; padding-top:10px; display:flex; justify-content:center; align-items:center;">
                                <div class="gj_cuh_compl_div col-md-5">
                                  <label>Menu Name</label>
                                  <input class="gj_link_name"  type="text" name="link_name[]"  value="<?php echo $row_scuh['link_name']; ?>">
                                </div>

                                <div class="gj_cuh_sud_div col-md-5">
                                  <label>Menu URL</label>
                                    <input class="gj_link_url"  type="text" name="link_url[]"  value="<?php echo $row_scuh['link_url']; ?>">

                                    <input class="gj_head_id"  type="hidden" name="head_id[]"  value="<?php echo $row_scuh['head_id']; ?>">
                                </div>

                                <div class="gj_cuh_unit_div col-md-2">
                                  <label>Action</label>
                                    <button type="button" class="btn btn-primary gj_del_hm"><i class="fa fa-trash-o"></i></button>
                                </div>
                              </div>
                            <?php } ?>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </section>

          <section class="content contractnewclass" style="float:none;">
            <div class="row">
              <div class="col-md-12 insidecolstyle">                  
                <h4 class="box-title"> Property Management S/W CMS </h4>

                <div class="box box-info">
                  <div class="col-xs-4 form-group">
                    <label for="prop_manage_soft_img">Upload Property Management S/W Image :</label>
                    <?php if($prop_manage_soft_img) { ?>
                      <img class="form-control" src="<?php echo WEB_URL.$prop_manage_soft_img; ?>" style="height:150px;width:150px; object-fit:contain;"/>
                      <input type="hidden" value="<?php echo $prop_manage_soft_img; ?>" name="hdn_prop_manage_soft_img">
                    <?php } else { ?>
                      <input type="hidden" value="" name="hdn_prop_manage_soft_img">
                    <?php } ?>
                    
                    <input type="file" name="prop_manage_soft_img" id="prop_manage_soft_img" style="width:39%;"/>

                    <p class="gj_note" style="font-size:12px; margin-top:10px;"><i class="fa fa-info-circle"></i> Note : image size must be 641 x 654 pixels</p>
                  </div>

                  <div class="col-xs-12 form-group">
                    <label for="prop_manage_soft_content"> Property Management S/W Content :</label>
                    <textarea name="prop_manage_soft_content" class="gj_summer" required><?php echo $prop_manage_soft_content; ?></textarea>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <section class="content contractnewclass" style="float:none;">
            <div class="row">
              <div class="col-md-12 insidecolstyle">                  
                <h4 class="box-title"> Lead management & CRM CMS </h4>

                <div class="box box-info">
                  <div class="col-xs-4 form-group">
                    <label for="lead_manage_img">Upload Lead management & CRM Image :</label>
                    <?php if($lead_manage_img) { ?>
                      <img class="form-control" src="<?php echo WEB_URL.$lead_manage_img; ?>" style="height:150px;width:150px; object-fit:contain;"/>
                      <input type="hidden" value="<?php echo $lead_manage_img; ?>" name="hdn_lead_manage_img">
                    <?php } else { ?>
                      <input type="hidden" value="" name="hdn_lead_manage_img">
                    <?php } ?>
                    
                    <input type="file" name="lead_manage_img" id="lead_manage_img" style="width:39%;"/>

                    <p class="gj_note" style="font-size:12px; margin-top:10px;"><i class="fa fa-info-circle"></i> Note : image size must be 576 x 530 pixels</p>
                  </div>

                  <div class="col-xs-12 form-group">
                    <label for="lead_manage_content"> Lead management & CRM Content :</label>
                    <textarea name="lead_manage_content" class="gj_summer" required><?php echo $lead_manage_content; ?></textarea>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <section class="content contractnewclass" style="float:none;">
            <div class="row">
              <div class="col-md-12 insidecolstyle">                  
                <h4 class="box-title"> Tenancy management CMS </h4>

                <div class="box box-info">
                  <div class="col-xs-4 form-group">
                    <label for="tenancy_manage_img">Upload Tenancy management Image :</label>
                    <?php if($tenancy_manage_img) { ?>
                      <img class="form-control" src="<?php echo WEB_URL.$tenancy_manage_img; ?>" style="height:150px;width:150px; object-fit:contain;"/>
                      <input type="hidden" value="<?php echo $tenancy_manage_img; ?>" name="hdn_tenancy_manage_img">
                    <?php } else { ?>
                      <input type="hidden" value="" name="hdn_tenancy_manage_img">
                    <?php } ?>
                    
                    <input type="file" name="tenancy_manage_img" id="tenancy_manage_img" style="width:39%;"/>

                    <p class="gj_note" style="font-size:12px; margin-top:10px;"><i class="fa fa-info-circle"></i> Note : image size must be 699 x 599 pixels</p>
                  </div>

                  <div class="col-xs-12 form-group">
                    <label for="tenancy_manage_content"> Tenancy management Content :</label>
                    <textarea name="tenancy_manage_content" class="gj_summer" required><?php echo $tenancy_manage_content; ?></textarea>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <section class="content contractnewclass" style="float:none;">
            <div class="row">
              <div class="col-md-12 insidecolstyle">                  
                <h4 class="box-title"> Facility management CMS </h4>

                <div class="box box-info">
                  <div class="col-xs-4 form-group">
                    <label for="facility_manage_img">Upload Facility management Image :</label>
                    <?php if($facility_manage_img) { ?>
                      <img class="form-control" src="<?php echo WEB_URL.$facility_manage_img; ?>" style="height:150px;width:150px; object-fit:contain;"/>
                      <input type="hidden" value="<?php echo $facility_manage_img; ?>" name="hdn_facility_manage_img">
                    <?php } else { ?>
                      <input type="hidden" value="" name="hdn_facility_manage_img">
                    <?php } ?>
                    
                    <input type="file" name="facility_manage_img" id="facility_manage_img" style="width:39%;"/>

                    <p class="gj_note" style="font-size:12px; margin-top:10px;"><i class="fa fa-info-circle"></i> Note : image size must be 700 x 500 pixels</p>
                  </div>

                  <div class="col-xs-12 form-group">
                    <label for="facility_manage_content"> Facility management Content :</label>
                    <textarea name="facility_manage_content" class="gj_summer" required><?php echo $facility_manage_content; ?></textarea>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <section class="content contractnewclass" style="float:none;">
            <div class="row">
              <div class="col-md-12 insidecolstyle">                  
                <h4 class="box-title"> Video Presentation CMS </h4>

                <div class="box box-info">
                  <div class="col-xs-4 form-group">
                    <label for="video_title">Video Title :</label>
                    <input type="text" name="video_title" id="video_title" value="<?php echo $video_title; ?>" class="form-control" required/>
                  </div>

                  <div class="col-xs-4 form-group">
                    <label for="video_url">Video URL :</label>
                    <input type="text" name="video_url" id="video_url" value="<?php echo $video_url; ?>" class="form-control" required/>

                    <p class="gj_note" style="font-size:12px; margin-top:10px;"><i class="fa fa-info-circle"></i> Note : Eg: URL - https://www.youtube.com/embed/0V55qSO9Sew</p>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <section class="content contractnewclass" style="float:none;">
            <div class="row">
              <div class="col-md-12 insidecolstyle">                  
                <h4 class="box-title"> Suport Details CMS </h4>

                <div class="box box-info" style="padding:15px">
                  <div class="row">
                    <div class="col-xs-4 form-group">
                      <label for="supp_img1">Upload Support 1 Image :</label>
                      <?php if($supp_img1) { ?>
                        <img class="form-control" src="<?php echo WEB_URL.$supp_img1; ?>" style="height:150px;width:150px; object-fit:contain;"/>
                        <input type="hidden" value="<?php echo $supp_img1; ?>" name="hdn_supp_img1">
                      <?php } else { ?>
                        <input type="hidden" value="" name="hdn_supp_img1">
                      <?php } ?>
                      
                      <input type="file" name="supp_img1" id="supp_img1" style="width:39%;"/>

                      <p class="gj_note" style="font-size:12px; margin-top:10px;"><i class="fa fa-info-circle"></i> Note : image size must be 80 x 76 pixels</p>
                    </div>

                    <div class="col-xs-4 form-group">
                      <label for="supp_title1">Support 1 Title :</label>
                      <input type="text" name="supp_title1" id="supp_title1" value="<?php echo $supp_title1; ?>" class="form-control" required/>
                    </div>

                    <div class="col-xs-4 form-group">
                      <label for="supp_content1">Support 1 Content :</label>

                      <textarea name="supp_content1" rows="4" class="form-control" id="supp_content1" required><?php echo $supp_content1; ?></textarea>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-xs-4 form-group">
                      <label for="supp_img2">Upload Support 2 Image :</label>
                      <?php if($supp_img2) { ?>
                        <img class="form-control" src="<?php echo WEB_URL.$supp_img2; ?>" style="height:150px;width:150px; object-fit:contain;"/>
                        <input type="hidden" value="<?php echo $supp_img2; ?>" name="hdn_supp_img2">
                      <?php } else { ?>
                        <input type="hidden" value="" name="hdn_supp_img2">
                      <?php } ?>
                      
                      <input type="file" name="supp_img2" id="supp_img2"  style="width:39%;"/>

                      <p class="gj_note" style="font-size:12px; margin-top:10px;"><i class="fa fa-info-circle"></i> Note : image size must be 80 x 76 pixels</p>
                    </div>

                    <div class="col-xs-4 form-group">
                      <label for="supp_title2">Support 2 Title :</label>
                      <input type="text" name="supp_title2" id="supp_title2" value="<?php echo $supp_title2; ?>" class="form-control" required/>
                    </div>

                    <div class="col-xs-4 form-group">
                      <label for="supp_content2">Support 2 Content :</label>

                      <textarea name="supp_content2" rows="4" class="form-control" id="supp_content2" required><?php echo $supp_content2; ?></textarea>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-xs-4 form-group">
                      <label for="supp_img3">Upload Support 3 Image :</label>
                      <?php if($supp_img3) { ?>
                        <img class="form-control" src="<?php echo WEB_URL.$supp_img3; ?>" style="height:150px;width:150px; object-fit:contain;"/>
                        <input type="hidden" value="<?php echo $supp_img3; ?>" name="hdn_supp_img3">
                      <?php } else { ?>
                        <input type="hidden" value="" name="hdn_supp_img3">
                      <?php } ?>
                      
                      <input type="file" name="supp_img3" id="supp_img3" style="width:39%;"/>

                      <p class="gj_note" style="font-size:12px; margin-top:10px;"><i class="fa fa-info-circle"></i> Note : image size must be 80 x 76 pixels</p>
                    </div>

                    <div class="col-xs-4 form-group">
                      <label for="supp_title3">Support 3 Title :</label>
                      <input type="text" name="supp_title3" id="supp_title3" value="<?php echo $supp_title3; ?>" class="form-control" required/>
                    </div>

                    <div class="col-xs-4 form-group">
                      <label for="supp_content3">Support 3 Content :</label>

                      <textarea name="supp_content3" rows="4" class="form-control" id="supp_content3" required><?php echo $supp_content3; ?></textarea>
                    </div>
                  </div>                      
                </div>
              </div>
            </div>
          </section>

          <section class="content contractnewclass" style="float:none;">
            <div class="row">
              <div class="col-md-12 insidecolstyle">                  
                <h4 class="box-title"> Contact us CMS </h4>

                <div class="box box-info">
                  <div class="col-xs-4 form-group">
                    <label for="contact_title">Contact Title :</label>
                    <input type="text" name="contact_title" id="contact_title" value="<?php echo $contact_title; ?>" class="form-control" required/>
                  </div>

                  <div class="col-xs-4 form-group">
                    <label for="contact_email">Contact Email Address :</label>
                    <input type="text" name="contact_email" id="contact_email" value="<?php echo $contact_email; ?>" class="form-control" required/>
                  </div>

                  <div class="col-xs-4 form-group">
                    <label for="contact_phone">Contact Phone Number :</label>
                    <input type="text" name="contact_phone" id="contact_phone" value="<?php echo $contact_phone; ?>" class="form-control" required/>
                  </div>

                  <div class="col-xs-4 form-group">
                    <label for="contact_location">Contact Location :</label>
                    <textarea name="contact_location" rows="4" class="form-control" id="contact_location" required><?php echo $contact_location; ?></textarea>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <section class="content contractnewclass" style="float:none;">
            <div class="row">
              <div class="col-md-12 insidecolstyle">                  
                <h4 class="box-title"> Footer CMS </h4>

                <div class="box box-info" style="padding:15px;">
                  <div class="row">
                    <div class="col-xs-4 form-group">
                      <label for="footer_logo">Upload Footer Logo :</label>
                      <?php if($footer_logo) { ?>
                        <img class="form-control" src="<?php echo WEB_URL.$footer_logo; ?>" style="height:150px;width:150px; object-fit:contain;"/>
                        <input type="hidden" value="<?php echo $footer_logo; ?>" name="hdn_footer_logo">
                      <?php } else { ?>
                        <input type="hidden" value="" name="hdn_footer_logo">
                      <?php } ?>
                      
                      <input type="file" name="footer_logo" id="footer_logo" style="width:39%;"/>

                      <p class="gj_note" style="font-size:12px; margin-top:10px;"><i class="fa fa-info-circle"></i> Note : image size must be 286 x 73 pixels</p>
                    </div>

                    <div class="col-xs-4 form-group">
                      <label for="footer_content">Footer Content :</label>
                      <textarea name="footer_content" rows="4" class="form-control" id="footer_content" required><?php echo $footer_content; ?></textarea>
                    </div>

                    <!-- <div class="col-xs-4 form-group">
                      <label for="copy_right">Footer Copy Right :</label>
                    </div> -->
                    <input type="hidden" name="copy_right" id="copy_right" value="<?php echo $copy_right; ?>" class="form-control" required/>
                    
                    <div class="col-xs-4 form-group">
                      <label for="fb_url">Facebook URL :</label>
                      <input type="text" name="fb_url" id="fb_url" value="<?php echo $fb_url; ?>" class="form-control" required/>
                    </div>
                  </div>

                  <div class="col-xs-4 form-group">
                    <label for="tt_url">Twitter URL :</label>
                    <input type="text" name="tt_url" id="tt_url" value="<?php echo $tt_url; ?>" class="form-control" required/>
                  </div>

                  <div class="col-xs-4 form-group">
                    <label for="lk_url">Linkedin URL :</label>
                    <input type="text" name="lk_url" id="lk_url" value="<?php echo $lk_url; ?>" class="form-control" required/>
                  </div>

                  <div class="col-xs-4 form-group">
                    <label for="yt_url">Youtube URL :</label>
                    <input type="text" name="yt_url" id="yt_url" value="<?php echo $yt_url; ?>" class="form-control" required/>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <input type="hidden" value="<?php echo $updated_at; ?>" name="updated_at">
          <input type="hidden" value="<?php echo $cms_id; ?>" name="cms_id">

          <div class="  buttonrightclass bg-danger" style"display:flex; justify-content:flex-end; width:100% !important;">
            <input type="submit" name="submit" class="sub-btn  ouis ppp" value="Save Information"/>
          </div>
        </div>
      </form>      
    </div>
    <!-- /.box -->
  </div>
</div>
<!-- /.row -->

<script type="text/javascript">
  $("#gj_createrow_hm").click(function() { 
    var html  = "";
    html+='<div class="gj_cuh_main_div row"><div class="gj_cuh_compl_div col-md-5"><label>Menu Name</label><input class="gj_link_name"type="text" name="link_name[]"></div><div class="gj_cuh_sud_div col-md-5"><label>Menu URL</label><input class="gj_link_url" type="text" name="link_url[]"><input class="gj_head_id"  type="hidden" name="head_id[]"></div><div class="gj_cuh_unit_div col-md-2"><label>Action</label><button type="button" class="btn btn-primary gj_del_hm"><i class="fa fa-trash-o"></i></button></div></div>';
       
    $(".gj_con_hm_sec").append(html);
  });

  $('body').on('click', '.gj_del_hm', function(event){
    $(this).closest(".gj_cuh_main_div").remove();
  });

</script>

<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_summer').summernote({
          placeholder: 'Enter Content',
          tabsize: 2,
          height: 200
        });
    });
</script>