<?php require_once __DIR__ . '/../../php_compat.php';
include('../header.php');
include_once get_lang_path('lang_add_unit.php');

$user_id = $_SESSION['user_id'];
$created_user_type = $_SESSION['login_type'];
$created_user = $user_id;

$biller_profile_id = '';
$unit_profile_id = '';
$floor_no = '';
$unit_no = '';
$branch_id = '';
$title = $_data['add_new_unit'];
$unit_gd = '';
$unit_sd = '';
$unit_at = '';
$unit_lt = '';
$unit_bedn = '';
$unit_batn = '';
$unit_baln = '';
$unit_stn = '';
$unit_ssq = '';
$unit_gyn = '';
$unit_tyn = '';
$unit_cpn = '';
$unit_wmc = '';
$unit_frn = '';
$unit_ovn = '';
$unit_ac = '';
$unit_hp = '';
$unit_cp = '';
$unit_in = '';
$unit_sec = '';
$unit_ct = '';
$unit_wyn = '';
$unit_myn = '';
$unit_pic = '';
$unit_ras = '';
$unit_rra = '';
$unit_sta = '';
$unit_rti = '';
$unitcode = '';
$unit_status = 0;
$car_parking_no = $car_parking_desc = '';
$building_id = 0;
$building_floor_id = 0;
$unitsaleprice = '';
$pslotno = 1;
$pslottype = 0;
$unitbooktype = '';
$youtube = '';
$ownerunit = '';
$availability_status = 1;
$description = '';
$room_code = '';
$direction_id = '';
$unit_type_id = '';
$hk_avilable = 2;
$hk_id = '';
$hk_sts_id = '';
$fo_avilable = 2;
$fo_id = '';
$fo_sts_id = '';


$button_text = $_data['save_button_text'];
$successful_msg = $_data['add_unit_successfully'];
$form_url = EPMS_URL . "unit/addunit.php";
$id = "";
$hdnid = "0";

