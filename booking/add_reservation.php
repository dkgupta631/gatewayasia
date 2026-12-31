<?php require_once __DIR__ . '/../php_compat.php';
include('../header.php');
if(!isset($_SESSION['objLogin'])){
  header("Location: " . WEB_URL . "logout.php");
  die();
}

$form_url = WEB_URL . "booking/add_reservation.php";

$session = $_SESSION['objLogin'];
require_once dirname(__DIR__) . '/gw_staff_access.php'; 
$user_id = gw_crm_user_id($link); // staff work on their developer's reservations

// Reservation type names differ between older client schemas. Resolve the
// values supported by this database while keeping Sale/Rental as the labels.
$reservation_type_values = array();
$reservation_type_column = mysql_query("SHOW COLUMNS FROM reservation LIKE 'reservation_type'", $link);
if ($reservation_type_column && ($reservation_type_row = mysql_fetch_assoc($reservation_type_column))) {
    preg_match_all("/'([^']*)'/", $reservation_type_row['Type'], $reservation_type_matches);
    if (!empty($reservation_type_matches[1])) {
        $reservation_type_values = $reservation_type_matches[1];
    }
}
$reservation_sale_value = gw_in_array('deal', $reservation_type_values) ? 'deal' : 'sale';
$reservation_rental_value = gw_in_array('rental', $reservation_type_values) ? 'rental' : 'rent';
// Rental Amount is stored only once the reservation.rental_amount column exists.
$gw_res_amount_col = mysql_query("SHOW COLUMNS FROM reservation LIKE 'rental_amount'", $link);
$gw_res_has_amount = $gw_res_amount_col && mysql_num_rows($gw_res_amount_col) > 0;
$rental_amount = '';

$last_resv_no = '';
$last_resv_no_res = mysql_query("SELECT * FROM reservation Order By reserve_id DESC LIMIT 1", $link);
if ($last_resv_no_row = mysql_fetch_array($last_resv_no_res)) {
    $last_resv_no = $last_resv_no_row['reservation_no'];
}

$year = gw_date('Y');
$max_id = "000001";
$max_st = "RES/";
$max_st = $max_st . $year . '-';
$reservation_no = $max_st . $max_id;

if ($last_resv_no) {
    $max = $last_resv_no;
    if (($max)) {
        $max_no = gw_substr($max, 9); 
        $max_y = gw_substr($max, 4, 4);  

        if (gw_eq($max_y , $year)) {
            $increment = (int) $max_no + 1;
            $reservation_no = $max_st . sprintf("%06d", $increment);
        }
    }
}

$edit_mode = false;
// Cancellation is deliberately POST-only so a reason is captured and a
// bookmarked/link-previewed URL can never cancel a reservation.
if (isset($_GET['cancel']) && $_GET['cancel'] == 'true') {
    redirectTo(WEB_URL . "booking/reservation_list.php");
    die();
}
if (isset($_GET['reserve_no']) && isset($_GET['lead_id'])) {
    $reserve_no = $_GET['reserve_no'];
    $lead_id = $_GET['lead_id'];
    $form_url = WEB_URL . "booking/add_reservation.php?reserve_no=" . $reserve_no . "&lead_id=" . $lead_id;

    $sql = "SELECT * FROM reservation WHERE reserve_id = " . mysql_real_escape_string($reserve_no) . " AND lead_id = " . mysql_real_escape_string($lead_id);
    $result = mysql_query($sql, $link);
    if ($row = mysql_fetch_assoc($result)) {
        if (strtolower((string)$row['status']) !== 'active' || gw_rel($row['history_to_date'] , '<',  gw_date('Y-m-d'))) {
            redirectTo(WEB_URL . "booking/reservation_list.php?m=locked");
            die();
        }
        $reservation_no = $row['reservation_no'];
        $txtchecklistname = $row['txtchecklistname'];
        $txtchecklisthistory_company = $row['txtchecklisthistory_company'];
        $historytypes = $row['historytypes'];
        $historydate = $row['historydate'];
        $history_to_date = $row['history_to_date'];
        $complex = $row['complex'];
        $ddlFloorNo = $row['ddlFloorNo'];
        $ddlUnitNo = $row['ddlUnitNo'];
        $reserveType = $row['reservation_type'];
        $remarkhistory = $row['remarkhistory'];
        $rental_amount = isset($row['rental_amount']) && $row['rental_amount'] !== null ? $row['rental_amount'] : '';
        $edit_mode = true;
    }
} elseif (isset($_GET['lead_id'])) {
    $reserve_no = '';
    $lead_id = $_GET['lead_id'];
    $form_url = WEB_URL . "booking/add_reservation.php?lead_id=" . $lead_id;
    $reservation_lead_result=mysql_query('SELECT checklist_name,lead_company_name FROM tbl_call_checklist WHERE call_checklist_id='.(int)$lead_id.' LIMIT 1',$link);
    if($reservation_lead_result && ($reservation_lead=mysql_fetch_assoc($reservation_lead_result))) {
        $txtchecklistname=$reservation_lead['checklist_name'];
        $txtchecklisthistory_company=$reservation_lead['lead_company_name'];
    }

} else {
    die('Lead ID/Reservation ID not Found');
}
$gatewayReservationLookupOnly=true;
require_once __DIR__.'/ajax/fetch_unit.php';
function gateway_reservation_query($sql,$link){$r=mysql_query($sql,$link);if($r===false)throw new RuntimeException(mysql_error($link));return $r;}

