<?php
require_once __DIR__.'/../invoice/exchange_rate_helpers.php'; 
ob_start();
session_start();
include('../header.php');
include('../utility/common.php');
require_once __DIR__.'/grouped_invoice_helpers.php';
require_once __DIR__.'/../contract_template/contract_template_helpers.php';
include(ROOT_PATH.'/language/'.$lang_code_global.'/lang_add_rented.php');
if(!isset($_SESSION['objLogin'])){
	header("Location: " . WEB_URL . "logout.php");
	die();
}

if(isset($_POST['submitcontract'], $_POST['contract_place'])) {
    $contract_place_length = is_scalar($_POST['contract_place']) ? preg_match_all('/./us', (string)$_POST['contract_place'], $contract_place_characters) : false;
    if($contract_place_length === false || $contract_place_length > 30) {
        http_response_code(422);
        echo '<div class="alert alert-danger">Contract place must contain no more than 30 characters. Please shorten it and try again.</div>';
        unset($_POST['submitcontract']);
    }
}


$resolve_biller_profile_name = function($biller_profile_id, $link) {
    $biller_profile_id = (int)$biller_profile_id;
    if($biller_profile_id <= 0) {
        return '';
    }

    $result = mysql_query("SELECT company_name, full_name FROM biller_profiles WHERE biller_profile_id='" . $biller_profile_id . "' LIMIT 1", $link);
    if($result && ($row = mysql_fetch_array($result))) {
        $name = trim($row['company_name'] ?: $row['full_name']);
        if($name !== '') {
            return $name;
        }
    }

    return '';
};

$resolve_unit_owner_biller_name = function($orows, $link) {
    $name = '';
    $biller_profile_id = 0;

    if(isset($orows['owner_biller_profile_id']) && (int)$orows['owner_biller_profile_id'] > 0) {
        $biller_profile_id = (int)$orows['owner_biller_profile_id'];
    } elseif(isset($orows['biller_profile_id']) && (int)$orows['biller_profile_id'] > 0) {
        $biller_profile_id = (int)$orows['biller_profile_id'];
    }

    if($biller_profile_id <= 0 && isset($orows['owner_profile_id']) && (int)$orows['owner_profile_id'] > 0) {
        $biller_profile_id = (int)$orows['owner_profile_id'];
    }

    $owner_id_candidates = [];
    $owner_id_candidates[] = isset($orows['unit_owner_id']) ? (int)$orows['unit_owner_id'] : 0;
    $owner_id_candidates[] = isset($orows['ownid']) ? (int)$orows['ownid'] : 0;
    $owner_id_candidates[] = isset($orows['owner_id']) ? (int)$orows['owner_id'] : 0;
    $owner_id_candidates[] = isset($orows['lead_owner_id']) ? (int)$orows['lead_owner_id'] : 0;
    $owner_id_candidates[] = isset($orows['owner']) ? (int)$orows['owner'] : 0;
    $resolved_owner_id = 0;
    foreach($owner_id_candidates as $candidate_owner_id) {
        if((int)$candidate_owner_id > 0) {
            $resolved_owner_id = (int)$candidate_owner_id;
            break;
        }
    }

    $name = $resolve_biller_profile_name($biller_profile_id, $link);

    if($name === '' && $resolved_owner_id > 0) {
        $owner_result = mysql_query(
            "SELECT owner_biller_profile_id, o_name FROM tbl_add_owner WHERE ownid='" . $resolved_owner_id . "' LIMIT 1",
            $link
        );

        if($owner_result && ($owner_row = mysql_fetch_array($owner_result))) {
            if($name === '') {
                $name = trim($owner_row['o_name']);
            }

            if(isset($owner_row['owner_biller_profile_id']) && (int)$owner_row['owner_biller_profile_id'] > 0 && $biller_profile_id <= 0) {
                $biller_profile_id = (int)$owner_row['owner_biller_profile_id'];
                $name = $resolve_biller_profile_name($biller_profile_id, $link);
            }
        }
    }

    if($name === '' && !empty($orows['ownername'])) {
        $developer_profile_name = $resolve_biller_profile_name((int)$orows['ownername'], $link);
        if($developer_profile_name !== '') {
            $name = $developer_profile_name;
        } elseif($name === '') {
            $resultdeveloper = mysql_query("SELECT name FROM tbl_add_admin WHERE aid='" . (int)$orows['ownername'] . "' LIMIT 1", $link);
            if($resultdeveloper && ($rowdev_owner = mysql_fetch_array($resultdeveloper))) {
                $name = trim($rowdev_owner['name']);
            }
        }
    }

    return $name !== '' ? $name : '-';
};

$image_emp = WEB_URL . 'img/no_image.jpg';

$contract_created_by = 0;
$contract_created_user_type = 0;

$session = $_SESSION['objLogin'];
$user_id = $session['user_id'];

if(isset($_SESSION['objLogin']['user_id']) && $_SESSION['objLogin']['user_id']) {
  $contract_created_by = $_SESSION['objLogin']['user_id'];
}

if(isset($_SESSION['login_type']) && $_SESSION['login_type']) {
  $contract_created_user_type = $_SESSION['login_type'];
}

// $pay_med = array('ABA Account','Direct Deposit','Telegraphic Transfer','Cash','Check','Bank transfer','Cash refund','Check refund','Deposit refund','City ledge','System transfer','Deposit transfer','Fund transfer','Visa','Master card','American Express','China union','Union pay','Credit card refund');

$pay_med='<option value=""> Select Payment Method</option>';
$con_pm_result = mysql_query("SELECT * FROM payment_modes WHERE is_active=1 order by pay_mode_id ASC ",$link);
while($con_pm_row = mysql_fetch_array($con_pm_result)){
	$pay_med.='<option value="'.$con_pm_row['mode_name'].'"> '.$con_pm_row['mode_name'].' </option>';
}

$cnty='<option value="0"> Select </option>';
$con_cty_result = mysql_query("SELECT * FROM country",$link);
while($con_cty_row = mysql_fetch_array($con_cty_result)){
	if($con_cty_row['id'] == 36) {
		$cnty.='<option selected value="'.$con_cty_row['id'].'"> '.$con_cty_row['name'].' </option>';
	} else {
		$cnty.='<option value="'.$con_cty_row['id'].'"> '.$con_cty_row['name'].' </option>';
	}
}

$accs_qry = mysql_query("SELECT * FROM privileges p join modules m on m.module_id = p.module where p.user_type= '" . (int)$_SESSION['login_type'] . "' AND m.module_name = 'Contract'",$link);
if($_SESSION['login_type'] != 5) {
  if($accs_row = mysql_fetch_array($accs_qry)){
    // print_r($accs_row);die();
    if($accs_row['add'] == 1) {      
    } else {
      header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      exit;
    }
  } else {
    header("Location: " . WEB_URL . "dashboard.php?ad=acd");
      exit;
  }
}

$gatewayCreatorRole = (int)$_SESSION['login_type'];
$gatewayCreateUnitScope = (($gatewayCreatorRole === 1 && empty($_SESSION['building_ids']))
    || ($gatewayCreatorRole > 5 && empty($_SESSION['building_id']))) ? '1=0' : get_complex_query('b');

$gatewayCreateContractType = function($lead) {
    $history_type = isset($lead['history_type']) ? strtolower(trim((string)$lead['history_type'])) : '';
    $deal_type = isset($lead['deal_type']) ? strtolower(trim((string)$lead['deal_type'])) : '';
    return in_array($deal_type, array('rental', 'rent', 'deal', 'sale', 'scon'), true) ? $deal_type : $history_type;
};

