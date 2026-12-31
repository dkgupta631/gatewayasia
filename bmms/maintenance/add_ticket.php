<?php require_once __DIR__ . '/../../php_compat.php';

include('../../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}
?>
<?php
// print_r($_SESSION);die();

$form_url = WEB_URL . "bmms/maintenance/add_ticket.php";

$his_ststs = ['confirmed', 'reserved'];
$his_ststs = gw_implode("','", $his_ststs);

$ts_urgency = array('1' => 'Normal','2' => 'Priority','3' => 'High');

$t_bills = array('1' => 'Billable','2' => 'Non Billable');

$t_sts = array('1' => 'Open','2' => 'Closed');

$created_user_type = 0;
$created_user = 0;
$ticket_charge = 0.00;


if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $created_user = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $created_user_type = $_SESSION['login_type'];
}

$ticket_id='';
$ticket_no='';
$ticket_date=gw_date("Y-m-d");
$ticket_ref_complaint='';
$ticket_service_type='';
$ticket_complex='';
$ticket_subdivision='';
$ticket_unit='';
$ticket_service_urgency='';
$ticket_description='';
$ticket_action_required='';
$ticket_bill='';
$ticket_charge='';
$ticket_res_desc='';
$ticket_status=1;
$ticket_report_by='';
$ticket_attended_by='';
$updated_at=gw_date("Y-m-d");