if (isset($_POST['submitreservation'])) {
    $gatewayReservationTransaction=false;$gatewayReservationLock=NULL;
    try {
      foreach(array('reserve_no','lead_id') as $id_field) {
        if(isset($_POST[$id_field]) && $_POST[$id_field]!=='' && !ctype_digit((string)$_POST[$id_field]))throw new InvalidArgumentException('Choose a valid lead and reservation.');
      }
      $engine=mysql_fetch_row(gateway_reservation_query('SHOW CREATE TABLE reservation',$link));
      if(!preg_match('/ENGINE=InnoDB\b/i',$engine[1]))throw new RuntimeException('Transactional table upgrade required: reservation');
      if(empty($_POST['reserve_no']) && !empty($_POST['reservation_no'])) {
        $database=mysql_fetch_row(gateway_reservation_query('SELECT DATABASE()',$link));
        $gatewayReservationLock='gateway-reserve-'.gw_substr(hash('sha256',$database[0].'|'.$_POST['reservation_no']),0,40);
        $held=mysql_fetch_row(gateway_reservation_query("SELECT GET_LOCK('".mysql_real_escape_string($gatewayReservationLock,$link)."',5)",$link));
        if((int)$held[0]!==1)throw new RuntimeException('Reservation number lock unavailable');
      }
      gateway_reservation_query('START TRANSACTION',$link);$gatewayReservationTransaction=true;
    $editing_reservation_id = isset($_POST['reserve_no']) ? (int)$_POST['reserve_no'] : 0;
    $stored_reservation = array();
    if (gw_num($editing_reservation_id) > 0) {
        $stored_result = gateway_reservation_query(
            "SELECT * FROM reservation WHERE reserve_id=" . $editing_reservation_id . " AND lead_id=" . (int)$_POST['lead_id'] . " LIMIT 1 FOR UPDATE",
            $link
        );
        $stored_reservation = $stored_result ? mysql_fetch_assoc($stored_result) : array();
    }

    if(gw_num($editing_reservation_id)>0) {
      $converted=gateway_reservation_query('SELECT call_checklist_id FROM tbl_call_checklist WHERE reservation_id='.$editing_reservation_id.' LIMIT 1 FOR UPDATE',$link);
      if(!$stored_reservation || strtolower((string)$stored_reservation['status'])!=='active' || gw_rel($stored_reservation['history_to_date'], '<', gw_date('Y-m-d')) || mysql_num_rows($converted))throw new InvalidArgumentException('Completed, expired or cancelled reservations cannot be edited.');
    }

    // An edit form can omit location values when the logged-in user no longer
    // has that building in their dropdown. Keep the reservation's current
    // location instead of sending an empty string to integer columns.
    foreach (array('complex' => 'complex', 'subdivision' => 'ddlFloorNo', 'unit' => 'ddlUnitNo', 'historystatus' => 'historystatus', 'historydate'=>'historydate', 'history_to_date'=>'history_to_date') as $post_field => $stored_field) {
        if (empty($_POST[$post_field]) && !empty($stored_reservation[$stored_field])) {
            $_POST[$post_field] = $stored_reservation[$stored_field];
        }
    }

    $from_date = isset($_POST['historydate']) ? $_POST['historydate'] : '';
    $to_date = isset($_POST['history_to_date']) ? $_POST['history_to_date'] : '';
    $from_timestamp = gw_strtotime($from_date);
    $to_timestamp = gw_strtotime($to_date);
    if (!$from_timestamp || !$to_timestamp || gw_rel($from_timestamp , '>',  $to_timestamp)) {
        $error_message = 'From Date must be earlier than or the same as To Date.';
    }
    if (gw_trim(isset($_POST['txtchecklisthistory_company']) ? $_POST['txtchecklisthistory_company'] : '') === '') {
        $error_message = 'Company is required.';
    }

    $unit = empty($_POST['unit']) ? "NULL" : "'" . mysql_real_escape_string($_POST['unit']) . "'";
    $reserve_type_input = strtolower(gw_trim(isset($_POST['reserveType']) ? $_POST['reserveType'] : ''));
    if(!gw_in_array($reserve_type_input,array('sale','deal','rental','rent'),true)) throw new InvalidArgumentException('Choose a valid reservation type.');
    if ($reserve_type_input === 'sale' || $reserve_type_input === 'deal') {
        $reserve_type_value = $reservation_sale_value;
    } else {
        $reserve_type_value = $reservation_rental_value;
    }
    $reserve_type_value_escaped = mysql_real_escape_string($reserve_type_value);
    $reservation_history_type=$reserve_type_value===$reservation_sale_value ? 'deal' : 'rental';
    $rental_amount = isset($_POST['rental_amount']) ? gw_trim((string)$_POST['rental_amount']) : '';
    $rental_amount_sql = 'NULL';
    if ($rental_amount !== '') {
        $rental_amount = str_replace(',', '', $rental_amount);
        if (!gw_is_numeric($rental_amount) || (float)$rental_amount < 0) throw new InvalidArgumentException('Rental Amount must be a valid amount.');
        $rental_amount_sql = "'" . sprintf('%.2f', (float)$rental_amount) . "'";
    }
    $rental_amount_set = $gw_res_has_amount ? "rental_amount = " . $rental_amount_sql . ",\n" : '';

    if(!empty($_POST['unit'])) {
        if(!ctype_digit((string)$_POST['unit']) || !ctype_digit((string)$_POST['subdivision'])) throw new InvalidArgumentException('Choose a valid unit and subdivision.');
        $available_units=gateway_reservation_available_units((int)$_POST['subdivision'],$from_date,$to_date,$editing_reservation_id,(int)$_POST['lead_id'],$link,(int)$_POST['unit'],true,$reserve_type_value);
        if(!$available_units) throw new InvalidArgumentException('The selected unit is not available for these reservation dates. Choose another unit.');
        $unit_building=gateway_reservation_query('SELECT building_id FROM tbl_add_unit WHERE uid='.(int)$_POST['unit'],$link);
        $unit_building_row=mysql_fetch_assoc($unit_building);
        if(!$unit_building_row || (int)$unit_building_row['building_id']!==(int)$_POST['complex']) throw new InvalidArgumentException('The unit does not belong to the selected complex.');
    }

    $check_reservation_no_sql = "SELECT * FROM reservation WHERE reservation_no = '" . mysql_real_escape_string($_POST['reservation_no']) . "'";
    if (isset($_POST['reserve_no']) && $_POST['reserve_no'] != '') {
        $check_reservation_no_sql .= " AND reserve_id <> " . (int)$_POST['reserve_no'];
    }
    $check_reservation_no_result = gateway_reservation_query($check_reservation_no_sql, $link);

    if (!empty($error_message)) {
        // The validation message is rendered with the form below.
    } elseif (mysql_num_rows($check_reservation_no_result) > 0) {
        $error_message = "Reservation number already exists. Please use a different number.";
    } else {
        if (isset($_POST['reserve_no']) && $_POST['reserve_no'] != '') {
            $sql = "UPDATE reservation SET 
                txtchecklistname = '" . mysql_real_escape_string($_POST['txtchecklistname']) . "',
                txtchecklisthistory_company = '" . mysql_real_escape_string($_POST['txtchecklisthistory_company']) . "',
                historytypes = '" . mysql_real_escape_string($reservation_history_type) . "',
                historydate = '" . mysql_real_escape_string($_POST['historydate']) . "',
                history_to_date = '" . mysql_real_escape_string($_POST['history_to_date']) . "',
                complex = '" . mysql_real_escape_string($_POST['complex']) . "',
                ddlFloorNo = '" . mysql_real_escape_string($_POST['subdivision']) . "',
                reservation_type = '" . $reserve_type_value_escaped . "',
                ddlUnitNo = $unit,
                " . $rental_amount_set . "
                historystatus = '" . mysql_real_escape_string($_POST['historystatus']) . "',
                remarkhistory = '" . mysql_real_escape_string($_POST['remarkhistory']) . "',
                status = 'active'
                WHERE reserve_id = " . mysql_real_escape_string($_POST['reserve_no']) . "
                AND lead_id = " . mysql_real_escape_string($_POST['lead_id']) . "
                AND status = 'active'
                AND history_to_date >= CURDATE()";
            if (gateway_reservation_query($sql, $link)) {
                if (mysql_affected_rows($link) === 1 || preg_match('/Rows matched:\s*1\b/',mysql_info($link))) {
                    gateway_reservation_query('COMMIT',$link);$gatewayReservationTransaction=false;
                    if($gatewayReservationLock!==NULL)mysql_query("SELECT RELEASE_LOCK('".mysql_real_escape_string($gatewayReservationLock,$link)."')",$link);$gatewayReservationLock=NULL;
                    redirectTo(WEB_URL . "booking/reservation_list.php?m=up");
                    die();
                }
                $error_message = 'This reservation has expired or is no longer active, so it cannot be edited.';
            } else {
                $error_message = 'Unable to update reservation: ' . mysql_error($link);
            }
        } else {
            $current_datetime = gw_date('Y-m-d H:i:s');
            switch ($reserve_type_input) {
                case 'hotel':
                    $reservation_no .= 'H';
                    break;
                case 'sale':
                case 'deal':
                    $reservation_no .= 'S';
                    break;
                case 'rental':
                case 'rent':
                    $reservation_no .= 'R';
                    break;
            }


            $missing_fields = [];
            if (empty($_POST['reservation_no'])) $missing_fields[] = 'reservation_no';
            if (empty($session['user_id'])) $missing_fields[] = 'user_id';
            if (empty($_POST['txtchecklistname'])) $missing_fields[] = 'txtchecklistname';
            if (empty($_POST['txtchecklisthistory_company'])) $missing_fields[] = 'txtchecklisthistory_company';
            if (empty($_POST['historydate'])) $missing_fields[] = 'historydate';
            if (empty($_POST['history_to_date'])) $missing_fields[] = 'history_to_date';
            if (empty($_POST['complex'])) $missing_fields[] = 'complex';
            if (empty($_POST['subdivision'])) $missing_fields[] = 'subdivision';
            if (empty($_POST['unit'])) $missing_fields[] = 'unit';
            if (empty($_POST['historystatus'])) $missing_fields[] = 'historystatus';
            if (empty($_POST['reserveType'])) $missing_fields[] = 'reserveType';
            if (empty($_POST['lead_id'])) $missing_fields[] = 'lead_id';

            if (empty($missing_fields)) {

                $reservation_no = mysql_real_escape_string($_POST['reservation_no']);
                $user_id = (int)gw_crm_user_id($link);
                $txtchecklistname = mysql_real_escape_string($_POST['txtchecklistname']);
                $txtchecklisthistory_company = mysql_real_escape_string($_POST['txtchecklisthistory_company']);
                $historytypes = mysql_real_escape_string($reservation_history_type);
                $historydate = mysql_real_escape_string($_POST['historydate']);
                $history_to_date = mysql_real_escape_string($_POST['history_to_date']);
                $complex = mysql_real_escape_string($_POST['complex']);
                $subdivision = mysql_real_escape_string($_POST['subdivision']);
                $unit = empty($_POST['unit']) ? "NULL" : mysql_real_escape_string($_POST['unit']);
                $historystatus = mysql_real_escape_string($_POST['historystatus']);
                $reserveType = $reserve_type_value_escaped;
                $lead_id = mysql_real_escape_string($_POST['lead_id']);
                $status = 'active';
                $added_on = mysql_real_escape_string($current_datetime);
                $remarkhistory = isset($_POST['remarkhistory']) ? mysql_real_escape_string($_POST['remarkhistory']) : '';

                $sql = "INSERT INTO reservation (
                            reservation_no, 
                            user_id, 
                            txtchecklistname, 
                            txtchecklisthistory_company, 
                            historytypes, 
                            historydate, 
                            history_to_date, 
                            complex, 
                            ddlFloorNo, 
                            ddlUnitNo, 
                            historystatus,
                            reservation_type,
                            ".($gw_res_has_amount ? "rental_amount," : "")."
                            remarkhistory,
                            lead_id,
                            status,
                            added_on
                        ) VALUES (
                            '$reservation_no',
                            '$user_id',
                            '$txtchecklistname',
                            '$txtchecklisthistory_company',
                            '$historytypes',
                            '$historydate',
                            '$history_to_date',
                            '$complex',
                            '$subdivision',
                            $unit,
                            '$historystatus',
                            '$reserveType',
                            ".($gw_res_has_amount ? $rental_amount_sql."," : "")."
                            '$remarkhistory',
                            '$lead_id',
                            '$status',
                            '$added_on')";


                if (gateway_reservation_query($sql, $link)) {
                    gateway_reservation_query('COMMIT',$link);$gatewayReservationTransaction=false;
                    if($gatewayReservationLock!==NULL)mysql_query("SELECT RELEASE_LOCK('".mysql_real_escape_string($gatewayReservationLock,$link)."')",$link);$gatewayReservationLock=NULL;
                    redirectTo(WEB_URL . "booking/reservation_list.php?m=add");
                    die();
                }
                $error_message = 'Unable to create reservation: '.mysql_error($link);
            } else {

                echo "Error: The following fields are missing or empty: " . gw_implode(', ', $missing_fields) . ".";
            }
        }
    }
    if($gatewayReservationTransaction){gateway_reservation_query('ROLLBACK',$link);$gatewayReservationTransaction=false;}
    } catch(Exception $e) {
      if($gatewayReservationTransaction)mysql_query('ROLLBACK',$link);
      error_log('Gateway reservation save failed: user='.(int)$user_id.' reservation='.(isset($_POST['reserve_no']) ? (int)$_POST['reserve_no'] : 0).' error='.$e->getMessage());
      $error_message=$e instanceof InvalidArgumentException ? $e->getMessage() : 'Unable to save the reservation. Please try again or contact support.';
    }
    if($gatewayReservationLock!==NULL)mysql_query("SELECT RELEASE_LOCK('".mysql_real_escape_string($gatewayReservationLock,$link)."')",$link);
}
?>