$gatewayCreateBooking = function($booking_id, $lock = false) use ($link) {
    $result = mysql_query("SELECT a.history_unit,a.history_type,b.deal_type
        FROM tbl_checklist_history a LEFT JOIN tbl_call_checklist b ON b.call_checklist_id=a.checklist_forin_id
        WHERE a.checlist_his_id=".(int)$booking_id." LIMIT 1".($lock ? ' FOR UPDATE' : ''), $link);
    if (!$result) gateway_invoice_db_failure($link);
    return mysql_fetch_assoc($result);
};

$gatewayCreateBillerError = function($error) {
    if ($error instanceof InvalidArgumentException) {
        http_response_code(422);
        exit('<div class="alert alert-danger" role="alert">'.htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8').'</div>');
    }
    error_log($error->getMessage());
    http_response_code(500);
    exit('<div class="alert alert-danger" role="alert">The contract biller profile could not be verified or saved. Please try again.</div>');
};

$reserved = 2;
if(isset($_GET['reserved'])) {
	$reserved = 1;
}

if(isset($_POST['submitcontract'])){
    $booking_id = isset($_POST['booking_id'])
        ? filter_var($_POST['booking_id'], FILTER_VALIDATE_INT, array('options'=>array('min_range'=>1))) : false;
    $gatewayCreateUnit = null;
    $gatewayCreateBillerChoice = 0;
    $unit_biller = false;
    try {
        if (!$booking_id || (!isset($_GET['id']) || $booking_id !== (int)$_GET['id'])) {
            throw new InvalidArgumentException('Reload the booking before creating the contract.');
        }
        $booking = $gatewayCreateBooking($booking_id);
        if (!$booking) throw new InvalidArgumentException('This booking is no longer available.');

        $contract_type_raw = $gatewayCreateContractType($booking);
        $unit_id = (int)$booking['history_unit'];
        if (!empty($_POST['con_unit']) && (int)$_POST['con_unit'] !== $unit_id) {
            throw new InvalidArgumentException('Update the booking unit before creating the contract.');
        }
        $_POST['entity_id'] = $unit_id;
        $_POST['checlist_his_id'] = $booking_id;
        $posted_choice = isset($_POST['contract_unit_biller']) ? $_POST['contract_unit_biller'] : '';
        if ($posted_choice !== '') {
            $gatewayCreateBillerChoice = filter_var($posted_choice, FILTER_VALIDATE_INT, array('options'=>array('min_range'=>1)));
            $posted_biller_unit = isset($_POST['contract_biller_unit'])
                ? filter_var($_POST['contract_biller_unit'], FILTER_VALIDATE_INT) : false;
            if (!$gatewayCreateBillerChoice || !$unit_id || $posted_biller_unit !== $unit_id) {
                throw new InvalidArgumentException('Select a biller profile for the current booking unit.');
            }
        }
        if ($unit_id) {
            $gatewayCreateUnit = gateway_contract_billing_unit($unit_id, $link, $gatewayCreateUnitScope);
            if (!$gatewayCreateUnit) throw new InvalidArgumentException('The booking unit is outside your complex scope.');
            $state = gateway_contract_unit_biller_state($unit_id, $contract_type_raw, $link, $gatewayCreateBillerChoice);
            $unit_biller = $state['biller'];
        }
    } catch (Exception $error) {
        $gatewayCreateBillerError($error);
    }
	$is_rental_contract_post = in_array($contract_type_raw, array('rental', 'rent'));
	$is_scon_contract_post = in_array($contract_type_raw, array('deal', 'sale', 'scon'));
	$is_auto_invoice_contract_post = in_array($contract_type_raw, array('rental', 'rent', 'owner'));
	$auto_invoice_enabled = !isset($_POST['enable_auto_invoice']) || (string)$_POST['enable_auto_invoice'] === '1';
    try {
        $template = gateway_contract_template_selection(isset($_POST['template']) ? $_POST['template'] : '', $contract_type_raw, 0, $link);
    } catch (InvalidArgumentException $exception) {
        http_response_code(422);
        exit(htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8'));
    }


	// Invoice line values are user-editable. Never pass an empty, formatted, or
	// JavaScript-derived value directly to DECIMAL columns such as rate.
	$normalize_invoice_decimal = function($value) {
		$value = trim(str_replace(array(',', '$'), '', (string)$value));
		return is_numeric($value) ? number_format((float)$value, 2, '.', '') : '0.00';
	};
	if(isset($_POST['rate']) && is_array($_POST['rate'])) {
		foreach($_POST['rate'] as $index => $rate) {
			$_POST['rate'][$index] = $normalize_invoice_decimal($rate);
		}
	}
	if(isset($_POST['units']) && is_array($_POST['units'])) {
		foreach($_POST['units'] as $index => $units) {
			$_POST['units'][$index] = $normalize_invoice_decimal($units);
		}
	}
	if(isset($_POST['total']) && is_array($_POST['total'])) {
		foreach($_POST['total'] as $index => $total) {
			$units = isset($_POST['units'][$index]) ? (float)$_POST['units'][$index] : 0;
			$rate = isset($_POST['rate'][$index]) ? (float)$_POST['rate'][$index] : 0;
			$_POST['total'][$index] = number_format($units * $rate, 2, '.', '');
		}
	}

	// Validate invoice dates before creating the contract or any related records.
	// The contract_invoice.invoice_date column does not accept an empty value.
	if($is_auto_invoice_contract_post) {
		$posted_invoice_dates = isset($_POST['invoice_date']) && is_array($_POST['invoice_date'])
			? $_POST['invoice_date']
			: array();
		$invalid_invoice_date = false;

		if(count($posted_invoice_dates) === 0) {
			$invalid_invoice_date = true;
		} else {
			foreach($posted_invoice_dates as $invoice_row_index => $posted_invoice_date) {
				$_POST['yes_no'][$invoice_row_index] = $auto_invoice_enabled && (!isset($_POST['yes_no'][$invoice_row_index]) || $_POST['yes_no'][$invoice_row_index] === 'Yes') ? 'Yes' : 'No';
				$posted_invoice_date = trim((string)$posted_invoice_date);
				$invoice_date_obj = DateTime::createFromFormat('!Y-m-d', $posted_invoice_date);
				if($posted_invoice_date === '' || !$invoice_date_obj || $invoice_date_obj->format('Y-m-d') !== $posted_invoice_date) {
					$invalid_invoice_date = true;
					break;
				}
				foreach (array('invoice_due_date','item_date') as $date_field) {
					$date_value = isset($_POST[$date_field][$invoice_row_index]) ? trim((string)$_POST[$date_field][$invoice_row_index]) : '';
					if ($date_value === '') { $date_value = $posted_invoice_date; }
					$date_value_obj = DateTime::createFromFormat('!Y-m-d', $date_value);
					if (!$date_value_obj || $date_value_obj->format('Y-m-d') !== $date_value) { $invalid_invoice_date = true; break; }
					$_POST[$date_field][$invoice_row_index] = $date_value;
				}
				if ($invalid_invoice_date) { break; }
			}
		}

		if($invalid_invoice_date) {
			$booking_id_for_redirect = isset($_POST['checlist_his_id']) && $_POST['checlist_his_id'] !== ''
				? $_POST['checlist_his_id']
				: (isset($_POST['booking_id']) ? $_POST['booking_id'] : '');
			$validation_url = WEB_URL . 'contract/generate_contract.php?id=' . urlencode($booking_id_for_redirect) . '&error=invoice_date';
			header('Location: ' . $validation_url);
			exit;
		}
        if (!$unit_biller && in_array('Yes', $_POST['yes_no'], true)) {
            $gatewayCreateBillerError(new InvalidArgumentException('Assign the unit Owner or Tenant Biller Profile before enabling automatic invoices.'));
        }
	}

	if(isset($_POST['booking_id']) && $_POST['booking_id'] != null){
		
		$userid = 0;

		if(isset($_POST['owner_id_new']) && $_POST['owner_id_new']) { } else {
			$_POST['owner_id_new'] = 0;
		}

		if(isset($_POST['contract_notification']) && $_POST['contract_notification']) { } else {
			$_POST['contract_notification'] = 0;
		}
			
		//upload attachments
		if(isset($_FILES['witness_document'])){
			$file	=	$_FILES['witness_document'];
			$witness_document	=	upload_file($file, '../uploads/contract/');
			
		}
		
		if(isset($_FILES['contract_document'])){
			$file2	=	$_FILES['contract_document'];
			$contract_document	=	upload_file($file2, '../uploads/contract/');
		}

        // Resolve the shared yearly sequence independently of reference prefix and child suffix.
        $query = mysql_query("SELECT * from prefix_settings a where a.menu_name= 'contracts' AND a.uid= '".(int)$user_id."'",$link);
        if(!$query)throw new RuntimeException('Unable to load contract numbering settings.');
        $p_data = mysql_fetch_array($query);
        $year = date('Y');
        $max_st = ($p_data ? $p_data['prefix'] : 'CON').'/'.$year.'-';
        $increment = max(1,$p_data ? (int)$p_data['scode'] : 1);
        $sequence_width=max(3,$p_data ? strlen((string)$p_data['scode']) : 3);
        $reference_rows=mysql_query("SELECT contreact_ref_no FROM tbl_contract WHERE contreact_ref_no LIKE '%/".$year."-%'",$link);
        if(!$reference_rows)throw new RuntimeException('Unable to load contract reference sequence.');
        while($reference_row=mysql_fetch_assoc($reference_rows)){
            if(preg_match('~^[^/]+/([0-9]{4})-([0-9]+)(?:-[0-9]+)?$~D',trim($reference_row['contreact_ref_no']),$reference_parts)
                && $reference_parts[1]===$year){
                $increment=max($increment,(int)$reference_parts[2]+1);
            }
        }
        do{
            $new_con_id=$max_st.str_pad((string)$increment,$sequence_width,'0',STR_PAD_LEFT);
            $chk_con_id_res=mysql_query("SELECT contract_id FROM tbl_contract WHERE contreact_ref_no='".mysql_real_escape_string($new_con_id,$link)."' LIMIT 1",$link);
            if(!$chk_con_id_res)throw new RuntimeException('Unable to verify contract reference uniqueness.');
            $reference_exists=mysql_num_rows($chk_con_id_res)>0;
            if($reference_exists)++$increment;
        }while($reference_exists);
	    
	      
	            //submit contract 
	    
	    
	        $meter_no = isset($_POST['meter_no']) && is_array($_POST['meter_no']) ? $_POST['meter_no'] : array();
	            $meter_type = isset($_POST['meter_type']) && is_array($_POST['meter_type']) ? $_POST['meter_type'] : array();
	            $reading_at = isset($_POST['reading_at']) && is_array($_POST['reading_at']) ? $_POST['reading_at'] : array();
	            $reading_rate = isset($_POST['reading_rate']) && is_array($_POST['reading_rate']) ? $_POST['reading_rate'] : array();
	            $duedate = isset($_POST['duedate']) && is_array($_POST['duedate']) ? $_POST['duedate'] : array();
	            $billing_type = isset($_POST['billing_type']) && is_array($_POST['billing_type']) ? $_POST['billing_type'] : array();
	            $weeksanddayas = isset($_POST['types']) && is_array($_POST['types']) ? $_POST['types'] : array();
            
            
            
            
            foreach($meter_no as $key => $value){
            $sql = "INSERT INTO tbl_contract_meter (contract_id,no,reading_at,meter_rate,due_date,billing_type,billing_option)
            VALUES ('$new_con_id', '$value','$reading_at[$key]','$reading_rate[$key]','$duedate[$key]','$billing_type[$key]','$weeksanddayas[$key]')";
            //$sql = "UPDATE tbl_contract_meter set  reading_at= '$reading_at[$key]', meter_rate='$reading_rate[$key]', due_date='$duedate[$key]', billing_type ='$billing_type[$key]', billing_option ='$weeksanddayas[$key]' where no = '$value' ";
            $result = mysql_query($sql);
            }



		$selectalldetail=mysql_query("SELECT a.*,b.* FROM tbl_checklist_history a left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id where a.checlist_his_id='".$_POST['booking_id']."'",$link);

		$userlist = mysql_fetch_array($selectalldetail);
		$o_password = mt_rand(100000, 999999);
		if($is_scon_contract_post){
			if($userlist['owner_tbl_id'] && $userlist['owner_tbl_id'] > 0){
				$usertype='2';
				$userid=$userlist['owner_tbl_id'];				
			}else{
				$usertype='2';

				$insertownerquery="INSERT INTO tbl_add_owner(o_name,o_email, o_contact, o_pre_address,o_per_address,o_password) values('$userlist[checklist_name]','$userlist[checklist__email]','$userlist[checklist_contact_no]','$userlist[address]','$userlist[address]','$o_password')";
				mysql_query($insertownerquery,$link);
				$ownerid = mysql_insert_id();

				$userid=$ownerid;


				$updatecallchecklistwithownerid = "UPDATE `tbl_call_checklist` SET `owner_tbl_id`='".$userid."' WHERE call_checklist_id='".$userlist['call_checklist_id']."'";
				mysql_query($updatecallchecklistwithownerid,$link);
			}
			

		}else if($is_rental_contract_post){
			if($userlist['renter_tbl_id'] && $userlist['renter_tbl_id'] > 0){
				$usertype='4';
				$userid=$userlist['renter_tbl_id'];				
			}else{
				$insertrenter = "INSERT INTO tbl_add_rent(r_full_name,r_email,r_contact,r_address,r_password) values('$userlist[checklist_name]','$userlist[checklist__email]','$userlist[checklist_contact_no]','$userlist[address]','$o_password' )";

				
				mysql_query($insertrenter,$link);
				$renterid = mysql_insert_id();


				$usertype='4';
				$userid=$renterid;
				$updatecallchecklistwithownerid = "UPDATE `tbl_call_checklist` SET `renter_tbl_id`='".$userid."' WHERE call_checklist_id='".$userlist['call_checklist_id']."'";
				mysql_query($updatecallchecklistwithownerid,$link);
			}		

		}

		/*if(isset($_POST['daily_rate']) && $_POST['daily_rate'] == 1) {
			$_POST['rent_value_28'] = 0;
			$_POST['rent_value_29'] = 0;
			$_POST['rent_value_30'] = 0;
			$_POST['rent_value_31'] = 0;
		}*/

		if(!isset($_POST['deposit_amount']) || $_POST['deposit_amount'] === '') {
			$_POST['deposit_amount'] = 0;
		}

		if(isset($_POST['c_status']) && $_POST['c_status'] == 3) {
			if($_POST['deposit_amount'] == 0) { } else {
				$_POST['c_status'] = 1;
			}
		}

		if(isset($_POST['daily_room_rate']) && $_POST['daily_room_rate']) { } else {
			$_POST['daily_room_rate'] = 0;
		}

		if(isset($_POST['weekly_room_rate']) && $_POST['weekly_room_rate']) { } else {
			$_POST['weekly_room_rate'] = 0;
		}

		if(isset($_POST['monthly_room_rate']) && $_POST['monthly_room_rate']) { } else {
			$_POST['monthly_room_rate'] = 0;
		}

		if(isset($_POST['contract_room_rent']) && $_POST['contract_room_rent']) { } else {
			$_POST['contract_room_rent'] = 0;
		}

		if(isset($_POST['contract_rate_type']) && $_POST['contract_rate_type']) { } else {
			$_POST['contract_rate_type'] = 1;
		}

		if(isset($_POST['contract_unit_profile']) && $_POST['contract_unit_profile']) { } else {
			$_POST['contract_unit_profile'] = 0;
		}

		if(isset($_POST['contract_rate_plan_profile']) && $_POST['contract_rate_plan_profile']) { } else {
			$_POST['contract_rate_plan_profile'] = 0;
		}

		if(isset($_POST['no_guest']) && $_POST['no_guest']) { } else {
			$_POST['no_guest'] = 0;
		}

		if(isset($_POST['no_adult']) && $_POST['no_adult']) { } else {
			$_POST['no_adult'] = 0;
		}

		if(isset($_POST['no_child']) && $_POST['no_child']) { } else {
			$_POST['no_child'] = 0;
		}

		if(isset($_POST['no_pets']) && $_POST['no_pets']) { } else {
			$_POST['no_pets'] = 0;
		}

		$_POST['ocrm_code'] = $_POST['no_adult'].'-'.$_POST['no_child'].'-'.$_POST['no_pets'];

		$image_url = uploadImage();

		     
$sale_or_rent_amount = !empty($_POST['sale_or_rent_amount']) && is_numeric($_POST['sale_or_rent_amount']) ? $_POST['sale_or_rent_amount'] : '0.00';
$deposit_avilable = !empty($_POST['deposit_avilable']) && is_numeric($_POST['deposit_avilable']) ? $_POST['deposit_avilable'] : '2';
$deposit_amount = ((string)$deposit_avilable === '1' && !empty($_POST['deposit_amount']) && is_numeric($_POST['deposit_amount'])) ? $_POST['deposit_amount'] : '0.00';
$daily_rate = !empty($_POST['daily_rate']) && is_numeric($_POST['daily_rate']) ? $_POST['daily_rate'] : '0.00';
$monthly_contract_rent = !empty($_POST['monthly_contract_rent']) && is_numeric($_POST['monthly_contract_rent']) ? $_POST['monthly_contract_rent'] : '0.00';
$rent_value_28 = !empty($_POST['rent_value_28']) && is_numeric($_POST['rent_value_28']) ? $_POST['rent_value_28'] : '0.00';
$rent_value_29 = !empty($_POST['rent_value_29']) && is_numeric($_POST['rent_value_29']) ? $_POST['rent_value_29'] : '0.00';
$rent_value_30 = !empty($_POST['rent_value_30']) && is_numeric($_POST['rent_value_30']) ? $_POST['rent_value_30'] : '0.00';
$rent_value_31 = !empty($_POST['rent_value_31']) && is_numeric($_POST['rent_value_31']) ? $_POST['rent_value_31'] : '0.00';
$daily_room_rate = !empty($_POST['daily_room_rate']) && is_numeric($_POST['daily_room_rate']) ? $_POST['daily_room_rate'] : '0.00';
$weekly_room_rate = !empty($_POST['weekly_room_rate']) && is_numeric($_POST['weekly_room_rate']) ? $_POST['weekly_room_rate'] : '0.00';
$monthly_room_rate = !empty($_POST['monthly_room_rate']) && is_numeric($_POST['monthly_room_rate']) ? $_POST['monthly_room_rate'] : '0.00';
$deposit_return = !empty($_POST['deposit_return']) && is_numeric($_POST['deposit_return']) ? $_POST['deposit_return'] : '0.00';
$available_credit_limit = !empty($_POST['available_credit_limit']) && is_numeric($_POST['available_credit_limit']) ? $_POST['available_credit_limit'] : '0.00';

$no_guest = !empty($_POST['no_guest']) && is_numeric($_POST['no_guest']) ? $_POST['no_guest'] : '0';
$no_adult = !empty($_POST['no_adult']) && is_numeric($_POST['no_adult']) ? $_POST['no_adult'] : '0';
$no_child = !empty($_POST['no_child']) && is_numeric($_POST['no_child']) ? $_POST['no_child'] : '0';
$no_pets = !empty($_POST['no_pets']) && is_numeric($_POST['no_pets']) ? $_POST['no_pets'] : '0';
$escape_contract_post = function($key, $default = '') use ($link) {
    return isset($_POST[$key]) ? mysql_real_escape_string((string) $_POST[$key], $link) : $default;
};
$integer_contract_post = function($key, $default = 0) {
    return isset($_POST[$key]) && filter_var($_POST[$key], FILTER_VALIDATE_INT) !== false
        ? (string)(int)$_POST[$key]
        : (string)(int)$default;
};
$contract_clause = $escape_contract_post('contract_clause');
$contract_memo = $escape_contract_post('witness_memo');
$contract_remarks = $escape_contract_post('remarks');
$contract_message = $escape_contract_post('contract_message');
$contract_remarks_more = $escape_contract_post('contract_remarks');
$contract_place = $escape_contract_post('contract_place');
$witnes_name = $escape_contract_post('witnes_name');
$witnes_tel = $escape_contract_post('witnes_tel');
$witness_doc_detail = $escape_contract_post('witness_doc_detail');
$invoice_desc = $escape_contract_post('invoice_desc');
$guest_name = $escape_contract_post('guest_name');
$contract_template_lang = $integer_contract_post('contract_template_lang');
$contract_unit_no = $escape_contract_post('contract_unit_no');
$contract_bill_sts = $escape_contract_post('contract_bill_sts');
$contract_rate_plan_offer_code = $escape_contract_post('contract_rate_plan_offer_code');
$ocrm_code = $escape_contract_post('ocrm_code');
$contract_notification = $escape_contract_post('contract_notification');
$contract_notification_week = $escape_contract_post('contract_notification_week');
$contract_notification_month = $escape_contract_post('contract_notification_month');
$house_keep_status = $integer_contract_post('house_keep_status');
$contract_service_days = array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday');
$house_keep_days = isset($_POST['house_keep_days']) && is_array($_POST['house_keep_days']) ? implode(',', array_intersect($contract_service_days, $_POST['house_keep_days'])) : '';
$laundry_status = $integer_contract_post('laundry_status');
$laundry_days = isset($_POST['laundry_days']) && is_array($_POST['laundry_days']) ? implode(',', array_intersect($contract_service_days, $_POST['laundry_days'])) : '';
$rrm_sts_id = $integer_contract_post('rrm_sts_id');
	$checkin = $escape_contract_post('checkin');
	$checkout = $escape_contract_post('checkout');
	$contract_date = $escape_contract_post('contract_date');
	$is_valid_contract_date = function($value) {
		$date = DateTime::createFromFormat('!Y-m-d', $value);
		return $date && $date->format('Y-m-d') === $value;
	};

	// Sales contracts do not have a billing cycle. Their contract date is the
	// effective start/end date used by tbl_contract and contract_unit_history.
	if($is_scon_contract_post && $is_valid_contract_date($contract_date)) {
		$checkin = $contract_date;
		$checkout = $contract_date;
		$_POST['checkin'] = $checkin;
		$_POST['checkout'] = $checkout;
	}

	// Do not let a malformed request reach DATE NOT NULL database columns.
	if(!$is_valid_contract_date($checkin) || !$is_valid_contract_date($checkout) || $checkin > $checkout) {
		$booking_id_for_redirect = isset($_POST['checlist_his_id']) ? (int)$_POST['checlist_his_id'] : 0;
		header('Location: ' . WEB_URL . 'contract/generate_contract.php?id=' . $booking_id_for_redirect . '&error=contract_dates');
		exit;
	}
	$contract_type = $is_scon_contract_post ? 'deal' : ($is_rental_contract_post ? 'rental' : mysql_real_escape_string($contract_type_raw, $link));
	$owner_typesnew = isset($_POST['owner_typesnew']) && ctype_digit((string)$_POST['owner_typesnew'])
		? (string)(int)$_POST['owner_typesnew']
		: '0';
	$entity_type = $escape_contract_post('entity_type');
	$entity_id = $integer_contract_post('entity_id');
	$gatewayInvoiceGroups = array();
	$gatewayRecurringCopies = array();
	if ($is_auto_invoice_contract_post && !empty($_POST['invoice_date'])) {
		$inclusive = gateway_biller_invoice_layout($unit_biller) === 'pfm_ot_tax';
		$vat = $inclusive ? gateway_invoice_pfm_vat($unit_biller, $link) : false;
		unset($_POST['gateway_biller_id'], $_POST['gateway_vat_inclusive'], $_POST['invoice_tax_id']);
		try {
			if ($inclusive && !$vat) throw new InvalidArgumentException('Configure the 10% VAT master tax for the unit biller.');
            foreach ($_POST['invoice_date'] as $index => $date) {
                $_POST['gateway_biller_id'][$index] = $unit_biller ? (int)$unit_biller['biller_profile_id'] : 0;
                if ($inclusive) {
                    $_POST['gateway_vat_inclusive'][$index] = true;
                    $_POST['invoice_tax_id'][$index] = (string)$vat['id'];
                }
            }
			if ($inclusive) gateway_validate_invoice_taxes($_POST, $link);
			$gatewayRecurringCopies = gateway_expand_invoice_months($_POST, $gatewayInvoiceGroups, $checkout);
		} catch (InvalidArgumentException $error) {
			http_response_code(422);
			exit(htmlspecialchars($error->getMessage(), ENT_QUOTES, 'UTF-8'));
		}
	}
	$employee_id = $integer_contract_post('employee_id');
	$agent_id = $integer_contract_post('agent_id');
	$billing_cycle = $is_rental_contract_post ? $integer_contract_post('billing_cycle') : '0';
	if($is_rental_contract_post && (int)$entity_id > 0) {
		$active_rental_result = mysql_query(
			"SELECT contract_id FROM tbl_contract WHERE contract_entity_id='" . (int)$entity_id . "' " .
			"AND contract_type IN ('rental','rent') AND c_status=1 " .
			"AND contract_checkin <= '" . mysql_real_escape_string($checkout, $link) . "' " .
			"AND contract_check_out >= '" . mysql_real_escape_string($checkin, $link) . "' LIMIT 1",
			$link
		);
		if($active_rental_result && mysql_fetch_array($active_rental_result)) {
			$booking_id_for_redirect = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;
			header('Location: ' . WEB_URL . 'contract/generate_contract.php?id=' . $booking_id_for_redirect . '&error=active_rental_contract');
			exit;
		}
	}
$contract_unit_profile = $integer_contract_post('contract_unit_profile');
$contract_rate_plan_profile = $integer_contract_post('contract_rate_plan_profile');
$contract_room_rent_raw = $escape_contract_post('contract_room_rent');
$contract_room_rent_clean = str_replace(',', '', (string)$contract_room_rent_raw);
$contract_room_rent = !empty($contract_room_rent_clean) && is_numeric($contract_room_rent_clean)
    ? number_format((float)$contract_room_rent_clean, 2, '.', '')
    : '0.00';
$inhouse_status = $integer_contract_post('inhouse_status');
$tax_applicable = $integer_contract_post('tax_applicable');
$contract_rate_type = $integer_contract_post('contract_rate_type', 1);
$con_complex = $integer_contract_post('con_complex');
$con_sub_division = $integer_contract_post('con_sub_division');
$con_unit = $integer_contract_post('con_unit');
	$owner_id_new = isset($_POST['owner_id_new']) && ctype_digit((string)$_POST['owner_id_new'])
		? (string)(int)$_POST['owner_id_new']
		: '0';
$c_status = $integer_contract_post('c_status');
$contract_notification_month = $integer_contract_post('contract_notification_month');
$contract_notification_week = $escape_contract_post('contract_notification_week');
$contract_unit_profile = $integer_contract_post('contract_unit_profile');
$contract_rate_plan_profile = $integer_contract_post('contract_rate_plan_profile');
$contract_template_lang = $integer_contract_post('contract_template_lang');
$booking_id = $integer_contract_post('booking_id');
$contract_notification = $integer_contract_post('contract_notification');
$invoice_date = $escape_contract_post('invoice_date');
$invoice_due_date = $escape_contract_post('invoice_due_date');
$invoice_type = $escape_contract_post('invoice_type');


$sql = "INSERT INTO tbl_contract (
            contract_booking_id, guest_name, contract_employee, contract_agency, contract_type,
            contract_previous_owner, contract_previous_owner_type, contract_entity_type, contract_entity_id,
            contract_current_renter_or_owner, contract_current_o_or_r_type, contract_checkin, contract_check_out,
            contract_billing_cycle, contract_sale_amount_or_rent_per, deposit_avilable, contract_deposit, contract_date,
            contract_place, contract_template_id, contract_template_lang, witnes_doc, contract_doc, contract_created_date,
            contract_status, witnes_name, witnes_tel, witnes_doc_detail, contract_memo, c_status, contract_created_by,
            contract_created_user_type, contract_clause, daily_rate, contract_unit_no, contract_bill_sts, monthly_contract_rent,
            rent_value_28, rent_value_29, rent_value_30, rent_value_31, daily_room_rate, weekly_room_rate, monthly_room_rate,
            contract_room_rent, invoice_desc, contract_rate_type, contract_unit_profile, contract_rate_plan_profile,
            contract_rate_plan_offer_code, deposit_return, remarks, reserved, inhouse_status, available_credit_limit, contract_img,
            contract_notification, contract_notification_week, contract_notification_month, house_keep_status, house_keep_days, laundry_status, laundry_days, rrm_sts_id,
            no_guest, no_adult, no_child, no_pets, ocrm_code, contract_message, contract_remarks, tax_applicable, contreact_ref_no
        ) VALUES (
            '$booking_id', '$guest_name', '$employee_id', '$agent_id', '$contract_type',
            '$owner_id_new', '$owner_typesnew', '$entity_type', '$entity_id', '$userid',
            '$usertype', '$checkin', '$checkout', '$billing_cycle', '$sale_or_rent_amount', '$deposit_avilable',
            '$deposit_amount', '$contract_date', '$contract_place', '$template', '$contract_template_lang',
            '$witness_document', '$contract_document', '".date('Y-m-d')."', '1', '$witnes_name', '$witnes_tel', '$witness_doc_detail',
            '$contract_memo', '$c_status', '$contract_created_by', '$contract_created_user_type', '$contract_clause', '$daily_rate',
            '$contract_unit_no', '$contract_bill_sts', '$monthly_contract_rent', '$rent_value_28', '$rent_value_29',
            '$rent_value_30', '$rent_value_31', '$daily_room_rate', '$weekly_room_rate', '$monthly_room_rate', '$contract_room_rent', 
            '$invoice_desc', '$contract_rate_type', '$contract_unit_profile', '$contract_rate_plan_profile', 
            '$contract_rate_plan_offer_code', '$deposit_return', '$contract_remarks', '$reserved', '$inhouse_status', 
            '$available_credit_limit', '$image_url', '$contract_notification', '$contract_notification_week', 
            '$contract_notification_month', '$house_keep_status', '$house_keep_days', '$laundry_status', '$laundry_days', '$rrm_sts_id', '$no_guest', '$no_adult', '$no_child',
            '$no_pets', '$ocrm_code', '$contract_message', '$contract_remarks_more', '$tax_applicable', '$new_con_id'
        )";



  //print_r($sql);die;

$contract_inserted = false;
if ($gatewayCreateUnit) {
    try {
        mysql_query('START TRANSACTION', $link) or gateway_invoice_db_failure($link);
        $locked_booking = $gatewayCreateBooking($booking_id, true);
        if (!$locked_booking || (int)$locked_booking['history_unit'] !== (int)$entity_id
            || $gatewayCreateContractType($locked_booking) !== $contract_type_raw) {
            throw new InvalidArgumentException('The booking changed. Reload it before creating the contract.');
        }
        $locked_unit = gateway_contract_billing_unit($entity_id, $link, $gatewayCreateUnitScope, true);
        if (!$locked_unit) throw new InvalidArgumentException('The booking unit is outside your complex scope.');
        $locked_state = gateway_contract_unit_biller_state($entity_id, $contract_type, $link, $gatewayCreateBillerChoice, true);
        $expected_biller_id = $unit_biller ? (int)$unit_biller['biller_profile_id'] : 0;
        $locked_biller_id = $locked_state['biller'] ? (int)$locked_state['biller']['biller_profile_id'] : 0;
        if ($locked_biller_id !== $expected_biller_id) {
            throw new InvalidArgumentException('The unit biller profile changed. Reload the contract and try again.');
        }
        mysql_query($sql, $link) or gateway_invoice_db_failure($link);
        $last_id = mysql_insert_id($link);
        mysql_query('COMMIT', $link) or gateway_invoice_db_failure($link);
        $contract_inserted = true;
    } catch (Exception $error) {
        mysql_query('ROLLBACK', $link);
        $gatewayCreateBillerError($error);
    }
} else {
    $contract_inserted = mysql_query($sql, $link);
    $last_id = $contract_inserted ? mysql_insert_id($link) : 0;
}
if ($contract_inserted) {
		$recordExist11 = "SELECT count(auto_invoice_id) as TotalInvoiceCount,invoice_no  FROM contract_invoice where contract_id='".$_POST['contractid']."' and type=1 ";
    $result11 = mysql_query($recordExist11,$link);
    $row11 = mysql_fetch_array($result11);
    if($row11['TotalInvoiceCount'] >0 ){
        $zz= ($row11['TotalInvoiceCount'] + 1);
        $invoice_no_st11 = explode("-",$row11['invoice_no']);
        if($invoice_no_st11){
            $rand11 = $invoice_no_st11[1];
            $rand_invoice_no = "INV/".date("Y")."-".$rand11."-".$zz;
        }
    } else { 
        $z=1;
        $rand = rand(100000,999999);
        $rand_invoice_no = "INV/".date("Y")."-".$rand."-".$z;
    }
    $contract_query = "SELECT contract_id, contreact_ref_no FROM tbl_contract WHERE contract_id = '".$last_id."'";
    $contract_result = mysql_query($contract_query, $link);

if ($contract_result && mysql_num_rows($contract_result) > 0) {
    $contract_data = mysql_fetch_assoc($contract_result);
    $contract_id = $contract_data['contract_id'];      
    $contract_ref_no = $contract_data['contreact_ref_no']; 
} else {
    die("Error fetching contract details: " . mysql_error());
}



                         
        
    


		$us_item_sql = "INSERT INTO `contract_user_stamp`(contract_id,created_user_type,created_user,module) VALUES ('".$last_id."','$contract_created_user_type','$contract_created_by','Add')";
        // echo $us_item_sql;die();
            
        $result_usitm_qry=mysql_query($us_item_sql,$link);

		//$updatecontref="UPDATE `tbl_contract` SET `contreact_ref_no` ='CT00".$last_id."' WHERE  `contract_id`='".$last_id."'"; 

		// $updatecontref = "UPDATE `tbl_contract` SET `contreact_ref_no`='CT0000".$last_id."' WHERE contract_id='".$last_id."'";

        $final_contract_ref_no = trim((string)$new_con_id);
        if ($final_contract_ref_no === '') {
            $final_contract_ref_no = 'CON/' . date('Y') . '/' . str_pad((int)$last_id, 3, '0', STR_PAD_LEFT);
        }
		$updatecontref = "UPDATE `tbl_contract` SET `contreact_ref_no`='" . mysql_real_escape_string($final_contract_ref_no, $link) . "' WHERE contract_id='" . (int)$last_id . "' AND (contreact_ref_no IS NULL OR TRIM(contreact_ref_no)='')";
		mysql_query($updatecontref,$link);

		$updatebookingstatus = "UPDATE `tbl_checklist_history` SET `contract_generated_status`='1' WHERE checlist_his_id='".$_POST['booking_id']."'";

		mysql_query($updatebookingstatus,$link);

		/*if(isset($_POST['entity_id']) && $_POST['entity_id']) {
	        $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '2' where uid= '".$_POST['entity_id']."'";  
	        mysql_query($sqllead_unt_up,$link);	        
      	}*/
		$total_amount = 0;
		if($is_auto_invoice_contract_post && isset($_POST['invoice_date']) && is_array($_POST['invoice_date'])) {
		foreach ($_POST['invoice_date'] as $index => $invoice_date) {
            $data=array('contract_id'=>(int)$contract_id,'tax_id'=>0,'invoice_contact_no'=>'','invoice_vat'=>0);
		    
		    
		    $invoice_date =  $_POST['invoice_date'][$index];
                            
                            
                        if(!gateway_invoice_source_only($_POST,$index) && (int)$c_status===1 && $_POST['yes_no'][$index] === 'Yes' && gateway_invoice_is_future($invoice_date)) 
                        { 
                            
                    
                            $res_n_code = mysql_query("SELECT * FROM cron_invoice ORDER BY invoice_id DESC LIMIT 1",$link);
                            $n_code = mysql_fetch_array($res_n_code);
                            
                            
                            
                            $year = date('Y');
                            $max_id = "000001";
                            $max_st = "INV/";
                            $max_st = $max_st.$year.'-';
                            
                            if($n_code) {
                            $max = $n_code['invoice_no'];

                            if(($max)) {
                                
                                $max_no = substr($max, 9);
                                $max_y = substr($max, 4);
                                $max_yr = explode('-', $max_y);
                            
                                if(isset($max_yr[0]) && $year == $max_yr[0]) {
                                  $increment = (int)$max_no + 1;
                                  $invoice_no = $max_st.sprintf("%06d", $increment);
                                } else {
                                    $invoice_no = $max_st.$max_id;
                                }
                            } else {
                                $invoice_no = $max_st.$max_id;
                            }
                            } else {
                            $invoice_no = $max_st.$max_id;
                            }
                            
                            
                            $res_ckn_code = mysql_query("SELECT * FROM cron_invoice WHERE invoice_no ='".$invoice_no."'",$link);
                            $ckn_code = mysql_fetch_array($res_ckn_code);
                            
                            if($ckn_code) {
                            if($n_code) {
                                $max_rid = $n_code['invoice_id'];
                                $max = $n_code['invoice_no'];
                            
                                if(($max_rid) && $max) {
                                    $max_no = substr($max, 9);
                                    $max_y = substr($max, 4);
                                    $max_yr = explode('-', $max_y);
                            
                                    if(isset($max_yr[0]) && $year == $max_yr[0]) {
                                      $increment = (int)$max_rid + 1;
                                      $invoice_no = $max_st.sprintf("%06d", $increment);
                                    } else {
                                        $invoice_no = $max_st.$max_id;
                                    }
                                } else {
                                    $invoice_no = $max_st.$max_id;
                                }
                            }
                            }
                            
                            $data['invoice_no']=$invoice_no;
                            $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checlist_his_id='".$_POST['checlist_his_id']."' ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
                 
                            $row_deal = mysql_fetch_array($result_deal);
                            
                            $deal_id = 0;
                            $invoice_ref_no = '';
                            if($row_deal) {
                            $data['deal_id'] = $row_deal['checklist_forin_id'];
                            $data['lead_id']= $row_deal['checlist_his_id'];
                            $data['invoice_ref_no']  = $row_deal['checklist_lead_id'];
                            $data['invoice_customer_name'] = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
                            $data['invoice_customer_address'] = $row_deal['lead_address'];
                            $data['invoice_customer_contact'] = $row_deal['checklist_contact_no'];
                            $data['invoice_complex'] = $row_deal['histor_building'];
                            $data['invoice_sub_division'] = $row_deal['history_floor'];
                            $data['invoice_unit'] = $row_deal['history_unit'];
                            $data['invoice_owner'] = $row_deal['dev_name'];
                            
                            $data['complex'] = $row_deal['complex'];
                            $data['sub_division'] = $row_deal['sub_division'];
                            $data['unit_name'] = $row_deal['unit_no'];
                            $data['history_type'] = $row_deal['history_type'];
                            $data['invoice_type'] = "auto_invoice";
                            
                            }
                            
                            
                            $res_vat_dets = mysql_query("SELECT * FROM tax_setting ORDER BY tax_id DESC LIMIT 1",$link);
                            
                            $vat_dets = mysql_fetch_array($res_vat_dets);
                            $tax_id = 0;
                            $tax_rate = 0;

                            if($vat_dets) {
                            $data['tax_id'] = $vat_dets['tax_id'];
                            $data['tax_rate'] = $vat_dets['vat'];
                            }
                            
                            
                            $data['invoice_date'] = $invoice_date;
                            $data['invoice_due_date'] = $_POST['invoice_due_date'][$index]; 
                            $data['invoice_billing_period_start'] = $invoice_date;
                            $data['invoice_billing_period_end'] = $invoice_date;
                    
                            $total = $_POST['units'][$index] * $_POST['rate'][$index];
                            $data['invoice_sub_total'] = $total;
                            $data['invoice_net_total'] = $total;
                            $data['balance_amount'] =  $total;
                            
                            $data['contract_id'] = $contract_id;
                            
                            gateway_apply_invoice_tax($data, $_POST, $index, $link, $gatewayCreateUnit);
                            foreach($data as $gatewayField=>$gatewayValue) $data[$gatewayField]=mysql_real_escape_string((string)$gatewayValue,$link);
                            $sqlquery = "INSERT INTO cron_invoice (invoice_no,contract_id,lead_id, deal_id, tax_id, invoice_date, invoice_due_date, invoice_ref_no, invoice_contact_no, invoice_vat, invoice_developer, invoice_customer_name, invoice_customer_address, invoice_customer_contact, invoice_complex, invoice_sub_division, invoice_unit, invoice_owner, invoice_billing_period_start, invoice_billing_period_end, invoice_sub_total, invoice_tax, invoice_tax_percentage, invoice_net_total, created_user_type, created_user, balance_amount, invoice_type) VALUES ('{$data['invoice_no']}', '{$data['contract_id']}','{$data['lead_id']}', '{$data['deal_id']}', '{$data['tax_id']}', '{$data['invoice_date']}', '{$data['invoice_due_date']}', '{$data['invoice_ref_no']}', '{$data['invoice_contact_no']}', '{$data['invoice_vat']}', '{$data['invoice_developer']}', '{$data['invoice_customer_name']}', '{$data['invoice_customer_address']}', '{$data['invoice_customer_contact']}', '{$data['invoice_complex']}', '{$data['invoice_sub_division']}', '{$data['invoice_unit']}', '{$data['invoice_owner']}', '{$data['invoice_billing_period_start']}', '{$data['invoice_billing_period_end']}', '{$data['invoice_sub_total']}','{$data['invoice_tax']}','{$data['invoice_tax_percentage']}', '{$data['invoice_net_total']}', '{$contract_created_user_type}', '{$contract_created_by}', '{$data['balance_amount']}', '{$data['invoice_type']}')";
                             //echo $sqlquery; die;
                            $query= mysql_query($sqlquery,$link);
                         
                            if($query) {
                            
                                     $last_id = mysql_insert_id();   

                                     $ii_date=$_POST['item_date'][$index];
                                     $ii_due=$_POST['invoice_due_date'][$index];
                                     $ii_desc=mysql_real_escape_string(isset($_POST['notesforpayment'][$index]) ? (string)$_POST['notesforpayment'][$index] : '',$link);
                                     $ii_type=mysql_real_escape_string((string)$_POST['item_type'][$index],$link);
                                     $ii_item=(int)$_POST['invoice_item'][$index];
                                     $ii_unit=$_POST['units'][$index];
                                     $ii_rate=$_POST['rate'][$index];
                                     $ii_total=$total;
                                     
                                    $item_sql = "INSERT INTO `cron_invoice_details`(invoice_id,invoice_item_date,invoice_item_due_date,invoice_item_type,invoice_item,invoice_item_desc,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$ii_date','$ii_due','$ii_type','$ii_item','$ii_desc','$ii_unit','$ii_rate','$ii_total')";
                                  
                                    $result_itm_qry=mysql_query($item_sql,$link); 
                            
                         }
                          
                        }
                        else{
                            
                             if(!gateway_invoice_source_only($_POST,$index) && (int)$c_status===1 && $_POST['yes_no'][$index] === 'Yes' && !gateway_invoice_is_future($invoice_date))
                             {
                                 
                                         $res_n_code = mysql_query("SELECT * FROM  invoice ORDER BY invoice_id DESC LIMIT 1",$link);
                                            $n_code = mysql_fetch_array($res_n_code);
                                            
                                            $year = date('Y');
                                            $max_id = "000001";
                                            $max_st = "INV/";
                                            $max_st = $max_st.$year.'-';
                                            if($n_code) {
                                            $max = $n_code['invoice_no'];

                                            if(($max)) {
                                                $max_no = substr($max, 9);
                                                $max_y = substr($max, 4);
                                                $max_yr = explode('-', $max_y);
                                            
                                                if(isset($max_yr[0]) && $year == $max_yr[0]) {
                                                  $increment = (int)$max_no + 1;
                                                  $invoice_no = $max_st.sprintf("%06d", $increment);
                                                } else {
                                                    $invoice_no = $max_st.$max_id;
                                                }
                                            } else {
                                                $invoice_no = $max_st.$max_id;
                                            }
                                            } else {
                                            $invoice_no = $max_st.$max_id;
                                            }
                                            
                                            $res_ckn_code = mysql_query("SELECT * FROM invoice WHERE invoice_no ='".$invoice_no."'",$link);
                                            $ckn_code = mysql_fetch_array($res_ckn_code);
                                            
                                            if($ckn_code) {
                                            if($n_code) {
                                                $max_rid = $n_code['invoice_id'];
                                                $max = $n_code['invoice_no'];
                                            
                                                if(($max_rid) && $max) {
                                                    $max_no = substr($max, 9);
                                                    $max_y = substr($max, 4);
                                                    $max_yr = explode('-', $max_y);
                                            
                                                    if(isset($max_yr[0]) && $year == $max_yr[0]) {
                                                      $increment = (int)$max_rid + 1;
                                                      $invoice_no = $max_st.sprintf("%06d", $increment);
                                                    } else {
                                                        $invoice_no = $max_st.$max_id;
                                                    }
                                                } else {
                                                    $invoice_no = $max_st.$max_id;
                                                }
                                            }
                                            }
                                            
                                            $data['invoice_no']=$invoice_no;
                                            $result_deal = mysql_query("SELECT tbl_checklist_history.*,tbl_call_checklist.*,tbl_add_unit.unit_no,tbl_add_admin.name as dev_name,tbl_add_building_info.name as complex,tbl_add_floor.floor_no as sub_division FROM tbl_checklist_history LEFT JOIN tbl_add_unit ON tbl_checklist_history.history_unit=tbl_add_unit.uid LEFT JOIN tbl_call_checklist ON tbl_checklist_history.checklist_forin_id=tbl_call_checklist.call_checklist_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid=tbl_checklist_history.histor_building LEFT JOIN tbl_add_admin ON tbl_add_admin.aid=tbl_add_building_info.ownername LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id=tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid=tbl_building_floor.floor_id WHERE tbl_checklist_history.checlist_his_id='".$_POST['checlist_his_id']."'  ORDER BY tbl_checklist_history.checlist_his_id DESC LIMIT 1",$link);
                                            $row_deal = mysql_fetch_array($result_deal);
                                            
                                            
                                            $deal_id = 0;
                                            $invoice_ref_no = '';
                                            
                                            if($row_deal) {
                                            $data['deal_id'] = $row_deal['checklist_forin_id'];
                                            $data['lead_id']= $row_deal['checlist_his_id'];
                                            $data['invoice_ref_no']  = $row_deal['checklist_lead_id'];
                                            $data['invoice_customer_name'] = $row_deal['checklist_salutation'].' '.$row_deal['checklist_name'];
                                            $data['invoice_customer_address'] = $row_deal['lead_address'];
                                            $data['invoice_customer_contact'] = $row_deal['checklist_contact_no'];
                                            $data['invoice_complex'] = $row_deal['histor_building'];
                                            $data['invoice_sub_division'] = $row_deal['history_floor'];
                                            $data['invoice_unit'] = $row_deal['history_unit'];
                                            $data['invoice_owner'] = $row_deal['dev_name'];
                                            
                                            $data['complex'] = $row_deal['complex'];
                                            $data['sub_division'] = $row_deal['sub_division'];
                                            $data['unit_name'] = $row_deal['unit_no'];
                                            $data['history_type'] = $row_deal['history_type'];
                                            $data['invoice_type'] = "auto_invoice";
                                            
                                            }
                                            
                                            $res_vat_dets = mysql_query("SELECT * FROM tax_setting ORDER BY tax_id DESC LIMIT 1",$link);
                                            
                                            $vat_dets = mysql_fetch_array($res_vat_dets);
                                            $tax_id = 0;
                                            $tax_rate = 0;
                                            if($vat_dets) {
                                            $data['tax_id'] = $vat_dets['tax_id'];
                                            $data['tax_rate'] = $vat_dets['vat'];
                                            }
                                            
                                            $data['invoice_date'] = $invoice_date;
                                            $data['invoice_due_date'] = $_POST['invoice_due_date'][$index]; 
                                            $data['invoice_billing_period_start'] = $invoice_date;
                                            $data['invoice_billing_period_end'] = $invoice_date;
                                            
                                            $total = $_POST['units'][$index] * $_POST['rate'][$index];
                                            $data['invoice_sub_total'] = $total;
                                            $data['invoice_net_total'] = $total;
                                            $data['balance_amount'] =  $total;
                                            
                                            $data['contract_id']=$contract_id;
                                            
                            gateway_apply_invoice_tax($data, $_POST, $index, $link, $gatewayCreateUnit);
                            foreach($data as $gatewayField=>$gatewayValue) $data[$gatewayField]=mysql_real_escape_string((string)$gatewayValue,$link);
                                            $sqlquery = "INSERT INTO invoice (invoice_no,lead_id, deal_id, tax_id, invoice_date, invoice_due_date, invoice_ref_no, invoice_contact_no, invoice_vat, invoice_developer, invoice_customer_name, invoice_customer_address, invoice_customer_contact, invoice_complex, invoice_sub_division, invoice_unit, invoice_owner, invoice_billing_period_start, invoice_billing_period_end, invoice_sub_total, invoice_tax, invoice_tax_percentage, invoice_net_total, created_user_type, created_user, balance_amount, invoice_type) VALUES ('{$data['invoice_no']}','{$data['lead_id']}', '{$data['deal_id']}', '{$data['tax_id']}', '{$data['invoice_date']}', '{$data['invoice_due_date']}', '{$data['invoice_ref_no']}', '{$data['invoice_contact_no']}', '{$data['invoice_vat']}', '{$data['invoice_developer']}', '{$data['invoice_customer_name']}', '{$data['invoice_customer_address']}', '{$data['invoice_customer_contact']}', '{$data['invoice_complex']}', '{$data['invoice_sub_division']}', '{$data['invoice_unit']}', '{$data['invoice_owner']}', '{$data['invoice_billing_period_start']}', '{$data['invoice_billing_period_end']}', '{$data['invoice_sub_total']}','{$data['invoice_tax']}','{$data['invoice_tax_percentage']}', '{$data['invoice_net_total']}', '{$contract_created_user_type}', '{$contract_created_by}', '{$data['balance_amount']}', '{$data['invoice_type']}')";
        
                                            $query= mysql_query($sqlquery,$link);
                                         
                                            if($query) {
                                            
                                                     $last_id = mysql_insert_id();
            gateway_capture_invoice_rate($last_id,$link);
            gateway_auto_invoice_log($last_id,'Generated','Invoice generated',$link);   
                                                     $ii_date=$_POST['item_date'][$index];
                                     $ii_due=$_POST['invoice_due_date'][$index];
                                     $ii_desc=mysql_real_escape_string(isset($_POST['notesforpayment'][$index]) ? (string)$_POST['notesforpayment'][$index] : '',$link);
                                                     $ii_type=mysql_real_escape_string((string)$_POST['item_type'][$index],$link);
                                                     $ii_item=(int)$_POST['invoice_item'][$index];
                                                     $ii_unit=$_POST['units'][$index];
                                                     $ii_rate=$_POST['rate'][$index];
                                                     $ii_total=$total;
                                                     
                                                    $item_sql = "INSERT INTO `invoice_details`(invoice_id,invoice_item_date,invoice_item_due_date,invoice_item_type,invoice_item,invoice_item_desc,invoice_item_unit,invoice_item_rate,invoice_item_total) VALUES ('".$last_id."','$ii_date','$ii_due','$ii_type','$ii_item','$ii_desc','$ii_unit','$ii_rate','$ii_total')";
                                                 
                                                    $result_itm_qry=mysql_query($item_sql,$link); 
                                                    
                                                      $last_det_id = mysql_insert_id();

                                                     $us_item_sql = "INSERT INTO `invoice_user_stamp` (invoice_id, invoice_detail_id, created_user_type, created_user, module) VALUES ('$last_id', '$last_det_id', '{$contract_created_user_type}', '{$contract_created_by}', 'Add')";

                                                     $result_usitm_qry=mysql_query($us_item_sql,$link);
                                                                    
                                            }
                                 
                             }
                        }
		    
			$total_amount += gateway_invoice_total($_POST,$index);
            if(isset($gatewayRecurringCopies[$index])) continue;
			$us_contract_invoice = "
        INSERT INTO `contract_invoice` (
            contract_id,
            contract_id_line,
            invoice_no,
            invoice_date,
            invoice_due_date,
            item_date,
            item_type,
            item,
            description,
            units,
            rate,
            total,
            total_of_all_items,
            yes_no,	
            clone_day
        ) VALUES (
            '".$contract_id."', 
            '".$new_con_id."',  
            '".$rand_invoice_no."', 
            '".mysql_real_escape_string($invoice_date)."',
            '".mysql_real_escape_string($_POST['invoice_due_date'][$index])."',
            '".mysql_real_escape_string($_POST['item_date'][$index])."',
            '".mysql_real_escape_string($_POST['item_type'][$index])."',
            '".mysql_real_escape_string($_POST['invoice_item'][$index])."',
            '".mysql_real_escape_string($_POST['notesforpayment'][$index])."',
            '".mysql_real_escape_string($_POST['units'][$index])."',
            '".mysql_real_escape_string($_POST['rate'][$index])."',
            '".mysql_real_escape_string($_POST['total'][$index])."',
            '".mysql_real_escape_string($_POST['total'][$index])."', 
            '".mysql_real_escape_string($_POST['yes_no'][$index])."',
            '".mysql_real_escape_string($_POST['invoice_day'][$index])."'
        )";
			mysql_query($us_contract_invoice, $link) or die(mysql_error());
            gateway_store_frequency(mysql_insert_id($link),$_POST,$index,$link);
		}

        }

        // Invoice inserts use their own IDs; keep later records attached to this contract.
        $last_id = (int)$contract_id;
        $ins_query = "INSERT INTO `contract_invoice_total`
        (
            contract_id,
            type,
            total_contract_value,
            total_invoice,
            total_oustanding
        ) 
        VALUES (
            '".$contract_id."',
           
            '1',
            '".$total_amount."',
            '0.00',
            '".$total_amount."'
        )";
   // echo $ins_query; die;
        mysql_query($ins_query,$link);

		$history_unit_id = $con_unit > 0 ? $con_unit : $entity_id;
		$history_complex_id = $con_complex;
		$history_sub_division_id = $con_sub_division;
		if ($history_unit_id > 0) {
			$history_unit_result = mysql_query("SELECT building_id, building_floor_id FROM tbl_add_unit WHERE uid='" . $history_unit_id . "'", $link);
			if ($history_unit_result && ($history_unit = mysql_fetch_assoc($history_unit_result))) {
				if ($history_complex_id <= 0) $history_complex_id = (int)$history_unit['building_id'];
				if ($history_sub_division_id <= 0) $history_sub_division_id = (int)$history_unit['building_floor_id'];
			}
			$history_exists = mysql_query("SELECT cuh_id FROM contract_unit_history WHERE contract_id='" . $last_id . "' LIMIT 1", $link);
			if ($history_exists && mysql_num_rows($history_exists) === 0) {
				$sql_cuh = "INSERT INTO contract_unit_history(contract_id,complex,sub_division,unit,date_from,date_to,active_unit) VALUES ('" . $last_id . "','" . $history_complex_id . "','" . $history_sub_division_id . "','" . $history_unit_id . "','" . $checkin . "','" . $checkout . "',1)";
				mysql_query($sql_cuh, $link);
			}
		}

		if(isset($_POST['con_unit']) && isset($_POST['con_unit_hdn']) && $_POST['con_unit'] != $_POST['con_unit_hdn']) {
			if(isset($_POST['con_unit']) && $_POST['con_unit']) {
				$update_tch = "UPDATE `tbl_checklist_history` SET `histor_building` = ".$_POST['con_complex'].", `history_floor` = ".$_POST['con_sub_division'].", `history_unit` = ".$_POST['con_unit']." WHERE `checlist_his_id`='".$_POST['booking_id']."'"; 
				$res_up_tch = mysql_query($update_tch,$link);

				$update_ut = "UPDATE `tbl_add_unit` SET `availability_status` = 2 WHERE `uid`='".$_POST['con_unit']."'"; 
				$res_up_ut = mysql_query($update_ut,$link);
			}

			if(isset($_POST['con_unit_hdn']) && $_POST['con_unit_hdn']) {
				$update_ut = "UPDATE `tbl_add_unit` SET `availability_status` = 1 WHERE `uid`='".$_POST['con_unit_hdn']."'"; 
				$res_up_ut = mysql_query($update_ut,$link);
			}
		}

      	if(isset($_POST['c_status']) && $_POST['c_status'] == 3) {
      		if($_POST['deposit_amount'] == 0) {
				if(isset($_POST['entity_id']) && $_POST['entity_id']) {
			        $sqllead_unt_up="UPDATE `tbl_add_unit` set availability_status = '1' where uid= '".$_POST['entity_id']."'";  
			        mysql_query($sqllead_unt_up,$link);	        
		      	}
			}
      	}

      	$count_billing_cyc = (isset($_POST['billing_from']) && is_array($_POST['billing_from'])) ? count($_POST['billing_from']) : 0;
		if($is_rental_contract_post && $count_billing_cyc > 0) {
			for($i=0;$i<$count_billing_cyc;$i++){	
				$billing_unit_no = $_POST['billing_unit_no'][$i];
				$billing_daily_rate = $_POST['billing_daily_rate'][$i];		
				$billing_from = $_POST['billing_from'][$i];
				$billing_to = $_POST['billing_to'][$i];
				$billing_monthly_contract_rent = $_POST['billing_monthly_contract_rent'][$i];
				$billing_remark = $_POST['billing_remark'][$i];
				$is_active = $_POST['is_active'][$i];
				$bill_sts = $_POST['bill_sts'][$i];
				$billing_id = $_POST['billing_id'][$i];
				
				$sqlnew_bcyc = "INSERT INTO contract_billing(contract_id,billing_unit_no,billing_from,billing_to,billing_daily_rate,billing_monthly_contract_rent,billing_remark,is_active,bill_sts) values ('$last_id','$billing_unit_no','$billing_from','$billing_to','$billing_daily_rate','$billing_monthly_contract_rent','$billing_remark','$is_active','$bill_sts')";
				// echo $sqlnewbill;die();
				mysql_query($sqlnew_bcyc,$link);
			}
		}

		$count_dep_his = count($_POST['deposit_date']);
		if(sizeof($count_dep_his) != 0) {
			for($i=0;$i<$count_dep_his;$i++){			
				$deposit_date = $_POST['deposit_date'][$i];
				$deposit_desc = $_POST['deposit_desc'][$i];
				$deposit_pay_method = $_POST['deposit_pay_method'][$i];
				$depodit_amount = $_POST['depodit_amount'][$i];
				$deposit_action = $_POST['deposit_action'][$i];
				$depeditid = $_POST['depeditid'][$i];
				
				$sqlnew_bcyc = "INSERT INTO deposit_history(contract_id,deposit_date,deposit_desc,deposit_pay_method,depodit_amount,deposit_action) values ('$last_id','$deposit_date','$deposit_desc','$deposit_pay_method','$depodit_amount','$deposit_action')";
				// echo $sqlnewbill;die();
				mysql_query($sqlnew_bcyc,$link);
			}
		}


		$countpayment = count($_POST['installmenttype']);

		
		for($i=0;$i<$countpayment;$i++){

			// $payment_issue_date = $_POST['payment_issue_date'][$i];
			// $paymentname = $_POST['payment_name'][$i];
			$paymenttype = $_POST['installmenttype'][$i];
			$amount = $_POST['payment_amount'][$i];
			// $duedate = $_POST['payment_duedate'][$i];
			$paymentstatus =  $_POST['paymentstatus'][$i];
			$paymentnotes =  $_POST['notesforpayment'][$i];

			// $resultbillswithdate = mysql_query("SELECT a.* FROM tbl_bills a where a.conract_id='".$last_id."' AND a.bill_date='".date('Y-m-d',strtotime($paymentname))."'",$link);
			$resultbillswithdate = mysql_query("SELECT a.* FROM tbl_bills a where a.conract_id='".$last_id."'",$link);

			if(mysql_num_rows($resultbillswithdate)>0){

				$billswithdate = mysql_fetch_array($resultbillswithdate);
				$billid = $billswithdate['bill_id'];
			}else{
				// $sqlnewbill = "INSERT INTO tbl_bills(bill_date,bill_type,bill_unit_no,bill_renter_or_owner_id,bill_user_type,total_amount,amount_currency,remarks,bill_status,conract_id,due_date) values ('$paymentname','contract','$_POST[entity_id]','$_POST[owner_id_new]','$_POST[owner_typesnew]','$amount','USD','$paymentnotes','$paymentstatus','$last_id','$duedate')";
				$sqlnewbill = "INSERT INTO tbl_bills(bill_type,bill_unit_no,bill_renter_or_owner_id,bill_user_type,total_amount,amount_currency,remarks,bill_status,conract_id) values ('contract','$_POST[entity_id]','$_POST[owner_id_new]','$_POST[owner_typesnew]','$amount','USD','$paymentnotes','$paymentstatus','$last_id')";
				mysql_query($sqlnewbill,$link);
				$billid = mysql_insert_id();
				$updatebilling = "UPDATE `tbl_bills` SET `bill_reference_no`='#IN000".$billid."' WHERE bill_id='".$billid."'";


				mysql_query($updatebilling,$link);


			}
  			

			
			// $sqlnewupayment = "INSERT INTO tbl_bill_details(bill_id,issue_date,bill_type_id,bill_detail_type,fare_amount,paid_fare_amount,bill_date,bill_due_date) values ('$billid','$payment_issue_date','$paymenttype','payments','$amount','0','$paymentname','$duedate')";
			$sqlnewupayment = "INSERT INTO tbl_bill_details(bill_id,bill_type_id,bill_detail_type,fare_amount,paid_fare_amount) values ('$billid','$paymenttype','payments','$amount','0')";
			// echo $sqlnewupayment;die();
			mysql_query($sqlnewupayment,$link);

			// $paymentid = mysql_insert_id();
			// $updatecontrefpay = "UPDATE `tbl_payment_installment` SET `invoice_no`='CP00".$paymentid."' WHERE intallment_id='".$paymentid."'";


			//mysql_query($updatecontrefpay,$link);


		}

		$count_depends = count($_POST['depen_name']);
		
		function generate_salt($cost = 10) {
        $salt = sprintf('$2y$%02d$', $cost) . substr(strtr(base64_encode(openssl_random_pseudo_bytes(16)), '+', '.'), 0, 22);
        return $salt;
    }
		
		for($i=0;$i<$count_depends;$i++){			
			$depen_name = $_POST['depen_name'][$i];
			$depen_relation = $_POST['depen_relation'][$i];
			$depen_nationality = $_POST['depen_nationality'][$i];
			$depen_gender = $_POST['depen_gender'][$i];
			$depen_ph_no = $_POST['depen_ph_no'][$i];
			$depen_dob = $_POST['depen_dob'][$i];
			$depen_passport_no =  $_POST['depen_passport_no'][$i];
			$depen_passport_expiry_date = isset($_POST['depen_passport_expiry_date'][$i]) ? $_POST['depen_passport_expiry_date'][$i] : '';
			$depen_visitor_type = isset($_POST['depen_visitor_type'][$i]) && $_POST['depen_visitor_type'][$i] === 'foreigner' ? 'foreigner' : 'cambodian_citizen';
			$depen_passport_photo = uploadDependentDocument('depen_passport_photo', $i);
			$depen_identity_card_photo = uploadDependentDocument('depen_identity_card_photo', $i);
			$depen_visa_file = uploadDependentDocument('depen_visa_file', $i);
			$depen_visa_expiry_date = isset($_POST['depen_visa_expiry_date'][$i]) ? $_POST['depen_visa_expiry_date'][$i] : '';
			$depen_laundry_service = isset($_POST['depen_laundry_service'][$i]) && $_POST['depen_laundry_service'][$i] === 'yes' ? 'yes' : 'no';
			$depen_parking = $_POST['depen_parking'][$i];  
			$occ_type = $_POST['occ_type'][$i];
             $depen_from_date = $_POST['depen_from_date'][$i]; 
             $depen_to_date = $_POST['depen_to_date'][$i]; 
             $depen_password = $_POST['depen_password'][$i];  
			// $depeneditid = $_POST['depeneditid'][$i];
			
			
			$hashed_password = !empty($depen_password) ? crypt($depen_password, generate_salt()) : '';
			 $cid = $_GET['id'];
			$sqlnew_depends = "INSERT INTO contract_dependencies(contract_id,contract_booking_id,depen_name,depen_relation,depen_nationality,depen_gender,occ_type,depen_ph_no,depen_dob,depen_passport_no,depen_passport_expiry_date,depen_visitor_type,depen_passport_photo,depen_identity_card_photo,depen_visa_file,depen_visa_expiry_date,depen_laundry_service,depen_parking, depen_from_date, depen_to_date, password) values ('$last_id',$cid,'$depen_name','$depen_relation','$depen_nationality','$depen_gender','$occ_type','$depen_ph_no','$depen_dob','$depen_passport_no','$depen_passport_expiry_date', '$depen_visitor_type', '$depen_passport_photo', '$depen_identity_card_photo','$depen_visa_file','$depen_visa_expiry_date','$depen_laundry_service', '$depen_parking', '$depen_from_date', '$depen_to_date', '$hashed_password')";
			 //echo $sqlnew_depends;die();
			mysql_query($sqlnew_depends,$link);
			/*if($depeneditid==""){
			}else{
				$sqlnewup_depends = "UPDATE `contract_dependencies` SET `depen_name`='".$depen_name."',`depen_relation`='".$depen_relation."',depen_gender='".$depen_gender."',depen_ph_no='".$depen_ph_no."',depen_dob='".$depen_dob."',depen_passport_no='".$depen_passport_no."' WHERE depen_id='".$depeneditid."'";
				mysql_query($sqlnewup_depends,$link);
			}*/
		}
		$fcid = $_GET['id'];
        $contractid = $last_id;
        $pst_id = 0;
		foreach ($_POST['from'] as $index => $from) {
        $to = $_POST['to'][$index];

        $query = "INSERT INTO parking_allocations (fcid, contractid, pst_id, from_slot, to_slot) 
                         VALUES ('$fcid', '$contractid', '$pst_id', '$from', '$to')";
        mysql_query($query, $link);
    }

		$count_con_itmz = count($_POST['issued_item']);

		if($count_con_itmz != 0) {
			for($i=0;$i<$count_con_itmz;$i++){			
				$issued_item = $_POST['issued_item'][$i];
				$issued_item_desc = $_POST['issued_item_desc'][$i];
				$item_issued_date = $_POST['item_issued_date'][$i];
				$item_return_date = $_POST['item_return_date'][$i];
				$item_remarks = $_POST['item_remarks'][$i];
				$close_status =  $_POST['close_status'][$i];
				$itemzeditid = $_POST['itemzeditid'][$i];
				
				$sqlnew_itmz = "INSERT INTO contract_items(contract_id,issued_item,issued_item_desc,issued_date,return_date,item_remarks,close_status) values ('$last_id','$issued_item','$issued_item_desc','$item_issued_date','$item_return_date','$item_remarks','$close_status')";
				// echo $sqlnew_itmz;die();
				mysql_query($sqlnew_itmz,$link);
			}
		}


		$countutility = count($_POST['utility_contract_master_id']);

		
		for($i=0;$i<$countutility;$i++){
			$utilitymasterid = $_POST['utility_contract_master_id'][$i];
			$indexmeterreading = $_POST['utility_contract_index_meter_reading'][$i];
			$amountperunit = $_POST['utility_contract_amount_per_unit'][$i];
			$payperiodid = $_POST['utility_contract_pay_period'][$i];
			$sqlnewutil = "INSERT INTO tbl_utility_contract(utility_contract_master_id,utility_contract_index_meter_reading,utility_contract_amount_per_unit,utility_contract_pay_period,utility_contract_ids) values
		('$utilitymasterid','$indexmeterreading','$amountperunit','$payperiodid','$last_id')";
		mysql_query($sqlnewutil,$link);
		}
		//upload attachments
		if(isset($_FILES['file'])){
			$files	=	$_FILES['file'];
			add_attachments($files, 'add_fund', $last_id, '../uploads/add_fund/', $link, 1);
		}
		
		$contr_id = '';
		$con_date = '';
		$con_lead_id = '';
		$complex_name = '';
		$sub_divis_name = '';
		$unit_name = '';
		$renter_name = '';
		$con_type = '';
		$con_email = '';
		$con_email = 'teamadsdev5@gmail.com';

		$con_qry = "SELECT tbl_checklist_history.*, tbl_add_employee.*,tbl_contract.*,tbl_call_checklist.checklist_salutation,tbl_call_checklist.checklist_name,tbl_add_owner.o_name, tbl_add_building_info.name as complex, tbl_add_floor.floor_no as flr_no FROM tbl_checklist_history LEFT JOIN tbl_contract ON tbl_checklist_history.checlist_his_id = tbl_contract.contract_booking_id LEFT JOIN tbl_call_checklist ON tbl_call_checklist.call_checklist_id = tbl_checklist_history.checklist_forin_id LEFT JOIN tbl_add_employee ON tbl_add_employee.eid = tbl_call_checklist.employee LEFT JOIN tbl_add_unit ON tbl_add_unit.uid = tbl_checklist_history.history_unit LEFT JOIN tbl_building_floor ON tbl_building_floor.building_floor_id = tbl_checklist_history.history_floor LEFT JOIN tbl_add_floor ON tbl_add_floor.fid = tbl_building_floor.floor_id LEFT JOIN tbl_add_building_info ON tbl_add_building_info.bldid = tbl_checklist_history.histor_building LEFT JOIN tbl_add_owner ON tbl_add_unit.unit_owner_id = tbl_add_owner.ownid WHERE tbl_contract.contract_id=".$last_id." ORDER BY tbl_checklist_history.history_date DESC";
  	  	// echo $con_qry; die();
      	$result_qry = mysql_query($con_qry);        
        if($row_c_qry = mysql_fetch_array($result_qry)){
        	$blokandowner = mysql_query("SELECT tbl_add_unit.*, tbl_add_unit.unit_no AS name, tbl_add_unit.unit_image AS image FROM tbl_add_unit WHERE uid='".$row_c_qry['history_unit']."'");
          
          	$blockdetail = mysql_fetch_array($blokandowner);

        	$contr_id = $row_c_qry['contreact_ref_no'];
			$con_date = date('d-m-Y', strtotime($row_c_qry['contract_checkin'])).' - '.date('d-m-Y', strtotime($row_c_qry['contract_check_out']));
			$con_lead_id = $row_c_qry['checklist_lead_id'];
			$complex_name = $row_c_qry['complex'];
			$sub_divis_name = $row_c_qry['flr_no'];
			$unit_name = $blockdetail['name'];
			$renter_name = $row_c_qry['checklist_salutation'].' '.$row_c_qry['checklist_name'];
			$con_type = $row_c_qry['history_type'];
			$histiry_stat = $row_c_qry['history_status'];
			
			$sql = "UPDATE tbl_checklist_history SET history_status='confirmed' WHERE checlist_his_id=". $row_c_qry['checlist_his_id'];

            if (mysql_query($sql,$link)) {
              echo "Record updated successfully";
            } else {
              echo "Error updating record: " . mysql_error($link);
            }
			// $con_email = $row_c_qry['checklist__email'];
        }

		if($con_email) {
          $headers="Content-Type: text/html; charset=ISO-8859-1\r\n";
          $headers.= "MIME-Version: 1.0\r\n";
          $headers.= "From: no-reply@pay143.com \r\n";
          $logo = WEB_URL."img/286-x-98.png";

          $subject="Esmart PMS - Contract";
          $hd_ln="Greetings from EsmartPMS!!";
          $e_msg="Contract Generate Successfully!";


          $resl_e_tmp = mysql_query("SELECT * FROM email_template WHERE e_tmp_type=2 Order By e_tmp_id Desc Limit 1",$link);
          if($row_e_tmp = mysql_fetch_array($resl_e_tmp)) {
            $subject = $row_e_tmp['e_tmp_sub'];
            $hd_ln = $row_e_tmp['e_tmp_hl'];
            $e_msg = strip_tags($row_e_tmp['e_tmp_msg']);
          }

          $txt = '<div class="gj_mail" style="border: 10px solid #f79219;width: 600px;margin: auto;position: relative;background-color: white;">
              <div style="margin:10px 0px;padding: 20px;"><img src="'.$logo.'" style="width: 100%;"></div>
              <div style="padding: 20px;background-color: #14205aeb;color: white;">
                  <h4 style="color: white;margin-top: 0px;">'.$hd_ln.'</h4>

                  <p>Contract No #  : '.$contr_id.'</p>
                  <p>Contract Date  : '.$con_date.'</p>
                  <p>Lead ID  : '.$con_lead_id.'</p>
                  <p>Premises #  : '.$complex_name.'</p>
                  <p>Sub Division #  : '.$sub_divis_name.'</p>
                  <p>Unit number #  : '.$unit_name.'</p>
                  <p>Renter #  : '.$renter_name.'</p>
                  <p>Type #  : '.$con_type.'</p>
                  <p></p>

                  <div>'.$e_msg.'</div>

                  <p></p>

                  <p>Thanks !!</p>
                  <p>Any queries please contact the support team</p>
                  <p></p>
                  <p>Thanks & Regards,</p>
                  <p><a href="'.WEB_URL.'" style="color: white;">Tkpay Support Team</a></p>
              </div>
          </div>';

          // echo $txt;die;

          // mail('teamadsdev5@gmail.com',$subject,$txt,$headers);
          if(mail($con_email,$subject,$txt,$headers)) { 
            $msg="Generate & Details mail send Successfully";
          }
        }

        // Invoices of this contract follow the unit's biller profile (older paths stored the developer id).
        require_once __DIR__ . '/../invoice/unit_biller_sync.php';
        try { gateway_sync_booking_invoice_billers((int)$_POST['booking_id'], $link); }
        catch (Exception $e) { error_log('Contract biller sync failed: ' . $e->getMessage()); }
        mysql_close($link);
        $bid = $_POST['booking_id'];
		$url = WEB_URL . 'booking/booking_list_final.php?check_his_id='.$bid.'';
		header("Location: $url");

}
		else {
			//print_r($sql);
			die(mysql_error());
		}
	}
}


function NewGuid() { 
    $s = strtoupper(md5(uniqid(rand(),true))); 
    $guidText = 
        substr($s,0,8) . '-' . 
        substr($s,8,4) . '-' . 
        substr($s,12,4). '-' . 
        substr($s,16,4). '-' . 
        substr($s,20); 
    return $guidText;
}

function uploadDependentDocument($field_name, $index, $existing_file = '') {
    if (!isset($_FILES[$field_name]['error'][$index]) || $_FILES[$field_name]['error'][$index] === UPLOAD_ERR_NO_FILE) {
        return $existing_file;
    }
    if ($_FILES[$field_name]['error'][$index] !== UPLOAD_ERR_OK || $_FILES[$field_name]['size'][$index] > 5242880) {
        return $existing_file;
    }

    $extension = strtolower(pathinfo($_FILES[$field_name]['name'][$index], PATHINFO_EXTENSION));
    if (!in_array($extension, array('jpg', 'jpeg', 'png', 'pdf'))) {
        return $existing_file;
    }

    $new_filename = NewGuid() . '.' . $extension;
    if (move_uploaded_file($_FILES[$field_name]['tmp_name'][$index], ROOT_PATH . '/img/upload/' . $new_filename)) {
        return $new_filename;
    }
    return $existing_file;
}

//for image upload
function uploadImage(){
  if((!empty($_FILES["uploaded_file"])) && ($_FILES['uploaded_file']['error'] == 0)) {
    $filename = basename($_FILES['uploaded_file']['name']);
    $ext = substr($filename, strrpos($filename, '.') + 1);
    if(($ext == "jpg" && $_FILES["uploaded_file"]["type"] == 'image/jpeg') || ($ext == "png" && $_FILES["uploaded_file"]["type"] == 'image/png') || ($ext == "gif" && $_FILES["uploaded_file"]["type"] == 'image/gif')){   
      $temp = explode(".",$_FILES["uploaded_file"]["name"]);
      $newfilename = NewGuid() . '.' .end($temp);
    move_uploaded_file($_FILES["uploaded_file"]["tmp_name"], ROOT_PATH . '/img/upload/' . $newfilename);
    return $newfilename;
    }
    else{
      return '';
    }
  }
  return '';
}

//upload attachments
function add_attachments($files = null, $related_type = '', $related_id = 0, $desired_dir = null, $link = null, $status = 0) {
	
	$sql_d ="DELETE FROM `tbl_attachments` WHERE related_id='".$related_id."'";

	mysql_query($sql_d,$link);
    
	$errors= array();
	foreach($files['tmp_name'] as $key => $tmp_name ){
		$file_name 	= 	$key.$files['name'][$key];
		$file_size 	=	$files['size'][$key];
		$file_tmp 	=	$files['tmp_name'][$key];
		$file_type	=	$files['type'][$key];

		if($file_size > 2097152){
			$errors[]='File size must be less than 2 MB';
		}   
				
		$sql = "INSERT INTO tbl_attachments(attachment_name,related_type,related_id,status) values('$file_name','$related_type', '$related_id', '$status')";

		mysql_query($sql,$link);

		if(empty($errors)==true){
			if(is_dir($desired_dir)==false){
				mkdir("$desired_dir", 0700);    // Create directory if it does not exist
			}
			if(is_dir("$desired_dir/".$file_name)==false){
				move_uploaded_file($file_tmp,"../uploads/$desired_dir/".$file_name);
			}else{                  //rename the file if another one exist
				$new_dir=$desired_dir.$file_name.time();
				 rename($file_tmp,$new_dir) ;       
			}
			mysql_query($query);      
		}else{
			print_r($errors);
		}  
	}
}


function upload_file($files = null, $desired_dir = null) {
	
		$file_name 	= 	time().$files['name'];
		$file_size 	=	$files['size'];
		$file_tmp 	=	$files['tmp_name'];
		$file_type	=	$files['type'];

		if($file_size > 5097152){
			$errors[]='File size must be less than 5 MB';
		}

		if(empty($errors)==true){
			if(is_dir($desired_dir)==false){
				mkdir("$desired_dir", 0700);    // Create directory if it does not exist
			}
			if(is_dir("$desired_dir/".$file_name)==false){
				move_uploaded_file($file_tmp,"../uploads/$desired_dir/".$file_name);
			}else{                  //rename the file if another one exist
				$new_dir=$desired_dir.$file_name.time();
				rename($file_tmp,$new_dir);       
			}
			return $file_name;
		}else{
			return '';
		}
}



 if(isset($_GET['id']) && $_GET['id'] != '') {
	$result = mysql_query("SELECT a.*,b.*,c.*,d.*,e.* FROM tbl_checklist_history a left join tbl_contract e on e.contract_booking_id = a.checlist_his_id left join tbl_call_checklist b on b.call_checklist_id = a.checklist_forin_id left join tbl_add_employee c on c.eid = b.employee left join tbl_add_agency d on d.fid = b.agency where a.checlist_his_id='".(int)$_GET['id']."'",$link);


  	while($row = mysql_fetch_array($result)){
		// The page performs additional database loops before the preview modal.
		// Keep the selected lead intact for that modal instead of relying on $row.
		$contract_preview_row = $row;
		$unit_profile_id = 0;
		/*
		 * A checklist history can still carry its original rental value even
		 * when the lead was created as an SCON deal.  The lead's deal_type is
		 * the authoritative source for the contract classification.
		 */
		$contract_type_lc = $gatewayCreateContractType($row);
		$is_rental_contract = in_array($contract_type_lc, array('rental', 'rent'));
		$is_scon_contract = in_array($contract_type_lc, array('deal', 'sale', 'scon'));
		$is_auto_invoice_contract = in_array($contract_type_lc, array('rental', 'rent', 'owner'));
		$contract_type_for_form = $is_scon_contract ? 'deal' : ($is_rental_contract ? 'rental' : $contract_type_lc);
        $create_biller_unit = (int)$row['history_unit'];
        $create_biller_state = null;
        if ($create_biller_unit && gateway_contract_billing_unit($create_biller_unit, $link, $gatewayCreateUnitScope)) {
            $create_biller_state = gateway_contract_unit_biller_state($create_biller_unit, $contract_type_for_form, $link, 0, false, true);
        }


?>
<!-- Content Header (Page header) -->

			<section class="content-header" style="margin-bottom: 22px;">
			  <h1><?php echo 'Add New Contract';?></h1>
			  <ol class="breadcrumb">
			    <li><a href="<?php echo WEB_URL?>dashboard.php"><i class="fa fa-dashboard"></i><?php echo $_data['home_breadcam'];?></a></li>
			    <li class="active"><?php echo 'Contract Information';?></li>
			    <li class="active"><?php echo 'Add Contract';?></li>
			  </ol>
			  <div class="topbackplusadd"> 
			    	<a class="btn btn-primary" title="" data-toggle="tooltip" href="<?php echo WEB_URL; ?>rent_contract/rent_cont_list.php" data-original-title="<?php echo $_data['back_text'];?>">
			    				<i class="fa fa-reply"></i>
			    			</a> 
			  </div>
			</section>
			<!-- Main content -->

			 
			    		
			
				<div class="fullbodycontainer">
				<?php if(isset($_GET['error']) && $_GET['error'] === 'invoice_date') { ?>
					<div class="alert alert-danger" role="alert">Please enter a valid invoice date for every invoice row before generating the contract.</div>
				<?php } ?>
				<?php if(isset($_GET['error']) && $_GET['error'] === 'contract_dates') { ?>
					<div class="alert alert-danger" role="alert">Please enter valid contract start and end dates before generating the contract.</div>
				<?php } ?>
				<?php if(isset($_GET['error']) && $_GET['error'] === 'active_rental_contract') { ?>
					<div class="alert alert-danger" role="alert">This unit already has an overlapping active rental contract. Only one rental contract may be active at a time.</div>
				<?php } ?>
				<form id="gatewayContractForm" onSubmit="return validateMe();" action="" method="post" enctype="multipart/form-data">
					<input type="hidden" id="is_rental_contract_flag" value="<?php echo $is_rental_contract ? '1' : '0'; ?>">
					<input type="hidden" id="is_auto_invoice_contract_flag" value="<?php echo $is_auto_invoice_contract ? '1' : '0'; ?>">
				    
				    <input type="hidden" name="checlist_his_id" value="<?php echo $_GET["id"];?>">
				<input type="hidden" name="booking_id" value="<?php echo $row['checlist_his_id'];?>">
				<input type="hidden" name="employee_id" value="<?php echo $row['employee'];?>">
				<input type="hidden" name="agent_id" value="<?php echo $row['agency'];?>">
				<input type="hidden" name="pre_owner_id" value="<?php echo $row['ownid'];?>">
				<input type="hidden" name="entity_type" value="<?php echo 'unit' ?>">
				<input type="hidden" name="entity_id" value="<?php echo $row['history_unit'];?>">
				<section class="content contractnewclass">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title"><?php echo 'Lead Plan Details';?>

				    		

				    		</h4>
							<div class="box box-info leadbox">
								<div class="insiderows">
									
					        		<div class="col-xs-4 form-group">
					            		<label>Lead Id :</label>
					           			<?php echo $contract_preview_row['checklist_lead_id'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Employee Name :</label>
					           			<?php echo $contract_preview_row['e_name'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Person Name :</label>
					           			<?php echo $contract_preview_row['checklist_salutation'].' '.$contract_preview_row['checklist_name'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Contact No :</label>
					           			<?php echo $contract_preview_row['checklist_contact_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Email :</label>
					           			<?php echo $contract_preview_row['checklist__email'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Agent :</label>
					           			<?php echo $contract_preview_row['floor_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Contract Type :</label>
					            		<input type="hidden" name="contract_type" value="<?php echo $contract_type_for_form;?>">

					            		<?php echo $contract_preview_row['history_type'];?>
					        			
							    	</div>

				        		</div>



							</div>
						</div>
					</div>
				</section>

				<section class="content">
					<div class="row">

						<?php 
							$unit_details = '';
							$billing_unit_context = mysql_query("SELECT u.unit_no, u.price, u.unit_sale_price, b.name AS complex_name, f.floor_no FROM tbl_add_unit u LEFT JOIN tbl_building_floor bf ON bf.building_floor_id=u.building_floor_id LEFT JOIN tbl_add_floor f ON f.fid=bf.floor_id LEFT JOIN tbl_add_building_info b ON b.bldid=bf.building_id WHERE u.uid='".(int)$row['history_unit']."'", $link);
							$billing_unit_row = $billing_unit_context ? mysql_fetch_array($billing_unit_context) : array();
							if(!empty($billing_unit_row['complex_name'])) $unit_details = $billing_unit_row['complex_name'];
							if(!empty($billing_unit_row['floor_no'])) $unit_details .= ($unit_details ? ', ' : '') . $billing_unit_row['floor_no'];
							if(!empty($billing_unit_row['unit_no'])) $unit_details .= ($unit_details ? ', ' : '') . $billing_unit_row['unit_no'];
							$billing_from_default = !empty($row['contract_checkin']) ? $row['contract_checkin'] : (!empty($row['history_from_date']) ? $row['history_from_date'] : date('Y-m-d'));
							$billing_to_default = !empty($row['contract_check_out']) ? $row['contract_check_out'] : (!empty($row['history_to_date']) ? $row['history_to_date'] : '');
							$billing_rent_default = isset($row['monthly_contract_rent']) && $row['monthly_contract_rent'] !== '' ? $row['monthly_contract_rent'] : (isset($billing_unit_row['price']) ? $billing_unit_row['price'] : '');

							$modal_row = $contract_preview_row;
							// A new contract has no tbl_contract row yet, so entity_type is
							// not available from the left join. This page is always opened for
							// the selected history unit.
							$selected_entity_type = 'unit';
							if($selected_entity_type=="complex")
								{
									//echo $row['booking_block_id'];

									  $sqlentity = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_building_floor left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_unit.unit_owner_id = tbl_add_owner.ownid  WHERE uid='".$row['history_unit']."'");
								}
								else if($selected_entity_type=="floor")
								{

									$sqlentity = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_building_floor left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_unit.unit_owner_id = tbl_add_owner.ownid  WHERE uid='".$row['history_unit']."'");
								}
								else if($selected_entity_type=="unit")
								{

									 $sqlentity = mysql_query("SELECT tbl_add_unit.*,tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_add_unit left join tbl_building_floor on tbl_add_unit.building_floor_id = tbl_building_floor.building_floor_id left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_unit.unit_owner_id = tbl_add_owner.ownid  WHERE uid='".$row['history_unit']."'");
								}
						?>



				  		<div class="col-md-12 alignmentinside2">
				    		<div class="contractnewclass">
				    			<h4 class="box-title">
				    				<?php echo 'Unit Details';?>
				    				
				    				<button type="button" class="pull-right gj_edit_ud" id="gj_edit_ud">Edit</button>
				    			</h4>
								<div class="box box-info leadbox">
									<div class="insiderows">
									<?php
										
										if($selected_entity_type=="complex")
											{ 
												$orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-6 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								        		
								<div class="col-xs-6 form-group">
								<label>Owner :</label>
								<?php
								$orows['unit_owner_id'] = isset($orows['unit_owner_id']) ? (int)$orows['unit_owner_id'] : 0;
								if($orows['unit_owner_id'] <= 0 && isset($row['ownid']) && (int)$row['ownid'] > 0) {
									$orows['unit_owner_id'] = (int)$row['ownid'];
								}
								if($orows['unit_owner_id'] <= 0 && isset($row['owner']) && (int)$row['owner'] > 0) {
									$orows['unit_owner_id'] = (int)$row['owner'];
								}
								if(!isset($orows['ownername']) && isset($row['ownername']) && !empty($row['ownername'])) {
									$orows['ownername'] = $row['ownername'];
								}
								$unit_owner_biller_name = $resolve_unit_owner_biller_name($orows, $link);
								$owner_id_new_value = isset($orows['unit_owner_id']) ? (int)$orows['unit_owner_id'] : 0;

								echo $unit_owner_biller_name;
								if($orows['unit_owner_type'] == '0') {
								?>
								<input type="hidden" name="owner_typesnew" value="1">
								<input type="hidden" name="owner_id_new" value="<?php echo $owner_id_new_value; ?>">
								<?php
								} else {
								?>
								<input type="hidden" name="owner_typesnew" value="2">
								<input type="hidden" name="owner_id_new" value="<?php echo $owner_id_new_value; ?>">
								<?php } ?>
								<div class="col-xs-6 form-group">
									<label>Secretary Name :</label></label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secrataty Mobile :</label>
								           			<?php echo $orows['secrataty_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Name :</label>
								           				<?php echo $orows['moderatorname']; ?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Mobile</label>
								           			<?php echo $orows['moderator_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Security Mobile :</label>
								           			<?php echo $orows['security_guard_mobile'];?>
								        		</div>

								        		<div class="col-xs-12 form-group">
								            		<label>Address :</label>
								           				<?php echo $orows['address']; ?>
								        		</div>
								        		
								        		<div class="col-xs-6 form-group">
								            		<label>In House :</label>
							           				
							           				<select name="inhouse_status">
								           				<option value="1"> Yes </option>
								           				<option selected value="2"> No </option>
								           			</select>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>House Keeping  :</label>
							           				
											<select name="house_keep_status" class="contract-service-status">
								           				<option value="1"> Yes </option>
								           				<option selected value="2"> No </option>
											</select>
										</div>
										<div class="col-xs-12 form-group contract-service-days" data-service="house_keep_status" style="display:none;"><label>House Keeping Days :</label><?php foreach (array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') as $service_day) { ?><label style="margin-right:12px;"><input type="checkbox" name="house_keep_days[]" value="<?php echo $service_day; ?>"> <?php echo $service_day; ?></label><?php } ?></div>
										<div class="col-xs-6 form-group"><label>Laundry :</label><select name="laundry_status" class="contract-service-status"><option value="1">Yes</option><option value="2" selected>No</option></select></div>
										<div class="col-xs-12 form-group contract-service-days" data-service="laundry_status" style="display:none;"><label>Laundry Days :</label><?php foreach (array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') as $service_day) { ?><label style="margin-right:12px;"><input type="checkbox" name="laundry_days[]" value="<?php echo $service_day; ?>"> <?php echo $service_day; ?></label><?php } ?></div>

										<?php	}
										else if($selected_entity_type=="unit") {
											$orows = mysql_fetch_array($sqlentity);
										?>
											<div class="col-xs-12 form-group"><label>Complex Name :</label> <?php echo $orows['name']; ?></div>
											<div class="col-xs-6 form-group"><label>Sub division :</label> <?php echo $orows['floor_no']; ?></div>
											<div class="col-xs-6 form-group"><label>Unit :</label> <?php echo $orows['unit_no']; ?></div>
											<div class="col-xs-6 form-group"><label>Owner :</label>
											<?php
											if($orows['unit_owner_type']=='0') {
												$resultdeveloper = mysql_query("SELECT name FROM tbl_add_admin WHERE aid='".$orows['ownername']."'", $link);
												$rowdev = mysql_fetch_array($resultdeveloper);
												echo $rowdev['name'];
											} else {
												echo $orows['o_name'];
											}
											?>
											</div>
											<input type="hidden" name="owner_id_new" value="<?php echo isset($orows['unit_owner_id']) ? (int)$orows['unit_owner_id'] : 0; ?>">
											<input type="hidden" name="owner_typesnew" value="<?php echo isset($orows['unit_owner_type']) && (string)$orows['unit_owner_type'] === '0' ? '1' : '2'; ?>">
											<div class="col-xs-6 form-group"><label>Secretary Name :</label> <?php echo $orows['secretaryname']; ?></div>
											<div class="col-xs-6 form-group"><label>Secretary Mobile :</label> <?php echo $orows['secrataty_mobile']; ?></div>
											<div class="col-xs-6 form-group"><label>Moderator Name :</label> <?php echo $orows['moderatorname']; ?></div>
											<div class="col-xs-6 form-group"><label>Moderator Mobile :</label> <?php echo $orows['moderator_mobile']; ?></div>
											<div class="col-xs-6 form-group"><label>Security Mobile :</label> <?php echo $orows['security_guard_mobile']; ?></div>
											<div class="col-xs-12 form-group"><label>Address :</label> <?php echo $orows['address']; ?></div>
										<?php }


										 ?>
                                        <?php if ($create_biller_state) { ?>
                                            <div class="col-xs-6 form-group">
                                                <label for="contract_unit_biller">Biller Profile</label>
                                                <input type="hidden" name="contract_biller_unit" value="<?php echo $create_biller_unit; ?>">
                                                <select id="contract_unit_biller" name="contract_unit_biller" class="form-control"<?php echo $create_biller_state['assigned'] ? ' disabled' : ''; ?>>
                                                    <?php if ($create_biller_state['assigned']) {
                                                        $assigned_biller = gateway_contract_biller_tax_profile($create_biller_state['biller'], $link);
                                                        $assigned_name = $create_biller_state['biller'] ? $assigned_biller['billerName'] : 'Assigned profile unavailable';
                                                    ?>
                                                        <option><?php echo htmlspecialchars($assigned_name, ENT_QUOTES, 'UTF-8'); ?></option>
                                                    <?php } else { ?>
                                                        <option value=""><?php echo $create_biller_state['options'] ? 'Select biller profile' : 'No biller profiles available'; ?></option>
                                                        <?php foreach ($create_biller_state['options'] as $option) { ?>
                                                            <option value="<?php echo $option['id']; ?>"><?php echo htmlspecialchars($option['profile']['billerName'], ENT_QUOTES, 'UTF-8'); ?></option>
                                                        <?php } ?>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        <?php } ?>
											<?php if($selected_entity_type == "unit") { ?>
										<div class="col-xs-6 form-group">
											<label>House Keeping :</label>
											<select name="house_keep_status" class="contract-service-status">
												<option value="1">Yes</option>
												<option value="2" selected>No</option>
											</select>
										</div>
										<div class="col-xs-12 form-group contract-service-days" data-service="house_keep_status" style="display:none;">
											<label>House Keeping Days :</label>
											<?php foreach (array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') as $service_day) { ?><label style="margin-right:12px;"><input type="checkbox" name="house_keep_days[]" value="<?php echo $service_day; ?>"> <?php echo $service_day; ?></label><?php } ?>
										</div>
										<div class="col-xs-6 form-group">
											<label>Laundry :</label>
											<select name="laundry_status" class="contract-service-status">
												<option value="1">Yes</option>
												<option value="2" selected>No</option>
											</select>
										</div>
										<div class="col-xs-12 form-group contract-service-days" data-service="laundry_status" style="display:none;">
											<label>Laundry Days :</label>
											<?php foreach (array('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') as $service_day) { ?><label style="margin-right:12px;"><input type="checkbox" name="laundry_days[]" value="<?php echo $service_day; ?>"> <?php echo $service_day; ?></label><?php } ?>
										</div>
									<?php } ?>
									</div>
								</div>
							</div>
						</div>

				<div class="col-md-12 alignmentinside2 anhhjdjddz">
					<div class="contractnewclass fitheightzzz">
						<h4 class="box-title insidecolstyle">Contract Unit History</h4>
						<div class="box box-info leadbox"><div class="row"><div class="col-md-12">
						<?php
						$history_contract_id = !empty($row['contract_id']) ? (int)$row['contract_id'] : 0;
						$unit_history_rows = false;
						if($history_contract_id > 0) $unit_history_rows = mysql_query("SELECT cuh.*, u.unit_no FROM contract_unit_history cuh LEFT JOIN tbl_add_unit u ON u.uid=cuh.unit WHERE cuh.contract_id='".$history_contract_id."'", $link);
						if($unit_history_rows && mysql_num_rows($unit_history_rows) > 0) { while($unit_history = mysql_fetch_array($unit_history_rows)) { ?>
							<div class="col-md-3 form-group"><label>Unit :</label> <?php echo htmlspecialchars($unit_history['unit_no'], ENT_QUOTES, 'UTF-8'); ?></div>
							<div class="col-md-3 form-group"><label>From :</label> <?php echo htmlspecialchars($unit_history['date_from'], ENT_QUOTES, 'UTF-8'); ?></div>
							<div class="col-md-3 form-group"><label>To :</label> <?php echo htmlspecialchars($unit_history['date_to'], ENT_QUOTES, 'UTF-8'); ?></div>
						<?php } } else { ?>
							<div class="col-md-4 form-group"><label>Unit :</label> <?php echo htmlspecialchars(isset($billing_unit_row['unit_no']) ? $billing_unit_row['unit_no'] : '', ENT_QUOTES, 'UTF-8'); ?></div>
							<div class="col-md-4 form-group"><label>From :</label> <?php echo htmlspecialchars($billing_from_default, ENT_QUOTES, 'UTF-8'); ?></div>
							<div class="col-md-4 form-group"><label>To :</label> <?php echo htmlspecialchars($billing_to_default, ENT_QUOTES, 'UTF-8'); ?></div>
						<?php } ?>
						</div></div></div>
					</div>
				</div>

				<div class="col-md-12 gj_billcyc_main_sec alignmentinside2 anhhjdjddz" <?php echo $is_rental_contract ? '' : 'style="display:none;"'; ?>>
				    		<div class="contractnewclass minhightright fitheightzzz">
				    			<h4 class="box-title insidecolstyle">
				    				Billing Cycle
				    				
				    				<button type="button" class="pull-right createrowutil" id="gj_createrow_billingcyc">ADD</button>
				    				<!-- <button type="button" class="pull-right delete-row" id="gj_deleterow_billingcyc">Delete</button> -->
				    			</h4>
								<div class="box box-info">
									<div class="row">
										<div class="col-md-12">
											<div class="gj_mul_bill_cyc_sec">
												<div class="gj_mul_bill_cyc_div row">
			        								<div class="gj_mul_bill_del_chk col-md-1">
			        									<label>#</label>
						        						<input type="checkbox" name="billcyclecheck[]" class="gj_billcyclecheck">
						        						<input type="hidden" name="billing_id[]" value="" >
					        						</div>

					        						<div class="gj_mul_bill_daily_rate_chk col-md-1">
			        									<label>Daily Rate</label>
						        						<input type="checkbox" name="hdn_daily_rate[]" <?php if($row['daily_rate'] == 1) { echo "checked"; } ?> class="gj_hdn_daily_rate">
						        						<input type="hidden" name="billing_daily_rate[]" value="2" class="gj_billing_daily_rate">
					        						</div>

					        						<div class="gj_mul_billing_unit_no_div col-md-2">
					        							<label>Unit No</label>
								           				<input class="gj_billing_unit_no"  type="text" readonly name="billing_unit_no[]" value="<?php echo $unit_details; ?>">
					        						</div>

					        						<div class="gj_mul_billing_from_div col-md-2">
					        							<label>From</label>
									            		<input class="gj_billing_from"  type="date" name="billing_from[]" min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($billing_from_default, ENT_QUOTES, 'UTF-8'); ?>">
					        						</div>

					        						<div class="gj_mul_billing_to_div col-md-2">
					        							<label>To</label>
									            		<input class="gj_billing_to"  type="date" name="billing_to[]" value="<?php echo htmlspecialchars($billing_to_default, ENT_QUOTES, 'UTF-8'); ?>">
					        						</div>

					        						<div class="gj_mul_billing_mcr_div col-md-2">
					        							<label class="gj_rent_dm_label">Rent Per Month</label>
									            		<input class="gj_billing_mcr"  type="text" name="billing_monthly_contract_rent[]" value="<?php echo htmlspecialchars($billing_rent_default, ENT_QUOTES, 'UTF-8'); ?>">
					        						</div>

					        						<div class="gj_mul_billing_remark_div col-md-2">
					        							<label>Remarks</label>
								           				<input class="gj_billing_remark"  type="text" name="billing_remark[]" value="">
					        						</div>

					        						<div class="gj_mul_billing_active_div col-md-2">
					        							<label>Set as Active</label>
					        							<input type="checkbox" checked name="billing_active[]" class="gj_billing_active">

								           				<input type="hidden" name="is_active[]" class="gj_b_active" value="1">
					        						</div>

					        						<div class="gj_mul_billing_status_div col-md-2">
					        							<label>Status</label>

								           				<input type="text" readonly name="bill_sts[]" class="gj_bill_sts" value="Open">
					        						</div>
			        							</div>
											</div>
										</div>
									</div>
										
									<div class="insiderows">
										<!--<div id="existingcontactnewcontainer">
										
								            <?php if($row['history_type']=='rental'){ ?>		
												<input name="customer_type" type="hidden" value="4">
											<?php }else if($row['history_type']=='deal'){ ?>
												<input name="customer_type" type="hidden" value="2">
											<?php } ?>
								           			
								        <div class="col-xs-6 form-group">
								            		<label>
								            			<?php if($row['history_type']=='rental'){ ?>Renter : 
								            		<?php }else if($row['history_type']=='deal'){ ?>
								            		
								            			Owner :

								            		<?php } ?>	
								            		</label>
								           			<select name="owner_or_renter" required="">
								           				<option value="">
								           					Select
								           				</option>

								           			<?php if($row['history_type']=='rental'){ 

								           				$renter = mysql_query("SELECT tbl_add_rent.rid AS customerid,tbl_add_rent.r_full_name AS customername FROM tbl_add_rent",$link); ?>

								           				<?php while($row12=mysql_fetch_object($renter))
																	{ ?>
																	  <option value="<?php echo $row12->customerid;?>"><?php echo $row12->customername;?></option>
																	<?php }	?>



								            		<?php }else if($row['history_type']=='deal'){ 
								            		

								            			$ownerss = mysql_query("SELECT tbl_add_owner.ownid AS customerid,tbl_add_owner.o_name AS customername FROM tbl_add_owner",$link);

								            			 while($row13=mysql_fetch_object($ownerss))
																{ ?>
																  <option value="<?php echo $row13->customerid;?>"><?php echo $row13->customername;?></option>
																<?php }

								            			
								            			?>
								            		<?php } ?>	
								           				
								           			</select>
								        </div>

								    </div>-->
								    	<div class="gj_billcycle_div_sec">
									        <div class="col-xs-6 form-group sale" >
							            		<label>28 days Rent Value</label>
							           			<input type="number" name="rent_value_28"  class="gj_rent_value_28" readonly>
									        </div>

									        <div class="col-xs-6 form-group sale" >
							            		<label>29 days Rent Value</label>
							           			<input type="number" name="rent_value_29"  class="gj_rent_value_29" readonly>
									        </div>

									        <div class="col-xs-6 form-group sale" >
							            		<label>30 days Rent Value</label>
							           			<input type="number" name="rent_value_30"  class="gj_rent_value_30" readonly>
									        </div>

									        <div class="col-xs-6 form-group sale" >
							            		<label>31 days Rent Value</label>
							           			<input type="number" name="rent_value_31"  class="gj_rent_value_31" readonly>
									        </div>
								        </div>

								        <?php if($is_rental_contract) { ?>
								        <div class="col-xs-6 form-group sale" >
						            		<label>Billing Cycle</label>
						           			<select class="inputrequired gj_billing_cycle_select"  name="billing_cycle">
						           				<option value="">
						           					Select
						           				</option>
						           				<?php 
						           					$billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle",$link);
						           				 						           				
						           				while($billingcrow=mysql_fetch_object($billingcycle))
													{ ?>
														<option <?php if($billingcrow->tbl_billing_id == 1){ echo 'selected'; } ?> value="<?php echo $billingcrow->tbl_billing_id;?>"><?php echo $billingcrow->tbl_billing_name;?></option>
												<?php }  ?>
						           				
						           			</select>

						           			<input class="inputrequired gj_contract_bill_sts"  type="hidden" name="contract_bill_sts" value="Open">

						           			<input class="inputrequired gj_contract_unit_no"  type="hidden" value="<?php echo $unit_details; ?>" name="contract_unit_no">
										<?php } ?>

						           			<input class="inputrequired gj_contract_checkin"  type="hidden" value="<?php echo date('Y-m-d'); ?>" name="checkin">

											<input class="inputrequired gj_contract_check_out" type="hidden" name="checkout">

											<input class="gj_monthly_contract_rent" type="hidden" value="" name="monthly_contract_rent">

						           			<input class="gj_con_remark" type="hidden" value="" name="remarks">

											<input type="hidden" name="sale_or_rent_amount" required="" value="0">

											<input type="hidden" name="daily_rate" value="2" class="gj_daily_rate">
								        </div>

								        <div class="col-xs-6 form-group" >
						            		<label>Available Credit Limit</label>

						           			<input type="text" value="0.00" name="available_credit_limit"  class="gj_available_credit_limit">
						        		</div>

								        <!-- <div class="col-xs-6 form-group">
						            		<label>

						            			<?php if($row['history_type']=='rental'){ ?>Rent Per Period : 
						            		<?php }else if($row['history_type']=='deal'){ ?>
						            		
						            			Sale Amount :

						            		<?php } ?>	

						            		</label>
								        </div> -->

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
				    			<?php echo 'General Information';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">
									<div class="col-xs-4 form-group">
					            		<label>Deposit :</label>
					           			<select name="deposit_avilable">
					           				<option value="2">
					           					No
					           				</option>

					           				<option value="1">
					           					Yes
					           				</option>
					           			</select>
							        </div>

										 <div class="col-xs-4 form-group">
								            		<label>Deposit Amount :</label>
													<input type="number" min="0" step="0.01" class="gj_contract_deposit" value="<?php echo isset($row['contract_deposit']) && $row['contract_deposit'] !== '' ? htmlspecialchars($row['contract_deposit'], ENT_QUOTES, 'UTF-8') : '0.00'; ?>" name="deposit_amount" >
								        </div>

					        			<div class="col-xs-4 form-group">
								            		<label>Contract Date :</label>
								           			<input type="date" name="contract_date" value="<?php echo date('Y-m-d'); ?>">
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Contract Place :</label>
								           			<input type="text" name="contract_place" maxlength="30">
								        </div>

								        <div class="col-xs-4 form-group">
								            		<label>Template :</label>
								           			<select name="template">
								           				<option value="">
								           					Select
								           				</option>

								           		<?php 
								           					$templateids = gateway_contract_templates($contract_type_for_form, 0, $link);
								           				 						           				
								           				while($templateids && ($templates=mysql_fetch_object($templateids)))
															{ ?>
		  													<option value="<?php echo $templates->template_id;?>"><?php echo htmlspecialchars($templates->template_name,ENT_QUOTES,'UTF-8');?></option>
														<?php }  ?>




								           				
								           			</select>
								        </div>

								        <div class="col-xs-4 form-group">
						            		<label>Contract Template Language :</label>
						           			<select name="contract_template_lang">
						           				<option value="1">
						           					English
						           				</option>
						           				<option value="2">
						           					Chinese 
						           				</option>
						           			</select>
								        </div>

								        <div class="col-xs-4 form-group">
						            		<label>Status :</label>
						           			<select name="c_status">
						           				<option value="1">
						           					Open
						           				</option>
						           				<option value="2">
						           					Ended
						           				</option>
						           				<option value="3">
						           					Closed
						           				</option>
						           			</select>
								        </div>

								        <div class="col-xs-4 form-group">
						            		<label>Deposit Return :</label>
						           			<select name="deposit_return">
						           				<option value="2">
						           					No
						           				</option>
						           				<option value="1">
						           					Yes
						           				</option>
						           			</select>
								        </div>
								        
								        <div class="col-xs-4 form-group sale" >
						            		<label>Name of the Guest</label>
						           			<input class="gj_guest_name" type="text" name="guest_name">
								        </div>
								        <div class="col-xs-4 form-group">
						            		<label>Tax Applicable :</label>
						           			<select name="tax_applicable">
						           			    <option value="1">
						           					Yes
						           				</option>
						           				<option value="0">
						           					No
						           				</option>
						           			
						           			</select>
								        </div>

								        <div class="col-xs-4 form-group">
						            		<label>RRM - Room Remark :</label>
						           			<select name="rrm_sts_id" class="gj_rrm_sts_id">
						           				<option value="0"> Select RRM</option>

					           					<?php $rrm_ids = mysql_query("SELECT room_remak_status.* FROM room_remak_status",$link);
						           				 						           				
					           					while($rrms=mysql_fetch_object($rrm_ids)) { ?>
														<option value="<?php echo $rrms->rrm_sts_id;?>"><?php echo $rrms->rrm_status_name.' - '.$rrms->rrm_status_code;?></option>
												<?php }  ?>
						           			</select>
								        </div>

								        <div class="col-xs-4  form-group">
								            <label for="Prsnttxtarea">Upload Image :</label>
								            <img class="form-control" src="<?php echo $image_emp; ?>" style="height:100px;width:100px;" id="output"/>
								            <input type="hidden" name="img_exist" value="<?php //echo $img_track; ?>" />
								            <span class="btn btn-file btn btn-primary"><?php echo $_data['upload_image'];?>
								            <input type="file" name="uploaded_file" onchange="loadFile(event)" />
								            </span> 

								            <p class="gj_note_data">Image must be 200 * 120 dimension</p>
							          	</div>
				        		</div>



							</div>
						</div>
					</div>
				</section>
				<section class="content contractnewclass gj_msg_rems" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">				    		
				    		<h4 class="box-title">
				    			<?php echo 'Message and Remarks';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">
									<div class="col-xs-12 form-group">
					            		<label>Message :</label>
					           			<textarea class="gj_contract_message" name="contract_message"></textarea>
							        </div>

							        <div class="col-xs-12 form-group">
					            		<label>Remarks :</label>
					           			<textarea class="gj_contract_remarks" name="contract_remarks"></textarea>
							        </div>
				        		</div>
							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_dep_div_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Deposit History';?>
				    			<button type="button" class="pull-right" id="gj_createrow_dep_his">ADD</button>
				    			<!-- <button type="button" class="pull-right" id="delete-rowpayment">Delete</button> -->
				    			<!-- <a href="<?php echo $down_url; ?>" target="_blank" class="gj_dwn_recp_ahref"><button type="button" class="pull-right" id="gj_dwn_recp">Download Receipt</button></a> -->
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_dep_his_main_div">
					        		<?php $dh_i = 1; ?>

					        		<div class="gj_rowsfordep_his">
										<!---<input type="checkbox" name="record[]">-->
										<!-- <div class="col-xs-1 form-group">
											<label>#</label>
											<span class="floatinputcheck">
												<input type="checkbox" name="depcheck[]">
											</span>
						        		</div> -->

						        		<div class="col-xs-2 form-group">
											<label>Sl.No</label>
											<p class="gj_dh_sl_no"><?php echo $dh_i; ?></p>
						        		</div>

						        		<div class="col-xs-2 form-group">
						        			<label>Date</label>
						            		<input type="date" placeholder="Date" name="deposit_date[]" class="deposit_date" value="<?php echo date('Y-m-d'); ?>">
											
											<input type="hidden" name="depeditid[]" value="" >
						        		</div>

						        		<div class="col-xs-2 form-group">
						        			<label>Description</label>
						            		<input type="text" placeholder="Description" name="deposit_desc[]" class="deposit_desc" value="">
						        		</div>

						        		<div class="col-xs-2 form-group">
						        			<label>Payment Method</label>
						        			
														<select  name="deposit_pay_method[]" class="deposit_pay_method">
								                                <?php echo $pay_med; ?>
				                            </select>
						        		</div>

						        		<div class="col-xs-2 form-group">
						        			<label>Amount</label>
						            		<input type="text" name="depodit_amount[]" placeholder="Amount" class="depodit_amount" value="">
						        		</div>

						        		<div class="col-xs-2 form-group">
						        			<label>Action</label>
						            		
						            		<select name="deposit_action[]" class="deposit_action">
						            			<option value="1"> Add </option>
						            			<option value="2"> Subtract </option>
						            		</select>
						        		</div>
					        		</div>
				        		</div>
							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_pay_div_sec" style="float:none;">
    <div class="row">
        <div class="col-md-12 insidecolstyle">

            <div class="col-sm-12" style="font-weight: bold; color: white; background-color: #364978;">
                <div class="col-sm-3">
                    <h4 class="box-title">Auto Invoice</h4>
                </div>
                <div class="col-sm-3">
                    <h4 class="box-title">
                        Enable Auto Invoice
                    </h4>
                </div>

                <div class="col-sm-1">
                    <input type="hidden" name="enable_auto_invoice" value="0">
                    <input type="checkbox" id="autoInvoiceCheckbox" name="enable_auto_invoice" value="1">
                </div>

                <div class="col-sm-5">
                    <button type="button" class="pull-right" id="createrowpayment" style="top: 0;">ADD</button>
                    <button type="button" class="pull-right" id="delete-rowpayment" style="top: 0;">Delete</button>
                </div>
            </div>

            <div class="box box-info">
                <div class="insiderows" id="insiderowspaymentinsertdiv">

                    <div class="gj_payment_tits">

                       
                        <div class="gj_col_div form-group">
                            Invoice Date
                        </div>
                        <div class="gj_col_div form-group">
                            Invoice Due Date
                        </div>
                        <div class="gj_col_div form-group">
                            Item Date
                        </div>
                        <div class="gj_col_div form-group">
                            Item Type
                        </div>
                        <div class="gj_col_div form-group">
                            Item
                        </div>
                        <div class="gj_col_div form-group">
                            Description
                        </div>
                        <div class="gj_col_div form-group">
                            Units
                        </div>
                        <div class="gj_col_div form-group">
                            Rate
                        </div>
                        <div class="gj_col_div form-group">
                            Total
                        </div>
                        <div class="gj_col_div form-group">
                            Recurring monthly
                        </div>
                        
                    </div>

                        <div class="rowsforpaymentmanagement">
                            <div class="col-xs-2 gj_col_div form-group" style="width: 3.667%;">
                                <span class="floatinputcheck">
                                    <input type="checkbox" name="paymentcheck" class="paymentcheck">
                                </span>
                            </div>


                            <div class="gj_col_div form-group">
                                <input type="date" min="<?php echo date("Y-m-d"); ?>" value="<?php echo date('Y-m-d'); ?>" name="invoice_date[]" class="invoice_date" placeholder="Invoice Date" <?php echo $is_auto_invoice_contract ? 'required' : ''; ?>>
                            </div>

                            <div class="gj_col_div form-group">
                                <input type="date" name="invoice_due_date[]" min="<?php echo date("Y-m-d"); ?>" value="<?php echo date('Y-m-d'); ?>" class="invoice_due_date" placeholder="Invoice Due Date">
                            </div>

                            <div class="gj_col_div form-group">
                                <input type="date" name="item_date[]" value="<?php echo date('Y-m-d'); ?>" class="item_date" placeholder="Item Date">
                            </div>

                            <div class="gj_col_div form-group">
                                <select name="item_type[]" class="item_type gj_inv_itm_type">
                                    <?php
                                    $inv_itm_types = array('Utility','Payment'); 
                                    foreach($inv_itm_types as $iit) {
                                        echo '<option value="'.$iit.'"> '.$iit.' </option>';
                                    } ?>
                                </select>
                            </div>

                            <div class="gj_col_div form-group">
                                <select class="gj_inv_itm" name="invoice_item[]">
                                    <?php
                                    $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types", $link);
                                    while($rows = mysql_fetch_array($payment)) {
                                        echo '<option value="'.$rows['payment_type_id'].'"> '.$rows['type_name'].' </option>';
                                    } ?>
                                </select>
                            </div>

                            <div class="gj_col_div form-group">
                                <input type="text" class="notesforpayment" name="notesforpayment[]" placeholder="Description">
                            </div>

                            <div class="gj_col_div form-group">
                                <input type="text" name="units[]" placeholder="Units" class="units gj_inv_itm_unit">
                            </div>

                            <div class="gj_col_div form-group">
                                <input type="text" name="rate[]" class="rate gj_inv_itm_rate" placeholder="Rate">
                            </div>

                            <div class="gj_col_div form-group">
                                <input type="text" name="total[]" class="total gj_inv_itm_total" placeholder="Total">
                            </div>

                            <div class="gj_col_div form-group">
                                <select class="yes_no" name="yes_no[]">
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                            </div>
                            <div class="gj_col_div form-group">
                                <input type="number" name="recurring_frequency[]" min="1" max="1200" value="12" aria-label="Recurring Frequency (months)">
                                <input type="text" name="invoice_day[]" class="total gj_inv_itm_total" placeholder="Invoice day">
                            </div>
                            <div class="gj_col_div form-group">
                            <input type="button" value="Clone" name="cloneinvoice" class="cloneinvoice" style="margin-left: 7px;width: 75px;background-color:red;">
                           </div>
                        </div>
                   
                </div>
            </div>
        </div>
    </div>
</section>



				

				<section class="content contractnewclass gj_main_uty_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Other Charges';?>
				    			<!--<button type="button" class="pull-right createrowutil" data-adder="insiderowsinsertdiv" data-typesnew="fixed">ADD</button>-->
				    			<button type="button" class="pull-right gj_del_fix_uty delete-row"  data-deleter="insiderowsinsertdiv">Delete</button>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="insiderowsinsertdiv">


									<div class="">
                                        <div class="col-xs-1 form-group">
						            		#
						        		</div>
										<div class="col-xs-3 form-group">
						            		Utility
						        		</div>

						        		<!-- <div class="col-xs-3 form-group">
						            		Meter No
						        		</div> -->

						        		<div class="col-xs-3 form-group">
						            		Amount
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Pay Period
						        		</div>


					        		</div>
					        		
					        		<?php 
								      $unitutility = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['history_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='1'",$link);
								        				 						           				
								           				while($utilitycrow=mysql_fetch_object($unitutility))
															{ ?>

									<div class="rowsforutilitymanagement">
										<!---<input type="checkbox" name="record[]">-->
										<div class="col-xs-1 form-group anjutyujkuzqt">
										    <input type="checkbox" name="record[]">
										</div>
										<div class="col-xs-3 form-group">
											
											
										
											
											<input type="text" name="utility_contract_mastername[]" class="gj_utility_contract_mastername" value="<?= $utilitycrow->utility_master_name ?>" readonly>

										<input type="hidden" name="utility_contract_master_id[]" class="indexmeterreadings" value="<?php echo $utilitycrow->utility_master_id;?>">
											
						            		
						        		</div>

						        		<!-- <div class="col-xs-3 form-group"> -->

						            		<input type="hidden" name="utility_contract_index_meter_reading[]" class="indexmeterreadings gj_meter_read" value="0">
						        		<!-- </div> -->

						        		<div class="col-xs-3 form-group">
						            		<input type="text" name="utility_contract_amount_per_unit[]" class="utilityamntperunit" value="<?php echo $utilitycrow->unit_u_amount_per_unit;?>">
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		<select class="utilityperiod" name="utility_contract_pay_period[]"   readonly>
								           		<option value="">
								           			Select
								           		</option>

								           		<?php 
								           					$billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle",$link);
								           				 						           				
								           				while($billingcrow=mysql_fetch_object($billingcycle))
															{ ?>
		  													<option value="<?php echo $billingcrow->tbl_billing_id;?>"  <?php if($utilitycrow->unit_u_cycle==$billingcrow->tbl_billing_id){ echo 'selected'; } ?>><?php echo $billingcrow->tbl_billing_name;?></option>
														<?php }  ?>
								           				
								           	</select>
						        		</div>

					        		</div>
					        		
					        		<?php } ?>


					        		


				        		</div>


				        		<div class="gj_not_fix_uty_sec">
					        		<h4 class="box-title newclassforutilheadr">
					    			<?php echo 'Variable Utility Service';?>
					    			<!-- <button type="button" class="pull-right createrowutil"  data-adder="insiderowsinsertdivnotfixed" data-typesnew="notfixed">ADD</button> -->
					    			<button type="button" class="pull-right gj_del_notfix_uty delete-row" data-deleter="insiderowsinsertdivnotfixed">Delete</button>
					    			</h4>
				    				
				    				<div class="">
                                        <div class="col-xs-1 form-group">
						            		#
						        		</div>
										<div class="col-xs-2 form-group">
						            		Utility
						        		</div>

						        		 <div class="col-xs-2 form-group">
						            		Meter No
						        		</div> 

						        		<!--<div class="col-xs-2 form-group">-->
						            		<!-- Consumed -->
						        		<!--</div> -->

						        		<!--<div class="col-xs-2 form-group">-->
						            		<!-- From Date -->
						        		<!--</div>-->
						        		<!--<div class="col-xs-2 form-group">-->
						            		<!-- To Date -->
						        		<!--</div>-->

						        		<div class="col-xs-2 form-group">
						            		Amount/unit
						        		</div>  
					        		</div>
					        		
			        				<?php 
							      	$unitutilityv = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['history_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
							        $i=1;				 						           				
			           				while($utilitycrowv=mysql_fetch_object($unitutilityv)) { ?>
				    					<div class="insiderowsnotfixed" id="insiderowsinsertdivnotfixed">
				                            <div class="col-xs-1 form-group">
				                            	<input type="checkbox" name="record_nf[]">
				                                <!--<input type="checkbox" name="record[]">-->
				                                <?php //echo $i; ?>
				                            </div>

				    				

											<div class="col-xs-2 form-group gj_vu_name">
							            		<?= $utilitycrowv->utility_master_name ?>
							        		</div>

							        		 <div class="col-xs-2 form-group gj_vu_meter">
							            		<?= $utilitycrowv->unit_u_meter_no ?>
							        		</div> 

							        		<div class="col-xs-2 form-group gj_vu_amnt">
							            		<?= $utilitycrowv->unit_u_amount_per_unit ?>
							        		</div>
						        		

							        		<!-- <input type="hidden" name="utility_contract_master_id[]" value="<?= $rownews['v_unit_utility_id'] ?>" >
							        		<input type="hidden" name="utility_contract_index_meter_reading[]" class="indexmeterreadings" value="0">
							        		<input type="hidden" name="utility_contract_amount_per_unit[]" class="utilityamntperunit" value="<?= $rownews['v_amount'] ?>" >
							        		<input type="hidden" name="utility_contract_pay_period[]" value="1"> -->


						    			</div>
				    				<?php $i++; } ?>

                                	<div class="noteclassf"> Note : Variable utility service management is under Accounts module/Variable utility Service</div>
                            	</div>
							</div>
						</div>
					</div>
				</section>
				<section class="content contractnewclass gj_ocrm" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">				    		
				    		<h4 class="box-title">
				    			<?php echo 'OCRM';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">
									<div class="col-xs-3 form-group">
					            		<label>Number of Tenants :</label>
					           			<input type="number" value="0" class="gj_no_guest" name="no_guest">
							        </div>

							        <div class="col-xs-3 form-group">
					            		<label>Number of Adult :</label>
					           			<input type="number" value="0" class="gj_no_adult" name="no_adult">
							        </div>

							        <div class="col-xs-3 form-group">
					            		<label>Number of Children :</label>
					           			<input type="number" value="0" class="gj_no_child" name="no_child">
							        </div>

							        <div class="col-xs-3 form-group">
					            		<label>Number of Pets :</label>
					           			<input type="number" value="0" class="gj_no_pets" name="no_pets">
							        </div>
				        		</div>
							</div>
						</div>
					</div>
				</section>
			
                <?php
$fcid = $_GET['id'];
$current_date = date('Y-m-d');

$booked_slots = [];
$query = "
    SELECT from_slot, to_slot 
    FROM parking_allocations pa
    INNER JOIN tbl_contract tc ON pa.contractid = tc.contract_id 
    WHERE tc.contract_checkin <= '$current_date'
    AND tc.contract_check_out >= '$current_date'
    AND pa.fcid != '$fcid'"; 
$result = mysql_query($query, $link);

while ($row = mysql_fetch_assoc($result)) {
    $from_slot = $row['from_slot'];
    $to_slot = $row['to_slot'];

    preg_match('/\d+/', $from_slot, $from_number);
    preg_match('/\d+/', $to_slot, $to_number);

    if (!empty($from_number) && !empty($to_number)) {
        $from_number = (int)$from_number[0];
        $to_number = (int)$to_number[0];
        $slot_prefix = preg_replace('/\d+/', '', $from_slot);

        for ($i = $from_number; $i <= $to_number; $i++) {
            $booked_slots[] = $slot_prefix . $i;
        }
    }
}

$parking_types_query = "SELECT pt_id, pt_type FROM parking_types WHERE is_allocatable = 1";
$parking_types_result = mysql_query($parking_types_query, $link);
$slot_series_list = [];

while ($row = mysql_fetch_array($parking_types_result)) {
    $parking_type_id = $row['pt_id'];
    $slot_series_query = "SELECT slot_series_list FROM parking_spots_typevise WHERE parking_type = $parking_type_id";
    $slot_series_result = mysql_query($slot_series_query, $link);
    
    while ($series_row = mysql_fetch_array($slot_series_result)) {
        if (!empty($series_row['slot_series_list']) && $series_row['slot_series_list'] !== '[]') {
            $decoded_list = json_decode($series_row['slot_series_list'], true);
            if (!empty($decoded_list)) {
                if (!isset($slot_series_list[$parking_type_id])) {
                    $slot_series_list[$parking_type_id] = [];
                }
                $slot_series_list[$parking_type_id] = array_merge($slot_series_list[$parking_type_id], $decoded_list);
            }
        }
    }
}


$available_slots = [];
foreach ($slot_series_list as $parking_type_id => $series_list) {
    $filtered_series = array_diff($series_list, $booked_slots);
    if (!empty($filtered_series)) {
        $available_slots[$parking_type_id] = $filtered_series;
    }
}
?>
				<section class="content contractnewclass gj_cont_clause_cont" style="float:none;">
    <div class="row">
        <div class="col-md-12 insidecolstyle">
            <h4 class="box-title">Manage Parking</h4>
            <div class="box box-info">
                <div class="insiderows" style="display:flex; flex-direction:column; align-items:center;">
                    <div class="col-xs-7 form-group">
                        <label>Total Reserved Parking :<span style="color:red;">*</span></label>
                        <input type="number" id="total_reserved_parking" name="total_reserved_parking" value="1" min="1">
                    </div>
                    <div class="col-xs-7 form-group">
                        <div id="parking-container">
                            <div class="parking-row" data-index="0">
                                <div class="col-xs-4 form-group">
                                    <label>From :</label>
                                    <select name="from[]" class="from-select">
                                        <?php foreach ($available_slots as $type_id => $slots): ?>
                                            <?php foreach ($slots as $slot): ?>
                                                <option value="<?php echo $slot; ?>"><?php echo $slot; ?></option>
                                            <?php endforeach; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-xs-4 form-group">
                                    <label>To :</label>
                                    <select name="to[]" class="to-select">
                                        <?php foreach ($available_slots as $type_id => $slots): ?>
                                            <?php foreach ($slots as $slot): ?>
                                                <option value="<?php echo $slot; ?>"><?php echo $slot; ?></option>
                                            <?php endforeach; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-xs-4" style="display:flex; align-items:center; justify-content:flex-end; gap:8px; padding-right:0">
                                    <button type="button" class="add-row" style="margin-top:18px; border:0; width:50%;">Add</button>
                                    <button type="button" class="delete-row" style="margin-top:18px; background:#b23939; color:#fff; border:0; width:50%;">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12">
                    <p style="color:red" id="error-message"></p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="content contractnewclass gj_depen_cont" style="float:none;">
    <div class="row">
        <div class="col-md-12 insidecolstyle">
            <h4 class="box-title">
                Room Occupants
                <button type="button" class="pull-right btn-hv" id="gj_createrow_depends">ADD</button>
                <button type="button" class="pull-right btn-hv" id="gj_dele_row_depends">Delete</button>
            </h4>
            <div class="box box-info">
                <div class="insiderows" id="gj_insiderows_depen_insertdiv" style="padding-top:10px;">
                    <div class="occupant-row gj_depen_cont_row" style="display:flex; flex-wrap:wrap; border-bottom:1px solid #ccc; padding:20px 0;">
                        <div class="col-xs-2 form-group">
                            <label>Name</label>
                            <input type="text" name="depen_name[]" placeholder="Name" class="depen_name">
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>Relation</label>
                            <input type="text" name="depen_relation[]" placeholder="Relation" class="depen_relation">
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>Nationality</label>
                            <select name="depen_nationality[]" class="depen_nationality">
                                <option value="">Select</option>
                                <?php 
                                $countries_query = mysql_query("SELECT * FROM country", $link);
                                while($country = mysql_fetch_array($countries_query)): ?>
                                    <option value="<?php echo $country['id']; ?>"><?php echo $country['name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>Gender</label>
                            <select name="depen_gender[]" class="depen_gender">
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>Occupment Type</label>
                            <select name="occ_type[]" class="occ_type">
                                <option value="">Select Gender</option>
                                <option value="owner">Owner</option>
                                <option value="occupant">Occupant</option>
                               
                            </select>
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>Telephone.No</label>
                            <input type="text" name="depen_ph_no[]" placeholder="Telephone No" class="depen_ph_no">
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>DOB</label>
                            <input type="date" name="depen_dob[]" placeholder="DOB" class="depen_dob">
                            <input type="hidden" name="depen_passport_no[]" class="depen_passport_no" value="">
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>Visitor Type</label>
                            <select name="depen_visitor_type[]" class="depen_visitor_type">
                                <option value="cambodian_citizen">Cambodian Citizen</option>
                                <option value="foreigner">Foreigner</option>
                            </select>
                        </div>
                        <div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">
                            <label>Passport Photo</label>
                            <input type="file" name="depen_passport_photo[]" accept="image/jpeg,image/png,application/pdf">
                        </div>
                        <div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">
                            <label>Passport Expiry Date</label>
                            <input type="date" name="depen_passport_expiry_date[]">
                        </div>
                        <div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">
                            <label>Identity Card</label>
                            <input type="file" name="depen_identity_card_photo[]" accept="image/jpeg,image/png,application/pdf">
                        </div>
                        <div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">
                            <label>Upload Visa</label>
                            <input type="file" name="depen_visa_file[]" accept="image/jpeg,image/png,application/pdf">
                        </div>
                        <div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">
                            <label>Visa Expiry Date</label>
                            <input type="date" name="depen_visa_expiry_date[]">
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>Laundry Service</label>
                            <select name="depen_laundry_service[]"><option value="no">No</option><option value="yes">Yes</option></select>
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>Choose Parking</label>
                            <select name="depen_parking[]" class="choose-parking-select">
                                <option value="">Select Parking</option>
                                <?php foreach ($available_slots as $slots): ?>
                                    <?php foreach ($slots as $slot): ?>
                                        <option value="<?php echo $slot; ?>"><?php echo $slot; ?></option>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>From Date</label>
                            <input type="date" name="depen_from_date[]" placeholder="From Date" class="depen_from_date">
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>To Date</label>
                            <input type="date" name="depen_to_date[]" placeholder="To Date" class="depen_to_date">
                        </div>
                        <div class="col-xs-2 form-group">
                            <label>Password</label>
                            <input type="password" name="depen_password[]" placeholder="Password" class="depen_password">
                        </div>
                        <div class="col-xs-2 form-group d_Flex">
                            <a href="#!" class="qr-btn">Access QR code</a>
                        </div>
                        <div class="col-xs-2 form-group d_Flex">
                            <a href="#!" class="qr-btn">Parking QR code</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
				</section>
				<section class="content contractnewclass gj_items_cont" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Contract Items (Extras)';?>
				    			<button type="button" class="pull-right createrowutil" id="gj_createrow_items">ADD</button>
				    			<button type="button" class="pull-right delete-row" id="gj_dele_row_items">Delete</button>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_itmz_insertdiv">

									<div class="">

										<div class="col-xs-2 form-group">
						            		Issued Item
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Item Description
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Issue Date
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Return Date
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Remark
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Close
						        		</div>

					        		</div>		        		

					        		<div class="rowsfor_itemz_management gj_itemz_cont_row">
										<div class="col-xs-2 form-group anflinpztz">
											<span class="floatinputcheck">
												<input type="checkbox" name="itemzcheck[]">
												<input type="hidden" name="itemzeditid[]">
											</span>
						            		
											<input class="ahjmkcljckxjc" type="text" name="issued_item[]" placeholder="Item" class="issued_item">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="text" placeholder="Item Description" name="issued_item_desc[]" class="issued_item_desc">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="date" placeholder="Issued Date" name="item_issued_date[]" class="item_issued_date">
						        		</div>

						        		<div class="col-xs-2 form-group">

						            		<input type="date" placeholder="Return Date" name="item_return_date[]" class="item_return_date">
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		<input type="text" placeholder="Remarks" name="item_remarks[]" class="item_remarks">
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		<select class="close_status" name="close_status[]">
						            			<option value="2"> No</option>
						            			<option value="1"> Yes</option>
						            		</select>
						        		</div>
					        		</div>
				        		</div>



							</div>
						</div>
					</div>
				</section>


				<section class="content contractnewclass gj_cont_clause_cont" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Contract Clause';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_clause_insertdiv">
			        				<div class="col-xs-12 form-group">
					            		<label>Contract Clause :</label>

					            		<textarea name="contract_clause" class="gj_summer"><?php echo $row['contract_clause']; ?></textarea>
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
				    			<?php echo 'Witness';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">


					        			<div class="col-xs-4 form-group">
								            		<label>Witness Name :</label>
								           			<input type="text" name="witnes_name">
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Witness Tel No :</label>
								           			<input type="text" name="witnes_tel">
								        </div>
								        

								        <div class="col-xs-4 form-group">
								            		<label>Witness Document Details :</label>
								           			<textarea class="textonz" name="witness_doc_detail">
								           				
								           			</textarea>
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Memo :</label>
								           			<input type="text" name="witness_memo">
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Attach Witness Document :</label>
								           			<input name="witness_document" type="file" name="">
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Attach Contract Document :</label>
								           			<input name="contract_document" type="file" name="">
								        </div>






				        		</div>



							</div>
						</div>
					</div>
				</section>

				<section class="content contractnewclass gj_notif_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Notification';?>
				    		</h4>
							<div class="box box-info">
								<div class="insiderows" id="gj_insiderows_notifs_insertdiv">
			        				<div class="col-xs-12 form-group">
					            		<div class="gj_notf_cont_div gj_exten_cont_div">
					            			<div class="gj_con_exten_div">
					            				<span class="gj_con_exten_span">
					            					<input type="radio" name="contract_notification" value="1" class="gj_contract_notification"> Daily
					            				</span>

					            				<span class="gj_con_exten_span">
					            					<input type="radio" name="contract_notification" value="2" class="gj_contract_notification"> Weekly
					            				</span>

					            				<span class="gj_con_exten_span">
					            					<input type="radio" checked name="contract_notification" value="3" class="gj_contract_notification"> Monthly
					            				</span>

					            				<!-- <span class="gj_con_exten_span">
					            					<input type="radio" checked name="contract_notification" value="4" class="gj_contract_notification"> Manual
					            				</span> -->
					            			</div>

					            			<div class="row">
					            				<div class="col-xs-6 gj_con_notf_nman_div " style="display:none;">
					            					<label>Choose Rate Type </label>

					            					<select class="form-control" name="contract_rate_type" id="contract_rate_type">
							                          <option value="0">---Select Rate Type---</option>

							                          <option value="1">Fixed Rate</option>
							                          <option value="2">Variable Rate </option>
							                        </select>
					            				</div>

					            				<div class="col-xs-6 gj_con_notf_daily_div " style="display:none;">
					            					<label>Daily Room Rate </label>
					            					<input type="text" name="daily_room_rate" value="0" class="gj_daily_room_rate">
					            				</div>

					            				<div class="col-xs-6 gj_con_notf_week_asgn_div " style="display:none;">
					            					<label>Weeks </label>
							           				<select class="gj_contract_notification_week" name="contract_notification_week">
							           					<option value="">Select Week</option>
							           					<option value="Sunday">Sunday</option>
							           					<option value="Monday">Monday</option>
							           					<option value="Tuesday">Tuesday</option>
							           					<option value="Wednesday">Wednesday</option>
							           					<option value="Thursday">Thursday</option>
							           					<option value="Friday">Friday</option>
							           					<option value="Saturday">Saturday</option>
							           				</select>
					            				</div>

					            				<div class="col-xs-6 gj_con_notf_week_div " style="display:none;">
					            					<label>Weekly Room Rate </label>
					            					<input type="text" name="weekly_room_rate" value="0" class="gj_weekly_room_rate">
					            				</div>

					            				<div class="col-xs-6 gj_con_notf_assign_month_div " style="display:none;">
					            					<label>Days </label>
							           				<select class="gj_contract_notification_month" name="contract_notification_month">
							           					<option value="0">Select Day</option>

							           					<?php  
							           						for ($m_d=1; $m_d < 29; $m_d++) {
						           								echo '<option value="'.$m_d.'">'.$m_d.'</option>';
							           						}
							           					?>
							           				</select>
					            				</div>

					            				<div class="col-xs-6 gj_con_notf_month_div" style="display:none;">
					            					<label>Monthly Room Rate </label>
					            					<input type="text" name="monthly_room_rate" value="" class="gj_monthly_room_rate">
					            				</div>

					            				<div class="row gj_con_notf_rpn_div" style="display:none;">
					                                <input type="hidden" value="<?php echo $unit_profile_id; ?>" class="gj_contract_unit_profile" name="contract_unit_profile">

						            				<!-- <div class="col-xs-6 gj_con_notf_untprof_div">
						            					<label>Unit Profile</label>
								           				<select class="gj_contract_unit_profile" name="contract_unit_profile">
								           					<option value="0"> Select Profile</option>

							                                <?php 
							                                $res_pfs = mysql_query("SELECT * FROM unit_profiles ORDER BY unit_profile_id DESC",$link);

							                                if($unit_profile_id) {
							                                	$res_pfs = mysql_query("SELECT * FROM unit_profiles WHERE unit_profile_id = ".$unit_profile_id,$link);
							                                }

							                                while($pfs = mysql_fetch_array($res_pfs)) { 
							                                	if($unit_profile_id == $pfs['unit_profile_id']){ ?> 
							                                		<option selected value="<?php echo $pfs['unit_profile_id'] ?>" > <?php echo $pfs['profile_name']; ?> </option>
							                                	<?php } else { ?>
							                                		<option value="<?php echo $pfs['unit_profile_id'] ?>" > <?php echo $pfs['profile_name']; ?> </option>
							                                	<?php } ?>
							                                <?php } ?>
								           				</select>
						            				</div> -->

						            				<div class="col-xs-6 gj_con_notf_rateplan_div">
						            					<label>Rate Plan Profile </label>
								           				<select class="gj_contract_rate_plan_profile" name="contract_rate_plan_profile">
								           					<option value="0"> Select Rate Plan</option>

							                                <?php if($unit_profile_id) {
							                                	$result_rpn = mysql_query("SELECT * from rate_plan where unit_profile_id = '" . (int) $unit_profile_id. "' AND status = 1",$link);
																while($rows_rpn = mysql_fetch_array($result_rpn)){
																	echo '<option data-offer="'.$rows_rpn['offer_code'].'" value="'.$rows_rpn['rate_plan_id'].'"> '.$rows_rpn['rate_plan_name'].'-'.$rows_rpn['offer_code'].'-'.$rows_rpn['rate_plan_type'].'</option>';
							                                	}
															} ?>
								           				</select>
						            				</div>

						            				<input type="hidden" readonly name="contract_rate_plan_offer_code" value="" class="gj_contract_rate_plan_offer_code">

						            				<!-- <div class="col-xs-6 gj_con_notf_rateplan_off_div">
						            					<label>Rate Plan Offer Code </label>
						            					<input type="text" readonly name="contract_rate_plan_offer_code" value="" class="gj_contract_rate_plan_offer_code">
						            				</div> -->

						            				<div class="col-xs-12 gj_rpn_dets"></div>

						            				<div class="col-xs-12 gj_rpn_cal_dets"></div>
					            				</div>

					            				<input type="hidden" name="contract_room_rent" value="0.00" class="gj_contract_room_rent">

					            				<div class="col-xs-12 gj_con_notf_descp_div ">
					            					<label>Description </label>
					            					<textarea name="invoice_desc" rows="5" class="gj_invoice_desc"></textarea>
					            				</div>
					            			</div>
					            		</div>
							        </div>
				        		</div>
							</div>
						</div>
					</div>
				</section>
				
				
				
				
			
			
				<section class="content contractnewclass gj_pay_div_sec" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Contract - Meter Reading';?>
				    			<!--<button class="pull-right">Save</button>-->
	
				    		</h4>
							<div class="box box-info">
								<div class="insiderows puzlankz" id="insiderowspaymentinsertdiv">

									<div class="gj_payment_tits takaoiplilz">

										<div class="gj_col_div form-group">
						            		Meter no 
						        		</div>

						        		 <div class="gj_col_div form-group">
						            	   Meter Type
						        		</div>

						        		 <div class="gj_col_div form-group">
						            		Reading at start
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Meter Rate
						        		</div> 


						        		<div class="gj_col_div form-group">
						                 	Due Date
						        		</div>
						        		<div class="gj_col_div form-group">
						            		Billing Type
						        		</div>
						        		
						        		<div class="gj_col_div form-group">
						            			Billing Option
						        		</div>

					        		</div>
									
					        		 <?php
                                
                                    
                                    $complex = $orows['name'];  
                                    $devison = $orows['floor_no'];  
                                    $unit = $orows['unit_no'];
                                    
                                    
                                    
                                   // $tbl_contract_meter = mysql_query("SELECT * tbl_contract_meter where")
                                    
                                    $query = mysql_query("SELECT * FROM meter_setting WHERE complex = '$complex' and sub_divsion = '$devison' and unit_number = '$unit'");
                                   //die(json_encode(mysqli_fetch_all($query)));
                                                  //$row = [];
                                                  while($row = mysql_fetch_array($query)){
                                                     // die(json_encode($row));
                                                  //unset($row['id']);
                                                
                                                 
                                                 
                                                  
                                                  
                                                  //$array = array_keys($row);
                                                  
                                            
                                                  
                                                  $meter_no =  $row['meter_no'];
                                                  $id =  $row['id'];
                                                  $meter_type = $row['meter_type'];
                                                  
                                                  
                                                //   $query = mysql_query("SELECT meter_no FROM tbl_contract_meter WHERE meter_no = '$meter_no'"); 
                                                //   $value = mysql_fetch_object($result);
                                                //   print_r($value);
                                                  //die();
                                                  
                                                  
						        		
        						        	
						        	
                                                  
                                                  
                                    
                                                
                                    
                                    
                                    ?>

									<div id="devondzqkl<?php echo $meter_no; ?>" class="rowsformeter devondzqkl">
									
										<div class="gj_col_div form-group">
											<!--<span class="floatinputcheck">-->
											<input id="meters_no" type="hidden" value="<?php echo $meter_no; ?>">
											 <input  type="text" placeholder="Enter Meter no" name="meter_no[]" class="meter_no" value="<?php echo $meter_no; ?>">	
												
											<!--</span>-->
						            		
										


						        		</div>

						        		  <div class="gj_col_div form-group">
						            		<input type="text" placeholder="Meter Type" name="meter_type[]" class="meter_type" value="<?php echo $meter_type; ?>">
						        		</div>
						        		
						        	


						        		 <div class="gj_col_div form-group">
						            		<input type="text" placeholder="Reading Starting at" name="reading_at[]" class="reading_at" value="">
						        		</div>

						        		<div class="gj_col_div form-group">
						            		<input type="text" name="reading_rate[]" placeholder="$ Reading rate" class="reading_rate" value="">
						        		</div>

						        		<div class="gj_col_div form-group">
						            		<input type="date" name="duedate[]" placeholder="" class="duedate" value="<?php  echo date("Y-m-d"); ?>">
						        		</div>

						        		<div class="gj_col_div form-group">
						            		<select name="billing_type[]" class="billing_type">
						            			<option value="">
						            			 Billing Types
						            			</option>
						            			<option  value="daily" <?php  if($row['billing_type'] == 'daily') echo 'selected'   ?> >
						            				Daily
						            			</option>
						            			<option value="weekly" <?php  if($row['billing_type'] == 'weekly') echo 'selected'   ?>>
						            		    	Weekly
						            			</option>

						            			<option value="monthly" <?php  if($row['billing_type'] == 'monthly') echo 'selected'   ?>>
						            				Monthly
						            			</option>

						            		</select>

						        		</div>

						        		<div class="gj_col_div form-group">
                                             <select name="types[]" class="form-control">
                                                 <option value="">Select </option>
                                                <optgroup label="Weeks">     
                                                <option value="monday" <?php  if($row['billing_option'] == 'monday') echo 'selected'   ?>>Monday </option>
                                                <option value="tueday" <?php  if($row['billing_option'] == 'tueday') echo 'selected'   ?>>Tuesday </option>
                                                <option value="wednesday" <?php  if($row['billing_option'] == 'wednesday') echo 'selected'   ?> >Wednesday </option>
                                                <option value="thursday" <?php  if($row['billing_option'] == 'thursday') echo 'selected'   ?>>Thursday </option>
                                                <option value="friday" <?php  if($row['billing_option'] == 'friday') echo 'selected'   ?>>Firday </option>
                                                <option value="saturday" <?php  if($row['billing_option'] == 'saturday') echo 'selected'   ?>>Saturday </option>
                                                <option value="sunday" <?php  if($row['billing_option'] == 'sunday') echo 'selected'   ?>>Sunday </option>
                                                </optgroup>
                                                
                                                <optgroup label="Days">
                                                <?php for ($x = 1; $x <= 30; $x++) { ?>
                                                <option value="<?php echo $x;  ?>"  <?php  if($row['billing_option'] == $x) echo 'selected'   ?>><?php echo $x;  ?></option>
                                                <?php } ?>
                                                </optgroup>  
                                             </select>
						        		</div>
						        		
						        			<!--<div class="gj_col_div form-group">-->
						        			<!--     <input  type="text" placeholder="Enter Types" name="types[]" value="">	-->
						        			<!--     </div>-->
						        		
						        		
						        		
						        		<div class="gj_col_div form-group">
						            		<!--<a onclick="meters_data('<?php echo $meter_no; ?>')" class="btn btn-danger">Delete </a>-->
						            		<a onclick="meters_data(<?php echo $meter_no; ?>)" class="btn btn-danger">Delete </a>
						        		</div>
						        		
						        		
					        		</div>


					        	<?php 
					        	
					        	
					        
					        	
					        	
					        	} ?>
					        		


				        		</div>




							</div>
						</div>
						
					</div>
				
				</section>
				
				
				
				
				
				
				
				
				
				
				
				

				<section style="float:none;min-height: 48px;">
					<input style="display:none" type="submit" value="submit"  name="submitcontract" id="generatecntrct" class="pull-right">
					<button type="button" id="contractgenview" class="pull-right">Generate</button>
				</section>

				</form>

			</div>









			<div id="contractviewmodal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Contract Details</h4>
      </div>
      <div class="modal-body">
        







      		<section class="content contractnewclass">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title"><?php echo 'Lead Plan Details';?>

				    		

				    		</h4>
							<div class="box box-info">
								<div class="insiderows">
									
					        		<div class="col-xs-4 form-group">
					            		<label>Lead Id :</label>
					           			<?php echo $contract_preview_row['checklist_lead_id'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Employee Name :</label>
					           			<?php echo $contract_preview_row['e_name'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Person Name :</label>
					           			<?php echo $contract_preview_row['checklist_salutation'].' '.$contract_preview_row['checklist_name'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Contact No :</label>
					           			<?php echo $contract_preview_row['checklist_contact_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Email :</label>
					           			<?php echo $contract_preview_row['checklist__email'];?>
					        		</div>

					        		<div class="col-xs-4 form-group">
					            		<label>Agent :</label>
					           			<?php echo $contract_preview_row['floor_no'];?>
					        		</div>
					        		<div class="col-xs-4 form-group">
					            		<label>Contract Type :</label>
					            		

					            		<?php echo $contract_preview_row['history_type'];?>
					        			
							    	</div>

				        		</div>



							</div>
						</div>
					</div>
				</section>



				<section class="content">
					<div class="row">

						<?php 
							$row['entity_type'] = 'unit';
							if($row['entity_type']=="complex")
								{
									//echo $row['booking_block_id'];

									  $sqlentity= mysql_query("SELECT a.*,b.*,c.*,d.*,b.name as rentpart FROM tbl_add_owner a left join tbl_add_building_info b on b.ownername = a.ownid left join tbl_building_floor c on c.building_id = b.bldid left join tbl_add_unit d on d.building_floor_id = c.building_floor_id 
									  	WHERE b.bldid='".$modal_row['history_unit']."'",$link);
								}
								else if($modal_row['entity_type']=="floor")
								{

									$sqlentity = mysql_query("SELECT tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_building_floor left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_building_info.ownername = tbl_add_owner.ownid  WHERE uid='".$modal_row['history_unit']."'");
								}
								else if($modal_row['entity_type']=="unit")
								{

									 $sqlentity = mysql_query("SELECT tbl_add_unit.*,tbl_building_floor.*,tbl_add_floor.*,tbl_add_building_info.*,tbl_add_owner.* FROM tbl_add_unit left join tbl_building_floor on tbl_add_unit.building_floor_id = tbl_building_floor.building_floor_id left join tbl_add_floor on tbl_add_floor.fid = tbl_building_floor.floor_id left join tbl_add_building_info on tbl_building_floor.building_id = tbl_add_building_info.bldid left join tbl_add_owner on tbl_add_unit.unit_owner_id = tbl_add_owner.ownid  WHERE uid='".$modal_row['history_unit']."'");
								}
						?>



				  		<div class="col-md-6 alignmentinside2">
				    		<div class="contractnewclass">
				    			<h4 class="box-title"><?php echo 'Unit Details';?></h4>
								<div class="box box-info">
									<div class="insiderows">
									<?php
										
										if($modal_row['entity_type']=="complex")
											{ 
												$orows = mysql_fetch_array($sqlentity);
												?>

												<div class="col-xs-6 form-group">
								            		<label>Complex Name :</label>
								           				<a href="<?php echo WEB_URL.'building/viewbuilding.php?id='.$row['entity_id'] ?>"><?php echo $orows['name']; ?></a>
								        		</div>
								<div class="col-xs-6 form-group">
								<label>Owner :</label>
								<?php
								$orows['unit_owner_id'] = isset($orows['unit_owner_id']) ? (int)$orows['unit_owner_id'] : 0;
								if($orows['unit_owner_id'] <= 0 && isset($row['ownid']) && (int)$row['ownid'] > 0) {
									$orows['unit_owner_id'] = (int)$row['ownid'];
								}
								if($orows['unit_owner_id'] <= 0 && isset($row['owner']) && (int)$row['owner'] > 0) {
									$orows['unit_owner_id'] = (int)$row['owner'];
								}
								if(!isset($orows['ownername']) && isset($row['ownername']) && !empty($row['ownername'])) {
									$orows['ownername'] = $row['ownername'];
								}
								$unit_owner_biller_name = $resolve_unit_owner_biller_name($orows, $link);
								$owner_id_new_value = isset($orows['unit_owner_id']) ? (int)$orows['unit_owner_id'] : 0;
								echo $unit_owner_biller_name;
								if($orows['unit_owner_type'] == '0') {
								?>
								<input type="hidden" name="owner_typesnew" value="1">
								<input type="hidden" name="owner_id_new" value="<?php echo $owner_id_new_value; ?>">
								<?php
								} else {
								?>
								<input type="hidden" name="owner_typesnew" value="2">
								<input type="hidden" name="owner_id_new" value="<?php echo $owner_id_new_value; ?>">
								<?php } ?>
								<div class="col-xs-6 form-group">
									<label>Secretary Name :</label></label>
								           			<?php echo $orows['secretaryname'];?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Secrataty Mobile :</label>
								           			<?php echo $orows['secrataty_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Name :</label>
								           				<?php echo $orows['moderatorname']; ?>
								        		</div>
								        		<div class="col-xs-6 form-group">
								            		<label>Moderator Mobile</label>
								           			<?php echo $orows['moderator_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Security Mobile :</label>
								           			<?php echo $orows['security_guard_mobile'];?>
								        		</div>

								        		<div class="col-xs-6 form-group">
								            		<label>Address :</label>
								           				<?php echo $orows['address']; ?>
								        		</div>
								        		
								        		

										<?php	} elseif($modal_row['entity_type']=="unit") {
											$orows = mysql_fetch_array($sqlentity);
											if($orows) {
												$modal_owner_name = $resolve_unit_owner_biller_name($orows, $link);
										?>
											<div class="col-xs-6 form-group">
												<label>Complex Name :</label>
												<?php echo htmlspecialchars($orows['name'], ENT_QUOTES, 'UTF-8'); ?>
											</div>
											<div class="col-xs-6 form-group">
												<label>Subdivision :</label>
												<?php echo htmlspecialchars($orows['floor_no'], ENT_QUOTES, 'UTF-8'); ?>
											</div>
											<div class="col-xs-6 form-group">
												<label>Unit :</label>
												<?php echo htmlspecialchars($orows['unit_no'], ENT_QUOTES, 'UTF-8'); ?>
											</div>
											<div class="col-xs-6 form-group">
												<label>Owner :</label>
												<?php echo htmlspecialchars($modal_owner_name, ENT_QUOTES, 'UTF-8'); ?>
											</div>
										<?php
											}
										}


									 ?>
									</div>
								</div>
							</div>
						</div>

						<div class="col-md-6 alignmentinside2">
				    		<div class="contractnewclass minhightright">
				    			<h4 class="box-title">
				    				
				    				

				    			</h4>
								<div class="box box-info">
									<div class="insiderows">

										
										

								        <div class="col-xs-6 form-group sale" >
								            		<label>From</label>
								           			<span id="fromdateid"></span>
								        </div>
								        <div class="col-xs-6 form-group sale">
								            		<label>To</label>
								           			<span id="todateid"></span>
								        </div>

						        <?php if($is_rental_contract) { ?>
						        <div class="col-xs-6 form-group sale" >
						            		<label>Billing Cycle</label>
						           			<span id="bilingcycleid"></span>
						        </div>
						        <?php } ?>
								        <div class="col-xs-6 form-group">
								            		<label>

								            			<?php if($contract_preview_row['history_type']=='rental'){ ?>Rent Per Period : 
								            		<?php }else if($contract_preview_row['history_type']=='deal'){ ?>
								            		
								            			Sale Amount :

								            		<?php } ?>	

								            		</label>
								           			<span id="salorrentamountid"></span>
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
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Utilities';?>
				    		</h4>
				    	</div>

				    	<div class="box box-info">
								<div class="" id="">


									<div class="">

										<div class="col-xs-3 form-group">
						            		Utility
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Meter Number
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Amount per Unit
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Pay Period
						        		</div>

					        		</div>


					        		<div class="classforviewutility">


					        		</div>


					        	</div>
					        </div>



				    </div>
				</section>




				<?php if($is_auto_invoice_contract) { ?>
				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Auto Invoice';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="" id="">

									<div class="">

										<div class="gj_col_div form-group">
						            		Payment type
						        		</div>

						        		<!-- <div class="gj_col_div form-group">
						            		Issue Date
						        		</div> -->

						        		<!-- <div class="gj_col_div form-group">
						            		Payment Date
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Due Date
						        		</div> -->

						        		<div class="gj_col_div form-group">
						            		Amount
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Status
						        		</div>
						        		<div class="gj_col_div form-group">
						            		Description
						        		</div>

					        		</div>


					        		<div class="classforviewpayments">
					        		</div>


					        	</div>
					        </div>
					    </div>
					</div>
				</section>
				<?php } ?>

				<?php if(!$is_rental_contract) { ?>
				<section class="content contractnewclass gj_ocrm_prvw" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">				    		
				    		<h4 class="box-title">
				    			<?php echo 'OCRM';?>
				    		</h4>
							<div class="box box-info">
								<div class="">
									<div class="">
										<div class="col-xs-3 form-group">
					            		Number of Tenants
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Number of Adult
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Number of Children
						        		</div>

						        		<div class="col-xs-3 form-group">
						            		Number of Pets
						        		</div>
					        		</div>

					        		<div class="gj_classforview_ocrm">
					        		</div>
				        		</div>
							</div>
						</div>
					</div>
				</section>
				<?php } ?>

				<?php if(!$is_rental_contract) { ?>
				<section class="content contractnewclass gj_depen_cont_vw" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php //echo 'Dependants';?>
				    			<?php echo 'Room Occupants';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="" id="">

									<div class="">

										<div class="col-xs-2 form-group">
						            		Name
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Relation
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Nationality
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Gender
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		Telephone No
						        		</div>

						        		<div class="col-xs-2 form-group">
						            		DOB
						        		</div>

						        		<!-- <div class="col-xs-2 form-group">
						            		Passport No
						        		</div> -->

					        		</div>


					        		<div class="gj_classforview_depends">
					        		</div>


					        	</div>
					        </div>
					    </div>
					</div>
				</section>
				<?php } ?>



				<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'General Information';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="insiderows">

										 <div class="col-xs-4 form-group">
								            		<label>Deposit :</label>
								           			<span id="depositamountid"></span>
								        </div>

					        			<div class="col-xs-4 form-group">
								            		<label>Contract Date :</label>
								           			<span id="contractdateid"></span>
								        </div>
								        <div class="col-xs-4 form-group">
								            		<label>Contract Place :</label>
								           			<span id="contractplaceid"></span>
								        </div>

								        <div class="col-xs-4 form-group">
								            		<label>Template :</label>
								           			<span id="Templatenameid"></span>
								        </div>
								        

				        		</div>



							</div>
						</div>
					</div>
				</section>
				
					<?php if(!$is_rental_contract) { ?>
					<section class="content contractnewclass" style="float:none;">
					<div class="row">
				  		<div class="col-md-12 insidecolstyle">
				    		
				    		<h4 class="box-title">
				    			<?php echo 'Contract - Meter Reading ';?>
				    			
				    		</h4>
							<div class="box box-info">
								<div class="" id="">

									<div class="box box-info">

										<!--<div class="gj_payment_tits takaoiplilz">-->

										<div class="gj_col_div form-group">
						            		Meter no 
						        		</div>

						        		 <div class="gj_col_div form-group">
						            	   Meter Type
						        		</div>

						        		 <div class="gj_col_div form-group">
						            		Reading at start
						        		</div>

						        		<div class="gj_col_div form-group">
						            		Meter Rate
						        		</div> 


						        		<div class="gj_col_div form-group">
						                 	Due Date
						        		</div>
						        		<div class="gj_col_div form-group">
						            		Billing Type
						        		</div>
						        		
						        		<div class="gj_col_div form-group">
						            			Billing Option
						        		</div>

					     <!--   		</div>-->


					        		
					        		
					        		<div class="classforviewreadings">
					        		</div>
					        		
					        		


					        	</div>
					        </div>
					</div>
					</div>
				</section>
					<?php } ?>





      </div>
      <div class="modal-footer">
      	<button type="submit" form="gatewayContractForm" name="submitcontract" value="submit" class="btn btn-success" id="submitcontractform">Create</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>













<style type="text/css">

.floatinputselectmargin {
    float: left;
    margin-left: -23px;
    width: 80% !important;
}
	
	.textforsameline label{
	
	position: relative;
	top: 9px;
}
.textforsameline input{
	width: 18px;
	text-align: center;
	float: left;
	padding-right: 10px;
	margin: -6px 5px 10px 0px;
}
.rowsforpaymentmanagement{
	float:left;
}
.rowsformeter{
   float:left;
}
.classforviewreadings{
    float:left;
}
.box-title.newclassforutilheadr {
     clear:both;
}
.insiderowsnotfixed {

    width: 100%;
    float: left;

}
.noteclassf{
    width: 100%;
    float: left;
    text-align: right;
    padding: 3px 15px;
    color: #8e8e8e;
}
</style>


<script>


  function meters_data(id){
     // alert(id)
      $(document).ready(function(e){
          
    if (confirm('Are you sure ?')) {
       // alert('sdsdsd')
        $("#devondzqkl" + id ).remove();
        
    //  $.ajax({  
    //      type:"GET",  
    //      url:"delete.php?id="+id,  
    //      //url: '<?php echo WEB_URL."contract/delete.php"; ?>';
    //      //data:"fname="+fname+'&lname='+lname,  
    //      success: function(data){  
    //         //alert(data);  
    //         window.location.reload();
    //      }  
    //   });     
    console.log('ok');
    }else
    {
    console.log('cancel')
    }
          
          
      });   
  }




//   $(document).ready(function(){
//   $("#remove_contract").click(function(){
      
//       var meters_no = $('#meters_no').val();
//       alert(meters_no)
//       $.ajax({  
//          type:"GET",  
//          url:"delete.php?id=",  
//          //url: '<?php echo WEB_URL."contract/delete.php"; ?>';
//          //data:"fname="+fname+'&lname='+lname,  
//          success: function(data){  
//             alert(data);  
//          }  
//       });   
      
      
      
//     //$("#devondzqkl").remove();
//   // alert('sdjs')
//   });
// });  
   
    
</script>

<script>
	function create_billing() {
    	$('.gj_billing_from').attr('type', 'text');
    	$('.gj_billing_to').attr('type', 'text');
    	$('.gj_b_active').val(2);
    	$('.gj_bill_sts').val('Close');

    	$('.gj_hdn_daily_rate').attr('disabled', true);
    	$('.gj_billing_remark').attr('readonly', true);
    	$('.gj_billing_active').prop('checked', false);
    	$('.gj_billing_active').attr('disabled', true);
    	$('.gj_billing_from').attr('readonly', true);
    	$('.gj_billing_to').attr('readonly', true);
    	$('.gj_billing_mcr').attr('readonly', true);

    	var html  = "";
       	html+='<div class="gj_mul_bill_cyc_div row"><div class="gj_mul_bill_del_chk col-md-1"><label>#</label><input type="checkbox" name="billcyclecheck[]" class="gj_billcyclecheck"><input type="hidden" name="billing_id[]" value="" ></div><div class="gj_mul_bill_daily_rate_chk col-md-1"><label>Daily Rate</label><input type="checkbox" name="hdn_daily_rate[]" class="gj_hdn_daily_rate"><input type="hidden" name="billing_daily_rate[]" value="2" class="gj_billing_daily_rate"></div><div class="gj_mul_billing_unit_no_div col-md-2"><label>Unit No</label><input class="gj_billing_unit_no"  type="text" name="billing_unit_no[]" readonly value="<?php echo htmlspecialchars($unit_details, ENT_QUOTES, 'UTF-8'); ?>"></div><div class="gj_mul_billing_from_div col-md-2"><label>From</label><input class="gj_billing_from"  type="date" name="billing_from[]" min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($billing_from_default, ENT_QUOTES, 'UTF-8'); ?>"></div><div class="gj_mul_billing_to_div col-md-2"><label>To</label><input class="gj_billing_to"  type="date" name="billing_to[]" value="<?php echo htmlspecialchars($billing_to_default, ENT_QUOTES, 'UTF-8'); ?>"></div><div class="gj_mul_billing_mcr_div col-md-2"><label class="gj_rent_dm_label">Rent Per Month</label><input class="gj_billing_mcr"  type="text" name="billing_monthly_contract_rent[]" value="<?php echo htmlspecialchars($billing_rent_default, ENT_QUOTES, 'UTF-8'); ?>"></div><div class="gj_mul_billing_remark_div col-md-2"><label>Remarks</label><input class="gj_billing_remark"  type="text" name="billing_remark[]" value=""></div><div class="gj_mul_billing_active_div col-md-2"><label>Set as Active</label><input type="checkbox" checked name="billing_active[]" class="gj_billing_active"><input type="hidden" name="is_active[]" class="gj_b_active" value="1"></div><div class="gj_mul_billing_status_div col-md-2"><label>Status</label><input type="text" readonly name="bill_sts[]" class="gj_bill_sts" value="Open"></div></div>';
       
        $(".gj_mul_bill_cyc_sec").prepend(html);
    }

    $("#gj_createrow_billingcyc").click(function() { 
    	$.confirm({
            title: '',
            content: 'Do You Want Close the Existing Billing Cycle?',
            icon: 'fa fa-exclamation',
            theme: 'modern',
            closeIcon: true,
            animation: 'scale',
            type: 'purple',
            buttons: {
                Yes: function(){
                    create_billing();
                },No: function(){
                    
                }
            }
        });
    });


	$("#gj_deleterow_billingcyc").click(function() {
		var bl_row_count         = $(".gj_mul_bill_cyc_sec").find('input[name="billcyclecheck[]"]').length;
        var checked_bl_row_count = $('[name="billcyclecheck[]"]:checked').length;
 
        if(bl_row_count != checked_bl_row_count) {
            $(".gj_mul_bill_cyc_sec").find('input[name="billcyclecheck[]"]').each(function() {
                if($(this).is(":checked")) {
                	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_b_active').val() == 2) {
                    	$(this).closest(".gj_mul_bill_cyc_div").remove();
                	} 
                }
            });
        } else {
            alert("All rows can't be deleted");
        }
    });

    $('body').on('change', '.gj_billing_active', function(){
    	$('.gj_b_active').val(2);
    	$(this).closest('.gj_mul_bill_cyc_div').find('.gj_b_active').val(1);

    	$('.gj_billing_active').prop('checked', false);
    	$(this).prop('checked', true);

    	$('.gj_contract_unit_no').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_unit_no').val());
    	$('.gj_contract_checkin').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').val());
    	$('.gj_contract_check_out').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_to').val());
    	$('.gj_monthly_contract_rent').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_mcr').val());
    	$('.gj_con_remark').val($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_remark').val());

    	$('.gj_monthly_contract_rent').trigger('change');

    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_hdn_daily_rate').is(":checked")) {
    		$('.gj_billing_cycle_select').val(3);
    		$('.gj_billcycle_div_sec').slideUp();
			$('.gj_billcycle_div_sec input').val(0);	
			$('.gj_daily_rate').val(1);
    	} else {
    		$('.gj_daily_rate').val(2);
    		$('.gj_billing_cycle_select').val(1);	
    		$('.gj_billcycle_div_sec').slideDown();
			$('.gj_monthly_contract_rent').trigger('change');
    	}
    });

    $('body').on('change', '.gj_hdn_daily_rate', function(){
    	if($(this).is(":checked")) {
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_daily_rate').val(1);
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_rent_dm_label').text('Rent Per Days');
					
			$('.gj_daily_rate').val(1);

			if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
				$('.gj_billing_cycle_select').val(3);	
				$('.gj_billcycle_div_sec input').val(0);
	    		$('.gj_billcycle_div_sec').slideUp();
	    	} else {
				$('.gj_billing_cycle_select').val(1);	
				$('.gj_monthly_contract_rent').trigger('change');			
	    		$('.gj_billcycle_div_sec').slideDown();
	    	}			
    	} else {
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_daily_rate').val(2);
    		$(this).closest('.gj_mul_bill_cyc_div').find('.gj_rent_dm_label').text('Rent Per Month');
			
			$('.gj_daily_rate').val(2);
			$('.gj_billing_cycle_select').val(1);	
    		$('.gj_billcycle_div_sec').slideDown();
			$('.gj_monthly_contract_rent').trigger('change');			
    	}
    });

    $('body').on('keyup', '.gj_billing_unit_no', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_contract_unit_no').val($(this).val());
    	}
    });

    $('body').on('change', '.gj_billing_from', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_contract_checkin').val($(this).val());
    	}
    });

    $('body').on('change', '.gj_billing_to', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_contract_check_out').val($(this).val());
    	}
    });

    $('body').on('change', '.gj_billing_mcr', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_monthly_contract_rent').val($(this).val());
    		$('.gj_monthly_contract_rent').trigger('change');
    	}
    });

    $('body').on('change', '.gj_billing_remark', function(){
    	if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_active').is(":checked")) {
    		$('.gj_con_remark').val($(this).val());
    	}
    });

	$("#gj_createrow_depends").click(function() {  
    var html  = "";

    html += '<div class="rowsfor_depend_management gj_depen_cont_row anflinpztz" style="display:flex; flex-wrap:wrap; border-bottom: 1px solid #ccc; padding-top:20px; padding-bottom:30px;">';
    
    html += '<div class="col-xs-2 form-group anjhpujjik">';
    html += '<label>Name</label>';
    html += '<div style="display:flex; align-items:center;gap:10px;">';
    html += '<input type="checkbox" name="depencheck[]" style="width:18px; height:18px;">';
    html += '<input type="text" name="depen_name[]" placeholder="Name" class="depen_name ahjmkcljckxjc" value="" required style="margin-left:unset;">';
    html += '</div></div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Relation</label>';
    html += '<input type="text" placeholder="Relation" name="depen_relation[]" class="depen_relation" value="" required>';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Nationality</label>';
    html += '<select name="depen_nationality[]" class="depen_nationality"><?php echo $cnty; ?></select>';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Gender</label>';
    html += '<select name="depen_gender[]" class="depen_gender">';
    html += '<option value="">Select Gender</option>';
    html += '<option value="Male">Male</option>';
    html += '<option value="Female">Female</option>';
    html += '<option value="Others">Others</option>';
    html += '</select></div>';
    
    html += '<div class="col-xs-2 form-group">';
    html += '<label>Occupant Type</label>';
    html += '<select name="occ_type[]" class="occ_type">';
    html += '<option value="owner">Owner</option>';
    html += '<option value="occupant">Occupant</option>';
    html += '</select></div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Telephone.No</label>';
    html += '<input type="text" placeholder="Telephone No" name="depen_ph_no[]" class="depen_ph_no" value="">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>DOB</label>';
    html += '<input type="date" name="depen_dob[]" placeholder="DOB" class="depen_dob" value="" required>';
    html += '<input type="hidden" name="depen_passport_no[]" placeholder="Passport No" class="depen_passport_no" value="">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Visitor Type</label>';
    html += '<select name="depen_visitor_type[]" class="depen_visitor_type"><option value="cambodian_citizen">Cambodian Citizen</option><option value="foreigner">Foreigner</option></select>';
    html += '</div>';

    html += '<div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">';
    html += '<label>Passport Photo</label><input type="file" name="depen_passport_photo[]" accept="image/jpeg,image/png,application/pdf">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">';
    html += '<label>Passport Expiry Date</label><input type="date" name="depen_passport_expiry_date[]">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">';
    html += '<label>Identity Card</label><input type="file" name="depen_identity_card_photo[]" accept="image/jpeg,image/png,application/pdf">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">';
    html += '<label>Upload Visa</label><input type="file" name="depen_visa_file[]" accept="image/jpeg,image/png,application/pdf">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group depen-foreigner-document" style="display:none;">';
    html += '<label>Visa Expiry Date</label><input type="date" name="depen_visa_expiry_date[]">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Laundry Service</label><select name="depen_laundry_service[]"><option value="no">No</option><option value="yes">Yes</option></select>';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>Choose Parking</label>';
    html += '<select name="depen_parking[]" class="choose-parking-select">';
    html += '<option value="0">Select Parking</option>';
    html += '</select></div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>From Date</label>';
    html += '<input type="date" name="depen_from_date[]" placeholder="From Date" class="depen_from_date" value="">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group">';
    html += '<label>To Date</label>';
    html += '<input type="date" name="depen_to_date[]" placeholder="To Date" class="depen_to_date" value="">';
    html += '</div>';
    
    html += '<div class="col-xs-2 form-group">';
    html += '<label>Password</label>';
    html += '<input type="password" name="depen_password[]" placeholder="Password" class="depen_password" value="">';
    html += '</div>';

    html += '<div class="col-xs-2 form-group d_Flex">';
    html += '<a href="#!" class="qr-btn">Access QR code</a>';
    html += '</div>';

    html += '<div class="col-xs-2 form-group d_Flex">';
    html += '<a href="#!" class="qr-btn" data-bs-toggle="modal" data-bs-target="#parking-qr">Parking QR code</a>';
    html += '</div>';

    html += '</div>';

    $("#gj_insiderows_depen_insertdiv").append(html);
    $('select[name="to[]"]').trigger('change');
    
    updateChooseParkingDropdowns();  
});

$('body').on('change', '.depen_visitor_type', function() {
    $(this).closest('.gj_depen_cont_row').find('.depen-foreigner-document').toggle($(this).val() === 'foreigner');
});

$(document).ready(function() {
    let parkingSlots = new Set();
    let existingRowsCount = $('#parking-container .parking-row').length;

    function generateSlots(from, to) {
        let slots = [];
        let start = parseInt(from.match(/\d+/)[0]);
        let end = parseInt(to.match(/\d+/)[0]);
        let prefix = from.match(/[a-zA-Z]+/)[0];

        for (let i = start; i <= end; i++) {
            slots.push(prefix + i);
        }
        return slots;
    }

    function updateAvailableSlots() {
        let selectedRanges = [];
        $('.parking-row').each(function() {
            let from = $(this).find('.from-select').val();
            let to = $(this).find('.to-select').val();
            if (from && to) {
                selectedRanges.push({ from, to });
            }
        });

        parkingSlots.clear();

        selectedRanges.forEach(range => {
            let slots = generateSlots(range.from, range.to);
            slots.forEach(slot => parkingSlots.add(slot));
        });

        updateChooseParkingDropdowns();
    }

    function updateChooseParkingDropdowns() {
        $('.choose-parking-select').each(function() {
            let $select = $(this);
            let selectedValue = $select.val();
            $select.empty();
            $select.append('<option value="">Select Parking</option>');
            parkingSlots.forEach(slot => {
                let isAssigned = false;
                $('.choose-parking-select').not($select).each(function() {
                    if ($(this).val() === slot) {
                        isAssigned = true;
                    }
                });
                if (!isAssigned || slot === selectedValue) {
                    $select.append(`<option value="${slot}" ${slot === selectedValue ? 'selected' : ''}>${slot}</option>`);
                }
            });
        });
    }

    function validateToSelect($row) {
        let $fromSelect = $row.find('.from-select');
        let $toSelect = $row.find('.to-select');
        let fromVal = $fromSelect.val();
        
        if (fromVal) {
            let prefix = (fromVal.match(/[a-zA-Z]+/) || [''])[0];
            let start = parseInt(fromVal.match(/\d+/)[0]);

            $toSelect.find('option').each(function() {
                let toVal = $(this).val();
                if (toVal) {
                    let toPrefix = (toVal.match(/[a-zA-Z]+/) || [''])[0];
                    let toStart = parseInt(toVal.match(/\d+/)[0]);

                    if (toPrefix !== prefix || toStart < start) {
                        $(this).prop('disabled', true);
                    } else {
                        $(this).prop('disabled', false);
                    }
                }
            });
        } else {
            $toSelect.find('option').prop('disabled', true);
        }
    }

    function addParkingRow() {
        let $container = $('#parking-container');
        let $lastRow = $container.find('.parking-row:last-child');
        let $newRow = $lastRow.clone();

        $newRow.find('.from-select').val('');
        $newRow.find('.to-select').val('').find('option').prop('disabled', false);
        $container.append($newRow);
        validateToSelect($newRow); 
        updateAvailableSlots();
        
        let count = $('#parking-container .parking-row').length;
        $('#total_reserved_parking').val(count);
    }

    function deleteParkingRow($row) {
        let $container = $('#parking-container');
        if ($container.find('.parking-row').length > 1) {  
            $row.remove();
            updateAvailableSlots();
            
            let count = $('#parking-container .parking-row').length;
            $('#total_reserved_parking').val(count);
        }
    }

    function generateParkingRows(count) {
        let $container = $('#parking-container');
        let currentRows = $container.find('.parking-row').length;

        if (count > currentRows) {
            let rowsToAdd = count - currentRows;
            while (rowsToAdd > 0) {
                addParkingRow();
                rowsToAdd--;
            }
        } else if (count < currentRows && count > existingRowsCount) {
            let rowsToDelete = currentRows - count;
            while (rowsToDelete > 0) {
                $container.find('.parking-row:last-child').remove();
                rowsToDelete--;
            }
            updateAvailableSlots();
        }
    }

    function validateRowBeforeClone($row) {
        let fromVal = $row.find('.from-select').val();
        let toVal = $row.find('.to-select').val();

        if (!fromVal || !toVal) {
            alert("Please select both 'From' and 'To' options before adding a new row.");
            return false;
        }
        return true;
    }

    $('#total_reserved_parking').on('input', function() {
        let count = parseInt($(this).val());
        if (count && count > 0) {
            generateParkingRows(count);
        }
    });

    $('#parking-container').on('change', '.from-select', function() {
        let $row = $(this).closest('.parking-row');
        validateToSelect($row);
        updateAvailableSlots();
    });

    $('#parking-container').on('change', '.from-select, .to-select', function() {
        updateAvailableSlots();
    });

    $('#parking-container').on('click', '.add-row', function() {
        let $lastRow = $('#parking-container .parking-row:last-child');
        if (validateRowBeforeClone($lastRow)) {
            addParkingRow();
        }
    });

    $('#parking-container').on('click', '.delete-row', function() {
        let $row = $(this).closest('.parking-row');
        deleteParkingRow($row);
    });

    $('.insiderows').on('change', '.choose-parking-select', function() {
        updateChooseParkingDropdowns();
    });

    $('#parking-container .parking-row').each(function() {
        validateToSelect($(this)); 
    });
    updateAvailableSlots(); 
});
	$("#gj_dele_row_depends").click(function() {
		$("#gj_insiderows_depen_insertdiv").find('input[name="depencheck[]"]').each(function() {
            if($(this).is(":checked"))
            {
                $(this).parents("#gj_insiderows_depen_insertdiv .gj_depen_cont_row").remove();
            }
        });

        /*var row_count         = $("#gj_insiderows_depen_insertdiv").find('input[name="depencheck[]"]').length;
        var checked_row_count = $('[name="depencheck[]"]:checked').length;
 
        if(row_count != checked_row_count) {
            $("#gj_insiderows_depen_insertdiv").find('input[name="depencheck[]"]').each(function() {
                if($(this).is(":checked"))
                {
                    $(this).parents("#gj_insiderows_depen_insertdiv .gj_depen_cont_row").remove();
                }
            });
        } else {
            alert("All rows can't be deleted");
            return false;
        }*/
    });

    $("#gj_createrow_items").click(function() {  
        var html  = "";
       html+='<div class="rowsfor_itemz_management gj_itemz_cont_row"><div class="col-xs-2 form-group anflinpztz"><span class="floatinputcheck"><input type="checkbox" name="itemzcheck[]"><input type="hidden" name="itemzeditid[]"></span><input class="ahjmkcljckxjc" type="text" name="issued_item[]" placeholder="Item" class="issued_item"></div><div class="col-xs-2 form-group"><input type="text" placeholder="Item Description" name="issued_item_desc[]" class="issued_item_desc"></div><div class="col-xs-2 form-group"><input type="date" placeholder="Issued Date" name="item_issued_date[]" class="item_issued_date"></div><div class="col-xs-2 form-group"><input type="date" placeholder="Return Date" name="item_return_date[]" class="item_return_date"></div><div class="col-xs-2 form-group"><input type="text" placeholder="Remarks" name="item_remarks[]" class="item_remarks"></div><div class="col-xs-2 form-group"><select class="close_status" name="close_status[]"><option value="2"> No</option><option value="1"> Yes</option></select></div></div>';
       
        $("#gj_insiderows_itmz_insertdiv").append(html);
    });


	$("#gj_dele_row_items").click(function() {
        $("#gj_insiderows_itmz_insertdiv").find('input[name="itemzcheck[]"]').each(function() {
            if($(this).is(":checked"))
            {
                $(this).parents("#gj_insiderows_itmz_insertdiv .gj_itemz_cont_row").remove();
            }
        });

        /*var row_count         = $("#gj_insiderows_itmz_insertdiv").find('input[name="itemzcheck[]"]').length;
        var checked_row_count = $('[name="itemzcheck[]"]:checked').length;
 
        if(row_count != checked_row_count) {
        } else {
            alert("All rows can't be deleted");
            return false;
        }*/
    });

    $('body').on('keyup', '.gj_monthly_contract_rent', function(){
	  	var mrc = 0;
	  	if($(this).val()) {
	  		mrc = $(this).val();

	  		var mrc_28 = mrc / 28;
	  		var mrc_29 = mrc / 29;
	  		var mrc_30 = mrc / 30;
	  		var mrc_31 = mrc / 31;

	  		mrc_28 = mrc_28.toFixed(2);
	  		mrc_29 = mrc_29.toFixed(2);
	  		mrc_30 = mrc_30.toFixed(2);
	  		mrc_31 = mrc_31.toFixed(2);

	  		$('.gj_rent_value_28').val(mrc_28);
	  		$('.gj_rent_value_29').val(mrc_29);
	  		$('.gj_rent_value_30').val(mrc_30);
	  		$('.gj_rent_value_31').val(mrc_31);
	  	}
	});

	$('body').on('change', '.gj_monthly_contract_rent', function(){
	  	var mrc = 0;
	  	if($(this).val()) {
	  		mrc = $(this).val();

	  		var mrc_28 = mrc / 28;
	  		var mrc_29 = mrc / 29;
	  		var mrc_30 = mrc / 30;
	  		var mrc_31 = mrc / 31;

	  		mrc_28 = mrc_28.toFixed(2);
	  		mrc_29 = mrc_29.toFixed(2);
	  		mrc_30 = mrc_30.toFixed(2);
	  		mrc_31 = mrc_31.toFixed(2);

	  		$('.gj_rent_value_28').val(mrc_28);
	  		$('.gj_rent_value_29').val(mrc_29);
	  		$('.gj_rent_value_30').val(mrc_30);
	  		$('.gj_rent_value_31').val(mrc_31);
	  	}
	});
</script>

<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> -->


<script>


	// For Adding and Deleting New Row start -----------------------------------------------------------
$(document).ready(function()
{  
	var isRentalContract = $('#is_rental_contract_flag').val() === '1';
	var isAutoInvoiceContract = $('#is_auto_invoice_contract_flag').val() === '1';
	var currentDate = '<?php echo date('Y-m-d'); ?>';

	function updateDepositAmountState() {
		var hasDeposit = $('[name=deposit_avilable]').val() === '1';
		$('[name=deposit_amount]').prop('disabled', !hasDeposit);
		if (!hasDeposit) {
			$('[name=deposit_amount]').val('0.00');
		}
	}
	$('[name=deposit_avilable]').on('change', updateDepositAmountState);
	updateDepositAmountState();



	window.validateMe = function() {
		var valid = true;
		if(isAutoInvoiceContract) {
			$('.invoice_date').each(function() {
				if(!$(this).val()) {
					$(this).css('border', '1px solid red').focus();
					valid = false;
					return false;
				}
				$(this).css('border', '');
			});
		}

		if(!valid) {
			alert('Please enter an invoice date for every invoice row.');
		}
		return valid;
	};


	$(document).off('click.generateContractPreview', '#contractgenview').on('click.generateContractPreview', '#contractgenview', function(event){
		if (typeof room_rent_cal === 'function') {
			room_rent_cal();
		}

		event.preventDefault();

		var bcun = 0;
		var bcfr = 0;
		var bcto = 0;
		var bcrt = 0;

		if(isRentalContract) {
			$("input:checkbox[class=gj_billing_active]:checked").each(function () {
				if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_unit_no').val()) {
					bcun = 1;
				} else {
					$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_unit_no').css('border','1px solid red');
					$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_unit_no').focus();
				}

				if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').val()) {
					bcfr = 1;
				} else {
					$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').css('border','1px solid red');
					$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').focus();
				}

				if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_to').val()) {
					bcto = 1;
				} else {
					$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_to').css('border','1px solid red');
					$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_to').focus();
				}

				if($(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_mcr').val()) {
					bcrt = 1;
				} else {
					$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_mcr').css('border','1px solid red');
					$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_mcr').focus();
				}
			});	
			/*
			 * Billing dates can already be populated when Generate Contract opens.
			 * The change handler does not run in that case, so keep the hidden
			 * contract dates in sync before validating the form.
			 */
			var $activeBillingRow = $('.gj_billing_active:checked').first().closest('.gj_mul_bill_cyc_div');
			if($activeBillingRow.length) {
				$('.gj_contract_checkin').val($activeBillingRow.find('.gj_billing_from').val());
				$('.gj_contract_check_out').val($activeBillingRow.find('.gj_billing_to').val());
			}
		}

		// SCON deals have no billing-cycle rows; use the selected contract date
		// for the contract's required start and end date fields.
		if(!isRentalContract && $('[name=contract_date]').val()) {
			$('[name=checkin]').val($('[name=contract_date]').val());
			$('[name=checkout]').val($('[name=contract_date]').val());
		}

		// alert(bcun +'---'+ bcfr +'---'+ bcto +'---'+ bcrt);
		
		if(isRentalContract && (bcun == 0 || bcfr == 0 || bcto == 0 || bcrt == 0)) {
			alert("Please fill the fields of Active Billing Cycle");
		} else if(!isRentalContract && $('[name=contract_date]').val()==""){
			$('[name=contract_date]').css('border','1px solid red');
			$('[name=contract_date]').focus();
			alert('Please enter the contract date.');
		} else if($('[name=checkin]').val()==""){
			$('[name=checkin]').css('border','1px solid red');
			$('[name=checkin]').focus();
			alert('Please enter the contract start date.');
		}else if($('[name=checkout]').val()==""){
			$('[name=checkout]').css('border','1px solid red');
			$('[name=checkout]').focus();
			alert('Please enter the contract end date.');
		}else if(isRentalContract && $('[name=billing_cycle]').val()==""){
			$('[name=billing_cycle]').css('border','1px solid red');
			$('[name=billing_cycle]').focus();
			alert('Please select the billing cycle.');
		}else if($('[name=sale_or_rent_amount]').val()==""){
			$('[name=sale_or_rent_amount]').css('border','1px solid red');
			$('[name=sale_or_rent_amount]').focus();
			alert('Please enter the contract amount.');
		}/*else if($('[name=witnes_name]').val()==""){
			$('[name=witnes_name]').css('border','1px solid red');
			$('[name=witnes_name]').focus();
		}else if($('[name=witnes_tel]').val()==""){
			$('[name=witnes_tel]').css('border','1px solid red');
			$('[name=witnes_tel]').focus();
		}else if($('[name=witness_doc_detail]').val()==""){
			$('[name=witness_doc_detail]').css('border','1px solid red');
			$('[name=witness_doc_detail]').focus();
		}else if($('[name=witness_memo]').val()==""){
			$('[name=witness_memo]').css('border','1px solid red');
			$('[name=witness_memo]').focus();
		}*/else if($('[name=deposit_avilable]').val()=="1" && $('[name=deposit_amount]').val()==""){
			$('[name=deposit_amount]').css('border','1px solid red');
			$('[name=deposit_amount]').focus();
			alert('Please enter the deposit amount.');
		}/*else if($('[name=witness_document]').val()==""){
			$('[name=witness_document]').css('border','1px solid red');
			$('[name=witness_document]').focus();
		}else if($('[name=contract_document]').val()==""){
			$('[name=contract_document]').css('border','1px solid red');
			$('[name=contract_document]').focus();
		}*/else if($('[name=contract_date]').val()==""){
			$('[name=contract_date]').css('border','1px solid red');
			$('[name=contract_date]').focus();
			alert('Please enter the contract date.');
		}else if($('[name=contract_place]').val()==""){
			$('[name=contract_place]').css('border','1px solid red');
			$('[name=contract_place]').focus();
			alert('Please enter the contract place.');
		}else if($('[name=template]').val()==""){
			$('[name=template]').css('border','1px solid red');
			$('[name=template]').focus();
			alert('Please select a contract template.');
		}else{


			$("#fromdateid").html($('[name=checkin]').val());
			$("#todateid").html($('[name=checkout]').val());
			$("#bilingcycleid").html(isRentalContract ? $('[name=billing_cycle] option:selected').text() : 'N/A');
			$("#salorrentamountid").html($('[name=sale_or_rent_amount]').val());
			$("#depositamountid").html($('[name=deposit_amount]').val());
			$("#contractdateid").html($('[name=contract_date]').val());
			$("#contractplaceid").html($('[name=contract_place]').val());
			
			$("#Templatenameid").html($('[name=template] option:selected').text());
			

			var utilitytype='';
			var indexmeterr='';
			var amountperunit='';
			var payperiod='';
			var utilitycontent = '';

			// $( ".insiderowsnotfixed" ).each(function( index ) {
			$( ".rowsforutilitymanagement" ).each(function( index ) {
			  utilitytype=$(this).find('.gj_utility_contract_mastername').val();
			  // utilitytype=$(this).find('.floatinputselect option:selected').text();
			  // utilitytype=$(this).find('.gj_vu_name').text();

			  indexmeterr =$(this).find('.gj_meter_read').val();
			  // indexmeterr =$(this).find('.indexmeterreadings').val();
			  // indexmeterr =$(this).find('.gj_vu_meter').val();

			  amountperunit =$(this).find('.utilityamntperunit').val();
			  // amountperunit =$(this).find('.gj_vu_amnt').val();

			  payperiod =$(this).find('.utilityperiod option:selected').text();
			  utilitycontent+='<div><div class="col-xs-3 form-group">'+utilitytype+'</div>';
			   utilitycontent+='<div class="col-xs-3 form-group">'+indexmeterr+'</div>';
			  utilitycontent+='<div class="col-xs-3 form-group">'+amountperunit+'</div>';
			  utilitycontent+='<div class="col-xs-3 form-group">'+payperiod+'</div></div>';
			});

			$('.classforviewutility').html(utilitycontent);

			var installmenttype='';
			var payment_issue_date='';
			var payname='';
			var payamount='';
			var payduedate='';
			var paystatus='';
			var paynote = '';
			var paymentcontent = '';
			$( ".rowsforpaymentmanagement" ).each(function( index ) {
			  installmenttype=$(this).find('.gj_installmenttype option:selected').text();
			  payment_issue_date=$(this).find('.payment_issue_date').val();
			  // payname=$(this).find('.payment_name').val();
			  payamount =$(this).find('.payment_amount').val();
			  // payduedate =$(this).find('.payment_duedate').val();
			  paystatus =$(this).find('.paymentstatus option:selected').text();
			  paynote = $(this).find('.notesforpayment').val();
			  paymentcontent+='<div class=""><div class="gj_col_div form-group">'+installmenttype+'</div>';
			  // paymentcontent+='<div class="gj_col_div form-group">'+payment_issue_date+'</div>';
			  // paymentcontent+='<div class="gj_col_div form-group">'+payname+'</div>';
			  // paymentcontent+='<div class="gj_col_div form-group">'+payduedate+'</div>';
			  paymentcontent+='<div class="gj_col_div form-group">'+payamount+'</div>';
			  paymentcontent+='<div class="gj_col_div form-group">'+paystatus+'</div>';
			  paymentcontent+='<div class="gj_col_div form-group">'+paynote+'</div></div>';
			});
			$('.classforviewpayments').html(paymentcontent);
			
			
			var readingcontent = '';
			var meter_no = '';
			var meter_type = '';
			var reading_at = '';
			var reading_rate = '';
			var duedate = '';
			var billing_type = '';
			//var weeksanddayas = '';
			
			
			$('.rowsformeter').each(function( index ) {
			    meter_no = $(this).find('.meter_no').val();
			    meter_type = $(this).find('.meter_type').val();
			    reading_at = $(this).find('.reading_at').val();
			    reading_rate = $(this).find('.reading_rate').val();
			    duedate = $(this).find('.duedate').val();
			    billing_type = $(this).find('.billing_type').val();
			    
			    
			    readingcontent+='<div class="gj_col_div form-group">'+meter_no+'</div><div class="gj_col_div form-group">'+meter_type+'</div><div class="gj_col_div form-group">'+reading_at+'</div><div class="gj_col_div form-group">'+reading_rate+'</div><div class="gj_col_div form-group">'+duedate+'</div><div class="gj_col_div form-group">'+billing_type+'</div>';
			});
			
			$('.classforviewreadings').html(readingcontent);
			
			
			
			

			var no_guest=$('.gj_no_guest').val();
			var no_adult=$('.gj_no_adult').val();
			var no_child=$('.gj_no_child').val();
			var no_pets=$('.gj_no_pets').val();
			var ocrm_content = '';
			  ocrm_content+='<div class=""><div class="col-xs-3 form-group">'+no_guest+'</div><div class="col-xs-3 form-group">'+no_adult+'</div><div class="col-xs-3 form-group">'+no_child+'</div>';
			  ocrm_content+='<div class="col-xs-3 form-group">'+no_pets+'</div>';

			$('.gj_classforview_ocrm').html(ocrm_content);

			var depen_name='';
			var payname='';
			var payamount='';
			var payduedate='';
			var paystatus='';
			var paynote = '';
			var depend_content = '';
			$( ".gj_depen_cont_row" ).each(function( index ) {

			  depen_name=$(this).find('.depen_name').val();
			  depen_relation=$(this).find('.depen_relation').val();
			  depen_nationality=$(this).find('.depen_nationality option:selected').text();
			  depen_gender=$(this).find('.depen_gender').val();
			  depen_ph_no =$(this).find('.depen_ph_no').val();
			  depen_dob =$(this).find('.depen_dob').val();
			  depen_passport_no =$(this).find('.depen_passport_no').val();

			  depend_content+='<div class=""><div class="col-xs-2 form-group">'+depen_name+'</div><div class="col-xs-2 form-group">'+depen_relation+'</div><div class="col-xs-2 form-group">'+depen_nationality+'</div><div class="col-xs-2 form-group">'+depen_gender+'</div>';
			  depend_content+='<div class="col-xs-2 form-group">'+depen_ph_no+'</div>';
			  depend_content+='<div class="col-xs-2 form-group">'+depen_dob+'</div>';
			  // depend_content+='<div class="col-xs-2 form-group">'+depen_passport_no+'</div>';
			});
			$('.gj_classforview_depends').html(depend_content);



			$('#contractviewmodal').modal('show');
		}



	});

    $(".createrowutil").click(function()
    {  
    	var classforadd=$(this).attr('data-adder');
    	var utiltype= $(this).attr('data-typesnew');
        var html  = "";
       html+='<div class="rowsforutilitymanagement"><div class="col-xs-3 form-group"><span class="floatinputcheck"><input type="checkbox" name="record[]"></span><select class="floatinputselect masterchange" name="utility_contract_master_id[]" required=""><option value="">     			Select</option>';	

       if(utiltype=='fixed'){					           		
       		var disablevalue='';
		<?php 
		$utility = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['history_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='1'",$link);
								           				 						           				
		while($utilitycrow=mysql_fetch_object($utility))
															{ ?>
		html+='<option value="<?php echo $utilitycrow->utility_master_id;?>"><?php echo $utilitycrow->utility_master_name;?></option>';
		<?php }  ?>
	}else{
		var disablevalue='disabled';
			<?php 
		$utility = mysql_query("SELECT tbl_utility_master.*,tbl_unit_utility.* FROM tbl_unit_utility LEFT JOIN tbl_utility_master ON tbl_utility_master.utility_master_id = tbl_unit_utility.utility_mastr_id WHERE tbl_unit_utility.utility_unit_primary_id='".$row['history_unit']."' AND tbl_unit_utility.unit_u_fixed_flag='0'",$link);
								           				 						           				
		while($utilitycrow=mysql_fetch_object($utility))
															{ ?>
		html+='<option value="<?php echo $utilitycrow->utility_master_id;?>"><?php echo $utilitycrow->utility_master_name;?></option>';
		<?php }  ?>
	}


		html+='</select>	</div>';
		html+='<input type="hidden" name="utility_contract_index_meter_reading[]" class="indexmeterreadings" value="0" >';
		html+='<div class="col-xs-3 form-group"><input type="text" name="utility_contract_amount_per_unit[]" class="utilityamntperunit" '+disablevalue+'></div>';
		html+='<div class="col-xs-3 form-group"><select class="utilityperiod" name="utility_contract_pay_period[]"><option value="">Select</option>';

		<?php 
			$billingcycle = mysql_query("SELECT tbl_billing_cycle.* FROM tbl_billing_cycle",$link);
								           				 						           				
		while($billingcrow=mysql_fetch_object($billingcycle))
		{ ?>
		html+='	<option value="<?php echo $billingcrow->tbl_billing_id;?>"><?php echo $billingcrow->tbl_billing_name;?></option>';
	<?php }  ?>
		html+='</select></div></div>';
       
        $("#"+classforadd).append(html);
    });
 
    // Find and remove selected table rows
    /*$(".delete-row").click(function()
    {
    	var classfordelete = $(this).attr('data-deleter');
        var row_count         = $("#"+classfordelete).find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
            $("#"+classfordelete).find('input[name="record[]"]').each(function()
            {
                if($(this).is(":checked"))
                {
                    $(this).parents("#"+classfordelete+" .rowsforutilitymanagement").remove();
                }
            });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }
    }); */

    $(".gj_del_fix_uty").click(function() {	
    	$("#insiderowsinsertdiv").find('input[name="record[]"]').each(function()
        {
            if($(this).is(":checked"))
            {
                $(this).parents("#insiderowsinsertdiv .rowsforutilitymanagement").remove();
            }
        });

    	/*var classfordelete = $(this).attr('data-deleter');
    	
        var row_count         = $("#"+classfordelete).find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
	        $("#"+classfordelete).find('input[name="record[]"]').each(function()
	        {
	            if($(this).is(":checked"))
	            {
	                $(this).parents("#"+classfordelete+" .rowsforutilitymanagement").remove();
	            }
	        });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }*/
    }); 

    $(".gj_del_notfix_uty").click(function() {	
    	$(".gj_not_fix_uty_sec").find('input[name="record_nf[]"]').each(function()
        {
            if($(this).is(":checked"))
            {
                $(this).parents(".gj_not_fix_uty_sec .insiderowsnotfixed").remove();
            }
        });

    	/*var classfordelete = $(this).attr('data-deleter');
    	
        var row_count         = $("#"+classfordelete).find('input[name="record[]"]').length;
        var checked_row_count = $('[name="record[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
	        $("#"+classfordelete).find('input[name="record[]"]').each(function()
	        {
	            if($(this).is(":checked"))
	            {
	                $(this).parents("#"+classfordelete+" .rowsforutilitymanagement").remove();
	            }
	        });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }*/
    });
}); 
// For Adding and Deleting New Row close ----------------------------------------------------------->
var sl_no_dh = <?php echo $dh_i; ?>;
$("#gj_createrow_dep_his").click(function() {  
	sl_no_dh = parseInt(sl_no_dh) + 1;
	var html  = "";
   html+='<div class="gj_rowsfordep_his"><div class="col-xs-2 form-group"><label>Sl.No</label><p class="gj_dh_sl_no">'+sl_no_dh+'</p></div><div class="col-xs-2 form-group"><label>Date</label><input type="date" placeholder="Date" name="deposit_date[]" class="deposit_date" value="<?php echo date('Y-m-d'); ?>"><input type="hidden" name="depeditid[]" value="" ></div><div class="col-xs-2 form-group"><label>Description</label><input type="text" placeholder="Description" name="deposit_desc[]" class="deposit_desc" value=""></div><div class="col-xs-2 form-group"><label>Payment Method</label><select  name="deposit_pay_method[]" class="deposit_pay_method"><?php echo $pay_med; ?></select></div><div class="col-xs-2 form-group"><label>Amount</label><input type="text" name="depodit_amount[]" placeholder="Amount" class="depodit_amount" value=""></div><div class="col-xs-2 form-group"><label>Action</label><select name="deposit_action[]" class="deposit_action"><option value="1"> Add </option><option value="2"> Subtract </option></select></div></div>';
       
    $("#gj_dep_his_main_div").append(html);
});

$('body').on('change', '.deposit_action', function(){
	var sub_total = 0;
	$(".depodit_amount").each(function () {
		if($(this).closest('.gj_rowsfordep_his').find('.deposit_action').val() == 1) {
			sub_total = sub_total + (parseFloat($(this).val()) || 0);
		} else {
			sub_total = sub_total - (parseFloat($(this).val()) || 0);
		}
    });

    sub_total = sub_total.toFixed(2);
    $('.gj_contract_deposit').val(sub_total);
});

$('body').on('change', '.depodit_amount', function(){
	var sub_total = 0;
	$(".depodit_amount").each(function () {
		if($(this).closest('.gj_rowsfordep_his').find('.deposit_action').val() == 1) {
			sub_total = sub_total + (parseFloat($(this).val()) || 0);
		} else {
			sub_total = sub_total - (parseFloat($(this).val()) || 0);
		}
    });

    sub_total = sub_total.toFixed(2);
    $('.gj_contract_deposit').val(sub_total);
});

$('body').on('keyup', '.depodit_amount', function(){
	var sub_total = 0;
	$(".depodit_amount").each(function () {
		if($(this).closest('.gj_rowsfordep_his').find('.deposit_action').val() == 1) {
			sub_total = sub_total + (parseFloat($(this).val()) || 0);
		} else {
			sub_total = sub_total - (parseFloat($(this).val()) || 0);
		}
    });

    sub_total = sub_total.toFixed(2);
    $('.gj_contract_deposit').val(sub_total);
});





$("#createrowpayment").click(function() {
    var html = "";

    html += '<div class="rowsforpaymentmanagement">';

    html += '<div class="col-xs-2 gj_col_div form-group" style="width: 3.667%;">';
    html += '<span class="floatinputcheck"><input type="checkbox" name="paymentcheck[]"></span>';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="date" name="invoice_date[]" value="' + currentDate + '" class="invoice_date" placeholder="Invoice Date"' + (isAutoInvoiceContract ? ' required' : '') + '>';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="date" name="invoice_due_date[]" value="' + currentDate + '" class="invoice_due_date" placeholder="Invoice Due Date">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="date" name="item_date[]" value="' + currentDate + '" class="item_date" placeholder="Item Date">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<select name="item_type[]" class="item_type gj_inv_itm_type">';
    html += '<option value="">Select Item Type</option>';
    html += '<option value="Utility">Utility</option>';
    html += '<option value="Payment">Payment</option>';
    html += '</select>';
    html += '</div>';
    
    

    html += '<div class="gj_col_div form-group">';
    html += '<select class="gj_inv_itm" name="invoice_item[]">';
    html += '<option value="">Select Invoice Item</option>';
    
    <?php
    $payment = mysql_query("SELECT tbl_payment_types.* FROM tbl_payment_types", $link);
                                    while($rows = mysql_fetch_array($payment)) { ?>
    html +=  '<option value="<?php echo $rows['payment_type_id'] ?>"><?php echo $rows['type_name'] ?> </option>';
    <?php  } ?>
    
    html += '</select>';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="text" class="notesforpayment" name="notesforpayment[]" placeholder="Description">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="text" name="units[]" class="units" placeholder="Units">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="text" name="rate[]" class="rate" placeholder="Rate">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<input type="text" name="total[]" class="total" placeholder="Total">';
    html += '</div>';

    html += '<div class="gj_col_div form-group">';
    html += '<select class="yes_no" name="yes_no[]">';
    html += '<option value="Yes">Yes</option>';
    html += '<option value="No">No</option>';
    html += '</select>';
    html += '</div>';
    
    html += '<div class="gj_col_div form-group">';
    html += '<input type="number" name="recurring_frequency[]" min="1" max="1200" value="12" aria-label="Recurring Frequency (months)">';
    html += '<input type="text" name="invoice_day[]" class="invoice_day" placeholder="Invoice day">';
    html += '</div>';


    $("#insiderowspaymentinsertdiv").append(html);
});


 	$("#delete-rowpayment").click(function()
    {
    	$("#insiderowspaymentinsertdiv").find('input[name="paymentcheck[]"]').each(function()
        {
            if($(this).is(":checked"))
            {
                $(this).parents("#insiderowspaymentinsertdiv .rowsforpaymentmanagement").remove();
            }
        });
        /*var row_count         = $("#insiderowspaymentinsertdiv").find('input[name="paymentcheck[]"]').length;
        var checked_row_count = $('[name="paymentcheck[]"]:checked').length;
 
        if(row_count != checked_row_count)
        {
	        $("#insiderowspaymentinsertdiv").find('input[name="paymentcheck[]"]').each(function()
	        {
	            if($(this).is(":checked"))
	            {
	                $(this).parents("#insiderowspaymentinsertdiv .rowsforpaymentmanagement").remove();
	            }
	        });
        }
        else
        {
            alert("All rows can't be deleted");
            return false;
        }*/
    });

 	$("#gj_clone_rowpayment").click(function() {
    	$("#insiderowspaymentinsertdiv .rowsforpaymentmanagement").each(function () {
    		var clone = $(this).clone();
    	    $("#insiderowspaymentinsertdiv").append(clone);
        });
    });




	$('body').on('change', '[name=customer_type]', function(){
          var customertype = $(this).val();
           $.ajax({
          type: 'POST',
          url: '<?php echo WEB_URL."ajax/changeownerrenterdev.php"; ?>',
          
          data: {customertype : customertype},
          success: function(data){
            $('[name=owner_or_renter]').html(data);
           
          },
         
        });
        });

	$('body').on('change', '[name=contract_type]', function(){
          var contracttype = $(this).val();
          if(contracttype==''){

          }else if(contracttype=='rent'){
          	$('.sale').show();
          	$('.inputrequired').attr('required','');
          }else if(contracttype=='sale'){
          	$('.sale').hide();
          	$('.inputrequired').removeAttr('required');
          }
        });

	$('body').on('change', '.masterchange', function(){
			var utiltyid = $(this).val();
			var units = '<?= $row['history_unit'] ?>';
			var selectors= $(this);
           $.ajax({
          type: 'POST',
          dataType: "json",
          url: '<?php echo WEB_URL."ajax/getallunitutilityvalues.php"; ?>',
          
          data: {utiltyid : utiltyid,units:units},
          success: function(data){
            selectors.parent().parent().find('.indexmeterreadings').val(data.unit_u_meter_no);
            selectors.parent().parent().find('.utilityamntperunit').val(data.unit_u_amount_per_unit);
            selectors.parent().parent().find('.utilityperiod').val(data.unit_u_cycle);
            console.log(data.unit_u_meter_no);
            // if(data.unit_u_fixed_flag=='1'){
            // 	selectors.parent().append('<span class="fixedornot">(Fixed)</span>');
            // }else if(data.unit_u_fixed_flag=='0'){
            // 	selectors.parent().append('<span class="fixedornot">(Variable)</span>');
            // }else{
            // 	selectors.parent().find('.fixedornot').remove();
            // }

           
          },
         
        });
	});

</script>




<script type="text/javascript">
$(document).ready(function(){
    $('#txtbuilding').on('change',function(){
        var buildID = $(this).val();
        if(buildID){
            $.ajax({
                type:'POST',
                url:'<?php echo WEB_URL; ?>rent_contract/ajaxData.php',
                data:'buildingid='+buildID,
                success:function(html){
                    $('#txtfloor').html(html);
                    $('#txtunit').html('<option value="">Select Floor first</option>'); 
                }
            }); 
        }else{
            $('#txtfloor').html('<option value="">Select Building first</option>');
            $('#txtunit').html('<option value="">Select Floor first</option>'); 
        }
    });
    
    $('#txtfloor').on('change',function(){
        var floorID = $(this).val();
        if(floorID){
            $.ajax({
                type:'POST',
                url:'<?php echo WEB_URL; ?>rent_contract/ajaxData.php',
                data:'floor_id='+floorID,
                success:function(html){
                    $('#txtunit').html(html);
                }
            }); 
        }else{
            $('#txtunit').html('<option value="">Select state Floor</option>'); 
        }
    });
});
</script>
<script>
 
function getbuilding(owner)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
                      url:'<?php echo WEB_URL; ?>rent_contract/ajaxgetbuilding.php?ownerid='+owner,
                    success: function(data){
                        //alert(data);
                        $('#txtbuilding').html(data);

                },
});
            }	
			function getfloor(building)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
					 url:'<?php echo WEB_URL; ?>rent_contract/ajaxgetfloor.php?buildid='+building,
                   //  url: 'ajaxgetfloor.php?buildid='+building,
                    success: function(data){
                        //alert(data);
                        $('#txtfloor').html(data);

                },
});
            }	
			function getunits(floorno)
            {
             // alert('this id value :'+id); 
			 // var institution=$('#institution').val();
                $.ajax({
                    type: "POST",
                     url: 'ajaxgetunits.php?floorid='+floorno,
                    success: function(data){
                        //alert(data);
                        $('#txtunit').html(data);

                },
});
            }	
			
$('.add_new2').click(function(){
   var row = $(this).closest('tr').clone();
   row.find('input').val('');
   if ($('.add_new2').length<10){
   $(this).closest('tr').after(row);
   $('input[type="button"]', row).removeClass('add_new').addClass('RemoveRow').val('Remove item');
}
else {
  alert('maximum limit is 10');
}
});

$('table').on('click', '.RemoveRow', function(){
  $(this).closest('tr').remove();
});

  </script>

<?php } } ?>


<script>
	$('body').on('click', '.gj_edit_ud', function(){
      	$('.gj_con_complex_div').slideDown();
      	$('.gj_con_sub_division_div').slideDown();
      	$('.gj_con_unit_div').slideDown();
  	});

  	$('body').on('change', '#con_complex', function(){
      	var buildid = $(this).val();
       	$.ajax({
      		type: 'POST',
      		url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
  			data: {buildid : buildid},
      		success: function(data){
        		$('#con_sub_division').html(data);	       
  			},	     
    	});
  	});

  	$('body').on('change', '#con_sub_division', function(){
      	var floorid = $(this).val();
       	$.ajax({
	      	type: 'POST',
	      	url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
	      
	      	data: {floorid : floorid},
	      	success: function(data){
	        	$('#con_unit').html(data);	       
	      	},	     
	    });
  	});

  	$('body').on('change', '#con_unit', function(){
      	var unit_details = '';
      	var unit_da = $( "#con_unit option:selected" ).text();
      	var sd_da = $( "#con_sub_division option:selected" ).text();
      	var cx_da = $( "#con_complex option:selected" ).text();

      	unit_details = cx_da;
      	
      	if(sd_da) {
      		unit_details+=', '+sd_da;
      	}

      	if(unit_da) {
      		unit_details+=', '+unit_da;
      	} 

      	$("input:checkbox[class=gj_billing_active]:checked").each(function () {
      		if($(this).is(":checked")) {
				$(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_unit_no').val(unit_details);
	    	}
      	});

      	$('.gj_contract_unit_no').val(unit_details);
  	});

  	if($('.gj_con_complex_hdn').val()) {
  		var buildid = $('.gj_con_complex_hdn').val();
  		var floor = '';
  		var unit = '';

  		if($('.gj_con_sub_division_hdn').val()) {
  			floor = $('.gj_con_sub_division_hdn').val();
  		}

  		if($('.gj_con_unit_hdn').val()) {
  			unit = $('.gj_con_unit_hdn').val();
  		}

       	$.ajax({
      		type: 'POST',
      		url: '<?php echo WEB_URL."unit/ajaxselectbuild.php"; ?>',
      
  			data: {buildid : buildid, floor : floor},
      		success: function(data){
        		$('#con_sub_division').html(data);	    

        		$.ajax({
			      	type: 'POST',
			      	url: '<?php echo WEB_URL."unit/ajaxselectunit.php"; ?>',
			      
			      	data: {floorid : floor, unit : unit},
			      	success: function(data){
			        	$('#con_unit').html(data);	       
			      	},	     
			    });   
  			},	     
    	});
  	}
</script>

<script>
	/*$('body').on('change', '.gj_contract_notification', function(){
	  	if($('input[name="contract_notification"]:checked').val() == 1) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_div').slideDown();
	  		$('.gj_con_notf_daily_div').slideUp();
	  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_month_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  	}
	});*/

	$('body').on('change', '.gj_contract_notification', function(){
	  	if($('input[name="contract_notification"]:checked').val() == 1) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideDown();
	  		$('.gj_con_notf_nman_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_week_asgn_div').slideDown();
	  		$('.gj_con_notf_week_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_month_div').slideDown();
	  		$('.gj_con_notf_assign_month_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  	}

	  	if($('#contract_rate_type').val() == 1) {
	    	$('.gj_con_notf_rpn_div').slideUp();

	    	if($('input[name="contract_notification"]:checked').val() == 1) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideDown();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_week_asgn_div').slideDown();
		  		$('.gj_con_notf_week_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_month_div').slideDown();
		  		$('.gj_con_notf_assign_month_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	}
	    } else if($('#contract_rate_type').val() == 2) {
	    	// $('.gj_con_notf_rpn_div').slideUp();

	    	if($('input[name="contract_notification"]:checked').val() == 1) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_week_asgn_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_assign_month_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	}
	    }/* else {
	    	$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	    	$('.gj_con_notf_rpn_div').slideUp();
	    	$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	    }*/

	    room_rent_cal();
	});

	if($('input[name="contract_notification"]:checked').val() == 1) {
  		$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_month_div').slideUp();
  		$('.gj_con_notf_week_asgn_div').slideUp();
  		$('.gj_con_notf_daily_div').slideUp();
  		$('.gj_con_notf_assign_month_div').slideUp();
  		$('.gj_con_notf_nman_div').slideDown();
  		$('.gj_con_notf_rpn_div').slideDown();
  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
  		$('.gj_con_notf_month_div').slideUp();
  		$('.gj_con_notf_daily_div').slideUp();
  		$('.gj_con_notf_assign_month_div').slideUp();
  		$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_nman_div').slideDown();
  		$('.gj_con_notf_week_asgn_div').slideDown();
  		$('.gj_con_notf_rpn_div').slideDown();
  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
  		$('.gj_con_notf_daily_div').slideUp();
  		$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_week_asgn_div').slideUp();
  		$('.gj_con_notf_month_div').slideDown();
  		$('.gj_con_notf_assign_month_div').slideDown();
  		$('.gj_con_notf_nman_div').slideDown();
  		$('.gj_con_notf_rpn_div').slideDown();
  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
  		$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_month_div').slideUp();
  		$('.gj_con_notf_assign_month_div').slideUp();
  		$('.gj_con_notf_week_asgn_div').slideUp();
  		$('.gj_con_notf_daily_div').slideUp();
  		$('.gj_con_notf_rpn_div').slideUp();
  		$('.gj_con_notf_nman_div').slideDown();
  	}

  	$('body').on('change', '#contract_rate_type', function(event){
        if($(this).val() == 1) {
        	$('.gj_con_notf_rpn_div').slideUp();

        	if($('input[name="contract_notification"]:checked').val() == 1) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideDown();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_week_asgn_div').slideDown();
		  		$('.gj_con_notf_week_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_month_div').slideDown();
		  		$('.gj_con_notf_assign_month_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	}
        } else if($(this).val() == 2) {
    		if($('input[name="contract_notification"]:checked').val() == 1) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_week_asgn_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  		$('.gj_con_notf_assign_month_div').slideDown();
		  		$('.gj_con_notf_rpn_div').slideDown();
		  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
		  		$('.gj_con_notf_week_div').slideUp();
		  		$('.gj_con_notf_month_div').slideUp();
		  		$('.gj_con_notf_assign_month_div').slideUp();
		  		$('.gj_con_notf_week_asgn_div').slideUp();
		  		$('.gj_con_notf_daily_div').slideUp();
		  		$('.gj_con_notf_rpn_div').slideUp();
		  		$('.gj_con_notf_nman_div').slideDown();
		  	}
        }/* else {
        	$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
        	$('.gj_con_notf_rpn_div').slideUp();
        	$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
        }*/

        room_rent_cal();
    });	

    if($('#contract_rate_type').val() == 1) {
    	$('.gj_con_notf_rpn_div').slideUp();

    	if($('input[name="contract_notification"]:checked').val() == 1) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideDown();
	  		$('.gj_con_notf_nman_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_week_asgn_div').slideDown();
	  		$('.gj_con_notf_week_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_assign_month_div').slideDown();
	  		$('.gj_con_notf_month_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  	}
    } else if($('#contract_rate_type').val() == 2) {
		if($('input[name="contract_notification"]:checked').val() == 1) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_rpn_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 2) {
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_week_asgn_div').slideDown();
	  		$('.gj_con_notf_rpn_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 3) {
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  		$('.gj_con_notf_assign_month_div').slideDown();
	  		$('.gj_con_notf_rpn_div').slideDown();
	  	} else if($('input[name="contract_notification"]:checked').val() == 4) {
	  		$('.gj_con_notf_week_div').slideUp();
	  		$('.gj_con_notf_month_div').slideUp();
	  		$('.gj_con_notf_week_asgn_div').slideUp();
	  		$('.gj_con_notf_assign_month_div').slideUp();
	  		$('.gj_con_notf_daily_div').slideUp();
	  		$('.gj_con_notf_rpn_div').slideUp();
	  		$('.gj_con_notf_nman_div').slideDown();
	  	}
    }/* else {
    	$('.gj_con_notf_week_div').slideUp();
  		$('.gj_con_notf_month_div').slideUp();
  		$('.gj_con_notf_daily_div').slideUp();
    	$('.gj_con_notf_rpn_div').slideUp();
    	$('.gj_con_notf_week_asgn_div').slideUp();
  		$('.gj_con_notf_nman_div').slideDown();
    }*/
</script>

<script>
	$('body').on('change', '.gj_billing_to', function(event){
        var billingTo = $(this).val();
        var billingFrom = $(this).closest('.gj_mul_bill_cyc_div').find('.gj_billing_from').val();
        var today = new Date().toISOString().slice(0, 10);

        if(billingTo && billingFrom && billingTo <= billingFrom) {
            alert('Billing To Date Greater than of From Date');
            $(this).val('');
			$('.gj_contract_check_out').val('');
        } else if (billingTo && billingTo <= today) {
        	alert('Billing To Date Greater than of Today');
            $(this).val('');
			$('.gj_contract_check_out').val('');
        }
    });
</script>

<script>
	/*$('body').on('change', '.gj_contract_unit_profile', function(event){
        var profile_id = $('.gj_contract_unit_profile').val();
           
        $.ajax({
            type: 'POST',
            url: '<?php echo WEB_URL."rate_plan/ajax_rate_plan.php"; ?>',
          
            data: {profile_id:profile_id, type:'get_contract_rate_plans'},
            success: function(data){
                $('.gj_contract_rate_plan_profile').html(data);
            }        
        });
    });	*/

    $('body').on('change', '.gj_contract_rate_plan_profile', function(event){
        if($( ".gj_contract_rate_plan_profile option:selected" ).attr('data-offer')) {
        	$('.gj_contract_rate_plan_offer_code').val($( ".gj_contract_rate_plan_profile option:selected" ).attr('data-offer'));
        }

        if($(this).val()) {
        	var rate_plan_id = $(this).val();
        	$.ajax({
		      	type: 'POST',
		      	url: '<?php echo WEB_URL."rate_plan/ajax_rate_plan.php"; ?>',
		      
		      	data: {rate_plan_id : rate_plan_id, type : 'get_rate_plan_details'},
		      	success: function(data){
		        	$('.gj_rpn_dets').html(data);	       
		      	},	     
		    });
        }

        room_rent_cal();
    });

    if($('.gj_contract_rate_plan_profile').val()) {
    	var rate_plan_id = $('.gj_contract_rate_plan_profile').val();
    	$.ajax({
	      	type: 'POST',
	      	url: '<?php echo WEB_URL."rate_plan/ajax_rate_plan.php"; ?>',
	      
	      	data: {rate_plan_id : rate_plan_id, type : 'get_rate_plan_details'},
	      	success: function(data){
	        	$('.gj_rpn_dets').html(data);	       
	      	},	     
	    });
    }	
</script>

<script>
	function room_rent_cal() {
		var contract_notification = 0;
		var contract_rate_type = 0;
		var contract_rate_plan_profile = 0;
		var daily_room_rate = 0;
		var weekly_room_rate = 0;
		var monthly_room_rate = 0;
		var contract_notification_week = [];
		var contract_notification_month = [];
		var no_adult = 0;
		var no_child = 0;
		var no_pets = 0;

		if($('input[name="contract_notification"]:checked').val()) {
			contract_notification = $('input[name="contract_notification"]:checked').val();
		}

		if($('#contract_rate_type').val()) {
			contract_rate_type = $('#contract_rate_type').val();
		}

		if($('.gj_contract_rate_plan_profile').val()) {
			contract_rate_plan_profile = $('.gj_contract_rate_plan_profile').val();
		}

		if($('.gj_daily_room_rate').val()) {
			daily_room_rate = $('.gj_daily_room_rate').val();
		}

		if($('.gj_weekly_room_rate').val()) {
			weekly_room_rate = $('.gj_weekly_room_rate').val();
		}

		if($('.gj_monthly_room_rate').val()) {
			monthly_room_rate = $('.gj_monthly_room_rate').val();
		}

		if($('.gj_contract_notification_week').val()) {
			contract_notification_week = $('.gj_contract_notification_week').val();
		}

		if($('.gj_contract_notification_month').val()) {
			contract_notification_month = $('.gj_contract_notification_month').val();
		}

		if($('.gj_no_adult').val()) {
			no_adult = $('.gj_no_adult').val();
		}

		if($('.gj_no_child').val()) {
			no_child = $('.gj_no_child').val();
		}

		if($('.gj_no_pets').val()) {
			no_pets = $('.gj_no_pets').val();
		}

		$.ajax({
	      	type: 'POST',
	      	url: '<?php echo WEB_URL."rate_plan/ajax_rate_plan.php"; ?>',
	      
	      	data: {contract_notification : contract_notification, contract_rate_type : contract_rate_type, contract_rate_plan_profile : contract_rate_plan_profile, daily_room_rate : daily_room_rate, weekly_room_rate : weekly_room_rate, monthly_room_rate : monthly_room_rate, contract_notification_week : contract_notification_week, contract_notification_month : contract_notification_month, no_adult : no_adult, no_child : no_child, no_pets : no_pets, type : 'rate_plan_calculation'},
	      	dataType:"json",  
	      	success: function(data){
	      		if(data['data']) {
	        		$('.gj_rpn_cal_dets').html(data['data']);	       
	      		}

	      		if(data['total']) {
	        		$('.gj_contract_room_rent').val(data['total']);	       
	      		}
	      	},	     
	    });
	}

	room_rent_cal();
</script>
  
<script>
$(document).on('change', '.contract-service-status', function () {
  $('.contract-service-days[data-service="' + this.name + '"]').toggle($(this).val() === '1');
});
$(function () { $('.contract-service-status').trigger('change'); });
</script>
<script>
(function($){
    function refreshMonthlyDescription(){
        var end=$('[name=checkout]').val() || '';
        $('.yes_no').each(function(){
            var select=$(this), row=select.closest('.rowsforpaymentmanagement');
            if(!row.length) row=select.closest('.gj_payment_row');
            if(!row.length) row=select.parent().parent();
            var date=row.find('[name="invoice_date[]"]').val() || '';
            var text='Yes — repeat monthly';
            if(/^\d{4}-\d{2}-\d{2}$/.test(date) && /^\d{4}-\d{2}-\d{2}$/.test(end)){
                var base=date.split('-').map(Number), finish=end.split('-').map(Number), count=0;
                for(var i=1;i<=1200;i++){
                    var next=new Date(Date.UTC(base[0],base[1]-1+i,1));
                    var day=Math.min(base[2],new Date(Date.UTC(next.getUTCFullYear(),next.getUTCMonth()+1,0)).getUTCDate());
                    if(Date.UTC(next.getUTCFullYear(),next.getUTCMonth(),day)>=Date.UTC(finish[0],finish[1]-1,finish[2])) break;
                    count++;
                }
                text='Yes — next '+count+' month'+(count===1 ? '' : 's');
            }
            select.find('option').filter(function(){return $(this).val()==='Yes';}).text(text);
            select.attr('title','Monthly recurrence excludes the first invoice; the remaining periods end before the contract end date.');
        });
    }
    $(document).on('change input','[name="invoice_date[]"],[name="checkout"],[name="billing_to[]"],.yes_no',function(){setTimeout(refreshMonthlyDescription,0);});
    $(document).on('click','#createrowpayment',function(){setTimeout(refreshMonthlyDescription,0);});
    $(refreshMonthlyDescription);
})(jQuery);
</script>
<?php include('../footer.php'); ?>

<!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

<script>
    $(document).ready(function() {
    	$('.gj_summer').summernote({
	        placeholder: 'Enter Contract Clause',
	        tabsize: 2,
	        height: 200
      	});

      	$('.gj_contract_message').summernote({
	        placeholder: 'Enter Message',
	        tabsize: 2,
	        height: 200
      	});

      	$('.gj_contract_remarks').summernote({
	        placeholder: 'Enter Remarks',
	        tabsize: 2,
	        height: 200
      	});
    });
$(document).ready(function() {
    
    function calculateTotal($row) {
        var units = parseFloat($row.find('.units').val()) || 0;
        var rate = parseFloat($row.find('.rate').val()) || 0;
        var total = units * rate;
        $row.find('.total').val(total.toFixed(2)); 
    }


    $(document).on('input', '.units, .rate', function() {
        var $row = $(this).closest('.rowsforpaymentmanagement'); 
        calculateTotal($row); 
    });

    $(document).on('click', '.cloneinvoice', function() {

        var $currentRow = $(this).closest('.rowsforpaymentmanagement');
        

        var $clonedRow = $currentRow.clone();


        $currentRow.after($clonedRow);
    });
});
</script>

 
