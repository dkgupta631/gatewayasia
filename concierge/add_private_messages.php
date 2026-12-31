<?php require_once __DIR__ . '/../php_compat.php'; 

include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "concierge/add_private_messages.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$pm_mtps = array('1' => 'To Owner','2' => 'To Guest');
$pm_pty = array('1' => 'Low','2' => 'Medium','3' => 'High');

$created_user_type = 0;
$created_user = 0;

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$pm_id='';
$pm_complex='';
$pm_subdivision='';
$pm_unit='';
$pm_contract='';
$pm_owner='';
$pm_msg_type=1;
$pm_guest_name='';
$pm_contact_no='';
$pm_email='';
$pm_subject='';
$pm_message='';
$pm_priority=1;
$updated_at=gw_date("Y-m-d H:i:s");
$owner_email='';
$unit_owner_type='';

$headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
$headers.= "MIME-Version: 1.0\r\n";
$logo = WEB_URL."img/286-x-98.png";

if(isset($_POST['pm_complex'])){
    // echo "doing";die();
    // print_r($_POST);
    // print_r($_FILES);
    // die();

    if(isset($_POST['pm_contract']) && $_POST['pm_contract']) { } else {
      $_POST['pm_contract'] = 0;
    }

    if(isset($_POST['pm_owner']) && $_POST['pm_owner']) { } else {
      $_POST['pm_owner'] = 0;
    }

    if(isset($_POST['pm_complex']) && $_POST['pm_complex']) { } else {
      $_POST['pm_complex'] = 0;
    }

    if(isset($_POST['pm_subdivision']) && $_POST['pm_subdivision']) { } else {
      $_POST['pm_subdivision'] = 0;
    }

    if(isset($_POST['pm_unit']) && $_POST['pm_unit']) { } else {
      $_POST['pm_unit'] = 0;
    }

    if(isset($_POST['pm_msg_type']) && $_POST['pm_msg_type']) { } else {
      $_POST['pm_msg_type'] = 0;
    }

    if(isset($_POST['pm_priority']) && $_POST['pm_priority']) { } else {
      $_POST['pm_priority'] = 0;
    }

    // print_r($ckn_code);
    // echo "<br>";
    // echo $pm_code;
    // print_r($n_code);
    // die();


    if($_POST['pm_id']==''){
        // print_r($_POST);
        // die();

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Private Messages'",$link);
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

        $sqlquery= "INSERT INTO concierge_private_messages(pm_complex,pm_subdivision,pm_unit,pm_contract,pm_owner,pm_msg_type,pm_guest_name,pm_contact_no,pm_email,pm_subject, pm_message,pm_priority,created_user_type,created_user,updated_at) values('$_POST[pm_complex]','$_POST[pm_subdivision]','$_POST[pm_unit]','$_POST[pm_contract]','$_POST[pm_owner]','$_POST[pm_msg_type]','$_POST[pm_guest_name]','$_POST[pm_contact_no]','$_POST[pm_email]','$_POST[pm_subject]','$_POST[pm_message]','$_POST[pm_priority]','$created_user_type','$created_user','$updated_at')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();  

            $pm_atts_item=gw_count($_FILES['pm_attachment']['name']);
            $pm_attachment=$_FILES['pm_attachment'];
            // print_r($_FILES);
            // print_r($_POST['invoice_item_type'][0]);
            // die();

            $attachs = array();
                  
            for($i=0;gw_rel($i, '<', $pm_atts_item);$i++) {
                if($_FILES['pm_attachment']['name'][$i]!='') {  
                    $t_img = '';
                    if((!empty($_FILES["pm_attachment"])) && (gw_num($_FILES['pm_attachment']['error'][$i]) == 0)) {
                      // print_r($_FILES['pm_attachment']['name'][$i]);die();
                      $filename = basename($_FILES['pm_attachment']['name'][$i]);
                      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                      $temp = gw_explode(".",$_FILES["pm_attachment"]["name"][$i]);
                      $newfilename = NewGuid() . '.' .gw_end($temp);
                      move_uploaded_file($_FILES["pm_attachment"]["tmp_name"][$i], ROOT_PATH . '/img/upload/pm_atts/' . $newfilename);
                      $t_img = $newfilename;
                    }

                    $img_tit = "Image_".$i."_".$last_id;

                    $item_sql = "INSERT INTO `concierge_pm_msg_attachments`(pm_id,pm_attachment) VALUES ('".$last_id."','".$t_img."')";
                    // echo $item_sql;die();
                    $result_itm_qry=mysql_query($item_sql,$link); 

                    $file_atc_image = WEB_URL . 'img/upload/pm_atts/' . $t_img;
                    gw_array_push($attachs, $file_atc_image);
                }  
            }

            $to1 = $_POST['owner_email'];
            $to2 = $_POST['pm_email'];

            $subject = $_POST['pm_subject'];
            $msaggg = $_POST['pm_message'];

            $files = '';
            foreach ($attachs as $key => $file) {
              $files.='<p></p><img class="gj_pm_embed_doc" src="'.$file.'" style="width: 100px;height: 100px;">';
            }

            $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
                <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
                <div style="padding: 20px;background-color: #000;color: white;">
                    <h2 style="color: white;margin-top: 0px;">'.$subject.'</h2>
                    '.$msaggg.'

                    '.$files.'
                    <p></p>
                    <p>Thanks & Regards,</p>
                    <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
                </div>
            </div>';             

            if(isset($_POST['pm_msg_type']) && gw_num($_POST['pm_msg_type']) == 2) {
              $headers.= "From: ".$to1." \r\n";

              if(mail($to2,$subject,$txt,$headers)) { 
                  $msg="Mail Send Successfully";
              } else {
                  $msg="Added Successfully";
              }
            } else {
              if(mail($to1,$subject,$txt,$headers)) { 
                  $msg="Mail Send Successfully";
              } else {
                  $msg="Added Successfully";
              }
            }

            // $msg="Added Successfully";
            $a_url = WEB_URL . 'concierge/private_messages_list.php?m=add';
            header("Location: $a_url");
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Private Messages'",$link);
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

        $sqlupdate="UPDATE concierge_private_messages SET pm_complex = '$_POST[pm_complex]', pm_subdivision = '$_POST[pm_subdivision]', pm_unit = '$_POST[pm_unit]', pm_contract = '$_POST[pm_contract]',pm_owner='$_POST[pm_owner]',pm_msg_type='$_POST[pm_msg_type]',pm_guest_name='$_POST[pm_guest_name]',pm_contact_no='$_POST[pm_contact_no]',pm_email='$_POST[pm_email]',pm_subject='$_POST[pm_subject]',pm_message='$_POST[pm_message]',pm_priority='$_POST[pm_priority]',updated_at='$updated_at' WHERE pm_id='$_POST[pm_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $pm_atts_item=gw_count($_FILES['pm_attachment']['name']);
            $pm_atts_hdn_item=gw_count($_POST['pm_attachment_hdn']);
            $pm_attachment=$_FILES['pm_attachment'];
            $pm_attachment_hdn=$_POST['pm_attachment_hdn'];
            // print_r($_FILES);
            // print_r($_POST['invoice_item_type'][0]);
            // die();

            $sqlx= "DELETE FROM `concierge_pm_msg_attachments` WHERE pm_id = ".$_POST['pm_id'];
            mysql_query($sqlx,$link);

            $attachs = array();
              
            if($pm_atts_item) {  
              for($i=0;gw_rel($i, '<', $pm_atts_item);$i++) {
                  if($_FILES['pm_attachment']['name'][$i]!='') {  
                      $t_img = '';
                      if((!empty($_FILES["pm_attachment"])) && (gw_num($_FILES['pm_attachment']['error'][$i]) == 0)) {
                        // print_r($_FILES['pm_attachment']['name'][$i]);die();
                        $filename = basename($_FILES['pm_attachment']['name'][$i]);
                        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                        $temp = gw_explode(".",$_FILES["pm_attachment"]["name"][$i]);
                        $newfilename = NewGuid() . '.' .gw_end($temp);
                        move_uploaded_file($_FILES["pm_attachment"]["tmp_name"][$i], ROOT_PATH . '/img/upload/pm_atts/' . $newfilename);
                        $t_img = $newfilename;
                      }

                      $img_tit = "Image_".$i."_".$last_id;

                      $item_sql = "INSERT INTO `concierge_pm_msg_attachments`(pm_id,pm_attachment) VALUES ('".$_POST['pm_id']."','".$t_img."')";
                      // echo $item_sql;die();
                      $result_itm_qry=mysql_query($item_sql,$link); 

                      $file_atc_image = WEB_URL . 'img/upload/pm_atts/' . $t_img;
                      gw_array_push($attachs, $file_atc_image);
                  }  
              }
            }

            if($pm_atts_hdn_item) {
              for($i=0;gw_rel($i, '<', $pm_atts_hdn_item);$i++) {
                  if($_POST['pm_attachment_hdn'][$i]!='') {  
                      $t_img = $_POST['pm_attachment_hdn'][$i];
                      

                      $img_tit = "Image_".$i."_".$_POST['pm_id'];

                      $item_sql = "INSERT INTO `concierge_pm_msg_attachments`(pm_id,pm_attachment) VALUES ('".$_POST['pm_id']."','".$t_img."')";
                      // echo $item_sql;die();
                      $result_itm_qry=mysql_query($item_sql,$link); 

                      $file_atc_image = WEB_URL . 'img/upload/pm_atts/' . $t_img;
                      gw_array_push($attachs, $file_atc_image);
                  }  
              }
            }

            $to1 = $_POST['owner_email'];
            $to2 = $_POST['pm_email'];

            $subject = $_POST['pm_subject'];
            $msaggg = $_POST['pm_message'];

            $files = '';
            foreach ($attachs as $key => $file) {
              $files.='<p></p><img class="gj_pm_embed_doc" src="'.$file.'" style="width: 100px;height: 100px;">';
            }

            $txt = '<div class="gj_mail" style="border: 10px solid #ffd600ab;width: 600px;margin: auto;position: relative;background-color: white;">
                <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
                <div style="padding: 20px;background-color: #000;color: white;">
                    <h2 style="color: white;margin-top: 0px;">'.$subject.'</h2>
                    '.$msaggg.'

                    '.$files.'
                    <p></p>
                    <p>Thanks & Regards,</p>
                    <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
                </div>
            </div>';  

            if(isset($_POST['pm_msg_type']) && gw_num($_POST['pm_msg_type']) == 2) {
              $headers.= "From: ".$to1." \r\n";

              if(mail($to2,$subject,$txt,$headers)) { 
                  $msg="Mail Send Successfully";
              } else {
                  $msg="Updated Successfully";
              }
            } else {
              if(mail($to1,$subject,$txt,$headers)) { 
                  $msg="Mail Send Successfully";
              } else {
                  $msg="Updated Successfully";
              }
            }

            // if(mail('teamadsdev5@gmail.com',$subject,$txt,$headers)) {}

            // echo $txt;die();  

            // $msg="Updated Successfully";
            $a_url = WEB_URL . 'concierge/private_messages_list.php?m=up';
            header("Location: $a_url");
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
  $resulting = mysql_query("SELECT * FROM concierge_private_messages WHERE pm_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $pm_id=$rowcheck['pm_id'];
  $pm_complex=$rowcheck['pm_complex'];
  $pm_subdivision=$rowcheck['pm_subdivision'];
  $pm_unit=$rowcheck['pm_unit'];
  $pm_contract=$rowcheck['pm_contract'];
  $pm_owner=$rowcheck['pm_owner'];
  $pm_msg_type=$rowcheck['pm_msg_type'];
  $pm_guest_name=$rowcheck['pm_guest_name'];
  $pm_contact_no=$rowcheck['pm_contact_no'];
  $pm_email=$rowcheck['pm_email'];
  $pm_subject=$rowcheck['pm_subject'];
  $pm_message=$rowcheck['pm_message'];
  $pm_priority=$rowcheck['pm_priority'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

    $form_url = WEB_URL . "concierge/add_private_messages.php?id=".$_GET['id'];
}
?>
<section class="content-header">
  <h1>Private Messages</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Send Private Message</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "concierge/private_messages_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
  <!-- <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div> -->
</section>

<section class="content gj_inv_add_edit_sec gj_seq_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="pm_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" id="pm_id" name="pm_id" value="<?php echo $pm_id; ?>">
        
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
                        <?php echo 'Private Message Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_seq_sec1" id="gj_seq_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-12">
                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="pm_complex">Complex :</label>

                                  <select name="pm_complex" id="pm_complex">
                                      <option value="0"> Select Complex</option>
                                      <?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info order by bldid ASC",$link);
                                      while($row_cpomplex = mysql_fetch_array($result_complex)) { ?>
                                          <option value="<?php echo $row_cpomplex['bldid'] ?>" <?php if(gw_eq($pm_complex , $row_cpomplex['bldid'])){echo 'selected';}?> > <?php echo $row_cpomplex['name']; ?> </option>
                                      <?php } ?>
                                  </select>                  
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="pm_subdivision">Sub Division :</label>

                                  <select name="pm_subdivision" id="pm_subdivision">
                                      <option value="0"> Select Sub Division</option>
                                  </select>     

                                  <input type="hidden" name="pm_subdivision_hdn" value="<?php echo $pm_subdivision; ?>" class="gj_pm_subdivision_hdn">             
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="pm_unit">Unit :</label>

                                  <select name="pm_unit" id="pm_unit">
                                      <option value="0"> Select Unit</option>
                                  </select>          

                                  <input type="hidden" name="pm_unit_hdn" value="<?php echo $pm_unit; ?>" class="gj_pm_unit_hdn">            
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="pm_contract">Contract ID :</label>

                                  <input type="text" readonly name="pm_contract_hdn" id="pm_contract_hdn" value="">      

                                  <input type="hidden" name="pm_contract" value="<?php echo $pm_contract; ?>" class="gj_pm_contract">                 
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="pm_owner">Owner :</label>

                                  <input type="text" readonly name="pm_owner_hdn" id="pm_owner_hdn" value="">      

                                  <input type="hidden" name="pm_owner" value="<?php echo $pm_owner; ?>" class="gj_pm_owner"> 

                                  <input type="hidden" name="owner_email" value="<?php echo $owner_email; ?>" class="gj_pm_owner_email">  
                                                 
                                  <input type="hidden" name="unit_owner_type" value="<?php echo $unit_owner_type; ?>" class="gj_unit_owner_type">                 
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="pm_msg_type">Message Type :</label>

                                  <select name="pm_msg_type" id="pm_msg_type">
                                      <option value="0"> Select Type</option>

                                      <?php foreach ($pm_mtps as $pmt_key => $pmt_value) {
                                        if(gw_eq($pmt_key , $pm_msg_type)) {
                                          echo '<option selected value="'.$pmt_key.'">'.$pmt_value.'</option>';
                                        } else {
                                          echo '<option value="'.$pmt_key.'">'.$pmt_value.'</option>';
                                        }
                                      } ?>
                                  </select>            
                                </div>
                              </div>

                              <div class="col-md-4 gj_guest_dets_div" style="display: none;">
                                <div class="form-group">
                                  <label for="pm_guest_name">Guest Name :</label>

                                  <input type="text" name="pm_guest_name" id="pm_guest_name" value="<?php echo $pm_guest_name; ?>">    
                                </div>
                              </div>

                              <div class="col-md-4 gj_guest_dets_div" style="display: none;">
                                <div class="form-group">
                                  <label for="pm_contact_no">Contact No :</label>

                                  <input type="text" name="pm_contact_no" id="pm_contact_no" value="<?php echo $pm_contact_no; ?>">    
                                </div>
                              </div>

                              <div class="col-md-4 gj_guest_dets_div" style="display: none;">
                                <div class="form-group">
                                  <label for="pm_email">Email :</label>

                                  <input type="email" name="pm_email" id="pm_email" value="<?php echo $pm_email; ?>">    
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="pm_subject">Subject :</label>

                                  <input type="text" name="pm_subject" id="pm_subject" value="<?php echo $pm_subject; ?>">    
                                </div>
                              </div>

                              <div class="col-md-4">
                                <div class="form-group">
                                  <label for="pm_priority">Priority :</label>
                                    <select id="pm_priority" name="pm_priority" class="gj_srh_unit">
                                        <?php foreach ($pm_pty as $pty_key => $pty_value) {
                                            if(gw_eq($pty_key , $pm_priority)) {
                                                echo '<option value="'.$pty_key.'" selected>'.$pty_value.'</option>';
                                            } else {
                                                echo '<option value="'.$pty_key.'">'.$pty_value.'</option>';
                                            }
                                        } ?>
                                    </select>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_pm_message_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Message';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_pm_message_sec">
                          <div class="col-xs-12 form-group">
                            <label>Message :</label>

                            <textarea name="pm_message" class="gj_pm_message"><?php echo $pm_message; ?></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <section class="content contractnewclass gj_pm_attach_img_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Attachment';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_pm_ath_img_sec">
                          <div class="gj_ach_img_table table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Attachment</th>
                                        <th>Upload</th>
                                        <th><button type="button" class="btn btn-primary gj_ach_img_add_but">Add</button></th>
                                    </tr>
                                </thead>

                                <tbody class="gj_ach_img_tbdy">
                                  <?php 
                                    $ach_image = WEB_URL . 'img/no_image.jpg';

                                    if(isset($pm_id) && $pm_id) { 
                                    $result_aimgs = mysql_query("SELECT a.* FROM concierge_pm_msg_attachments as a WHERE a.pm_id=".$pm_id);
                                    while($res_acimg = mysql_fetch_array($result_aimgs)) { 
                                      if($res_acimg['pm_attachment'] != ''){
                                        $ach_image = WEB_URL . 'img/upload/pm_atts/' . $res_acimg['pm_attachment'];
                                      } ?>

                                      <tr>
                                        <td class="gj_ach_emb_td">
                                          <embed class="gj_pm_embed_doc" src="<?php echo $ach_image; ?>" style="width: 100px;height: 100px;"></embed>
                                        </td>
                                        <td>
                                          <input type="file" name="pm_attachment[]" accept="image/*">
                                          <input type="hidden" value="<?php echo $res_acimg['pm_attachment']; ?>" name="pm_attachment_hdn[]">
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

                <div class="row">
                    <div class="col-md-12">
                        <div class="gj_submit_but_div">
                            <button type="submit" class="gj_pm_submit_but btn btn-success">Send Message</button>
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
        $(".gj_ach_img_tbdy").append('<tr><td></td><td><input type="file" name="pm_attachment[]" accept="image/*"></td><td class="gj_ach_img_del_td"><i class="fa fa-trash-o gj_ach_img_del"></i> </td></tr>');
    });

    $('body').on('click', '.gj_ach_img_del', function(event){
        $(this).closest('tr').remove();
    });

    $('body').on('change', '#pm_msg_type', function(event){
        if($('#pm_msg_type').val() == 2) {
          $('.gj_guest_dets_div').slideDown();
        } else {
          $('.gj_guest_dets_div').slideUp();
        }
    });

    if($('#pm_msg_type').val() == 2) {
      $('.gj_guest_dets_div').slideDown();
    } else {
      $('.gj_guest_dets_div').slideUp();
    }

    $('body').on('change', '#pm_complex', function(){
        var buildid = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
          data: {buildid : buildid},
            success: function(data){
              $('#pm_subdivision').html(data);         
          },       
        });
    });

    $('body').on('change', '#pm_subdivision', function(){
        var complex = $('#pm_complex').val();
        var floorid = $(this).val();
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
        
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#pm_unit').html(data);         
          },       
        });
    });

    $('body').on('change', '#pm_unit', function(){
        var complex = $('#pm_complex').val();
        var subdivis = $('#pm_subdivision').val();
        var unit = $(this).val();
        
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."concierge/ajax_concierge.php"; ?>',
          dataType:"json",
          data: {complex : complex, subdivis : subdivis, unit : unit, type : 'get_pm_con_own'},
          success: function(data){
            if(data['error'] == 1) {
              $('#pm_contract_hdn').val(data['contract_ID']);
              $('.gj_pm_contract').val(data['contract_id']);
              $('#pm_owner_hdn').val(data['owner_name']);
              $('.gj_pm_owner').val(data['owner_id']);
              $('.gj_pm_owner_email').val(data['owner_email']);
              $('.gj_unit_owner_type').val(data['unit_owner_type']);
            }         
          },       
        });
    });

    if($('#pm_complex').val()) {
      var buildid = $('#pm_complex').val();
      var floor = '';
      var unit = '';

      if($('.gj_pm_subdivision_hdn').val()) {
        floor = $('.gj_pm_subdivision_hdn').val();
      }

      if($('.gj_pm_unit_hdn').val()) {
        unit = $('.gj_pm_unit_hdn').val();
      }


      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
    
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#pm_subdivision').html(data);      

          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
            data: {floorid : floor, unit : unit, all : 'all'},
            success: function(data){
              $('#pm_unit').html(data);  

              $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL."concierge/ajax_concierge.php"; ?>',
                dataType:"json",
                data: {complex : buildid, subdivis : floor, unit : unit, type : 'get_pm_con_own'},
                success: function(data){
                  if(data['error'] == 1) {
                    $('#pm_contract_hdn').val(data['contract_ID']);
                    $('.gj_pm_contract').val(data['contract_id']);
                    $('#pm_owner_hdn').val(data['owner_name']);
                    $('.gj_pm_owner').val(data['owner_id']);
                    $('.gj_pm_owner_email').val(data['owner_email']);
                    $('.gj_unit_owner_type').val(data['unit_owner_type']);
                  }         
                },       
              });       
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
      $('.gj_pm_message').summernote({
        placeholder: 'Enter Message',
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