<section class="content-header">
  <?php if(isset($_GET['cc_id'])){ ?>
    <h1>Edit Reservation</h1>
  <?php } else { ?>
    <h1>Add Reservation</h1>
  <?php } ?>

  <ol class="breadcrumb">
    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i>Dashboard</a></li>

    <?php if(isset($_GET['cc_id'])){ ?>
      <li class="active">Edit Reservation</li>
    <?php } else { ?>
      <li class="active">Add Reservation</li>
    <?php } ?>
    
  </ol>
  <div class="topbackplusadd"> <a class="btn btn-primary" title="" data-toggle="tooltip" href="javascript:window.history.go(-1);" data-original-title="Back"><i class="fa fa-reply"></i></a> </div>
</section>

<section class="content">
<!-- Full Width boxes (Stat box) -->
<div class="row">

  <div class="col-md-12">
  
    
    <div class="box box-info input-main">
      <div class="box-header">
      </div>
      <form onSubmit="return validateMe();" id="checklistform" action="<?php echo $form_url; ?>" method="post" enctype="multipart/form-data">
<input type="hidden" name="reserve_no" value="<?php echo isset($reserve_no) ? $reserve_no : ''; ?>">
    <input type="hidden" name="lead_id" value="<?php echo isset($lead_id) ? $lead_id : ''; ?>">
        <div class="box-body">
          <span style="color: red;">
            <?php echo $msg; ?>
          </span>
          <?php if (!empty($error_message)) { ?><div class="alert alert-danger"><?php echo gw_htmlspecialchars($error_message); ?></div><?php } ?>
          <span style="color: red;" id="reservation_error"></span>
          <div id="errobookingmessage">
          </div>

          <!-- <div class="form-group">
              <label for="customer">Customer :</label>
              
              <select  name="customer" id="customer">
                <option value="">Select Customer</option>
                <?php $cust_qry = mysql_query("SELECT * FROM customer",$link);
                while ($row_cust = mysql_fetch_array($cust_qry)) { ?>
                  <option value="<?php echo $row_cust['cust_id'] ?>"><?php echo $row_cust['cust_name']; ?></option>
                <?php  } ?>
                <option value="add">Enter New Customer</option>
              </select>
          </div> -->              


                            <div class="form-group">
                                <label for="reservation_no"><span style="color:red;"></span>Reservation No :</label>
                                  <input class="form-control" readonly type="text" id="reservation_no" name="reservation_no" value="<?php echo $reservation_no; ?>">
                              
                             </div> 

                             <div class="form-group">
                                <label for="txtchecklistname"><span style="color:red;">*</span>Name :</label>
                                  <input class="form-control" <?php if(isset($_GET['edit'])){ echo 'readonly'; } ?> type="text" name="txtchecklistname" value="<?php echo $txtchecklistname; ?>">
                              
                             </div> 

                             <div class="form-group">
                                <label for="txtchecklisthistory_company"><span style="color:red;">*</span>Company :</label>
                                  <input class="form-control" type="text" name="txtchecklisthistory_company" value="<?php echo $txtchecklisthistory_company; ?>" required>
                              
                             </div> 
                          
                           
                               
                              <div class="form-group">
                                <label for="historydate"><span style="color:red;">*</span>From Date :</label>
                                  <input id="historydate" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> class="form-control" type="date" name="historydate" value="<?php echo $historydate; ?>" required>
                              
                              </div> 

                              <div class="form-group">
                                <label for="history_to_date"><span style="color:red;">*</span>To Date :</label>
                                  <input id="history_to_date" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> class="form-control" type="date" name="history_to_date" value="<?php echo $history_to_date; ?>" required>                              
                              </div> 
                         
                          
                           
                        
                             
                            <div class="form-group">
    <input type="hidden" id="selected_complex" value="<?php echo $complex; ?>">
    <label for="complex">Complex:</label>
