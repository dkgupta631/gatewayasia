<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();
$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];

$form_url = WEB_URL . "concierge/add_security_module.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$t_sts = array('1' => 'Open','2' => 'Closed');

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$seq_module_id='';
$seq_module_code='';
$seq_module_date=gw_date("Y-m-d");
$seq_module_time=gw_date("Y-m-d H:i:s");
$seq_module_type='';
$seq_module_complex='';
$seq_module_subdivision='';
$seq_module_unit='';
$seq_module_desc='';
$seq_report_by='';
$seq_module_status=1;
$seq_action_taken='open';
$seq_remarks='';
$updated_at=gw_date("Y-m-d H:i:s");

if(isset($_POST['seq_module_type'])){
    // echo "doing";die();
    // print_r($_POST);
    // print_r($_FILES);
    // die();

    if(isset($_POST['seq_module_date']) && $_POST['seq_module_date']) {
      $_POST['seq_module_date'] = gw_date('Y-m-d', gw_strtotime($_POST['seq_module_date']));
    } else {
      $_POST['seq_module_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['seq_module_time']) && $_POST['seq_module_time']) {
      $_POST['seq_module_time'] = $_POST['seq_module_date'] .' '.$_POST['seq_module_time'];

      $_POST['seq_module_time'] = gw_date('Y-m-d H:i:s', gw_strtotime($_POST['seq_module_time']));
    } else {
      $_POST['seq_module_time'] = gw_date('Y-m-d H:i:s');
    }

    if(isset($_POST['seq_module_type']) && $_POST['seq_module_type']) { } else {
      $_POST['seq_module_type'] = 0;
    }

    if(isset($_POST['seq_module_complex']) && $_POST['seq_module_complex']) { } else {
      $_POST['seq_module_complex'] = 0;
    }

    if(isset($_POST['seq_module_subdivision']) && $_POST['seq_module_subdivision']) { } else {
      $_POST['seq_module_subdivision'] = 0;
    }

    if(isset($_POST['seq_module_unit']) && $_POST['seq_module_unit']) { } else {
      $_POST['seq_module_unit'] = 0;
    }

    if(isset($_POST['seq_report_by']) && $_POST['seq_report_by']) { } else {
      $_POST['seq_report_by'] = 0;
    }

    $_POST['seq_action_taken'] = (isset($_POST['seq_action_taken']) && $_POST['seq_action_taken'] === 'closed') ? 'closed' : 'open';
    $_POST['seq_module_status'] = $_POST['seq_action_taken'] === 'closed' ? 2 : 1;
    $_POST['seq_remarks'] = isset($_POST['seq_remarks']) ? mysql_real_escape_string(gw_trim($_POST['seq_remarks']), $link) : '';

    $res_n_code = mysql_query("SELECT * FROM seq_module_table ORDER BY seq_module_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);

    $copx = 'Complex';
    $res_n_coplx = mysql_query("SELECT * FROM tbl_add_building_info WHERE bldid=".$_POST['seq_module_complex'],$link);
    if($n_coplx = mysql_fetch_array($res_n_coplx)) {
      // $copx = str_replace(" ","",$n_coplx['name']);
      $copx = gw_trim(str_replace(' ','',$n_coplx['name']));
    }
    
    $year = gw_date('Y');
    $max_id = "000001";
    $m_no = 1;
    $max_st = "SEC_".$copx.'/';
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['seq_module_code'];
        // echo $max;
        // $max_no = substr($max, 9);
        $max_no = gw_explode('-', $max);
        if(isset($max_no[1]) && $max_no[1]) {
          $m_no = $max_no[1];
        } else {
          $m_no = $n_code['seq_module_id'];
        }

        if(isset($max_no['0']) && $max_no['0']) {
          $max_yr = gw_explode('/', $max_no['0']);

          if(isset($max_yr[1]) && gw_eq($year , $max_yr[1])) {
            $increment = (int)$m_no + 1;
            $seq_module_code = $max_st.sprintf("%06d", $increment);
          } else {
            $seq_module_code = $max_st.$max_id;
          }
        } else {
          $seq_module_code = $max_st.$max_id;
        }

        // $max_y = substr($max, 4);
        // $max_yr = explode('-', $max_y);
    } else {
        $seq_module_code = $max_st.$max_id;
    }

    $res_ckn_code = mysql_query("SELECT * FROM seq_module_table WHERE seq_module_code ='".$seq_module_code."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['seq_module_id'];
            $max = $n_code['seq_module_code'];
            // echo $max;
            if(($max_rid) && $max) {
                $max_no = gw_explode('-', $max);
                if(isset($max_no[1]) && $max_no[1]) {
                  $m_no = $max_no[1];
                } else {
                  $m_no = 1;
                }

                if(isset($max_no['0']) && $max_no['0']) {
                  $max_yr = gw_explode('/', $max_no['0']);

                  if(isset($max_yr[1]) && gw_eq($year , $max_yr[1])) {
                    $increment = (int)$max_rid + 1;
                    $seq_module_code = $max_st.sprintf("%06d", $increment);
                  } else {
                    $seq_module_code = $max_st.$max_id;
                  }
                } else {
                  $seq_module_code = $max_st.$max_id;
                }
            } else {
                $seq_module_code = $max_st.$max_id;
            }
        }
    }

    // print_r($ckn_code);
    // echo "<br>";
    // echo $seq_module_code;
    // print_r($n_code);
    // die();


    if($_POST['seq_module_id']==''){
        // print_r($_POST);
        // die();

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Security Module'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
          if($accs_row = mysql_fetch_array($accs_qry)){
            // print_r($accs_row);die();
            if(gw_num($accs_row['add']) == 1) {      
            } else {
              header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
          } else {
            header("Location: " . WEB_URL . "dashboard.php?ad=acd");
          }
        }

        $sqlquery= "INSERT INTO seq_module_table(user_id,seq_module_code,seq_module_date,seq_module_time,seq_module_type,seq_module_complex,seq_module_subdivision,seq_module_unit,seq_module_desc,seq_report_by,seq_module_status,seq_action_taken,seq_remarks,created_user_type,created_user,updated_at) values('$user_id','$seq_module_code','$_POST[seq_module_date]','$_POST[seq_module_time]','$_POST[seq_module_type]','$_POST[seq_module_complex]','$_POST[seq_module_subdivision]','$_POST[seq_module_unit]','$_POST[seq_module_desc]','$_POST[seq_report_by]','$_POST[seq_module_status]','$_POST[seq_action_taken]','$_POST[seq_remarks]','$created_user_type','$created_user','$updated_at')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
        // if(1==1) {
            $last_id = mysql_insert_id();    
            // $last_id = 1;    
          
            $seq_module_img_item=gw_count($_FILES['seq_module_image']['name']);
            // $seq_module_img_hdn_item=count($_POST['seq_module_image_hdn']);
            $seq_module_image=$_FILES['seq_module_image'];
            // $seq_module_image_hdn=$_POST['seq_module_image_hdn'];
            
            // print_r($_FILES);
            // print_r($_POST['invoice_item_type'][0]);
            // die();
                  
            for($i=0;gw_rel($i, '<', $seq_module_img_item);$i++) {
                if($_FILES['seq_module_image']['name'][$i]!='') {  
                    $t_img = '';
                    if((!empty($_FILES["seq_module_image"])) && (gw_num($_FILES['seq_module_image']['error'][$i]) == 0)) {
                      // print_r($_FILES['seq_module_image']['name'][$i]);die();
                      $filename = basename($_FILES['seq_module_image']['name'][$i]);
                      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                      if(($ext == "jpg" && $_FILES["seq_module_image"]["type"][$i] == 'image/jpeg') || ($ext == "png" && $_FILES["seq_module_image"]["type"][$i] == 'image/png') || ($ext == "gif" && $_FILES["seq_module_image"]["type"][$i] == 'image/gif')){   
                        $temp = gw_explode(".",$_FILES["seq_module_image"]["name"][$i]);
                        $newfilename = NewGuid() . '.' .gw_end($temp);
                        move_uploaded_file($_FILES["seq_module_image"]["tmp_name"][$i], ROOT_PATH . '/img/upload/seq_module_img/' . $newfilename);
                        $t_img = $newfilename;
                      }
                    }

                    $img_tit = "Image_".$i."_".$last_id;

                    $item_sql = "INSERT INTO `seq_module_images`(seq_module_id,img_title,seq_module_image) VALUES ('".$last_id."','".$img_tit."','".$t_img."')";
                    // echo $item_sql;die();
                    $result_itm_qry=mysql_query($item_sql,$link); 
                }  
            }

            $seq_module_vid_item=gw_count($_FILES['seq_module_video']['name']);
            // $seq_module_vid_hdn_item=count($_POST['seq_module_video_hdn']);
            $seq_module_video=$_FILES['seq_module_video'];
            // $seq_module_video_hdn=$_POST['seq_module_video_hdn'];

            for($i=0;gw_rel($i, '<', $seq_module_vid_item);$i++) {
                if($_FILES['seq_module_video']['name'][$i]!='') {  
                    $t_vid = '';
                    if((!empty($_FILES["seq_module_video"])) && (gw_num($_FILES['seq_module_video']['error'][$i]) == 0)) {
                      // print_r($_FILES['seq_module_video']['name'][$i]);die();
                      $filename = basename($_FILES['seq_module_video']['name'][$i]);
                      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                      
                      $temp = gw_explode(".",$_FILES["seq_module_video"]["name"][$i]);
                      $newfilename = NewGuid() . '.' .gw_end($temp);
                      move_uploaded_file($_FILES["seq_module_video"]["tmp_name"][$i], ROOT_PATH . '/img/upload/seq_module_vid/' . $newfilename);
                      $t_vid = $newfilename;
                    }

                    $vid_tit = "Video_".$i."_".$last_id;

                    $vid_item_sql = "INSERT INTO `seq_module_videos`(seq_module_id,vid_title,seq_module_video) VALUES ('".$last_id."','".$vid_tit."','".$t_vid."')";
                    // echo $vid_item_sql;die();
                    $result_vid_qry=mysql_query($vid_item_sql,$link); 
                }  
            }

            $msg="Added Successfully";
            $a_url = WEB_URL . 'concierge/security_module.php?m=add';
            redirectTo($a_url);
            die();
        } else {
          $msg="Error in Adding";
        }
    } else {
        $existing_security = mysql_query("SELECT seq_module_status, seq_action_taken FROM seq_module_table WHERE seq_module_id = '" . (int)$_POST['seq_module_id'] . "'", $link);
        $existing_security_row = mysql_fetch_array($existing_security);
        if ($existing_security_row && ((int)$existing_security_row['seq_module_status'] === 2 || $existing_security_row['seq_action_taken'] === 'closed')) {
            redirectTo(WEB_URL . 'concierge/security_module.php?m=closed');
            die();
        }

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Security Module'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
            if($accs_row = mysql_fetch_array($accs_qry)){
                // print_r($accs_row);die();
                if(gw_num($accs_row['edit']) == 1) {      
                } else {
                    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
                }
            } else {
                header("Location: " . WEB_URL . "dashboard.php?ad=acd");
            }
        }

        $sqlupdate="UPDATE seq_module_table SET seq_module_date = '$_POST[seq_module_date]', seq_module_time = '$_POST[seq_module_time]', seq_module_type = '$_POST[seq_module_type]',seq_module_complex='$_POST[seq_module_complex]',seq_module_subdivision='$_POST[seq_module_subdivision]',seq_module_unit='$_POST[seq_module_unit]',seq_module_desc='$_POST[seq_module_desc]',seq_report_by='$_POST[seq_report_by]',seq_module_status='$_POST[seq_module_status]',seq_action_taken='$_POST[seq_action_taken]',seq_remarks='$_POST[seq_remarks]',updated_at='$updated_at' WHERE seq_module_id='$_POST[seq_module_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $seq_module_img_item=gw_count($_FILES['seq_module_image']['name']);
            $seq_module_img_hdn_item=gw_count($_POST['seq_module_image_hdn']);
            $seq_module_image=$_FILES['seq_module_image'];
            $seq_module_image_hdn=$_POST['seq_module_image_hdn'];
            
            // print_r($_FILES);
            // print_r($_POST['invoice_item_type'][0]);
            // die();

            $sqlx= "DELETE FROM `seq_module_images` WHERE seq_module_id = ".$_POST['seq_module_id'];
            mysql_query($sqlx,$link);
                  
            if($seq_module_img_item) {
              for($i=0;gw_rel($i, '<', $seq_module_img_item);$i++) {
                  if($_FILES['seq_module_image']['name'][$i]!='') {  
                      $t_img = '';
                      if((!empty($_FILES["seq_module_image"])) && (gw_num($_FILES['seq_module_image']['error'][$i]) == 0)) {
                        // print_r($_FILES['seq_module_image']['name'][$i]);die();
                        $filename = basename($_FILES['seq_module_image']['name'][$i]);
                        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                        if(($ext == "jpg" && $_FILES["seq_module_image"]["type"][$i] == 'image/jpeg') || ($ext == "png" && $_FILES["seq_module_image"]["type"][$i] == 'image/png') || ($ext == "gif" && $_FILES["seq_module_image"]["type"][$i] == 'image/gif')){   
                          $temp = gw_explode(".",$_FILES["seq_module_image"]["name"][$i]);
                          $newfilename = NewGuid() . '.' .gw_end($temp);
                          move_uploaded_file($_FILES["seq_module_image"]["tmp_name"][$i], ROOT_PATH . '/img/upload/seq_module_img/' . $newfilename);
                          $t_img = $newfilename;
                        }
                      }

                      $img_tit = "Image_".$i."_".$_POST['seq_module_id'];

                      $item_sql = "INSERT INTO `seq_module_images`(seq_module_id,img_title,seq_module_image) VALUES ('".$_POST['seq_module_id']."','".$img_tit."','".$t_img."')";
                      // echo $item_sql;die();
                      $result_itm_qry=mysql_query($item_sql,$link); 
                  }  
              }
            }

            if($seq_module_img_hdn_item) {
              for($i=0;gw_rel($i, '<', $seq_module_img_hdn_item);$i++) {
                  if($_POST['seq_module_image_hdn'][$i]!='') {  
                      $t_img = $_POST['seq_module_image_hdn'][$i];
                      

                      $img_tit = "Image_".$i."_".$_POST['seq_module_id'];

                      $item_sql = "INSERT INTO `seq_module_images`(seq_module_id,img_title,seq_module_image) VALUES ('".$_POST['seq_module_id']."','".$img_tit."','".$t_img."')";
                      // echo $item_sql;die();
                      $result_itm_qry=mysql_query($item_sql,$link); 
                  }  
              }
            }

            $seq_module_vid_item=gw_count($_FILES['seq_module_video']['name']);
            $seq_module_vid_hdn_item=gw_count($_POST['seq_module_video_hdn']);
            $seq_module_video=$_FILES['seq_module_video'];
            $seq_module_video_hdn=$_POST['seq_module_video_hdn'];

            $sqly= "DELETE FROM `seq_module_videos` WHERE seq_module_id = ".$_POST['seq_module_id'];
            mysql_query($sqly,$link);

            for($i=0;gw_rel($i, '<', $seq_module_vid_item);$i++) {
                if($_FILES['seq_module_video']['name'][$i]!='') {  
                    $t_vid = '';
                    if((!empty($_FILES["seq_module_video"])) && (gw_num($_FILES['seq_module_video']['error'][$i]) == 0)) {
                      // print_r($_FILES['seq_module_video']['name'][$i]);die();
                      $filename = basename($_FILES['seq_module_video']['name'][$i]);
                      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                      
                      $temp = gw_explode(".",$_FILES["seq_module_video"]["name"][$i]);
                      $newfilename = NewGuid() . '.' .gw_end($temp);
                      move_uploaded_file($_FILES["seq_module_video"]["tmp_name"][$i], ROOT_PATH . '/img/upload/seq_module_vid/' . $newfilename);
                      $t_vid = $newfilename;
                    }

                    $vid_tit = "Video_".$i."_".$_POST['seq_module_id'];

                    $vid_item_sql = "INSERT INTO `seq_module_videos`(seq_module_id,vid_title,seq_module_video) VALUES ('".$_POST['seq_module_id']."','".$vid_tit."','".$t_vid."')";
                    // echo $vid_item_sql;die();
                    $result_vid_qry=mysql_query($vid_item_sql,$link); 
                }  
            }

            if($seq_module_vid_hdn_item) {
              for($i=0;gw_rel($i, '<', $seq_module_vid_hdn_item);$i++) {
                  if($_POST['seq_module_video_hdn'][$i]!='') {  
                      $t_vid = $_POST['seq_module_video_hdn'][$i];
                      

                      $vid_tit = "Video_".$i."_".$_POST['seq_module_id'];

                      $item_sql = "INSERT INTO `seq_module_videos`(seq_module_id,vid_title,seq_module_video) VALUES ('".$_POST['seq_module_id']."','".$vid_tit."','".$t_vid."')";
                      // echo $item_sql;die();
                      $result_itm_qry=mysql_query($item_sql,$link); 
                  }  
              }
            }

            $msg="Updated Successfully";
            $a_url = WEB_URL . 'concierge/security_module.php?m=up';
            redirectTo($a_url);
            die();
        } else {
            $msg="Error in Update";
        }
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