if(isset($_POST['ticket_service_type'])){
    // echo "doing";die();
    // print_r($_POST);
    // print_r($_FILES);
    // die();
    if(isset($_POST['ticket_date']) && $_POST['ticket_date']) {
      $_POST['ticket_date'] = gw_date('Y-m-d', gw_strtotime($_POST['ticket_date']));
    } else {
      $_POST['ticket_date'] = gw_date('Y-m-d');
    }

    if(isset($_POST['ticket_service_type']) && $_POST['ticket_service_type']) { } else {
      $_POST['ticket_service_type'] = 0;
    }

    if(isset($_POST['ticket_ref_complaint']) && $_POST['ticket_ref_complaint']) { } else {
      $_POST['ticket_ref_complaint'] = 0;
    }

    if(isset($_POST['ticket_complex']) && $_POST['ticket_complex']) { } else {
      $_POST['ticket_complex'] = 0;
    }

    if(isset($_POST['ticket_subdivision']) && $_POST['ticket_subdivision']) { } else {
      $_POST['ticket_subdivision'] = 0;
    }

    if(isset($_POST['ticket_unit']) && $_POST['ticket_unit']) { } else {
      $_POST['ticket_unit'] = 0;
    }

    if(isset($_POST['ticket_service_urgency']) && $_POST['ticket_service_urgency']) { } else {
      $_POST['ticket_service_urgency'] = 1;
    }

    if(isset($_POST['ticket_bill']) && $_POST['ticket_bill']) { } else {
      $_POST['ticket_bill'] = 2;
    }

    if(isset($_POST['ticket_charge']) && $_POST['ticket_charge']) { } else {
      $_POST['ticket_charge'] = 0.00;
    }

    if(isset($_POST['ticket_status']) && $_POST['ticket_status']) {
    } else {
      $_POST['ticket_status'] = 1;
    }

    if(isset($_POST['ticket_report_by']) && $_POST['ticket_report_by']) {
    } else {
      $_POST['ticket_report_by'] = 0;
    }

    $res_n_code = mysql_query("SELECT * FROM tickets_table ORDER BY ticket_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);

    $copx = 'Complex';
    $res_n_coplx = mysql_query("SELECT * FROM tbl_add_building_info WHERE bldid=".$_POST['ticket_complex'],$link);
    if($n_coplx = mysql_fetch_array($res_n_coplx)) {
      // $copx = str_replace(" ","",$n_coplx['name']);
      $copx = gw_trim(str_replace(' ','',$n_coplx['name']));
    }
    
    $year = gw_date('Y');
    $max_id = "000001";
    $m_no = 1;
    $max_st = "TK_".$copx.'/';
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['ticket_no'];
        // echo $max;
        // $max_no = substr($max, 9);
        $max_no = gw_explode('-', $max);
        if(isset($max_no[1]) && $max_no[1]) {
          $m_no = $max_no[1];
        } else {
          $m_no = 1;
        }

        if(isset($max_no['0']) && $max_no['0']) {
          $max_yr = gw_explode('/', $max_no['0']);

          if(isset($max_yr[1]) && gw_eq($year , $max_yr[1])) {
            $increment = (int)$m_no + 1;
            $ticket_no = $max_st.sprintf("%06d", $increment);
          } else {
            $ticket_no = $max_st.$max_id;
          }
        } else {
          $ticket_no = $max_st.$max_id;
        }

        // $max_y = substr($max, 4);
        // $max_yr = explode('-', $max_y);
    } else {
        $ticket_no = $max_st.$max_id;
    }

    $res_ckn_code = mysql_query("SELECT * FROM tickets_table WHERE ticket_no ='".$ticket_no."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    // print_r($ckn_code);
    // echo "<br>";
    // print_r($n_code);
    // die();
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['ticket_id'];
            $max = $n_code['ticket_no'];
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
                    $ticket_no = $max_st.sprintf("%06d", $increment);
                  } else {
                    $ticket_no = $max_st.$max_id;
                  }
                } else {
                  $ticket_no = $max_st.$max_id;
                }
            } else {
                $ticket_no = $max_st.$max_id;
            }
        }
    }



    if($_POST['ticket_id']==''){
        // print_r($_POST);
        // die();

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Tickets'",$link);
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

        // Handle maintenance asset data
        $maintenance_asset_data = array();
        if(!empty($_POST['maintenance_asset_type_ids']) && is_array($_POST['maintenance_asset_type_ids'])) {
          for($i = 0; gw_num($i) < gw_count($_POST['maintenance_asset_type_ids']); $i++) {
            if(!empty($_POST['maintenance_asset_type_ids'][$i])) {
              $maintenance_asset_data[] = array(
                'asset_type_id' => $_POST['maintenance_asset_type_ids'][$i],
                'asset_id' => !empty($_POST['maintenance_asset_ids'][$i]) ? $_POST['maintenance_asset_ids'][$i] : '',
                'interval' => !empty($_POST['maintenance_intervals'][$i]) ? $_POST['maintenance_intervals'][$i] : ''
              );
            }
          }
        }
        $maintenance_asset_json = !empty($maintenance_asset_data) ? json_encode($maintenance_asset_data) : NULL;

        $sqlquery= "INSERT INTO tickets_table(ticket_no,ticket_date,ticket_ref_complaint,ticket_service_type,ticket_complex,ticket_subdivision,ticket_unit,ticket_service_urgency,ticket_description,ticket_action_required,ticket_bill, ticket_charge, ticket_res_desc, ticket_status, ticket_report_by, ticket_attended_by,created_user_type,created_user,updated_at,maintenance_asset_data) values('$ticket_no','$_POST[ticket_date]','$_POST[ticket_ref_complaint]','$_POST[ticket_service_type]','$_POST[ticket_complex]','$_POST[ticket_subdivision]','$_POST[ticket_unit]','$_POST[ticket_service_urgency]','$_POST[ticket_description]','$_POST[ticket_action_required]','$_POST[ticket_bill]','$_POST[ticket_charge]','$_POST[ticket_res_desc]','$_POST[ticket_status]','$_POST[ticket_report_by]','$_POST[ticket_attended_by]','$created_user_type','$created_user','$updated_at','$maintenance_asset_json')";
        // echo $sqlquery;die();
         
        $query= mysql_query($sqlquery,$link);
        if($query) {
        // if(1==1) {
            $last_id = mysql_insert_id();    
            // $last_id = 1;    
          
            $tck_img_item=gw_count($_FILES['ticket_image']['name']);
            // $tck_img_hdn_item=count($_POST['ticket_image_hdn']);
            $ticket_image=$_FILES['ticket_image'];
            // $ticket_image_hdn=$_POST['ticket_image_hdn'];
            
            // print_r($_FILES);
            // print_r($_POST['invoice_item_type'][0]);
            // die();
                  
            for($i=0;gw_rel($i, '<', $tck_img_item);$i++) {
                if($_FILES['ticket_image']['name'][$i]!='') {  
                    $t_img = '';
                    if((!empty($_FILES["ticket_image"])) && (gw_num($_FILES['ticket_image']['error'][$i]) == 0)) {
                      // print_r($_FILES['ticket_image']['name'][$i]);die();
                      $filename = basename($_FILES['ticket_image']['name'][$i]);
                      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                      if(($ext == "jpg" && $_FILES["ticket_image"]["type"][$i] == 'image/jpeg') || ($ext == "png" && $_FILES["ticket_image"]["type"][$i] == 'image/png') || ($ext == "gif" && $_FILES["ticket_image"]["type"][$i] == 'image/gif')){   
                        $temp = gw_explode(".",$_FILES["ticket_image"]["name"][$i]);
                        $newfilename = NewGuid() . '.' .gw_end($temp);
                        move_uploaded_file($_FILES["ticket_image"]["tmp_name"][$i], ROOT_PATH . '/img/upload/tck_img/' . $newfilename);
                        $t_img = $newfilename;
                      }
                    }

                    $img_tit = "Image_".$i."_".$last_id;

                    $item_sql = "INSERT INTO `tickets_images`(ticket_id,img_title,ticket_image) VALUES ('".$last_id."','".$img_tit."','".$t_img."')";
                    // echo $item_sql;die();
                    $result_itm_qry=mysql_query($item_sql,$link); 
                }  
            }

            $tck_vid_item=gw_count($_FILES['ticket_video']['name']);
            // $tck_vid_hdn_item=count($_POST['ticket_video_hdn']);
            $ticket_video=$_FILES['ticket_video'];
            // $ticket_video_hdn=$_POST['ticket_video_hdn'];

            for($i=0;gw_rel($i, '<', $tck_vid_item);$i++) {
                if($_FILES['ticket_video']['name'][$i]!='') {  
                    $t_vid = '';
                    if((!empty($_FILES["ticket_video"])) && (gw_num($_FILES['ticket_video']['error'][$i]) == 0)) {
                      // print_r($_FILES['ticket_video']['name'][$i]);die();
                      $filename = basename($_FILES['ticket_video']['name'][$i]);
                      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                      
                      $temp = gw_explode(".",$_FILES["ticket_video"]["name"][$i]);
                      $newfilename = NewGuid() . '.' .gw_end($temp);
                      move_uploaded_file($_FILES["ticket_video"]["tmp_name"][$i], ROOT_PATH . '/img/upload/tck_vid/' . $newfilename);
                      $t_vid = $newfilename;
                    }

                    $vid_tit = "Video_".$i."_".$last_id;

                    $vid_item_sql = "INSERT INTO `tickets_videos`(ticket_id,vid_title,ticket_video) VALUES ('".$last_id."','".$vid_tit."','".$t_vid."')";
                    // echo $vid_item_sql;die();
                    $result_vid_qry=mysql_query($vid_item_sql,$link); 
                }  
            }

            if(gw_num($_POST['ticket_status']) == 2) {
              if(isset($_POST['ticket_ref_complaint']) && $_POST['ticket_ref_complaint']) {
                $sql_com = "UPDATE `tbl_add_complain` SET `c_re`='yes',`status`='closed' WHERE complain_id='".$_POST['ticket_ref_complaint']."'";
                mysql_query($sql_com,$link);
              }
            }

            $msg="Added Successfully";
            $a_url = WEB_URL . 'ticket/ticket_list.php?m=add';
            header("Location: $a_url");
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Tickets'",$link);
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

        $sqlupdate="UPDATE tickets_table SET ticket_date = '$_POST[ticket_date]', ticket_ref_complaint = '$_POST[ticket_ref_complaint]', ticket_service_type = '$_POST[ticket_service_type]',ticket_complex='$_POST[ticket_complex]',ticket_subdivision='$_POST[ticket_subdivision]',ticket_unit='$_POST[ticket_unit]',ticket_service_urgency='$_POST[ticket_service_urgency]',ticket_description='$_POST[ticket_description]',ticket_action_required='$_POST[ticket_action_required]',ticket_bill='$_POST[ticket_bill]',ticket_charge='$_POST[ticket_charge]',ticket_res_desc='$_POST[ticket_res_desc]',ticket_status='$_POST[ticket_status]',ticket_report_by='$_POST[ticket_report_by]',ticket_attended_by='$_POST[ticket_attended_by]',updated_at='$updated_at' WHERE ticket_id='$_POST[ticket_id]'";
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $tck_img_item=gw_count($_FILES['ticket_image']['name']);
            $tck_img_hdn_item=gw_count($_POST['ticket_image_hdn']);
            $ticket_image=$_FILES['ticket_image'];
            $ticket_image_hdn=$_POST['ticket_image_hdn'];
            
            // print_r($_FILES);
            // print_r($_POST['invoice_item_type'][0]);
            // die();

            $sqlx= "DELETE FROM `tickets_images` WHERE ticket_id = ".$_POST['ticket_id'];
            mysql_query($sqlx,$link);
                  
            if($tck_img_item) {
              for($i=0;gw_rel($i, '<', $tck_img_item);$i++) {
                  if($_FILES['ticket_image']['name'][$i]!='') {  
                      $t_img = '';
                      if((!empty($_FILES["ticket_image"])) && (gw_num($_FILES['ticket_image']['error'][$i]) == 0)) {
                        // print_r($_FILES['ticket_image']['name'][$i]);die();
                        $filename = basename($_FILES['ticket_image']['name'][$i]);
                        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                        if(($ext == "jpg" && $_FILES["ticket_image"]["type"][$i] == 'image/jpeg') || ($ext == "png" && $_FILES["ticket_image"]["type"][$i] == 'image/png') || ($ext == "gif" && $_FILES["ticket_image"]["type"][$i] == 'image/gif')){   
                          $temp = gw_explode(".",$_FILES["ticket_image"]["name"][$i]);
                          $newfilename = NewGuid() . '.' .gw_end($temp);
                          move_uploaded_file($_FILES["ticket_image"]["tmp_name"][$i], ROOT_PATH . '/img/upload/tck_img/' . $newfilename);
                          $t_img = $newfilename;
                        }
                      }

                      $img_tit = "Image_".$i."_".$_POST['ticket_id'];

                      $item_sql = "INSERT INTO `tickets_images`(ticket_id,img_title,ticket_image) VALUES ('".$_POST['ticket_id']."','".$img_tit."','".$t_img."')";
                      // echo $item_sql;die();
                      $result_itm_qry=mysql_query($item_sql,$link); 
                  }  
              }
            }

            if($tck_img_hdn_item) {
              for($i=0;gw_rel($i, '<', $tck_img_hdn_item);$i++) {
                  if($_POST['ticket_image_hdn'][$i]!='') {  
                      $t_img = $_POST['ticket_image_hdn'][$i];
                      

                      $img_tit = "Image_".$i."_".$_POST['ticket_id'];

                      $item_sql = "INSERT INTO `tickets_images`(ticket_id,img_title,ticket_image) VALUES ('".$_POST['ticket_id']."','".$img_tit."','".$t_img."')";
                      // echo $item_sql;die();
                      $result_itm_qry=mysql_query($item_sql,$link); 
                  }  
              }
            }

            $tck_vid_item=gw_count($_FILES['ticket_video']['name']);
            $tck_vid_hdn_item=gw_count($_POST['ticket_video_hdn']);
            $ticket_video=$_FILES['ticket_video'];
            $ticket_video_hdn=$_POST['ticket_video_hdn'];

            $sqly= "DELETE FROM `tickets_videos` WHERE ticket_id = ".$_POST['ticket_id'];
            mysql_query($sqly,$link);

            for($i=0;gw_rel($i, '<', $tck_vid_item);$i++) {
                if($_FILES['ticket_video']['name'][$i]!='') {  
                    $t_vid = '';
                    if((!empty($_FILES["ticket_video"])) && (gw_num($_FILES['ticket_video']['error'][$i]) == 0)) {
                      // print_r($_FILES['ticket_video']['name'][$i]);die();
                      $filename = basename($_FILES['ticket_video']['name'][$i]);
                      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                      
                      $temp = gw_explode(".",$_FILES["ticket_video"]["name"][$i]);
                      $newfilename = NewGuid() . '.' .gw_end($temp);
                      move_uploaded_file($_FILES["ticket_video"]["tmp_name"][$i], ROOT_PATH . '/img/upload/tck_vid/' . $newfilename);
                      $t_vid = $newfilename;
                    }

                    $vid_tit = "Video_".$i."_".$_POST['ticket_id'];

                    $vid_item_sql = "INSERT INTO `tickets_videos`(ticket_id,vid_title,ticket_video) VALUES ('".$_POST['ticket_id']."','".$vid_tit."','".$t_vid."')";
                    // echo $vid_item_sql;die();
                    $result_vid_qry=mysql_query($vid_item_sql,$link); 
                }  
            }

            if($tck_vid_hdn_item) {
              for($i=0;gw_rel($i, '<', $tck_vid_hdn_item);$i++) {
                  if($_POST['ticket_video_hdn'][$i]!='') {  
                      $t_vid = $_POST['ticket_video_hdn'][$i];
                      

                      $vid_tit = "Video_".$i."_".$_POST['ticket_id'];

                      $item_sql = "INSERT INTO `tickets_videos`(ticket_id,vid_title,ticket_video) VALUES ('".$_POST['ticket_id']."','".$vid_tit."','".$t_vid."')";
                      // echo $item_sql;die();
                      $result_itm_qry=mysql_query($item_sql,$link); 
                  }  
              }
            }

            if(gw_num($_POST['ticket_status']) == 2) {
              if(isset($_POST['ticket_ref_complaint']) && $_POST['ticket_ref_complaint']) {
                $sql_com = "UPDATE `tbl_add_complain` SET `c_re`='yes',`status`='closed' WHERE complain_id='".$_POST['ticket_ref_complaint']."'";
                // echo $sql_com;die();
                mysql_query($sql_com,$link);
              }
            }

            $msg="Updated Successfully";
            $a_url = WEB_URL . 'ticket/ticket_list.php?m=up';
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
  $resulting = mysql_query("SELECT * FROM tickets_table WHERE ticket_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $ticket_id=$rowcheck['ticket_id'];
  $ticket_no=$rowcheck['ticket_no'];
  $ticket_date=$rowcheck['ticket_date'];
  $ticket_ref_complaint=$rowcheck['ticket_ref_complaint'];
  $ticket_service_type=$rowcheck['ticket_service_type'];
  $ticket_complex=$rowcheck['ticket_complex'];
  $ticket_subdivision=$rowcheck['ticket_subdivision'];
  $ticket_unit=$rowcheck['ticket_unit'];
  $ticket_service_urgency=$rowcheck['ticket_service_urgency'];
  $ticket_description=$rowcheck['ticket_description'];
  $ticket_action_required=$rowcheck['ticket_action_required'];
  $ticket_bill=$rowcheck['ticket_bill'];
  $ticket_charge=$rowcheck['ticket_charge'];
  $ticket_res_desc=$rowcheck['ticket_res_desc'];
  $ticket_status=$rowcheck['ticket_status'];
  $ticket_report_by=$rowcheck['ticket_report_by'];
  $ticket_attended_by=$rowcheck['ticket_attended_by'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];

    $form_url = WEB_URL . "ticket/add_ticket.php?id=".$_GET['id'];
}
?>
<section class="content-header">
  <h1>Ticket</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Ticket</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "ticket/ticket_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
  <!-- <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div> -->
</section>

<section class="content gj_inv_add_edit_sec gj_tck_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="tck_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="ticket_id" value="<?php echo $ticket_id; ?>">
        
            <div class="box-body">
                <span style="color: red;">
                    <?php echo $msg; ?>
                </span>

                <div id="errobookingmessage">
                </div>

                <section class="content contractnewclass gj_tck_base_sec">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Ticket Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows gj_tck_sec1" id="gj_tck_sec1">
                          <div class="gj_tst_row">
                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="invoice_no">Ticket Date :</label>

                                <input type="date" name="ticket_date" id="ticket_date" value="<?php echo $ticket_date; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ticket_ref_complaint">Ref Complaint Code :</label>

                                <select name="ticket_ref_complaint" id="ticket_ref_complaint">
                                    <option value="0"> Select Reference</option>
                                    <?php $res_com_ref = mysql_query("SELECT * FROM tbl_add_complain Where status='open' ORDER BY complain_id DESC",$link);
                                    while($com_ref = mysql_fetch_array($res_com_ref)) { ?>
                                        <option value="<?php echo $com_ref['complain_id'] ?>" <?php if(gw_eq($ticket_ref_complaint , $com_ref['complain_id'])){echo 'selected';}?> > <?php echo $com_ref['complaint_code']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ticket_service_type">Service Type :</label>

                                <select name="ticket_service_type" id="ticket_service_type">
                                    <option value="0"> Select service</option>
                                    <?php $res_stype = mysql_query("SELECT * FROM service_types ORDER BY serv_type_id DESC",$link);
                                    while($stype = mysql_fetch_array($res_stype)) { ?>
                                        <option value="<?php echo $stype['serv_type_id'] ?>" <?php if(gw_eq($ticket_service_type , $stype['serv_type_id'])){echo 'selected';}?> > <?php echo $stype['service_type']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ticket_complex">Complex :</label>

                                <select name="ticket_complex" id="ticket_complex">
                                    <option value="0"> Select Complex</option>
                                    <?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
                                    while($row_cpomplex = mysql_fetch_array($result_complex)) { ?>
                                        <option value="<?php echo $row_cpomplex['bldid'] ?>" <?php if(gw_eq($ticket_complex , $row_cpomplex['bldid'])){echo 'selected';}?> > <?php echo $row_cpomplex['name']; ?> </option>
                                    <?php } ?>
                                </select>                  
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ticket_subdivision">Sub Division :</label>

                                <select name="ticket_subdivision" id="ticket_subdivision">
                                    <option value="0"> Select Sub Division</option>
                                </select>     

                                <input type="hidden" name="ticket_subdivision_hdn" value="<?php echo $ticket_subdivision; ?>" class="gj_ticket_subdivision_hdn">             
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ticket_unit">Unit :</label>

                                <select name="ticket_unit" id="ticket_unit">
                                    <option value="0"> Select Unit</option>
                                </select>          

                                <input type="hidden" name="ticket_unit_hdn" value="<?php echo $ticket_unit; ?>" class="gj_ticket_unit_hdn">            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ticket_service_urgency">Service Urgency :</label>

                                <select name="ticket_service_urgency" id="ticket_service_urgency">
                                    <option value="0"> Select Service Urgency</option>

                                    <?php foreach ($ts_urgency as $tsu_key => $tsu_value) {
                                      if(gw_eq($tsu_key , $ticket_service_urgency)) {
                                        echo '<option selected value="'.$tsu_key.'">'.$tsu_value.'</option>';
                                      } else {
                                        echo '<option value="'.$tsu_key.'">'.$tsu_value.'</option>';
                                      }
                                    } ?>
                                </select>            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ticket_bill">Bill Type :</label>

                                <select name="ticket_bill" id="ticket_bill">
                                    <option value="0"> Select Bill Type</option>

                                    <?php foreach ($t_bills as $tbil_key => $tbil_value) {
                                      if(gw_eq($tbil_key , $ticket_bill)) {
                                        echo '<option selected value="'.$tbil_key.'">'.$tbil_value.'</option>';
                                      } else {
                                        echo '<option value="'.$tbil_key.'">'.$tbil_value.'</option>';
                                      }
                                    } ?>
                                </select>            
                              </div>
                            </div>

                            <div class="col-md-4 gj_tck_bcharge_div" style="display: none;">
                              <div class="form-group">
                                <label for="ticket_charge">Charge :</label>

                                <input type="text" name="ticket_charge" id="ticket_charge" value="<?php echo $ticket_charge; ?>">                      
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ticket_status">Status :</label>

                                <select name="ticket_status" id="ticket_status">
                                    <option value="0"> Select Status</option>

                                    <?php foreach ($t_sts as $tsts_key => $tsts_value) {
                                      if(gw_eq($tsts_key , $ticket_status)) {
                                        echo '<option selected value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                      } else {
                                        echo '<option value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                      }
                                    } ?>
                                </select>            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ticket_report_by">Report By :</label>

                                <select name="ticket_report_by" id="ticket_report_by">
                                    <option value="0"> Select Staff</option>
                                </select>          

                                <input type="hidden" name="ticket_report_by_hdn" value="<?php echo $ticket_report_by; ?>" class="gj_ticket_report_by_hdn">            
                              </div>
                            </div>

                            <div class="col-md-4">
                              <div class="form-group">
                                <label for="ticket_attended_by">Attended By :</label>

                                <input type="text" name="ticket_attended_by" id="ticket_attended_by" value="<?php echo $ticket_attended_by; ?>">                      
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_tck_comp_det_div" style="display: none;">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Complaint Details';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_tck_com_desc_sec">
                          
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <!-- Asset Type, Asset and Intervals Section -->
                <section class="content contractnewclass gj_tck_asset_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Asset Information';?>
                      </h4>

                      <div class="box box-info">
                        <div class="insiderows" id="gj_tck_asset_sec">
                          <div id="maintenanceAssetContainer">
                            <div class="maintenance-asset-row" style="border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 5px;">
                              <div class="row">
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label for="maintenance_asset_type_ids_0">Asset Type:</label>
                                    <select name="maintenance_asset_type_ids[]" id="maintenance_asset_type_ids_0" class="form-control maintenance-asset-type-select" onchange="loadMaintenanceAssets(this, 0)">
                                      <option value="">-- Select Asset Type --</option>
                                      <?php
                                      $result_asset_types = mysql_query("SELECT asset_id, type_name FROM bmms_asset_types WHERE status = 1 ORDER BY type_name ASC", $link);
                                      if ($result_asset_types) {
                                          while ($row_asset_type = mysql_fetch_array($result_asset_types)) {
                                              echo '<option value="' . $row_asset_type['asset_id'] . '">' . gw_htmlspecialchars($row_asset_type['type_name']) . '</option>';
                                          }
                                          mysql_free_result($result_asset_types);
                                      }
                                      ?>
                                    </select>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label for="maintenance_asset_ids_0">Asset:</label>
                                    <select name="maintenance_asset_ids[]" id="maintenance_asset_ids_0" class="form-control maintenance-asset-select">
                                      <option value="">-- Select Asset --</option>
                                    </select>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <div class="form-group">
                                    <label for="maintenance_intervals_0">Maintenance Interval:</label>
                                    <select name="maintenance_intervals[]" id="maintenance_intervals_0" class="form-control">
                                      <option value="">-- Select Interval --</option>
                                      <option value="daily">Daily</option>
                                      <option value="weekly">Weekly</option>
                                      <option value="monthly">Monthly</option>
                                      <option value="quarterly">Quarterly</option>
                                      <option value="semi-annually">Semi-Annually</option>
                                      <option value="annually">Annually</option>
                                      <option value="as-needed">As Needed</option>
                                    </select>
                                  </div>
                                </div>
                                <div class="col-md-3">
                                  <div class="form-group" style="margin-top: 25px;">
                                    <button type="button" class="btn btn-success btn-sm add-maintenance-asset-row" onclick="addMaintenanceAssetRow()">+</button>
                                    <button type="button" class="btn btn-danger btn-sm remove-maintenance-asset-row" onclick="removeMaintenanceAssetRow(this)" style="display: none;">-</button>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section>

                <section class="content contractnewclass gj_tck_desc_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Description';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_tck_desc_sec">
                          <div class="col-xs-12 form-group">
                            <label>Description :</label>

                            <textarea name="ticket_description" class="gj_summer gj_ticket_description"><?php echo $ticket_description; ?></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <section class="content contractnewclass gj_tck_act_req_desc_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Action Required';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_tck_act_req_sec">
                          <div class="col-xs-12 form-group">
                            <label>Action Required :</label>

                            <textarea name="ticket_action_required" class="gj_summer gj_ticket_action_required"><?php echo $ticket_action_required; ?></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <section class="content contractnewclass gj_tck_res_desc_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Resolution';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_tck_res_desc_sec">
                          <div class="col-xs-12 form-group">
                            <label>Resolution :</label>

                            <textarea name="ticket_res_desc" class="gj_summer gj_ticket_res_desc"><?php echo $ticket_res_desc; ?></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </section> 

                <section class="content contractnewclass gj_tck_attach_img_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Attach Image';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_tck_ath_img_sec">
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

                                    if(isset($ticket_id) && $ticket_id) { 
                                    $result_aimgs = mysql_query("SELECT a.* FROM tickets_images as a WHERE a.ticket_id=".$ticket_id);
                                    while($res_acimg = mysql_fetch_array($result_aimgs)) { 
                                      if($res_acimg['ticket_image'] != ''){
                                        $ach_image = WEB_URL . 'img/upload/tck_img/' . $res_acimg['ticket_image'];
                                      } ?>

                                      <tr>
                                        <td class="gj_ach_img_td"><img src="<?php echo $ach_image; ?>" style="height:100px;width:100px;"></td>
                                        <td>
                                          <input type="file" name="ticket_image[]" accept="image/*">
                                          <input type="hidden" value="<?php echo $res_acimg['ticket_image']; ?>" name="ticket_image_hdn[]">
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

                <section class="content contractnewclass gj_tck_attach_vid_div">
                  <div class="row">
                    <div class="col-md-12 insidecolstyle">
                      <h4 class="box-title">
                        <?php echo 'Attach Video';?>
                      </h4>
                        
                      <div class="box box-info">
                        <div class="insiderows" id="gj_tck_ath_vid_sec">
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

                                    if(isset($ticket_id) && $ticket_id) { 
                                    $result_avids = mysql_query("SELECT a.* FROM tickets_videos as a WHERE a.ticket_id=".$ticket_id);
                                    while($res_acvid = mysql_fetch_array($result_avids)) { 
                                      if($res_acvid['ticket_video'] != ''){
                                        $ach_video = WEB_URL . 'img/upload/tck_vid/' . $res_acvid['ticket_video'];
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
                                          <input type="file" name="ticket_video[]" accept="video/*">
                                          <input type="hidden" value="<?php echo $res_acvid['ticket_video']; ?>" name="ticket_video_hdn[]">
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
                            <button type="submit" class="gj_tck_submit_but btn btn-success">Save</button>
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
        $(".gj_ach_img_tbdy").append('<tr><td></td><td><input type="file" name="ticket_image[]" accept="image/*"></td><td class="gj_ach_img_del_td"><i class="fa fa-trash-o gj_ach_img_del"></i> </td></tr>');
    });

    $('body').on('click', '.gj_ach_img_del', function(event){
        $(this).closest('tr').remove();
    });

    $('body').on('click', '.gj_ach_vid_add_but', function(event){
        $(".gj_ach_vid_tbdy").append('<tr><td></td><td><input type="file" name="ticket_video[]" accept="video/*"></td><td class="gj_ach_vid_del_td"><i class="fa fa-trash-o gj_ach_vid_del"></i></td></tr>');
    });

    $('body').on('click', '.gj_ach_vid_del', function(event){
        $(this).closest('tr').remove();
    });

    /*$('body').on('change', '#invoice_vat', function(event){
        if($(this).val() == "No") {
            $('.gj_inv_tax_perc').val('0'); 
            $('.gj_inv_itm_tax').slideUp();
            $('.gj_ii_tax').text('0');
        } else {
            var gj_tax_rate = $('.gj_tax_rate').val();
            $('.gj_inv_tax_perc').val(gj_tax_rate); 
            $('.gj_ii_tax').text(gj_tax_rate);
            $('.gj_inv_itm_tax').slideDown();
        }
        
    });

    if($('#invoice_vat').val() == "No") {
        $('.gj_inv_tax_perc').val('0'); 
        $('.gj_inv_itm_tax').slideUp();
        $('.gj_ii_tax').text('0');
    } else {
        var gj_tax_rate = $('.gj_tax_rate').val();
        $('.gj_inv_tax_perc').val(gj_tax_rate); 
        $('.gj_ii_tax').text(gj_tax_rate);
        $('.gj_inv_itm_tax').slideDown();
    }*/

    $('body').on('change', '#ticket_bill', function(){
      if($('#ticket_bill').val() == 1) {
        $('.gj_tck_bcharge_div').slideDown(); 
      } else {
        $('.gj_tck_bcharge_div').slideUp();
        $('#ticket_charge').val(0.00); 
      }
    });

    if($('#ticket_bill').val() == 1) {
      $('.gj_tck_bcharge_div').slideDown(); 
    } else {
      $('.gj_tck_bcharge_div').slideUp();
      $('#ticket_charge').val(0.00); 
    }

    $('body').on('change', '#ticket_complex', function(){
        var buildid = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
          data: {buildid : buildid},
            success: function(data){
              $('#ticket_subdivision').html(data);         
          },       
        });

        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ticket/ajax_ticket.php"; ?>',
      
          data: {buildid : buildid, type : 'get_complex_assign_staffs'},
          success: function(data){
            $('#ticket_report_by').html(data);
          },       
        });
    });

    $('body').on('change', '#ticket_subdivision', function(){
        var floorid = $(this).val();
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
        
          data: {floorid : floorid},
          success: function(data){
            $('#ticket_unit').html(data);         
          },       
      });
    });

    $('body').on('change', '#ticket_ref_complaint', function(){
        var com_id = $(this).val();
        GetComplaintDetails(com_id);
    });

    if($('#ticket_ref_complaint').val() && $('#ticket_ref_complaint').val() != 0) {
      GetComplaintDetails($('#ticket_ref_complaint').val());
    }

    if($('#ticket_complex').val()) {
      var buildid = $('#ticket_complex').val();
      var floor = '';
      var unit = '';
      var rep_staff = '';

      if($('.gj_ticket_subdivision_hdn').val()) {
        floor = $('.gj_ticket_subdivision_hdn').val();
      }

      if($('.gj_ticket_unit_hdn').val()) {
        unit = $('.gj_ticket_unit_hdn').val();
      }

      if($('.gj_ticket_report_by_hdn').val()) {
        rep_staff = $('.gj_ticket_report_by_hdn').val();
      }

      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
    
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#ticket_subdivision').html(data);      

          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
            data: {floorid : floor, unit : unit},
            success: function(data){
              $('#ticket_unit').html(data);         
            },       
          });   
        },       
      });

      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."ticket/ajax_ticket.php"; ?>',
    
        data: {buildid : buildid, rep_staff : rep_staff, type : 'get_complex_assign_staffs'},
        success: function(data){
          $('#ticket_report_by').html(data);
        },       
      });
    }

    function GetComplaintDetails(com_id) {
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."ticket/ajax_ticket.php"; ?>',
        dataType:"json",  
        data: {com_id : com_id, type : 'get_complain_details'},
        success: function(data){
          if(data['error'] == 1) {
            $('#gj_tck_com_desc_sec').html(data['dets']);

            $('#ticket_complex').val(data['data']['complex_id']);
            $('.gj_ticket_subdivision_hdn').val(data['data']['c_floor_id']);
            $('.gj_ticket_unit_hdn').val(data['data']['c_un']);
            if($('#ticket_complex').val()) {
              var buildid = $('#ticket_complex').val();
              var floor = '';
              var unit = '';
              var rep_staff = '';

              if($('.gj_ticket_subdivision_hdn').val()) {
                floor = $('.gj_ticket_subdivision_hdn').val();
              }

              if($('.gj_ticket_unit_hdn').val()) {
                unit = $('.gj_ticket_unit_hdn').val();
              }

              if($('.gj_ticket_report_by_hdn').val()) {
                rep_staff = $('.gj_ticket_report_by_hdn').val();
              }

              $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
            
                data: {buildid : buildid, floor : floor},
                success: function(data){
                  $('#ticket_subdivision').html(data);      

                  $.ajax({
                    type: 'POST',
                    url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
                  
                    data: {floorid : floor, unit : unit},
                    success: function(data){
                      $('#ticket_unit').html(data);         
                    },       
                  });   
                },       
              });

              $.ajax({
                type: 'POST',
                url: '<?php echo WEB_URL."ticket/ajax_ticket.php"; ?>',
            
                data: {buildid : buildid, rep_staff : rep_staff, type : 'get_complex_assign_staffs'},
                success: function(data){
                  $('#ticket_report_by').html(data);
                },       
              });
            }

            $('.gj_tck_comp_det_div').slideDown();
          } else {
            $('.gj_tck_comp_det_div').slideUp();
          }
        },       
      });
    }