<select name="complex" id="complex" class="form-control">
    <option value="">--Select--</option>
    <?php 
        
        $assign_complex =  mysql_query("
    SELECT assign_complex
    FROM tbl_add_admin where  aid= '".$_SESSION['objLogin']['user_id']."' ",
    $link
);
        $assign_row = mysql_fetch_array($assign_complex);
        if ($assign_row) {
            $building_ids = $assign_row['assign_complex'];

             $buildings = mysql_query("SELECT b.bldid, b.name FROM tbl_add_building_info AS b 
                                       WHERE b.bldid IN ($building_ids) 
                                       ORDER BY b.bldid ASC");
            
            

            while ($building = mysql_fetch_array($buildings)) { ?>
                <option value="<?php echo $building['bldid']; ?>" <?php if ((string)$building['bldid'] === (string)$complex) { echo 'selected'; } ?>>
                    <?php echo $building['name']; ?>
                </option>
            <?php } 
        } else {
            echo '<option value="">No buildings available</option>';
        }
        ?>
</select>

</div>

<div class="form-group">
    <input type="hidden" id="selected_subdivision" value="<?php echo $ddlFloorNo; ?>">
    <label for="subdivision"><span style="color:red;">*</span>Subdivision:</label>
    <select name="subdivision" id="subdivision" class="form-control" required="required">
        <option value="">--Select--</option>
    </select>
</div>

                                <div class="form-group"> 
                                <label for="reserveType"><span style="color:red;">*</span>Reserve Type :</label>
                                  <select name="reserveType" id="reserveType" class="form-control">
                                      <option value="<?php echo $reservation_sale_value; ?>" <?php if($row['reservation_type'] == 'sale' || $row['reservation_type'] == 'deal') {echo 'selected';} ?>>Sale</option>
                                      <option value="<?php echo $reservation_rental_value; ?>" <?php if($row['reservation_type'] == 'rental' || $row['reservation_type'] == 'rent') {echo 'selected';} ?>>Rental</option>
                                      </select>
                             
                             </div>

<div class="form-group">
    <input type="hidden" id="selected_unit" value="<?php echo $ddlUnitNo; ?>">
    <label for="unit"><span style="color:red;">*</span>Unit:</label>
    <select name="unit" id="unit" class="form-control" required="required">
        <option value="">--Select--</option>
    </select>
</div>

                                
                                <div class="form-group"> 
                                <label for="txtFBuilding"><span style="color:red;">*</span>Status :</label>
                                  <select name="historystatus" <?php if(isset($_GET['edit'])){ echo 'disabled'; } ?> class="form-control">
                                    

                                      <?php
                                      $fromDate = DateTime::createFromFormat('d-m-Y', $historydate);
$toDate = DateTime::createFromFormat('d-m-Y', $history_to_date);

$today = new DateTime();

$status = 'Available';

if (gw_rel($today , '>=',  $fromDate) && gw_rel($today , '<=',  $toDate)) {
    $status = 'Tenanted';
}

?>
<option value="reserved">
    <?php echo $status; ?>
</option>
                                  </select>
                              </div>
                              <div class="form-group" id="rentalAmountGroup">
                                <label for="rental_amount">Rental Amount :</label>
                                  <input class="form-control" type="number" step="0.01" min="0" id="rental_amount" name="rental_amount" placeholder="0.00" value="<?php echo gw_htmlspecialchars((string)$rental_amount, ENT_QUOTES, 'UTF-8'); ?>">
                              </div>

                              <div class="form-group">
                                <label for="txtFBuilding">Remarks :</label>
                                  <textarea class="leadtrhet form-control" <?php if(isset($_GET['edit'])){ echo 'readonly'; } ?> name="remarkhistory" rows="6" style="width:100%; min-height:160px;"><?php echo $remarkhistory; ?></textarea>
                              </div>

                       
                               <!----Stage starts-->
                      
                               <input type="hidden" name="leadhisid" id="leadhisid" value="<?php echo $leadhisid;  ?>">

                               <input type="hidden" name="deal_rental" id="deal_rental_adrd" value="<?php echo $historytypes;  ?>">

                 

        <div class="form-group buttonrightclass">
          <?php if(isset($_GET['reserve_no'])){ ?>
            <input type="submit" name="submitreservation" class=" btn-primary ouis ppp" value="Update"/>
          <?php } else { ?>
            <input type="submit" name="submitreservation" id="submit_btn" class=" btn-primary ouis ppp" value="Add"/>
          <?php } ?>
        </div>
    
       </div>
    
        
      </form>
      <!-- /.box-body -->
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
// For Adding and Deleting New Row start -----------------------------------------------------------
$(document).ready(function()
{  

 

     $('body').on('change', '#txtagent', function(event){

              var agentid=$(this).val();
            
            //$(this).find('[name=submitaddhistory]').attr('disabled','');
           
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/getagencyrepresent.php"; ?>',
          
          data: {agentid:agentid},
          success: function(data){
            $('#txtagentrep').html(data);
          },
         
        });




        });
        


}); 
// For Adding and Deleting New Row close ----------------------------------------------------------->

  $(function() {
    if($('.historytime').length && $.fn.timepicker) { $('.historytime').timepicker(); }
  });
  $('#historydate5').val('<?= gw_date('Y-m-d') ?>');


 