if (isset($_POST['ddlFloor'])) {

    $bookstatus = "";
    $booktype = $_POST['txtbookingtype'];
    if ($booktype == "rent") {
        $bookstatus = "available_for_rent";
    } else if ($booktype == "sale") {
        $bookstatus = "available_for_sale";
    } else if ($booktype == "both") {
        $bookstatus = "available_for_both";
    }

    if (isset($_POST['unit_profile_id']) && $_POST['unit_profile_id']) {
    } else {
        $_POST['unit_profile_id'] = 0;
    }

    if (isset($_POST['biller_profile_id']) && $_POST['biller_profile_id']) {
    } else {
        $_POST['biller_profile_id'] = 0;
    }

    if (isset($_POST['direction_id']) && $_POST['direction_id']) {
    } else {
        $_POST['direction_id'] = 0;
    }

    if (isset($_POST['unit_type_id']) && $_POST['unit_type_id']) {
    } else {
        $_POST['unit_type_id'] = 0;
    }

    if (isset($_POST['hk_avilable']) && $_POST['hk_avilable']) {
    } else {
        $_POST['hk_avilable'] = 2;
    }

    if (isset($_POST['hk_id']) && $_POST['hk_id']) {
    } else {
        $_POST['hk_id'] = 0;
    }

    if (isset($_POST['hk_sts_id']) && $_POST['hk_sts_id']) {
    } else {
        $_POST['hk_sts_id'] = 0;
    }

    if (isset($_POST['fo_avilable']) && $_POST['fo_avilable']) {
    } else {
        $_POST['fo_avilable'] = 2;
    }

    if (isset($_POST['fo_id']) && $_POST['fo_id']) {
    } else {
        $_POST['fo_id'] = 0;
    }

    if (isset($_POST['fo_sts_id']) && $_POST['fo_sts_id']) {
    } else {
        $_POST['fo_sts_id'] = 0;
    }

    if (isset($_POST['hdn']) && $_POST['hdn'] == '0') {
        $t_unt = 0;
        $ssca = 0;

        $tot_clx_qry = mysql_query("SELECT count(*) as total FROM tbl_add_unit WHERE created_user=" . $created_user . " AND created_user_type=" . $created_user_type, $link);
        $row_tot_clx = mysql_fetch_assoc($tot_clx_qry);
        $t_unt = $row_tot_clx['total'];


        $image_url = uploadImage();

        $slotno = gw_implode(',', $_POST['txtslotno']);
        $slottype = gw_implode(',', $_POST['slottype']);

        if ($_POST['unitowner'] == '0') {
            $ownertype = '0';
        } else {
            $ownertype = '2';
        }

        $sql = "INSERT INTO `tbl_add_unit`(user_id,unit_profile_id, biller_profile_id, building_floor_id,unit_no,gd,sd,at,lt,bedn,batn,baln,stn,ssq,gyn,tyn,cpn,wmc,frn,ovn,ac,hp,cp,unit_in,sec,ct,wyn,myn,ras,rra,rti,car_parking_no,car_parking_desc,building_id,pic,unit_sale_price,unit_availability,unit_booking_type,youtubelink,unit_image,parking_slotno,parking_type,unitcode,status,unit_owner_id,unit_owner_type,availability_status,description,room_code,direction_id,unit_type_id,hk_avilable,hk_id,hk_sts_id,fo_avilable,fo_id,fo_sts_id,created_user_type,created_user) values('$user_id','$_POST[unit_profile_id]','$_POST[biller_profile_id]','$_POST[ddlFloor]','$_POST[txtUnit]','$_POST[txtgd]','$_POST[txtsd]','$_POST[txtat]','$_POST[txtlt]','$_POST[txtbedn]','$_POST[txtbatn]','$_POST[txtbaln]','$_POST[txtstn]','$_POST[txtssq]','$_POST[txtbgyn]','$_POST[txtbtyn]','$_POST[txtcpn]','$_POST[txtwmc]','$_POST[txtfrn]','$_POST[txtovn]','$_POST[txtac]','$_POST[txthp]','$_POST[txtcp]','$_POST[txtin]','$_POST[txtsec]','$_POST[txtct]','$_POST[txtwyn]','$_POST[txtmyn]','$_POST[txtras]','$_POST[txtrra]','$_POST[txtrti]','$_POST[car_parking_no]','$_POST[car_parking_desc]','$_POST[building_id]','$image_url','$_POST[txtFsalePrice]','$bookstatus','$_POST[txtbookingtype]','$_POST[txtyoutube]','" . $image_url . "','" . $slotno . "','" . $slottype . "','$_POST[txtunitcode]','$_POST[txtstatus]','$_POST[unitowner]','$ownertype','$_POST[availability_status]','$_POST[description]','$_POST[room_code]','$_POST[direction_id]','$_POST[unit_type_id]','$_POST[hk_avilable]','$_POST[hk_id]','$_POST[hk_sts_id]','$_POST[fo_avilable]','$_POST[fo_id]','$_POST[fo_sts_id]','$created_user_type','$created_user')";


        if (mysql_query($sql, $link)) {
            //update unit status
            ////////////////////////

            $last_id = mysql_insert_id();
            //mysql_close($link);

            $count_sts = gw_count($_POST['unit_status']);

            for ($si = 0; gw_rel($si , '<',  $count_sts); $si++) {
                $from_date = $_POST['from_date'][$si];
                $to_date = $_POST['to_date'][$si];
                $unit_status = $_POST['unit_status'][$si];

                $sqlnew_sts = "INSERT INTO unit_status_history(unit_id,from_date,to_date,unit_status) values ('$last_id','$from_date','$to_date','$unit_status')";
                mysql_query($sqlnew_sts, $link);
            }


            $assetcount = gw_count($_POST['assettype']);
            $assettype = $_POST['assettype'];
            $assetname = $_POST['txtassetname'];
            $purdate = $_POST['txtpurdate'];
            $purplace = $_POST['txtpurplace'];
            $assetcontact = $_POST['txtassetcontact'];
            $billno = $_POST['txtbillno'];
            $amount = $_POST['txtamount'];
            $remarks = $_POST['remarks'];
            for ($i = 0; gw_rel($i , '<',  $assetcount); $i++) {
                if (gw_num($assettype[$i]) != 0) {

                    $assetsql = "INSERT INTO `tbl_unit_asset`(unit_id,entity_type,asset_type,asset_name,pur_date,pur_place,contact_no,bill_no,amount,remarks) VALUES ('" . $last_id . "','unit','$assettype[$i]','$assetname[$i]','$purdate[$i]','$purplace[$i]','$assetcontact[$i]','$billno[$i]','$amount[$i]','$remarks[$i]')";
                    // print_r($assetsql);die();
                    $result = mysql_query($assetsql, $link);

                }

            }


            $countutility = gw_count($_POST['utility_contract_master_id']);


            for ($i = 0; gw_rel($i , '<',  $countutility); $i++) {
                $utilitymasterid = $_POST['utility_contract_master_id'][$i];
                $indexmeterreading = $_POST['utility_contract_index_meter_reading'][$i];
                $amountperunit = $_POST['utility_contract_amount_per_unit'][$i];
                $payperiodid = $_POST['utility_contract_pay_period'][$i];
                $fixedflag = $_POST['utilityfixed'][$i];
                $sqlnewutil = "INSERT INTO tbl_unit_utility(utility_mastr_id,unit_u_meter_no,unit_u_amount_per_unit,unit_u_cycle,utility_unit_primary_id,unit_u_fixed_flag) values
    ('$utilitymasterid','$indexmeterreading','$amountperunit','$payperiodid','$last_id','$fixedflag')";
                mysql_query($sqlnewutil, $link);
            }


            $files = $_FILES['file'];
            add_attachments($files, 'unit', $last_id, '../uploads/unit/', $link, 1);
            setFlashMessage("add");
            header("Location: " . EPMS_URL . 'unit/unitlist.php');

        } else {
            //print_r($sql);
            die(mysql_error());
        }


    } else {


        $image_url = uploadImage();
        $slotno = gw_implode(',', $_POST['txtslotno']);
        $slottype = gw_implode(',', $_POST['slottype']);

        if ($_POST['unitowner'] == '0') {
            $ownertype = '0';
        } else {
            $ownertype = '2';
        }


        $sql = "UPDATE `tbl_add_unit` SET `unit_profile_id`='" . $_POST['unit_profile_id'] . "', `biller_profile_id`='" . $_POST['biller_profile_id'] . "',`building_floor_id`='" . $_POST['ddlFloor'] . "',`unit_no`='" . $_POST['txtUnit'] . "',`gd`='" . $_POST['txtgd'] . "',`sd`='" . $_POST['txtsd'] . "',`at`='" . $_POST['txtat'] . "',`lt`='" . $_POST['txtlt'] . "',`bedn`='" . $_POST['txtbedn'] . "',`batn`='" . $_POST['txtbatn'] . "',`baln`='" . $_POST['txtbaln'] . "',`stn`='" . $_POST['txtstn'] . "',`ssq`='" . $_POST['txtssq'] . "',`gyn`='" . $_POST['txtbgyn'] . "',`tyn`='" . $_POST['txtbtyn'] . "',`cpn`='" . $_POST['txtcpn'] . "',`wmc`='" . $_POST['txtwmc'] . "',`frn`='" . $_POST['txtfrn'] . "',`ovn`='" . $_POST['txtovn'] . "',`ac`='" . $_POST['txtac'] . "',`hp`='" . $_POST['txthp'] . "',`cp`='" . $_POST['txtcp'] . "',`unit_in`='" . $_POST['txtin'] . "',`sec`='" . $_POST['txtsec'] . "',`ct`='" . $_POST['txtct'] . "',`wyn`='" . $_POST['txtwyn'] . "',`myn`='" . $_POST['txtmyn'] . "',`ras`='" . $_POST['txtras'] . "',`rra`='" . $_POST['txtrra'] . "',`rti`='" . $_POST['txtrti'] . "',`car_parking_no`='" . $_POST['car_parking_no'] . "',`car_parking_desc`='" . $_POST['car_parking_desc'] . "',`building_id`='" . $_POST['building_id'] . "',`unit_sale_price`='" . $_POST['txtFsalePrice'] . "',`unit_availability`='" . $bookstatus . "',`unit_booking_type`='" . $_POST['txtbookingtype'] . "',`youtubelink`='" . $_POST['txtyoutube'] . "',`unit_image`='" . $image_url . "',`parking_slotno`='" . $slotno . "',`parking_type`='" . $slottype . "',`unitcode`='" . $_POST['txtunitcode'] . "',`status`='" . $_POST['txtstatus'] . "',`unit_owner_id`='" . $_POST['unitowner'] . "',`unit_owner_type`='" . $ownertype . "',`availability_status`='" . $_POST['availability_status'] . "',`description`='" . $_POST['description'] . "',`room_code`='" . $_POST['room_code'] . "',`direction_id`='" . $_POST['direction_id'] . "',`unit_type_id`='" . $_POST['unit_type_id'] . "',`hk_avilable`='" . $_POST['hk_avilable'] . "',`hk_id`='" . $_POST['hk_id'] . "',`hk_sts_id`='" . $_POST['hk_sts_id'] . "',`fo_avilable`='" . $_POST['fo_avilable'] . "',`fo_id`='" . $_POST['fo_id'] . "',`fo_sts_id`='" . $_POST['fo_sts_id'] . "' WHERE uid='" . $_GET['id'] . "'";


        if (mysql_query($sql, $link)) {
            //update unit status
            ////////////////////////
            // mysql_close($link);

            $count_sts = gw_count($_POST['unit_status']);

            if (gw_num($count_sts) != 0) {
                $sql_sts_d = "DELETE FROM `unit_status_history` WHERE unit_id='" . $_GET['id'] . "'";
                mysql_query($sql_sts_d, $link);

                // print_r($_POST);

                for ($si = 0; gw_rel($si , '<',  $count_sts); $si++) {
                    $from_date = $_POST['from_date'][$si];
                    $to_date = $_POST['to_date'][$si];
                    $unit_status = $_POST['unit_status'][$si];

                    $sqlnew_sts = "INSERT INTO unit_status_history(unit_id,from_date,to_date,unit_status) values ('$_GET[id]','$from_date','$to_date','$unit_status')";
                    mysql_query($sqlnew_sts, $link);
                }
            }

            // die;

            $assetcount = gw_count($_POST['assettype']);
            $assethiddenid = $_POST['assethidden'];
            $assettype = $_POST['assettype'];
            $assetname = $_POST['txtassetname'];
            $purdate = $_POST['txtpurdate'];
            $purplace = $_POST['txtpurplace'];
            $assetcontact = $_POST['txtassetcontact'];
            $billno = $_POST['txtbillno'];
            $amount = $_POST['txtamount'];
            $remarks = $_POST['remarks'];
            $delitems = gw_implode(",", $assethiddenid);
            $last_id = $_GET['id'];
            $str = "";
            foreach ($assethiddenid as $item) {
                $str .= $item . ",";
            }
            $str = rtrim($str, ",");

            $sqlx = "DELETE  FROM tbl_unit_asset
             WHERE unit_asset_id NOT IN ($str) 
             AND unit_id = '" . $_GET['id'] . "'";

            mysql_query($sqlx, $link);
            for ($i = 0; gw_rel($i , '<',  $assetcount); $i++) {
                if (gw_num($assettype[$i]) != 0) {
                    if ($assethiddenid[$i] == "") {
                        $assetsql = "INSERT INTO `tbl_unit_asset`(unit_id,entity_type,asset_type,asset_name,pur_date,pur_place,contact_no,bill_no,amount,remarks) VALUES ('" . $last_id . "','unit','$assettype[$i]','$assetname[$i]','$purdate[$i]','$purplace[$i]','$assetcontact[$i]','$billno[$i]','$amount[$i]','$remarks[$i]')";
//print_r($assetsql);
                        $result = mysql_query($assetsql, $link);

                    } else {
                        $updateassetsql = "UPDATE `tbl_unit_asset` SET `unit_id`='" . $_GET['id'] . "',`entity_type`='unit',`asset_type`='" . $assettype[$i] . "',`asset_name`='" . $assetname[$i] . "',`pur_date`='" . $purdate[$i] . "',`pur_place`='" . $purplace[$i] . "',`contact_no`='" . $assetcontact[$i] . "',`bill_no`='" . $billno[$i] . "',`amount`='" . $amount[$i] . "',`remarks`='" . $remarks[$i] . "' WHERE unit_asset_id='" . $assethiddenid[$i] . "'";
                        // print_r($updateassetsql);
                        $result = mysql_query($updateassetsql, $link);
                    }


                }


            }


            $countutility = gw_count($_POST['utility_contract_master_id']);


            for ($i = 0; gw_rel($i , '<',  $countutility); $i++) {
                $utilitymasterid = $_POST['utility_contract_master_id'][$i];
                $indexmeterreading = $_POST['utility_contract_index_meter_reading'][$i];
                $amountperunit = $_POST['utility_contract_amount_per_unit'][$i];
                $payperiodid = $_POST['utility_contract_pay_period'][$i];
                $fixedflag = $_POST['utilityfixed'][$i];
                $utileditid = $_POST['utility_unit_id'][$i];
                if ($utileditid == '') {
                    $sqlnewutil = "INSERT INTO tbl_unit_utility(utility_mastr_id,unit_u_meter_no,unit_u_amount_per_unit,unit_u_cycle,utility_unit_primary_id,unit_u_fixed_flag) values
    ('$utilitymasterid','$indexmeterreading','$amountperunit','$payperiodid','" . $_GET['id'] . "','$fixedflag')";

//echo $sqlnewutil;

                } else {
                    $sqlnewutil = "UPDATE `tbl_unit_utility` SET `unit_u_fixed_flag`='" . $fixedflag . "',unit_u_meter_no='" . $indexmeterreading . "',unit_u_amount_per_unit='" . $amountperunit . "',unit_u_cycle='" . $payperiodid . "' WHERE unit_utility_id='" . $utileditid . "'";

                }

                mysql_query($sqlnewutil, $link);
            }


            $files = $_FILES['file'];
            add_attachments($files, 'unit', $_GET['id'], '../uploads/unit/', $link, 1);
            setFlashMessage("up");
            header("Location: " . EPMS_URL . 'unit/unitlist.php');

        } else {
            //print_r($sql);
            die(mysql_error());
        }


    }
    $success = "block";
}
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

//upload attachments
function add_attachments($files = null, $related_type = '', $related_id = 0, $desired_dir = null, $link = null, $status = 0)
{

    //$sql_d ="DELETE FROM `tbl_attachments` WHERE related_id='".$related_id."'";

    //mysql_query($sql_d,$link);

    $errors = array();
    foreach ($files['tmp_name'] as $key => $tmp_name) {
        if ($files['name'][$key] != "") {
            $file_name = $related_id . $key . $files['name'][$key];
            $file_size = $files['size'][$key];
            $file_tmp = $files['tmp_name'][$key];
            $file_type = $files['type'][$key];

            if (gw_num($file_size) > 2097152) {
                $errors[] = 'File size must be less than 2 MB';
            }

            $sql = "INSERT INTO tbl_image_uploads(img_type_id,type,imgpath,status) values('$related_id','unit','$file_name','$status')";

            mysql_query($sql, $link);

            if (empty($errors) == true) {
                if (is_dir($desired_dir) == false) {
                    mkdir("$desired_dir", 0700);    // Create directory if it does not exist
                }
                if (is_dir("$desired_dir/" . $file_name) == false) {
                    move_uploaded_file($file_tmp, "../uploads/$desired_dir/" . $file_name);
                } else {                  //rename the file if another one exist
                    $new_dir = $desired_dir . $file_name . time();
                    rename($file_tmp, $new_dir);
                }
                mysql_query($query);
            } else {
                print_r($errors);
            }
        }
    }
}

