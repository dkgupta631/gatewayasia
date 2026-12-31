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
 
include('../qr_code/qrlib.php');

$form_url = WEB_URL . "concierge/add_parking.php";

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

$park_id='';
$park_code='';
$park_from_date_time=gw_date("Y-m-d\TH:i:s");
$park_to_date_time='';
$park_type='';
$park_spot='';
$park_complex='';
$park_subdivision='';
$park_unit='';
$park_qr_code='';
$park_access_card_no='';
$park_car_photo='';
$park_total_time='';
$park_amount_pay='';
$park_status=1;
$updated_at=gw_date("Y-m-d H:i:s");

if(isset($_POST['park_type'])){
    // echo "doing";die();
    // print_r($_POST);
    // print_r($_FILES);
    // die();

    if(isset($_POST['park_from_date_time']) && $_POST['park_from_date_time']) {
      $_POST['park_from_date_time'] = gw_date('Y-m-d H:i:s', gw_strtotime($_POST['park_from_date_time']));
    } else {
      $_POST['park_from_date_time'] = gw_date('Y-m-d H:i:s');
    }

    if(isset($_POST['park_to_date_time']) && $_POST['park_to_date_time']) {
      $_POST['park_to_date_time'] = gw_date('Y-m-d H:i:s', gw_strtotime($_POST['park_to_date_time']));
    } else {
      $_POST['park_to_date_time'] = gw_date('Y-m-d H:i:s');
    }

    if(isset($_POST['park_type']) && $_POST['park_type']) { } else {
      $_POST['park_type'] = 0;
    }

    if(isset($_POST['park_spot']) && $_POST['park_spot']) { } else {
      $_POST['park_spot'] = 0;
    }

    if(isset($_POST['park_complex']) && $_POST['park_complex']) { } else {
      $_POST['park_complex'] = 0;
    }

    if(isset($_POST['park_subdivision']) && $_POST['park_subdivision']) { } else {
      $_POST['park_subdivision'] = 0;
    }

    if(isset($_POST['park_unit']) && $_POST['park_unit']) { } else {
      $_POST['park_unit'] = 0;
    }

    if(isset($_POST['park_total_time']) && $_POST['park_total_time']) { } else {
      $_POST['park_total_time'] = 0;
    }

    if(isset($_POST['park_amount_pay']) && $_POST['park_amount_pay']) { } else {
      $_POST['park_amount_pay'] = 0;
    }

    if(isset($_POST['park_status']) && $_POST['park_status']) {
    } else {
      $_POST['park_status'] = 1;
    }

    $res_n_code = mysql_query("SELECT * FROM parkings ORDER BY park_id DESC LIMIT 1",$link);
    $n_code = mysql_fetch_array($res_n_code);

    $copx = 'Complex';
    $res_n_coplx = mysql_query("SELECT * FROM tbl_add_building_info WHERE bldid=".$_POST['park_complex'],$link);
    if($n_coplx = mysql_fetch_array($res_n_coplx)) {
      // $copx = str_replace(" ","",$n_coplx['name']);
      $copx = gw_trim(str_replace(' ','',$n_coplx['name']));
    }
    
    $year = gw_date('Y');
    $max_id = "000001";
    $m_no = 1;
    $max_st = "PK_".$copx.'/';
    $max_st = $max_st.$year.'-';
    if($n_code) {
        $max = $n_code['park_code'];
        // echo $max;
        // $max_no = substr($max, 9);
        $max_no = gw_explode('-', $max);
        if(isset($max_no[1]) && $max_no[1]) {
          $m_no = $max_no[1];
        } else {
          $m_no = $n_code['park_id'];
        }

        if(isset($max_no['0']) && $max_no['0']) {
          $max_yr = gw_explode('/', $max_no['0']);

          if(isset($max_yr[1]) && gw_eq($year , $max_yr[1])) {
            $increment = (int)$m_no + 1;
            $park_code = $max_st.sprintf("%06d", $increment);
          } else {
            $park_code = $max_st.$max_id;
          }
        } else {
          $park_code = $max_st.$max_id;
        }

        // $max_y = substr($max, 4);
        // $max_yr = explode('-', $max_y);
    } else {
        $park_code = $max_st.$max_id;
    }

    $res_ckn_code = mysql_query("SELECT * FROM parkings WHERE park_code ='".$park_code."'",$link);
    $ckn_code = mysql_fetch_array($res_ckn_code);
    
    if($ckn_code) {
        if($n_code) {
            $max_rid = $n_code['park_id'];
            $max = $n_code['park_code'];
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
                    $park_code = $max_st.sprintf("%06d", $increment);
                  } else {
                    $park_code = $max_st.$max_id;
                  }
                } else {
                  $park_code = $max_st.$max_id;
                }
            } else {
                $park_code = $max_st.$max_id;
            }
        }
    }

    $c_photo = '';
    /*$add_photo = '';
    if($_FILES['park_car_photo']['name']!='') {  
      if((!empty($_FILES["park_car_photo"])) && ($_FILES['park_car_photo']['error'] == 0)) {
        // print_r($_FILES['park_car_photo']['name']);die();
        $filename = basename($_FILES['park_car_photo']['name']);
        $ext = substr($filename, strrpos($filename, '.') + 1);
        if(($ext == "jpg" && $_FILES["park_car_photo"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["park_car_photo"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["park_car_photo"]["type"] == 'image/gif')){   
          $temp = explode(".",$_FILES["park_car_photo"]["name"]);
          $newfilename = NewGuid() . '.' .end($temp);
          move_uploaded_file($_FILES["park_car_photo"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
          $add_photo = $newfilename;
        }
      }
    } */

    // print_r($ckn_code);
    // echo "<br>";
    // echo $park_code;
    // print_r($n_code);
    // die();


    if($_POST['park_id']==''){
        // print_r($_POST);
        // die();

        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Parkings'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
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

        $sqlquery = "INSERT INTO parkings (
    user_id, 
    park_code, 
    park_from_date_time, 
    park_to_date_time, 
    park_type, 
    park_spot, 
    park_complex, 
    park_subdivision, 
    park_unit, 
    park_qr_code, 
    name_of_visitor, 
    vehicle_no, 
    phone_no, 
    purpose_of_visit, 
    vehicle_type, 
    visitor_remarks, 
    park_access_card_no, 
    park_total_time, 
    park_amount_pay, 
    park_status, 
    created_user_type, 
    created_user, 
    updated_at
) VALUES (
    '$user_id', 
    '$park_code', 
    '$_POST[park_from_date_time]', 
    '$_POST[park_to_date_time]', 
    '$_POST[park_type]', 
    '$_POST[park_spot]', 
    '$_POST[park_complex]', 
    '$_POST[park_subdivision]', 
    '$_POST[park_unit]', 
    '$_POST[park_qr_code]', 
    '$_POST[name_of_visitor]', 
    '$_POST[vehicle_no]', 
    '$_POST[phone_no]', 
    '$_POST[purpose_of_visit]', 
    '".gw_implode(",", $_POST['vehicle_type'])."',  /* This handles the array of vehicle types */
    '$_POST[visitor_remarks]', 
    '$_POST[park_access_card_no]', 
    '$_POST[park_total_time]', 
    '$_POST[park_amount_pay]', 
    '$_POST[park_status]', 
    '$created_user_type', 
    '$created_user', 
    '$updated_at'
)";

         
        $query= mysql_query($sqlquery,$link);
        if($query) {
            $last_id = mysql_insert_id();  

            $park_img_item=gw_count($_FILES['park_image']['name']);
            $park_image=$_FILES['park_image'];
            // print_r($_FILES);
            // print_r($_POST['invoice_item_type'][0]);
            // die();
                  
            for($i=0;gw_rel($i, '<', $park_img_item);$i++) {
                if($_FILES['park_image']['name'][$i]!='') {  
                    $t_img = '';
                    if((!empty($_FILES["park_image"])) && (gw_num($_FILES['park_image']['error'][$i]) == 0)) {
                      // print_r($_FILES['park_image']['name'][$i]);die();
                      $filename = basename($_FILES['park_image']['name'][$i]);
                      $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                      if(($ext == "jpg" && $_FILES["park_image"]["type"][$i] == 'image/jpeg') || ($ext == "png" && $_FILES["park_image"]["type"][$i] == 'image/png') || ($ext == "gif" && $_FILES["park_image"]["type"][$i] == 'image/gif')){   
                        $temp = gw_explode(".",$_FILES["park_image"]["name"][$i]);
                        $newfilename = NewGuid() . '.' .gw_end($temp);
                        move_uploaded_file($_FILES["park_image"]["tmp_name"][$i], ROOT_PATH . '/img/upload/park_img/' . $newfilename);
                        $t_img = $newfilename;
                      }
                    }

                    $img_tit = "Image_".$i."_".$last_id;

                    $item_sql = "INSERT INTO `parking_images`(park_id,img_title,park_image) VALUES ('".$last_id."','".$img_tit."','".$t_img."')";
                    // echo $item_sql;die();
                    $result_itm_qry=mysql_query($item_sql,$link); 
                }  
            }

            /*$PNG_WEB_DIR = ROOT_PATH . 'qr_code/temp/';

            if (!file_exists($PNG_WEB_DIR)) {
              mkdir($PNG_WEB_DIR);
            }

            $filename = $PNG_WEB_DIR.time().'.png';
            $file = time().'.png';
            $filename = $PNG_WEB_DIR.$file;

            $park_stas = "Open";
            if($_POST['park_status'] == 2) {
              $park_stas = "Closed";
            }

            // we building raw data
            $codeContents  = 'BEGIN:VCARD'."\n";
            $codeContents .= 'Parking Code:'.$park_code."\n";
            $codeContents .= 'Parking From Date:'.date('Y-m-d H:i A', strtotime($_POST['park_from_date_time']))."\n";
            $codeContents .= 'Parking To Date:'.date('Y-m-d H:i A', strtotime($_POST['park_to_date_time']))."\n";
            $codeContents .= 'Parking Type:'.$_POST['park_type_text']."\n";
            $codeContents .= 'Parking Spot:'.$_POST['park_spot_text']."\n";
            $codeContents .= 'Parking Complex:'.$_POST['park_complex_text']."\n";
            $codeContents .= 'Parking Sub Division:'.$_POST['park_subdivision_text']."\n";
            $codeContents .= 'Parking Unit:'.$_POST['park_unit_text']."\n";
            $codeContents .= 'Access Card No:'.$_POST['park_access_card_no']."\n";
            $codeContents .= 'Total Time:'.$_POST['park_total_time'].'/Min'."\n";
            $codeContents .= 'Amount Pay:$ '.$_POST['park_amount_pay']."\n";
            $codeContents .= 'Status:'.$park_stas."\n";
            // $codeContents .= 'PHOTO;JPEG;ENCODING=BASE64:'.$c_photo."\n";
            $codeContents .= 'END:VCARD';

            // generating
            QRcode::png($codeContents, $filename, QR_ECLEVEL_L, 3);

            // echo $filename;
            $sqlupdate_x="UPDATE parkings SET park_qr_code='$file' WHERE park_id='$last_id'";
            mysql_query($sqlupdate_x,$link);*/
            // die();

            $msg="Added Successfully";
            redirectTo(WEB_URL . 'concierge/parking_list.php?m=add');
        } else {
          $msg="Error in Adding";
        }
    } else {
        $accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Parkings'",$link);
        if(gw_num($_SESSION['login_type']) != 5) {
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

        $sqlupdate = "
    UPDATE parkings 
    SET 
        park_from_date_time = '$_POST[park_from_date_time]', 
        park_to_date_time = '$_POST[park_to_date_time]', 
        park_type = '$_POST[park_type]', 
        park_spot = '$_POST[park_spot]', 
        park_complex = '$_POST[park_complex]', 
        park_subdivision = '$_POST[park_subdivision]', 
        park_unit = '$_POST[park_unit]', 
        park_qr_code = '$_POST[park_qr_code]', 
        park_access_card_no = '$_POST[park_access_card_no]', 
        park_total_time = '$_POST[park_total_time]', 
        park_amount_pay = '$_POST[park_amount_pay]', 
        park_status = '$_POST[park_status]', 
        name_of_visitor = '$_POST[name_of_visitor]', 
        vehicle_no = '$_POST[vehicle_no]', 
        phone_no = '$_POST[phone_no]', 
        purpose_of_visit = '$_POST[purpose_of_visit]', 
        vehicle_type = '".gw_implode(",", $_POST['vehicle_type'])."', /* Assuming vehicle_type is an array */
        visitor_remarks = '$_POST[visitor_remarks]', 
        extended_return_time = '$_POST[extended_return_time]', 
        updated_at = '$updated_at' 
    WHERE 
        park_id = '$_POST[park_id]'
";


        /*if($add_photo) {
          $sqlupdate="UPDATE parkings SET park_from_date_time = '$_POST[park_from_date_time]', park_to_date_time = '$_POST[park_to_date_time]', park_type = '$_POST[park_type]', park_spot = '$_POST[park_spot]',park_complex='$_POST[park_complex]',park_subdivision='$_POST[park_subdivision]',park_unit='$_POST[park_unit]',park_qr_code='$_POST[park_qr_code]',park_access_card_no='$_POST[park_access_card_no]',park_car_photo='$add_photo',park_total_time='$_POST[park_total_time]',park_amount_pay='$_POST[park_amount_pay]',park_status='$_POST[park_status]',updated_at='$updated_at' WHERE park_id='$_POST[park_id]'";

          $c_photo = base64_encode(file_get_contents($add_photo));
        } else {
          if(isset($_POST['park_car_photo_hdn']) && $_POST['park_car_photo_hdn']) {
            $c_photo = base64_encode(file_get_contents($_POST['park_car_photo_hdn']));
          }
        }*/
        // echo $sqlupdate;die();
        $query= mysql_query($sqlupdate,$link);
        if($query) {
            $park_img_item=gw_count($_FILES['park_image']['name']);
            $park_img_hdn_item=gw_count($_POST['park_image_hdn']);
            $park_image=$_FILES['park_image'];
            $park_image_hdn=$_POST['park_image_hdn'];
            // print_r($_FILES);
            // print_r($_POST['invoice_item_type'][0]);
            // die();

            $sqlx= "DELETE FROM `parking_images` WHERE park_id = ".$_POST['park_id'];
            mysql_query($sqlx,$link);
              
            if($park_img_item) {  
              for($i=0;gw_rel($i, '<', $park_img_item);$i++) {
                  if($_FILES['park_image']['name'][$i]!='') {  
                      $t_img = '';
                      if((!empty($_FILES["park_image"])) && (gw_num($_FILES['park_image']['error'][$i]) == 0)) {
                        // print_r($_FILES['park_image']['name'][$i]);die();
                        $filename = basename($_FILES['park_image']['name'][$i]);
                        $ext = gw_substr($filename, gw_num(strrpos($filename, '.')) + 1);
                        if(($ext == "jpg" && $_FILES["park_image"]["type"][$i] == 'image/jpeg') || ($ext == "png" && $_FILES["park_image"]["type"][$i] == 'image/png') || ($ext == "gif" && $_FILES["park_image"]["type"][$i] == 'image/gif')){   
                          $temp = gw_explode(".",$_FILES["park_image"]["name"][$i]);
                          $newfilename = NewGuid() . '.' .gw_end($temp);
                          move_uploaded_file($_FILES["park_image"]["tmp_name"][$i], ROOT_PATH . '/img/upload/park_img/' . $newfilename);
                          $t_img = $newfilename;
                        }
                      }

                      $img_tit = "Image_".$i."_".$last_id;

                      $item_sql = "INSERT INTO `parking_images`(park_id,img_title,park_image) VALUES ('".$_POST['park_id']."','".$img_tit."','".$t_img."')";
                      // echo $item_sql;die();
                      $result_itm_qry=mysql_query($item_sql,$link); 
                  }  
              }
            }

            if($park_img_hdn_item) {
              for($i=0;gw_rel($i, '<', $park_img_hdn_item);$i++) {
                  if($_POST['park_image_hdn'][$i]!='') {  
                      $t_img = $_POST['park_image_hdn'][$i];
                      

                      $img_tit = "Image_".$i."_".$_POST['park_id'];

                      $item_sql = "INSERT INTO `parking_images`(park_id,img_title,park_image) VALUES ('".$_POST['park_id']."','".$img_tit."','".$t_img."')";
                      // echo $item_sql;die();
                      $result_itm_qry=mysql_query($item_sql,$link); 
                  }  
              }
            }

            /*$PNG_WEB_DIR = ROOT_PATH . 'qr_code/temp/';

            if (!file_exists($PNG_WEB_DIR)) {
              mkdir($PNG_WEB_DIR);
            }

            $filename = $PNG_WEB_DIR.time().'.png';
            $file = time().'.png';
            $filename = $PNG_WEB_DIR.$file;

            $park_stas = "Open";
            if($_POST['park_status'] == 2) {
              $park_stas = "Closed";
            }

            // we building raw data
            $codeContents  = 'BEGIN:VCARD'."\n";
            $codeContents .= 'Parking Code:'.$park_code."\n";
            $codeContents .= 'Parking From Date:'.date('Y-m-d H:i A', strtotime($_POST['park_from_date_time']))."\n";
            $codeContents .= 'Parking To Date:'.date('Y-m-d H:i A', strtotime($_POST['park_to_date_time']))."\n";
            $codeContents .= 'Parking Type:'.$_POST['park_type_text']."\n";
            $codeContents .= 'Parking Spot:'.$_POST['park_spot_text']."\n";
            $codeContents .= 'Parking Complex:'.$_POST['park_complex_text']."\n";
            $codeContents .= 'Parking Sub Division:'.$_POST['park_subdivision_text']."\n";
            $codeContents .= 'Parking Unit:'.$_POST['park_unit_text']."\n";
            $codeContents .= 'Access Card No:'.$_POST['park_access_card_no']."\n";
            $codeContents .= 'Total Time:'.$_POST['park_total_time'].'/Min'."\n";
            $codeContents .= 'Amount Pay:$ '.$_POST['park_amount_pay']."\n";
            $codeContents .= 'Status:'.$park_stas."\n";
            // $codeContents .= 'PHOTO;JPEG;ENCODING=BASE64:'.$c_photo."\n";
            $codeContents .= 'END:VCARD';

            // generating
            QRcode::png($codeContents, $filename, QR_ECLEVEL_L, 3);

            // echo $filename;
            $sqlupdate_x="UPDATE parkings SET park_qr_code='$file' WHERE park_id='$_POST[park_id]'";
            mysql_query($sqlupdate_x,$link);*/
            // die();

            $msg="Updated Successfully";
            redirectTo(WEB_URL . 'concierge/parking_list.php?m=up');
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
  $resulting = mysql_query("SELECT * FROM parkings WHERE park_id='$_GET[id]'",$link);
  $rowcheck = mysql_fetch_array($resulting);

  $park_id=$rowcheck['park_id'];
  $park_code=$rowcheck['park_code'];
  $park_from_date_time=gw_date("Y-m-d\TH:i:s", gw_strtotime($rowcheck['park_from_date_time']));
  $park_to_date_time=gw_date("Y-m-d\TH:i:s", gw_strtotime($rowcheck['park_to_date_time']));
  $park_type=$rowcheck['park_type'];
  $park_spot=$rowcheck['park_spot'];
  $park_complex=$rowcheck['park_complex'];
  $park_subdivision=$rowcheck['park_subdivision'];
  $park_unit=$rowcheck['park_unit'];
  $park_qr_code=$rowcheck['park_qr_code'];
  $park_access_card_no=$rowcheck['park_access_card_no'];
  $park_car_photo=$rowcheck['park_car_photo'];
  $park_total_time=$rowcheck['park_total_time'];
  $park_amount_pay=$rowcheck['park_amount_pay'];
  $park_status=$rowcheck['park_status'];
  $created_user_type=$rowcheck['created_user_type'];
  $created_user=$rowcheck['created_user'];
  
  $name_of_visitor = $rowcheck['name_of_visitor'];
  $vehicle_no = $rowcheck['vehicle_no'];
  $phone_no = $rowcheck['phone_no'];
  $purpose_of_visit = $rowcheck['purpose_of_visit'];
  $vehicle_type = gw_explode(',', $rowcheck['vehicle_type']);
  $visitor_remarks = $rowcheck['visitor_remarks'];
  $extended_return_time = !empty($rowcheck['extended_return_time']) ? gw_date("Y-m-d", gw_strtotime($rowcheck['extended_return_time'])) : '';
  

    $form_url = WEB_URL . "concierge/add_parking.php?id=".$_GET['id'];
}
?>
<section class="content-header">
  <h1>Parking</h1>
  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>
    <li class="active">Generate Parking Ticket</li>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL . "concierge/parking_list.php"; ?>" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
  <!-- <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div> -->
</section>

<section class="content gj_inv_add_edit_sec gj_seq_add_edit_sec">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info">
        <div class="box-header">
        </div>
        
        <form id="park_form" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
    <input type="hidden" id="park_id" name="park_id" value="<?php echo $park_id; ?>">

    <div class="box-body">
        <span style="color: red;">
            <?php echo $msg; ?>
        </span>

        <div id="errobookingmessage"></div>

        <section class="content contractnewclass gj_seq_base_sec">
            <div class="row">
                <div class="col-md-12 insidecolstyle">
                    <h4 class="box-title">
                        <?php echo 'Parking Details';?>
                    </h4>
                    
                    <div class="box box-info">
                        <div class="insiderows gj_seq_sec1" id="gj_seq_sec1">
                            <div class="gj_tst_row">
                                <div class="col-md-8">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="park_from_date_time">Check In Time :</label>
                                            <input type="datetime-local" name="park_from_date_time" id="park_from_date_time" min="<?php echo gw_date("Y-m-d\TH:i:s"); ?>" value="<?php echo $park_from_date_time; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="park_to_date_time">Check Out Time :</label>
                                            <input type="datetime-local" name="park_to_date_time" id="park_to_date_time" value="<?php echo $park_to_date_time; ?>">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="park_complex">Complex :</label>
                                            <select name="park_complex" id="park_complex">
                                                <option value="0"> Select Complex</option>
                                                <?php $result_complex = mysql_query("SELECT * FROM tbl_add_building_info where $_g_cmplx_qry order by bldid ASC",$link);
                                                while($row_cpomplex = mysql_fetch_array($result_complex)) { ?>
                                                    <option value="<?php echo $row_cpomplex['bldid'] ?>" <?php if(gw_eq($park_complex , $row_cpomplex['bldid'])){echo 'selected';}?> > <?php echo $row_cpomplex['name']; ?> </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="park_subdivision">Sub Division :</label>
                                            <select name="park_subdivision" id="park_subdivision">
                                                <option value="0"> Select Sub Division</option>
                                            </select>
                                            <input type="hidden" name="park_subdivision_hdn" value="<?php echo $park_subdivision; ?>" class="gj_park_subdivision_hdn">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="park_unit">Unit :</label>
                                            <select name="park_unit" id="park_unit">
                                                <option value="0"> Select Unit</option>
                                            </select>
                                            <input type="hidden" name="park_unit_hdn" value="<?php echo $park_unit; ?>" class="gj_park_unit_hdn">
                                            <input type="hidden" name="park_qr_code" value="<?php echo $park_qr_code; ?>" class="gj_park_qr_code">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ddlLead">Lead:</label>
                                            <select name="ddlLead" id="ddlLead" class="form-control select2">
                                                <option value="">--Select Lead--</option>
                                                <?php
                                                $lead_result = mysql_query("
                                                    SELECT call_checklist_id, checklist_name, added_date 
                                                    FROM tbl_call_checklist WHERE direct_deal=2 order by call_checklist_id DESC", 
                                                    $link);
                                                while ($lead_row = mysql_fetch_array($lead_result)) {
                                                    $year = gw_date('Y', gw_strtotime($lead_row['added_date']));
                                                    $formatted_lead_id = 'LD'.$year.'/'.$lead_row['call_checklist_id'];
                                                    echo '<option value="'.$lead_row['call_checklist_id'].'">'.$lead_row['checklist_name'].' ('.$formatted_lead_id.')</option>';
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="ddlDeal">Deal:</label>
                                            <select name="ddlDeal" id="ddlDeal" class="form-control">
                                                <option value="">--Select Deal--</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="park_spot">Parking Slot :</label>
                                            <select name="park_spot" id="park_spot">
                                                <option value="0"> Select Slot</option>
                                            </select>
                                            <input type="hidden" name="park_spot_hdn" value="<?php echo $park_spot; ?>" class="gj_park_spot_hdn">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="park_type">Parking Type :</label>
                                            <select name="park_type" id="park_type">
                                                <option value="0"> Select Type</option>
                                                <?php $res_stype = mysql_query("SELECT * FROM parking_types ORDER BY pt_id DESC",$link);
                                                while($stype = mysql_fetch_array($res_stype)) { ?>
                                                    <option value="<?php echo $stype['pt_id'] ?>" <?php if(gw_eq($park_type , $stype['pt_id'])){echo 'selected';}?> > <?php echo $stype['pt_type']; ?> </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="park_access_card_no">Access Card No :</label>
                                            <input type="text" name="park_access_card_no" id="park_access_card_no" value="<?php echo $park_access_card_no; ?>">
                                            <input type="hidden" readonly name="park_total_time" id="park_total_time" value="<?php echo $park_total_time; ?>">
                                            <input type="hidden" readonly name="park_amount_pay" id="park_amount_pay" value="<?php echo $park_amount_pay; ?>">
                                            <input type="hidden" readonly name="park_now_tpe_avl" id="park_now_tpe_avl" value="1">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="name_of_visitor">Name of the Visitor:</label>
                                            <input type="text" name="name_of_visitor" id="name_of_visitor" value="<?php echo $name_of_visitor; ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="vehicle_no">Vehicle No:</label>
                                            <input type="text" name="vehicle_no" id="vehicle_no" value="<?php echo $vehicle_no; ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone_no">Phone No:</label>
                                            <input type="text" name="phone_no" id="phone_no" value="<?php echo $phone_no; ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="purpose_of_visit">Purpose of Visit:</label>
                                            <input type="text" name="purpose_of_visit" id="purpose_of_visit" value="<?php echo $purpose_of_visit; ?>" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="vehicle_type">Vehicle Type:</label><br>
                                            <input type="checkbox" name="vehicle_type[]" value="two_wheeler" id="two_wheeler"> Two Wheeler
                                            <input type="checkbox" name="vehicle_type[]" value="four_wheeler" id="four_wheeler"> Four Wheeler
                                            <input type="checkbox" name="vehicle_type[]" value="goods_carrier" id="goods_carrier"> Goods Carrier
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="visitor_remarks">Visitor Remarks:</label>
                                            <textarea name="visitor_remarks" id="visitor_remarks"><?php echo $visitor_remarks; ?></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="park_status">Parking Status:</label>
                                            <select name="park_status" id="park_status">
                                                <option value="0"> Select Status</option>
                                                <?php foreach ($t_sts as $tsts_key => $tsts_value) {
                                                    if(gw_eq($tsts_key , $park_status)) {
                                                        echo '<option selected value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                                    } else {
                                                        echo '<option value="'.$tsts_key.'">'.$tsts_value.'</option>';
                                                    }
                                                } ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="extended_return_time">Extended Return Time:</label>
                                            <input type="date" name="extended_return_time" id="extended_return_time" value="<?php echo $extended_return_time; ?>">
                                        </div>
                                    </div>

                                </div>
                                <div class="col-md-4">
                                    <div class="gj_time_tot_dets_div"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="content contractnewclass gj_park_attach_img_div">
            <div class="row">
                <div class="col-md-12 insidecolstyle">
                    <h4 class="box-title">
                        <?php echo 'Attach Image';?>
                    </h4>
                    
                    <div class="box box-info">
                        <div class="insiderows" id="gj_park_ath_img_sec">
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

                                        if(isset($park_id) && $park_id) { 
                                        $result_aimgs = mysql_query("SELECT a.* FROM parking_images as a WHERE a.park_id=".$park_id);
                                        while($res_acimg = mysql_fetch_array($result_aimgs)) { 
                                          if($res_acimg['park_image'] != ''){
                                            $ach_image = WEB_URL . 'img/upload/park_img/' . $res_acimg['park_image'];
                                          } ?>

                                          <tr>
                                            <td class="gj_ach_img_td"><img src="<?php echo $ach_image; ?>" style="height:100px;width:100px;"></td>
                                            <td>
                                              <input type="file" name="park_image[]" accept="image/*">
                                              <input type="hidden" value="<?php echo $res_acimg['park_image']; ?>" name="park_image_hdn[]">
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
                    <button type="button" class="gj_park_submit_but btn btn-success">Save</button>
                </div>
            </div>
        </div>
    </div>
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
    $('body').on('click', '.gj_park_submit_but', function(){
        var ok = 1;
        if($('#park_id').val() && $('#park_id').val() != 0){ } else {
          if($('#park_now_tpe_avl').val() && $('#park_now_tpe_avl').val() != 0){
            ok = 1;
          } else {
            ok = 1;
          }
        }

        if(ok == 1) {
          $('#park_form').submit();
        } else {
          alert('Please Check Availability');
        }
    });

    $('body').on('click', '.gj_ach_img_add_but', function(event){
        $(".gj_ach_img_tbdy").append('<tr><td></td><td><input type="file" name="park_image[]" accept="image/*"></td><td class="gj_ach_img_del_td"><i class="fa fa-trash-o gj_ach_img_del"></i> </td></tr>');
    });

    $('body').on('click', '.gj_ach_img_del', function(event){
        $(this).closest('tr').remove();
    });

    $('body').on('change', '#park_complex', function(){
        var buildid = $(this).val();
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
        
          data: {buildid : buildid},
            success: function(data){
              $('#park_subdivision').html(data);         
          },       
        });
    });

    $('body').on('change', '#park_subdivision', function(){
        var complex = $('#park_complex').val();
        var floorid = $(this).val();
        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
        
          data: {floorid : floorid, all : 'all'},
          success: function(data){
            $('#park_unit').html(data);         
          },       
        });

        $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."concierge/ajax_concierge.php"; ?>',
        
          data: {complex : complex, sub_divis : floorid, type : 'get_parking_slot'},
          success: function(data){
            $('#park_spot').html(data);         
          },       
        });
    });

    if($('#park_complex').val()) {
      var buildid = $('#park_complex').val();
      var floor = '';
      var unit = '';
      var park_slot = '';

      if($('.gj_park_subdivision_hdn').val()) {
        floor = $('.gj_park_subdivision_hdn').val();
      }

      if($('.gj_park_unit_hdn').val()) {
        unit = $('.gj_park_unit_hdn').val();
      }

      if($('.gj_park_spot_hdn').val()) {
        park_slot = $('.gj_park_spot_hdn').val();
      }

      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
    
        data: {buildid : buildid, floor : floor},
        success: function(data){
          $('#park_subdivision').html(data);      

          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
          
            data: {floorid : floor, unit : unit, all : 'all'},
            success: function(data){
              $('#park_unit').html(data);         
            },       
          });  

          $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."concierge/ajax_concierge.php"; ?>',
          
            data: {complex : buildid, sub_divis : floor, park_slot : park_slot, type : 'get_parking_slot'},
            success: function(data){
              $('#park_spot').html(data);         
            },       
          }); 
        },       
      });
    }