</script>


<?php include('../../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
      $('.gj_ticket_description').summernote({
          placeholder: 'Enter Description',
          tabsize: 2,
          height: 200
        });

        $('.gj_summer').summernote({
          placeholder: '',
          tabsize: 2,
          height: 200
        });

        $('.gj_contract_remarks').summernote({
          placeholder: 'Enter Remarks',
          tabsize: 2,
          height: 200
        });

        // Initialize maintenance asset buttons on page load
        updateMaintenanceAssetButtons();
    });

// Maintenance Asset management functions
var maintenanceAssetRowCount = 1;

function addMaintenanceAssetRow() {
    var container = document.getElementById('maintenanceAssetContainer');
    var newRow = document.createElement('div');
    newRow.className = 'maintenance-asset-row';
    newRow.style.cssText = 'border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 5px;';

    // Get asset type options from the first row
    var firstAssetTypeSelect = document.getElementById('maintenance_asset_type_ids_0');
    var assetTypeOptions = firstAssetTypeSelect.innerHTML;

    // Get interval options from the first row
    var firstIntervalSelect = document.getElementById('maintenance_intervals_0');
    var intervalOptions = firstIntervalSelect.innerHTML;

    newRow.innerHTML = `
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="maintenance_asset_type_ids_${maintenanceAssetRowCount}">Asset Type:</label>
                    <select name="maintenance_asset_type_ids[]" id="maintenance_asset_type_ids_${maintenanceAssetRowCount}" class="form-control maintenance-asset-type-select" onchange="loadMaintenanceAssets(this, ${maintenanceAssetRowCount})">
                        ${assetTypeOptions}
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="maintenance_asset_ids_${maintenanceAssetRowCount}">Asset:</label>
                    <select name="maintenance_asset_ids[]" id="maintenance_asset_ids_${maintenanceAssetRowCount}" class="form-control maintenance-asset-select">
                        <option value="">-- Select Asset --</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="maintenance_intervals_${maintenanceAssetRowCount}">Maintenance Interval:</label>
                    <select name="maintenance_intervals[]" id="maintenance_intervals_${maintenanceAssetRowCount}" class="form-control">
                        ${intervalOptions}
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group" style="margin-top: 25px;">
                    <button type="button" class="btn btn-success btn-sm add-maintenance-asset-row" onclick="addMaintenanceAssetRow()">+</button>
                    <button type="button" class="btn btn-danger btn-sm remove-maintenance-asset-row" onclick="removeMaintenanceAssetRow(this)">-</button>
                </div>
            </div>
        </div>
    `;

    container.appendChild(newRow);
    maintenanceAssetRowCount++;

    // Hide all + buttons except the last one
    updateMaintenanceAssetButtons();
}