if(isset($_GET['id']) && $_GET['id']){
  $resulting = mysql_query("SELECT * FROM seq_module_table WHERE seq_module_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $seq_module_id=$rowcheck['seq_module_id'];
  $seq_module_code=$rowcheck['seq_module_code'];
  $seq_module_date=$rowcheck['seq_module_date'];
  $seq_module_time=$rowcheck['seq_module_time'];
  $seq_module_type=$rowcheck['seq_module_type'];
  $seq_module_complex=$rowcheck['seq_module_complex'];
  $seq_module_subdivision=$rowcheck['seq_module_subdivision'];
  $seq_module_unit=$rowcheck['seq_module_unit'];
  $seq_module_desc=$rowcheck['seq_module_desc'];
  $seq_report_by=$rowcheck['seq_report_by'];
  $seq_module_status=$rowcheck['seq_module_status'];
  $seq_action_taken=($rowcheck['seq_action_taken'] === 'closed') ? 'closed' : 'open';
  $seq_remarks=$rowcheck['seq_remarks'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

  if ($rowcheck && ((int)$rowcheck['seq_module_status'] === 2 || $rowcheck['seq_action_taken'] === 'closed')) {
    redirectTo(WEB_URL . 'concierge/security_module.php?m=closed');
    die();
  }

    $form_url = WEB_URL . "concierge/add_security_module.php?id=".$_GET['id'];
}
?>
<section class="content-header">
  <h1>Security Module</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Security Module</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "concierge/security_module.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
  <!-- <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div> -->
</section>

<section class="content gj_inv_add_edit_sec gj_seq_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="seq_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="seq_module_id" value="<?php echo $seq_module_id; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <section class="content contractnewclass gj_seq_base_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Security Module Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_seq_sec1" id="gj_seq_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_module_date">Security Module Date :</label>

                                <input type="date" name="seq_module_date" id="seq_module_date" value="<?php echo $seq_module_date; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_module_time">Security Module Time :</label>

                                <input type="time" name="seq_module_time" id="seq_module_time" value="<?php echo gw_date('H:i:s', gw_strtotime($seq_module_time)); ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_module_type">Security Type :</label>

                                <select name="seq_module_type" id="seq_module_type">
                                    <option value="0"> Select Type</option>
                                    <?php $res_stype = mysql_query("SELECT * FROM security_types ORDER BY seq_type_id DESC",$link);
                                    while($stype = mysql_fetch_array($res_stype)) { ?>
                                        <option value="<?php echo $stype['seq_type_id'] ?>" <?php if(gw_eq($seq_module_type , $stype['seq_type_id'])){echo 'selected';}?> > <?php echo $stype['seq_type']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_module_complex">Complex :</label>

                                <select name="seq_module_complex" id="seq_module_complex">
                                    <option value="0"> Select Complex</option>
                                    <?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
                                    while($row_cpomplex = mysql_fetch_array($result_complex)) { ?>
                                        <option value="<?php echo $row_cpomplex['bldid'] ?>" <?php if(gw_eq($seq_module_complex , $row_cpomplex['bldid'])){echo 'selected';}?> > <?php echo $row_cpomplex['name']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_module_subdivision">Sub Division :</label>

                                <select name="seq_module_subdivision" id="seq_module_subdivision">
                                    <option value="0"> Select Sub Division</option>
                                </select>     

                                <input type="hidden" name="seq_module_subdivision_hdn" value="<?php echo $seq_module_subdivision; ?>" class="gj_seq_module_subdivision_hdn">             
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_module_unit">Unit :</label>

                                <select name="seq_module_unit" id="seq_module_unit">
                                    <option value="0"> Select Unit</option>
                                </select>          

                                <input type="hidden" name="seq_module_unit_hdn" value="<?php echo $seq_module_unit; ?>" class="gj_seq_module_unit_hdn">            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_report_by">Report By :</label>

                                <select name="seq_report_by" id="seq_report_by">
                                    <option value="0"> Select User</option>
                                    <?php $res_rby = mysql_query("SELECT * FROM staff Where role_id=13 ORDER BY staff_id DESC",$link);
                                    while($rby = mysql_fetch_array($res_rby)) { ?>
                                        <option value="<?php echo $rby['staff_id'] ?>" <?php if(gw_eq($seq_report_by , $rby['staff_id'])){echo 'selected';}?> > <?php echo $rby['s_name']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="seq_action_taken">Action Taken :</label>

                                <select name="seq_action_taken" id="seq_action_taken">
                                    <option value="open" <?php if($seq_action_taken === 'open'){ echo 'selected'; } ?>>Open</option>
                                    <option value="closed" <?php if($seq_action_taken === 'closed'){ echo 'selected'; } ?>>Closed</option>
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_seq_desc_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Description';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_seq_desc_sec">
                          <div class="col-xs-12 form-group">
                            <label>Description :</label>

                            <textarea name="seq_module_desc" class="gj_seq_module_desc"><?php echo $seq_module_desc; ?></textarea>
                          </div>

                          <div class="col-xs-12 form-group">
                            <label for="seq_remarks">Remarks :</label>

                            <textarea name="seq_remarks" id="seq_remarks" class="gj_seq_remarks"><?php echo gw_htmlspecialchars($seq_remarks, ENT_QUOTES, 'UTF-8'); ?></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <section class="content contractnewclass gj_seq_attach_img_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Attach Image';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_seq_ath_img_sec">
                          <div class="gj_ach_img_table table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Upload</th>
                                        <th><button type="button" class="btn btn-primary gj_ach_img_add_but">Add</button></th>
                                    </tr>
                                </thead>

                                <tbody class="gj_ach_img_tbdy">
                                  <?php 
                                    $ach_image = WEB_URL . 'img/no_image.jpg';

                                    if(isset($seq_module_id) && $seq_module_id) { 
                                    $result_aimgs = mysql_query("SELECT a.* FROM seq_module_images as a WHERE a.seq_module_id=".$seq_module_id);
                                    while($res_acimg = mysql_fetch_array($result_aimgs)) { 
                                      if($res_acimg['seq_module_image'] != ''){
                                        $ach_image = WEB_URL . 'img/upload/seq_module_img/' . $res_acimg['seq_module_image'];
                                      } ?>

                                      <tr>
                                        <td class="gj_ach_img_td">
                                          <embed class="gj_seq_embed_doc" src="<?php echo $ach_image; ?>" style="width: 100px;height: 100px;"></embed>
                                        </td>
                                        <td>
                                          <input type="file" name="seq_module_image[]">
                                          <input type="hidden" value="<?php echo $res_acimg['seq_module_image']; ?>" name="seq_module_image_hdn[]">
                                        </td>
                                        <td class="gj_ach_img_del_td"><i class="fa fa-trash-o gj_ach_img_del"></i> </td>
                                      </tr>
                                    <?php } 
                                  } ?>
                                </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <section class="content contractnewclass gj_seq_attach_vid_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Attach Video';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_seq_ath_vid_sec">
                          <div class="gj_ach_vid_table table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Video</th>
                                        <th>Upload</th>
                                        <th><button type="button" class="btn btn-primary gj_ach_vid_add_but">Add</button></th>
                                    </tr>
                                </thead>

                                <tbody class="gj_ach_vid_tbdy">
                                  <?php 
                                    $ach_video = '';

                                    if(isset($seq_module_id) && $seq_module_id) { 
                                    $result_avids = mysql_query("SELECT a.* FROM seq_module_videos as a WHERE a.seq_module_id=".$seq_module_id);
                                    while($res_acvid = mysql_fetch_array($result_avids)) { 
                                      if($res_acvid['seq_module_video'] != ''){
                                        $ach_video = WEB_URL . 'img/upload/seq_module_vid/' . $res_acvid['seq_module_video'];
                                      } ?>

                                      <tr>
                                        <td class="gj_vid_ach_td">
                                          <?php if($ach_video) { ?>
                                            <video width="180" height="100" controls>
                                              <source src="<?php echo $ach_video; ?>" type="video/mp4">
                                            </video>
                                          <?php } ?>
                                        </td>
                                        <td>
                                          <input type="file" name="seq_module_video[]" accept="video/*">
                                          <input type="hidden" value="<?php echo $res_acvid['seq_module_video']; ?>" name="seq_module_video_hdn[]">
                                        </td>
                                        <td class="gj_ach_vid_del_td"><i class="fa fa-trash-o gj_ach_vid_del"></i> </td>
                                      </tr>
                                    <?php } 
                                  } ?>
                                </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_seq_submit_but btn btn-success">Save</button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.box-body -->        
        </form>
    </div>
    <!-- /.box -->
  </div>
</div>
</section>
<style>
  input,select,textarea{
    width: 100%;
  }

</style>

<script type="text/javascript">
    $('body').on('click', '.gj_ach_img_add_but', function(event){
        $(".gj_ach_img_tbdy").append('<tr><td></td><td><input type="file" name="seq_module_image[]"></td><td class="gj_ach_img_del_td"><i class="fa fa-trash-o gj_ach_img_del"></i> </td></tr>');
    });

    $('body').on('click', '.gj_ach_img_del', function(event){
        $(this).closest('tr').remove();
    });

    $('body').on('click', '.gj_ach_vid_add_but', function(event){
        $(".gj_ach_vid_tbdy").append('<tr><td></td><td><input type="file" name="seq_module_video[]" accept="video/*"></td><td class="gj_ach_vid_del_td"><i class="fa fa-trash-o gj_ach_vid_del"></i></td></tr>');
    });

    $('body').on('click', '.gj_ach_vid_del', function(event){
        $(this).closest('tr').remove();
    });

    $('body').on('change', '#seq_module_complex', function(){
        var buildid = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
          data: {buildid : buildid},
            success: function(data){
              $('#seq_module_subdivision').html(data);         
          },       
        });
    });

    $('body').on('change', '#seq_module_subdivision', function(){
        var floorid = $(this).val();
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
        
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#seq_module_unit').html(data);         
          },       
      });
    });

    if($('#seq_module_complex').val()) {
      var buildid = $('#seq_module_complex').val();
      var floor = '';
      var unit = '';
      var rep_staff = '';

      if($('.gj_seq_module_subdivision_hdn').val()) {
        floor = $('.gj_seq_module_subdivision_hdn').val();
      }

      if($('.gj_seq_module_unit_hdn').val()) {
        unit = $('.gj_seq_module_unit_hdn').val();
      }

      if($('.gj_ticket_report_by_hdn').val()) {
        rep_staff = $('.gj_ticket_report_by_hdn').val();
      }

      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
    
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#seq_module_subdivision').html(data);      

          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
            data: {floorid : floor, unit : unit, all : 'all'},
            success: function(data){
              $('#seq_module_unit').html(data);         
            },       
          });   
        },       
      });
    }
</script>


<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_seq_module_desc').summernote({
          placeholder: 'Enter Description',
          tabsize: 2,
          height: 200
        });

        $('.gj_summer').summernote({
          placeholder: '',
          tabsize: 2,
          height: 200
        });
    });
</script>