</script>

<script type="text/javascript">
$(document).ready(function() {

    function populateSubdivisions(complexId, selectedSubdivisionId, selectedUnitId) {
        if (complexId) {
            $.ajax({
                url: 'ajax/fetch_subdivision.php',
                method: 'POST',
                data: { complex_id: complexId },
                dataType: 'json',
                success: function(response) {
                    console.log('Subdivision Response:', response); 

                    $('#subdivision').empty();
                    $('#subdivision').append('<option value="">--Select--</option>');

                    $.each(response, function(index, value) {
                        $('#subdivision').append('<option value="'+value.id+'">'+value.name+'</option>');
                    });

                    if (selectedSubdivisionId) {
                        $('#subdivision').val(selectedSubdivisionId);
                        console.log('Subdivision pre-selected:', selectedSubdivisionId);

                        populateUnits(selectedSubdivisionId, selectedUnitId);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching subdivisions:', error);
                    alert('Error fetching subdivisions: ' + error);
                }
            });
        } else {
            $('#subdivision').html('<option value="">--Select--</option>');
            $('#unit').html('<option value="">--Select--</option>');
        }
    }

    var unitRequest=null, unitLoading=false;
    function populateUnits(subdivisionId, selectedUnitId) {
        if (subdivisionId) {
            if(unitRequest) unitRequest.abort();
            if(!$('#historydate').val() || !$('#history_to_date').val()) { unitLoading=false; $('#unit').prop('disabled',false).empty().append($('<option>').val('').text('Select From Date and To Date first')); return; }
            unitLoading=true;
            $('#unit').empty().prop('disabled',true).append($('<option>').val('').text('Loading available units...'));
            unitRequest=$.ajax({
                url: 'ajax/fetch_unit.php',
                method: 'POST',
                data: { subdivision_id: subdivisionId, from_date:$('#historydate').val(), to_date:$('#history_to_date').val(), reserve_no:$('[name=reserve_no]').val(), lead_id:$('[name=lead_id]').val(), reserve_type:$('[name=reserveType]').val() },
                dataType: 'json',
                success: function(response) {

                    $('#unit').empty();
                    $('#unit').append('<option value="">--Select--</option>');

                    $.each(response, function(index, value) {
                        $('#unit').append($('<option>').val(value.id).text(value.name));
                    });

                    if (selectedUnitId) {
                        $('#unit').val(selectedUnitId);
                    }
                },
                error: function(xhr, status, error) {
                    if(status!=='abort') $('#unit').empty().append($('<option>').val('').text('Unable to load available units'));
                },
                complete: function(xhr,status) {
                    if(status!=='abort') { unitLoading=false; $('#unit').prop('disabled',false); }
                }
            });
        } else {
            if(unitRequest) unitRequest.abort();
            unitLoading=false; $('#unit').prop('disabled',false).html('<option value="">--Select--</option>');
        }
    }

    var selectedComplex = $('#selected_complex').val();
    var selectedSubdivision = $('#selected_subdivision').val();
    var selectedUnit = $('#selected_unit').val();

    if (selectedComplex) {
        populateSubdivisions(selectedComplex, selectedSubdivision, selectedUnit);
    }

    $('#complex').change(function() {
        var complexId = $(this).val();
        console.log('Complex changed:', complexId); 
        if(unitRequest) unitRequest.abort();
        $('#unit').empty().append($('<option>').val('').text('--Select--'));
        populateSubdivisions(complexId, null, null); 
    });

    $('#subdivision').change(function() {
        var subdivisionId = $(this).val();
        console.log('Subdivision changed:', subdivisionId); 
        populateUnits(subdivisionId, null); 
    });

    function syncReservationDates() {
        var fromDate = $('#historydate').val();
        $('#history_to_date').attr('min', fromDate || '');
    }

    syncReservationDates();
    $('#historydate').on('change', function() {
        syncReservationDates();
        if ($('#history_to_date').val() && $('#history_to_date').val() < $(this).val()) {
            $('#history_to_date').val($(this).val());
        }
    });

    $('#historydate,#history_to_date,[name=reserveType]').on('change',function(){populateUnits($('#subdivision').val(),$('#unit').val());});

    $('#checklistform').on('submit', function(event) {
        if(unitLoading) { event.preventDefault(); alert('Please wait for available units to load.'); return; }
        var fromDate = $('#historydate').val();
        var toDate = $('#history_to_date').val();
        if (fromDate && toDate && fromDate > toDate) {
            event.preventDefault();
            alert('From Date must be earlier than or the same as To Date.');
        }
    });
});
</script>


<?php include('../footer.php'); ?>