if (isset($_GET['id']) && $_GET['id'] != '') {
    $image_building = WEB_URL . 'img/no_image.jpg';
    $result = mysql_query("SELECT * FROM tbl_add_unit where uid = '" . $_GET['id'] . "'", $link);
    while ($row = mysql_fetch_array($result)) {
        $building_floor_id = $row['building_floor_id'];
        $unit_no = $row['unit_no'];
        $hdnid = $_GET['id'];
        $title = 'Update Floor';

        $unit_profile_id = $row['unit_profile_id'];
        $biller_profile_id = $row['biller_profile_id'];
        $unit_gd = $row['gd'];
        $unit_sd = $row['sd'];
        $unit_at = $row['at'];
        $unit_lt = $row['lt'];
        $unit_bedn = $row['bedn'];
        $unit_batn = $row['batn'];
        $unit_baln = $row['baln'];
        $unit_stn = $row['stn'];
        $unit_ssq = $row['ssq'];
        $unit_gyn = $row['gyn'];
        $unit_tyn = $row['tyn'];
        $unit_cpn = $row['cpn'];
        $unit_wmc = $row['wmc'];
        $unit_frn = $row['frn'];
        $unit_ovn = $row['ovn'];
        $unit_ac = $row['ac'];
        $unit_hp = $row['hp'];
        $unit_cp = $row['cp'];
        $unit_in = $row['unit_in'];
        $unit_sec = $row['sec'];
        $unit_ct = $row['ct'];
        $unit_wyn = $row['wyn'];
        $unit_myn = $row['myn'];
        $unit_pic = $row['pic'];
        $unit_ras = $row['ras'];
        $unit_rra = $row['rra'];
        $unit_sta = $row['sta'];
        $unit_rti = $row['rti'];
        $unit_status = $row['status'];
        $building_id = $row['building_id'];
        $car_parking_no = $row['car_parking_no'];
        $car_parking_desc = $row['car_parking_desc'];
        $unitcode = $row['unitcode'];
        $availability_status = $row['availability_status'];
        $description = $row['description'];
        $room_code = $row['room_code'];
        $direction_id = $row['direction_id'];
        $unit_type_id = $row['unit_type_id'];
        $hk_avilable = $row['hk_avilable'];
        $hk_id = $row['hk_id'];
        $hk_sts_id = $row['hk_sts_id'];
        $fo_avilable = $row['fo_avilable'];
        $fo_id = $row['fo_id'];
        $fo_sts_id = $row['fo_sts_id'];

        $unitsaleprice = $row['unit_sale_price'];
        $unitavailability = $row['unit_availability'];
        $unitbooktype = $row['unit_booking_type'];
        $youtube = $row['youtubelink'];
        $pslotno = gw_explode(',', $row['parking_slotno']);
        $pslottype = gw_explode(',', $row['parking_type']);

        $ownerunit = $row['unit_owner_id'];

        if ($row['unit_image'] != '') {
            $image_building = WEB_URL . 'img/upload/' . $row['unit_image'];
            $img_track = $row['unit_image'];
        }

        $button_text = $_data['update_button_text'];
        $successful_msg = $_data['update_unit_successfully'];
        $form_url = EPMS_URL . "unit/addunit.php?id=" . $_GET['id'];
    }
}
if (isset($_GET['mode']) && $_GET['mode'] == 'view') {
    $title = 'View Unit Details';
}
?>

<!-- Content Header (Page header) -->