</script>

<script>
  function calculation() {
    var from = $('#park_from_date_time').val();
    var to = $('#park_to_date_time').val();
    var pt = $('#park_type').val();
    var ps = $('#park_spot').val();
    
    if(ps && ps != 0) {} else {
      ps = $('.gj_park_spot_hdn').val();
    }


    if(from && to && pt && ps) {
      $.ajax({
        type: 'POST',
        url: '<?php echo WEB_URL."concierge/ajax_concierge.php"; ?>',
        dataType:"json",
        data: {from : from, to : to, pt : pt, ps : ps, type : 'get_pay_amount'},
        success: function(data){
          if(data['error'] == 1) {
            $('#park_total_time').val(data['total_time']);
            $('#park_amount_pay').val(data['total_rate']);
            $('#park_now_tpe_avl').val(data['now_tpe_avl_park']);
            $('.gj_time_tot_dets_div').html(data['html']);
          } else {
            // alert('Please Check the from, to and parking type values!');
          }
        },       
      });
    }
  }

  $('body').on('change', '#park_from_date_time', function(){
    calculation();
  });

  $('body').on('change', '#park_to_date_time', function(){
    park_to_date_time
    if($(this).val() && $(this).val() < $('#park_from_date_time').val()) {
        alert('To date greater than of from date');
        $(this).val('');
    }

    calculation();
  });

  $('body').on('change', '#park_type', function(){
    calculation();
  });

  $('body').on('change', '#park_spot', function(){
    $('.gj_park_spot_hdn').val($(this).val());

    calculation();
  });

  calculation();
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
<script>
$(document).ready(function() {
    
    $('#ddlLead').change(function() {
        var lead_id = $(this).val();
        if (lead_id != '') {
            $.ajax({
                url: "fetch_deals.php",
                method: "POST",
                data: {lead_id: lead_id},
                success: function(data) {
                    $('#ddlDeal').html(data);

                }
            });
        } else {
            $('#ddlDeal').html('<option value="">--Select Deal--</option>');
           
        }
    });
});
</script>