function removeMaintenanceAssetRow(button) {
    var row = button.closest('.maintenance-asset-row');
    row.remove();
    updateMaintenanceAssetButtons();
}

function updateMaintenanceAssetButtons() {
    var rows = document.querySelectorAll('.maintenance-asset-row');
    rows.forEach(function(row, index) {
        var addBtn = row.querySelector('.add-maintenance-asset-row');
        var removeBtn = row.querySelector('.remove-maintenance-asset-row');

        if (index === rows.length - 1) {
            addBtn.style.display = 'inline-block';
        } else {
            addBtn.style.display = 'none';
        }

        if (rows.length > 1) {
            removeBtn.style.display = 'inline-block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}

function loadMaintenanceAssets(assetTypeSelect, rowIndex) {
    var assetTypeId = assetTypeSelect.value;
    var assetSelect = document.getElementById('maintenance_asset_ids_' + rowIndex);

    // Clear current options
    assetSelect.innerHTML = '<option value="">-- Select Asset --</option>';

    if (assetTypeId) {
        // Make AJAX call to load assets based on asset type
        $.ajax({
            type: 'POST',
            url: '../ajax/get_assets_by_type.php',
            data: { asset_type_id: assetTypeId },
            dataType: 'json',
            success: function(response) {
                if (response.success && response.assets) {
                    response.assets.forEach(function(asset) {
                        var option = document.createElement('option');
                        option.value = asset.id;
                        option.textContent = asset.name;
                        assetSelect.appendChild(option);
                    });
                }
            },
            error: function() {
                console.log('Error loading assets');
            }
        });
    }
}
</script>