<!-- Main content -->
<section class="content">
    <!-- Full Width boxes (Stat box) -->
    <div class="row">
        <div class="col-md-12">

            <div class="box box-info">
                <h3 class="box-title"><?php echo $_data['add_new_unit_entry_form']; ?></h3>
                <form onSubmit="return validateMe();" action="<?php echo $form_url; ?>" method="post"
                      enctype="multipart/form-data">
                    <input type="hidden" name="txtlistid" value="<?php echo $_GET['listid']; ?>" id="txtUnit"
                           class="form-control"/>
                    <?php $yesno_options = array('', 'yes', 'no'); ?>
                    <?php $status_options = array('', '1', '0'); ?>
                    <div class="box-body">

                        <div class="form-group">
                            <label for="unit_profile_id"><span class="errorStar"></span><?php echo 'Unit Profiles'; ?> :</label>
                            <select id="unit_profile_id" name="unit_profile_id" class="form-control">
                                <option value="">--Select Unit Profile--</option>
                                <?php
                                $un_pf = mysql_query("SELECT * FROM unit_profiles order by profile_name asc");
                                while ($u_p_row = mysql_fetch_array($un_pf)) { ?>
                                    <option <?= (gw_eq($unit_profile_id , $u_p_row['unit_profile_id'])) ? 'selected' : '' ?>
                                            value="<?= $u_p_row['unit_profile_id'] ?>"><?= $u_p_row['profile_name'] ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="biller_profile_id"><span
                                        class="errorStar"></span><?php echo 'Biller Profiles'; ?> :</label>
                            <select id="biller_profile_id" name="biller_profile_id" class="form-control">
                                <option value="">--Select Biller Profile--</option>
                                <?php
                                $bill_pf = mysql_query("SELECT * FROM biller_profiles order by biller_profile_id asc");
                                while ($b_p_row = mysql_fetch_array($bill_pf)) { ?>
                                    <option <?= (gw_eq($biller_profile_id , $b_p_row['biller_profile_id'])) ? 'selected' : '' ?>
                                            value="<?= $b_p_row['biller_profile_id'] ?>"><?= $b_p_row['company_name'] ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="car_parking_no"><span class="errorStar">*</span><?php echo 'Building'; ?>
                                :</label>
                            <select id="buildingselect" name="building_id" class="form-control" required="required">
                                <option value="">--<?php echo $_data['unit_list_building']; ?>--</option>
                                <?php
                                $buildings = mysql_query("SELECT bldid, name FROM tbl_add_building_info order by name asc");
                                while ($buildrow = mysql_fetch_array($buildings)) { ?>
                                    <option value="<?= $buildrow['bldid'] ?>" <?= (gw_eq($building_id , $buildrow['bldid'])) ? 'selected' : '' ?>><?= $buildrow['name'] ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="ddlFloor"><span class="errorStar">*</span>Sub Division
                                No <?php //echo $_data['add_new_form_field_text_1'];?> :</label>
                            <select id="floorselect" name="ddlFloor" id="ddlFloor" class="form-control"
                                    required="required">

                                <option value="">
                                    Select
                                </option>
                                <?php
                                // $result_all_floor_array = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '".$building_id."' GROUP BY tbl_building_floor.floor_id",$link);
                                $result_all_floor_array = mysql_query("SELECT tbl_building_floor.*, tbl_add_floor.* FROM tbl_building_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id WHERE tbl_building_floor.building_id = '" . $building_id . "'", $link);
                                while ($row = mysql_fetch_object($result_all_floor_array)) {
                                    ?>
                                    <option value=" <?= $row->building_floor_id ?>" <?= (gw_eq($building_floor_id , $row->building_floor_id)) ? 'selected' : '' ?>> <?= $row->floor_no ?>

                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="txtUnit"><span
                                        class="errorStar">*</span><?php echo $_data['add_new_form_field_text_2']; ?>
                                :</label>
                            <input type="text" name="txtUnit" value="<?php echo $unit_no; ?>" id="txtUnit"
                                   class="form-control" required="required"/>
                        </div>
                        <div class="form-group">
                            <label for="txtunitcode"><span class="errorStar">*</span>Unit code :</label>
                            <input type="text" name="txtunitcode" value="<?php echo $unitcode; ?>" id="txtunitcode"
                                   class="form-control" required="required"/>
                        </div>
                        <div class="form-group">
                            <label for="txtBookingtype"><span style="color:red;">*</span>Booking Type :</label>
                            <select name="txtbookingtype" id="" class="form-control" required="required">
                                <option value="">
                                    Select
                                </option>
                                <option value="rent" <?php if ($unitbooktype == 'rent') {
                                    echo 'selected';
                                } ?>>
                                    Rent
                                </option>
                                <option value="sale" <?php if ($unitbooktype == 'sale') {
                                    echo 'selected';
                                } ?>>
                                    Sale
                                </option>
                                <option value="both" <?php if ($unitbooktype == 'both') {
                                    echo 'selected';
                                } ?>>
                                    Both sale or rent
                                </option>

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="direction_id"><span class="errorStar"></span><?php echo 'Unit Direction'; ?>
                                :</label>
                            <select id="direction_id" name="direction_id" class="form-control">
                                <option value="">--Select Unit Direction--</option>
                                <?php
                                $dir_ut = mysql_query("SELECT * FROM unit_directions order by direction asc");
                                while ($u_dir_row = mysql_fetch_array($dir_ut)) { ?>
                                    <option <?= (gw_eq($direction_id , $u_dir_row['direction_id'])) ? 'selected' : '' ?>
                                            value="<?= $u_dir_row['direction_id'] ?>"><?= $u_dir_row['direction'] ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="unit_type_id"><span class="errorStar"></span><?php echo 'Unit Types'; ?>
                                :</label>
                            <select id="unit_type_id" name="unit_type_id" class="form-control">
                                <option value="">--Select Unit Types--</option>
                                <?php
                                $tpe_ut = mysql_query("SELECT * FROM unit_types order by unit_type asc");
                                while ($u_typ_row = mysql_fetch_array($tpe_ut)) { ?>
                                    <option <?= (gw_eq($unit_type_id , $u_typ_row['unit_type_id'])) ? 'selected' : '' ?>
                                            value="<?= $u_typ_row['unit_type_id'] ?>"><?= $u_typ_row['unit_type'] ?></option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="txtgd"><?php echo 'General Description'; ?> :</label>
                            <input type="text" name="txtgd" value="<?php echo $unit_gd; ?>" id="txtgd"
                                   class="form-control"/>
                        </div>
                        <div class="form-group">
                            <label for="txtsd"><?php echo 'Specific Details'; ?> :</label>
                            <input type="text" name="txtsd" value="<?php echo $unit_sd; ?>" id="txtsd"
                                   class="form-control"/>
                        </div>
                        <div class="form-group">
                            <label for="txtat"><?php echo 'Apartment Type (Serviced/Normal)'; ?> :</label>
                            <input type="text" name="txtat" value="<?php echo $unit_at; ?>" id="txtat"
                                   class="form-control"/>
                        </div>
                        <div class="form-group">
                            <label for="txtlt"><?php echo 'Listing Type'; ?> :</label>
                            <input type="text" name="txtlt" value="<?php echo $unit_lt; ?>" id="txtlt"
                                   class="form-control"/>
                        </div>

                        <div class="rr">
                            <div class="form-group">
                                <label for="txtbedn"><?php echo 'Bedrooms No'; ?> :</label>
                                <input type="text" name="txtbedn" value="<?php echo $unit_bedn; ?>" id="txtbedn"
                                       class="form-control"/>
                            </div>

                            <div class="form-group">
                                <label for="txtbatn"><?php echo 'Bathrooms No'; ?> :</label>
                                <input type="text" name="txtbatn" value="<?php echo $unit_batn; ?>" id="txtbatn"
                                       class="form-control"/>
                            </div>

                            <div class="form-group">
                                <label for="txtbaln"><?php echo 'Balcony No'; ?> :</label>
                                <input type="text" name="txtbaln" value="<?php echo $unit_baln; ?>" id="txtbaln"
                                       class="form-control"/>
                            </div>

                            <div class="form-group">
                                <label for="txtstn"><?php echo 'Store No'; ?> :</label>
                                <input type="text" name="txtstn" value="<?php echo $unit_stn; ?>" id="txtstn"
                                       class="form-control"/>
                            </div>

                        </div>

                        <div class="rr">
                            <div class="form-group">
                                <label for="txtssq"><?php echo 'Size in Square Meter'; ?> :</label>
                                <input type="text" name="txtssq" value="<?php echo $unit_ssq; ?>" id="txtssq"
                                       class="form-control"/>
                            </div>

                            <div class="form-group">
                                <label for="txtbgyn"><?php echo 'Garden (Yes/No)'; ?> :</label>
                                <select name="txtbgyn" id="txtbgyn" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_gyn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="txtbtyn"><?php echo 'Terrace (Yes/No)'; ?> :</label>
                                <select name="txtbtyn" id="txtbtyn" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_tyn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="txtcpn"><?php echo 'Car Park (Yes/No)'; ?> :</label>
                                <select name="txtcpn" id="txtcpn" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_cpn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="rr">
                            <div class="form-group">
                                <label for="txtwmc"><?php echo 'Washing Machine (Yes/No)'; ?> :</label>
                                <select name="txtwmc" id="txtwmc" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_wmc , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="txtfrn"><?php echo 'Furnished (furnished/semi-furnished/non-furnished)'; ?>
                                    :</label>
                                <select name="txtfrn" id="txtfrn" class="form-control">
                                    <option value="furnished" <?= ($unit_frn == "furnished") ? 'selected' : '' ?>>
                                        furnished
                                    </option>
                                    <option value="semi-furnished" <?= ($unit_frn == "semi-furnished") ? 'selected' : '' ?>>
                                        semi-furnished
                                    </option>
                                    <option value="non-furnished" <?= ($unit_frn == "non-furnished") ? 'selected' : '' ?>>
                                        non-furnished
                                    </option>
                                </select>
                                <!--<input type="text" name="txtfrn" value="<?php //echo $unit_frn;?>" id="txtUnit" class="form-control" />-->
                            </div>

                            <div class="form-group">
                                <label for="txtovn"><?php echo 'Oven (Yes/No)'; ?> :</label>
                                <select name="txtovn" id="txtovn" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_ovn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="txtac"><?php echo 'Air Conditioning (Yes/No)'; ?> :</label>
                                <select name="txtac" id="txtac" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_ac , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                        </div>


                        <div class="rr">
                            <div class="form-group">
                                <label for="txthp"><?php echo 'Have Pets (Yes/No)'; ?> :</label>
                                <select name="txthp" id="txthp" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_hp , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="txtcp"><?php echo 'Cleaning Provided (Yes/No)'; ?> :</label>
                                <select name="txtcp" id="txtcp" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_cp , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="txtin"><?php echo 'Wifi/Intenet (Yes/No)'; ?> :</label>
                                <select name="txtin" id="txtin" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_in , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="txtsec"><?php echo 'Security (Yes/No)'; ?> :</label>
                                <select name="txtsec" id="txtsec" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_sec , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                        </div>

                        <div class="rr">
                            <div class="form-group">
                                <label for="txtct"><?php echo 'Cable (Yes/No)'; ?> :</label>
                                <select name="txtct" id="txtct" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_ct , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="txtwyn"><?php echo 'Washing Service (Yes/No)'; ?> :</label>
                                <select name="txtwyn" id="txtwyn" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_wyn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="txtmyn"><?php echo 'Maintenance (Yes/No)'; ?> :</label>
                                <select name="txtmyn" id="txtmyn" class="form-control">
                                    <?php foreach ($yesno_options as $opt): ?>
                                        <option value="<?= $opt ?>" <?= (gw_eq($unit_myn , $opt)) ? 'selected' : '' ?>><?= ucwords($opt) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>


                        </div>


                        <div class="rr">
                            <div class="form-group">
                                <label for="txtras"><?php echo 'Rental Assets'; ?> :</label>
                                <input type="text" name="txtras" value="<?php echo $unit_ras; ?>" id="txtras"
                                       class="form-control"/>
                            </div>

                            <div class="form-group">
                                <label for="txtrra"><span style="color:red;">*</span><?php echo 'Rental Price'; ?>
                                    :</label>
                                <input type="text" name="txtrra" value="<?php echo $unit_rra; ?>" id="txtrra"
                                       class="form-control" required="required"/>
                            </div>
                            <div class="form-group">
                                <label for="txtFsalePrice"><span style="color:red;">*</span>Sale Price :</label>
                                <input type="number" name="txtFsalePrice" value="<?php echo $unitsaleprice; ?>"
                                       id="txtFsalePrice" class="form-control" required="required"/>
                            </div>


                            <div class="form-group">
                                <label for="txtyoutube">Youtube link :(Add video code only)</label>
                                <input type="text" name="txtyoutube" value="<?php echo $youtube; ?>" id="txtyoutube"
                                       class="form-control"/>
                            </div>


                            <div class="form-group">
                                <label for="txtrti"><?php echo 'Rented Till'; ?> :</label>
                                <input type="text" name="txtrti" value="<?php echo $unit_rti; ?>" id="txtrti"
                                       class="form-control"/>
                            </div>
                        </div>

                        <div class="rr">
                            <div class="form-group">
                                <label for="car_parking_no"><?php echo 'Car Parking No'; ?> :</label>
                                <input type="text" name="car_parking_no" value="<?php echo $car_parking_no; ?>"
                                       id="car_parking_no" class="form-control"/>
                            </div>

                            <div class="form-group">
                                <label for="car_parking_desc"><?php echo 'Car Parking Description'; ?> :</label>
                                <textarea name="car_parking_desc" class="form-control"
                                          id="car_parking_desc"><?php echo $car_parking_desc; ?></textarea>
                            </div>


                            <div class="form-group">
                                <label for="ownerunit">Unit Owner :</label>
                                <select name="unitowner" class="form-control">
                                    <option value="0">--Select--</option>
                                    <?php
                                    $ownerlist = mysql_query("SELECT * FROM tbl_add_owner");
                                    while ($ownerlists = mysql_fetch_array($ownerlist)) { ?>
                                        <option value="<?= $ownerlists['ownid'] ?>" <?= (gw_eq($ownerunit , $ownerlists['ownid'])) ? 'selected' : '' ?>><?= $ownerlists['o_name'] ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="availability_status">Select Availability Status :</label>
                                <select name="availability_status" id="availability_status" class="form-control">

                                    <option value="1" <?= (gw_num($availability_status) == 1) ? 'selected' : '' ?>>Available
                                    </option>
                                    <option value="2" <?= (gw_num($availability_status) == 2) ? 'selected' : '' ?>>Tenanted
                                    </option>
                                    <option value="3" <?= (gw_num($availability_status) == 3) ? 'selected' : '' ?>>Under
                                        Maintenance - OOO
                                    </option>
                                    <option value="4" <?= (gw_num($availability_status) == 4) ? 'selected' : '' ?>>Reserved
                                    </option>
                                    <option value="5" <?= (gw_num($availability_status) == 5) ? 'selected' : '' ?>>In House
                                    </option>

                                </select>

                                <!-- <select name="" id="" class="form-control" >
                  <option value="1" <?= (gw_eq($unit_status , $opt)) ? 'selected' : '' ?>>Active</option>
                  <option value="0" <?= (gw_eq($unit_status , $opt)) ? 'selected' : '' ?>>DeActive</option>             
            </select> -->

                                <input type="hidden" value="<?php echo $unit_status; ?>" class="gj_txtstatus"
                                       name="txtstatus" id="txtstatus">
                            </div>

                            <div class="form-group">
                                <label for="txtUnit"><?php echo 'Pictures'; ?> :</label>
                                <input type="file" name="uploaded_file" onchange="loadFile(event)"/> <?php
                                if ($building_id != '0') {
                                    ?>
                                    <img class="form-control" src="<?php echo $image_building; ?>"
                                         style="height:100px;width:100px;" id="output"/>
                                <?php } ?>
                            </div>

                            <div class="form-group clear">
                                <div id="filediv" class="arra"><input name="file[]" type="file" id="file"/></div>
                                <input type="button" id="add_more" class="upload" value="Add More Images"/>
                            </div>

                        </div>
                        <?php
                        if ($building_id != '0') {
                            ?>
                            <table width="791" class="table table-striped tablcss ">

                                <tr>
                                    <?php


                                    $related_id = $_GET['id'];


                                    $imgresult = mysql_query("SELECT * FROM tbl_image_uploads where img_type_id=$related_id AND type='unit' AND status = 1");
                                    while ($row2 = mysql_fetch_array($imgresult)) { ?>
                                        <td>

                                            <?php
                                            echo '<a class="maxi" href="../uploads/unit/' . $row2['imgpath'] . '" download><img src="../uploads/unit/' . $row2['imgpath'] . '" style="max-width:100px;"></a>';

                                            echo '<a id="' . $row2['upload_id'] . '" href="#" class="trash">Delete</a>';
                                            ?>
                                        </td>
                                    <?php } ?>
                                </tr>

                            </table>
                        <?php } ?>

                    </div>

                    <section class="content contractnewclass" style="float:none;">
                        <div class="row">
                            <div class="col-md-12 insidecolstyle">
                                <h4 class="box-title">
                                    <?php echo 'HK Status'; ?>
                                </h4>

                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <label for="hk_avilable">House Keeping Available :</label>
                                            <select name="hk_avilable" id="hk_avilable" class="form-control">
                                                <option value="0">Select</option>
                                                <option value="1" <?= (gw_num($hk_avilable) == 1) ? 'selected' : '' ?>>Yes
                                                </option>
                                                <option value="2" <?= (gw_num($hk_avilable) == 2) ? 'selected' : '' ?>>No
                                                </option>
                                            </select>
                                        </div>

                                        <div class="form-group gj_hk_act_div" style="display: none;">
                                            <label for="hk_id">House Keeping :</label>
                                            <select name="hk_id" id="hk_id" class="form-control">
                                                <option value="0">--Select House Keeping--</option>

                                                <?php if (isset($_GET['id']) && $_GET['id'] != '') {
                                                    $hk_mge = mysql_query("SELECT * FROM house_keeping WHERE hk_unit=" . $_GET['id']);
                                                    while ($hk_mge_row = mysql_fetch_array($hk_mge)) { ?>
                                                        <option <?= (gw_eq($hk_id , $hk_mge_row['hk_id'])) ? 'selected' : '' ?>
                                                                value="<?= $hk_mge_row['hk_id'] ?>"><?= $hk_mge_row['hk_code'] ?></option>
                                                    <?php }
                                                } ?>
                                            </select>
                                        </div>

                                        <div class="form-group gj_hk_act_div" style="display: none;">
                                            <label for="hk_sts_id">House Keeping Status :</label>
                                            <select name="hk_sts_id" id="hk_sts_id" class="form-control">
                                                <option value="0">--Select House Keeping Status--</option>

                                                <?php $hk_stz = mysql_query("SELECT * FROM house_keeping_status");
                                                while ($hk_stz_row = mysql_fetch_array($hk_stz)) { ?>
                                                    <option <?= (gw_eq($hk_sts_id , $hk_stz_row['hk_sts_id'])) ? 'selected' : '' ?>
                                                            value="<?= $hk_stz_row['hk_sts_id'] ?>"><?= $hk_stz_row['status_name'] ?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="content contractnewclass" style="float:none;">
                        <div class="row">
                            <div class="col-md-12 insidecolstyle">
                                <h4 class="box-title">
                                    <?php echo 'FO Status'; ?>
                                </h4>

                                <div class="box box-info">
                                    <div class="box-body">
                                        <div class="form-group">
                                            <label for="fo_avilable">Front Office Available :</label>
                                            <select name="fo_avilable" id="fo_avilable" class="form-control">
                                                <option value="0">Select</option>
                                                <option value="1" <?= (gw_num($fo_avilable) == 1) ? 'selected' : '' ?>>Yes
                                                </option>
                                                <option value="2" <?= (gw_num($fo_avilable) == 2) ? 'selected' : '' ?>>No
                                                </option>
                                            </select>
                                        </div>

                                        <div class="form-group gj_fo_act_div" style="display: none;">
                                            <label for="fo_id">Front Office :</label>
                                            <select name="fo_id" id="fo_id" class="form-control">
                                                <option value="0">--Select Front Office--</option>

                                                <?php if (isset($_GET['id']) && $_GET['id'] != '') {
                                                    $fo_mge = mysql_query("SELECT * FROM front_office WHERE fo_unit=" . $_GET['id']);
                                                    while ($fo_mge_row = mysql_fetch_array($fo_mge)) { ?>
                                                        <option <?= (gw_eq($fo_id , $fo_mge_row['fo_id'])) ? 'selected' : '' ?>
                                                                value="<?= $fo_mge_row['fo_id'] ?>"><?= $fo_mge_row['fo_code'] ?></option>
                                                    <?php }
                                                } ?>
                                            </select>
                                        </div>

                                        <div class="form-group gj_fo_act_div" style="display: none;">
                                            <label for="fo_sts_id">Front Office Status :</label>
                                            <select name="fo_sts_id" id="fo_sts_id" class="form-control">
                                                <option value="0">--Select Front Office Status--</option>

                                                <?php $fo_stz = mysql_query("SELECT * FROM front_office_status");
                                                while ($fo_stz_row = mysql_fetch_array($fo_stz)) { ?>
                                                    <option <?= (gw_eq($fo_sts_id , $fo_stz_row['fo_sts_id'])) ? 'selected' : '' ?>
                                                            value="<?= $fo_stz_row['fo_sts_id'] ?>"><?= $fo_stz_row['fo_status_name'] ?></option>
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>


                    <section class="content contractnewclass" style="float:none;">
                        <div class="row">
                            <div class="col-md-12 insidecolstyle">
                                <h4 class="box-title">
                                    <?php echo 'Description'; ?>
                                </h4>

                                <div class="box box-info">
                                    <textarea name="description" id="description"
                                              class="gj_summer_desc"><?php echo $description; ?></textarea>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="content contractnewclass" style="float:none;">
                        <div class="row">
                            <div class="col-md-12 insidecolstyle">
                                <h4 class="box-title">
                                    <?php echo 'Room Code'; ?>
                                </h4>

                                <div class="box box-info">
                                    <textarea name="room_code" id="room_code"
                                              class="gj_summer"><?php echo $room_code; ?></textarea>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="content contractnewclass gj_manage_sts" style="float:none;">
                        <div class="row">
                            <div class="col-md-12 insidecolstyle">
                                <h4 class="box-title">
                                    <?php echo 'Manage Status'; ?>
                                    <button type="button" class="pull-right" id="createrow_sts">ADD</button>
                                    <button type="button" class="pull-right" id="delete_row_sts">Delete</button>
                                </h4>

                                <div class="box box-info">
                                    <div class="insiderows" id="sts_insiderowsinsertdiv">
                                        <div class="">
                                            <div class="col-xs-2 form-group"> #</div>

                                            <div class="col-xs-3 form-group"> From Date</div>

                                            <div class="col-xs-3 form-group"> To Date</div>

                                            <div class="col-xs-3 form-group"> Choose Status</div>
                                        </div>

                                        <?php
                                        if (!empty($_GET['id'])) {
                                            $uti_sts = mysql_query("SELECT unit_status_history.* FROM unit_status_history WHERE unit_status_history.unit_id=" . $_GET['id'], $link);

                                            while ($row_uti_sts = mysql_fetch_object($uti_sts)) { ?>

                                                <div class="sts_unit_rows row">
                                                    <div class="col-xs-2 form-group">
                        <span class="floatinputcheck">
                          <input type="checkbox" name="gj_record[]" class="gj_record">
                        </span>
                                                    </div>

                                                    <div class="col-xs-3 form-group">
                                                        <input type="date" name="from_date[]" class="gj_from_date"
                                                               value="<?= $row_uti_sts->from_date ?>">
                                                    </div>

                                                    <div class="col-xs-3 form-group">
                                                        <input type="date" name="to_date[]" class="gj_to_date"
                                                               value="<?= $row_uti_sts->to_date ?>">
                                                    </div>

                                                    <div class="col-xs-3 form-group">
                                                        <select class="gj_sel_unit_status" name="unit_status[]">
                                                            <option value="0"> Select Status</option>
                                                            <option value="1" <?= (gw_num($row_uti_sts->unit_status) == 1) ? 'selected' : '' ?>>
                                                                Active
                                                            </option>
                                                            <option value="0" <?= (gw_num($row_uti_sts->unit_status) == 0) ? 'selected' : '' ?>>
                                                                Inactive
                                                            </option>
                                                            <option value="2" <?= (gw_num($row_uti_sts->unit_status) == 2) ? 'selected' : '' ?>>
                                                                OOO
                                                            </option>
                                                        </select>

                                                        <!-- <select class="gj_hdn_unit_status" name="hdn_unit_status[]" disabled>
                          <option value="0"> Select Status </option>
                          <option value="1" <?= (gw_num($row_uti_sts->unit_status) == 1) ? 'selected' : '' ?>>Active</option>
                          <option value="0" <?= (gw_num($row_uti_sts->unit_status) == 0) ? 'selected' : '' ?>>Deactive</option>
                          <option value="2" <?= (gw_num($row_uti_sts->unit_status) == 2) ? 'selected' : '' ?>>OOO</option>
                        </select> -->

                                                        <!-- <input type="hidden" name="unit_status[]" value="<?php echo $row_uti_sts->unit_status; ?>" class="gj_unit_status"> -->
                                                    </div>
                                                </div>
                                            <?php }

                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="content contractnewclass" style="float:none;">
                        <div class="row">
                            <div class="col-md-12 insidecolstyle">

                                <h4 class="box-title">
                                    <?php echo 'Fixed Utility Services'; ?>
                                    <button type="button" class="pull-right" id="createrowutil">ADD</button>
                                    <button type="button" class="pull-right" id="delete-row">Delete</button>
                                </h4>
                                <div class="box box-info">
                                    <div class="insiderows" id="insiderowsinsertdiv">


                                        <div class="">

                                            <div class="col-xs-3 form-group">
                                                Utility
                                            </div>

                                            <!-- <div class="col-xs-3 form-group">
                                                Meter No
                                            </div> -->

                                            <div class="col-xs-2 form-group">
                                                Amount
                                            </div>

                                            <!-- <div class="col-xs-1 form-group">
                                                Fixed
                                            </div> -->
                                            <div class="col-xs-3 form-group">
                                                Pay Period
                                            </div>


                                        </div>

                                        <?php
                                        if(!empty($_GET['id'])){
                                            $utilex = mysql_query("SELECT tbl_unit_utility.* FROM tbl_unit_utility WHERE tbl_unit_utility.utility_unit_primary_id='" . $_GET['id'] . "' AND tbl_unit_utility.unit_u_fixed_flag='1'", $link);

                                            while ($utilexs = mysql_fetch_object($utilex)) { ?>

                                                <div class="rowsforutilitymanagement">
                                                    <!---<input type="checkbox" name="record[]">-->
                                                    <div class="col-xs-3 form-group">
                      <span class="floatinputcheck">
                        <input type="checkbox" name="record[]">
                      </span>
                                                        <select class="floatinputselect" name="utility_contract_master_id[]"
                                                                required="">
                                                            <option value="">
                                                                Select
                                                            </option>


                                                            <?php
                                                            $utility = mysql_query("SELECT tbl_utility_master.* FROM tbl_utility_master", $link);

                                                            while ($utilitycrow = mysql_fetch_object($utility)) { ?>
                                                                <option value="<?php echo $utilitycrow->utility_master_id; ?>" <?php if
                                                                (gw_eq($utilexs->utility_mastr_id , $utilitycrow->utility_master_id)) {
                                                                    echo 'selected';
                                                                } ?>><?php echo $utilitycrow->utility_master_name; ?></option>
                                                            <?php } ?>


                                                        </select>
                                                    </div>

                                                    <!--  <div class="col-xs-3 form-group"> -->
                                                    <input type="hidden" name="utility_unit_id[]"
                                                           value="<?= $utilexs->unit_utility_id ?>">
                                                    <input type="hidden" name="utility_contract_index_meter_reading[]"
                                                           class="indexmeterreadings" value="0">
                                                    <!-- </div> -->

                                                    <div class="col-xs-2 form-group">
                                                        <input type="text" name="utility_contract_amount_per_unit[]"
                                                               class="utilityamntperunit"
                                                               value="<?= $utilexs->unit_u_amount_per_unit ?>">
                                                    </div>

                                                    <!--   <div class="col-xs-1 form-group">
                            <select name="utilityfixed[]">
                              <option value="1" <?php if
                                                    ($utilexs->unit_u_fixed_flag == '1') {
                                                        echo 'selected';
                                                    } ?>>
                                Yes
                              </option>
                              <option value="0" <?php if
                                                    ($utilexs->unit_u_fixed_flag == '0') {
                                                        echo 'selected';
                                                    } ?>>
                                No
                              </option>
                            </select>
                        </div> -->

                                                    <input type="hidden" name="utilityfixed[]" value="<?=

                                                    $utilexs->unit_u_fixed_flag ?>">


                                                    <div class="col-xs-3 form-group">
                                                        <select class="utilityperiod" name="utility_contract_pay_period[]">
                                                            <option value="">
                                                                Select
                                                            </option>

                                                            <?php
                                                            $billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle", $link);

                                                            while ($billingcrow = mysql_fetch_object($billingcycle)) { ?>
                                                                <option value="<?php echo $billingcrow->tbl_billing_id; ?>" <?php if
                                                                (gw_eq($utilexs->unit_u_cycle , $billingcrow->tbl_billing_id)) {
                                                                    echo 'selected';
                                                                } ?> ><?php echo $billingcrow->tbl_billing_name; ?></option>
                                                            <?php } ?>

                                                        </select>
                                                    </div>

                                                </div>


                                            <?php }
                                        }
                                        ?>


                                    </div>


                                </div>
                            </div>
                        </div>
                    </section>


                    <section class="content contractnewclass" style="float:none;">
                        <div class="row">
                            <div class="col-md-12 insidecolstyle">

                                <h4 class="box-title">
                                    <?php echo 'Variable Utility Services'; ?>
                                    <button type="button" class="pull-right" id="createrowutilvariable">ADD</button>
                                    <button type="button" class="pull-right" id="delete-rowutilvariable">Delete</button>
                                </h4>
                                <div class="box box-info">
                                    <div class="insiderows" id="insiderowsinsertdivforvariable">


                                        <div class="">

                                            <div class="col-xs-3 form-group">
                                                Utility
                                            </div>

                                            <div class="col-xs-3 form-group">
                                                Meter No
                                            </div>

                                            <div class="col-xs-2 form-group">
                                                Amount per Unit
                                            </div>

                                            <!--  <div class="col-xs-1 form-group">
                                                 Fixed
                                             </div> -->

                                            <div class="col-xs-3 form-group">
                                                Pay Period
                                            </div>


                                        </div>

                                        <?php
                                        if(!empty($_GET['id'])){
                                            $utilex = mysql_query("SELECT tbl_unit_utility.* FROM tbl_unit_utility WHERE tbl_unit_utility.utility_unit_primary_id='" . $_GET['id'] . "' AND tbl_unit_utility.unit_u_fixed_flag='0'", $link);

                                            while ($utilexs = mysql_fetch_object($utilex)) { ?>

                                                <div class="rowsforutilitymanagementv">
                                                    <!---<input type="checkbox" name="record[]">-->
                                                    <div class="col-xs-3 form-group">
                      <span class="floatinputcheck">
                        <input type="checkbox" name="recordv[]">
                      </span>
                                                        <select class="floatinputselect" name="utility_contract_master_id[]"
                                                                required="">
                                                            <option value="">
                                                                Select
                                                            </option>


                                                            <?php
                                                            $utility = mysql_query("SELECT tbl_utility_master.* FROM tbl_utility_master", $link);

                                                            while ($utilitycrow = mysql_fetch_object($utility)) { ?>
                                                                <option value="<?php echo $utilitycrow->utility_master_id; ?>" <?php if
                                                                (gw_eq($utilexs->utility_mastr_id , $utilitycrow->utility_master_id)) {
                                                                    echo 'selected';
                                                                } ?>><?php echo $utilitycrow->utility_master_name; ?></option>
                                                            <?php } ?>


                                                        </select>
                                                    </div>

                                                    <div class="col-xs-3 form-group">
                                                        <input type="hidden" name="utility_unit_id[]"
                                                               value="<?= $utilexs->unit_utility_id ?>">
                                                        <input type="text" name="utility_contract_index_meter_reading[]"
                                                               class="indexmeterreadings"
                                                               value="<?= $utilexs->unit_u_meter_no ?>">
                                                    </div>

                                                    <div class="col-xs-2 form-group">
                                                        <input type="text" name="utility_contract_amount_per_unit[]"
                                                               class="utilityamntperunit"
                                                               value="<?= $utilexs->unit_u_amount_per_unit ?>">
                                                    </div>


                                                    <input type="hidden" name="utilityfixed[]"
                                                           value="<?= $utilexs->unit_u_fixed_flag ?>">


                                                    <div class="col-xs-3 form-group">
                                                        <select class="utilityperiod" name="utility_contract_pay_period[]">
                                                            <option value="">
                                                                Select
                                                            </option>

                                                            <?php
                                                            $billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle", $link);

                                                            while ($billingcrow = mysql_fetch_object($billingcycle)) { ?>
                                                                <option value="<?php echo $billingcrow->tbl_billing_id; ?>" <?php if
                                                                (gw_eq($utilexs->unit_u_cycle , $billingcrow->tbl_billing_id)) {
                                                                    echo 'selected';
                                                                } ?> ><?php echo $billingcrow->tbl_billing_name; ?></option>
                                                            <?php } ?>

                                                        </select>
                                                    </div>

                                                </div>


                                            <?php }
                                        }
                                        ?>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </section>


                    <div class="row">
                        <div class="col-sm-6">
                            <table class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th style="text-align: left;">Manage Slot</th>
                                    <th style="text-align: right;"><input type="button" class="add-row btn btn-primary"
                                                                          value="Add Row"> -
                                        <button type="button" class="delete-row btn btn-danger">Delete Row</button>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td colspan="2">
                                        <table class="table table-bordered table-striped">
                                            <tbody id="slot_details">
                                            <tr>
                                                <th>Sr. No.</th>
                                                <th>Slot No</th>
                                                <th>Slot type</th>

                                            </tr>

                                            <?php
                                            //$pslotno=explode(',',$row['parking_slotno']);
                                            // $pslottype=explode(',',$row['parking_type']);

                                            $count = gw_count($pslotno);

                                            if (gw_num($count) >= 1) {
                                                for ($i = 0; gw_rel($i , '<',  $count); $i++) {


                                                    ?>
                                                    <tr>
                                                        <td><input type='checkbox' name='record[]'></td>
                                                        <td><input type="text" name="txtslotno[]" class='form-control'
                                                                   value="<?php echo $pslotno[$i]; ?>"/></td>
                                                        <td><select name='slottype[]' class='form-control'>
                                                                <option value='0'>Select</option>
                                                                <?php $slot = mysql_query("SELECT tbl_parking_slot_type.* FROM tbl_parking_slot_type ORDER BY tbl_parking_slot_type.parking_slot_type_id ASC");

                                                                while ($slottype = mysql_fetch_array($slot)) { ?>


                                                                    <option value='<?php echo $slottype["parking_slot_type_id"]; ?>'<?php if (gw_eq($pslottype[$i] , $slottype['parking_slot_type_id'])) {
                                                                        echo "selected=selected";
                                                                    } ?>><?php echo $slottype["parking_slot_type"]; ?></option>

                                                                <?php }
                                                                ?>
                                                            </select></td>


                                                    </tr>
                                                <?php }
                                            } ?>


                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="col-sm-6">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-12">
                            <table class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th style="text-align: left;">Assets</th>
                                    <th style="text-align: right;"><input type="button"
                                                                          class="addasset-row btn btn-primary"
                                                                          value="Add Row"> -
                                        <button type="button" class="deleteasset-row btn btn-danger">Delete Row</button>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td colspan="2">
                                        <table class="table table-bordered table-striped">
                                            <tbody id="asset_details">
                                            <tr>
                                                <th>Sr. No.</th>
                                                <th>Asset Type</th>
                                                <th>Asset Name</th>
                                                <th>Pur.Date</th>
                                                <th>Pur.Place</th>
                                                <th>Contact No</th>
                                                <th>Bill No</th>
                                                <th>Amount</th>
                                                <th>Remarks</th>

                                            </tr>

                                            <?php

                                            if(!empty($_GET['id'])){
                                                $unitasset = mysql_query("SELECT a.*, b.*,a.asset_type as unitassettype FROM tbl_unit_asset a INNER JOIN tbl_asset_type b ON b.asset_type_id = a.asset_type WHERE a.unit_id ='" . $_GET['id'] . "' ORDER BY a.unit_asset_id DESC");


                                                while ($row = mysql_fetch_array($unitasset)) {


                                                    ?>
                                                    <tr>
                                                        <td><input type="hidden" name="assethidden[]" class='form-control'
                                                                   value="<?php echo $row["unit_asset_id"]; ?>"/>
                                                            <input type='checkbox' name='record[]'></td>
                                                        <td><select name='assettype[]' class='form-control'>
                                                                <option value='0'>Select</option>
                                                                <?php $asset = mysql_query("SELECT tbl_asset_type.* FROM tbl_asset_type ORDER BY tbl_asset_type.asset_type_id ASC");

                                                                while ($assettype = mysql_fetch_array($asset)) { ?>


                                                                    <option value='<?php echo $assettype["asset_type_id"]; ?>'<?php if (gw_eq($row["unitassettype"] , $assettype['asset_type_id'])) {
                                                                        echo "selected=selected";
                                                                    } ?>><?php echo $assettype["asset_type"]; ?></option>

                                                                <?php }
                                                                ?>
                                                            </select></td>

                                                        <td><input type="text" name="txtassetname[]" class='form-control'
                                                                   value="<?php echo $row["asset_name"]; ?>"/></td>
                                                        <td><input type="date" name="txtpurdate[]" class='form-control'
                                                                   value="<?php echo $row["pur_date"]; ?>"/></td>
                                                        <td><input type="text" name="txtpurplace[]" class='form-control'
                                                                   value="<?php echo $row["pur_place"]; ?>"/></td>
                                                        <td><input type="text" name="txtassetcontact[]" class='form-control'
                                                                   value="<?php echo $row["contact_no"]; ?>"/></td>
                                                        <td><input type="text" name="txtbillno[]" class='form-control'
                                                                   value="<?php echo $row["bill_no"]; ?>"/></td>
                                                        <td><input type="text" name="txtamount[]" class='form-control'
                                                                   value="<?php echo $row["amount"]; ?>"/></td>

                                                        <td><textarea name="remarks[]"
                                                                      class='form-control'><?php echo $row["remarks"]; ?></textarea>
                                                        </td>


                                                    </tr>
                                                <?php }
                                            }
                                          //}?>
                                            <tr>
                                                <td><input type="hidden" name="assethidden[]" class='form-control'
                                                           value="<?php echo $row["unit_asset_id"]; ?>"/>
                                                    <input type='checkbox' name='record[]'></td>
                                                <td><select name='assettype[]' class='form-control'>
                                                        <option value='0'>Select</option>
                                                        <?php $asset = mysql_query("SELECT tbl_asset_type.* FROM tbl_asset_type ORDER BY tbl_asset_type.asset_type_id ASC");

                                                        while ($assettype = mysql_fetch_array($asset)) { ?>


                                                            <option value='<?php echo $assettype["asset_type_id"]; ?>'><?php echo $assettype["asset_type"]; ?></option>

                                                        <?php }
                                                        ?>
                                                    </select></td>

                                                <td><input type="text" name="txtassetname[]" class='form-control'
                                                           value=""/></td>
                                                <td><input type="date" name="txtpurdate[]" class='form-control'
                                                           value=""/></td>
                                                <td><input type="text" name="txtpurplace[]" class='form-control'
                                                           value=""/></td>
                                                <td><input type="text" name="txtassetcontact[]" class='form-control'
                                                           value=""/></td>
                                                <td><input type="text" name="txtbillno[]" class='form-control'
                                                           value=""/></td>
                                                <td><input type="text" name="txtamount[]" class='form-control'
                                                           value=""/></td>

                                                <td><textarea name="remarks[]" class='form-control'></textarea></td>


                                            </tr>

                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="form-group pull-right fars">
                        <input type="submit" name="submit" class="btn btn-primary ouis ppp"
                               value="<?php echo $button_text; ?>"/>
                    </div>
            </div>
            <input type="hidden" value="<?php echo $hdnid; ?>" name="hdn" class="gj_hdnid"/>
            </form>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->
    </div>
</section>
<!-- /.row -->
<script type="text/javascript">

    $(function () {
        $('.trash').click(function () {
            var del_id = $(this).attr('id');

            // var ownid= $("#hdn").val()
            //  var $ele = $(this).parent().parent();
            // var el = this;
            $.ajax({
                type: 'POST',
                url: '../building/delete_building_img.php?id=' + del_id,
                data: del_id,
                success: function (data) {
                    location.reload();
                }

            })
        })
    });

    $(document).ready(function () {
        $('body').on('change', '#buildingselect', function () {
            var buildid = $(this).val();
            $.ajax({
                type: 'POST',
                url: '<?php echo EPMS_URL . "unit/ajaxselectbuild.php"; ?>',

                data: {buildid: buildid},
                success: function (data) {
                    $('#floorselect').html(data);

                },

            });
        });
    });


    function validateMe() {
        if ($("#ddlFloor").val() == '') {
            alert("Select Floor !!!");
            $("#ddlFloor").focus();
            return false;
        }
//  else if($("#txtUnit").val() == ''){
//    alert("Unit Required !!!");
//    $("#txtUnit").focus();
//    return false;
//  }
        else {
            return true;
        }
    }
</script>
<script type="text/javascript">
    // For Adding and Deleting New Row start -----------------------------------------------------------
    $(document).ready(function () {
        $(".add-row").click(function () {
            var html = "";
            html += "<tr><td><input type='checkbox' name='record[]'></td><td>";
            html += "<input type='text' name='txtslotno[]' class='form-control'></td><td>";
            html += "<select name='slottype[]' class='form-control' >";
            html += "<option value='0'>Select</option>";
            <?php   $slot = mysql_query("SELECT tbl_parking_slot_type.* FROM tbl_parking_slot_type ORDER BY tbl_parking_slot_type.parking_slot_type_id ASC");

            while($slottype = mysql_fetch_array($slot)){
            ?>
            html += "<option value='<?php echo $slottype["parking_slot_type_id"];  ?>'><?php echo $slottype["parking_slot_type"];  ?></option>";
            <?php   }
            ?>


            html += "</select></td>";

            html += "</tr>";

            $("table tbody#slot_details").append(html);
        });

        // Find and remove selected table rows
        $(".delete-row").click(function () {
            var row_count = $("#slot_details").find('input[name="record[]"]').length;
            var checked_row_count = $('[name="record[]"]:checked').length;

            if (row_count != checked_row_count) {
                $("#slot_details").find('input[name="record[]"]').each(function () {
                    if ($(this).is(":checked")) {
                        $(this).parents("#slot_details tr").remove();
                    }
                });
            } else {
                alert("All rows can't be deleted");
                return false;
            }
        });


// For Adding and Deleting New Row start ----------------------------------------------------------->
        $("#createrow_sts").click(function () {
            var html = "";
            html += '<div class="sts_unit_rows row"><div class="col-xs-2 form-group"><span class="floatinputcheck"><input type="checkbox" name="gj_record[]" class="gj_record"></span></div><div class="col-xs-3 form-group"><input type="date" name="from_date[]" class="gj_from_date" value=""></div><div class="col-xs-3 form-group"><input type="date" name="to_date[]" class="gj_to_date" value=""></div><div class="col-xs-3 form-group"><select class="gj_sel_unit_status" name="unit_status[]"><option value="0"> Select Status </option><option value="1">Active</option><option value="0">Inactive</option><option value="2">OOO</option></select></div></div>';

            $("#sts_insiderowsinsertdiv").append(html);
        });

        // Find and remove selected table rows
        $("#delete_row_sts").click(function () {
            $("#sts_insiderowsinsertdiv").find('input[name="gj_record[]"]').each(function () {
                if ($(this).is(":checked")) {
                    $(this).parents("#sts_insiderowsinsertdiv .sts_unit_rows").remove();
                }
            });
        });

// For Adding and Deleting New Row close ----------------------------------------------------------->

        $("#createrowutilvariable").click(function () {
            var html = "";
            html += '<div class="rowsforutilitymanagementv"><div class="col-xs-3 form-group"><input type="hidden" name="utility_unit_id[]" value=""><span class="floatinputcheck"><input type="checkbox" name="recordv[]"></span><select class="floatinputselect" name="utility_contract_master_id[]" required=""><option value="">           Select</option>';

            <?php
            $utility = mysql_query("SELECT tbl_utility_master.* FROM tbl_utility_master", $link);

            while($utilitycrow = mysql_fetch_object($utility))
            { ?>
            html += '<option value="<?php echo $utilitycrow->utility_master_id;?>"><?php echo $utilitycrow->utility_master_name;?></option>';
            <?php }  ?>


            html += '</select>  </div><div class="col-xs-3 form-group" ><input type="text" name="utility_contract_index_meter_reading[]" class="indexmeterreadings" ></div><div class="col-xs-2 form-group"><input type="text" name="utility_contract_amount_per_unit[]" class="utilityamntperunit"></div><input type="hidden" name="utilityfixed[]" value="0"><div class="col-xs-3 form-group"><select class="utilityperiod" name="utility_contract_pay_period[]"><option value="">Select</option>';

            <?php
            $billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle", $link);

            while($billingcrow = mysql_fetch_object($billingcycle))
            { ?>
            html += ' <option value="<?php echo $billingcrow->tbl_billing_id;?>"><?php echo $billingcrow->tbl_billing_name;?></option>';
            <?php }  ?>
            html += '</select></div></div>';

            $("#insiderowsinsertdivforvariable").append(html);
        });

        // Find and remove selected table rows
        $("#delete-rowutilvariable").click(function () {

            var row_count = $("#insiderowsinsertdivforvariable").find('input[name="recordv[]"]').length;
            var checked_row_count = $('[name="recordv[]"]:checked').length;

            if (row_count != checked_row_count) {
                // alert(checked_row_count);
                $("#insiderowsinsertdivforvariable").find('input[name="recordv[]"]').each(function () {
                    if ($(this).is(":checked")) {
                        $(this).parents("#insiderowsinsertdivforvariable .rowsforutilitymanagementv").remove();
                    }
                });
            } else {
                alert("All rows can't be deleted");
                return false;
            }
        });


    });
    // For Adding and Deleting New Row close ----------------------------------------------------------->
</script>
<script type="text/javascript">
    // For Adding and Deleting New Row start -----------------------------------------------------------
    $(document).ready(function () {
        $(".addasset-row").click(function () {
            var html = "";
            html += "<tr><td><input type='checkbox' name='record[]'><input type='hidden' name='assethidden[]'' class='form-control' value='' /></td><td>";

            html += "<select name='assettype[]' class='form-control' >";
            html += "<option value='0'>Select</option>";
            <?php    $asset = mysql_query("SELECT tbl_asset_type.* FROM tbl_asset_type ORDER BY tbl_asset_type.asset_type_id ASC");

            while($assettype = mysql_fetch_array($asset)){ ?>
            html += "<option value='<?php echo $assettype["asset_type_id"];  ?>'><?php echo $assettype["asset_type"];  ?></option>";
            <?php   }
            ?>

            html += "</select></td><td>";
            html += "<input type='text' name='txtassetname[]' class='form-control'></td><td>";
            html += "<input type='date' name='txtpurdate[]' class='form-control'></td><td>";
            html += "<input type='text' name='txtpurplace[]' class='form-control'></td><td>";
            html += "<input type='text' name='txtassetcontact[]' class='form-control'></td><td>";
            html += "<input type='text' name='txtbillno[]' class='form-control'></td><td>";
            html += "<input type='text' name='txtamount[]' class='form-control'></td><td>";

            html += "<textarea name='remarks[]' class='form-control'></textarea></td><td>";
            html += "</tr>";

            $("table tbody#asset_details").append(html);
        });

        // Find and remove selected table rows
        $(".deleteasset-row").click(function () {
            var row_count = $("#asset_details").find('input[name="record[]"]').length;
            var checked_row_count = $('[name="record[]"]:checked').length;

            if (row_count != checked_row_count) {
                $("#asset_details").find('input[name="record[]"]').each(function () {
                    if ($(this).is(":checked")) {
                        $(this).parents("#asset_details tr").remove();
                    }
                });
            } else {
                alert("All rows can't be deleted");
                return false;
            }
        });
    });
    // For Adding and Deleting New Row close ----------------------------------------------------------->


    $("#createrowutil").click(function () {
        var html = "";
        html += '<div class="rowsforutilitymanagement"><div class="col-xs-3 form-group"><input type="hidden" name="utility_unit_id[]" value=""><span class="floatinputcheck"><input type="checkbox" name="record[]"></span><select class="floatinputselect" name="utility_contract_master_id[]" required=""><option value="">           Select</option>';

        <?php
        $utility = mysql_query("SELECT tbl_utility_master.* FROM tbl_utility_master", $link);

        while($utilitycrow = mysql_fetch_object($utility))
        { ?>
        html += '<option value="<?php echo $utilitycrow->utility_master_id;?>"><?php echo $utilitycrow->utility_master_name;?></option>';
        <?php }  ?>


        html += '</select>  </div><input type="hidden" name="utility_contract_index_meter_reading[]" class="indexmeterreadings" ><div class="col-xs-2 form-group"><input type="text" name="utility_contract_amount_per_unit[]" class="utilityamntperunit"></div><input type="hidden" name="utilityfixed[]" value="1"><div class="col-xs-3 form-group"><select class="utilityperiod" name="utility_contract_pay_period[]"><option value="">Select</option>';

        <?php
        $billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle", $link);

        while($billingcrow = mysql_fetch_object($billingcycle))
        { ?>
        html += ' <option value="<?php echo $billingcrow->tbl_billing_id;?>"><?php echo $billingcrow->tbl_billing_name;?></option>';
        <?php }  ?>
        html += '</select></div></div>';

        $("#insiderowsinsertdiv").append(html);
    });

    // Find and remove selected table rows
    $("#delete-row").click(function () {
        var row_count = $("#insiderowsinsertdiv").find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;

        if (row_count != checked_row_count) {
            $("#insiderowsinsertdiv").find('input[name="record[]"]').each(function () {
                if ($(this).is(":checked")) {
                    $(this).parents("#insiderowsinsertdiv .rowsforutilitymanagement").remove();
                }
            });
        } else {
            alert("All rows can't be deleted");
            return false;
        }
    });


</script>

<script>
    if ($('#hk_avilable').val() == 1) {
        $('.gj_hk_act_div').slideDown();
    } else {
        $('.gj_hk_act_div').slideUp();
    }

    if ($('#fo_avilable').val() == 1) {
        $('.gj_fo_act_div').slideDown();
    } else {
        $('.gj_fo_act_div').slideUp();
    }

    $('body').on('change', '#hk_avilable', function () {
        if ($(this).val() == 1) {
            $('.gj_hk_act_div').slideDown();
        } else {
            $('.gj_hk_act_div').slideUp();
        }
    });

    $('body').on('change', '#fo_avilable', function () {
        if ($(this).val() == 1) {
            $('.gj_fo_act_div').slideDown();
        } else {
            $('.gj_fo_act_div').slideUp();
        }
    });

    $('body').on('change', '.gj_sel_unit_status', function () {
        $('.gj_txtstatus').val($(this).val());
    });

    $('body').on('change', '#unit_profile_id', function () {
        if ($(this).val()) {
            var unit_profile_id = $(this).val();

            var hdnid = 0;
            if ($('.gj_hdnid').val()) {
                hdnid = $('.gj_hdnid').val();
            }

            $.ajax({
                type: 'POST',
                url: '<?php echo EPMS_URL . "unit/ajax_select_profile.php"; ?>',

                data: {unit_profile_id: unit_profile_id, type: 'get_profile_details'},
                dataType: "json",
                success: function (data) {
                    if (data && hdnid == 0) {
                        $('#txtgd').val(data.gd);
                        $('#txtsd').val(data.sd);
                        $('#txtat').val(data.at);
                        $('#txtlt').val(data.lt);
                        $('#txtbedn').val(data.bedn);
                        $('#txtbatn').val(data.batn);
                        $('#txtbaln').val(data.baln);
                        $('#txtstn').val(data.stn);
                        $('#txtssq').val(data.ssq);
                        $('#txtbgyn').val(data.gyn);
                        $('#txtbtyn').val(data.tyn);
                        $('#txtcpn').val(data.cpn);
                        $('#txtwmc').val(data.wmc);
                        $('#txtfrn').val(data.frn);
                        $('#txtovn').val(data.ovn);
                        $('#txtac').val(data.ac);
                        $('#txthp').val(data.hp);
                        $('#txtcp').val(data.cp);
                        $('#txtin').val(data.unit_in);
                        $('#txtsec').val(data.sec);
                        $('#txtct').val(data.ct);
                        $('#txtwyn').val(data.wyn);
                        $('#txtmyn').val(data.myn);
                        $('#txtras').val(data.ras);
                        $('#txtrra').val(data.rra);
                        $('#txtyoutube').val(data.youtubelink);
                        $('#txtrti').val(data.rti);
                        $('#car_parking_no').val(data.car_parking_no);
                        $('#car_parking_desc').val(data.car_parking_desc);
                        $('#txtFsalePrice').val(data.unit_sale_price);
                        $('#txtstatus').val(data.status);
                        $(".gj_summer_desc").summernote("code", data.profile_desc);
                    }
                },
            });
        }
    });
</script>

<style>
    .rowsforutilitymanagementv {
        float: left;
        width: 100%;
    }
</style>
<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function () {
        $('.gj_summer').summernote({
            placeholder: 'Enter Room Code',
            tabsize: 2,
            height: 200
        });

        $('.gj_summer_desc').summernote({
            placeholder: 'Enter Description',
            tabsize: 2,
            height: 200
        });
    });
</script>
